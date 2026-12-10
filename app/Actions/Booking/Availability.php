<?php

namespace App\Actions\Booking;

use App\Models\Appointment;
use App\Models\OfficeClosure;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffUnavailability;
use Carbon\CarbonImmutable;

/**
 * Slot engine (PRD R14/R15). Slot listing and booking share this class, so the times offered
 * are exactly the times that can be booked.
 *
 * A slot is a service-length interval on a staff member's working-window grid (window start +
 * k × duration, local Asia/Manila time) that starts in the future, falls on a bookable day, and
 * overlaps neither an absence nor any active appointment of that staff member (any service).
 */
final class Availability
{
    /**
     * Free slots for a service on a local calendar date, earliest first. Never reveals staff.
     *
     * @return list<array{starts_at: CarbonImmutable, ends_at: CarbonImmutable}>
     */
    public function slots(Service $service, CarbonImmutable $localDate): array
    {
        $slots = [];
        foreach ($this->candidates($service, $localDate) as $key => $slot) {
            if ($slot['free'] !== []) {
                $slots[$key] = ['starts_at' => $slot['starts_at'], 'ends_at' => $slot['ends_at']];
            }
        }
        ksort($slots);

        return array_values($slots);
    }

    /**
     * Staff free for the slot that starts at $start, or [] when $start is not an offered slot.
     *
     * @return list<string>
     */
    public function freeStaff(Service $service, CarbonImmutable $start): array
    {
        $localDate = $start->setTimezone($this->tz())->startOfDay();
        $slot = $this->candidates($service, $localDate)[$start->utc()->getTimestamp()] ?? null;

        return $slot === null ? [] : $slot['free'];
    }

    public function isBookableDate(CarbonImmutable $localDate): bool
    {
        $today = CarbonImmutable::now($this->tz())->startOfDay();
        $date = $localDate->setTimezone($this->tz())->startOfDay();

        return $date->greaterThanOrEqualTo($today)
            && $date->lessThanOrEqualTo($today->addDays($this->horizonDays()))
            && ! OfficeClosure::query()->whereDate('date', $date->toDateString())->exists();
    }

    public function horizonDays(): int
    {
        return max(0, (int) config('prism.booking_horizon_days'));
    }

    /**
     * Every grid slot for the day keyed by UTC start timestamp, with the staff free for it.
     *
     * @return array<int, array{starts_at: CarbonImmutable, ends_at: CarbonImmutable, free: list<string>}>
     */
    private function candidates(Service $service, CarbonImmutable $localDate): array
    {
        $tz = $this->tz();
        $day = $localDate->setTimezone($tz)->startOfDay();

        if (! $service->active || ! $this->isBookableDate($day)) {
            return [];
        }

        /** @var list<string> $staffIds */
        $staffIds = $service->activeStaff()->pluck('users.id')->all();
        if ($staffIds === []) {
            return [];
        }

        $dayStart = $day->utc();
        $dayEnd = $day->addDay()->utc();
        $now = CarbonImmutable::now();
        $minutes = $service->duration_minutes;

        $windows = StaffAvailability::query()
            ->whereIn('staff_id', $staffIds)
            ->where('day_of_week', $day->isoWeekday())
            ->get(['staff_id', 'start_time', 'end_time']);

        $blocked = [];
        foreach (Appointment::query()->active()->whereIn('assigned_staff_id', $staffIds)->overlapping($dayStart, $dayEnd)->get(['assigned_staff_id', 'starts_at', 'ends_at']) as $a) {
            $blocked[$a->assigned_staff_id][] = [$a->starts_at, $a->ends_at];
        }
        foreach (StaffUnavailability::query()->whereIn('staff_id', $staffIds)->where('starts_at', '<', $dayEnd)->where('ends_at', '>', $dayStart)->get(['staff_id', 'starts_at', 'ends_at']) as $u) {
            $blocked[$u->staff_id][] = [$u->starts_at, $u->ends_at];
        }

        $candidates = [];
        foreach ($windows as $window) {
            $windowEnd = $this->at($day, $window->end_time);

            for ($start = $this->at($day, $window->start_time); $start->addMinutes($minutes)->lessThanOrEqualTo($windowEnd); $start = $start->addMinutes($minutes)) {
                $end = $start->addMinutes($minutes);
                $key = $start->utc()->getTimestamp();
                $candidates[$key] ??= ['starts_at' => $start->utc(), 'ends_at' => $end->utc(), 'free' => []];

                if ($start->lessThanOrEqualTo($now) || $this->overlapsAny($blocked[$window->staff_id] ?? [], $start, $end)) {
                    continue;
                }
                if (! in_array($window->staff_id, $candidates[$key]['free'], true)) {
                    $candidates[$key]['free'][] = $window->staff_id;
                }
            }
        }

        return $candidates;
    }

    /**
     * @param  list<array{0: CarbonImmutable, 1: CarbonImmutable}>  $intervals
     */
    private function overlapsAny(array $intervals, CarbonImmutable $start, CarbonImmutable $end): bool
    {
        foreach ($intervals as [$s, $e]) {
            if ($s->lessThan($end) && $e->greaterThan($start)) {
                return true;
            }
        }

        return false;
    }

    private function at(CarbonImmutable $localDay, string $time): CarbonImmutable
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $localDay->setTime($h, $m);
    }

    private function tz(): string
    {
        return (string) config('prism.display_timezone');
    }
}
