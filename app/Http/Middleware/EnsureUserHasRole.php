<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route gate for role areas: `role:secretary,captain`. Object-level access is still decided by policies.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = array_values(array_map(fn (string $role) => Role::from($role), $roles));

        if ($user === null || ! $user->hasAnyRole($allowed)) {
            abort(403);
        }

        return $next($request);
    }
}
