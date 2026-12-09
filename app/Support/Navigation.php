<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;

/**
 * UIS navigation. Resident: Home, Bookings, Reports, AI Chat, Account. Staff: Home, Work, More.
 * Items appear as their milestone ships; the server still enforces every route.
 */
final class Navigation
{
    /**
     * @return list<array{label: string, href: ?string, icon: string, match: list<string>, unavailable?: string}>
     */
    public static function for(User $user): array
    {
        $home = ['label' => 'Home', 'href' => '/home', 'icon' => 'house', 'match' => ['/home']];
        $more = ['label' => 'More', 'href' => '/more', 'icon' => 'menu', 'match' => ['/more', '/settings']];

        if ($user->isStaff()) {
            $items = [$home];

            if ($user->hasAnyRole([Role::Secretary, Role::Captain])) {
                $items[] = ['label' => 'Work', 'href' => '/staff', 'icon' => 'briefcase', 'match' => ['/staff']];
            } elseif ($user->hasRole(Role::Admin)) {
                $items[] = ['label' => 'Accounts', 'href' => '/admin/users', 'icon' => 'briefcase', 'match' => ['/admin']];
            }

            $items[] = $more;

            return $items;
        }

        // Resident portal. Bookings, Reports and AI Chat are shown as "coming soon" (not links)
        // until their milestones ship.
        return [
            $home,
            ['label' => 'Bookings', 'href' => null, 'icon' => 'calendar-days', 'match' => [], 'unavailable' => 'Appointment booking is not available in this pilot yet.'],
            ['label' => 'Reports', 'href' => null, 'icon' => 'file-warning', 'match' => [], 'unavailable' => 'Concern reporting is not available in this pilot yet.'],
            ['label' => 'AI Chat', 'href' => null, 'icon' => 'bot', 'match' => [], 'unavailable' => 'PRISMS AI is not available in this pilot yet.'],
            ['label' => 'Account', 'href' => '/profile', 'icon' => 'user-round', 'match' => ['/profile']],
        ];
    }

    /**
     * @param  array{match: list<string>}  $item
     */
    public static function isCurrent(array $item, string $path): bool
    {
        foreach ($item['match'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }
}
