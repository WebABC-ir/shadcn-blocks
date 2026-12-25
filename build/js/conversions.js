(function () {
  if (window.__bcxConversionsInit) return;
  window.__bcxConversionsInit = true;
  var _convCtrls = new Set();
  window.addEventListener('pagehide', function () { _convCtrls.forEach(function (c) { c.abort(); }); _convCtrls.clear(); });

  var cfg = window.shadcnConversions || {};
  var isMobile = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;

  function sendEvent(id, event) {
    if (!cfg.endpoint || !id) return;
    var token = (cfg.tokens && (cfg.tokens[String(id)] || cfg.tokens[id])) || '';
    var payload = JSON.stringify({ id: id, event: event, token: token });
    if (navigator.sendBeacon) {
      navigator.sendBeacon(cfg.endpoint, new Blob([payload], { type: 'application/json' }));
    } else if (window.fetch) {
      var ctrl = typeof AbortController === 'function' ? new AbortController() : null;
      if (ctrl) _convCtrls.add(ctrl);
      fetch(cfg.endpoint, {
        signal: ctrl ? ctrl.signal : undefined,
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce || '' },
        body: payload,
        keepalive: true,
      }).catch(function () {});
    }
  }

  function isDismissed(id) {
    try {
      if (localStorage.getItem('bcx_conv_converted_' + id) === '1') return true;
      var until = parseInt(localStorage.getItem('bcx_conv_hide_' + id) || '0', 10);
      return until > Date.now();
    } catch (e) {
      return false;
    }
  }

  function markDismissed(id, cooldownDays) {
    if (!cooldownDays || cooldownDays <= 0) return;
    try {
      localStorage.setItem('bcx_conv_hide_' + id, String(Date.now() + cooldownDays * 86400000));
    } catch (e) {}
  }

  function markConverted(id) {
    try {
      localStorage.setItem('bcx_conv_converted_' + id, '1');
    } catch (e) {}
  }

  function initConversions() {
  document.querySelectorAll('.bcx-conv[data-bcx-conv-id]').forEach(function (el) {
    var id = parseInt(el.getAttribute('data-bcx-conv-id') || '0', 10);
    if (!id || el.classList.contains('bcx-conv--in-content')) return;

    var device = el.getAttribute('data-bcx-device') || 'all';
    if (device === 'mobile' && !isMobile) return;
    if (device === 'desktop' && isMobile) return;
    if (isDismissed(id)) return;

    var trigger = el.getAttribute('data-bcx-trigger') || 'time';
    var delay = parseInt(el.getAttribute('data-bcx-delay') || '0', 10);
    var scrollPct = parseInt(el.getAttribute('data-bcx-scroll') || '40', 10);
    var selector = el.getAttribute('data-bcx-selector') || '';
    var cooldown = parseInt(el.getAttribute('data-bcx-cooldown') || '7', 10);
    var opened = false;

    function openConv() {
      if (opened) return;
      opened = true;
      if (el.tagName === 'DIALOG' && typeof el.showModal === 'function') {
        el.showModal();
      } else {
        el.hidden = false;
      }
      sendEvent(id, 'impression');
    }

    function closeConv() {
      if (el.tagName === 'DIALOG' && typeof el.close === 'function') {
        el.close();
      } else {
        el.hidden = true;
      }
      markDismissed(id, cooldown);
    }

    el.addEventListener('click', function (e) {
      if (e.target.closest('[data-bcx-conv-close]') || e.target === el) {
        closeConv();
      } else if (e.target.closest('[data-bcx-conv-goal], a, button[type="submit"], .bc-btn, .bcx-btn')) {
        sendEvent(id, 'conversion');
        if (el.getAttribute('data-bcx-suppress-converted') !== '0') {
          markConverted(id);
        }
      }
    });

    el.addEventListener('bcx:form:submitted', function () {
      sendEvent(id, 'conversion');
      if (el.getAttribute('data-bcx-suppress-converted') !== '0') {
        markConverted(id);
      }
    });

    if (el.tagName === 'DIALOG') {
      el.addEventListener('cancel', function () {
        markDismissed(id, cooldown);
      });
    }

    if (trigger === 'load') {
      openConv();
    } else if (trigger === 'time') {
      setTimeout(openConv, Math.max(0, delay) * 1000);
    } else if (trigger === 'scroll') {
      var ticking = false;
      var checkScroll = function () {
        ticking = false;
        var docH = document.documentElement.scrollHeight - window.innerHeight;
        if (docH <= 0) return;
        var pct = (window.scrollY / docH) * 100;
        if (pct >= scrollPct) {
          window.removeEventListener('scroll', onScroll);
          openConv();
        }
      };
      var onScroll = function () {
        if (!ticking) {
          ticking = true;
          window.requestAnimationFrame(checkScroll);
        }
      };
      window.addEventListener('scroll', onScroll, { passive: true });
    } else if (trigger === 'exit_intent') {
      var onLeave = function (e) {
        if (e.clientY <= 4) {
          document.removeEventListener('mouseout', onLeave);
          openConv();
        }
      };
      document.addEventListener('mouseout', onLeave);
    } else if (trigger === 'click' && selector) {
      document.addEventListener('click', function (e) {
        if (e.target.closest(selector)) {
          e.preventDefault();
          opened = false;
          openConv();
        }
      });
    }
  });
  }
  if (typeof window.requestIdleCallback === 'function') {
    window.requestIdleCallback(initConversions, { timeout: 1500 });
  } else {
    setTimeout(initConversions, 1);
  }
})();
