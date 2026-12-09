<?php

use App\Http\Middleware\AssignCorrelationId;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\LeaveInertiaForBladePages;
use App\Http\Middleware\RequireStaffTwoFactor;
use App\Support\Audit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(AssignCorrelationId::class);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'staff.mfa' => RequireStaffTwoFactor::class,
        ]);

        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            EnsureAccountIsActive::class,
            HandleAppearance::class,
            LeaveInertiaForBladePages::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Backend.md error contract and UIS forbidden/not-found states.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            if ($response instanceof JsonResponse) {
                $data = $response->getData(true);
                $response->setData([
                    'message' => $data['message'] ?? 'Error',
                    ...(isset($data['errors']) ? ['errors' => $data['errors']] : []),
                    'correlation_id' => Audit::correlationId(),
                ]);

                return $response;
            }

            $friendly = [403, 404, 409, 429, 503];
            if (! app()->hasDebugModeEnabled()) {
                $friendly[] = 500;
            }

            if (in_array($status, $friendly, true)) {
                return Inertia::render('error', [
                    'status' => $status,
                    'correlationId' => Audit::correlationId(),
                ])->toResponse($request)->setStatusCode($status);
            }

            return $response;
        });
    })->create();
