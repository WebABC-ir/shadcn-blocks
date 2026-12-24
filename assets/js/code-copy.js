(function () {
  if (window.__bcxCodeCopyInit) return;
  window.__bcxCodeCopyInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-copy-code]');
    if (!btn || !navigator.clipboard) return;
    var text = btn.getAttribute('data-bcx-copy-text');
    if (text === null) {
      var wrap = btn.closest('.bcx-code-block');
      var code = wrap && wrap.querySelector('code');
      text = code ? (code.textContent || '') : '';
    }
    if (!text) return;

    navigator.clipboard.writeText(text).then(function () {
      var orig = btn.getAttribute('data-orig') || btn.textContent;
      btn.setAttribute('data-orig', orig);
      btn.textContent = btn.getAttribute('data-copied') || 'Copied';
      setTimeout(function () { btn.textContent = orig; }, 1600);
    });
  });
})();
