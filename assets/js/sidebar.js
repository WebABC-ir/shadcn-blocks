(function () {
  if (window.__bcxSidebarInit) return;
  window.__bcxSidebarInit = true;

  document.addEventListener('click', function (e) {
    var colBtn = e.target.closest('[data-bcx-sb-collapse]');
    if (colBtn) {
      var sb = colBtn.closest('[data-bcx-sidebar]');
      if (!sb) return;
      var collapsed = sb.classList.toggle('is-collapsed');
      colBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      return;
    }
    var openBtn = e.target.closest('[data-bcx-sb-mobile-open]');
    if (openBtn) {
      var sbOpen = openBtn.closest('[data-bcx-sidebar]');
      if (sbOpen) sbOpen.classList.add('is-mobile-open');
      return;
    }
    var closeBtn = e.target.closest('[data-bcx-sb-mobile-close]');
    if (closeBtn) {
      var sbClose = closeBtn.closest('[data-bcx-sidebar]');
      if (sbClose) sbClose.classList.remove('is-mobile-open');
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('[data-bcx-sidebar].is-mobile-open').forEach(function (sb) {
        sb.classList.remove('is-mobile-open');
      });
    }
  });
})();
