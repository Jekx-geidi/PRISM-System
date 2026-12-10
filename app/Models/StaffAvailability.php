<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Weekly working window (PRD R14). Several rows per day express breaks as gaps.
 * day_of_week is ISO (1 = Monday) and times are Asia/Manila wall-clock times (HH:MM:SS).
 *
 * @property string $id
 * @property string $staff_id
 * @property int $day_of_week
 * @property string $start_time
 * @property string $end_time
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class StaffAvailability extends Model
{
    use HasUuids;

    protected $table = 'staff_availability';

    protected $fillable = ['staff_id', 'day_of_week', 'start_time', 'end_time'];

    protected function casts(): array
    {
        return ['day_of_week' => 'integer'];
    }
}
