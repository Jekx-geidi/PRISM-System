<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Support\Audit;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Secretary-only (route middleware `role:secretary`).
 */
class HouseholdController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));

        $households = Household::query()
            ->withCount('residents')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(fn ($q) => $q->whereLike('reference', $like)->orWhereLike('purok', $like)->orWhereLike('address', $like));
            })
            ->orderBy('purok')
            ->orderBy('address')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Household $h) => [
                'id' => $h->id,
                'reference' => $h->reference,
                'purok' => $h->purok,
                'address' => $h->address,
                'residents_count' => $h->residents_count,
            ]);

        return Inertia::render('staff/households/index', [
            'households' => $households,
            'filters' => ['q' => $search],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purok' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $household = DB::transaction(function () use ($data) {
            $household = Household::query()->create($data);
            Audit::record('household.created', 'household', $household->id);

            return $household;
        });

        Toast::success(__('Household :ref created.', ['ref' => $household->reference]));

        return to_route('staff.households.index');
    }
}
