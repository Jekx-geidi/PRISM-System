<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\CertificateType;
use App\Models\Household;
use App\Models\Resident;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffServiceAssignment;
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

        $password = (string) config('prism.seed_password');

        foreach ([
            'admin' => ['Ada Admin', Role::Admin],
            'captain' => ['Cora Captain', Role::Captain],
            'secretary' => ['Sam Secretary', Role::Secretary],
            'councilor' => ['Cris Councilor', Role::Councilor],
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

        // Demo certificate types. Official types, requirements and fees await barangay approval (DECISIONS.md).
        foreach ([
            'Barangay Clearance (demo)' => 'Valid government ID; recent proof of address (synthetic demo requirement).',
            'Certificate of Residency (demo)' => 'Valid government ID (synthetic demo requirement).',
            'Certificate of Indigency (demo)' => 'Valid government ID; short statement of need (synthetic demo requirement).',
        ] as $name => $requirements) {
            CertificateType::query()->create(['name' => $name, 'requirements_text' => $requirements]);
        }

        $this->seedBookingCatalog();

        // Registry-only records (no login), spread across households.
        foreach ($households as $household) {
            Resident::factory()->count(3)->create(['household_id' => $household->id]);
        }
        Resident::factory()->count(4)->create();
    }

    /**
     * Booking catalog from PRD v2.2 (R13/R14). Descriptions, requirements, durations, hours and
     * assignments are synthetic placeholders pending Barangay Paknaan validation (DECISIONS.md).
     * Blotter Extract and CFA stay inactive: blotter is deferred.
     */
    private function seedBookingCatalog(): void
    {
        $services = [
            ['SVC-001', 'Barangay Clearance', 30, true],
            ['SVC-002', 'Certificate of Residency', 15, true],
            ['SVC-003', 'Certificate of Indigency', 15, true],
            ['SVC-004', 'First-Time Jobseeker Certification', 30, true],
            ['SVC-005', 'Certificate of Good Moral Character', 15, true],
            ['SVC-006', 'Barangay Business Clearance / Permit', 60, true],
            ['SVC-007', 'Certificate of No Objection', 30, true],
            ['SVC-008', 'Blotter Extract', 30, false],
            ['SVC-009', 'Certificate to File Action (CFA)', 30, false],
        ];

        foreach ($services as $i => [$code, $name, $minutes, $active]) {
            Service::query()->create([
                'code' => $code,
                'name' => $name,
                'description' => "{$name} (synthetic demo description).",
                'requirements_text' => 'Valid government ID (synthetic demo requirement).',
                'fee_text' => null,
                'duration_minutes' => $minutes,
                'active' => $active,
                'sort_order' => $i + 1,
            ]);
        }

        $admin = User::query()->where('email', 'admin@prism.test')->sole();
        $assignments = [
            'secretary@prism.test' => ['SVC-001', 'SVC-002', 'SVC-003', 'SVC-004', 'SVC-005'],
            'councilor@prism.test' => ['SVC-001', 'SVC-003'],
            'captain@prism.test' => ['SVC-006', 'SVC-007'],
        ];

        foreach ($assignments as $email => $codes) {
            $staff = User::query()->where('email', $email)->sole();

            foreach ($codes as $code) {
                StaffServiceAssignment::query()->create([
                    'staff_id' => $staff->id,
                    'service_id' => Service::query()->where('code', $code)->sole()->id,
                    'assigned_by' => $admin->id,
                ]);
            }

            // Monday to Friday, 08:00–12:00 and 13:00–17:00 (lunch break as a gap).
            foreach (range(1, 5) as $day) {
                foreach ([['08:00', '12:00'], ['13:00', '17:00']] as [$start, $end]) {
                    StaffAvailability::query()->create([
                        'staff_id' => $staff->id,
                        'day_of_week' => $day,
                        'start_time' => $start,
                        'end_time' => $end,
                    ]);
                }
            }
        }
    }
}
