<?php

namespace App\Support;

use Inertia\Inertia;

/**
 * Confirmation messages shown after a successful server mutation (UXS: no optimistic success).
 */
final class Toast
{
    public static function success(string $message): void
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);
    }
}
