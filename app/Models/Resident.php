<?php

namespace App\Models;

use App\Support\Reference;
use Database\Factories\ResidentFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string|null $user_id
 * @property string|null $household_id
 * @property string $reference
 * @property string $given_name
 * @property string $family_name
 * @property Carbon|null $birth_date
 * @property string $residency_status
 * @property string|null $verified_by
 * @property Carbon|null $verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Resident extends Model
{
    /** @use HasFactory<ResidentFactory> */
    use HasFactory, HasUuids;

    public const PENDING = 'pending';

    public const VERIFIED = 'verified';

    public const REJECTED = 'rejected';

    protected $fillable = ['given_name', 'family_name', 'birth_date', 'household_id'];

    protected static function booted(): void
    {
        static::creating(function (Resident $resident) {
            $resident->reference ??= Reference::make('RES');
            $resident->residency_status ??= self::PENDING;
        });
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Household, $this>
     */
    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function isVerified(): bool
    {
        return $this->residency_status === self::VERIFIED;
    }

    public function fullName(): string
    {
        return $this->given_name.' '.$this->family_name;
    }
}
