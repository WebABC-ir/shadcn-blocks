(function () {
  if (window.__bcxCopyLinkInit) return;
  window.__bcxCopyLinkInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-copy-url]');
    if (!btn) return;
    var url = btn.getAttribute('data-bcx-copy-url') || window.location.href;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(function () {
        var orig = btn.getAttribute('data-orig-label') || btn.textContent;
        btn.setAttribute('data-orig-label', orig);
        btn.textContent = btn.getAttribute('data-copied-label') || 'Copied!';
        setTimeout(function () { btn.textContent = orig; }, 1800);
      });
    }
  });
})();
