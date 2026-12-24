(function () {
  if (window.__bcxContentToggleInit) return;
  window.__bcxContentToggleInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-ct-switch]');
    if (!btn) return;
    var root = btn.closest('.bcx-ct');
    if (!root) return;
    var next = btn.getAttribute('aria-checked') !== 'true';
    btn.setAttribute('aria-checked', next ? 'true' : 'false');
    root.dataset.state = next ? 'b' : 'a';
    var panes = root.querySelectorAll('[data-bcx-ct-pane]');
    for (var i = 0; i < panes.length; i++) {
      var isB = panes[i].getAttribute('data-bcx-ct-pane') === 'b';
      panes[i].hidden = next ? !isB : isB;
    }
  });
})();
