(function () {
  if (window.__bcxPricingInit) return;
  window.__bcxPricingInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-billing-toggle]');
    if (!btn) return;
    var root = btn.closest('.bcx-pricing');
    if (!root) return;
    var mode = btn.getAttribute('data-bcx-billing-toggle') === 'annual' ? 'annual' : 'monthly';
    root.setAttribute('data-billing', mode);

    root.querySelectorAll('[data-bcx-billing-toggle]').forEach(function (b) {
      var active = b.getAttribute('data-bcx-billing-toggle') === mode;
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
      b.classList.toggle('is-active', active);
    });

    root.querySelectorAll('[data-price-monthly]').forEach(function (el) {
      var nextVal = mode === 'annual' ? el.getAttribute('data-price-annual') : el.getAttribute('data-price-monthly');
      if (nextVal !== null) el.textContent = nextVal;
    });

    root.querySelectorAll('[data-period-monthly]').forEach(function (el) {
      var nextPeriod = mode === 'annual' ? el.getAttribute('data-period-annual') : el.getAttribute('data-period-monthly');
      if (nextPeriod !== null) el.textContent = nextPeriod;
    });
  });
})();
