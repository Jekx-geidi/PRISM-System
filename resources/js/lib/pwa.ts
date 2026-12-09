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
