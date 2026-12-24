(function () {
  if (window.__bcxHotspotInit) return;
  window.__bcxHotspotInit = true;

  function closeAll(except) {
    document.querySelectorAll('.bcx-hotspot__pin[aria-expanded="true"]').forEach(function (btn) {
      if (btn !== except) btn.setAttribute('aria-expanded', 'false');
    });
  }

  document.addEventListener('click', function (e) {
    var pin = e.target.closest('.bcx-hotspot__pin');
    if (pin) {
      var open = pin.getAttribute('aria-expanded') === 'true';
      closeAll(pin);
      pin.setAttribute('aria-expanded', open ? 'false' : 'true');
      return;
    }
    if (!e.target.closest('.bcx-hotspot__pop')) {
      closeAll(null);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAll(null);
  });
})();
