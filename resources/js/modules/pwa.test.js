import { beforeEach, describe, expect, it } from 'vitest';
import { clearAppCaches, installMode, resetInstallStateForTests } from './pwa';

// jsdom has no matchMedia, so each test passes a small fake window.
function fakeWindow({
    standalone = false,
    userAgent = 'Mozilla/5.0 (X11; Linux x86_64)',
} = {}) {
    return {
        matchMedia: (query) => ({
            matches: standalone && query === '(display-mode: standalone)',
        }),
        navigator: { userAgent },
    };
}

describe('pwa', () => {
    beforeEach(() => resetInstallStateForTests());

    it('reports installed when running standalone', () => {
        expect(installMode(fakeWindow({ standalone: true }))).toBe('installed');
    });

    it('offers iOS steps on iPhone Safari', () => {
        const win = fakeWindow({
            userAgent: 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X)',
        });
        expect(installMode(win)).toBe('ios');
    });

    it('is unavailable in other browsers without an install prompt', () => {
        expect(installMode(fakeWindow())).toBe('unavailable');
    });

    it('deletes every cache', async () => {
        const deleted = [];
        const win = {
            caches: {
                keys: async () => ['a', 'b'],
                delete: async (key) => deleted.push(key),
            },
            navigator: {},
        };
        await clearAppCaches(win);
        expect(deleted).toEqual(['a', 'b']);
    });
});
