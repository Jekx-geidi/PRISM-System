<?php

namespace App\Http\Middleware;

use App\Support\Audit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * One server-generated correlation ID per request, shared by logs, audit events and error JSON.
 * Client-supplied IDs are ignored so they cannot be used to forge audit trails.
 */
class AssignCorrelationId
{
    public function handle(Request $request, Closure $next): Response
    {
        Context::add('correlation_id', (string) Str::uuid());

        $response = $next($request);
        $response->headers->set('X-Correlation-Id', Audit::correlationId());

        return $response;
    }
}
