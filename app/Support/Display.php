<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Presentation helpers for Blade views. Storage is UTC; display uses Asia/Manila (PRD).
 */
final class Display
{
    private const TONES = [
        'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger',
        'submitted' => 'info', 'needs_correction' => 'warning', 'under_review' => 'info',
        'approved' => 'success', 'issued' => 'success', 'revoked' => 'danger',
        'assigned' => 'info', 'in_progress' => 'info', 'resolved' => 'success',
        'planned' => 'neutral', 'active' => 'info', 'completed' => 'success', 'cancelled' => 'neutral',
        'draft' => 'neutral', 'published' => 'success', 'archived' => 'neutral',
        'confirmed' => 'success', 'checked_in' => 'info', 'in_service' => 'info', 'no_show' => 'danger',
    ];

    public static function statusLabel(string $status): string
    {
        return ucfirst(str_replace('_', ' ', $status));
    }

    public static function statusTone(string $status): string
    {
        return self::TONES[$status] ?? 'neutral';
    }

    public static function date(?DateTimeInterface $value): string
    {
        return $value === null ? '—' : self::local($value)->format('M j, Y');
    }

    public static function dateTime(?DateTimeInterface $value): string
    {
        return $value === null ? '—' : self::local($value)->format('M j, Y g:i A');
    }

    private static function local(DateTimeInterface $value): CarbonImmutable
    {
        return CarbonImmutable::instance($value)->setTimezone((string) config('prism.display_timezone'));
    }
}
