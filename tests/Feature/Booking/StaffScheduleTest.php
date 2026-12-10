<?php

namespace Tests\Feature\Booking;

use App\Enums\Role;
use App\Models\AuditEvent;
use App\Models\OfficeClosure;
use App\Models\StaffAvailability;
use App\Models\StaffUnavailability;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PRD R14 / UAT TC-14: working hours with breaks, absences and office closures. Admin only.
 */
class StaffScheduleTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->withRole(Role::Admin)->withTwoFactor()->create();
    }

    public function test_admin_sets_weekly_hours_with_a_lunch_break(): void
    {
        $admin = $this->admin();
        $staff = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), [
            'hours' => [
                1 => [['start' => '13:00', 'end' => '17:00'], ['start' => '08:00', 'end' => '12:00'], ['start' => '', 'end' => '']],
                3 => [['start' => '08:00', 'end' => '12:00']],
            ],
        ])->assertRedirect(route('admin.staff.show', $staff));

        $this->assertSame(3, StaffAvailability::query()->where('staff_id', $staff->id)->count());
        $this->assertSame(['08:00:00', '13:00:00'], StaffAvailability::query()->where('staff_id', $staff->id)->where('day_of_week', 1)->orderBy('start_time')->pluck('start_time')->all());
        $this->assertTrue(AuditEvent::query()->where('action', 'staff.availability_changed')->where('resource_id', $staff->id)->exists());

        $this->actingAs($admin)
            ->get(route('admin.staff.show', $staff))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('admin/staff/show')
                ->where('hours.1.0', ['start' => '08:00', 'end' => '12:00'])
                ->where('hours.1.1', ['start' => '13:00', 'end' => '17:00']));

        // Saving again replaces, not appends; an empty submission clears all hours.
        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), ['hours' => []])->assertRedirect();
        $this->assertSame(0, StaffAvailability::query()->where('staff_id', $staff->id)->count());
    }

    public function test_hours_validation_rejects_overlaps_inverted_ranges_and_bad_days(): void
    {
        $admin = $this->admin();
        $staff = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), [
            'hours' => [1 => [['start' => '08:00', 'end' => '12:00'], ['start' => '11:00', 'end' => '15:00']]],
        ])->assertSessionHasErrors('hours.1');

        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), [
            'hours' => [2 => [['start' => '12:00', 'end' => '08:00']]],
        ])->assertSessionHasErrors('hours.2');

        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), [
            'hours' => [9 => [['start' => '08:00', 'end' => '12:00']]],
        ])->assertSessionHasErrors('hours');

        $this->actingAs($admin)->put(route('admin.staff.hours', $staff), [
            'hours' => [1 => [['start' => '8am', 'end' => '12:00']]],
        ])->assertSessionHasErrors('hours.1.0.start');

        $this->assertSame(0, StaffAvailability::query()->count());
    }

    public function test_admin_adds_and_removes_an_absence_in_philippine_time(): void
    {
        $admin = $this->admin();
        $staff = User::factory()->withRole(Role::Councilor)->create();

        $this->actingAs($admin)->post(route('admin.staff.unavailability.store', $staff), [
            'starts_at' => '2026-12-14T08:00',
            'ends_at' => '2026-12-14T17:00',
            'reason' => 'Sick leave',
        ])->assertRedirect(route('admin.staff.show', $staff));

        $absence = StaffUnavailability::query()->sole();
        // 08:00 Asia/Manila (UTC+8) is 00:00 UTC.
        $this->assertTrue($absence->starts_at->equalTo(CarbonImmutable::parse('2026-12-14 00:00:00', 'UTC')));
        $this->assertSame($admin->id, $absence->created_by);

        $audit = AuditEvent::query()->where('action', 'staff.unavailability_added')->sole();
        $this->assertNull($audit->reason_code, 'Free-text reasons must never be written to the audit log.');

        $this->actingAs($admin)->delete(route('admin.staff.unavailability.destroy', [$staff, $absence]))->assertRedirect();
        $this->assertSame(0, StaffUnavailability::query()->count());
        $this->assertTrue(AuditEvent::query()->where('action', 'staff.unavailability_removed')->exists());
    }

    public function test_absence_must_end_after_it_starts(): void
    {
        $admin = $this->admin();
        $staff = User::factory()->withRole(Role::Secretary)->create();

        $this->actingAs($admin)->post(route('admin.staff.unavailability.store', $staff), [
            'starts_at' => '2026-12-14T17:00',
            'ends_at' => '2026-12-14T08:00',
            'reason' => 'x',
        ])->assertSessionHasErrors('ends_at');

        $this->assertSame(0, StaffUnavailability::query()->count());
    }

    public function test_absence_of_another_staff_member_cannot_be_removed_through_the_wrong_url(): void
    {
        $admin = $this->admin();
        $a = User::factory()->withRole(Role::Secretary)->create();
        $b = User::factory()->withRole(Role::Secretary)->create();
        $absence = StaffUnavailability::query()->create([
            'staff_id' => $b->id, 'starts_at' => now(), 'ends_at' => now()->addHour(), 'reason' => 'x', 'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->delete(route('admin.staff.unavailability.destroy', [$a, $absence]))->assertNotFound();
        $this->assertSame(1, StaffUnavailability::query()->count());
    }

    public function test_schedules_cannot_be_set_for_residents(): void
    {
        $admin = $this->admin();
        $resident = User::factory()->withRole(Role::Resident)->create();

        $this->actingAs($admin)->get(route('admin.staff.show', $resident))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.staff.hours', $resident), ['hours' => [1 => [['start' => '08:00', 'end' => '12:00']]]])->assertForbidden();
        $this->assertSame(0, StaffAvailability::query()->count());
    }

    public function test_admin_manages_office_closures(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.closures.store'), ['date' => '2026-12-25', 'reason' => 'Christmas Day'])->assertRedirect(route('admin.staff.index'));
        $this->actingAs($admin)->post(route('admin.closures.store'), ['date' => '2026-12-25', 'reason' => 'Duplicate'])->assertSessionHasErrors('date');

        $closure = OfficeClosure::query()->sole();
        $this->assertSame('2026-12-25', $closure->date->toDateString());

        $this->actingAs($admin)->delete(route('admin.closures.destroy', $closure))->assertRedirect();
        $this->assertSame(0, OfficeClosure::query()->count());
        $this->assertSame(2, AuditEvent::query()->whereIn('action', ['office.closure_added', 'office.closure_removed'])->count());
    }

    public function test_staff_index_lists_staff_with_services_days_and_absence(): void
    {
        // Fixed name: the list is ordered by name, so "Ada" always precedes "Sam".
        $admin = User::factory()->withRole(Role::Admin)->withTwoFactor()->create(['name' => 'Ada Admin']);
        $staff = User::factory()->withRole(Role::Secretary)->create(['name' => 'Sam Secretary']);
        StaffAvailability::query()->create(['staff_id' => $staff->id, 'day_of_week' => 2, 'start_time' => '08:00', 'end_time' => '12:00']);
        StaffUnavailability::query()->create(['staff_id' => $staff->id, 'starts_at' => now()->subHour(), 'ends_at' => now()->addHour(), 'reason' => 'x', 'created_by' => $admin->id]);
        User::factory()->withRole(Role::Resident)->create();

        $this->actingAs($admin)
            ->get(route('admin.staff.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('admin/staff/index')
                ->has('staff', 2)
                ->where('staff.1.name', 'Sam Secretary')
                ->where('staff.1.working_days', [2])
                ->where('staff.1.absent_now', true));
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
    public function test_only_admin_can_manage_schedules(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();
        $staff = User::factory()->withRole(Role::Secretary)->create();
        $closure = OfficeClosure::query()->create(['date' => '2026-12-30', 'reason' => 'Rizal Day']);
        $absence = StaffUnavailability::query()->create([
            'staff_id' => $staff->id, 'starts_at' => now(), 'ends_at' => now()->addHour(), 'reason' => 'x', 'created_by' => $staff->id,
        ]);

        $this->actingAs($user)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.staff.show', $staff))->assertForbidden();
        $this->actingAs($user)->put(route('admin.staff.hours', $staff), ['hours' => [1 => [['start' => '08:00', 'end' => '12:00']]]])->assertForbidden();
        $this->actingAs($user)->post(route('admin.staff.unavailability.store', $staff), ['starts_at' => '2026-12-14T08:00', 'ends_at' => '2026-12-14T09:00', 'reason' => 'x'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.staff.unavailability.destroy', [$staff, $absence]))->assertForbidden();
        $this->actingAs($user)->post(route('admin.closures.store'), ['date' => '2026-12-31', 'reason' => 'x'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.closures.destroy', $closure))->assertForbidden();

        $this->assertSame(0, StaffAvailability::query()->count());
        $this->assertSame(1, StaffUnavailability::query()->count());
        $this->assertSame(1, OfficeClosure::query()->count());
    }
}
