<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Household;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * SYNTHETIC demo data for local development, CI and UAT rehearsal only (CLAUDE.md).
 * Every person, address and account here is fictional. Refuses to run in production.
 *
 * Demo accounts (password from SEED_PASSWORD, default "password"):
 *   admin@prism.test, captain@prism.test, secretary@prism.test, councilor@prism.test
 *   resident.verified@prism.test, resident.pending@prism.test
 * Staff accounts start without 2FA; PRISM forces them to enable it on first use.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demo seeder must never run in production.');
        }

        $password = (string) env('SEED_PASSWORD', 'password');

        foreach ([
            'admin' => ['Demo Admin', Role::Admin],
            'captain' => ['Demo Captain', Role::Captain],
            'secretary' => ['Demo Secretary', Role::Secretary],
            'councilor' => ['Demo Councilor', Role::Councilor],
        ] as $local => [$name, $role]) {
            User::factory()->withRole($role)->create([
                'name' => $name,
                'email' => "{$local}@prism.test",
                'password' => $password,
            ]);
        }

        $households = Household::factory()->count(6)->create();

        $verifiedUser = User::factory()->withRole(Role::Resident)->create([
            'name' => 'Vera Verified',
            'email' => 'resident.verified@prism.test',
            'password' => $password,
        ]);
        Resident::factory()->create([
            'user_id' => $verifiedUser->id,
            'residency_status' => Resident::VERIFIED,
            'verified_by' => User::query()->where('email', 'secretary@prism.test')->value('id'),
            'verified_at' => now(),
            'household_id' => $households[0]->id,
            'given_name' => 'Vera',
            'family_name' => 'Verified',
        ]);

        $pendingUser = User::factory()->withRole(Role::Resident)->create([
            'name' => 'Pia Pending',
            'email' => 'resident.pending@prism.test',
            'password' => $password,
        ]);
        Resident::factory()->create([
            'user_id' => $pendingUser->id,
            'given_name' => 'Pia',
            'family_name' => 'Pending',
        ]);

        // Registry-only records (no login), spread across households.
        foreach ($households as $household) {
            Resident::factory()->count(3)->create(['household_id' => $household->id]);
        }
        Resident::factory()->count(4)->create();
    }
}
