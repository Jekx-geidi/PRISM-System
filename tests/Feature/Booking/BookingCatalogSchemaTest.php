<?php

namespace Tests\Feature\Booking;

use App\Enums\Role;
use App\Models\Service;
use App\Models\StaffServiceAssignment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Database.md constraints for the booking catalog hold even if application checks are bypassed.
 */
class BookingCatalogSchemaTest extends TestCase
{
    use RefreshDatabase;

    private function assertRejected(callable $write): void
    {
        try {
            DB::transaction($write);
            $this->fail('Expected the database to reject the write.');
        } catch (QueryException) {
            $this->addToAssertionCount(1);
        }
    }

    public function test_duration_must_be_15_30_or_60(): void
    {
        $this->assertRejected(fn () => Service::factory()->create(['duration_minutes' => 45]));
    }

    public function test_staff_service_pair_is_unique(): void
    {
        $staff = User::factory()->withRole(Role::Secretary)->create();
        $service = Service::factory()->create();
        $row = ['staff_id' => $staff->id, 'service_id' => $service->id, 'assigned_by' => $staff->id];
        StaffServiceAssignment::query()->create($row);

        $this->assertRejected(fn () => StaffServiceAssignment::query()->create($row));
    }

    public function test_availability_day_and_range_are_checked(): void
    {
        $staff = User::factory()->withRole(Role::Secretary)->create();
        $insert = fn (int $day, string $start, string $end) => DB::table('staff_availability')->insert([
            'id' => (string) str()->uuid(), 'staff_id' => $staff->id, 'day_of_week' => $day, 'start_time' => $start, 'end_time' => $end,
        ]);

        $this->assertRejected(fn () => $insert(8, '08:00', '12:00'));
        $this->assertRejected(fn () => $insert(1, '12:00', '08:00'));
    }

    public function test_unavailability_range_is_checked(): void
    {
        $staff = User::factory()->withRole(Role::Secretary)->create();

        $this->assertRejected(fn () => DB::table('staff_unavailability')->insert([
            'id' => (string) str()->uuid(), 'staff_id' => $staff->id, 'starts_at' => now(), 'ends_at' => now()->subHour(),
            'reason' => 'x', 'created_by' => $staff->id,
        ]));
    }
}
