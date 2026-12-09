/**
 * Service worker registration and cache clearing (Frontend.md PWA rules).
 * Registered only for production builds; the SW never caches private data.
 */
export function registerServiceWorker(): void {
    if (!import.meta.env.PROD || !('serviceWorker' in navigator)) {
        return;
    }

    window.addEventListener('load', () => {
        void navigator.serviceWorker.register('/sw.js', { scope: '/' });
    });
}

/** Delete every app cache. Called on logout and when the app updates. */
export async function clearAppCaches(): Promise<void> {
    if ('caches' in window) {
        const keys = await caches.keys();
        await Promise.all(keys.map((key) => caches.delete(key)));
    }

    navigator.serviceWorker?.controller?.postMessage({ type: 'clear-caches' });
}

/** Chromium's install event (not in the TS DOM lib). */
type BeforeInstallPromptEvent = Event & {
    prompt: () => Promise<void>;
    userChoice: Promise<{ outcome: 'accepted' | 'dismissed' }>;
};

export type InstallMode = 'installed' | 'prompt' | 'ios' | 'unavailable';

let deferredPrompt: BeforeInstallPromptEvent | null = null;
let capturing = false;
const listeners = new Set<() => void>();

function notify(): void {
    listeners.forEach((listener) => listener());
}

/**
 * Keep the browser's install prompt so an "Install app" button can show it later.
 * Call once at startup.
 */
export function captureInstallPrompt(): void {
    if (capturing || typeof window === 'undefined') {
        return;
    }

    capturing = true;
    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event as BeforeInstallPromptEvent;
        notify();
    });
    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        notify();
    });
}

export function isStandalone(): boolean {
    return (
        window.matchMedia('(display-mode: standalone)').matches ||
        (navigator as Navigator & { standalone?: boolean }).standalone === true
    );
}

/** How PRISM can be added to the home screen in the current browser. */
export function installMode(): InstallMode {
    if (isStandalone()) {
        return 'installed';
    }

    if (deferredPrompt) {
        return 'prompt';
    }

    return /iphone|ipad|ipod/i.test(navigator.userAgent)
        ? 'ios'
        : 'unavailable';
}

/** Show the browser's install dialog. Resolves true if the user accepted. */
export async function promptInstall(): Promise<boolean> {
    const event = deferredPrompt;

    if (!event) {
        return false;
    }

    deferredPrompt = null;
    await event.prompt();
    const choice = await event.userChoice;
    notify();

    return choice.outcome === 'accepted';
}

export function subscribeInstall(listener: () => void): () => void {
    listeners.add(listener);

    return () => listeners.delete(listener);
}

export function resetInstallStateForTests(): void {
    deferredPrompt = null;
}
