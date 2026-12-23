(function () {
  if (window.__bcxCountdownInit) return;
  window.__bcxCountdownInit = true;

  function pad(n) { return n < 10 ? '0' + n : String(n); }

  document.querySelectorAll('.bcx-countdown-wrap').forEach(function (wrap) {
    var mode = wrap.getAttribute('data-mode') || 'fixed';
    var targetMs = 0;

    if (mode === 'evergreen') {
      var hours = Math.max(1, parseInt(wrap.getAttribute('data-evergreen-hours') || '24', 10));
      var key = 'bcx_cd_' + (wrap.getAttribute('data-uid') || 'default');
      var saved = 0;
      try { saved = parseInt(localStorage.getItem(key) || '0', 10); } catch (e) {}
      if (!saved || saved < Date.now()) {
        saved = Date.now() + hours * 3600 * 1000;
        try { localStorage.setItem(key, String(saved)); } catch (e) {}
      }
      targetMs = saved;
    } else {
      targetMs = Date.parse(wrap.getAttribute('data-target') || '') || 0;
    }

    if (!targetMs) return;
    var expiryAction = wrap.getAttribute('data-expiry') || 'message';
    var redirectUrl = wrap.getAttribute('data-redirect') || '';
    var dEl = wrap.querySelector('[data-cd-d]');
    var hEl = wrap.querySelector('[data-cd-h]');
    var mEl = wrap.querySelector('[data-cd-m]');
    var sEl = wrap.querySelector('[data-cd-s]');
    var grid = wrap.querySelector('.bcx-countdown');
    var expEl = wrap.querySelector('[data-cd-expired]');

    function tick() {
      var diff = Math.max(0, targetMs - Date.now());
      if (diff <= 0) {
        if (expiryAction === 'hide') {
          wrap.style.display = 'none';
        } else if (expiryAction === 'redirect' && redirectUrl) {
          window.location.href = redirectUrl;
        } else if (expEl) {
          if (grid) grid.style.display = 'none';
          expEl.hidden = false;
        }
        return false;
      }
      var sec = Math.floor(diff / 1000);
      var d = Math.floor(sec / 86400);
      var h = Math.floor((sec % 86400) / 3600);
      var m = Math.floor((sec % 3600) / 60);
      var s = sec % 60;
      if (dEl) dEl.textContent = pad(d);
      if (hEl) hEl.textContent = pad(h);
      if (mEl) mEl.textContent = pad(m);
      if (sEl) sEl.textContent = pad(s);
      return true;
    }

    var id = null;
    var inView = true;

    function stop() {
      if (id) {
        clearInterval(id);
        id = null;
      }
    }

    function sync() {
      if (inView && !document.hidden) {
        if (!tick()) {
          stop();
          return;
        }
        if (!id) {
          id = setInterval(function () { if (!tick()) stop(); }, 1000);
        }
      } else {
        stop();
      }
    }

    if (tick()) {
      document.addEventListener('visibilitychange', sync);
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
          inView = !!(entries[0] && entries[0].isIntersecting);
          sync();
        }, { threshold: 0.01 }).observe(wrap);
      } else {
        sync();
      }
    }
  });
})();
