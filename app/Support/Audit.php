<?php

namespace App\Support;

use App\Models\AuditEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;

/**
 * Writes audit events. Pass identifiers and status codes only, never free text or personal data.
 */
final class Audit
{
    public static function record(
        string $action,
        string $resourceType,
        ?string $resourceId,
        ?string $from = null,
        ?string $to = null,
        ?string $reasonCode = null,
        ?string $actorId = null,
    ): AuditEvent {
        return AuditEvent::query()->create([
            'actor_id' => $actorId ?? Auth::id(),
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'from_status' => $from,
            'to_status' => $to,
            'reason_code' => $reasonCode,
            'correlation_id' => self::correlationId(),
        ]);
    }

    public static function correlationId(): string
    {
        $id = Context::get('correlation_id');

        if (! is_string($id)) {
            $id = (string) Str::uuid();
            Context::add('correlation_id', $id);
        }

        return $id;
    }
}
