const CACHE_PREFIX = 'rentwala-static-';
const CACHE_NAME = `${CACHE_PREFIX}v1`;
const STATIC_ASSETS = [
    '/manifest.webmanifest',
    '/offline.html',
    '/pwa.js',
    '/icons/rentwala-192.png',
    '/icons/rentwala-512.png',
    '/icons/apple-touch-icon.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const cacheNames = await caches.keys();

        await Promise.all(cacheNames
            .filter((cacheName) => cacheName.startsWith(CACHE_PREFIX) && cacheName !== CACHE_NAME)
            .map((cacheName) => caches.delete(cacheName)));

        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin || url.pathname.startsWith('/api/')) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request, { cache: 'no-store' })
                .catch(async () => (await caches.match('/offline.html')) || Response.error()),
        );

        return;
    }

    if (url.search || (!STATIC_ASSETS.includes(url.pathname) && !url.pathname.startsWith('/build/assets/'))) {
        return;
    }

    event.respondWith((async () => {
        const cache = await caches.open(CACHE_NAME);
        const cachedResponse = await cache.match(request);

        if (cachedResponse) {
            return cachedResponse;
        }

        const response = await fetch(request);
        const cacheControl = (response.headers.get('Cache-Control') || '').toLowerCase();

        if (
            response.ok
            && response.type === 'basic'
            && !response.headers.has('Set-Cookie')
            && !cacheControl.includes('private')
            && !cacheControl.includes('no-store')
        ) {
            await cache.put(request, response.clone());
        }

        return response;
    })());
});
