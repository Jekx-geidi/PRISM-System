<?php

namespace Tests\Feature\Notifications;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\InAppNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * PRD R12 / UAT TC-12: in-app notifications for status changes, owner only, no sensitive payload.
 * Backend.md: dispatched after commit; GET /api/notifications and POST /api/notifications/{id}/read own only.
 */
class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function staff(Role $role): User
    {
        return User::factory()->withRole($role)->withTwoFactor()->create();
    }

    private function returnRequest(CertificateRequest $request): void
    {
        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $request), [
            'action' => 'return', 'version' => $request->version, 'reason' => 'Synthetic private reason',
        ]);
    }

    public function test_status_change_notifies_only_the_owner(): void
    {
        $request = CertificateRequest::factory()->create();
        CertificateRequest::factory()->create();

        $this->returnRequest($request);

        $notification = InAppNotification::query()->sole();
        $this->assertSame($request->resident->user_id, $notification->user_id);
        $this->assertSame('certificate_request.needs_correction', $notification->type);
        $this->assertSame('certificate_request', $notification->resource_type);
        $this->assertSame($request->id, $notification->resource_id);
    }

    public function test_failed_transition_sends_nothing(): void
    {
        $request = CertificateRequest::factory()->create(['version' => 5]);

        $this->actingAs($this->staff(Role::Secretary))->post(route('staff.certificates.transition', $request), [
            'action' => 'start_review', 'version' => 1,
        ])->assertStatus(409);

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_resident_own_submission_does_not_notify(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::NEEDS_CORRECTION)->create();

        $this->actingAs($request->resident->user)->post(route('certificates.resubmit', $request), [
            'purpose' => 'Updated synthetic purpose', 'version' => 1,
        ]);

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_owner_lists_notifications_without_sensitive_text(): void
    {
        $request = CertificateRequest::factory()->create();
        $this->returnRequest($request);

        $response = $this->actingAs($request->resident->user)->getJson('/api/notifications');

        $response->assertOk()
            ->assertJsonPath('unread', 1)
            ->assertJsonPath('data.0.type', 'certificate_request.needs_correction')
            ->assertJsonPath('data.0.reference', $request->reference)
            ->assertJsonPath('data.0.url', route('certificates.show', $request, false))
            ->assertJsonPath('data.0.read_at', null);
        $this->assertStringNotContainsString('Synthetic private reason', (string) $response->getContent());
        $this->assertStringNotContainsString($request->purpose, (string) $response->getContent());
    }

    public function test_other_users_do_not_see_the_notification(): void
    {
        $request = CertificateRequest::factory()->create();
        $this->returnRequest($request);
        $other = CertificateRequest::factory()->create()->resident->user;

        $this->actingAs($other)->getJson('/api/notifications')->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('unread', 0);
    }

    public function test_owner_marks_a_notification_read(): void
    {
        $request = CertificateRequest::factory()->create();
        $this->returnRequest($request);
        $notification = InAppNotification::query()->sole();

        $this->actingAs($request->resident->user)->postJson("/api/notifications/{$notification->id}/read")
            ->assertOk()
            ->assertJsonPath('unread', 0);

        $this->assertNotNull($notification->refresh()->read_at);
    }

    public function test_marking_another_users_notification_returns_404_with_error_contract(): void
    {
        $request = CertificateRequest::factory()->create();
        $this->returnRequest($request);
        $notification = InAppNotification::query()->sole();
        $other = CertificateRequest::factory()->create()->resident->user;

        $this->actingAs($other)->postJson("/api/notifications/{$notification->id}/read")
            ->assertNotFound()
            ->assertJsonStructure(['message', 'correlation_id']);

        $this->assertNull($notification->refresh()->read_at);
    }

    public function test_guest_gets_401_json(): void
    {
        $this->getJson('/api/notifications')->assertUnauthorized()->assertJsonStructure(['message', 'correlation_id']);
    }

    public function test_unread_count_is_shared_with_pages(): void
    {
        $request = CertificateRequest::factory()->create();
        $this->returnRequest($request);

        $this->actingAs($request->resident->user)->get(route('home.show'))
            ->assertInertia(fn (AssertableInertia $page) => $page->where('auth.unreadNotifications', 1));
    }

    public function test_notifications_page_renders(): void
    {
        $user = CertificateRequest::factory()->create()->resident->user;

        $this->actingAs($user)->get(route('notifications.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('notifications'));
    }
}
