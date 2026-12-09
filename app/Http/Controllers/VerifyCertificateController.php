<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * PRD R11, UIS /verify/{token}: public, rate limited, minimal metadata. Looks up the SHA-256 hash of
 * the token; never shows the holder's name, purpose or revocation reason.
 */
class VerifyCertificateController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $certificate = Certificate::query()
            ->with('request.type:id,name')
            ->where('token_hash', Certificate::hashToken($token))
            ->first();

        $result = $certificate === null
            ? ['status' => 'not_found']
            : [
                'status' => $certificate->isRevoked() ? 'revoked' : 'valid',
                'serial' => $certificate->serial,
                'type' => $certificate->request->type->name,
                'issued_at' => $certificate->issued_at->toIso8601String(),
                'revoked_at' => $certificate->revoked_at?->toIso8601String(),
            ];

        $response = Inertia::render('verify', ['result' => $result])->toResponse($request);
        $response->setStatusCode($certificate === null ? 404 : 200);
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
