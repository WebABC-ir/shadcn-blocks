(function () {
  if (window.__bcxConversionsInit) return;
  window.__bcxConversionsInit = true;
  var _convCtrls = new Set();
  window.addEventListener('pagehide', function () { _convCtrls.forEach(function (c) { c.abort(); }); _convCtrls.clear(); });

  var cfg = window.shadcnConversions || {};
  var isMobile = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;

  function sendEvent(id, event, ga4Name) {
    if (event === 'conversion' && ga4Name) {
      if (typeof window.gtag === 'function') {
        window.gtag('event', ga4Name, { conversion_id: id });
      }
      if (Array.isArray(window.dataLayer)) {
        window.dataLayer.push({ event: ga4Name, conversion_id: id });
      }
    }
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
      })
        .catch(function () { /* fire-and-forget analytics beacon */ })
        .finally(function () { if (ctrl) _convCtrls.delete(ctrl); });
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
      var scrollPx = parseInt(el.getAttribute('data-bcx-scroll-px') || '600', 10);
      var selector = el.getAttribute('data-bcx-selector') || '';
      var cooldown = parseInt(el.getAttribute('data-bcx-cooldown') || '7', 10);
      var goalType = el.getAttribute('data-bcx-goal-type') || 'any_click';
      var goalClass = (el.getAttribute('data-bcx-goal-class') || '').trim();
      var autoClose = parseInt(el.getAttribute('data-bcx-auto-close') || '0', 10);
      var ga4Event = (el.getAttribute('data-bcx-ga4-event') || '').trim();
      var opened = false;

      function openConv() {
        if (opened) return;
        opened = true;
        if (el.tagName === 'DIALOG' && typeof el.showModal === 'function') {
          el.showModal();
        } else {
          el.hidden = false;
        }
        sendEvent(id, 'impression', '');
      }

      function closeConv() {
        if (el.tagName === 'DIALOG' && typeof el.close === 'function') {
          el.close();
        } else {
          el.hidden = true;
        }
        markDismissed(id, cooldown);
      }

      function recordGoal() {
        sendEvent(id, 'conversion', ga4Event);
        if (el.getAttribute('data-bcx-suppress-converted') !== '0') {
          markConverted(id);
        }
        if (autoClose > 0) {
          setTimeout(closeConv, autoClose);
        }
      }

      el.addEventListener('click', function (e) {
        if (e.target.closest('[data-bcx-conv-close]') || e.target === el) {
          closeConv();
          return;
        }
        if (goalType === 'form_submit') return;
        if (goalType === 'button_class' && goalClass) {
          if (e.target.closest('.' + goalClass)) {
            recordGoal();
          }
          return;
        }
        if (e.target.closest('[data-bcx-conv-goal], a, button[type="submit"], .bc-btn, .bcx-btn')) {
          recordGoal();
        }
      });

      el.addEventListener('bcx:form:submitted', function () {
        if (goalType === 'form_submit' || goalType === 'any_click') {
          recordGoal();
        }
      });
      el.addEventListener('submit', function () {
        if (goalType === 'form_submit') {
          recordGoal();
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
      } else if (trigger === 'scroll' || trigger === 'pixel_scroll') {
        var ticking = false;
        var checkScroll = function () {
          ticking = false;
          if (trigger === 'pixel_scroll') {
            if (window.scrollY >= scrollPx) {
              window.removeEventListener('scroll', onScroll);
              openConv();
            }
            return;
          }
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
      } else if (trigger === 'end_of_content') {
        var targetEl = document.querySelector('.entry-content, article, main');
        if (targetEl && 'IntersectionObserver' in window) {
          var sentinel = document.createElement('span');
          sentinel.setAttribute('aria-hidden', 'true');
          sentinel.style.cssText = 'display:block;height:1px;width:1px;';
          targetEl.appendChild(sentinel);
          var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                io.disconnect();
                openConv();
              }
            });
          }, { rootMargin: '0px 0px -40px 0px' });
          io.observe(sentinel);
        }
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
