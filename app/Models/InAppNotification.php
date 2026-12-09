<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * In-app notification (Database.md `notifications`). Holds a type and a resource pointer only,
 * never free text or personal data. Not Laravel's database notification channel.
 *
 * @property string $id
 * @property string $user_id
 * @property string $type
 * @property string $resource_type
 * @property string $resource_id
 * @property CarbonImmutable|null $read_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class InAppNotification extends Model
{
    use HasUuids;

    protected $table = 'notifications';

    protected $fillable = ['user_id', 'type', 'resource_type', 'resource_id'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
