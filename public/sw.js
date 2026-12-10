/*
 * PRISM service worker (Frontend.md PWA rules):
 * - caches ONLY the generic offline page, icons and hashed build assets ('/build/');
 * - everything else (pages, JSON, AI, downloads, verification) is network-only, never cached;
 * - navigation failures fall back to the generic offline page;
 * - on logout the page posts {type: 'clear-caches'} and all caches are deleted.
 */
const VERSION = 'prism-v2';
const SHELL = ['/offline.html', '/icons/icon-192.png', '/icons/icon-512.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(VERSION).then((cache) => cache.addAll(SHELL)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== VERSION)
                        .map((key) => caches.delete(key)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'clear-caches') {
        event.waitUntil(
            caches
                .keys()
                .then((keys) =>
                    Promise.all(keys.map((key) => caches.delete(key))),
                ),
        );
    }
});

function isCacheableAsset(url) {
    return (
        url.origin === self.location.origin &&
        (url.pathname.startsWith('/build/') || SHELL.includes(url.pathname))
    );
}

self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (request.method !== 'GET') {
        return; // mutations always go to the network
    }

    const url = new URL(request.url);

    if (request.mode === 'navigate') {
        // Network-only for pages; generic offline page if the network fails.
        event.respondWith(
            fetch(request).catch(() => caches.match('/offline.html')),
        );

        return;
    }

    if (isCacheableAsset(url)) {
        // Hashed, immutable public assets: cache-first.
        event.respondWith(
            caches.match(request).then(
                (cached) =>
                    cached ||
                    fetch(request).then((response) => {
                        if (response.ok) {
                            const copy = response.clone();
                            caches
                                .open(VERSION)
                                .then((cache) => cache.put(request, copy));
                        }

                        return response;
                    }),
            ),
        );
    }

    // Anything else: default browser behaviour (network), never cached by us.
});
