<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * PRD R03, UF.md. Residents act on their own requests only; secretary and captain work the queue.
 * Inaccessible object IDs return 404.
 */
class CertificateRequestPolicy
{
    public function create(User $user): Response
    {
        if (! $user->hasRole(Role::Resident)) {
            return Response::deny(__('Only residents can request certificates.'));
        }

        return $user->resident?->isVerified()
            ? Response::allow()
            : Response::deny(__('Your residency must be verified by the barangay before you can request certificates.'));
    }

    public function viewOwn(User $user, CertificateRequest $request): Response
    {
        return $this->owns($user, $request) ? Response::allow() : Response::denyAsNotFound();
    }

    public function viewQueue(User $user): bool
    {
        return $user->hasAnyRole([Role::Secretary, Role::Captain]);
    }

    public function review(User $user, CertificateRequest $request): Response
    {
        return $this->viewQueue($user) ? Response::allow() : Response::denyAsNotFound();
    }

    public function download(User $user, CertificateRequest $request): Response
    {
        return $this->owns($user, $request) || $this->viewQueue($user) ? Response::allow() : Response::denyAsNotFound();
    }

    private function owns(User $user, CertificateRequest $request): bool
    {
        return $user->hasRole(Role::Resident)
            && $user->resident !== null
            && $user->resident->id === $request->resident_id;
    }
}
