<?php

namespace App\Actions\Booking;

use App\Models\Service;
use App\Models\StaffServiceAssignment;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Service catalog and staff-service assignments (PRD R13, Backend.md /admin/services).
 * Callers have already authorized the actor as admin; this class enforces data invariants:
 * only active, non-resident accounts can be assigned, and every change is audited.
 */
final class ServiceCatalog
{
    /**
     * @param  array{code: string, name: string, description: string, requirements_text: string, fee_text: ?string, duration_minutes: int, active: bool, sort_order: int}  $data
     */
    public function create(array $data): Service
    {
        return DB::transaction(function () use ($data) {
            $service = Service::query()->create($data);
            Audit::record('service.created', 'service', $service->id);

            return $service;
        });
    }

    /**
     * @param  array{code: string, name: string, description: string, requirements_text: string, fee_text: ?string, duration_minutes: int, active: bool, sort_order: int}  $data
     */
    public function update(Service $service, array $data): void
    {
        DB::transaction(function () use ($service, $data) {
            $locked = Service::query()->whereKey($service->id)->lockForUpdate()->firstOrFail();
            $wasActive = $locked->active;
            $locked->fill($data)->save();

            Audit::record('service.updated', 'service', $locked->id,
                from: $wasActive ? 'active' : 'inactive',
                to: $locked->active ? 'active' : 'inactive');
        });
    }

    /**
     * Replace the set of staff authorized for a service. Removed staff keep their row
     * (active = false) so history stays intact.
     *
     * @param  list<string>  $staffIds
     */
    public function syncStaff(Service $service, array $staffIds): void
    {
        $staffIds = array_values(array_unique($staffIds));

        DB::transaction(function () use ($service, $staffIds) {
            Service::query()->whereKey($service->id)->lockForUpdate()->firstOrFail();

            $eligible = $this->eligibleStaffIds($staffIds);
            foreach ($staffIds as $i => $id) {
                if (! in_array($id, $eligible, true)) {
                    throw ValidationException::withMessages([
                        "staff_ids.$i" => __('Only active staff accounts can be assigned to a service.'),
                    ]);
                }
            }

            $existing = StaffServiceAssignment::query()
                ->where('service_id', $service->id)
                ->get()
                ->keyBy('staff_id');

            foreach ($existing as $staffId => $assignment) {
                $wanted = in_array($staffId, $staffIds, true);
                if ($assignment->active !== $wanted) {
                    $assignment->forceFill(['active' => $wanted, 'assigned_by' => Auth::id()])->save();
                    Audit::record($wanted ? 'service.staff_assigned' : 'service.staff_unassigned', 'staff_service_assignment', $assignment->id);
                }
            }

            foreach ($staffIds as $staffId) {
                if (! $existing->has($staffId)) {
                    $assignment = StaffServiceAssignment::query()->create([
                        'staff_id' => $staffId,
                        'service_id' => $service->id,
                        'assigned_by' => Auth::id(),
                        'active' => true,
                    ]);
                    Audit::record('service.staff_assigned', 'staff_service_assignment', $assignment->id);
                }
            }
        });
    }

    /**
     * Accounts that may receive service assignments: any non-resident role, not disabled.
     *
     * @param  list<string>|null  $onlyIds
     * @return list<string>
     */
    public function eligibleStaffIds(?array $onlyIds = null): array
    {
        if ($onlyIds === []) {
            return [];
        }

        $staff = User::query()
            ->whereNull('disabled_at')
            ->when($onlyIds !== null, fn ($q) => $q->whereIn('id', $onlyIds))
            ->with('roles:id,name')
            ->get()
            ->filter(fn (User $u) => $u->isStaff());

        return array_values($staff->map(fn (User $u): string => $u->id)->all());
    }
}
