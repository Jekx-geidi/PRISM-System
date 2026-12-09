<?php

namespace App\Enums;

/**
 * Database.md roles. Values are the `roles.name` column.
 */
enum Role: string
{
    case Admin = 'admin';
    case Captain = 'captain';
    case Secretary = 'secretary';
    case Councilor = 'councilor';
    case Resident = 'resident';

    public function isStaff(): bool
    {
        return $this !== self::Resident;
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
