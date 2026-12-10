<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Bookable document service (PRD R13). Fees are display text only.
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $description
 * @property string $requirements_text
 * @property string|null $fee_text
 * @property int $duration_minutes
 * @property bool $active
 * @property int $sort_order
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, HasUuids;

    public const DURATIONS = [15, 30, 60];

    protected $fillable = ['code', 'name', 'description', 'requirements_text', 'fee_text', 'duration_minutes', 'active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'duration_minutes' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<StaffServiceAssignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(StaffServiceAssignment::class);
    }

    /**
     * Staff currently authorized for this service: active assignment and account not disabled.
     *
     * @return BelongsToMany<User, $this>
     */
    public function activeStaff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'staff_service_assignments', 'service_id', 'staff_id')
            ->wherePivot('active', true)
            ->whereNull('users.disabled_at');
    }

    /**
     * R15: a service with no authorized staff cannot be booked.
     *
     * @param  Builder<Service>  $query
     */
    public function scopeBookable(Builder $query): void
    {
        $query->where('active', true)->whereHas('activeStaff');
    }

    public function isBookable(): bool
    {
        return $this->active && $this->activeStaff()->exists();
    }
}
