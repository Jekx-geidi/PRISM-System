import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';
import { login } from './helpers';

const WCAG = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];

test.describe('resident shell (R09)', () => {
    test('pending resident sees verification banner and resident navigation', async ({
        page,
    }) => {
        await login(page, 'resident.pending@prism.test');

        await expect(page).toHaveURL(/\/home$/);
        await expect(
            page.getByRole('heading', { name: 'Residency verification' }),
        ).toBeVisible();

        const nav = page.getByRole('navigation', {
            name: 'Resident navigation',
        });
        await expect(nav).toContainText('Home');
        await expect(nav).toContainText('Bookings');
        await expect(nav).toContainText('Reports');
        await expect(nav).toContainText('AI Chat');
        await expect(nav).toContainText('Account');
        await expect(nav.getByRole('link', { name: 'Home' })).toHaveAttribute(
            'aria-current',
            'page',
        );

        const results = await new AxeBuilder({ page }).withTags(WCAG).analyze();
        expect(results.violations).toEqual([]);
    });

    test('profile shows only own record and fits 360px', async ({ page }) => {
        await login(page, 'resident.verified@prism.test');
        await page
            .getByRole('navigation', { name: 'Resident navigation' })
            .getByRole('link', { name: 'Account' })
            .click();

        await expect(
            page.locator('#resident-main').getByText('Vera Verified'),
        ).toBeVisible();
        const overflow = await page.evaluate(
            () =>
                document.documentElement.scrollWidth -
                document.documentElement.clientWidth,
        );
        expect(overflow).toBeLessThanOrEqual(0);

        const results = await new AxeBuilder({ page }).withTags(WCAG).analyze();
        expect(results.violations).toEqual([]);
    });

    test('resident cannot open the staff registry', async ({ page }) => {
        await login(page, 'resident.verified@prism.test');

        const response = await page.goto('/staff/residents');

        expect(response?.status()).toBe(403);
        await expect(
            page.getByRole('heading', {
                name: 'You do not have access to this page',
            }),
        ).toBeVisible();
    });

    test('offline: banner shows and pages fall back to the generic offline page', async ({
        page,
        context,
    }) => {
        await login(page, 'resident.pending@prism.test');
        // Wait for the service worker to control the page.
        await page.evaluate(async () => {
            await navigator.serviceWorker.ready;
        });
        await page.reload();

        await context.setOffline(true);
        await expect(page.getByRole('status')).toContainText('You are offline');

        await page.goto('/profile').catch(() => undefined);
        await expect(
            page.getByRole('heading', { name: 'You are offline' }),
        ).toBeVisible();
        await expect(page.getByText('Pia')).toHaveCount(0);

        await context.setOffline(false);
    });

    test('caches hold only public assets, before and after logout', async ({
        page,
    }) => {
        const cachedUrls = () =>
            page.evaluate(async () => {
                const urls: string[] = [];
                for (const key of await caches.keys()) {
                    const cache = await caches.open(key);
                    for (const request of await cache.keys()) {
                        urls.push(new URL(request.url).pathname);
                    }
                }

                return urls;
            });
        const isPublic = (path: string) =>
            path.startsWith('/build/') ||
            path.startsWith('/icons/') ||
            path === '/offline.html';

        await login(page, 'resident.verified@prism.test');
        await page.evaluate(async () => {
            await navigator.serviceWorker.ready;
        });
        await page.reload();
        await page.goto('/profile');

        const beforeLogout = await cachedUrls();
        expect(beforeLogout.length).toBeGreaterThan(0);
        expect(beforeLogout.filter((p) => !isPublic(p))).toEqual([]);

        await page.goto('/more');
        await page.getByRole('button', { name: 'Log out' }).click();
        await page.waitForURL((url) => url.pathname !== '/more');
        await page.waitForLoadState('load');

        expect((await cachedUrls()).filter((p) => !isPublic(p))).toEqual([]);

        await page.goto('/profile');
        await expect(page).toHaveURL(/\/login$/);
    });
});

test.describe('resident profile', () => {
    test('residents can log out from their profile', async ({ page }) => {
        await login(page, 'resident.verified@prism.test');
        await page.goto('/profile');

        await page.getByRole('button', { name: 'Log out' }).click();
        await expect(page).toHaveURL(/\/$/);

        await page.goto('/profile');
        await expect(page).toHaveURL(/\/login$/);
    });
});

test.describe('staff', () => {
    test('secretary without two-factor is sent to security settings', async ({
        page,
    }) => {
        await login(page, 'secretary@prism.test');

        await page.goto('/staff/residents');

        // Security settings first asks to confirm the password.
        await expect(page).toHaveURL(
            /\/(settings\/security|user\/confirm-password)/,
        );
    });
});

test.describe('desktop browser', () => {
    test('uses the top menu instead of the bottom bar and stays accessible', async ({
        page,
    }) => {
        await page.setViewportSize({ width: 1280, height: 800 });
        await login(page, 'resident.verified@prism.test');

        const nav = page.getByRole('navigation', {
            name: 'Resident navigation',
        });
        await expect(nav).toHaveCount(1);
        await expect(nav.getByText('Bookings')).toBeVisible();
        await expect(page.locator('nav.fixed')).toBeHidden();

        const results = await new AxeBuilder({ page }).withTags(WCAG).analyze();
        expect(results.violations).toEqual([]);
    });
});
