(function () {
  if (window.__bcxBeforeAfterInit) return;
  window.__bcxBeforeAfterInit = true;

  document.addEventListener('input', function (e) {
    var range = e.target.closest('.bcx-before-after__range');
    if (!range) return;
    var wrap = range.closest('.bcx-before-after');
    if (!wrap) return;
    var val = Math.max(0, Math.min(100, parseFloat(range.value) || 50));
    wrap.style.setProperty('--bcx-ba-pos', val + '%');
  });
})();
