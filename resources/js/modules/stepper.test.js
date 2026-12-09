import { beforeEach, describe, expect, it } from 'vitest';
import { initSteppers } from './stepper';

function render(step = '1') {
    document.body.innerHTML = `
        <form data-stepper data-step="${step}" novalidate>
            <ol><li data-stepper-dot="1"><span data-step-status></span></li><li data-stepper-dot="2"><span data-step-status></span></li><li data-stepper-dot="3"><span data-step-status></span></li></ol>
            <fieldset data-step-panel="1"><input id="a" name="a" required><button type="button" data-step-next hidden>Next</button></fieldset>
            <fieldset data-step-panel="2"><input id="b" name="b" required><button type="button" data-step-back hidden>Back</button><button type="button" data-step-next hidden>Next</button></fieldset>
            <fieldset data-step-panel="3"><input id="c" name="c"><button type="submit">Create</button></fieldset>
        </form>`;
    initSteppers(document);

    return document.querySelector('form');
}

const visible = () =>
    [...document.querySelectorAll('[data-step-panel]')]
        .filter((p) => !p.hidden)
        .map((p) => p.dataset.stepPanel);

describe('stepper', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
    });

    it('shows only the first step and reveals the step buttons', () => {
        render();
        expect(visible()).toEqual(['1']);
        expect(document.querySelector('[data-step-next]').hidden).toBe(false);
    });

    it('does not advance while the current step has an empty required field', () => {
        render();
        document
            .querySelector('[data-step-panel="1"] [data-step-next]')
            .click();
        expect(visible()).toEqual(['1']);
    });

    it('advances and goes back once the step is valid', () => {
        render();
        document.getElementById('a').value = 'Juan';
        document
            .querySelector('[data-step-panel="1"] [data-step-next]')
            .click();
        expect(visible()).toEqual(['2']);
        expect(document.activeElement?.id).toBe('b');

        document
            .querySelector('[data-step-panel="2"] [data-step-back]')
            .click();
        expect(visible()).toEqual(['1']);
    });

    it('blocks submitting from an early step', () => {
        const form = render();
        const event = new Event('submit', { cancelable: true });
        form.dispatchEvent(event);
        expect(event.defaultPrevented).toBe(true);
    });

    it('opens on the step the server chose after a validation error', () => {
        render('2');
        expect(visible()).toEqual(['2']);
    });

    it('marks earlier steps complete and announces the current one', () => {
        render();
        document.getElementById('a').value = 'Juan';
        document
            .querySelector('[data-step-panel="1"] [data-step-next]')
            .click();

        const dots = [...document.querySelectorAll('[data-stepper-dot]')];
        expect(dots.map((d) => d.dataset.state)).toEqual([
            'complete',
            'current',
            'upcoming',
        ]);
        expect(dots[1].getAttribute('aria-current')).toBe('step');
        expect(dots[0].querySelector('[data-step-status]').textContent).toBe(
            '(completed)',
        );
    });

    it('keeps what was typed when going back', () => {
        render();
        document.getElementById('a').value = 'Juan';
        document
            .querySelector('[data-step-panel="1"] [data-step-next]')
            .click();
        document
            .querySelector('[data-step-panel="2"] [data-step-back]')
            .click();

        expect(document.getElementById('a').value).toBe('Juan');
    });
});
