(function () {
  var cfg = window.shadcnBlocksWc || {};
  if (!cfg.storeApi) return;

  var activeControllers = new Set();
  window.addEventListener('pagehide', function () {
    activeControllers.forEach(function (c) { c.abort(); });
    activeControllers.clear();
  });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-wc-atc]');
    if (!btn || btn.disabled) return;
    e.preventDefault();

    var productId = parseInt(btn.getAttribute('data-bcx-wc-atc'), 10);
    if (!productId) return;

    var origText = btn.textContent;
    btn.disabled = true;
    btn.setAttribute('aria-busy', 'true');
    btn.textContent = (cfg.i18n && cfg.i18n.adding) || 'Adding...';

    var ctrl = typeof AbortController === 'function' ? new AbortController() : null;
    if (ctrl) activeControllers.add(ctrl);

    fetch(cfg.storeApi + '/cart/add-item', {
      method: 'POST',
      credentials: 'same-origin',
      signal: ctrl ? ctrl.signal : undefined,
      headers: {
        'Content-Type': 'application/json',
        'Nonce': cfg.nonce || ''
      },
      body: JSON.stringify({ id: productId, quantity: 1 })
    })
      .then(function (r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(function (cart) {
        btn.textContent = (cfg.i18n && cfg.i18n.added) || 'Added';
        window.dispatchEvent(new CustomEvent('bcx:wc-cart-updated', { detail: cart }));
        setTimeout(function () {
          btn.disabled = false;
          btn.removeAttribute('aria-busy');
          btn.textContent = origText;
        }, 1400);
      })
      .catch(function (err) {
        btn.disabled = false;
        btn.removeAttribute('aria-busy');
        if (err && err.name === 'AbortError') {
          btn.textContent = origText;
          return;
        }
        btn.textContent = (cfg.i18n && cfg.i18n.error) || origText;
      })
      .finally(function () {
        if (ctrl) activeControllers.delete(ctrl);
      });
  });
})();
