"use strict";

const CACHE_VERSION = "v4";
const STATIC_CACHE = `static-${CACHE_VERSION}`;
const PAGE_CACHE = `pages-${CACHE_VERSION}`;
const OFFLINE_URL = "/offline";

const PRECACHE_URLS = [
    OFFLINE_URL,
    "/install",
    "/en/install",
    "/ar/install",
    "/es/install",
    "/pt/install",
    "/manifest.json",
    "/logo.png",
    "/favicon.svg",
    "/favicon.ico",
];

async function precache() {
    const cache = await caches.open(STATIC_CACHE);
    await cache.addAll(PRECACHE_URLS);

    try {
        const response = await fetch("/build/manifest.json", { cache: "no-store" });
        if (!response.ok) return;

        const manifest = await response.json();
        const assets = new Set();

        for (const [key, entry] of Object.entries(manifest)) {
            if (entry.file) assets.add(`/build/${entry.file}`);
            for (const css of entry.css || []) assets.add(`/build/${css}`);
            for (const file of entry.assets || []) assets.add(`/build/${file}`);
        }

        // Precache only entry assets to keep install fast and reliable.
        for (const [key, entry] of Object.entries(manifest)) {
            if (entry.isEntry) {
                if (entry.file) assets.add(`/build/${entry.file}`);
                for (const css of entry.css || []) assets.add(`/build/${css}`);
            }
        }

        const urls = Array.from(assets);
        if (urls.length > 0) {
            await Promise.allSettled(urls.map((url) => cache.add(url)));
        }
    } catch (error) {
        // Build manifest may be unavailable in development; ignore.
    }
}

self.addEventListener("install", (event) => {
    event.waitUntil(precache());
    self.skipWaiting();
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => ![STATIC_CACHE, PAGE_CACHE].includes(key))
                    .map((key) => caches.delete(key))
            )
        ).then(() => self.clients.claim())
    );
});

self.addEventListener("fetch", (event) => {
    const { request } = event;

    if (request.method !== "GET") {
        return;
    }

    const url = new URL(request.url);

    // Let cross-origin requests (analytics, fonts, embeds) go to network.
    if (url.origin !== self.location.origin) {
        return;
    }

    // Never cache admin or debugbar requests.
    if (url.pathname.startsWith("/admin") || url.pathname.startsWith("/_debugbar")) {
        return;
    }

    if (request.mode === "navigate") {
        event.respondWith(handleNavigation(request));
        return;
    }

    if (isStaticAsset(url.pathname)) {
        event.respondWith(staleWhileRevalidate(request, STATIC_CACHE));
        return;
    }

    event.respondWith(networkFirst(request, PAGE_CACHE));
});

async function handleNavigation(request) {
    try {
        const response = await fetch(request);
        if (response && response.ok) {
            const copy = response.clone();
            const cache = await caches.open(PAGE_CACHE);
            cache.put(request, copy);
        }
        return response;
    } catch (error) {
        const cached = await caches.match(request);
        if (cached) {
            return cached;
        }

        const offline = await caches.match(OFFLINE_URL);
        if (offline) {
            return offline;
        }

        return new Response("Offline", {
            status: 503,
            statusText: "Offline",
            headers: { "Content-Type": "text/plain; charset=utf-8" },
        });
    }
}

async function staleWhileRevalidate(request, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);

    const networkPromise = fetch(request)
        .then((response) => {
            if (response && response.ok) {
                cache.put(request, response.clone());
            }
            return response;
        })
        .catch(() => null);

    if (cached) {
        eventWait(networkPromise);
        return cached;
    }

    const network = await networkPromise;
    if (network) {
        return network;
    }

    return new Response("", { status: 504, statusText: "Offline" });
}

async function networkFirst(request, cacheName) {
    const cache = await caches.open(cacheName);
    try {
        const response = await fetch(request);
        if (response && response.ok) {
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        const cached = await cache.match(request);
        if (cached) {
            return cached;
        }
        throw error;
    }
}

function isStaticAsset(pathname) {
    return /\.(?:css|js|mjs|map|png|jpg|jpeg|gif|svg|webp|ico|woff2?|ttf|eot)$/i.test(pathname)
        || pathname.startsWith("/build/")
        || pathname.startsWith("/storage/");
}

function eventWait(promise) {
    // Used outside of an event context is a no-op; inside fetch we just let it run.
    if (promise && typeof promise.catch === "function") {
        promise.catch(() => {});
    }
}

self.addEventListener("push", (event) => {
    if (!event.data) {
        return;
    }

    let payload = {};
    try {
        payload = event.data.json();
    } catch (e) {
        payload = { title: "Notification", body: event.data.text() };
    }

    const title = payload.title || "Learn English Audio";
    const options = {
        body: payload.body || "",
        icon: payload.icon || "/logo.png",
        badge: payload.badge || "/logo.png",
        data: {
            url: payload.url || "/",
        },
        tag: payload.tag || "app-notification",
        renotify: Boolean(payload.renotify),
        requireInteraction: Boolean(payload.requireInteraction),
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener("notificationclick", (event) => {
    event.notification.close();

    const targetUrl = (event.notification.data && event.notification.data.url) || "/";

    event.waitUntil(
        clients.matchAll({ type: "window", includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if ("focus" in client) {
                    if (client.url === targetUrl || client.url.endsWith(targetUrl)) {
                        return client.focus();
                    }
                }
            }

            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }

            return undefined;
        })
    );
});

self.addEventListener("message", (event) => {
    if (event.data && event.data.type === "SKIP_WAITING") {
        self.skipWaiting();
    }
});
