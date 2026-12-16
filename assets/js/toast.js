(function () {
  if (window.__bcxToastInit) return;
  window.__bcxToastInit = true;

  function showToast(tpl) {
    var pos = tpl.getAttribute('data-position') || 'bottom-end';
    var ms = parseInt(tpl.getAttribute('data-duration') || '4500', 10);
    var region = document.querySelector('.bcx-toast-region--' + pos);
    if (!region) {
      region = document.createElement('div');
      region.className = 'bcx-toast-region bcx-toast-region--' + pos;
      region.setAttribute('role', 'status');
      region.setAttribute('aria-live', 'polite');
      document.body.appendChild(region);
    }

    var node = tpl.content.firstElementChild.cloneNode(true);
    region.appendChild(node);

    var closeBtn = node.querySelector('[data-bcx-toast-close]');
    if (closeBtn) {
      closeBtn.addEventListener('click', function () { node.remove(); });
    }
    if (ms > 0) {
      setTimeout(function () { if (node.parentNode) node.remove(); }, ms);
    }
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-toast-trigger]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-toast-wrap');
    var tpl = wrap && wrap.querySelector('template');
    if (tpl) showToast(tpl);
  });

  document.querySelectorAll('template[data-bcx-toast-auto="1"]').forEach(function (tpl) {
    showToast(tpl);
  });
})();
