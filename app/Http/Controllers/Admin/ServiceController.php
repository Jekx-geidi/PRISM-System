<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Booking\ServiceCatalog;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\SaveServiceRequest;
use App\Http\Requests\Booking\UpdateServiceStaffRequest;
use App\Models\Service;
use App\Models\StaffServiceAssignment;
use App\Models\User;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Service catalog and staff-service assignments (PRD R13). No resident content is shown here.
 */
class ServiceController extends Controller
{
    public function __construct(private readonly ServiceCatalog $catalog) {}

    public function index(): Response
    {
        Gate::authorize('viewAny', Service::class);

        $eligible = $this->catalog->eligibleStaffIds();

        $staff = User::query()
            ->whereIn('id', $eligible === [] ? [] : $eligible)
            ->with('roles:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'roles' => array_values(array_map(fn (Role $r) => $r->value, array_filter($u->roleNames(), fn (Role $r) => $r->isStaff()))),
            ])
            ->values();

        $activeAssignments = StaffServiceAssignment::query()
            ->where('active', true)
            ->whereIn('staff_id', $eligible === [] ? [] : $eligible)
            ->get(['service_id', 'staff_id'])
            ->groupBy('service_id');

        $services = Service::query()
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get()
            ->map(fn (Service $s) => [
                'id' => $s->id,
                'code' => $s->code,
                'name' => $s->name,
                'description' => $s->description,
                'requirements_text' => $s->requirements_text,
                'fee_text' => $s->fee_text,
                'duration_minutes' => $s->duration_minutes,
                'active' => $s->active,
                'sort_order' => $s->sort_order,
                'staff_ids' => $activeAssignments->get($s->id)?->pluck('staff_id')->values()->all() ?? [],
            ]);

        return Inertia::render('admin/services/index', [
            'services' => $services,
            'staff' => $staff,
            'durations' => Service::DURATIONS,
        ]);
    }

    public function store(SaveServiceRequest $request): RedirectResponse
    {
        $this->catalog->create($request->serviceData());
        Toast::success(__('Service added.'));

        return to_route('admin.services.index');
    }

    public function update(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        $this->catalog->update($service, $request->serviceData());
        Toast::success(__('Service updated.'));

        return to_route('admin.services.index');
    }

    public function updateStaff(UpdateServiceStaffRequest $request, Service $service): RedirectResponse
    {
        $this->catalog->syncStaff($service, $request->staffIds());
        Toast::success(__('Staff assignments saved.'));

        return to_route('admin.services.index');
    }
}
