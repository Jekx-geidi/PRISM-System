<?php

namespace Tests\Feature\Home;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UIS /home per role: resident sees own status and latest requests; staff see their queues;
 * admin sees account counts. Nobody sees another resident's records here.
 */
class HomeDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_resident_sees_own_three_latest_requests(): void
    {
        $resident = Resident::factory()->withAccount()->verified()->create();
        CertificateRequest::factory()->count(4)->create(['resident_id' => $resident->id]);
        CertificateRequest::factory()->create();

        $this->actingAs($resident->user)->get(route('home.show'))
            ->assertOk()
            ->assertViewIs('home.resident')
            ->assertViewHas('resident.residency_status', Resident::VERIFIED)
            ->assertViewHas('recentRequests', fn (array $rows) => count($rows) === 3
                && array_keys($rows[0]) === ['id', 'reference', 'type', 'status', 'created_at'])
            ->assertViewHas('queues', [])
            ->assertViewHas('accounts', null)
            ->assertSee('Paknaan PRISMS')
            ->assertSee('View history');
    }

    public function test_resident_never_sees_another_residents_request(): void
    {
        $resident = Resident::factory()->withAccount()->verified()->create();
        $other = CertificateRequest::factory()->create();

        $this->actingAs($resident->user)->get(route('home.show'))
            ->assertOk()
            ->assertDontSee($other->reference)
            ->assertSee('No existing document requests');
    }

    public function test_pending_resident_sees_the_verification_card(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($resident->user)->get(route('home.show'))
            ->assertOk()
            ->assertSee('Residency verification')
            ->assertSee($resident->reference);
    }

    public function test_secretary_sees_queue_counts_and_no_resident_requests(): void
    {
        CertificateRequest::factory()->count(2)->create();

        $this->actingAs(User::factory()->withRole(Role::Secretary)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertOk()
            ->assertViewIs('home.staff')
            ->assertViewHas('recentRequests', [])
            ->assertViewHas('queues', fn (array $queues) => $queues[1] === ['key' => 'certificates_submitted', 'count' => 2])
            ->assertSee('Requests to review')
            ->assertSee('Barangay Secretary');
    }

    public function test_captain_sees_the_approval_queue(): void
    {
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs(User::factory()->withRole(Role::Captain)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertViewHas('queues', [['key' => 'certificates_under_review', 'count' => 1]])
            ->assertSee('Awaiting your approval');
    }

    public function test_admin_sees_account_counts_only(): void
    {
        $admin = User::factory()->withRole(Role::Admin)->withTwoFactor()->create();
        User::factory()->withRole(Role::Secretary)->disabled()->create();
        CertificateRequest::factory()->create();

        $this->actingAs($admin)->get(route('home.show'))
            ->assertViewHas('queues', [])
            ->assertViewHas('recentRequests', [])
            ->assertViewHas('accounts.disabled', 1)
            ->assertViewHas('accounts.staff')
            ->assertSee('Manage accounts');
    }

    public function test_councilor_has_no_queues_yet(): void
    {
        $this->actingAs(User::factory()->withRole(Role::Councilor)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertViewHas('queues', [])
            ->assertViewHas('accounts', null)
            ->assertSee('No assigned work yet');
    }
}
