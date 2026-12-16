(function () {
  if (window.__bcxAnimateInit) return;
  window.__bcxAnimateInit = true;

  var nodes = document.querySelectorAll('.bcx-animate');
  if (!nodes.length) return;

  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced || !('IntersectionObserver' in window)) {
    nodes.forEach(function (n) { n.classList.add('is-inview'); });
    return;
  }

  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-inview');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  nodes.forEach(function (n) { obs.observe(n); });
})();
