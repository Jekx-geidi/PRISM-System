<?php

namespace Tests\Feature\Certificates;

use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\CertificateRequest;
use App\Models\CertificateType;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PRD R03 (resident side) / UAT TC-03: submit, return-and-resubmit, own records only.
 */
class ResidentCertificateRequestTest extends TestCase
{
    use RefreshDatabase;

    private function verifiedResident(): User
    {
        return Resident::factory()->withAccount()->verified()->create()->user;
    }

    public function test_verified_resident_submits_a_request(): void
    {
        $user = $this->verifiedResident();
        $type = CertificateType::factory()->create();

        $response = $this->actingAs($user)->post(route('certificates.store'), [
            'certificate_type_id' => $type->id,
            'purpose' => 'Employment requirement',
        ]);

        $request = CertificateRequest::query()->sole();
        $response->assertRedirect(route('certificates.show', $request));
        $this->assertSame(CertificateRequest::SUBMITTED, $request->status);
        $this->assertSame($user->resident->id, $request->resident_id);
        $this->assertDatabaseHas('audit_events', [
            'action' => 'certificate_request.submitted',
            'resource_id' => $request->id,
            'to_status' => CertificateRequest::SUBMITTED,
        ]);
    }

    public function test_resident_id_in_the_payload_is_ignored(): void
    {
        $user = $this->verifiedResident();
        $other = Resident::factory()->withAccount()->verified()->create();

        $this->actingAs($user)->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->create()->id,
            'purpose' => 'Employment requirement',
            'resident_id' => $other->id,
        ]);

        $this->assertSame($user->resident->id, CertificateRequest::query()->sole()->resident_id);
    }

    public function test_pending_resident_cannot_submit(): void
    {
        $user = Resident::factory()->withAccount()->create()->user;

        $this->actingAs($user)->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->create()->id,
            'purpose' => 'Employment requirement',
        ])->assertForbidden();

        $this->assertDatabaseCount('certificate_requests', 0);
    }

    public function test_inactive_type_is_rejected(): void
    {
        $this->actingAs($this->verifiedResident())->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->inactive()->create()->id,
            'purpose' => 'Employment requirement',
        ])->assertSessionHasErrors('certificate_type_id');
    }

    public function test_purpose_is_required(): void
    {
        $this->actingAs($this->verifiedResident())->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->create()->id,
            'purpose' => '',
        ])->assertSessionHasErrors('purpose');
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function staffRoles(): array
    {
        return [
            'secretary' => [Role::Secretary],
            'captain' => [Role::Captain],
            'councilor' => [Role::Councilor],
            'admin' => [Role::Admin],
        ];
    }

    #[DataProvider('staffRoles')]
    public function test_staff_without_resident_record_cannot_submit(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();

        $this->actingAs($user)->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->create()->id,
            'purpose' => 'Employment requirement',
        ])->assertForbidden();
    }

    public function test_repeated_idempotency_key_does_not_create_a_duplicate(): void
    {
        $user = $this->verifiedResident();
        $payload = ['certificate_type_id' => CertificateType::factory()->create()->id, 'purpose' => 'Employment requirement'];

        $first = $this->actingAs($user)->withHeader('Idempotency-Key', 'key-1')->post(route('certificates.store'), $payload);
        $second = $this->actingAs($user)->withHeader('Idempotency-Key', 'key-1')->post(route('certificates.store'), $payload);

        $this->assertDatabaseCount('certificate_requests', 1);
        $second->assertRedirect($first->headers->get('Location'));
    }

    public function test_reusing_an_idempotency_key_with_a_different_payload_is_rejected(): void
    {
        $user = $this->verifiedResident();
        $type = CertificateType::factory()->create();

        $this->actingAs($user)->withHeader('Idempotency-Key', 'key-1')->post(route('certificates.store'), ['certificate_type_id' => $type->id, 'purpose' => 'Employment requirement']);
        $this->actingAs($user)->withHeader('Idempotency-Key', 'key-1')->post(route('certificates.store'), ['certificate_type_id' => $type->id, 'purpose' => 'School enrolment'])
            ->assertSessionHasErrors('idempotency_key');

        $this->assertDatabaseCount('certificate_requests', 1);
    }

    public function test_resident_lists_only_own_requests(): void
    {
        $user = $this->verifiedResident();
        CertificateRequest::factory()->create(['resident_id' => $user->resident->id]);
        CertificateRequest::factory()->create();

        $this->actingAs($user)->get(route('certificates.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('certificates/index')
                ->has('requests.data', 1));
    }

    public function test_resident_sees_own_request_with_timeline(): void
    {
        $user = $this->verifiedResident();
        $this->actingAs($user)->post(route('certificates.store'), [
            'certificate_type_id' => CertificateType::factory()->create()->id,
            'purpose' => 'Employment requirement',
        ]);
        $request = CertificateRequest::query()->sole();

        $this->actingAs($user)->get(route('certificates.show', $request))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('certificates/show')
                ->where('request.status', CertificateRequest::SUBMITTED)
                ->has('timeline', 1)
                ->where('timeline.0.to_status', CertificateRequest::SUBMITTED));
    }

    public function test_another_residents_request_returns_404(): void
    {
        $request = CertificateRequest::factory()->create();

        $this->actingAs($this->verifiedResident())->get(route('certificates.show', $request))->assertNotFound();
    }

    public function test_resident_resubmits_a_returned_request(): void
    {
        $user = $this->verifiedResident();
        $request = CertificateRequest::factory()->status(CertificateRequest::NEEDS_CORRECTION)
            ->create(['resident_id' => $user->resident->id, 'reason' => 'Purpose unclear', 'version' => 2]);

        $this->actingAs($user)->post(route('certificates.resubmit', $request), [
            'purpose' => 'Employment requirement at a synthetic company',
            'version' => 2,
        ])->assertRedirect(route('certificates.show', $request));

        $request->refresh();
        $this->assertSame(CertificateRequest::SUBMITTED, $request->status);
        $this->assertSame(3, $request->version);
        $this->assertNull($request->reason);
        $this->assertSame('certificate_request.resubmitted', AuditEvent::query()->latest('created_at')->value('action'));
    }

    public function test_resubmitting_with_a_stale_version_returns_409(): void
    {
        $user = $this->verifiedResident();
        $request = CertificateRequest::factory()->status(CertificateRequest::NEEDS_CORRECTION)
            ->create(['resident_id' => $user->resident->id, 'version' => 3]);

        $this->actingAs($user)->post(route('certificates.resubmit', $request), [
            'purpose' => 'Employment requirement',
            'version' => 2,
        ])->assertStatus(409);
    }

    public function test_resubmitting_a_request_that_is_not_returned_returns_409(): void
    {
        $user = $this->verifiedResident();
        $request = CertificateRequest::factory()->create(['resident_id' => $user->resident->id]);

        $this->actingAs($user)->post(route('certificates.resubmit', $request), [
            'purpose' => 'Employment requirement',
            'version' => 1,
        ])->assertStatus(409);
    }

    public function test_cannot_resubmit_another_residents_request(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::NEEDS_CORRECTION)->create();

        $this->actingAs($this->verifiedResident())->post(route('certificates.resubmit', $request), [
            'purpose' => 'Employment requirement',
            'version' => 1,
        ])->assertNotFound();
    }
}
