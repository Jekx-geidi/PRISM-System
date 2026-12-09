<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Synthetic data only.
 *
 * @extends Factory<Resident>
 */
class ResidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'given_name' => fake()->firstName(),
            'family_name' => fake()->lastName(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
        ];
    }

    /**
     * Resident with a linked login account (resident role).
     */
    public function withAccount(): static
    {
        return $this->state(fn () => [
            'user_id' => User::factory()->withRole(Role::Resident),
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn () => [
            'residency_status' => Resident::VERIFIED,
            'verified_at' => now(),
            'verified_by' => User::factory()->withRole(Role::Secretary),
        ]);
    }
}
