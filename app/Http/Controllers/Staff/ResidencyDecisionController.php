<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Registry\ResidencyDecisions;
use App\Enums\ResidencyRejectionReason;
use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ResidencyDecisionController extends Controller
{
    public function __construct(private readonly ResidencyDecisions $decisions) {}

    public function verify(Request $request, Resident $resident): RedirectResponse
    {
        Gate::authorize('decide', $resident);

        $this->decisions->verify($resident, $request->user());

        Toast::success(__('Residency verified.'));

        return back();
    }

    public function reject(Request $request, Resident $resident): RedirectResponse
    {
        Gate::authorize('decide', $resident);

        $data = $request->validate([
            'reason_code' => ['required', Rule::in(ResidencyRejectionReason::selectable())],
        ]);

        $this->decisions->reject($resident, ResidencyRejectionReason::from($data['reason_code']));

        Toast::success(__('Registration rejected.'));

        return back();
    }

    public function link(Request $request, Resident $resident): RedirectResponse
    {
        Gate::authorize('decide', $resident);

        $data = $request->validate([
            'target_reference' => ['required', 'string', 'max:20'],
        ]);

        $this->decisions->link($resident, strtoupper(trim($data['target_reference'])), $request->user());

        Toast::success(__('Account linked to existing record.'));

        return to_route('staff.residents.index');
    }
}
