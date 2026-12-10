<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Appointment;
use App\Models\Resident;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $start = CarbonImmutable::now()->addDay()->setTime(1, 0);

        return [
            'resident_id' => Resident::factory(),
            'service_id' => Service::factory(),
            'assigned_staff_id' => User::factory()->withRole(Role::Secretary),
            'booked_by' => User::factory(),
            'starts_at' => $start,
            'ends_at' => $start->addMinutes(30),
            'purpose' => 'Synthetic test purpose.',
            'status' => Appointment::CONFIRMED,
        ];
    }
}
