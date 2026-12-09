<?php

namespace Tests\Feature\Certificates;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PRD R03 / UAT TC-03 staff side (UF.md): secretary reviews or returns, captain approves or rejects.
 * Invalid transitions are rejected.
 */
class CertificateReviewTest extends TestCase
{
    use RefreshDatabase;

    private function staff(Role $role): User
    {
        return User::factory()->withRole($role)->withTwoFactor()->create();
    }

    public function test_secretary_queue_defaults_to_submitted_requests(): void
    {
        CertificateRequest::factory()->create();
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs($this->staff(Role::Secretary))->get(route('staff.certificates.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('staff/certificates/index')
                ->where('filters.status', CertificateRequest::SUBMITTED)
                ->has('requests.data', 1));
    }

    public function test_captain_queue_defaults_to_requests_under_review(): void
    {
        CertificateRequest::factory()->create();
        CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs($this->staff(Role::Captain))->get(route('staff.certificates.index'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('filters.status', CertificateRequest::UNDER_REVIEW)
                ->has('requests.data', 1));
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function rolesWithoutQueueAccess(): array
    {
        return [
            'resident' => [Role::Resident],
            'councilor' => [Role::Councilor],
            'admin' => [Role::Admin],
        ];
    }

    #[DataProvider('rolesWithoutQueueAccess')]
    public function test_other_roles_cannot_open_the_queue(Role $role): void
    {
        $this->actingAs($this->staff($role))->get(route('staff.certificates.index'))->assertForbidden();
    }

    #[DataProvider('rolesWithoutQueueAccess')]
    public function test_other_roles_get_404_for_a_request(Role $role): void
    {
        $request = CertificateRequest::factory()->create();

        $this->actingAs($this->staff($role))->get(route('staff.certificates.show', $request))->assertNotFound();
        $this->actingAs($this->staff($role))->post(route('staff.certificates.transition', $request), ['action' => 'start_review', 'version' => 1])->assertNotFound();
    }

    public function test_staff_without_two_factor_are_sent_to_security_settings(): void
    {
        $user = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($user)->get(route('staff.certificates.index'))->assertRedirect(route('security.edit'));
    }

    public function test_secretary_detail_shows_requester_name_and_allowed_actions(): void
    {
        $request = CertificateRequest::factory()->create();

        $this->actingAs($this->staff(Role::Secretary))->get(route('staff.certificates.show', $request))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('staff/certificates/show')
                ->where('requester.reference', $request->resident->reference)
                ->where('actions', ['start_review', 'return']));
    }

    /**
     * @return array<string, array{0: Role, 1: string, 2: string, 3: string, 4: bool}>
     */
    public static function allowedTransitions(): array
    {
        return [
            'secretary starts review' => [Role::Secretary, 'start_review', CertificateRequest::SUBMITTED, CertificateRequest::UNDER_REVIEW, false],
            'secretary returns for correction' => [Role::Secretary, 'return', CertificateRequest::SUBMITTED, CertificateRequest::NEEDS_CORRECTION, true],
            'captain approves' => [Role::Captain, 'approve', CertificateRequest::UNDER_REVIEW, CertificateRequest::APPROVED, false],
            'captain rejects' => [Role::Captain, 'reject', CertificateRequest::UNDER_REVIEW, CertificateRequest::REJECTED, true],
        ];
    }

    #[DataProvider('allowedTransitions')]
    public function test_allowed_transition(Role $role, string $action, string $from, string $to, bool $needsReason): void
    {
        $request = CertificateRequest::factory()->status($from)->create();
        $payload = ['action' => $action, 'version' => 1] + ($needsReason ? ['reason' => 'Synthetic reason text'] : []);

        $this->actingAs($this->staff($role))->post(route('staff.certificates.transition', $request), $payload)
            ->assertRedirect(route('staff.certificates.show', $request));

        $request->refresh();
        $this->assertSame($to, $request->status);
        $this->assertSame(2, $request->version);
        $this->assertSame($needsReason ? 'Synthetic reason text' : null, $request->reason);
        $this->assertDatabaseHas('audit_events', ['resource_id' => $request->id, 'from_status' => $from, 'to_status' => $to]);
    }

    /**
     * @return array<string, array{0: Role, 1: string, 2: string}>
     */
    public static function wrongRoleTransitions(): array
    {
        return [
            'captain cannot start review' => [Role::Captain, 'start_review', CertificateRequest::SUBMITTED],
            'captain cannot return' => [Role::Captain, 'return', CertificateRequest::SUBMITTED],
            'secretary cannot approve' => [Role::Secretary, 'approve', CertificateRequest::UNDER_REVIEW],
            'secretary cannot reject' => [Role::Secretary, 'reject', CertificateRequest::UNDER_REVIEW],
        ];
    }

    #[DataProvider('wrongRoleTransitions')]
    public function test_transition_by_the_wrong_role_is_forbidden(Role $role, string $action, string $from): void
    {
        $request = CertificateRequest::factory()->status($from)->create();

        $this->actingAs($this->staff($role))->post(route('staff.certificates.transition', $request), ['action' => $action, 'version' => 1, 'reason' => 'x reason'])
            ->assertForbidden();

        $this->assertSame($from, $request->refresh()->status);
    }

    /**
     * @return array<string, array{0: Role, 1: string, 2: string}>
     */
    public static function wrongStateTransitions(): array
    {
        return [
            'approve a submitted request' => [Role::Captain, 'approve', CertificateRequest::SUBMITTED],
            'start review twice' => [Role::Secretary, 'start_review', CertificateRequest::UNDER_REVIEW],
            'return an approved request' => [Role::Secretary, 'return', CertificateRequest::APPROVED],
            'reject an approved request' => [Role::Captain, 'reject', CertificateRequest::APPROVED],
        ];
    }

    #[DataProvider('wrongStateTransitions')]
    public function test_transition_from_the_wrong_state_returns_409(Role $role, string $action, string $from): void
    {
        $request = CertificateRequest::factory()->status($from)->create();

        $this->actingAs($this->staff($role))->post(route('staff.certificates.transition', $request), ['action' => $action, 'version' => 1, 'reason' => 'Synthetic reason'])
            ->assertStatus(409);

        $this->assertSame($from, $request->refresh()->status);
    }

    public function test_stale_version_returns_409(): void
    {
        $request = CertificateRequest::factory()->create(['version' => 4]);

        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $request), ['action' => 'start_review', 'version' => 3])
            ->assertStatus(409);
    }

    public function test_return_and_reject_require_a_reason(): void
    {
        $submitted = CertificateRequest::factory()->create();
        $underReview = CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $submitted), ['action' => 'return', 'version' => 1])
            ->assertSessionHasErrors('reason');
        $this->actingAs($this->staff(Role::Captain))->post(route('staff.certificates.transition', $underReview), ['action' => 'reject', 'version' => 1])
            ->assertSessionHasErrors('reason');
    }

    public function test_unknown_action_is_a_validation_error(): void
    {
        $request = CertificateRequest::factory()->create();

        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $request), ['action' => 'delete', 'version' => 1])
            ->assertSessionHasErrors('action');
    }

    public function test_reason_text_is_not_written_to_the_audit_log(): void
    {
        $request = CertificateRequest::factory()->create();

        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $request), ['action' => 'return', 'version' => 1, 'reason' => 'Secret-looking reason']);

        $this->assertDatabaseMissing('audit_events', ['reason_code' => 'Secret-looking reason']);
        $this->assertDatabaseHas('audit_events', ['resource_id' => $request->id, 'reason_code' => 'returned_for_correction']);
    }
}
