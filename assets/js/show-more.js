(function () {
  if (window.__bcxShowMoreInit) return;
  window.__bcxShowMoreInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-show-more-btn]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-show-more');
    if (!wrap) return;
    var body = wrap.querySelector('.bcx-show-more__body');
    if (!body) return;

    var expanded = wrap.classList.toggle('is-expanded');
    var collapsedH = wrap.getAttribute('data-collapsed-h') || '160';
    body.style.maxHeight = expanded ? body.scrollHeight + 'px' : collapsedH + 'px';
    btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    btn.textContent = expanded
      ? (btn.getAttribute('data-less-label') || 'Show less')
      : (btn.getAttribute('data-more-label') || 'Show more');
  });
})();
