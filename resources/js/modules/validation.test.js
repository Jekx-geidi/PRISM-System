import { beforeEach, describe, expect, it } from 'vitest';
import { initValidation, validateField } from './validation';

function render() {
    document.body.innerHTML = `
        <form data-validate novalidate>
            <input id="email" name="email" type="email" required
                   data-error-required="Enter your email address." data-error-type="Enter a valid email address.">
            <p id="email-error" data-error-for="email"></p>
            <input id="address" name="address" required data-hint="address-hint">
            <p id="address-hint">hint</p>
            <p id="address-error" data-error-for="address"></p>
            <input id="password" name="password" type="password" value="secret-1">
            <input id="password_confirmation" name="password_confirmation" type="password"
                   data-match="password" data-error-match="The passwords do not match.">
            <p id="password_confirmation-error" data-error-for="password_confirmation"></p>
            <button type="submit">Go</button>
        </form>`;
    initValidation(document);

    return document.querySelector('form');
}

describe('inline validation', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
    });

    it('shows the custom required message and links it to the field', () => {
        render();
        const email = document.getElementById('email');

        expect(validateField(email)).toBe(false);
        expect(document.getElementById('email-error').textContent).toBe(
            'Enter your email address.',
        );
        expect(email.getAttribute('aria-invalid')).toBe('true');
        expect(email.getAttribute('aria-describedby')).toBe('email-error');
    });

    it('explains a badly formatted email, then clears once fixed', () => {
        render();
        const email = document.getElementById('email');
        email.value = 'not-an-email';
        validateField(email);
        expect(document.getElementById('email-error').textContent).toBe(
            'Enter a valid email address.',
        );

        email.value = 'juan@example.com';
        expect(validateField(email)).toBe(true);
        expect(document.getElementById('email-error').textContent).toBe('');
        expect(email.hasAttribute('aria-invalid')).toBe(false);
    });

    it('keeps the hint described alongside the error', () => {
        render();
        const address = document.getElementById('address');
        validateField(address);
        expect(address.getAttribute('aria-describedby')).toBe(
            'address-hint address-error',
        );
    });

    it('flags a confirmation that does not match', () => {
        render();
        const confirmation = document.getElementById('password_confirmation');
        confirmation.value = 'different';
        expect(validateField(confirmation)).toBe(false);
        expect(
            document.getElementById('password_confirmation-error').textContent,
        ).toBe('The passwords do not match.');
    });

    it('blocks submit and focuses the first invalid field', () => {
        const form = render();
        const event = new Event('submit', { cancelable: true, bubbles: true });
        form.dispatchEvent(event);

        expect(event.defaultPrevented).toBe(true);
        expect(document.activeElement?.id).toBe('email');
    });
});
