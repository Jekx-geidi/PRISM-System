import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

test.describe('login page at 360px', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
    });

    test('shows labelled email and password fields', async ({ page }) => {
        await expect(page.getByLabel('Email address')).toBeVisible();
        await expect(
            page.getByRole('textbox', { name: 'Password', exact: true }),
        ).toBeVisible();
    });

    test('does not scroll horizontally', async ({ page }) => {
        const overflow = await page.evaluate(
            () =>
                document.documentElement.scrollWidth -
                document.documentElement.clientWidth,
        );

        expect(overflow).toBeLessThanOrEqual(0);
    });

    test('has no WCAG 2.2 A/AA axe violations', async ({ page }) => {
        const results = await new AxeBuilder({ page })
            .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
            .analyze();

        expect(results.violations).toEqual([]);
    });
});
