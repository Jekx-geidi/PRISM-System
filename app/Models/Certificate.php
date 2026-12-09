<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Issued certificate. Only the SHA-256 hash of the public verification token is stored.
 *
 * @property string $id
 * @property string $request_id
 * @property string $serial
 * @property string $token_hash
 * @property string $storage_key
 * @property string $issued_by
 * @property CarbonImmutable $issued_at
 * @property CarbonImmutable|null $revoked_at
 * @property string|null $revoked_reason
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read CertificateRequest $request
 */
class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory, HasUuids;

    protected $hidden = ['token_hash', 'storage_key'];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<CertificateRequest, $this>
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(CertificateRequest::class, 'request_id');
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }
}
