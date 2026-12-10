<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Backend.md: a booking that loses the race (or targets a slot no longer offered) is a conflict.
 * JSON clients get 409; the booking page gets a field error and reloads the free slots.
 */
class SlotUnavailableException extends RuntimeException
{
    public function render(Request $request): JsonResponse|RedirectResponse
    {
        $message = __('That time is no longer available. Please choose another time.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'errors' => ['starts_at' => [$message]]], 409);
        }

        return back()->withInput($request->except('starts_at'))->withErrors(['starts_at' => $message]);
    }
}
