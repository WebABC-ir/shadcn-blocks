(function () {
  if (window.__bcxScrollerInit) return;
  window.__bcxScrollerInit = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-scroll-dir]');
    if (!btn) return;
    var wrap = btn.closest('.bcx-scroller-wrap');
    if (!wrap) return;
    var track = wrap.querySelector('.bcx-scroller');
    if (!track) return;
    var isRtl = document.documentElement.dir === 'rtl';
    var dir = btn.getAttribute('data-bcx-scroll-dir') === 'prev' ? -1 : 1;
    var step = Math.max(240, track.clientWidth * 0.75) * dir * (isRtl ? -1 : 1);
    track.scrollBy({ left: step, behavior: 'smooth' });
  });
})();
