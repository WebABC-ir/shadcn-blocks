(function () {
  if (window.__bcxCodeCopyInit) return;
  window.__bcxCodeCopyInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-copy-code]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-code-block');
    var code = wrap && wrap.querySelector('code');
    if (!code || !navigator.clipboard) return;

    navigator.clipboard.writeText(code.textContent || '').then(function () {
      var orig = btn.getAttribute('data-orig') || btn.textContent;
      btn.setAttribute('data-orig', orig);
      btn.textContent = btn.getAttribute('data-copied') || 'Copied';
      setTimeout(function () { btn.textContent = orig; }, 1600);
    });
  });
})();
