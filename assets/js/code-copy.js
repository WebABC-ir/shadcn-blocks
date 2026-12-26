(function () {
  if (window.__bcxCodeCopyInit) return;
  window.__bcxCodeCopyInit = true;

  document.addEventListener('click', function (e) {
    // Handle multi-tab code switching.
    var tabBtn = e.target.closest('[data-bcx-code-tab]');
    if (tabBtn) {
      var wrap = tabBtn.closest('.bcx-code-block');
      if (!wrap) return;
      var idx = tabBtn.getAttribute('data-bcx-code-tab');
      wrap.querySelectorAll('[data-bcx-code-tab]').forEach(function (t) {
        var active = t.getAttribute('data-bcx-code-tab') === idx;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      wrap.querySelectorAll('[data-bcx-code-panel]').forEach(function (p) {
        p.hidden = p.getAttribute('data-bcx-code-panel') !== idx;
      });
      return;
    }

    // Handle Copy button (copies currently visible tab panel or single code block).
    var btn = e.target.closest('[data-bcx-copy-code]');
    if (!btn || !navigator.clipboard) return;
    var text = btn.getAttribute('data-bcx-copy-text');
    if (text === null) {
      var block = btn.closest('.bcx-code-block');
      var activePanel = block && (block.querySelector('[data-bcx-code-panel]:not([hidden])') || block);
      var lineTexts = activePanel ? activePanel.querySelectorAll('.bcx-code-line__text') : [];
      if (lineTexts.length) {
        text = Array.prototype.map.call(lineTexts, function (el) { return el.textContent || ''; }).join('\n');
      } else {
        var code = activePanel && activePanel.querySelector('code');
        text = code ? (code.textContent || '') : '';
      }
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
