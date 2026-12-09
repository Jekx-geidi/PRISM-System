<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CertificateRequest;
use App\Models\InAppNotification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Backend.md GET /api/notifications and POST /api/notifications/{id}/read. Own notifications only;
 * another user's ID returns 404.
 */
class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = InAppNotification::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(50)
            ->get();

        $references = CertificateRequest::query()
            ->whereIn('id', $notifications->where('resource_type', 'certificate_request')->pluck('resource_id'))
            ->pluck('reference', 'id');

        return response()->json([
            'data' => $notifications->map(fn (InAppNotification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'reference' => $references[$n->resource_id] ?? null,
                'url' => $n->resource_type === 'certificate_request' ? route('certificates.show', $n->resource_id, false) : null,
                'read_at' => $n->read_at?->toIso8601String(),
                'created_at' => $n->created_at?->toIso8601String(),
            ])->values(),
            'unread' => self::unreadCount($user),
        ]);
    }

    public function read(Request $request, string $notification): JsonResponse
    {
        $user = $request->user();
        $model = InAppNotification::query()->where('user_id', $user->id)->whereKey($notification)->first();

        abort_if($model === null, 404);

        if ($model->read_at === null) {
            $model->read_at = now();
            $model->save();
        }

        return response()->json(['unread' => self::unreadCount($user)]);
    }

    public static function unreadCount(User $user): int
    {
        return InAppNotification::query()->where('user_id', $user->id)->whereNull('read_at')->count();
    }
}
