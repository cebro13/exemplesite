const CACHE_NAME = 'laliste-v3.4';
const ASSETS = [
    './',
    './index.html',
    './catalog.js',
    './recipes.js',
    'https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/umd/react.production.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/umd/react-dom.production.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/babel-standalone/7.23.9/babel.min.js',
    'https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap',
];

self.addEventListener('install', e => {
    e.waitUntil(caches.open(CACHE_NAME).then(c => c.addAll(ASSETS)));
    self.skipWaiting();
});

self.addEventListener('activate', e => {
    e.waitUntil(caches.keys().then(keys => Promise.all(
        keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k))
    )));
    self.clients.claim();
});

self.addEventListener('fetch', e => {
    const url = new URL(e.request.url);
    // API calls: network first, no cache
    if (url.pathname.includes('api.php')) {
        e.respondWith(fetch(e.request).catch(() => new Response(
            JSON.stringify({ data: [], version: '0' }),
            { headers: { 'Content-Type': 'application/json' } }
        )));
        return;
    }
    // Static assets: cache first
    e.respondWith(
        caches.match(e.request).then(cached => cached || fetch(e.request).then(res => {
            if (res.ok) {
                const clone = res.clone();
                caches.open(CACHE_NAME).then(c => c.put(e.request, clone));
            }
            return res;
        }))
    );
});
