const CACHE_NAME = 'keystone-cbt-documents-v1';
const ATTEMPT_PATH = /^\/student\/examinations\/attempts\/\d+$/;

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) =>
    event.waitUntil(
        (async () => {
            await self.clients.claim();
            const cacheNames = await caches.keys();
            await Promise.all(
                cacheNames
                    .filter(
                        (name) =>
                            name.startsWith('keystone-cbt-documents-') &&
                            name !== CACHE_NAME,
                    )
                    .map((name) => caches.delete(name)),
            );
        })(),
    ),
);

self.addEventListener('message', (event) => {
    if (
        event.data?.type !== 'CACHE_ATTEMPT_DOCUMENT' ||
        typeof event.data.url !== 'string'
    )
        return;
    event.waitUntil(
        (async () => {
            const url = new URL(event.data.url, self.location.origin);
            if (!ATTEMPT_PATH.test(url.pathname)) return;
            const response = await fetch(url.href, { credentials: 'include' });
            if (response.ok)
                await (
                    await caches.open(CACHE_NAME)
                ).put(url.href, response.clone());
        })().catch(() => undefined),
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);
    if (
        request.mode !== 'navigate' ||
        url.origin !== self.location.origin ||
        !ATTEMPT_PATH.test(url.pathname)
    )
        return;
    event.respondWith(
        fetch(request)
            .then(async (response) => {
                if (response.ok)
                    await (
                        await caches.open(CACHE_NAME)
                    ).put(request, response.clone());
                return response;
            })
            .catch(
                async () => (await caches.match(request)) ?? Response.error(),
            ),
    );
});
