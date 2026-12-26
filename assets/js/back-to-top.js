(function () {
  if (window.__bcxBttInit) return;
  window.__bcxBttInit = true;

  var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-bcx-btt]'));
  if (!buttons.length) return;

  var ticking = false;
  function update() {
    ticking = false;
    var y = window.scrollY || window.pageYOffset || 0;
    for (var i = 0; i < buttons.length; i++) {
      var btn = buttons[i];
      var threshold = parseInt(btn.getAttribute('data-threshold') || '320', 10);
      var visible = y >= threshold;
      btn.classList.toggle('is-visible', visible);
      btn.inert = !visible;
      btn.setAttribute('aria-hidden', String(!visible));
    }
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  }, { passive: true });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-btt]');
    if (!btn) return;
    e.preventDefault();
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
  });

  update();
})();
