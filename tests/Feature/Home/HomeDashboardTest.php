<?php

namespace Tests\Feature\Home;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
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
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('home')
                ->where('resident.residency_status', Resident::VERIFIED)
                ->has('recentRequests', 3)
                ->has('recentRequests.0', fn (AssertableInertia $row) => $row
                    ->hasAll(['id', 'reference', 'type', 'status', 'created_at']))
                ->where('queues', [])
                ->where('accounts', null));
    }

    public function test_secretary_sees_queue_counts_and_no_resident_requests(): void
    {
        CertificateRequest::factory()->count(2)->create();

        $this->actingAs(User::factory()->withRole(Role::Secretary)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('recentRequests', [])
                ->where('queues.1', ['key' => 'certificates_submitted', 'count' => 2]));
    }

    public function test_captain_sees_the_approval_queue(): void
    {
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs(User::factory()->withRole(Role::Captain)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('queues', [['key' => 'certificates_under_review', 'count' => 1]]));
    }

    public function test_admin_sees_account_counts_only(): void
    {
        $admin = User::factory()->withRole(Role::Admin)->withTwoFactor()->create();
        User::factory()->withRole(Role::Secretary)->disabled()->create();
        CertificateRequest::factory()->create();

        $this->actingAs($admin)->get(route('home.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('queues', [])
                ->where('recentRequests', [])
                ->where('accounts.disabled', 1)
                ->has('accounts.staff'));
    }

    public function test_councilor_has_no_queues_yet(): void
    {
        $this->actingAs(User::factory()->withRole(Role::Councilor)->withTwoFactor()->create())
            ->get(route('home.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('queues', [])
                ->where('accounts', null));
    }
}
