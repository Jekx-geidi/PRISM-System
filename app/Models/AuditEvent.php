<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Append-only. Never store descriptions, names or other personal content here.
 *
 * @property string $id
 * @property string|null $actor_id
 * @property string $action
 * @property string $resource_type
 * @property string|null $resource_id
 * @property string|null $from_status
 * @property string|null $to_status
 * @property string|null $reason_code
 * @property string $correlation_id
 * @property CarbonImmutable $created_at
 */
class AuditEvent extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
