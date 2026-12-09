<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;

/**
 * UIS navigation. Resident: Home, Services, Requests, Profile, More. Staff: Home, Work, More.
 * Items appear as their milestone ships; the server still enforces every route.
 */
final class Navigation
{
    /**
     * @return list<array{label: string, href: string, icon: string, match: list<string>}>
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

        return [
            $home,
            ['label' => 'Services', 'href' => '/services', 'icon' => 'layout-grid', 'match' => ['/services']],
            ['label' => 'Requests', 'href' => '/certificates', 'icon' => 'file-text', 'match' => ['/certificates']],
            ['label' => 'Profile', 'href' => '/profile', 'icon' => 'user-round', 'match' => ['/profile']],
            $more,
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
