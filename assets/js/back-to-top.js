(function () {
  if (window.__bcxBttInit) return;
  window.__bcxBttInit = true;

  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-bcx-btt]'));
  if (!buttons.length) return;

  var ticking = false;
  function update() {
    ticking = false;
    var y = window.scrollY || window.pageYOffset || 0;
    buttons.forEach(function (btn) {
      var threshold = parseInt(btn.getAttribute('data-threshold') || '320', 10);
      btn.classList.toggle('is-visible', y >= threshold);
    });
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  }, { passive: true });

  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    });
  });

  update();
})();
