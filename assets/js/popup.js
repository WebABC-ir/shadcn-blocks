(function () {
  if (window.__bcxPopupInit) return;
  window.__bcxPopupInit = true;

  function canShow(uid, capHours) {
    if (!capHours) return true;
    try {
      var last = parseInt(localStorage.getItem('bcx_pop_' + uid) || '0', 10);
      return !last || (Date.now() - last) > capHours * 3600 * 1000;
    } catch (e) {
      return true;
    }
  }

  function openPopup(wrap, dlg, uid, capHours) {
    if (dlg.open || !canShow(uid, capHours)) return;
    if (typeof dlg.showModal === 'function') dlg.showModal();
    if (capHours) {
      try { localStorage.setItem('bcx_pop_' + uid, String(Date.now())); } catch (e) {}
    }
  }

  document.querySelectorAll('.bcx-popup-wrap').forEach(function (wrap) {
    var dlg = wrap.querySelector('dialog');
    if (!dlg) return;
    var uid = wrap.getAttribute('data-uid') || 'pop';
    var trig = wrap.getAttribute('data-trigger') || 'click';
    var delay = parseInt(wrap.getAttribute('data-delay') || '2000', 10);
    var scrollPct = parseInt(wrap.getAttribute('data-scroll') || '50', 10);
    var capHours = parseInt(wrap.getAttribute('data-cap-hours') || '24', 10);
    var lastTrigger = null;

    var closeBtns = wrap.querySelectorAll('[data-bcx-popup-close]');
    closeBtns.forEach(function (b) { b.addEventListener('click', function () { dlg.close(); }); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    dlg.addEventListener('close', function () {
      if (lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
        lastTrigger = null;
      }
    });

    var openBtn = wrap.querySelector('[data-bcx-popup-open]');
    if (openBtn) {
      openBtn.addEventListener('click', function () {
        lastTrigger = openBtn;
        if (typeof dlg.showModal === 'function') dlg.showModal();
      });
    }

    if (trig === 'delay') {
      setTimeout(function () { openPopup(wrap, dlg, uid, capHours); }, delay);
    } else if (trig === 'scroll') {
      var ticking = false;
      var onScroll = function () {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
          ticking = false;
          var docH = document.documentElement.scrollHeight - window.innerHeight;
          if (docH > 0 && (window.scrollY / docH) * 100 >= scrollPct) {
            openPopup(wrap, dlg, uid, capHours);
            window.removeEventListener('scroll', onScroll);
          }
        });
      };
      window.addEventListener('scroll', onScroll, { passive: true });
    } else if (trig === 'exit') {
      var onLeave = function (e) {
        if (e.clientY <= 4) {
          openPopup(wrap, dlg, uid, capHours);
          document.removeEventListener('mouseleave', onLeave);
        }
      };
      document.addEventListener('mouseleave', onLeave);
    }
  });
})();
