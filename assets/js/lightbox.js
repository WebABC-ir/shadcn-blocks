(function () {
  if (window.__bcxLightboxInit) return;
  window.__bcxLightboxInit = true;

  var dialog = null;
  var imgEl = null;
  var capEl = null;
  var statusEl = null;
  var lastTrigger = null;
  var items = [];
  var activeIdx = 0;

  function ensureDialog() {
    if (dialog) return dialog;
    dialog = document.createElement('dialog');
    dialog.className = 'bcx-dialog bcx-lightbox';
    dialog.setAttribute('aria-label', 'Image lightbox');
    dialog.innerHTML =
      '<div style="position:relative;padding:1rem;display:flex;flex-direction:column;gap:0.75rem;align-items:center;">' +
      '<div style="display:flex;justify-content:space-between;align-items:center;width:100%;gap:0.5rem;">' +
      '<div style="display:flex;align-items:center;gap:0.5rem;">' +
      '<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-lb-prev aria-label="Previous image">&#8592;</button>' +
      '<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-lb-next aria-label="Next image">&#8594;</button>' +
      '<span data-bcx-lb-status aria-live="polite" style="font-size:0.75rem;color:var(--muted-foreground);font-variant-numeric:tabular-nums;"></span>' +
      '</div>' +
      '<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-lb-close aria-label="Close lightbox">&times;</button>' +
      '</div>' +
      '<img data-bcx-lb-img alt="" style="max-width:85vw;max-height:72vh;border-radius:var(--bcx-radius);object-fit:contain;" />' +
      '<p data-bcx-lb-cap style="margin:0;font-size:0.875rem;color:var(--muted-foreground);"></p>' +
      '</div>';
    document.body.appendChild(dialog);
    imgEl = dialog.querySelector('[data-bcx-lb-img]');
    capEl = dialog.querySelector('[data-bcx-lb-cap]');
    statusEl = dialog.querySelector('[data-bcx-lb-status]');

    dialog.addEventListener('click', function (e) {
      if (e.target === dialog || e.target.closest('[data-bcx-lb-close]')) {
        dialog.close();
      } else if (e.target.closest('[data-bcx-lb-prev]')) {
        show(activeIdx - 1);
      } else if (e.target.closest('[data-bcx-lb-next]')) {
        show(activeIdx + 1);
      }
    });

    dialog.addEventListener('keydown', function (e) {
      var isRtl = document.documentElement.dir === 'rtl';
      if (e.key === 'ArrowRight') show(activeIdx + (isRtl ? -1 : 1));
      if (e.key === 'ArrowLeft') show(activeIdx + (isRtl ? 1 : -1));
    });

    dialog.addEventListener('close', function () {
      if (lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
        lastTrigger = null;
      }
    });

    return dialog;
  }

  var preloaded = Object.create(null);

  function preloadIdx(idx) {
    if (items.length < 2) return;
    var target = items[(idx + items.length) % items.length];
    if (!target || !target.src || preloaded[target.src]) return;
    preloaded[target.src] = true;
    var im = new Image();
    im.decoding = 'async';
    im.src = target.src;
  }

  function show(idx) {
    if (!items.length) return;
    activeIdx = (idx + items.length) % items.length;
    var item = items[activeIdx];
    imgEl.src = item.src;
    imgEl.alt = item.alt || '';
    capEl.textContent = item.caption || '';
    capEl.style.display = item.caption ? '' : 'none';
    if (statusEl) {
      statusEl.textContent = (activeIdx + 1) + ' / ' + items.length;
    }
    preloadIdx(activeIdx + 1);
    preloadIdx(activeIdx - 1);
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-bcx-lightbox-trigger]');
    if (!trigger) return;
    var gallery = trigger.closest('[data-bcx-lightbox]');
    if (!gallery) return;
    e.preventDefault();
    lastTrigger = trigger;
    var nodes = Array.prototype.slice.call(gallery.querySelectorAll('[data-bcx-lightbox-trigger]'));
    items = nodes.map(function (n) {
      return {
        src: n.getAttribute('href') || n.getAttribute('data-src') || '',
        alt: n.getAttribute('data-alt') || '',
        caption: n.getAttribute('data-caption') || ''
      };
    });
    ensureDialog();
    show(Math.max(0, nodes.indexOf(trigger)));
    if (typeof dialog.showModal === 'function') dialog.showModal();
  });
})();
