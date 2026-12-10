<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

/**
 * Account administration. Admin role grants account management only (SECURITY.md),
 * and never over one's own account (no self escalation / self lock-out).
 */
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->hasRole(Role::Admin);
    }

    public function create(User $actor): bool
    {
        return $actor->hasRole(Role::Admin);
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->hasRole(Role::Admin) && $actor->id !== $target->id;
    }

    /**
     * PRD R14: admin sets working hours and absences for any staff account, including their own.
     */
    public function manageSchedule(User $actor, User $target): bool
    {
        return $actor->hasRole(Role::Admin) && $target->isStaff();
    }
}
