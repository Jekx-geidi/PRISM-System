import { describe, expect, it } from 'vitest';
import { initCarousels } from './carousel';

describe('onboarding carousel', () => {
    it('marks the clicked dot as current and scrolls to its slide', () => {
        document.body.innerHTML = `
            <section data-carousel>
                <div data-carousel-track><div data-carousel-slide></div><div data-carousel-slide></div></div>
                <button data-carousel-dot="0" aria-current="true"></button>
                <button data-carousel-dot="1"></button>
            </section>`;
        const track = document.querySelector('[data-carousel-track]');
        const calls = [];
        track.scrollTo = (options) => calls.push(options);
        initCarousels(document);

        document.querySelector('[data-carousel-dot="1"]').click();

        expect(
            document
                .querySelector('[data-carousel-dot="1"]')
                .getAttribute('aria-current'),
        ).toBe('true');
        expect(
            document
                .querySelector('[data-carousel-dot="0"]')
                .hasAttribute('aria-current'),
        ).toBe(false);
        expect(calls).toHaveLength(1);
    });
});
