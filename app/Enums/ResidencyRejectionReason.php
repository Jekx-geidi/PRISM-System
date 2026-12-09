<?php

namespace App\Enums;

/**
 * Coded reasons only: free-text reasons are never written to the audit log.
 */
enum ResidencyRejectionReason: string
{
    case NotAResident = 'not_a_resident';
    case InsufficientEvidence = 'insufficient_evidence';
    case DuplicateRecord = 'duplicate_record';
    case DuplicateMerged = 'duplicate_merged';

    /**
     * Reasons a secretary may pick directly (DuplicateMerged is set by the link action).
     *
     * @return list<string>
     */
    public static function selectable(): array
    {
        return [self::NotAResident->value, self::InsufficientEvidence->value, self::DuplicateRecord->value];
    }
}
