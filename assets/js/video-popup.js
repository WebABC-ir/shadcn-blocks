(function () {
  if (window.__bcxVideoPopupInit) return;
  window.__bcxVideoPopupInit = true;

  function toEmbedUrl(url) {
    if (!url) return '';
    var yt = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{6,})/);
    if (yt) return 'https://www.youtube-nocookie.com/embed/' + yt[1] + '?autoplay=1';
    var vm = url.match(/vimeo\.com\/(\d+)/);
    if (vm) return 'https://player.vimeo.com/video/' + vm[1] + '?autoplay=1';
    return url;
  }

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
    if (/\.(mp4|webm|ogg)(\?|$)/i.test(rawUrl)) {
      slot.innerHTML = '<video src="' + embed.replace(/"/g, '&quot;') + '" controls autoplay playsinline style="width:100%;aspect-ratio:16/9;display:block;"></video>';
    } else {
      slot.innerHTML = '<iframe src="' + embed.replace(/"/g, '&quot;') + '" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen style="width:100%;aspect-ratio:16/9;border:0;display:block;"></iframe>';
    }

    if (typeof dlg.showModal === 'function') dlg.showModal();

    if (!dlg.dataset.bound) {
      dlg.dataset.bound = '1';
      dlg.addEventListener('close', function () {
        slot.innerHTML = '';
      });
      dlg.addEventListener('click', function (ev) {
        if (ev.target === dlg || ev.target.closest('[data-bcx-video-close]')) {
          dlg.close();
        }
      });
    }
  });
})();
