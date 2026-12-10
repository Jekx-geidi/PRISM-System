<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Resident;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_one_demo_account_per_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['admin' => Role::Admin, 'captain' => Role::Captain, 'secretary' => Role::Secretary, 'councilor' => Role::Councilor] as $local => $role) {
            $this->assertTrue(User::query()->where('email', "{$local}@prism.test")->sole()->hasRole($role));
        }
        $this->assertTrue(User::query()->where('email', 'resident.verified@prism.test')->sole()->resident->isVerified());
        $this->assertSame(Resident::PENDING, User::query()->where('email', 'resident.pending@prism.test')->sole()->resident->residency_status);
    }

    public function test_seeds_the_v22_booking_catalog_with_blotter_services_disabled(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(9, Service::query()->count());
        $this->assertFalse(Service::query()->where('code', 'SVC-008')->sole()->active);
        $this->assertFalse(Service::query()->where('code', 'SVC-009')->sole()->active);
        $this->assertSame(7, Service::query()->bookable()->count());

        $secretary = User::query()->where('email', 'secretary@prism.test')->sole();
        $this->assertSame(10, StaffAvailability::query()->where('staff_id', $secretary->id)->count());
    }

    public function test_refuses_to_run_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        (new DatabaseSeeder)->run();
    }
}
