import { expect, type Page } from '@playwright/test';

/** Synthetic demo accounts created by database/seeders/DatabaseSeeder.php. */
export const PASSWORD = process.env.SEED_PASSWORD ?? 'password';

export async function login(page: Page, email: string): Promise<void> {
    await page.goto('/login');
    await page.getByLabel('Email address').fill(email);
    await page
        .getByRole('textbox', { name: 'Password', exact: true })
        .fill(PASSWORD);
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page).not.toHaveURL(/\/login$/);
    // Server-rendered pages: wait for the stylesheet so responsive (hidden) markup is settled.
    await page.waitForLoadState('load');
}
