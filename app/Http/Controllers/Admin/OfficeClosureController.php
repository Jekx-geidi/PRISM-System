<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Booking\StaffScheduling;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreOfficeClosureRequest;
use App\Models\OfficeClosure;
use App\Models\Service;
use App\Support\Toast;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Whole-day office closures such as holidays (PRD R14). Admin only.
 */
class OfficeClosureController extends Controller
{
    public function __construct(private readonly StaffScheduling $scheduling) {}

    public function store(StoreOfficeClosureRequest $request): RedirectResponse
    {
        $this->scheduling->addClosure(CarbonImmutable::parse((string) $request->validated('date')), (string) $request->validated('reason'));
        Toast::success(__('Office closure added.'));

        return to_route('admin.staff.index');
    }

    public function destroy(OfficeClosure $closure): RedirectResponse
    {
        Gate::authorize('create', Service::class);

        $this->scheduling->removeClosure($closure);
        Toast::success(__('Office closure removed.'));

        return to_route('admin.staff.index');
    }
}
