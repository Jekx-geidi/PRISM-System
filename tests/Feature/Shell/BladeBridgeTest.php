<?php

namespace Tests\Feature\Shell;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * While React and Blade screens coexist, Inertia visits to a Blade page must become full-page loads.
 */
class BladeBridgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_inertia_visit_to_a_blade_page_asks_for_a_full_page_load(): void
    {
        $this->get('/', ['X-Inertia' => 'true'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', url('/'));
    }

    public function test_normal_browser_visit_to_a_blade_page_is_untouched(): void
    {
        $this->get('/')->assertOk()->assertViewIs('welcome');
    }

    public function test_inertia_visits_to_inertia_pages_are_untouched(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($resident->user)
            ->get(route('profile.show'), ['X-Inertia' => 'true', 'X-Inertia-Version' => (string) app(HandleInertiaRequests::class)->version(request())])
            ->assertOk()
            ->assertHeader('X-Inertia', 'true');
    }
}
