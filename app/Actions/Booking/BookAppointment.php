<?php

namespace App\Actions\Booking;

use App\Exceptions\SlotUnavailableException;
use App\Jobs\SendInAppNotification;
use App\Models\Appointment;
use App\Models\Resident;
use App\Models\Service;
use App\Models\User;
use App\Support\Audit;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * PRD R15 routing. In one transaction: lock the service's staff rows (fixed order, so concurrent
 * bookings for the same staff queue instead of deadlocking), re-check the slot, pick the free
 * staff member with the fewest active appointments that local day (tie: that week, then id) and
 * insert. The exclusion constraint is the final guard against overlap.
 */
final class BookAppointment
{
    public function __construct(private readonly Availability $availability) {}

    public function book(Resident $resident, Service $service, CarbonImmutable $start, string $purpose, User $actor, bool $walkIn = false): Appointment
    {
        $appointment = DB::transaction(function () use ($resident, $service, $start, $purpose, $actor, $walkIn) {
            $service = Service::query()->whereKey($service->id)->sharedLock()->firstOrFail();
            $staffIds = $service->activeStaff()->pluck('users.id')->all();
            User::query()->whereIn('id', $staffIds)->orderBy('id')->lockForUpdate()->get(['id']);

            $free = $this->availability->freeStaff($service, $start);
            if ($free === []) {
                throw new SlotUnavailableException;
            }

            $end = $start->addMinutes($service->duration_minutes);

            $clash = Appointment::query()->active()->where('resident_id', $resident->id)->overlapping($start, $end)->exists();
            if ($clash) {
                throw ValidationException::withMessages(['starts_at' => __('You already have an appointment at this time.')]);
            }

            $appointment = new Appointment([
                'service_id' => $service->id,
                'starts_at' => $start->utc(),
                'ends_at' => $end->utc(),
                'purpose' => $purpose,
            ]);
            $appointment->resident_id = $resident->id;
            $appointment->assigned_staff_id = $this->leastLoaded($free, $start);
            $appointment->booked_by = $actor->id;
            $appointment->walk_in = $walkIn;

            try {
                $appointment->save();
            } catch (QueryException $e) {
                // 23P01 = exclusion_violation: the staff member was booked concurrently.
                if ($e->getCode() === '23P01') {
                    throw new SlotUnavailableException;
                }
                throw $e;
            }

            Audit::record('appointment.booked', 'appointment', $appointment->id, to: Appointment::CONFIRMED, reasonCode: $walkIn ? 'walk_in' : null);

            return $appointment;
        });

        self::notify($appointment, 'appointment.confirmed', 'appointment.assigned');

        return $appointment;
    }

    /**
     * Queued after commit. Resident and staff get separate types so each sees their own wording.
     */
    public static function notify(Appointment $appointment, ?string $residentType, ?string $staffType): void
    {
        $residentUserId = Resident::query()->whereKey($appointment->resident_id)->value('user_id');

        if ($residentType !== null && is_string($residentUserId)) {
            SendInAppNotification::dispatch($residentUserId, $residentType, 'appointment', $appointment->id);
        }
        if ($staffType !== null) {
            SendInAppNotification::dispatch($appointment->assigned_staff_id, $staffType, 'appointment', $appointment->id);
        }
    }

    /**
     * @param  list<string>  $staffIds
     */
    private function leastLoaded(array $staffIds, CarbonImmutable $start): string
    {
        $tz = (string) config('prism.display_timezone');
        $local = $start->setTimezone($tz);
        $day = [$local->startOfDay()->utc(), $local->startOfDay()->addDay()->utc()];
        $week = [$local->startOfWeek()->utc(), $local->startOfWeek()->addWeek()->utc()];

        $count = fn (array $range) => Appointment::query()
            ->active()
            ->whereIn('assigned_staff_id', $staffIds)
            ->where('starts_at', '>=', $range[0])
            ->where('starts_at', '<', $range[1])
            ->selectRaw('assigned_staff_id, count(*) as n')
            ->groupBy('assigned_staff_id')
            ->pluck('n', 'assigned_staff_id');

        $daily = $count($day);
        $weekly = $count($week);

        usort($staffIds, fn (string $a, string $b) => [(int) ($daily[$a] ?? 0), (int) ($weekly[$a] ?? 0), $a]
            <=> [(int) ($daily[$b] ?? 0), (int) ($weekly[$b] ?? 0), $b]);

        return $staffIds[0];
    }
}
