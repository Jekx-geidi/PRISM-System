<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Temporary bridge while screens move from React/Inertia to Blade (ADR 0002).
 *
 * An Inertia link fetches the next page over XHR and expects a JSON page object. When that
 * page is now a Blade view, tell the Inertia client to do a normal full-page visit instead
 * (409 + X-Inertia-Location) rather than showing the HTML in its error modal.
 * Remove together with Inertia once every screen is Blade.
 */
class LeaveInertiaForBladePages
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->header('X-Inertia') === 'true'
            && $request->isMethod('GET')
            && ! $response->headers->has('X-Inertia')
            && $response->isSuccessful()
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
        ) {
            return Inertia::location($request->fullUrl());
        }

        return $response;
    }
}
