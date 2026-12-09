<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\User;
use App\Support\Reference;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Synthetic data only. Does not write a PDF; tests that download create the file themselves.
 *
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => CertificateRequest::factory()->status(CertificateRequest::ISSUED),
            'serial' => Reference::make('CERT', 10),
            'token_hash' => Certificate::hashToken(Str::random(43)),
            'storage_key' => 'certificates/'.Str::uuid().'.pdf',
            'issued_by' => User::factory()->withRole(Role::Secretary),
            'issued_at' => now(),
        ];
    }

    /**
     * Use a known plain token (tests only).
     */
    public function withToken(string $token): static
    {
        return $this->state(fn () => ['token_hash' => Certificate::hashToken($token)]);
    }
}
