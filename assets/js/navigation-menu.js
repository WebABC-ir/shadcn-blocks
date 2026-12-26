(function () {
  if (window.__bcxNavMenuInit) return;
  window.__bcxNavMenuInit = true;

  function closeAll(root, except) {
    (root || document).querySelectorAll('[data-bcx-nm-trigger]').forEach(function (btn) {
      if (btn === except) return;
      btn.setAttribute('aria-expanded', 'false');
      var panel = btn.nextElementSibling;
      if (panel && panel.hasAttribute('data-bcx-nm-panel')) panel.hidden = true;
    });
  }

  document.addEventListener('click', function (e) {
    var trig = e.target.closest('[data-bcx-nm-trigger]');
    if (trig) {
      var nav = trig.closest('[data-bcx-navmenu]');
      var panel = trig.nextElementSibling;
      var open = trig.getAttribute('aria-expanded') === 'true';
      closeAll(nav, trig);
      trig.setAttribute('aria-expanded', open ? 'false' : 'true');
      if (panel && panel.hasAttribute('data-bcx-nm-panel')) panel.hidden = open;
      return;
    }
    if (!e.target.closest('[data-bcx-navmenu]')) {
      closeAll(document, null);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAll(document, null);
    }
  });
})();
