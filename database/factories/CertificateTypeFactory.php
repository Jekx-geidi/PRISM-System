<?php

namespace Database\Factories;

use App\Models\CertificateType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Synthetic data only.
 *
 * @extends Factory<CertificateType>
 */
class CertificateTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Demo certificate '.fake()->unique()->numerify('####'),
            'requirements_text' => 'Valid ID (synthetic demo requirement).',
            'active' => true,
            'template_version' => 1,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['active' => false]);
    }
}
