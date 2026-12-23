(function () {
  if (window.__bcxMapInit) return;
  window.__bcxMapInit = true;

  var warmed = Object.create(null);

  function preconnect(origin) {
    if (!origin || warmed[origin]) return;
    warmed[origin] = true;
    var link = document.createElement('link');
    link.rel = 'preconnect';
    link.href = origin;
    link.crossOrigin = 'anonymous';
    document.head.appendChild(link);
  }

  function warmMap(target) {
    var btn = target && target.closest ? target.closest('[data-bcx-map-load]') : null;
    if (!btn) return;
    var src = btn.getAttribute('data-map-src');
    if (!src) return;
    try {
      var u = new URL(src, window.location.origin);
      if (u.protocol === 'https:' || u.protocol === 'http:') preconnect(u.origin);
    } catch (_) {}
  }

  document.addEventListener('pointerenter', function (e) { warmMap(e.target); }, true);
  document.addEventListener('focusin', function (e) { warmMap(e.target); }, true);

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
