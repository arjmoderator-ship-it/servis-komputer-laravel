/**
 * SERVISPRO — Frontend Micro-Interactions & Workshop Ergonomics
 * Berjalan berdampingan dengan main.js, scroll-craft.js, dan jQuery tanpa konflik.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initKeyboardSearchShortcut();
    initSmartCopyTriggers();
    initFormSubmitFeedback();
    formatCurrencyAndTickets();
  });

  function initKeyboardSearchShortcut() {
    document.addEventListener('keydown', function (e) {
      if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;

      const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select' || (document.activeElement && document.activeElement.isContentEditable)) {
        return;
      }

      const searchInput = document.querySelector(
        'input[type="search"], input[name*="cari"], input[name*="search"], input[id*="search"], input[placeholder*="Cari"]'
      );

      if (searchInput) {
        e.preventDefault();
        searchInput.focus();
        searchInput.select();
      }
    });
  }

  function initSmartCopyTriggers() {
    document.querySelectorAll('[data-copy], .ticket-id, .invoice-number').forEach(function (el) {
      el.style.cursor = 'pointer';
      if (!el.getAttribute('title')) {
        el.setAttribute('title', 'Klik untuk menyalin kode');
      }

      el.addEventListener('click', function () {
        const text = (el.getAttribute('data-copy') || el.textContent || '').trim();
        if (!text || !navigator.clipboard) return;

        navigator.clipboard.writeText(text).then(function () {
          showWorkshopToast('Disalin: ' + text);
        }).catch(function () {});
      });
    });
  }

  function initFormSubmitFeedback() {
    document.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!submitBtn || submitBtn.dataset.spSubmitted === '1') return;

        submitBtn.dataset.spSubmitted = '1';
        const originalHtml = submitBtn.innerHTML;
        submitBtn.style.opacity = '0.85';

        if (submitBtn.tagName.toLowerCase() === 'button') {
          submitBtn.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
        }

        setTimeout(function () {
          submitBtn.dataset.spSubmitted = '0';
          submitBtn.style.opacity = '1';
          if (submitBtn.tagName.toLowerCase() === 'button') {
            submitBtn.innerHTML = originalHtml;
          }
        }, 6000);
      });
    });
  }

  function formatCurrencyAndTickets() {
    const candidates = document.querySelectorAll('td, span, strong, p, h3, h4, code');
    candidates.forEach(function (node) {
      if (node.children.length > 0) return;
      const txt = (node.textContent || '').trim();
      if (/^(Rp\s?[\d.,]+|SRV-[A-Z0-9-]+|INV-[A-Z0-9-]+)$/i.test(txt)) {
        node.classList.add('sp-mono');
      }
    });
  }

  function showWorkshopToast(message) {
    let stack = document.querySelector('.sp-toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'sp-toast-stack';
      document.body.appendChild(stack);
    }

    const item = document.createElement('div');
    item.className = 'sp-toast-item sp-mono';
    item.textContent = message;
    stack.appendChild(item);

    setTimeout(function () {
      item.style.opacity = '0';
      item.style.transform = 'translateY(6px)';
      item.style.transition = 'all 180ms ease';
      setTimeout(function () {
        item.remove();
      }, 200);
    }, 2400);
  }

  window.showWorkshopToast = showWorkshopToast;
})();
