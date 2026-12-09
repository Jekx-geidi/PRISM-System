<?php

namespace App\Models;

use App\Support\Reference;
use Carbon\CarbonImmutable;
use Database\Factories\CertificateRequestFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string $id
 * @property string $reference
 * @property string $resident_id
 * @property string $certificate_type_id
 * @property string $purpose
 * @property string $status
 * @property string|null $reason
 * @property int $version
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Resident $resident
 * @property-read CertificateType $type
 * @property-read Certificate|null $certificate
 */
class CertificateRequest extends Model
{
    /** @use HasFactory<CertificateRequestFactory> */
    use HasFactory, HasUuids;

    public const SUBMITTED = 'submitted';

    public const NEEDS_CORRECTION = 'needs_correction';

    public const UNDER_REVIEW = 'under_review';

    public const APPROVED = 'approved';

    public const REJECTED = 'rejected';

    public const ISSUED = 'issued';

    public const REVOKED = 'revoked';

    protected $fillable = ['certificate_type_id', 'purpose'];

    protected $attributes = [
        'status' => self::SUBMITTED,
        'version' => 1,
    ];

    protected static function booted(): void
    {
        static::creating(function (CertificateRequest $request) {
            $request->reference ??= Reference::make('CRQ');
        });
    }

    protected function casts(): array
    {
        return [
            'version' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Resident, $this>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * @return BelongsTo<CertificateType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(CertificateType::class, 'certificate_type_id');
    }

    /**
     * @return HasOne<Certificate, $this>
     */
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class, 'request_id');
    }
}
