<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Booking\ServiceCatalog;
use App\Actions\Booking\StaffScheduling;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreUnavailabilityRequest;
use App\Http\Requests\Booking\UpdateStaffHoursRequest;
use App\Models\OfficeClosure;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffServiceAssignment;
use App\Models\StaffUnavailability;
use App\Models\User;
use App\Support\Toast;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Staff working hours, absences and office closures (PRD R14). Admin only.
 */
class StaffScheduleController extends Controller
{
    public function __construct(
        private readonly ServiceCatalog $catalog,
        private readonly StaffScheduling $scheduling,
    ) {}

    public function index(): Response
    {
        Gate::authorize('viewAny', Service::class);

        $tz = (string) config('prism.display_timezone');
        $now = CarbonImmutable::now();
        $eligible = $this->catalog->eligibleStaffIds();

        $servicesByStaff = StaffServiceAssignment::query()
            ->where('staff_service_assignments.active', true)
            ->join('services', 'services.id', '=', 'staff_service_assignments.service_id')
            ->orderBy('services.code')
            ->get(['staff_service_assignments.staff_id', 'services.name'])
            ->groupBy('staff_id');

        $hoursByStaff = StaffAvailability::query()->get(['staff_id', 'day_of_week'])->groupBy('staff_id');

        $absentNow = StaffUnavailability::query()
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>', $now)
            ->pluck('staff_id')
            ->all();

        $staff = User::query()
            ->whereIn('id', $eligible)
            ->with('roles:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'roles' => array_values(array_map(fn (Role $r) => $r->value, array_filter($u->roleNames(), fn (Role $r) => $r->isStaff()))),
                'services' => $servicesByStaff->get($u->id)?->pluck('name')->values()->all() ?? [],
                'working_days' => $hoursByStaff->get($u->id)?->pluck('day_of_week')->unique()->sort()->values()->all() ?? [],
                'absent_now' => in_array($u->id, $absentNow, true),
            ]);

        $closures = OfficeClosure::query()
            ->where('date', '>=', $now->setTimezone($tz)->toDateString())
            ->orderBy('date')
            ->get()
            ->map(fn (OfficeClosure $c) => ['id' => $c->id, 'date' => $c->date->toDateString(), 'reason' => $c->reason]);

        return Inertia::render('admin/staff/index', [
            'staff' => $staff,
            'closures' => $closures,
        ]);
    }

    public function show(User $staff): Response
    {
        Gate::authorize('manageSchedule', $staff);

        $tz = (string) config('prism.display_timezone');

        $hours = StaffAvailability::query()
            ->where('staff_id', $staff->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week')
            ->map(fn ($rows) => $rows->map(fn (StaffAvailability $a) => [
                'start' => substr($a->start_time, 0, 5),
                'end' => substr($a->end_time, 0, 5),
            ])->values()->all());

        $absences = StaffUnavailability::query()
            ->where('staff_id', $staff->id)
            ->where('ends_at', '>', CarbonImmutable::now())
            ->orderBy('starts_at')
            ->get()
            ->map(fn (StaffUnavailability $u) => [
                'id' => $u->id,
                'starts_at' => $u->starts_at->setTimezone($tz)->format('Y-m-d H:i'),
                'ends_at' => $u->ends_at->setTimezone($tz)->format('Y-m-d H:i'),
                'reason' => $u->reason,
            ]);

        return Inertia::render('admin/staff/show', [
            'member' => ['id' => $staff->id, 'name' => $staff->name],
            'hours' => (object) $hours->all(),
            'absences' => $absences,
            'rangesPerDay' => UpdateStaffHoursRequest::RANGES_PER_DAY,
        ]);
    }

    public function updateHours(UpdateStaffHoursRequest $request, User $staff): RedirectResponse
    {
        $this->scheduling->setWeeklyHours($staff, $request->days());
        Toast::success(__('Working hours saved.'));

        return to_route('admin.staff.show', $staff);
    }

    public function storeUnavailability(StoreUnavailabilityRequest $request, User $staff): RedirectResponse
    {
        $this->scheduling->addUnavailability($staff, $request->startsAt(), $request->endsAt(), (string) $request->validated('reason'));
        Toast::success(__('Unavailability added.'));

        return to_route('admin.staff.show', $staff);
    }

    public function destroyUnavailability(User $staff, StaffUnavailability $absence): RedirectResponse
    {
        Gate::authorize('manageSchedule', $staff);
        abort_unless($absence->staff_id === $staff->id, 404);

        $this->scheduling->removeUnavailability($absence);
        Toast::success(__('Unavailability removed.'));

        return to_route('admin.staff.show', $staff);
    }
}
