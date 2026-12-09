<?php

namespace Tests\Feature\Staff;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * UIS staff nav "Work": queues for the signed-in role, with counts only.
 */
class WorkHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_secretary_sees_registry_and_certificate_queues(): void
    {
        Resident::factory()->create();
        CertificateRequest::factory()->count(2)->create();
        CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs(User::factory()->withRole(Role::Secretary)->withTwoFactor()->create())
            ->get(route('staff.work'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('staff/work')
                ->where('queues', [
                    ['key' => 'pending_residents', 'count' => 1],
                    ['key' => 'certificates_submitted', 'count' => 2],
                    ['key' => 'certificates_approved', 'count' => 1],
                ]));
    }

    public function test_captain_sees_only_the_approval_queue(): void
    {
        CertificateRequest::factory()->create();
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs(User::factory()->withRole(Role::Captain)->withTwoFactor()->create())
            ->get(route('staff.work'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('queues', [
                    ['key' => 'certificates_under_review', 'count' => 1],
                ]));
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function otherRoles(): array
    {
        return ['resident' => [Role::Resident], 'admin' => [Role::Admin], 'councilor' => [Role::Councilor]];
    }

    #[DataProvider('otherRoles')]
    public function test_other_roles_are_forbidden(Role $role): void
    {
        $this->actingAs(User::factory()->withRole($role)->withTwoFactor()->create())
            ->get(route('staff.work'))
            ->assertForbidden();
    }
}
