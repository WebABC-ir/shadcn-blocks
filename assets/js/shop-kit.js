(function () {
  if (window.__bcxShopKitInit) return;
  window.__bcxShopKitInit = true;

  var cfg = window.shadcnShopKit || {};
  var STORAGE_KEY = 'bcx_wishlist_ids';

  // 1. Snackbar toast helper + auto-upgrade of WooCommerce notices
  var stack = null;
  function getStack() {
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'bcx-snackbar-stack';
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    return stack;
  }

  function showSnackbar(html, isError) {
    var box = document.createElement('div');
    box.className = 'bcx-snackbar' + (isError ? ' bcx-snackbar--error' : '');
    var body = document.createElement('div');
    body.innerHTML = html;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'bcx-snackbar__close';
    btn.setAttribute('aria-label', (cfg.i18n && cfg.i18n.close) || 'Close');
    btn.textContent = '\u00d7';
    btn.addEventListener('click', function () { box.remove(); });
    box.appendChild(body);
    box.appendChild(btn);
    getStack().appendChild(box);
    setTimeout(function () { if (box.parentNode) box.remove(); }, 5500);
  }

  document.querySelectorAll('.woocommerce-notices-wrapper .woocommerce-message, .woocommerce-notices-wrapper .woocommerce-error, .woocommerce-notices-wrapper .woocommerce-info').forEach(function (notice) {
    var isErr = notice.classList.contains('woocommerce-error');
    var html = notice.innerHTML.trim();
    if (html) {
      showSnackbar(html, isErr);
      notice.style.display = 'none';
    }
  });

  // 2. Size Chart native <dialog> triggers
  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-bcx-open-dialog]');
    if (openBtn) {
      var dlg = document.getElementById(openBtn.getAttribute('data-bcx-open-dialog'));
      if (dlg && typeof dlg.showModal === 'function') dlg.showModal();
      return;
    }
    var closeBtn = e.target.closest('[data-bcx-close-dialog]');
    if (closeBtn) {
      var parentDlg = closeBtn.closest('dialog');
      if (parentDlg && typeof parentDlg.close === 'function') parentDlg.close();
      return;
    }
    if (e.target && e.target.tagName === 'DIALOG' && e.target.classList.contains('bcx-shop-dialog')) {
      e.target.close();
    }
  });

  // 3. Wishlist state (guest localStorage + logged-in REST sync)
  function getWishlist() {
    if (cfg.loggedIn && Array.isArray(cfg.wishlist)) return cfg.wishlist.slice();
    try {
      var parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      return Array.isArray(parsed) ? parsed.map(Number).filter(Boolean) : [];
    } catch (e) {
      return [];
    }
  }

  function syncButtons(ids) {
    document.querySelectorAll('[data-bcx-wishlist]').forEach(function (btn) {
      var pid = parseInt(btn.getAttribute('data-bcx-wishlist') || '0', 10);
      btn.setAttribute('aria-pressed', ids.indexOf(pid) !== -1 ? 'true' : 'false');
    });
  }

  var currentIds = getWishlist();
  syncButtons(currentIds);

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-wishlist]');
    if (!btn) return;
    var pid = parseInt(btn.getAttribute('data-bcx-wishlist') || '0', 10);
    if (!pid) return;

    var idx = currentIds.indexOf(pid);
    var added = idx === -1;
    if (added) currentIds.push(pid);
    else currentIds.splice(idx, 1);
    syncButtons(currentIds);
    showSnackbar((cfg.i18n && (added ? cfg.i18n.added : cfg.i18n.removed)) || (added ? 'Saved' : 'Removed'), false);

    if (cfg.loggedIn && cfg.restUrl && window.fetch) {
      fetch(cfg.restUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': cfg.nonce || '',
        },
        body: JSON.stringify({ product_id: pid }),
      }).catch(function () {});
    } else {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(currentIds));
      } catch (err) {}
    }
  });
})();
