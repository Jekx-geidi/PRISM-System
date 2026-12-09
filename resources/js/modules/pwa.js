/**
 * Service worker registration, cache clearing and the "Install app" button
 * (Frontend.md PWA rules). The service worker never caches private data.
 */
let deferredPrompt = null;

export function isStandalone(win = window) {
    return (
        win.matchMedia('(display-mode: standalone)').matches ||
        win.navigator.standalone === true
    );
}

/** How PRISM can be added to the home screen: installed | prompt | ios | unavailable. */
export function installMode(win = window) {
    if (isStandalone(win)) {
        return 'installed';
    }

    if (deferredPrompt) {
        return 'prompt';
    }

    return /iphone|ipad|ipod/i.test(win.navigator.userAgent)
        ? 'ios'
        : 'unavailable';
}

/** Delete every app cache. Called on logout and when the app updates. */
export async function clearAppCaches(win = window) {
    if ('caches' in win) {
        const keys = await win.caches.keys();
        await Promise.all(keys.map((key) => win.caches.delete(key)));
    }

    win.navigator.serviceWorker?.controller?.postMessage({
        type: 'clear-caches',
    });
}

function renderInstallButtons(doc, win) {
    const mode = installMode(win);

    doc.querySelectorAll('[data-install]').forEach((root) => {
        root.hidden = mode === 'installed' || mode === 'unavailable';
        const steps = root.querySelector('[data-install-steps]');

        if (steps && mode !== 'ios') {
            steps.hidden = true;
        }
    });
}

export function initPwa(
    doc = document,
    win = window,
    { production = import.meta.env.PROD } = {},
) {
    if (production && 'serviceWorker' in win.navigator) {
        win.addEventListener('load', () => {
            void win.navigator.serviceWorker.register('/sw.js', { scope: '/' });
        });
    }

    win.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
        renderInstallButtons(doc, win);
    });
    win.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        renderInstallButtons(doc, win);
    });

    doc.addEventListener('click', async (event) => {
        const button =
            event.target instanceof Element
                ? event.target.closest('[data-install-button]')
                : null;

        if (!button) {
            return;
        }

        if (deferredPrompt) {
            const prompt = deferredPrompt;
            deferredPrompt = null;
            await prompt.prompt();
            await prompt.userChoice;
            renderInstallButtons(doc, win);

            return;
        }

        const steps = button
            .closest('[data-install]')
            ?.querySelector('[data-install-steps]');

        if (steps) {
            steps.hidden = !steps.hidden;
            button.setAttribute('aria-expanded', String(!steps.hidden));
        }
    });

    // Private pages must not survive a logout on a shared phone.
    doc.addEventListener('submit', (event) => {
        if (
            event.target instanceof HTMLFormElement &&
            event.target.hasAttribute('data-logout')
        ) {
            void clearAppCaches(win);
        }
    });

    if (isStandalone(win)) {
        doc.documentElement.dataset.standalone = 'true';
    }

    renderInstallButtons(doc, win);
}

export function resetInstallStateForTests() {
    deferredPrompt = null;
}
