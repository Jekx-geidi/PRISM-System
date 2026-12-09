<?php

namespace Database\Factories;

use App\Models\CertificateRequest;
use App\Models\CertificateType;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Synthetic data only.
 *
 * @extends Factory<CertificateRequest>
 */
class CertificateRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'resident_id' => Resident::factory()->withAccount()->verified(),
            'certificate_type_id' => CertificateType::factory(),
            'purpose' => 'Employment requirement (synthetic)',
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
