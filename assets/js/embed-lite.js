(function () {
  if (window.__bcxEmbedLiteInit) return;
  window.__bcxEmbedLiteInit = true;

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

  function warmEmbed(target) {
    var wrap = target && target.closest ? target.closest('.bcx-embed-lite') : null;
    if (!wrap) return;
    var src = wrap.getAttribute('data-embed-src');
    if (!src) return;
    try {
      var u = new URL(src, window.location.origin);
      if (u.protocol === 'https:' || u.protocol === 'http:') {
        preconnect(u.origin);
      }
    } catch (_) {}
  }

  document.addEventListener('pointerenter', function (e) { warmEmbed(e.target); }, true);
  document.addEventListener('focusin', function (e) { warmEmbed(e.target); }, true);

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.bcx-embed-lite__play');
    if (!btn) return;
    var wrap = btn.closest('.bcx-embed-lite');
    if (!wrap) return;
    var src = wrap.getAttribute('data-embed-src');
    if (!src) return;

    var iframe = document.createElement('iframe');
    iframe.src = src;
    iframe.title = btn.getAttribute('aria-label') || 'Embedded video';
    iframe.setAttribute('frameborder', '0');
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', '');
    iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
    iframe.style.cssText = 'position:absolute;inset:0;inline-size:100%;block-size:100%;border:0;';

    wrap.innerHTML = '';
    wrap.appendChild(iframe);
  });
})();
