(function () {
  if (window.__bcxMapInit) return;
  window.__bcxMapInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-map-load]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-map-wrap');
    var src = btn.getAttribute('data-map-src');
    var title = btn.getAttribute('data-map-title') || 'Map';
    if (!wrap || !src) return;

    var iframe = document.createElement('iframe');
    iframe.src = src;
    iframe.title = title;
    iframe.loading = 'lazy';
    iframe.style.cssText = 'width:100%;height:100%;border:0;display:block;';
    wrap.innerHTML = '';
    wrap.appendChild(iframe);
  });
})();
