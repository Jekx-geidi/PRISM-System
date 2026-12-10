<?php

namespace Tests\Feature\Booking;

use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\Service;
use App\Models\StaffServiceAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PRD R13 / UAT TC-13: admin manages the service catalog and many-to-many staff assignments.
 */
class ServiceCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->withRole(Role::Admin)->withTwoFactor()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'SVC-001',
            'name' => 'Barangay Clearance',
            'description' => 'Synthetic description.',
            'requirements_text' => 'Valid ID (synthetic).',
            'fee_text' => '',
            'duration_minutes' => 30,
            'active' => '1',
            'sort_order' => 1,
        ], $overrides);
    }

    public function test_admin_sees_services_and_eligible_staff_only(): void
    {
        $admin = $this->admin();
        User::factory()->withRole(Role::Secretary)->create();
        User::factory()->withRole(Role::Resident)->create();
        User::factory()->withRole(Role::Councilor)->create(['disabled_at' => now()]);
        Service::factory()->count(2)->create();

        $this->actingAs($admin)
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('admin/services/index')
                ->has('services', 2)
                // Admin and secretary; not the resident or the disabled councilor.
                ->has('staff', 2));
    }

    public function test_admin_creates_and_updates_a_service(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.services.store'), $this->payload())->assertRedirect(route('admin.services.index'));

        $service = Service::query()->sole();
        $this->assertSame('SVC-001', $service->code);
        $this->assertNull($service->fee_text);
        $this->assertTrue($service->active);
        $this->assertTrue(AuditEvent::query()->where('action', 'service.created')->where('resource_id', $service->id)->exists());

        // Unticked "active" checkbox is omitted by the browser: the service becomes inactive.
        $this->actingAs($admin)
            ->patch(route('admin.services.update', $service), array_diff_key($this->payload(['fee_text' => '₱50', 'duration_minutes' => 60]), ['active' => true]))
            ->assertRedirect();

        $service->refresh();
        $this->assertFalse($service->active);
        $this->assertSame('₱50', $service->fee_text);
        $this->assertSame(60, $service->duration_minutes);
        $this->assertTrue(AuditEvent::query()->where('action', 'service.updated')->where('to_status', 'inactive')->exists());
    }

    public function test_service_validation(): void
    {
        $admin = $this->admin();
        Service::factory()->create(['code' => 'SVC-001', 'name' => 'Taken']);

        $this->actingAs($admin)
            ->post(route('admin.services.store'), $this->payload(['code' => 'SVC-001', 'name' => 'Taken', 'duration_minutes' => 45]))
            ->assertSessionHasErrors(['code', 'name', 'duration_minutes']);

        $this->actingAs($admin)
            ->post(route('admin.services.store'), $this->payload(['code' => 'clearance']))
            ->assertSessionHasErrors('code');

        $this->assertSame(1, Service::query()->count());
    }

    public function test_one_staff_can_handle_many_services_and_one_service_many_staff(): void
    {
        $admin = $this->admin();
        $secretary = User::factory()->withRole(Role::Secretary)->create();
        $councilor = User::factory()->withRole(Role::Councilor)->create();
        [$clearance, $indigency] = Service::factory()->count(2)->create();

        $this->actingAs($admin)->put(route('admin.services.staff', $clearance), ['staff_ids' => [$secretary->id, $councilor->id]])->assertRedirect();
        $this->actingAs($admin)->put(route('admin.services.staff', $indigency), ['staff_ids' => [$secretary->id]])->assertRedirect();

        $this->assertEqualsCanonicalizing([$secretary->id, $councilor->id], $clearance->activeStaff()->pluck('users.id')->all());
        $this->assertEqualsCanonicalizing([$secretary->id], $indigency->activeStaff()->pluck('users.id')->all());
        $this->assertSame(2, StaffServiceAssignment::query()->where('staff_id', $secretary->id)->where('active', true)->count());
        $this->assertSame($admin->id, StaffServiceAssignment::query()->where('staff_id', $councilor->id)->value('assigned_by'));
        $this->assertSame(3, AuditEvent::query()->where('action', 'service.staff_assigned')->count());
    }

    public function test_removing_staff_keeps_history_and_reassigning_reactivates(): void
    {
        $admin = $this->admin();
        $secretary = User::factory()->withRole(Role::Secretary)->create();
        $service = Service::factory()->create();

        $this->actingAs($admin)->put(route('admin.services.staff', $service), ['staff_ids' => [$secretary->id]]);
        // No staff_ids submitted at all = remove everyone (unticked checkboxes are omitted).
        $this->actingAs($admin)->put(route('admin.services.staff', $service), [])->assertRedirect();

        $assignment = StaffServiceAssignment::query()->sole();
        $this->assertFalse($assignment->active);
        $this->assertFalse($service->fresh()->isBookable());
        $this->assertTrue(AuditEvent::query()->where('action', 'service.staff_unassigned')->where('resource_id', $assignment->id)->exists());

        $this->actingAs($admin)->put(route('admin.services.staff', $service), ['staff_ids' => [$secretary->id]]);
        $this->assertTrue($assignment->fresh()->active);
        $this->assertSame(1, StaffServiceAssignment::query()->count());
    }

    public function test_residents_and_disabled_accounts_cannot_be_assigned(): void
    {
        $admin = $this->admin();
        $resident = User::factory()->withRole(Role::Resident)->create();
        $disabled = User::factory()->withRole(Role::Secretary)->create(['disabled_at' => now()]);
        $service = Service::factory()->create();

        $this->actingAs($admin)->put(route('admin.services.staff', $service), ['staff_ids' => [$resident->id]])->assertSessionHasErrors('staff_ids.0');
        $this->actingAs($admin)->put(route('admin.services.staff', $service), ['staff_ids' => [$disabled->id]])->assertSessionHasErrors('staff_ids.0');
        $this->actingAs($admin)->put(route('admin.services.staff', $service), ['staff_ids' => ['not-a-uuid']])->assertSessionHasErrors('staff_ids.0');

        $this->assertSame(0, StaffServiceAssignment::query()->count());
    }

    public function test_bookable_requires_active_service_and_active_staff(): void
    {
        $secretary = User::factory()->withRole(Role::Secretary)->create();
        $staffed = Service::factory()->create();
        $inactive = Service::factory()->inactive()->create();
        Service::factory()->create(); // no staff

        foreach ([$staffed, $inactive] as $service) {
            StaffServiceAssignment::query()->create(['staff_id' => $secretary->id, 'service_id' => $service->id, 'assigned_by' => $secretary->id]);
        }

        $this->assertSame([$staffed->id], Service::query()->bookable()->pluck('id')->all());

        $secretary->forceFill(['disabled_at' => now()])->save();
        $this->assertFalse($staffed->fresh()->isBookable());
    }

    /**
     * @return array<string, array{0: Role}>
     */
    public static function nonAdminRoles(): array
    {
        return [
            'resident' => [Role::Resident],
            'secretary' => [Role::Secretary],
            'captain' => [Role::Captain],
            'councilor' => [Role::Councilor],
        ];
    }

    #[DataProvider('nonAdminRoles')]
    public function test_only_admin_can_manage_services(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();
        $service = Service::factory()->create();

        $this->actingAs($user)->get(route('admin.services.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.services.store'), $this->payload(['code' => 'SVC-500', 'name' => 'X']))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.services.update', $service), $this->payload())->assertForbidden();
        $this->actingAs($user)->put(route('admin.services.staff', $service), ['staff_ids' => [$user->id]])->assertForbidden();

        $this->assertSame(1, Service::query()->count());
        $this->assertSame(0, StaffServiceAssignment::query()->count());
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.services.index'))->assertRedirect(route('login'));
    }
}
