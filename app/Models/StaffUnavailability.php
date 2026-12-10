<?php

namespace App\Models;

use App\Models\Concerns\StoresUtc;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Absence, leave or other unavailability range (PRD R14). Absent staff receive no new appointments.
 *
 * @property string $id
 * @property string $staff_id
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 * @property string $reason
 * @property string $created_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class StaffUnavailability extends Model
{
    use HasUuids, StoresUtc;

    protected $table = 'staff_unavailability';

    protected $fillable = ['staff_id', 'starts_at', 'ends_at', 'reason', 'created_by'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
        ];
    }
}
