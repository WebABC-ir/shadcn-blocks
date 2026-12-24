(function () {
  if (window.__bcxAnnounceInit) return;
  window.__bcxAnnounceInit = true;

  document.querySelectorAll('.bcx-announce[data-dismiss-key]').forEach(function (bar) {
    var key = bar.getAttribute('data-dismiss-key');
    try {
      if (key && localStorage.getItem(key) === '1') {
        bar.hidden = true;
        return;
      }
    } catch (_) {}

    var btn = bar.querySelector('[data-bcx-announce-close]');
    if (btn) {
      btn.addEventListener('click', function () {
        bar.hidden = true;
        try { if (key) localStorage.setItem(key, '1'); } catch (_) {}
      });
    }
  });
})();
