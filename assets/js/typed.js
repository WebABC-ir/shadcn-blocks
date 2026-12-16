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

    function tick() {
      var current = String(words[wordIdx] || '');
      if (deleting) {
        charIdx--;
        el.textContent = current.slice(0, Math.max(0, charIdx));
        if (charIdx <= 0) {
          deleting = false;
          wordIdx = (wordIdx + 1) % words.length;
          setTimeout(tick, 320);
          return;
        }
        setTimeout(tick, 45);
      } else {
        charIdx++;
        el.textContent = current.slice(0, charIdx);
        if (charIdx >= current.length) {
          deleting = true;
          setTimeout(tick, 1800);
          return;
        }
        setTimeout(tick, 75);
      }
    }

    setTimeout(tick, 1600);
  });
})();
