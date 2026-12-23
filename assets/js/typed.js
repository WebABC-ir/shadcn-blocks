(function () {
  if (window.__bcxTypedInit) return;
  window.__bcxTypedInit = true;

  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  document.querySelectorAll('[data-bcx-typed]').forEach(function (el) {
    var raw = el.getAttribute('data-bcx-typed');
    if (!raw) return;
    var words;
    try {
      words = JSON.parse(raw);
    } catch (err) {
      return;
    }
    if (!Array.isArray(words) || words.length < 2) return;

    var wordIdx = 0;
    var charIdx = words[0].length;
    var deleting = true;
    var timer = null;
    var inView = true;

    function schedule(ms) {
      if (timer) clearTimeout(timer);
      if (!inView || document.hidden) {
        timer = null;
        return;
      }
      timer = setTimeout(tick, ms);
    }

    function tick() {
      timer = null;
      if (!inView || document.hidden) return;
      var current = String(words[wordIdx] || '');
      if (deleting) {
        charIdx--;
        el.textContent = current.slice(0, Math.max(0, charIdx));
        if (charIdx <= 0) {
          deleting = false;
          wordIdx = (wordIdx + 1) % words.length;
          schedule(320);
          return;
        }
        schedule(45);
      } else {
        charIdx++;
        el.textContent = current.slice(0, charIdx);
        if (charIdx >= current.length) {
          deleting = true;
          schedule(1800);
          return;
        }
        schedule(75);
      }
    }

    function sync() {
      if (inView && !document.hidden) {
        if (!timer) schedule(320);
      } else if (timer) {
        clearTimeout(timer);
        timer = null;
      }
    }

    document.addEventListener('visibilitychange', sync);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        inView = !!(entries[0] && entries[0].isIntersecting);
        sync();
      }, { threshold: 0.01 }).observe(el);
    } else {
      schedule(1600);
    }
  });
})();
