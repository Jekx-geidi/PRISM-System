<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Service;
use App\Models\User;

/**
 * Service catalog and staff assignments (PRD R13): admin only.
 */
class ServicePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->hasRole(Role::Admin);
    }

    public function create(User $actor): bool
    {
        return $actor->hasRole(Role::Admin);
    }

    public function update(User $actor, Service $service): bool
    {
        return $actor->hasRole(Role::Admin);
    }
}
