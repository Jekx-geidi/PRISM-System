<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Backend.md: registry is secretary-only. Inaccessible object IDs return 404, not 403.
 * Admin role grants account administration only, never resident content (SECURITY.md).
 */
class ResidentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Secretary);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Secretary);
    }

    public function view(User $user, Resident $resident): Response
    {
        return $user->hasRole(Role::Secretary) ? Response::allow() : Response::denyAsNotFound();
    }

    public function update(User $user, Resident $resident): Response
    {
        return $this->view($user, $resident);
    }

    public function decide(User $user, Resident $resident): Response
    {
        return $this->view($user, $resident);
    }
}
