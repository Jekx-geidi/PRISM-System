<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SECURITY.md: staff accounts must have confirmed two-factor authentication before using
 * staff areas. Residents are not affected. Disable only via PRISM_REQUIRE_STAFF_MFA=false (local).
 */
class RequireStaffTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            config('prism.require_staff_mfa')
            && $user !== null
            && $user->isStaff()
            && $user->two_factor_confirmed_at === null
        ) {
            if ($request->expectsJson()) {
                abort(403, __('Two-factor authentication is required for staff accounts.'));
            }

            return redirect()->route('security.edit')->withErrors([
                'two_factor' => __('Staff accounts must turn on two-factor authentication before continuing.'),
            ]);
        }

        return $next($request);
    }
}
