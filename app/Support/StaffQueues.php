<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Models\User;

/**
 * Work-queue counts for the signed-in staff member's roles (counts only, no records).
 */
final class StaffQueues
{
    /**
     * @return list<array{key: string, count: int}>
     */
    public static function for(User $user): array
    {
        $queues = [];

        if ($user->hasRole(Role::Secretary)) {
            $queues[] = ['key' => 'pending_residents', 'count' => Resident::query()->where('residency_status', Resident::PENDING)->count()];
            $queues[] = ['key' => 'certificates_submitted', 'count' => self::requests(CertificateRequest::SUBMITTED)];
            $queues[] = ['key' => 'certificates_approved', 'count' => self::requests(CertificateRequest::APPROVED)];
        }

        if ($user->hasRole(Role::Captain)) {
            $queues[] = ['key' => 'certificates_under_review', 'count' => self::requests(CertificateRequest::UNDER_REVIEW)];
        }

        return $queues;
    }

    private static function requests(string $status): int
    {
        return CertificateRequest::query()->where('status', $status)->count();
    }
}
