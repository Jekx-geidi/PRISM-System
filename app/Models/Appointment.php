<?php

namespace App\Models;

use App\Models\Concerns\StoresUtc;
use App\Support\Reference;
use Carbon\CarbonImmutable;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Scheduled visit to the barangay hall for a service (PRD R15/R16, UF.md appointment states).
 *
 * @property string $id
 * @property string $reference
 * @property string $resident_id
 * @property string $service_id
 * @property string $assigned_staff_id
 * @property string $booked_by
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 * @property string $purpose
 * @property string $status
 * @property bool $walk_in
 * @property string|null $cancel_reason
 * @property int $version
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Service $service
 * @property-read Resident $resident
 * @property-read User $assignedStaff
 */
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory, HasUuids, StoresUtc;

    public const PENDING = 'pending';

    public const CONFIRMED = 'confirmed';

    public const CHECKED_IN = 'checked_in';

    public const IN_SERVICE = 'in_service';

    public const COMPLETED = 'completed';

    public const CANCELLED = 'cancelled';

    public const NO_SHOW = 'no_show';

    /** Statuses that occupy the staff member's time (mirrors the exclusion constraint). */
    public const ACTIVE = [self::PENDING, self::CONFIRMED, self::CHECKED_IN, self::IN_SERVICE];

    protected $fillable = ['service_id', 'starts_at', 'ends_at', 'purpose'];

    protected $attributes = [
        'status' => self::CONFIRMED,
        'walk_in' => false,
        'version' => 1,
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            $appointment->reference ??= Reference::make('BK');
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'walk_in' => 'boolean',
            'version' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return BelongsTo<Resident, $this>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    /**
     * @param  Builder<Appointment>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', self::ACTIVE);
    }

    /**
     * @param  Builder<Appointment>  $query
     */
    public function scopeOverlapping(Builder $query, CarbonImmutable $start, CarbonImmutable $end): void
    {
        $query->where('starts_at', '<', $end)->where('ends_at', '>', $start);
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE, true);
    }
}
