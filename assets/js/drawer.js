(function () {
  if (window.__bcxDrawerInit) return;
  window.__bcxDrawerInit = true;

  document.querySelectorAll('.bcx-drawer-wrap').forEach(function (wrap) {
    var dlg = wrap.querySelector('dialog.bcx-drawer');
    if (!dlg) return;
    var lastTrigger = null;

    function openDrawer(trigger) {
      lastTrigger = trigger || document.activeElement;
      if (typeof dlg.showModal === 'function') {
        dlg.showModal();
      } else {
        dlg.setAttribute('open', '');
      }
    }

    function closeDrawer() {
      if (typeof dlg.close === 'function') {
        dlg.close();
      } else {
        dlg.removeAttribute('open');
      }
      if (lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
      }
    }

    wrap.querySelectorAll('[data-bcx-drawer-open]').forEach(function (btn) {
      btn.addEventListener('click', function () { openDrawer(btn); });
    });

    wrap.querySelectorAll('[data-bcx-drawer-close]').forEach(function (btn) {
      btn.addEventListener('click', closeDrawer);
    });

    dlg.addEventListener('click', function (e) {
      if (e.target === dlg) closeDrawer();
    });
  });
})();
