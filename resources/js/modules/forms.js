/**
 * Small progressive enhancements for server-rendered forms. Every form still works
 * without JavaScript; these only prevent double submits and add confirmations.
 */
export function initForms(doc = document, win = window) {
    // Ask before destructive actions: <form data-confirm="Revoke this certificate?">
    doc.addEventListener(
        'submit',
        (event) => {
            const form = event.target;
            const message =
                form instanceof HTMLFormElement
                    ? form.dataset.confirm
                    : undefined;

            if (message && !win.confirm(message)) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        },
        true,
    );

    // Disable submit buttons once a submission is under way (bubble phase, so the
    // offline and confirm guards above get the first chance to cancel it).
    doc.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
            return;
        }

        form.setAttribute('aria-busy', 'true');
        form.querySelectorAll(
            'button[type="submit"], button:not([type])',
        ).forEach((button) => {
            button.disabled = true;
            button.querySelector('[data-spinner]')?.removeAttribute('hidden');
        });
    });

    // Show / hide password: <button data-password-toggle="password">
    doc.addEventListener('click', (event) => {
        const button =
            event.target instanceof Element
                ? event.target.closest('[data-password-toggle]')
                : null;

        if (!button) {
            return;
        }

        const input = doc.getElementById(button.dataset.passwordToggle ?? '');

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute(
            'aria-label',
            show ? 'Hide password' : 'Show password',
        );
    });
}
