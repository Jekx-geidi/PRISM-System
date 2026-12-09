<?php

namespace App\Actions\Certificates;

use App\Enums\CertificateAction;
use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\User;
use App\Support\Audit;
use App\Support\Reference;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Backend.md: the PDF must be generated and stored before the issued transition; if the
 * transaction fails afterwards, the orphan file is removed.
 */
final class CertificateIssuer
{
    public function __construct(private readonly CertificatePdf $pdf) {}

    public function issue(CertificateRequest $request, int $version, User $actor): void
    {
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $serial = Reference::make('CERT', 10);
        $key = 'certificates/'.Str::uuid().'.pdf';
        $disk = Storage::disk('local');

        try {
            $bytes = $this->pdf->render($request->fresh() ?? $request, $serial, route('verify.show', $token));
            $stored = $disk->put($key, $bytes);
        } catch (Throwable $e) {
            Log::error('Certificate PDF generation failed', ['request_id' => $request->id, 'correlation_id' => Audit::correlationId(), 'exception' => $e::class]);
            $stored = false;
        }

        if (! $stored) {
            $disk->delete($key);
            abort(503, __('The certificate could not be generated. Try again later.'));
        }

        try {
            DB::transaction(function () use ($request, $version, $actor, $token, $serial, $key) {
                $locked = CertificateRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
                $action = CertificateAction::Issue;

                if ($locked->status !== $action->fromStatus() || $locked->version !== $version) {
                    abort(409, __('This request has changed since you opened it. Refresh and try again.'));
                }

                $certificate = new Certificate;
                $certificate->request_id = $locked->id;
                $certificate->serial = $serial;
                $certificate->token_hash = Certificate::hashToken($token);
                $certificate->storage_key = $key;
                $certificate->issued_by = $actor->id;
                $certificate->issued_at = now();
                $certificate->save();

                $locked->status = $action->toStatus();
                $locked->version = $locked->version + 1;
                $locked->save();

                Audit::record($action->auditAction(), 'certificate_request', $locked->id, from: $action->fromStatus(), to: $action->toStatus());
                CertificateWorkflow::notifyOwner($locked, $action->toStatus());
            });
        } catch (Throwable $e) {
            $disk->delete($key);

            throw $e;
        }
    }
}
