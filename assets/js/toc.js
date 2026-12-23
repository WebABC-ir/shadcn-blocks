(function () {
  if (window.__bcxTocInit) return;
  window.__bcxTocInit = true;

  var links = Array.prototype.slice.call(document.querySelectorAll('.bcx-toc__link[href^="#"]'));
  if (!links.length || !('IntersectionObserver' in window)) return;

  var map = new Map();
  links.forEach(function (a) {
    var raw = a.getAttribute('href').slice(1);
    var target = raw ? document.getElementById(raw) : null;
    if (!target && raw) {
      try {
        target = document.getElementById(decodeURIComponent(raw));
      } catch (e) {}
    }
    if (target) map.set(target, a);
  });

  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      links.forEach(function (l) { l.classList.remove('is-active'); });
      var active = map.get(entry.target);
      if (active) active.classList.add('is-active');
    });
  }, { rootMargin: '-20% 0px -70% 0px' });

  map.forEach(function (_, el) { obs.observe(el); });
})();
