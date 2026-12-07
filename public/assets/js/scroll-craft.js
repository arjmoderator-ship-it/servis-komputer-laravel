/**
 * ServisPro — Scroll Craft (lengkap)
 * Dependensi opsional: jQuery (window.jQuery / window.$)
 * Tanpa jQuery tetap jalan (vanilla fallback)
 */
(function (window, document) {
  'use strict';

  var $ = window.jQuery || window.$ || null;
  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {}

  /* ---------- helpers ---------- */
  function sm(a, b, t) {
    if (t <= a) return 0;
    if (t >= b) return 1;
    var x = (t - a) / (b - a);
    return x * x * (3 - 2 * x);
  }

  function clamp01(v) {
    return v < 0 ? 0 : v > 1 ? 1 : v;
  }

  function qs(sel, ctx) {
    return (ctx || document).querySelector(sel);
  }

  function qsa(sel, ctx) {
    return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
  }

  function onReady(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  function rafThrottle(fn) {
    var locked = false;
    return function () {
      if (locked) return;
      locked = true;
      requestAnimationFrame(function () {
        locked = false;
        fn();
      });
    };
  }

  /* ---------- progress bar global ---------- */
  function initProgressBar() {
    var bar = qs('#scrollProgress');
    if (!bar) {
      bar = document.createElement('div');
      bar.id = 'scrollProgress';
      bar.className = 'scroll-progress';
      document.body.appendChild(bar);
    }
    var update = rafThrottle(function () {
      var doc = document.documentElement;
      var max = doc.scrollHeight - window.innerHeight;
      var p = max > 0 ? clamp01(window.scrollY / max) : 0;
      bar.style.width = (p * 100).toFixed(2) + '%';
    });
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
  }

  /* ---------- Scene: masuk toko (L1 → L2 → L3) ---------- */
  function initShopEntry() {
    var root = qs('#sc');
    if (!root) return;

    var L1 = qs('#L1', root);
    var L2 = qs('#L2', root);
    var L3 = qs('#L3', root);
    var dl = qs('#dl', root);
    var dr = qs('#dr', root);
    var glow = qs('#glow', root);
    var bar = qs('#scBar', root);
    var dots = qsa('.sc-dots span', root);
    var shop = qs('.L1 .shop', root);
    var frameWrap = qs('.L2 .frame-wrap', root);

    if (L1) L1.style.opacity = '1';
    if (reduceMotion) return;

    var render = function () {
      var rect = root.getBoundingClientRect();
      var total = root.offsetHeight - window.innerHeight;
      if (total <= 0) return;
      var p = clamp01(-rect.top / total);

      var o1 = 1 - sm(0.15, 0.32, p);
      var o2 = sm(0.15, 0.3, p) * (1 - sm(0.52, 0.68, p));
      var o3 = sm(0.52, 0.68, p);

      if (L1) L1.style.opacity = o1.toFixed(3);
      if (L2) L2.style.opacity = o2.toFixed(3);
      if (L3) L3.style.opacity = o3.toFixed(3);

      if (shop) {
        var z = 1 + sm(0, 0.28, p) * 0.35;
        shop.style.transform = 'translate3d(-50%,0,0) scale(' + z.toFixed(3) + ')';
      }
      if (frameWrap) {
        var z2 = 1 + sm(0.2, 0.55, p) * 1.15;
        frameWrap.style.transform = 'scale(' + z2.toFixed(3) + ')';
      }

      var open = sm(0.3, 0.55, p);
      if (dl) dl.style.transform = 'perspective(900px) rotateY(' + (-85 * open).toFixed(1) + 'deg)';
      if (dr) dr.style.transform = 'perspective(900px) rotateY(' + (85 * open).toFixed(1) + 'deg)';
      if (glow) glow.style.opacity = (open * 0.95).toFixed(3);

      var phase = p < 0.3 ? 0 : p < 0.6 ? 1 : 2;
      for (var i = 0; i < dots.length; i++) {
        dots[i].className = i === phase ? 'on' : '';
      }
      if (bar) bar.style.width = (p * 100).toFixed(1) + '%';
    };

    var onScroll = rafThrottle(render);
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    render();
  }

  /* ---------- Denah: spotlight ruangan ---------- */
  function initDenah() {
    var craft = qs('.denah-craft');
    if (!craft) return;

    var cells = qsa('.room-cell:not(.hall)', craft);
    var cap = qs('#denahCap');
    var bar = qs('#denahBar');
    var floor = qs('#denahFloor');
    var lastIdx = -1;

    var render = function () {
      var rect = craft.getBoundingClientRect();
      var total = craft.offsetHeight - window.innerHeight;
      if (total <= 0) return;
      var p = clamp01(-rect.top / total);
      if (rect.bottom < 0 || rect.top > window.innerHeight) return;

      var n = cells.length || 1;
      var idx = Math.min(n - 1, Math.floor(p * n));

      if (idx !== lastIdx) {
        lastIdx = idx;
        for (var i = 0; i < cells.length; i++) {
          cells[i].classList.toggle('is-on', i === idx);
          cells[i].classList.toggle('is-dim', i !== idx);
        }
        if (cap && cells[idx]) {
          var title = cells[idx].querySelector('.rc-title');
          var name = title ? title.textContent.replace(/\s+/g, ' ').trim() : '';
          cap.innerHTML =
            'Ruangan aktif: <strong>' + name + '</strong> — klik untuk membuka';
        }
      }

      if (bar) bar.style.width = (p * 100).toFixed(1) + '%';
      if (floor) {
        floor.style.transform =
          'scale(' + (1 + Math.min(p, 0.25) * 0.04).toFixed(4) + ')';
      }
    };

    var onScroll = rafThrottle(render);
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    render();
  }

  /* ---------- Reveal on scroll ---------- */
  function initReveal() {
    var els = qsa('.reveal');
    if (!els.length) return;

    if (reduceMotion || !('IntersectionObserver' in window)) {
      els.forEach(function (el) {
        el.classList.add('revealed');
      });
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add('revealed');
            io.unobserve(e.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );
    els.forEach(function (el) {
      io.observe(el);
    });
  }

  /* ---------- Smooth anchors ---------- */
  function initAnchors() {
    document.documentElement.style.scrollBehavior = reduceMotion ? 'auto' : 'smooth';

    function handleClick(e) {
      var a = e.target.closest ? e.target.closest('a[href^="#"]') : null;
      if (!a) return;
      var id = a.getAttribute('href');
      if (!id || id === '#') return;
      var target = qs(id);
      if (!target) return;
      e.preventDefault();
      var top = target.getBoundingClientRect().top + window.scrollY - 70;
      window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
    }

    if ($) {
      $(document).on('click', 'a[href^="#"]', function (e) {
        handleClick(e.originalEvent || e);
      });
    } else {
      document.addEventListener('click', handleClick);
    }
  }

  /* ---------- jQuery extras (jika ada) ---------- */
  function initJqueryExtras() {
    if (!$) return;

    // soft hover scale untuk room-cell
    $(document).on('mouseenter', '.room-cell:not(.hall)', function () {
      if (!$(this).hasClass('is-dim')) {
        $(this).css('transition', 'transform .25s ease, box-shadow .25s ease');
      }
    });

    // klik ruangan: feedback singkat
    $(document).on('click', '.room-cell:not(.hall)', function () {
      var $el = $(this);
      $el.addClass('is-on');
      setTimeout(function () {
        /* biarkan navigasi link */
      }, 120);
    });

    // tombol navbar collapse auto-close (mobile)
    $('.navbar-nav .nav-link, .navbar-nav .btn').on('click', function () {
      var $collapse = $('.navbar-collapse.show');
      if ($collapse.length && window.bootstrap) {
        try {
          bootstrap.Collapse.getOrCreateInstance($collapse[0]).hide();
        } catch (err) {}
      }
    });
  }


  function initOfflineBanner() {
    var bar = document.getElementById('offlineBanner');
    if (!bar) {
      bar = document.createElement('div');
      bar.id = 'offlineBanner';
      bar.setAttribute('role', 'status');
      bar.style.cssText = 'display:none;position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:9998;background:#b91c1c;color:#fff;padding:10px 18px;border-radius:999px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.35);';
      bar.textContent = 'Mode offline — menampilkan data tersimpan';
      document.body.appendChild(bar);
    }
    function sync() {
      bar.style.display = navigator.onLine ? 'none' : 'block';
    }
    window.addEventListener('online', sync);
    window.addEventListener('offline', sync);
    sync();
  }

  /* ---------- Page-level craft (halaman dalam) ---------- */
  function initInnerPageCraft() {
    // header shadow on scroll
    var nav = qs('.navbar, .navbar-custom');
    if (nav) {
      var onScroll = rafThrottle(function () {
        if (window.scrollY > 12) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
      });
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    // hanya animasikan elemen yang memang class="reveal js-animate"
    // JANGAN paksa semua .card jadi opacity 0 (bikin halaman kosong)

  }

  /* ---------- Public API ---------- */
  window.ServisProScrollCraft = {
    version: '1.3.0',
    hasJquery: !!$,
    reinit: function () {
      initProgressBar();
      initShopEntry();
      initDenah();
      initReveal();
      initAnchors();
      initJqueryExtras();
      initInnerPageCraft();
    initOfflineBanner();
    }
  };

  /* ---------- boot ---------- */
  onReady(function () {
    initProgressBar();
    initShopEntry();
    initDenah();
    initReveal();
    initAnchors();
    initJqueryExtras();
    initInnerPageCraft();
    initOfflineBanner();
  });
})(window, document);
