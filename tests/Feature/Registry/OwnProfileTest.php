<?php

namespace Tests\Feature\Registry;

use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * PRD R02: resident sees own profile only.
 */
class OwnProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_resident_sees_their_own_registry_summary(): void
    {
        $resident = Resident::factory()->withAccount()->create(['given_name' => 'Ana', 'family_name' => 'Lopez']);

        $this->actingAs($resident->user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('profile/show')
                ->where('resident.given_name', 'Ana')
                ->where('resident.reference', $resident->reference)
                ->where('resident.residency_status', 'pending')
                ->missing('resident.user_id')
                ->missing('resident.verified_by'));
    }

    public function test_profile_ignores_any_resident_id_in_the_request(): void
    {
        $self = Resident::factory()->withAccount()->create();
        $other = Resident::factory()->withAccount()->create();

        $this->actingAs($self->user)
            ->get(route('profile.show', ['resident' => $other->id]))
            ->assertInertia(fn (AssertableInertia $page) => $page->where('resident.reference', $self->reference));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));
    }
}
