<?php

namespace App\Actions\Certificates;

use App\Enums\CertificateAction;
use App\Jobs\SendInAppNotification;
use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Support\Audit;
use Illuminate\Support\Facades\DB;

/**
 * Certificate request transitions (UF.md). Each locks the row, checks the expected state and
 * version (409 when stale), bumps the version and records an audit event.
 */
final class CertificateWorkflow
{
    public function submit(Resident $resident, string $typeId, string $purpose): CertificateRequest
    {
        return DB::transaction(function () use ($resident, $typeId, $purpose) {
            $request = new CertificateRequest(['certificate_type_id' => $typeId, 'purpose' => $purpose]);
            $request->resident_id = $resident->id;
            $request->save();

            Audit::record('certificate_request.submitted', 'certificate_request', $request->id, to: CertificateRequest::SUBMITTED);

            return $request;
        });
    }

    public function resubmit(CertificateRequest $request, int $version, string $purpose): void
    {
        $this->transition($request, $version, CertificateRequest::NEEDS_CORRECTION, CertificateRequest::SUBMITTED, 'certificate_request.resubmitted', function (CertificateRequest $locked) use ($purpose) {
            $locked->purpose = $purpose;
            $locked->reason = null;
        });
    }

    /**
     * Secretary/captain review steps. The caller has already checked the actor holds $action->role().
     */
    public function apply(CertificateRequest $request, CertificateAction $action, int $version, ?string $reason): void
    {
        $this->transition($request, $version, $action->fromStatus(), $action->toStatus(), $action->auditAction(), function (CertificateRequest $locked) use ($action, $reason) {
            $locked->reason = $action->requiresReason() ? $reason : null;

            if ($action === CertificateAction::Revoke) {
                $certificate = Certificate::query()->where('request_id', $locked->id)->lockForUpdate()->firstOrFail();
                $certificate->revoked_at = now();
                $certificate->revoked_reason = $reason;
                $certificate->save();
            }
        }, $action->reasonCode());

        self::notifyOwner($request, $action->toStatus());
    }

    /**
     * PRD R12: tell the requesting resident about a staff status change. Queued after commit.
     */
    public static function notifyOwner(CertificateRequest $request, string $status): void
    {
        $userId = Resident::query()->whereKey($request->resident_id)->value('user_id');

        if (is_string($userId)) {
            SendInAppNotification::dispatch($userId, 'certificate_request.'.$status, 'certificate_request', $request->id);
        }
    }

    /**
     * @param  (callable(CertificateRequest): void)|null  $mutate
     */
    private function transition(CertificateRequest $request, int $version, string $from, string $to, string $action, ?callable $mutate = null, ?string $reasonCode = null): CertificateRequest
    {
        return DB::transaction(function () use ($request, $version, $from, $to, $action, $mutate, $reasonCode) {
            $locked = CertificateRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== $from || $locked->version !== $version) {
                abort(409, __('This request has changed since you opened it. Refresh and try again.'));
            }

            if ($mutate !== null) {
                $mutate($locked);
            }
            $locked->status = $to;
            $locked->version = $locked->version + 1;
            $locked->save();

            Audit::record($action, 'certificate_request', $locked->id, from: $from, to: $to, reasonCode: $reasonCode);

            return $locked;
        });
    }
}
