<?php

namespace Tests\Feature\Shell;

use App\Enums\Role;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * PRD R09 mobile shell; Frontend.md: server supplies minimal capabilities and user data.
 */
class ShellTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_user_props_are_minimal(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($resident->user)
            ->get(route('profile.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('auth.user.id', $resident->user->id)
                ->where('auth.user.roles', ['resident'])
                ->where('auth.user.residency_status', 'pending')
                ->missing('auth.user.password')
                ->missing('auth.user.two_factor_secret')
                ->missing('auth.user.remember_token')
                ->missing('auth.user.created_at')
                ->where('auth.can.manageRegistry', false)
                ->where('auth.can.reviewCertificates', false)
                ->where('auth.can.manageAccounts', false));
    }

    public function test_capabilities_reflect_roles(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->withTwoFactor()->create();

        $this->actingAs($secretary)
            ->get(route('staff.work'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('auth.can.manageRegistry', true)
                ->where('auth.can.reviewCertificates', true)
                ->where('auth.can.manageAccounts', false)
                ->where('auth.user.is_staff', true));
    }

    public function test_guest_pages_render_without_app_navigation(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login')
            ->assertDontSee('aria-label="Main"', false);
    }

    public function test_welcome_page_offers_login_and_registration_to_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('welcome')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertSee('do not enter real personal information');
    }

    public function test_welcome_page_has_an_installed_app_splash(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-splash', false)
            ->assertSee('standalone:grid', false);
    }

    public function test_welcome_page_sends_signed_in_users_home(): void
    {
        $user = User::factory()->withRole(Role::Resident)->create();

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('Go to Home')
            ->assertDontSee('Create an account');
    }

    public function test_after_login_users_land_on_home(): void
    {
        $user = User::factory()->withRole(Role::Resident)->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/home');
    }

    public function test_forbidden_pages_render_the_error_page_with_navigation(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($resident->user)
            ->get(route('staff.residents.index'))
            ->assertForbidden()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('error')
                ->where('status', 403));
    }

    public function test_json_errors_include_correlation_id(): void
    {
        $resident = Resident::factory()->withAccount()->create();

        $response = $this->actingAs($resident->user)->getJson(route('staff.residents.index'));

        $response->assertForbidden()->assertJsonStructure(['message', 'correlation_id']);
        $this->assertSame($response->headers->get('X-Correlation-Id'), $response->json('correlation_id'));
    }

    public function test_web_manifest_matches_frontend_spec(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

        $this->assertSame('Project PRISM', $manifest['name']);
        $this->assertSame('PRISM', $manifest['short_name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('/home', $manifest['start_url']);
        $sizes = array_column($manifest['icons'], 'sizes');
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);
        $this->assertContains('maskable', array_column($manifest['icons'], 'purpose'));
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
    }

    public function test_service_worker_never_caches_authenticated_routes(): void
    {
        $sw = (string) file_get_contents(public_path('sw.js'));

        // Only hashed build assets and the offline page may be cached.
        $this->assertStringContainsString("'/offline.html'", $sw);
        $this->assertStringContainsString("'/build/'", $sw);
        $this->assertStringNotContainsString('/api/', $sw);
    }
}
