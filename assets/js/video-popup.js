(function () {
  if (window.__bcxVideoPopupInit) return;
  window.__bcxVideoPopupInit = true;

  var lastTrigger = null;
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

  function toEmbedUrl(url) {
    if (!url) return '';
    try {
      var parsed = new URL(url, window.location.origin);
      if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') return '';
      var safeHref = parsed.href;
      var yt = safeHref.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{6,})/);
      if (yt) return 'https://www.youtube-nocookie.com/embed/' + yt[1] + '?autoplay=1';
      var vm = safeHref.match(/vimeo\.com\/(\d+)/);
      if (vm) return 'https://player.vimeo.com/video/' + vm[1] + '?autoplay=1';
      return safeHref;
    } catch (_) {
      return '';
    }
  }

  function warmVideo(target) {
    var btn = target && target.closest ? target.closest('[data-bcx-video-open]') : null;
    if (!btn) return;
    var embed = toEmbedUrl(btn.getAttribute('data-video-url') || '');
    if (!embed || /\.(mp4|webm|ogg)(\?|$)/i.test(embed)) return;
    try {
      preconnect(new URL(embed, window.location.origin).origin);
    } catch (_) {}
  }

  document.addEventListener('pointerenter', function (e) { warmVideo(e.target); }, true);
  document.addEventListener('focusin', function (e) { warmVideo(e.target); }, true);

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-video-open]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-video-wrap');
    if (!wrap) return;
    var dlg = wrap.querySelector('dialog');
    var slot = wrap.querySelector('[data-bcx-video-slot]');
    var rawUrl = btn.getAttribute('data-video-url') || '';
    if (!dlg || !slot || !rawUrl) return;

    var embed = toEmbedUrl(rawUrl);
    if (!embed) return;
    lastTrigger = btn;
    slot.replaceChildren();
    if (/\.(mp4|webm|ogg)(\?|$)/i.test(embed)) {
      var video = document.createElement('video');
      video.src = embed;
      video.controls = true;
      video.autoplay = true;
      video.playsInline = true;
      video.style.cssText = 'width:100%;aspect-ratio:16/9;display:block;';
      slot.appendChild(video);
    } else {
      var iframe = document.createElement('iframe');
      iframe.src = embed;
      iframe.title = btn.getAttribute('aria-label') || 'Embedded video player';
      iframe.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
      iframe.allowFullscreen = true;
      iframe.style.cssText = 'width:100%;aspect-ratio:16/9;border:0;display:block;';
      slot.appendChild(iframe);
    }

    if (typeof dlg.showModal === 'function') dlg.showModal();

    if (!dlg.dataset.bound) {
      dlg.dataset.bound = '1';
      dlg.addEventListener('close', function () {
        slot.replaceChildren();
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
          lastTrigger.focus();
          lastTrigger = null;
        }
      });
      dlg.addEventListener('click', function (ev) {
        if (ev.target === dlg || ev.target.closest('[data-bcx-video-close]')) {
          dlg.close();
        }
      });
    }
  });
})();
