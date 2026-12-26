(function () {
  if (window.__bcxSliderInit) return;
  window.__bcxSliderInit = true;

  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.bcx-slider').forEach(function (slider) {
    var track = slider.querySelector('.bcx-slider__track');
    var dotsWrap = slider.querySelector('.bcx-slider__dots');
    var counterEl = slider.querySelector('.bcx-slider__counter');
    if (!track) return;
    var slides = Array.prototype.slice.call(track.children);
    var total = slides.length;
    if (total <= 1) return;

    var spv = Math.max(1, parseInt(slider.getAttribute('data-spv') || '1', 10));
    var loop = slider.getAttribute('data-loop') === '1';
    var autoplayMs = reduced ? 0 : parseInt(slider.getAttribute('data-autoplay') || '0', 10);
    var index = 0;
    var maxIndex = Math.max(0, total - spv);
    var timer = null;

    function update() {
      var isRtl = document.documentElement.dir === 'rtl';
      var pct = (index * 100) / spv;
      track.style.transform = 'translateX(' + (isRtl ? pct : -pct) + '%)';
      if (dotsWrap) {
        Array.prototype.slice.call(dotsWrap.children).forEach(function (d, i) {
          d.setAttribute('aria-current', i === index ? 'true' : 'false');
        });
      }
      if (counterEl) {
        counterEl.textContent = (index + 1) + ' / ' + (maxIndex + 1);
      }
    }

    function go(next) {
      if (next < 0) index = loop ? maxIndex : 0;
      else if (next > maxIndex) index = loop ? 0 : maxIndex;
      else index = next;
      update();
    }

    function stopAutoplay() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    function startAutoplay() {
      if (autoplayMs > 0 && !timer) {
        timer = setInterval(function () { go(index + 1); }, autoplayMs);
      }
    }

    if (dotsWrap) {
      for (var i = 0; i <= maxIndex; i++) {
        (function (idx) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'bcx-slider__dot';
          dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
          dot.addEventListener('click', function () { go(idx); });
          dotsWrap.appendChild(dot);
        })(i);
      }
    }

    var prevBtn = slider.querySelector('[data-bcx-slide-prev]');
    var nextBtn = slider.querySelector('[data-bcx-slide-next]');
    if (prevBtn) prevBtn.addEventListener('click', function () { go(index - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(index + 1); });

    slider.addEventListener('keydown', function (e) {
      var isRtl = document.documentElement.dir === 'rtl';
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        go(index + (isRtl ? -1 : 1));
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        go(index + (isRtl ? 1 : -1));
      }
    });

    var startX = 0;
    track.addEventListener('pointerdown', function (e) { startX = e.clientX; });
    track.addEventListener('pointerup', function (e) {
      var dx = e.clientX - startX;
      var isRtl = document.documentElement.dir === 'rtl';
      if (Math.abs(dx) > 40) go(index + ((dx < 0) !== isRtl ? 1 : -1));
    });

    if (autoplayMs > 0) {
      var inView = true;
      var paused = false;
      function syncAutoplay() {
        if (!paused && inView && !document.hidden) startAutoplay();
        else stopAutoplay();
      }
      slider.addEventListener('mouseenter', function () { paused = true; syncAutoplay(); });
      slider.addEventListener('mouseleave', function () { paused = false; syncAutoplay(); });
      slider.addEventListener('focusin', function () { paused = true; syncAutoplay(); });
      slider.addEventListener('focusout', function () { paused = false; syncAutoplay(); });
      document.addEventListener('visibilitychange', syncAutoplay);
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
          inView = !!(entries[0] && entries[0].isIntersecting);
          syncAutoplay();
        }, { threshold: 0.05 }).observe(slider);
      } else {
        syncAutoplay();
      }
    }

    update();
  });
})();
