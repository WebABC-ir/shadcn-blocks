(function () {
  var cfg = window.shadcnBlocksWc || {};
  if (!cfg.storeApi) return;

  function fmtPrice(minor, minorUnit) {
    var unit = typeof minorUnit === 'number' ? minorUnit : ((cfg.currency && cfg.currency.decimals) || 2);
    var val = (parseInt(minor || 0, 10) / Math.pow(10, unit)).toFixed(unit);
    var sym = (cfg.currency && cfg.currency.symbol) || '$';
    var pos = (cfg.currency && cfg.currency.position) || 'left';
    if (pos === 'right') return val + sym;
    if (pos === 'right_space') return val + ' ' + sym;
    if (pos === 'left_space') return sym + ' ' + val;
    return sym + val;
  }

  function req(path, method, body, signal) {
    return fetch(cfg.storeApi + path, {
      method: method || 'GET',
      credentials: 'same-origin',
      signal: signal,
      headers: {
        'Content-Type': 'application/json',
        'Nonce': cfg.nonce || ''
      },
      body: body ? JSON.stringify(body) : undefined
    }).then(function (r) {
      var fresh = r.headers && r.headers.get('Nonce');
      if (fresh) cfg.nonce = fresh;
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.json();
    });
  }

  document.querySelectorAll('[data-bcx-wc-minicart]').forEach(function (root) {
    var trigger = root.querySelector('[data-bcx-mc-open]');
    var dialog = root.querySelector('dialog');
    var closeBtn = root.querySelector('[data-bcx-mc-close]');
    var countEl = root.querySelector('[data-bcx-mc-count]');
    var listEl = root.querySelector('[data-bcx-mc-items]');
    var totalEl = root.querySelector('[data-bcx-mc-subtotal]');
    var shipEl = root.querySelector('[data-bcx-mc-shipping]');
    var threshold = parseFloat(root.getAttribute('data-threshold') || '0');

    if (!trigger || !dialog) return;
    var lastCart = null;
    var activeCtrl = null;
    window.addEventListener('pagehide', function () { if (activeCtrl) { activeCtrl.abort(); activeCtrl = null; } });

    function mutateCart(path, payload) {
      if (activeCtrl) activeCtrl.abort();
      activeCtrl = typeof AbortController === 'function' ? new AbortController() : null;
      var prev = lastCart ? JSON.parse(JSON.stringify(lastCart)) : null;
      if (lastCart && Array.isArray(lastCart.items)) {
        var next = JSON.parse(JSON.stringify(lastCart));
        if (path === '/cart/remove-item') {
          next.items = next.items.filter(function (it) { return String(it.key) !== String(payload.key); });
        } else if (path === '/cart/update-item') {
          next.items.forEach(function (it) { if (String(it.key) === String(payload.key)) it.quantity = payload.quantity; });
        }
        next.items_count = next.items.reduce(function (s, it) { return s + (parseInt(it.quantity, 10) || 0); }, 0);
        render(next);
      }
      if (listEl) listEl.setAttribute('aria-busy', 'true');
      return req(path, 'POST', payload, activeCtrl ? activeCtrl.signal : undefined)
        .then(render)
        .catch(function (err) {
          if (err && err.name === 'AbortError') return;
          if (prev) render(prev);
        })
        .finally(function () { if (listEl) listEl.removeAttribute('aria-busy'); });
    }

    function render(cart) {
      if (!cart) return;
      lastCart = cart;
      var items = Array.isArray(cart.items) ? cart.items : [];
      var count = typeof cart.items_count === 'number' ? cart.items_count : 0;
      if (countEl) countEl.textContent = String(count);

      var totals = cart.totals || {};
      var unit = typeof totals.currency_minor_unit === 'number' ? totals.currency_minor_unit : 2;
      var subMinor = parseInt(totals.total_items || '0', 10);
      if (totalEl) totalEl.textContent = fmtPrice(subMinor, unit);

      if (shipEl && threshold > 0) {
        var subFloat = subMinor / Math.pow(10, unit);
        var pct = Math.min(100, Math.round((subFloat / threshold) * 100));
        var fill = shipEl.querySelector('[data-bcx-mc-ship-fill]');
        var txt = shipEl.querySelector('[data-bcx-mc-ship-text]');
        if (fill) fill.style.inlineSize = pct + '%';
        if (txt) {
          txt.textContent = subFloat >= threshold
            ? (shipEl.getAttribute('data-unlocked') || 'Free shipping unlocked!')
            : (shipEl.getAttribute('data-remaining') || 'Add %s more for free shipping').replace('%s', fmtPrice(Math.round((threshold - subFloat) * Math.pow(10, unit)), unit));
        }
      }

      if (!listEl) return;
      if (!items.length) {
        listEl.textContent = '';
        var emptyEl = document.createElement('p');
        emptyEl.className = 'bcx-wc-mc__empty';
        emptyEl.textContent = (cfg.i18n && cfg.i18n.empty) || 'Your cart is empty.';
        listEl.appendChild(emptyEl);
        return;
      }

      listEl.textContent = '';
      items.forEach(function (it) {
        var row = document.createElement('div');
        row.className = 'bcx-wc-mc__item';
        var imgSrc = (it.images && it.images[0] && it.images[0].thumbnail) ? String(it.images[0].thumbnail) : '';
        var price = it.totals ? fmtPrice(it.totals.line_subtotal, it.totals.currency_minor_unit) : '';

        if (imgSrc) {
          var img = document.createElement('img');
          img.className = 'bcx-wc-mc__thumb';
          img.src = imgSrc;
          img.alt = '';
          img.loading = 'lazy';
          row.appendChild(img);
        }

        var info = document.createElement('div');
        info.className = 'bcx-wc-mc__info';

        var nameEl = document.createElement('div');
        nameEl.className = 'bcx-wc-mc__name';
        nameEl.textContent = it.name || '';

        var ctrlRow = document.createElement('div');
        ctrlRow.className = 'bcx-wc-mc__row';

        var qtyWrap = document.createElement('div');
        qtyWrap.className = 'bcx-wc-mc__qty';

        var decBtn = document.createElement('button');
        decBtn.type = 'button';
        decBtn.className = 'bcx-wc-mc__qbtn';
        decBtn.setAttribute('data-act', 'dec');
        decBtn.setAttribute('aria-label', 'Decrease');
        decBtn.textContent = '-';
        decBtn.addEventListener('click', function () {
          var next = it.quantity - 1;
          if (next <= 0) mutateCart('/cart/remove-item', { key: it.key });
          else mutateCart('/cart/update-item', { key: it.key, quantity: next });
        });

        var qtySpan = document.createElement('span');
        qtySpan.textContent = String(it.quantity);

        var incBtn = document.createElement('button');
        incBtn.type = 'button';
        incBtn.className = 'bcx-wc-mc__qbtn';
        incBtn.setAttribute('data-act', 'inc');
        incBtn.setAttribute('aria-label', 'Increase');
        incBtn.textContent = '+';
        incBtn.addEventListener('click', function () {
          mutateCart('/cart/update-item', { key: it.key, quantity: it.quantity + 1 });
        });

        qtyWrap.appendChild(decBtn);
        qtyWrap.appendChild(qtySpan);
        qtyWrap.appendChild(incBtn);

        var priceEl = document.createElement('span');
        priceEl.className = 'bcx-wc-mc__price';
        priceEl.textContent = price;

        var rmBtn = document.createElement('button');
        rmBtn.type = 'button';
        rmBtn.className = 'bcx-wc-mc__rm';
        rmBtn.setAttribute('data-act', 'rm');
        rmBtn.textContent = (cfg.i18n && cfg.i18n.remove) || 'Remove';
        rmBtn.addEventListener('click', function () {
          mutateCart('/cart/remove-item', { key: it.key });
        });

        ctrlRow.appendChild(qtyWrap);
        ctrlRow.appendChild(priceEl);
        ctrlRow.appendChild(rmBtn);
        info.appendChild(nameEl);
        info.appendChild(ctrlRow);
        row.appendChild(info);
        listEl.appendChild(row);
      });
    }

    var cartPromise = null;
    var cartPromiseAt = 0;

    function invalidateCartCache() {
      cartPromise = null;
      cartPromiseAt = 0;
    }

    function prefetchCart() {
      var now = Date.now();
      if (cartPromise && (now - cartPromiseAt) < 5000) {
        return cartPromise;
      }
      cartPromiseAt = now;
      cartPromise = req('/cart', 'GET').catch(function () {
        invalidateCartCache();
        return null;
      });
      return cartPromise;
    }

    function openDrawer() {
      dialog.showModal();
      prefetchCart().then(function (data) {
        invalidateCartCache();
        if (data) render(data);
      });
    }

    trigger.addEventListener('pointerenter', prefetchCart, { passive: true });
    trigger.addEventListener('focusin', prefetchCart, { passive: true });
    trigger.addEventListener('click', openDrawer);
    if (closeBtn) closeBtn.addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });

    window.addEventListener('bcx:wc-cart-updated', function (e) {
      invalidateCartCache();
      render(e.detail);
      if (root.getAttribute('data-auto-open') === '1' && !dialog.open) {
        dialog.showModal();
      }
    });
  });
})();
