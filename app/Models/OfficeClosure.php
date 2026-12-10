<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Whole-day office closure such as a holiday (PRD R14).
 *
 * @property string $id
 * @property CarbonImmutable $date
 * @property string $reason
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class OfficeClosure extends Model
{
    use HasUuids;

    protected $fillable = ['date', 'reason'];

    protected function casts(): array
    {
        return ['date' => 'immutable_date'];
    }
}
