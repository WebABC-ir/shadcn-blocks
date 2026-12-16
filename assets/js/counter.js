(function () {
  if (window.__bcxCounterInit) return;
  window.__bcxCounterInit = true;

  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function animateCounter(el) {
    if (el.dataset.done) return;
    el.dataset.done = '1';
    var target = parseFloat(el.getAttribute('data-target') || '0');
    var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    var prefix = el.getAttribute('data-prefix') || '';
    var suffix = el.getAttribute('data-suffix') || '';
    var duration = reduced ? 0 : Math.max(200, parseInt(el.getAttribute('data-duration') || '1200', 10));

    if (duration === 0) {
      el.textContent = prefix + target.toFixed(decimals) + suffix;
      return;
    }

    var start = performance.now();
    function frame(now) {
      var t = Math.min(1, (now - start) / duration);
      var eased = 1 - Math.pow(1 - t, 3);
      el.textContent = prefix + (target * eased).toFixed(decimals) + suffix;
      if (t < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  var nodes = document.querySelectorAll('[data-bcx-counter]');
  if (!nodes.length) return;
  if (!('IntersectionObserver' in window)) {
    nodes.forEach(animateCounter);
    return;
  }

  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  nodes.forEach(function (n) { obs.observe(n); });
})();
