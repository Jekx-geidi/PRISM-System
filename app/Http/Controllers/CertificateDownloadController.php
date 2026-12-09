<?php

namespace App\Http\Controllers;

use App\Models\CertificateRequest;
use App\Support\Audit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Backend.md: private download for the owner or secretary/captain; issued and not revoked only.
 */
class CertificateDownloadController extends Controller
{
    public function show(CertificateRequest $certificateRequest): StreamedResponse
    {
        Gate::authorize('download', $certificateRequest);

        $certificate = $certificateRequest->certificate;

        if ($certificate === null || $certificate->isRevoked() || $certificateRequest->status !== CertificateRequest::ISSUED) {
            abort(404);
        }

        $disk = Storage::disk('local');
        abort_unless($disk->exists($certificate->storage_key), 404);

        Audit::record('certificate.downloaded', 'certificate', $certificate->id);

        return $disk->download($certificate->storage_key, $certificate->serial.'.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
