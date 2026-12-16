(function () {
  if (window.__bcxQueryGridInit) return;
  window.__bcxQueryGridInit = true;

  function fetchGrid(wrap, termId, page, append) {
    var grid = wrap.querySelector('.bcx-query-grid');
    var endpoint = wrap.getAttribute('data-endpoint');
    var pt = wrap.getAttribute('data-post-type') || 'post';
    var tax = wrap.getAttribute('data-taxonomy') || 'category';
    var ppp = wrap.getAttribute('data-per-page') || '6';
    var showExcerpt = wrap.getAttribute('data-show-excerpt') || '1';
    var showMeta = wrap.getAttribute('data-show-meta') || '1';
    var loadBtn = wrap.querySelector('[data-bcx-load-more]');
    if (!grid || !endpoint) return;

    var url = endpoint +
      '?post_type=' + encodeURIComponent(pt) +
      '&taxonomy=' + encodeURIComponent(tax) +
      '&term=' + encodeURIComponent(String(termId || 0)) +
      '&per_page=' + encodeURIComponent(ppp) +
      '&paged=' + encodeURIComponent(String(page)) +
      '&excerpt=' + encodeURIComponent(showExcerpt) +
      '&meta=' + encodeURIComponent(showMeta);

    fetch(url)
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!append) grid.innerHTML = data.html || '';
        else grid.insertAdjacentHTML('beforeend', data.html || '');

        wrap.setAttribute('data-current-page', String(page));
        wrap.setAttribute('data-current-term', String(termId || 0));
        if (loadBtn) {
          loadBtn.style.display = data.has_more ? '' : 'none';
        }
      });
  }

  document.addEventListener('click', function (e) {
    var pill = e.target.closest('[data-bcx-filter-term]');
    if (pill) {
      var wrap = pill.closest('.bcx-query-wrap');
      if (!wrap) return;
      wrap.querySelectorAll('[data-bcx-filter-term]').forEach(function (b) {
        b.className = b === pill ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
        b.setAttribute('aria-pressed', b === pill ? 'true' : 'false');
      });
      fetchGrid(wrap, pill.getAttribute('data-bcx-filter-term'), 1, false);
      return;
    }

    var more = e.target.closest('[data-bcx-load-more]');
    if (more) {
      var qWrap = more.closest('.bcx-query-wrap');
      if (!qWrap) return;
      var curPage = parseInt(qWrap.getAttribute('data-current-page') || '1', 10);
      var curTerm = qWrap.getAttribute('data-current-term') || '0';
      fetchGrid(qWrap, curTerm, curPage + 1, true);
    }
  });
})();
