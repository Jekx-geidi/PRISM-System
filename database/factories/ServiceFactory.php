<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'SVC-'.fake()->unique()->numerify('9##'),
            'name' => 'Test service '.fake()->unique()->numberBetween(1, 999999),
            'description' => 'Synthetic test service.',
            'requirements_text' => 'Synthetic test requirement.',
            'fee_text' => null,
            'duration_minutes' => 30,
            'active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['active' => false]);
    }
}
