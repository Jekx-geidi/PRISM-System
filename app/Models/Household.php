<?php

namespace App\Models;

use App\Support\Reference;
use Database\Factories\HouseholdFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $reference
 * @property string $purok
 * @property string $address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Household extends Model
{
    /** @use HasFactory<HouseholdFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['purok', 'address'];

    protected static function booted(): void
    {
        static::creating(function (Household $household) {
            $household->reference ??= Reference::make('HH');
        });
    }

    /**
     * @return HasMany<Resident, $this>
     */
    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}
