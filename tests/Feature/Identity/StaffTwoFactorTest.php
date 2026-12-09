<?php

namespace Tests\Feature\Identity;

use App\Enums\Role;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SECURITY.md: staff MFA before pilot. Staff areas require confirmed two-factor authentication.
 */
class StaffTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    public function test_secretary_without_two_factor_is_sent_to_security_settings(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($secretary)
            ->get(route('staff.residents.index'))
            ->assertRedirect(route('security.edit'));
    }

    public function test_admin_without_two_factor_cannot_manage_accounts(): void
    {
        $admin = User::factory()->withRole(Role::Admin)->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.update', User::factory()->create()), ['disabled' => true])
            ->assertRedirect(route('security.edit'));
    }

    public function test_staff_object_routes_also_require_two_factor(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->create();
        $resident = Resident::factory()->create();

        $this->actingAs($secretary)
            ->post(route('staff.residents.verify', $resident))
            ->assertRedirect(route('security.edit'));

        $this->assertSame(Resident::PENDING, $resident->fresh()->residency_status);
    }

    public function test_staff_with_two_factor_proceed(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->withTwoFactor()->create();

        $this->actingAs($secretary)->get(route('staff.residents.index'))->assertOk();
    }

    public function test_residents_do_not_need_two_factor(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($resident->user)->get(route('profile.show'))->assertOk();
    }

    public function test_json_requests_get_403_instead_of_redirect(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($secretary)
            ->getJson(route('staff.residents.index'))
            ->assertForbidden();
    }
}
