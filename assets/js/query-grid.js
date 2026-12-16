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
    var noResults = wrap.getAttribute('data-no-results') || 'No matching posts found.';
    var searchEl = wrap.querySelector('[data-bcx-q-search]');
    var sortEl = wrap.querySelector('[data-bcx-q-sort]');
    var countEl = wrap.querySelector('[data-bcx-q-count]');
    var loadBtn = wrap.querySelector('[data-bcx-load-more]');
    if (!grid || !endpoint) return;

    var q = searchEl ? searchEl.value.trim() : '';
    var orderby = sortEl ? sortEl.value : (wrap.getAttribute('data-current-sort') || 'date_desc');

    var url = endpoint +
      '?post_type=' + encodeURIComponent(pt) +
      '&taxonomy=' + encodeURIComponent(tax) +
      '&term=' + encodeURIComponent(String(termId || 0)) +
      '&per_page=' + encodeURIComponent(ppp) +
      '&paged=' + encodeURIComponent(String(page)) +
      '&search=' + encodeURIComponent(q) +
      '&orderby=' + encodeURIComponent(orderby) +
      '&excerpt=' + encodeURIComponent(showExcerpt) +
      '&meta=' + encodeURIComponent(showMeta);

    fetch(url)
      .then(function (r) { return r.json(); })
      .then(function (data) {
        var html = (data && data.html) || '';
        if (!append) {
          if (html) {
            grid.innerHTML = html;
          } else {
            var p = document.createElement('p');
            p.style.color = 'var(--muted-foreground)';
            p.textContent = noResults;
            grid.innerHTML = '';
            grid.appendChild(p);
          }
        } else if (html) {
          grid.insertAdjacentHTML('beforeend', html);
        }

        wrap.setAttribute('data-current-page', String(page));
        wrap.setAttribute('data-current-term', String(termId || 0));
        wrap.setAttribute('data-current-sort', orderby);
        if (countEl && typeof data.found === 'number') {
          countEl.textContent = data.found + ' results';
        }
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

    var resetBtn = e.target.closest('[data-bcx-q-reset]');
    if (resetBtn) {
      var rWrap = resetBtn.closest('.bcx-query-wrap');
      if (!rWrap) return;
      var sInp = rWrap.querySelector('[data-bcx-q-search]');
      var sSel = rWrap.querySelector('[data-bcx-q-sort]');
      if (sInp) sInp.value = '';
      if (sSel) sSel.value = 'date_desc';
      rWrap.querySelectorAll('[data-bcx-filter-term]').forEach(function (b, idx) {
        b.className = idx === 0 ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
        b.setAttribute('aria-pressed', idx === 0 ? 'true' : 'false');
      });
      fetchGrid(rWrap, 0, 1, false);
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

  var timers = new WeakMap();
  document.addEventListener('input', function (e) {
    var inp = e.target.closest('[data-bcx-q-search]');
    if (!inp) return;
    var wrap = inp.closest('.bcx-query-wrap');
    if (!wrap) return;
    clearTimeout(timers.get(wrap));
    timers.set(wrap, setTimeout(function () {
      fetchGrid(wrap, wrap.getAttribute('data-current-term') || '0', 1, false);
    }, 260));
  });

  document.addEventListener('change', function (e) {
    var sel = e.target.closest('[data-bcx-q-sort]');
    if (!sel) return;
    var wrap = sel.closest('.bcx-query-wrap');
    if (wrap) fetchGrid(wrap, wrap.getAttribute('data-current-term') || '0', 1, false);
  });
})();
