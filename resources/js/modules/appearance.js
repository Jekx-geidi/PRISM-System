/**
 * Light / dark toggle: <button data-theme-toggle>. Saves the choice in localStorage and the
 * "appearance" cookie, which the server reads to render the right theme before paint.
 */
export function resolvedAppearance(doc = document) {
    return doc.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

function render(doc) {
    const dark = resolvedAppearance(doc) === 'dark';

    doc.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute(
            'aria-label',
            dark ? 'Switch to light mode' : 'Switch to dark mode',
        );
        button
            .querySelector('[data-theme-icon="sun"]')
            ?.toggleAttribute('hidden', !dark);
        button
            .querySelector('[data-theme-icon="moon"]')
            ?.toggleAttribute('hidden', dark);
    });
}

export function setAppearance(
    mode,
    doc = document,
    storage = window.localStorage,
) {
    doc.documentElement.classList.toggle('dark', mode === 'dark');
    doc.documentElement.style.colorScheme = mode;
    storage?.setItem('appearance', mode);
    doc.cookie = `appearance=${mode};path=/;max-age=${365 * 24 * 60 * 60};SameSite=Lax`;
    render(doc);
}

export function initAppearance(doc = document) {
    doc.addEventListener('click', (event) => {
        const button =
            event.target instanceof Element
                ? event.target.closest('[data-theme-toggle]')
                : null;

        if (button) {
            setAppearance(
                resolvedAppearance(doc) === 'dark' ? 'light' : 'dark',
                doc,
            );
        }
    });

    render(doc);
}
