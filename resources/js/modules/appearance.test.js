import { beforeEach, describe, expect, it } from 'vitest';
import { initAppearance } from './appearance';

// One document listener for the whole file.
initAppearance(document);

describe('appearance toggle', () => {
    beforeEach(() => {
        document.documentElement.classList.remove('dark');
        localStorage.clear();
        document.body.innerHTML = `
            <button data-theme-toggle>
                <svg data-theme-icon="sun"></svg><svg data-theme-icon="moon"></svg>
            </button>`;
    });

    it('switches to dark, saves the choice and relabels the button', () => {
        document.querySelector('[data-theme-toggle]').click();

        expect(document.documentElement.classList.contains('dark')).toBe(true);
        expect(localStorage.getItem('appearance')).toBe('dark');
        expect(document.cookie).toContain('appearance=dark');
        expect(
            document
                .querySelector('[data-theme-toggle]')
                .getAttribute('aria-label'),
        ).toBe('Switch to light mode');
        expect(
            document
                .querySelector('[data-theme-icon="moon"]')
                .hasAttribute('hidden'),
        ).toBe(true);
    });

    it('switches back to light', () => {
        document.documentElement.classList.add('dark');
        document.querySelector('[data-theme-toggle]').click();

        expect(document.documentElement.classList.contains('dark')).toBe(false);
        expect(localStorage.getItem('appearance')).toBe('light');
    });
});
