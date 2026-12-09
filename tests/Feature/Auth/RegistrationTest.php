<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

/**
 * PRD R01 / decision 1: registration creates a resident-only account with a pending
 * resident record that staff later verify.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    /**
     * @return array<string, mixed>
     */
    private function validInput(array $overrides = []): array
    {
        return [
            'given_name' => 'Maria',
            'family_name' => 'Santos',
            'email' => 'maria.santos@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'privacy_acknowledged' => '1',
            ...$overrides,
        ];
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_new_resident_can_register(): void
    {
        $response = $this->post(route('register.store'), $this->validInput());

        $this->assertAuthenticated();
        $response->assertRedirect(config('fortify.home'));
    }

    public function test_registration_creates_a_pending_resident_record_linked_to_the_account(): void
    {
        $this->post(route('register.store'), $this->validInput());

        $user = User::query()->where('email', 'maria.santos@example.test')->sole();
        $resident = Resident::query()->where('user_id', $user->id)->sole();

        $this->assertSame('Maria', $resident->given_name);
        $this->assertSame('Santos', $resident->family_name);
        $this->assertSame('pending', $resident->residency_status);
        $this->assertSame('Maria Santos', $user->name);
    }

    public function test_registered_account_has_only_the_resident_role(): void
    {
        $this->post(route('register.store'), $this->validInput(['role' => 'admin', 'roles' => ['captain']]));

        $user = User::query()->where('email', 'maria.santos@example.test')->sole();

        $this->assertSame([Role::Resident], $user->roleNames());
    }

    public function test_privacy_notice_must_be_acknowledged(): void
    {
        $this->post(route('register.store'), $this->validInput(['privacy_acknowledged' => null]))
            ->assertSessionHasErrors('privacy_acknowledged');

        $this->assertGuest();
    }

    public function test_given_and_family_names_are_required(): void
    {
        $this->post(route('register.store'), $this->validInput(['given_name' => '', 'family_name' => '']))
            ->assertSessionHasErrors(['given_name', 'family_name']);
    }

    public function test_registration_is_audited_without_personal_details(): void
    {
        $this->post(route('register.store'), $this->validInput());

        $event = AuditEvent::query()->where('action', 'resident.registered')->sole();
        $this->assertSame('resident', $event->resource_type);
        $this->assertSame('pending', $event->to_status);
        $this->assertStringNotContainsString('Maria', json_encode($event->toArray()));
    }
}
