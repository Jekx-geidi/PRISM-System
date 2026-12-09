<?php

namespace Tests\Feature\Registry;

use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\Household;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PRD R02 / UAT TC-02, plus residency verification (R01).
 */
class ResidentRegistryTest extends TestCase
{
    use RefreshDatabase;

    private function secretary(): User
    {
        return User::factory()->withRole(Role::Secretary)->withTwoFactor()->create();
    }

    public function test_secretary_can_search_residents_by_family_name(): void
    {
        Resident::factory()->create(['family_name' => 'Dela Cruz']);
        Resident::factory()->create(['family_name' => 'Reyes']);

        $this->actingAs($this->secretary())
            ->get(route('staff.residents.index', ['q' => 'dela']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('staff/residents/index')
                ->has('residents.data', 1)
                ->where('residents.data.0.family_name', 'Dela Cruz'));
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function nonSecretaryRoles(): array
    {
        return [
            'resident' => [Role::Resident],
            'admin' => [Role::Admin],
            'captain' => [Role::Captain],
            'councilor' => [Role::Councilor],
        ];
    }

    #[DataProvider('nonSecretaryRoles')]
    public function test_only_secretary_can_open_the_registry(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();

        $this->actingAs($user)->get(route('staff.residents.index'))->assertForbidden();
    }

    public function test_resident_opening_another_residents_record_gets_not_found(): void
    {
        $self = Resident::factory()->withAccount()->create();
        $other = Resident::factory()->create();

        $this->actingAs($self->user)->get(route('staff.residents.show', $other))->assertNotFound();
    }

    public function test_secretary_creates_resident_linked_to_household(): void
    {
        $household = Household::factory()->create();

        $this->actingAs($this->secretary())
            ->post(route('staff.residents.store'), [
                'given_name' => 'Jose',
                'family_name' => 'Rizal',
                'birth_date' => '1990-06-19',
                'household_reference' => $household->reference,
            ])
            ->assertRedirect();

        $resident = Resident::query()->where('family_name', 'Rizal')->sole();
        $this->assertSame($household->id, $resident->household_id);
        $this->assertSame(1, AuditEvent::query()->where('action', 'resident.created')->where('resource_id', $resident->id)->count());
    }

    public function test_unknown_household_reference_is_rejected(): void
    {
        $this->actingAs($this->secretary())
            ->post(route('staff.residents.store'), [
                'given_name' => 'Jose',
                'family_name' => 'Rizal',
                'household_reference' => 'HH-NOPE0000',
            ])
            ->assertSessionHasErrors('household_reference');
    }

    public function test_secretary_verifies_pending_residency(): void
    {
        $secretary = $this->secretary();
        $resident = Resident::factory()->withAccount()->create();

        $this->actingAs($secretary)->post(route('staff.residents.verify', $resident))->assertRedirect();

        $resident->refresh();
        $this->assertSame(Resident::VERIFIED, $resident->residency_status);
        $this->assertSame($secretary->id, $resident->verified_by);
        $event = AuditEvent::query()->where('action', 'resident.verified')->sole();
        $this->assertSame('pending', $event->from_status);
        $this->assertSame('verified', $event->to_status);
    }

    public function test_verifying_an_already_verified_resident_is_a_conflict(): void
    {
        $resident = Resident::factory()->verified()->create();

        $this->actingAs($this->secretary())->post(route('staff.residents.verify', $resident))->assertStatus(409);
    }

    public function test_rejection_requires_an_allowed_reason_code(): void
    {
        $resident = Resident::factory()->withAccount()->create();
        $secretary = $this->secretary();

        $this->actingAs($secretary)
            ->post(route('staff.residents.reject', $resident), ['reason_code' => 'because I said so'])
            ->assertSessionHasErrors('reason_code');

        $this->actingAs($secretary)
            ->post(route('staff.residents.reject', $resident), ['reason_code' => 'not_a_resident'])
            ->assertRedirect();

        $this->assertSame(Resident::REJECTED, $resident->fresh()->residency_status);
        $this->assertSame('not_a_resident', AuditEvent::query()->where('action', 'resident.rejected')->sole()->reason_code);
    }

    public function test_secretary_links_a_registration_to_an_existing_registry_record(): void
    {
        $registration = Resident::factory()->withAccount()->create();
        $existing = Resident::factory()->create(['user_id' => null]);
        $userId = $registration->user_id;

        $this->actingAs($this->secretary())
            ->post(route('staff.residents.link', $registration), ['target_reference' => $existing->reference])
            ->assertRedirect();

        $this->assertSame($userId, $existing->fresh()->user_id);
        $this->assertSame(Resident::VERIFIED, $existing->fresh()->residency_status);
        $this->assertNull($registration->fresh()->user_id);
        $this->assertSame(Resident::REJECTED, $registration->fresh()->residency_status);
    }

    public function test_cannot_link_to_a_record_that_already_has_an_account(): void
    {
        $registration = Resident::factory()->withAccount()->create();
        $taken = Resident::factory()->withAccount()->create();

        $this->actingAs($this->secretary())
            ->post(route('staff.residents.link', $registration), ['target_reference' => $taken->reference])
            ->assertSessionHasErrors('target_reference');
    }

    public function test_viewing_a_resident_record_is_audited_as_a_sensitive_read(): void
    {
        $resident = Resident::factory()->create();

        $this->actingAs($this->secretary())->get(route('staff.residents.show', $resident))->assertOk();

        $this->assertSame(1, AuditEvent::query()->where('action', 'resident.viewed')->where('resource_id', $resident->id)->count());
    }

    public function test_secretary_creates_household(): void
    {
        $this->actingAs($this->secretary())
            ->post(route('staff.households.store'), ['purok' => 'Purok Uno', 'address' => '12 Sample St'])
            ->assertRedirect();

        $this->assertSame(1, Household::query()->where('purok', 'Purok Uno')->count());
    }
}
