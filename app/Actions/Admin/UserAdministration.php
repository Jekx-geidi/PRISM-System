<?php

namespace App\Actions\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Account administration (Backend.md /admin/users). Callers must already have checked that the
 * actor is an admin acting on someone else; this class enforces data invariants:
 * staff-only role grants, documented approval for multi-role, and at least one active admin.
 */
final class UserAdministration
{
    /**
     * @param  list<Role>  $roles  staff roles only
     */
    public function invite(string $name, string $email, array $roles, bool $approvalDocumented): User
    {
        $this->assertStaffRoles($roles, $approvalDocumented);

        $user = DB::transaction(function () use ($name, $email, $roles, $approvalDocumented) {
            $user = User::query()->create([
                'name' => $name,
                'email' => Str::lower($email),
                // Unusable random password: the invitee sets their own via the emailed link.
                'password' => Str::password(64),
            ]);

            foreach ($roles as $role) {
                $user->grantRole($role);
            }

            Audit::record('user.invited', 'user', $user->id, reasonCode: count($roles) > 1 && $approvalDocumented ? 'multi_role_documented' : null);

            return $user;
        });

        // Send after commit so a rollback never leaves a live invitation link.
        Password::broker()->sendResetLink(['email' => $user->email]);

        return $user;
    }

    /**
     * Replace the user's staff roles. The resident role, if any, is kept.
     *
     * @param  list<Role>  $roles  staff roles only
     */
    public function changeStaffRoles(User $user, array $roles, bool $approvalDocumented): void
    {
        $this->assertStaffRoles($roles, $approvalDocumented, allowEmpty: true);

        DB::transaction(function () use ($user, $roles, $approvalDocumented) {
            $current = $user->fresh()->roleNames();
            $losesAdmin = in_array(Role::Admin, $current, true) && ! in_array(Role::Admin, $roles, true);

            if ($losesAdmin) {
                $this->assertAnotherActiveAdminExists($user);
            }

            foreach ($current as $role) {
                if ($role->isStaff() && ! in_array($role, $roles, true)) {
                    $user->revokeRole($role);
                }
            }
            foreach ($roles as $role) {
                $user->grantRole($role);
            }

            Audit::record('user.roles_changed', 'user', $user->id, reasonCode: count($roles) > 1 && $approvalDocumented ? 'multi_role_documented' : null);
        });
    }

    public function setDisabled(User $user, bool $disabled): void
    {
        DB::transaction(function () use ($user, $disabled) {
            $locked = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($disabled === $locked->isDisabled()) {
                return;
            }

            if ($disabled && $locked->hasRole(Role::Admin)) {
                $this->assertAnotherActiveAdminExists($locked);
            }

            $locked->forceFill(['disabled_at' => $disabled ? now() : null])->save();

            if ($disabled) {
                // Revoke existing sessions immediately (SECURITY.md session revocation).
                DB::table('sessions')->where('user_id', $locked->id)->delete();
            }

            Audit::record($disabled ? 'user.disabled' : 'user.enabled', 'user', $locked->id);
        });
    }

    /**
     * @param  list<Role>  $roles
     */
    private function assertStaffRoles(array $roles, bool $approvalDocumented, bool $allowEmpty = false): void
    {
        if (! $allowEmpty && $roles === []) {
            throw ValidationException::withMessages(['roles' => __('Choose at least one staff role.')]);
        }

        foreach ($roles as $i => $role) {
            if (! $role->isStaff()) {
                throw ValidationException::withMessages(["roles.$i" => __('Only staff roles can be assigned here.')]);
            }
        }

        if (count($roles) > 1 && ! $approvalDocumented) {
            throw ValidationException::withMessages([
                'approval_documented' => __('Confirm that the multi-role approval is documented.'),
            ]);
        }
    }

    private function assertAnotherActiveAdminExists(User $except): void
    {
        // Lock the other active admins' rows (Postgres forbids FOR UPDATE with aggregates).
        $otherIds = User::query()
            ->whereKeyNot($except->id)
            ->whereNull('disabled_at')
            ->whereHas('roles', fn ($q) => $q->where('name', Role::Admin->value))
            ->lockForUpdate()
            ->pluck('id')
            ->all();

        if (count($otherIds) === 0) {
            throw ValidationException::withMessages([
                'roles' => __('At least one active administrator must remain.'),
            ]);
        }
    }
}
