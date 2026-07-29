const CACHE = 'meunegocio-v1';
const OFFLINE_URLS = [
  './',
  './assets/css/app.css',
  './assets/js/app.js',
  './offline.html'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE).then((cache) => cache.addAll(OFFLINE_URLS)).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  event.respondWith(
    fetch(req)
      .then((res) => {
        const copy = res.clone();
        caches.open(CACHE).then((cache) => {
          if (req.url.startsWith(self.location.origin)) {
            cache.put(req, copy);
          }
        });
        return res;
      })
      .catch(() =>
        caches.match(req).then((cached) => cached || caches.match('./offline.html'))
      )
  );
});

self.addEventListener('push', (event) => {
  const data = event.data ? event.data.json() : { title: 'MeuNegocio', body: 'Nova notificação' };
  event.waitUntil(
    self.registration.showNotification(data.title || 'MeuNegocio', {
      body: data.body || '',
      icon: './assets/icons/icon-192.png',
    })
  );
});
