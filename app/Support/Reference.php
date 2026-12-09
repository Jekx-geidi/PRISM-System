<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Human-readable, non-sequential references (e.g. RES-7K2M9QXA). Uniqueness enforced by the database.
 */
final class Reference
{
    private const ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public static function make(string $prefix, int $length = 8): string
    {
        $chars = '';
        for ($i = 0; $i < $length; $i++) {
            $chars .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return Str::upper($prefix).'-'.$chars;
    }
}
