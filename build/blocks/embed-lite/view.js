(function () {
  if (window.__bcxEmbedLiteInit) return;
  window.__bcxEmbedLiteInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.bcx-embed-lite__play');
    if (!btn) return;
    var wrap = btn.closest('.bcx-embed-lite');
    if (!wrap) return;
    var rawSrc = wrap.getAttribute('data-embed-src') || '';
    if (!rawSrc) return;

    var safeSrc = '';
    try {
      var parsed = new URL(rawSrc, window.location.origin);
      if (parsed.protocol === 'https:' || parsed.protocol === 'http:') {
        safeSrc = parsed.href;
      }
    } catch (_) {
      return;
    }
    if (!safeSrc) return;

    var iframe = document.createElement('iframe');
    iframe.src = safeSrc;
    iframe.title = btn.getAttribute('aria-label') || 'Video';
    iframe.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
    iframe.allowFullscreen = true;
    iframe.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;';
    wrap.replaceChildren(iframe);
  });
})();
