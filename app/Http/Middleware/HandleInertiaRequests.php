<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Http\Controllers\Api\NotificationController;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Shared props. Frontend.md: minimal user data and capabilities only; the server stays the
     * authority (capabilities only decide what to show, never what is allowed).
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user === null ? null : $this->userSummary($user),
                'can' => $user === null ? null : $this->capabilities($user),
                'unreadNotifications' => $user === null ? 0 : NotificationController::unreadCount($user),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function userSummary(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at?->toIso8601String(),
            'two_factor_enabled' => $user->two_factor_confirmed_at !== null,
            'roles' => array_map(fn (Role $r) => $r->value, $user->roleNames()),
            'is_staff' => $user->isStaff(),
            'residency_status' => $user->resident()->value('residency_status'),
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function capabilities(User $user): array
    {
        return [
            'manageRegistry' => $user->hasRole(Role::Secretary),
            'reviewCertificates' => $user->hasAnyRole([Role::Secretary, Role::Captain]),
            'manageAccounts' => $user->hasRole(Role::Admin),
        ];
    }
}
