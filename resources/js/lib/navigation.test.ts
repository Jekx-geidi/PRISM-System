import { describe, expect, it } from 'vite-plus/test';
import type { Auth } from '@/types/auth';
import { bottomNavFor, isCurrent } from './navigation';

function auth(
    overrides: Partial<Auth['user']>,
    can: Partial<Auth['can']> = {},
): Auth {
    return {
        user: {
            id: 'u1',
            name: 'Test',
            email: 't@example.test',
            email_verified_at: null,
            two_factor_enabled: false,
            roles: ['resident'],
            is_staff: false,
            residency_status: 'pending',
            ...overrides,
        },
        can: {
            manageRegistry: false,
            reviewCertificates: false,
            manageAccounts: false,
            ...can,
        },
        unreadNotifications: 0,
    };
}

describe('bottomNavFor', () => {
    it('gives residents Home, Services, Requests, Profile and More', () => {
        expect(bottomNavFor(auth({})).map((i) => i.label)).toEqual([
            'Home',
            'Services',
            'Requests',
            'Profile',
            'More',
        ]);
    });

    it('marks Requests current on a request detail page', () => {
        const requests = bottomNavFor(auth({})).find(
            (i) => i.label === 'Requests',
        )!;

        expect(isCurrent(requests, '/certificates/abc')).toBe(true);
    });

    it('gives the secretary a Work entry to the staff hub', () => {
        const items = bottomNavFor(
            auth(
                { roles: ['secretary'], is_staff: true },
                { manageRegistry: true, reviewCertificates: true },
            ),
        );

        expect(items.map((i) => i.label)).toEqual(['Home', 'Work', 'More']);
        expect(items[1].href).toBe('/staff');
    });

    it('gives the captain a Work entry for approvals', () => {
        const items = bottomNavFor(
            auth(
                { roles: ['captain'], is_staff: true },
                { reviewCertificates: true },
            ),
        );

        expect(items[1]).toMatchObject({ label: 'Work', href: '/staff' });
    });

    it('never shows registry work to an admin', () => {
        const items = bottomNavFor(
            auth(
                { roles: ['admin'], is_staff: true },
                { manageAccounts: true },
            ),
        );

        expect(items.some((i) => i.href.startsWith('/staff'))).toBe(false);
    });
});

describe('isCurrent', () => {
    it('matches the prefix and its children but not lookalikes', () => {
        const [home, work] = bottomNavFor(
            auth(
                { roles: ['secretary'], is_staff: true },
                { manageRegistry: true, reviewCertificates: true },
            ),
        );

        expect(isCurrent(work, '/staff/residents/abc')).toBe(true);
        expect(isCurrent(home, '/home')).toBe(true);
        expect(isCurrent(home, '/homepage')).toBe(false);
    });
});
