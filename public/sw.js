/* ServisPro PWA Service Worker — offline v1.3.1 */
const CACHE = 'servispro-offline-v1.4.0';
const PRECACHE = [
  './',
  './index.php',
  './offline.html',
  './manifest.json',
  './assets/css/style.css',
  './assets/css/theme-overhaul.css',
  './assets/css/frontend-craft.css',
  './assets/css/shop-story.css',
  './assets/css/peach-3d-scroll.css',
  './assets/js/main.js',
  './assets/js/ambient-bg.js',
  './assets/js/frontend-craft.js',
  './assets/js/scroll-craft.js',
  './assets/js/shop-story.js',
  './assets/js/peach-3d-engine.js',
  './assets/vendor/jquery-3.7.1.min.js',
  './assets/vendor/bootstrap.min.css',
  './assets/vendor/bootstrap.bundle.min.js',
  './assets/vendor/bootstrap-icons.css',
  './assets/vendor/fonts/bootstrap-icons.woff2',
  './assets/vendor/fonts/bootstrap-icons.woff',
  './assets/img/logo-sekolah.png',
  './assets/img/icons/icon-192.png',
  './assets/img/icons/icon-512.png',
  './assets/img/icons/apple-touch-icon.png',
  './pages/login.php',
  './pages/dashboard.php',
  './pages/catat-servis.php'
];

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(CACHE).then(function (cache) {
      return Promise.all(
        PRECACHE.map(function (url) {
          return cache.add(url).catch(function () {});
        })
      );
    }).then(function () {
      return self.skipWaiting();
    })
  );
});

self.addEventListener('activate', function (event) {
  event.waitUntil(
    caches.keys().then(function (keys) {
      return Promise.all(
        keys
          .filter(function (k) {
            return k !== CACHE;
          })
          .map(function (k) {
            return caches.delete(k);
          })
      );
    }).then(function () {
      return self.clients.claim();
    })
  );
});

self.addEventListener('fetch', function (event) {
  var req = event.request;
  if (req.method !== 'GET') return;

  event.respondWith(
    caches.match(req).then(function (cached) {
      var network = fetch(req)
        .then(function (res) {
          if (res && res.status === 200 && req.url.indexOf(self.location.origin) === 0) {
            var clone = res.clone();
            caches.open(CACHE).then(function (cache) {
              cache.put(req, clone);
            });
          }
          return res;
        })
        .catch(function () {
          if (cached) return cached;
          if (req.mode === 'navigate') {
            return caches.match('./offline.html').then(function (o) {
              return o || caches.match('./index.php');
            });
          }
          return caches.match('./offline.html');
        });

      if (cached && /\.(css|js|png|jpg|jpeg|gif|svg|woff2?|json)$/i.test(req.url)) {
        return cached;
      }
      return network;
    })
  );
});
