/* sw.js — Reçu Taxi */
const CACHE = 'recu-taxi-v1';
const ASSETS = [
  '/', // page d’accueil si utile
  '/recu-de-course-taxi/', // ta page
  // ajoute ici tes CSS/JS si tu veux un offline plus robuste
];

// Installation (mise en cache basique)
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE).then(cache => cache.addAll(ASSETS)).catch(()=>{})
  );
  self.skipWaiting();
});

// Activation
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

// Stratégie réseau d’abord avec repli cache
self.addEventListener('fetch', (event) => {
  const req = event.request;
  event.respondWith(
    fetch(req).catch(() => caches.match(req))
  );
});
