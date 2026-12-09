<?php

namespace App\Jobs;

use App\Models\InAppNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Backend.md: notifications dispatch after commit, so a rolled-back transition notifies nobody.
 */
class SendInAppNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $userId,
        public readonly string $type,
        public readonly string $resourceType,
        public readonly string $resourceId,
    ) {
        $this->afterCommit();
    }

    public function handle(): void
    {
        InAppNotification::query()->create([
            'user_id' => $this->userId,
            'type' => $this->type,
            'resource_type' => $this->resourceType,
            'resource_id' => $this->resourceId,
        ]);
    }
}
