(function () {
  if (window.__bcxTiltInit) return;
  window.__bcxTiltInit = true;

  if (window.matchMedia && (
    window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
    !window.matchMedia('(hover: hover) and (pointer: fine)').matches
  )) {
    return;
  }

  document.querySelectorAll('[data-bcx-hover="tilt-3d"]').forEach(function (el) {
    var rect = null;
    var raf = 0;
    var lastX = 0;
    var lastY = 0;

    el.style.transition = 'transform 0.15s ease';
    el.addEventListener('pointerenter', function () {
      rect = el.getBoundingClientRect();
    });
    el.addEventListener('pointermove', function (e) {
      lastX = e.clientX;
      lastY = e.clientY;
      if (raf) return;
      raf = window.requestAnimationFrame(function () {
        raf = 0;
        var r = rect || el.getBoundingClientRect();
        if (!r.width || !r.height) return;
        var x = (lastX - r.left) / r.width - 0.5;
        var y = (lastY - r.top) / r.height - 0.5;
        el.style.transform = 'perspective(700px) rotateX(' + (-y * 7).toFixed(2) + 'deg) rotateY(' + (x * 7).toFixed(2) + 'deg)';
      });
    });
    el.addEventListener('pointerleave', function () {
      if (raf) {
        window.cancelAnimationFrame(raf);
        raf = 0;
      }
      rect = null;
      el.style.transform = '';
    });
  });
})();
