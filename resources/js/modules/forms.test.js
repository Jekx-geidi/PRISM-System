import { afterEach, describe, expect, it, vi } from 'vitest';
import { initForms } from './forms';

// One set of document listeners for the whole file.
initForms(document, window);

describe('form enhancements', () => {
    afterEach(() => vi.restoreAllMocks());

    it('cancels a data-confirm form when the user says no', () => {
        vi.spyOn(window, 'confirm').mockReturnValue(false);
        document.body.innerHTML =
            '<form data-confirm="Revoke?"><button type="submit">Go</button></form>';
        const event = new Event('submit', { cancelable: true, bubbles: true });
        document.querySelector('form').dispatchEvent(event);

        expect(event.defaultPrevented).toBe(true);
        expect(document.querySelector('button').disabled).toBe(false);
    });

    it('disables submit buttons once a submission starts', () => {
        document.body.innerHTML =
            '<form><button type="submit">Go</button></form>';
        document
            .querySelector('form')
            .dispatchEvent(
                new Event('submit', { cancelable: true, bubbles: true }),
            );

        expect(document.querySelector('button').disabled).toBe(true);
    });

    it('toggles password visibility', () => {
        document.body.innerHTML =
            '<input id="pw" type="password"><button type="button" data-password-toggle="pw">x</button>';
        const button = document.querySelector('button');
        button.click();
        expect(document.getElementById('pw').type).toBe('text');
        expect(button.getAttribute('aria-label')).toBe('Hide password');
        button.click();
        expect(document.getElementById('pw').type).toBe('password');
    });
});
