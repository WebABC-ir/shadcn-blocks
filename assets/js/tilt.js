(function () {
  if (window.__bcxTiltInit) return;
  window.__bcxTiltInit = true;

  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  document.querySelectorAll('[data-bcx-hover="tilt-3d"]').forEach(function (el) {
    el.style.transition = 'transform 0.15s ease';
    el.addEventListener('pointermove', function (e) {
      var rect = el.getBoundingClientRect();
      var x = (e.clientX - rect.left) / rect.width - 0.5;
      var y = (e.clientY - rect.top) / rect.height - 0.5;
      el.style.transform = 'perspective(700px) rotateX(' + (-y * 7).toFixed(2) + 'deg) rotateY(' + (x * 7).toFixed(2) + 'deg)';
    });
    el.addEventListener('pointerleave', function () {
      el.style.transform = '';
    });
  });
})();
