<?php

namespace App\Http\Controllers\Staff;

use App\Enums\ResidencyRejectionReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Registry\SaveResidentRequest;
use App\Models\Resident;
use App\Support\Audit;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ResidentController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Resident::class);

        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $residents = Resident::query()
            ->with('household:id,reference,purok')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(fn ($q) => $q
                    ->whereLike('family_name', $like)
                    ->orWhereLike('given_name', $like)
                    ->orWhereLike('reference', $like));
            })
            ->when(in_array($status, [Resident::PENDING, Resident::VERIFIED, Resident::REJECTED], true),
                fn ($query) => $query->where('residency_status', $status))
            ->orderBy('family_name')
            ->orderBy('given_name')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Resident $r) => [
                'id' => $r->id,
                'reference' => $r->reference,
                'given_name' => $r->given_name,
                'family_name' => $r->family_name,
                'residency_status' => $r->residency_status,
                'has_account' => $r->user_id !== null,
                'household' => $r->household?->only(['reference', 'purok']),
            ]);

        return Inertia::render('staff/residents/index', [
            'residents' => $residents,
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Resident::class);

        return Inertia::render('staff/residents/create');
    }

    public function store(SaveResidentRequest $request): RedirectResponse
    {
        $resident = DB::transaction(function () use ($request) {
            $resident = new Resident($request->safe()->only(['given_name', 'family_name', 'birth_date']));
            $resident->household_id = $request->householdId();
            $resident->save();

            Audit::record('resident.created', 'resident', $resident->id, to: $resident->residency_status);

            return $resident;
        });

        Toast::success(__('Resident record created.'));

        return to_route('staff.residents.show', $resident);
    }

    public function show(Resident $resident): Response
    {
        Gate::authorize('view', $resident);

        Audit::record('resident.viewed', 'resident', $resident->id);

        $resident->load('household:id,reference,purok,address');

        return Inertia::render('staff/residents/show', [
            'resident' => [
                'id' => $resident->id,
                'reference' => $resident->reference,
                'given_name' => $resident->given_name,
                'family_name' => $resident->family_name,
                'birth_date' => $resident->birth_date?->toDateString(),
                'residency_status' => $resident->residency_status,
                'verified_at' => $resident->verified_at?->toIso8601String(),
                'has_account' => $resident->user_id !== null,
                'household' => $resident->household?->only(['reference', 'purok', 'address']),
                'created_at' => $resident->created_at?->toIso8601String(),
            ],
            'rejectionReasons' => ResidencyRejectionReason::selectable(),
        ]);
    }

    public function update(SaveResidentRequest $request, Resident $resident): RedirectResponse
    {
        DB::transaction(function () use ($request, $resident) {
            $resident->fill($request->safe()->only(['given_name', 'family_name', 'birth_date']));
            $resident->household_id = $request->householdId();
            $resident->save();

            Audit::record('resident.updated', 'resident', $resident->id);
        });

        Toast::success(__('Resident record updated.'));

        return to_route('staff.residents.show', $resident);
    }
}
