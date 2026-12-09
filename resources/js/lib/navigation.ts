import {
    Briefcase,
    FileText,
    Home,
    LayoutGrid,
    Menu,
    UserRound,
    type LucideIcon,
} from 'lucide-react';
import type { Auth } from '@/types/auth';

export type BottomNavItem = {
    label: string;
    href: string;
    icon: LucideIcon;
    /** Path prefixes that mark this item as current. */
    match: string[];
};

/**
 * UIS bottom navigation. Resident: Home, Services, Requests, AI, Profile.
 * Staff: Home, Work, Insights, AI, More. Council: Home, Concerns, Projects, AI, More.
 * Items appear as their milestone ships; the server still enforces every route.
 */
export function bottomNavFor(auth: Auth): BottomNavItem[] {
    const home: BottomNavItem = {
        label: 'Home',
        href: '/home',
        icon: Home,
        match: ['/home'],
    };
    const more: BottomNavItem = {
        label: 'More',
        href: '/more',
        icon: Menu,
        match: ['/more', '/settings'],
    };

    if (auth.user.is_staff) {
        const items: BottomNavItem[] = [home];

        if (auth.can.manageRegistry) {
            items.push({
                label: 'Work',
                href: '/staff/residents',
                icon: Briefcase,
                match: ['/staff'],
            });
        } else if (auth.can.manageAccounts) {
            items.push({
                label: 'Accounts',
                href: '/admin/users',
                icon: Briefcase,
                match: ['/admin'],
            });
        }

        return [...items, more];
    }

    return [
        home,
        {
            label: 'Services',
            href: '/services',
            icon: LayoutGrid,
            match: ['/services'],
        },
        {
            label: 'Requests',
            href: '/certificates',
            icon: FileText,
            match: ['/certificates'],
        },
        {
            label: 'Profile',
            href: '/profile',
            icon: UserRound,
            match: ['/profile'],
        },
        more,
    ];
}

export function isCurrent(item: BottomNavItem, path: string): boolean {
    return item.match.some(
        (prefix) => path === prefix || path.startsWith(`${prefix}/`),
    );
}
