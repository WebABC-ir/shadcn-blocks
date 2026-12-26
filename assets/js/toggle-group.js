(function () {
  if (window.__bcxToggleGroupInit) return;
  window.__bcxToggleGroupInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-tg-btn]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-tg-wrap');
    if (!wrap) return;
    var multi = wrap.getAttribute('data-multi') === '1';
    var buttons = Array.prototype.slice.call(wrap.querySelectorAll('[data-bcx-tg-btn]'));
    var panels = Array.prototype.slice.call(wrap.querySelectorAll('[data-bcx-tg-panel]'));

    if (multi) {
      var pressed = btn.getAttribute('aria-pressed') === 'true';
      btn.setAttribute('aria-pressed', pressed ? 'false' : 'true');
      if (!btn.classList.contains('bcx-toggle')) {
        btn.className = pressed ? 'bcx-btn bcx-btn--outline bcx-btn--sm' : 'bcx-btn bcx-btn--sm';
      }
    } else {
      buttons.forEach(function (b) {
        var active = b === btn;
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
        b.className = active ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
      });
      var idx = btn.getAttribute('data-idx');
      panels.forEach(function (p) {
        p.hidden = p.getAttribute('data-idx') !== idx;
      });
    }
  });
})();
