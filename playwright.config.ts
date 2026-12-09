import { defineConfig, devices } from '@playwright/test';

const port = Number(process.env.E2E_PORT ?? 8010);

// Browser smoke tests against the locally served app (dev database, synthetic data only).
// Requires `npm run build` and a migrated database.
export default defineConfig({
    testDir: 'tests/e2e',
    forbidOnly: !!process.env.CI,
    retries: 0,
    reporter: process.env.CI ? 'line' : 'list',
    use: {
        baseURL: `http://127.0.0.1:${port}`,
        trace: 'retain-on-failure',
    },
    projects: [
        // UIS/Frontend: 360px is the minimum supported mobile width.
        {
            name: 'mobile-360',
            use: {
                ...devices['Pixel 7'],
                viewport: { width: 360, height: 780 },
            },
        },
    ],
    webServer: {
        command: `php artisan serve --host=127.0.0.1 --port=${port}`,
        url: `http://127.0.0.1:${port}/up`,
        reuseExistingServer: !process.env.CI,
        timeout: 60_000,
    },
});
