<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Resident;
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

    public function test_refuses_to_run_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        (new DatabaseSeeder)->run();
    }
}
