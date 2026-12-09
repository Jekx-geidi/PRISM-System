<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\User;
use App\Support\StaffQueues;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /home dashboard. Resident: verification status and own latest requests. Staff: queue counts
 * for their roles. Admin: account counts. Never another resident's records.
 */
class HomeController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $resident = $user->hasRole(Role::Resident)
            ? $user->resident()->first(['id', 'reference', 'residency_status'])
            : null;

        $recent = $resident === null ? [] : CertificateRequest::query()
            ->where('resident_id', $resident->id)
            ->with('type:id,name')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (CertificateRequest $r) => [
                'id' => $r->id,
                'reference' => $r->reference,
                'type' => $r->type->name,
                'status' => $r->status,
                'created_at' => $r->created_at?->toIso8601String(),
            ])
            ->all();

        return Inertia::render('home', [
            'resident' => $resident?->only(['reference', 'residency_status']),
            'recentRequests' => $recent,
            'queues' => StaffQueues::for($user),
            'accounts' => $user->hasRole(Role::Admin) ? self::accountCounts() : null,
        ]);
    }

    /**
     * @return array{staff: int, disabled: int}
     */
    private static function accountCounts(): array
    {
        $staffRoles = array_map(fn (Role $r) => $r->value, array_filter(Role::cases(), fn (Role $r) => $r->isStaff()));

        return [
            'staff' => User::query()->whereNull('disabled_at')
                ->whereHas('roles', fn ($q) => $q->whereIn('name', $staffRoles))->count(),
            'disabled' => User::query()->whereNotNull('disabled_at')->count(),
        ];
    }
}
