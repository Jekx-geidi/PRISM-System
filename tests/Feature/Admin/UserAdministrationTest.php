<?php

namespace Tests\Feature\Admin;

use App\Actions\Admin\UserAdministration;
use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Backend.md /admin/users, SECURITY.md: no self escalation, protect last admin,
 * multi-role grants need documented approval.
 */
class UserAdministrationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->withRole(Role::Admin)->withTwoFactor()->create();
    }

    public function test_admin_sees_accounts_and_roles(): void
    {
        $admin = $this->admin();
        User::factory()->withRole(Role::Secretary)->create(['name' => 'Sec Retary']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('admin/users/index')
                ->has('users.data', 2));
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function nonAdminRoles(): array
    {
        return [
            'resident' => [Role::Resident],
            'secretary' => [Role::Secretary],
            'captain' => [Role::Captain],
            'councilor' => [Role::Councilor],
        ];
    }

    #[DataProvider('nonAdminRoles')]
    public function test_only_admin_can_manage_accounts(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();
        $target = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [
            'name' => 'X', 'email' => 'x@example.test', 'roles' => ['admin'],
        ])->assertForbidden();
        $this->actingAs($user)->patch(route('admin.users.update', $target), ['roles' => ['admin']])->assertForbidden();
    }

    public function test_admin_invites_staff_who_receive_a_password_setup_link(): void
    {
        Notification::fake();

        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'Clara Secretary',
                'email' => 'Clara@Example.test',
                'roles' => ['secretary'],
            ])
            ->assertRedirect();

        $invited = User::query()->where('email', 'clara@example.test')->sole();
        $this->assertSame([Role::Secretary], $invited->roleNames());
        $this->assertNull($invited->email_verified_at);
        Notification::assertSentTo($invited, ResetPassword::class);
        $this->assertSame(1, AuditEvent::query()->where('action', 'user.invited')->where('resource_id', $invited->id)->count());
    }

    public function test_invite_cannot_grant_the_resident_role_or_unknown_roles(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), ['name' => 'A', 'email' => 'a@example.test', 'roles' => ['resident']])
            ->assertSessionHasErrors('roles.0');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), ['name' => 'B', 'email' => 'b@example.test', 'roles' => ['superuser']])
            ->assertSessionHasErrors('roles.0');
    }

    public function test_multiple_staff_roles_require_documented_approval(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), ['name' => 'C', 'email' => 'c@example.test', 'roles' => ['secretary', 'councilor']])
            ->assertSessionHasErrors('approval_documented');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'C', 'email' => 'c@example.test', 'roles' => ['secretary', 'councilor'], 'approval_documented' => '1',
            ])
            ->assertSessionHasNoErrors();

        $event = AuditEvent::query()->where('action', 'user.invited')->sole();
        $this->assertSame('multi_role_documented', $event->reason_code);
    }

    public function test_admin_changes_staff_roles(): void
    {
        $target = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.users.update', $target), ['roles' => ['captain']])
            ->assertRedirect();

        $this->assertSame([Role::Captain], $target->fresh()->roleNames());
        $this->assertSame(1, AuditEvent::query()->where('action', 'user.roles_changed')->count());
    }

    public function test_submitting_the_role_form_with_no_boxes_ticked_removes_staff_roles(): void
    {
        $target = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.users.update', $target), ['roles_submitted' => '1'])
            ->assertRedirect();

        $this->assertSame([], $target->fresh()->roleNames());
    }

    public function test_changing_staff_roles_keeps_the_resident_role(): void
    {
        $target = User::factory()->withRole(Role::Resident)->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.users.update', $target), ['roles' => ['councilor']])
            ->assertRedirect();

        $this->assertEqualsCanonicalizing([Role::Resident, Role::Councilor], $target->fresh()->roleNames());
    }

    public function test_admin_cannot_change_their_own_roles_or_disable_themselves(): void
    {
        $admin = $this->admin();
        $this->admin(); // a second admin exists, so this is about self-escalation, not last-admin

        $this->actingAs($admin)
            ->patch(route('admin.users.update', $admin), ['roles' => ['admin', 'captain'], 'approval_documented' => '1'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.users.update', $admin), ['disabled' => true])
            ->assertForbidden();
    }

    public function test_guard_refuses_to_demote_the_last_active_admin(): void
    {
        $only = User::factory()->withRole(Role::Admin)->create();

        $this->expectException(ValidationException::class);
        app(UserAdministration::class)->changeStaffRoles($only, [Role::Secretary], approvalDocumented: false);
    }

    public function test_guard_refuses_to_disable_the_last_active_admin(): void
    {
        $only = User::factory()->withRole(Role::Admin)->create();
        User::factory()->withRole(Role::Admin)->disabled()->create();

        $this->expectException(ValidationException::class);
        app(UserAdministration::class)->setDisabled($only, true);
    }

    public function test_admin_can_demote_another_admin_while_one_remains(): void
    {
        $actor = $this->admin();
        $other = $this->admin();

        $this->actingAs($actor)->patch(route('admin.users.update', $other), ['roles' => ['secretary']])->assertRedirect();

        $this->assertSame([Role::Secretary], $other->fresh()->roleNames());
    }

    public function test_disabling_a_user_is_audited_and_reversible(): void
    {
        $target = User::factory()->withRole(Role::Secretary)->create();
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.users.update', $target), ['disabled' => true])->assertRedirect();
        $this->assertTrue($target->fresh()->isDisabled());

        $this->actingAs($admin)->patch(route('admin.users.update', $target), ['disabled' => false])->assertRedirect();
        $this->assertFalse($target->fresh()->isDisabled());

        $this->assertSame(['user.disabled', 'user.enabled'], AuditEvent::query()->orderBy('created_at')->pluck('action')->all());
    }

    public function test_accepting_an_invite_by_setting_a_password_verifies_the_email(): void
    {
        $invited = User::factory()->unverified()->withRole(Role::Secretary)->create();
        $token = Password::broker()->createToken($invited);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $invited->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->assertNotNull($invited->fresh()->email_verified_at);
    }
}
