<?php

namespace Tests\Feature\Certificates;

use App\Models\CertificateType;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * UXS "choose service": active certificate types with their requirements.
 */
class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_only_active_certificate_types(): void
    {
        $user = Resident::factory()->withAccount()->verified()->create()->user;
        CertificateType::factory()->create(['name' => 'Certificate of Residency']);
        CertificateType::factory()->inactive()->create(['name' => 'Retired type']);

        $this->actingAs($user)->get(route('services.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('services/index')
                ->has('certificateTypes', 1)
                ->where('certificateTypes.0.name', 'Certificate of Residency')
                ->where('canRequest', true));
    }

    public function test_pending_resident_sees_services_but_cannot_request(): void
    {
        $user = Resident::factory()->withAccount()->create()->user;

        $this->actingAs($user)->get(route('services.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('canRequest', false));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('services.index'))->assertRedirect(route('login'));
    }
}
