(function () {
  if (window.__bcxAlertDialogInit) return;
  window.__bcxAlertDialogInit = true;

  var lastTrigger = null;

  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-bcx-ad-open]');
    if (openBtn) {
      var wrap = openBtn.closest('.bcx-alert-dialog-wrap');
      var dlg = wrap && wrap.querySelector('dialog');
      if (dlg && typeof dlg.showModal === 'function') {
        lastTrigger = openBtn;
        dlg.showModal();
      }
      return;
    }

    var cancelBtn = e.target.closest('[data-bcx-ad-cancel]');
    if (cancelBtn) {
      var parentDlg = cancelBtn.closest('dialog');
      if (parentDlg) parentDlg.close();
    }
  });

  document.addEventListener('close', function (e) {
    if (e.target && e.target.tagName === 'DIALOG' && e.target.closest('.bcx-alert-dialog-wrap') && lastTrigger) {
      lastTrigger.focus();
      lastTrigger = null;
    }
  }, true);
})();
