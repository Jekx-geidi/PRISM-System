<?php

namespace Database\Factories;

use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Synthetic data only.
 *
 * @extends Factory<Household>
 */
class HouseholdFactory extends Factory
{
    public function definition(): array
    {
        return [
            'purok' => 'Purok '.fake()->randomElement(['Uno', 'Dos', 'Tres', 'Kwatro', 'Singko']),
            'address' => fake()->buildingNumber().' Sample Street (synthetic)',
        ];
    }
}
