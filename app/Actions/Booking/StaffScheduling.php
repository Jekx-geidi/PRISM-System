<?php

namespace App\Actions\Booking;

use App\Models\OfficeClosure;
use App\Models\StaffAvailability;
use App\Models\StaffUnavailability;
use App\Models\User;
use App\Support\Audit;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Staff working hours, absences and office closures (PRD R14). Callers have already
 * authorized the actor as admin. Audit entries carry identifiers only, never the free-text reason.
 */
final class StaffScheduling
{
    /**
     * Replace a staff member's weekly hours.
     *
     * @param  array<int, list<array{start: string, end: string}>>  $days  ISO day (1–7) => ranges as HH:MM
     */
    public function setWeeklyHours(User $staff, array $days): void
    {
        $this->assertStaff($staff);

        foreach ($days as $day => $ranges) {
            usort($ranges, fn ($a, $b) => strcmp($a['start'], $b['start']));
            foreach ($ranges as $i => $range) {
                if ($range['start'] >= $range['end']) {
                    throw ValidationException::withMessages(["hours.$day" => __('Each time range must end after it starts.')]);
                }
                if ($i > 0 && $range['start'] < $ranges[$i - 1]['end']) {
                    throw ValidationException::withMessages(["hours.$day" => __('Time ranges on the same day must not overlap.')]);
                }
            }
            $days[$day] = $ranges;
        }

        DB::transaction(function () use ($staff, $days) {
            User::query()->whereKey($staff->id)->lockForUpdate()->firstOrFail();

            StaffAvailability::query()->where('staff_id', $staff->id)->delete();

            foreach ($days as $day => $ranges) {
                foreach ($ranges as $range) {
                    StaffAvailability::query()->create([
                        'staff_id' => $staff->id,
                        'day_of_week' => $day,
                        'start_time' => $range['start'],
                        'end_time' => $range['end'],
                    ]);
                }
            }

            Audit::record('staff.availability_changed', 'user', $staff->id);
        });
    }

    public function addUnavailability(User $staff, CarbonImmutable $startsAt, CarbonImmutable $endsAt, string $reason): StaffUnavailability
    {
        $this->assertStaff($staff);

        if ($startsAt->greaterThanOrEqualTo($endsAt)) {
            throw ValidationException::withMessages(['ends_at' => __('The end must be after the start.')]);
        }

        return DB::transaction(function () use ($staff, $startsAt, $endsAt, $reason) {
            $absence = StaffUnavailability::query()->create([
                'staff_id' => $staff->id,
                'starts_at' => $startsAt->utc(),
                'ends_at' => $endsAt->utc(),
                'reason' => $reason,
                'created_by' => Auth::id(),
            ]);
            Audit::record('staff.unavailability_added', 'staff_unavailability', $absence->id);

            return $absence;
        });
    }

    public function removeUnavailability(StaffUnavailability $absence): void
    {
        DB::transaction(function () use ($absence) {
            $absence->delete();
            Audit::record('staff.unavailability_removed', 'staff_unavailability', $absence->id);
        });
    }

    public function addClosure(CarbonImmutable $date, string $reason): OfficeClosure
    {
        return DB::transaction(function () use ($date, $reason) {
            $closure = OfficeClosure::query()->create(['date' => $date->toDateString(), 'reason' => $reason]);
            Audit::record('office.closure_added', 'office_closure', $closure->id);

            return $closure;
        });
    }

    public function removeClosure(OfficeClosure $closure): void
    {
        DB::transaction(function () use ($closure) {
            $closure->delete();
            Audit::record('office.closure_removed', 'office_closure', $closure->id);
        });
    }

    private function assertStaff(User $staff): void
    {
        if (! $staff->isStaff()) {
            throw ValidationException::withMessages(['staff' => __('Schedules can only be set for staff accounts.')]);
        }
    }
}
