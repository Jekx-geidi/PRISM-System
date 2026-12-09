<?php

namespace App\Actions\Registry;

use App\Enums\ResidencyRejectionReason;
use App\Models\Resident;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Residency state transitions. Each runs in a transaction with the row locked (UF.md),
 * and refuses to act on anything other than a pending record (409).
 */
final class ResidencyDecisions
{
    public function verify(Resident $resident, User $actor): void
    {
        DB::transaction(function () use ($resident, $actor) {
            $locked = $this->lockPending($resident);
            $locked->residency_status = Resident::VERIFIED;
            $locked->verified_by = $actor->id;
            $locked->verified_at = now();
            $locked->save();

            Audit::record('resident.verified', 'resident', $locked->id, from: Resident::PENDING, to: Resident::VERIFIED);
        });
    }

    public function reject(Resident $resident, ResidencyRejectionReason $reason): void
    {
        DB::transaction(function () use ($resident, $reason) {
            $locked = $this->lockPending($resident);
            $locked->residency_status = Resident::REJECTED;
            $locked->save();

            Audit::record('resident.rejected', 'resident', $locked->id, from: Resident::PENDING, to: Resident::REJECTED, reasonCode: $reason->value);
        });
    }

    /**
     * Move a self-registered account onto an existing registry record (decision 1),
     * verify that record, and close the duplicate registration.
     */
    public function link(Resident $registration, string $targetReference, User $actor): void
    {
        DB::transaction(function () use ($registration, $targetReference, $actor) {
            $source = $this->lockPending($registration);

            $target = Resident::query()->where('reference', $targetReference)->lockForUpdate()->first();
            if ($target === null || $target->id === $source->id) {
                throw ValidationException::withMessages(['target_reference' => __('No matching registry record.')]);
            }
            if ($target->user_id !== null) {
                throw ValidationException::withMessages(['target_reference' => __('That record is already linked to an account.')]);
            }
            if ($target->residency_status === Resident::REJECTED) {
                throw ValidationException::withMessages(['target_reference' => __('That record was rejected.')]);
            }

            $userId = $source->user_id;
            $source->user_id = null;
            $source->residency_status = Resident::REJECTED;
            $source->save();

            $fromStatus = $target->residency_status;
            $target->user_id = $userId;
            $target->residency_status = Resident::VERIFIED;
            $target->verified_by = $actor->id;
            $target->verified_at = now();
            $target->save();

            Audit::record('resident.rejected', 'resident', $source->id, from: Resident::PENDING, to: Resident::REJECTED, reasonCode: ResidencyRejectionReason::DuplicateMerged->value);
            Audit::record('resident.linked', 'resident', $target->id, from: $fromStatus, to: Resident::VERIFIED);
        });
    }

    private function lockPending(Resident $resident): Resident
    {
        $locked = Resident::query()->whereKey($resident->id)->lockForUpdate()->firstOrFail();

        if ($locked->residency_status !== Resident::PENDING) {
            abort(409, __('This record is no longer pending. Refresh and try again.'));
        }

        return $locked;
    }
}
