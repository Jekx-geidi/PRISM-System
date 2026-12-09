<?php

namespace App\Support;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Backend.md: create and transition mutations accept an Idempotency-Key header.
 *
 * The key row is inserted in the same transaction as the action, so a concurrent duplicate waits
 * on the unique index and then replays the stored result. If the action fails, the key is released.
 */
final class Idempotency
{
    public const HEADER = 'Idempotency-Key';

    private const TTL_HOURS = 24;

    /**
     * @param  array<string, mixed>  $payload  validated input that identifies the request
     * @param  Closure(): string  $action  performs the mutation and returns a resource reference
     */
    public static function run(User $user, string $route, ?string $key, array $payload, Closure $action): string
    {
        if ($key === null || $key === '') {
            return $action();
        }

        if (strlen($key) > 100) {
            throw ValidationException::withMessages(['idempotency_key' => __('Idempotency key is too long.')]);
        }

        ksort($payload);
        $hash = hash('sha256', (string) json_encode($payload));

        return DB::transaction(function () use ($user, $route, $key, $hash, $action) {
            $scope = DB::table('idempotency_keys')->where('user_id', $user->id)->where('route', $route)->where('key', $key);

            (clone $scope)->where('expires_at', '<', now())->delete();

            $inserted = DB::table('idempotency_keys')->insertOrIgnore([
                'id' => (string) Str::uuid(),
                'user_id' => $user->id,
                'route' => $route,
                'key' => $key,
                'request_hash' => $hash,
                'expires_at' => now()->addHours(self::TTL_HOURS),
                'created_at' => now(),
            ]);

            if ($inserted === 0) {
                $existing = (clone $scope)->first(['request_hash', 'response_reference']);

                if ($existing === null || $existing->request_hash !== $hash || $existing->response_reference === null) {
                    throw ValidationException::withMessages(['idempotency_key' => __('This request was already sent with different details. Reload the page and try again.')]);
                }

                return (string) $existing->response_reference;
            }

            $reference = $action();
            (clone $scope)->update(['response_reference' => $reference]);

            return $reference;
        });
    }
}
