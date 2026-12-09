import { afterEach, describe, expect, it, vi } from 'vitest';
import { initOffline } from './offline';

describe('offline guard', () => {
    afterEach(() => vi.restoreAllMocks());

    it('shows the banner and blocks submits while offline', () => {
        vi.spyOn(window.navigator, 'onLine', 'get').mockReturnValue(false);
        document.body.innerHTML =
            '<div data-offline-banner hidden></div><form></form>';
        initOffline(document, window);

        expect(document.querySelector('[data-offline-banner]').hidden).toBe(
            false,
        );
        const event = new Event('submit', { cancelable: true, bubbles: true });
        document.querySelector('form').dispatchEvent(event);
        expect(event.defaultPrevented).toBe(true);
    });

    it('keeps the banner hidden online', () => {
        vi.spyOn(window.navigator, 'onLine', 'get').mockReturnValue(true);
        document.body.innerHTML = '<div data-offline-banner></div>';
        initOffline(document, window);
        expect(document.querySelector('[data-offline-banner]').hidden).toBe(
            true,
        );
    });
});
