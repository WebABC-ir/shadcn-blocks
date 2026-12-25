(function () {
  if (window.__bcxQueryGridInit) return;
  window.__bcxQueryGridInit = true;

  var prefetchCache = new Map();

  function buildUrl(wrap, termId, page) {
    var endpoint = wrap.getAttribute('data-endpoint');
    if (!endpoint) return '';
    var pt = wrap.getAttribute('data-post-type') || 'post';
    var tax = wrap.getAttribute('data-taxonomy') || 'category';
    var ppp = wrap.getAttribute('data-per-page') || '6';
    var showExcerpt = wrap.getAttribute('data-show-excerpt') || '1';
    var showMeta = wrap.getAttribute('data-show-meta') || '1';
    var searchEl = wrap.querySelector('[data-bcx-q-search]');
    var sortEl = wrap.querySelector('[data-bcx-q-sort]');
    var minEl = wrap.querySelector('[data-bcx-q-min-price]');
    var maxEl = wrap.querySelector('[data-bcx-q-max-price]');
    var stockEl = wrap.querySelector('[data-bcx-q-in-stock]');
    var tax2El = wrap.querySelector('[data-bcx-q-tax2]');
    var q = searchEl ? searchEl.value.trim() : '';
    var orderby = sortEl ? sortEl.value : (wrap.getAttribute('data-current-sort') || 'date_desc');
    var minP = minEl ? minEl.value.trim() : '';
    var maxP = maxEl ? maxEl.value.trim() : '';
    var inStock = stockEl && stockEl.checked ? '1' : '';
    var tax2 = wrap.getAttribute('data-tax2') || '';
    var term2 = tax2El ? tax2El.value : (wrap.getAttribute('data-current-term2') || '0');

    return endpoint +
      '?post_type=' + encodeURIComponent(pt) +
      '&taxonomy=' + encodeURIComponent(tax) +
      '&term=' + encodeURIComponent(String(termId || 0)) +
      (tax2 ? '&tax2=' + encodeURIComponent(tax2) + '&term2=' + encodeURIComponent(String(term2 || 0)) : '') +
      '&per_page=' + encodeURIComponent(ppp) +
      '&paged=' + encodeURIComponent(String(page)) +
      '&search=' + encodeURIComponent(q) +
      '&orderby=' + encodeURIComponent(orderby) +
      '&excerpt=' + encodeURIComponent(showExcerpt) +
      '&meta=' + encodeURIComponent(showMeta) +
      (minP !== '' ? '&min_price=' + encodeURIComponent(minP) : '') +
      (maxP !== '' ? '&max_price=' + encodeURIComponent(maxP) : '') +
      (inStock ? '&in_stock=1' : '') +
      (wrap.getAttribute('data-card-key') ? '&card_key=' + encodeURIComponent(wrap.getAttribute('data-card-key')) : '');
  }

  function renderChips(wrap) {
    var chipsBox = wrap.querySelector('[data-bcx-q-chips]');
    if (!chipsBox) return;
    var chips = [];
    var searchEl = wrap.querySelector('[data-bcx-q-search]');
    var minEl = wrap.querySelector('[data-bcx-q-min-price]');
    var maxEl = wrap.querySelector('[data-bcx-q-max-price]');
    var stockEl = wrap.querySelector('[data-bcx-q-in-stock]');
    var activePill = wrap.querySelector('[data-bcx-filter-term][aria-pressed="true"]');
    if (activePill && activePill.getAttribute('data-bcx-filter-term') !== '0') {
      chips.push({ key: 'term', label: activePill.textContent.trim() });
    }
    if (searchEl && searchEl.value.trim()) chips.push({ key: 'q', label: '"' + searchEl.value.trim() + '"' });
    if (minEl && minEl.value.trim()) chips.push({ key: 'min', label: 'Min: ' + minEl.value.trim() });
    if (maxEl && maxEl.value.trim()) chips.push({ key: 'max', label: 'Max: ' + maxEl.value.trim() });
    if (stockEl && stockEl.checked) chips.push({ key: 'stock', label: 'In stock' });
    chipsBox.innerHTML = '';
    chipsBox.style.display = chips.length ? 'flex' : 'none';
    chips.forEach(function (c) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'bcx-badge bcx-badge--secondary';
      b.setAttribute('data-bcx-q-chip', c.key);
      b.style.cursor = 'pointer';
      b.textContent = c.label + ' ×';
      chipsBox.appendChild(b);
    });
  }

  function syncUrlState(wrap, termId) {
    renderChips(wrap);
    if (!window.history || typeof window.history.replaceState !== 'function' || typeof URL === 'undefined') return;
    try {
      var u = new URL(window.location.href);
      var searchEl = wrap.querySelector('[data-bcx-q-search]');
      var sortEl = wrap.querySelector('[data-bcx-q-sort]');
      var minEl = wrap.querySelector('[data-bcx-q-min-price]');
      var maxEl = wrap.querySelector('[data-bcx-q-max-price]');
      var stockEl = wrap.querySelector('[data-bcx-q-in-stock]');
      var q = searchEl ? searchEl.value.trim() : '';
      var sort = sortEl ? sortEl.value : (wrap.getAttribute('data-current-sort') || 'date_desc');
      var minP = minEl ? minEl.value.trim() : '';
      var maxP = maxEl ? maxEl.value.trim() : '';
      var inStock = stockEl && stockEl.checked;
      var t = String(termId || 0);

      if (t && t !== '0') u.searchParams.set('bcx_term', t); else u.searchParams.delete('bcx_term');
      if (q) u.searchParams.set('bcx_q', q); else u.searchParams.delete('bcx_q');
      if (sort && sort !== 'date_desc') u.searchParams.set('bcx_sort', sort); else u.searchParams.delete('bcx_sort');
      if (minP !== '') u.searchParams.set('bcx_min', minP); else u.searchParams.delete('bcx_min');
      if (maxP !== '') u.searchParams.set('bcx_max', maxP); else u.searchParams.delete('bcx_max');
      if (inStock) u.searchParams.set('bcx_stock', '1'); else u.searchParams.delete('bcx_stock');

      window.history.replaceState(null, '', u.pathname + u.search + u.hash);
    } catch (err) {}
  }

  function prefetchNextPage(target) {
    var more = target && target.closest ? target.closest('[data-bcx-load-more]') : null;
    if (!more) return;
    var wrap = more.closest('.bcx-query-wrap');
    if (!wrap) return;
    var curPage = parseInt(wrap.getAttribute('data-current-page') || '1', 10);
    var curTerm = wrap.getAttribute('data-current-term') || '0';
    var url = buildUrl(wrap, curTerm, curPage + 1);
    if (!url || prefetchCache.has(url)) return;
    if (prefetchCache.size > 12) prefetchCache.clear();
    prefetchCache.set(url, fetch(url).then(function (r) { return r.json(); }).catch(function () {
      prefetchCache.delete(url);
      return null;
    }));
  }

  var controllers = new WeakMap();
  var activeControllers = new Set();
  window.addEventListener('pagehide', function () { activeControllers.forEach(function (c) { c.abort(); }); activeControllers.clear(); });

  function fetchGrid(wrap, termId, page, append, skipUrlSync) {
    var grid = wrap.querySelector('.bcx-query-grid');
    var url = buildUrl(wrap, termId, page);
    if (!grid || !url) return;

    var prev = controllers.get(wrap);
    if (prev) prev.abort();
    var ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
    if (ctrl) { controllers.set(wrap, ctrl); activeControllers.add(ctrl); }

    var noResults = wrap.getAttribute('data-no-results') || 'No matching posts found.';
    var sortEl = wrap.querySelector('[data-bcx-q-sort]');
    var countEl = wrap.querySelector('[data-bcx-q-count]');
    var loadBtn = wrap.querySelector('[data-bcx-load-more]');
    var orderby = sortEl ? sortEl.value : (wrap.getAttribute('data-current-sort') || 'date_desc');

    grid.setAttribute('aria-busy', 'true');
    var reqPromise = prefetchCache.has(url)
      ? prefetchCache.get(url)
      : fetch(url, ctrl ? { signal: ctrl.signal } : undefined).then(function (r) { return r.json(); });
    prefetchCache.delete(url);
    reqPromise.finally(function () { grid.removeAttribute('aria-busy'); });

    reqPromise.then(function (data) {
      if (!data) return;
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
        if (!skipUrlSync) syncUrlState(wrap, termId);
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
    }).catch(function (err) {
      if (err && err.name === 'AbortError') return;
    });
  }

  document.addEventListener('pointerenter', function (e) { prefetchNextPage(e.target); }, true);
  document.addEventListener('focusin', function (e) { prefetchNextPage(e.target); }, true);

  document.addEventListener('click', function (e) {
    var pill = e.target.closest('[data-bcx-filter-term]');
    if (pill) {
      var wrap = pill.closest('.bcx-query-wrap');
      if (!wrap) return;
      prefetchCache.clear();
      wrap.querySelectorAll('[data-bcx-filter-term]').forEach(function (b) {
        b.className = b === pill ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
        b.setAttribute('aria-pressed', b === pill ? 'true' : 'false');
      });
      fetchGrid(wrap, pill.getAttribute('data-bcx-filter-term'), 1, false);
      return;
    }

    var chipBtn = e.target.closest('[data-bcx-q-chip]');
    if (chipBtn) {
      var cWrap = chipBtn.closest('.bcx-query-wrap');
      if (!cWrap) return;
      var key = chipBtn.getAttribute('data-bcx-q-chip');
      var nextTerm = cWrap.getAttribute('data-current-term') || '0';
      if (key === 'term') {
        nextTerm = '0';
        cWrap.querySelectorAll('[data-bcx-filter-term]').forEach(function (b, idx) {
          b.className = idx === 0 ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
          b.setAttribute('aria-pressed', idx === 0 ? 'true' : 'false');
        });
      } else if (key === 'q') {
        var qEl = cWrap.querySelector('[data-bcx-q-search]'); if (qEl) qEl.value = '';
      } else if (key === 'min') {
        var mnEl = cWrap.querySelector('[data-bcx-q-min-price]'); if (mnEl) mnEl.value = '';
      } else if (key === 'max') {
        var mxEl = cWrap.querySelector('[data-bcx-q-max-price]'); if (mxEl) mxEl.value = '';
      } else if (key === 'stock') {
        var stEl = cWrap.querySelector('[data-bcx-q-in-stock]'); if (stEl) stEl.checked = false;
      }
      prefetchCache.clear();
      fetchGrid(cWrap, nextTerm, 1, false);
      return;
    }

    var resetBtn = e.target.closest('[data-bcx-q-reset]');
    if (resetBtn) {
      var rWrap = resetBtn.closest('.bcx-query-wrap');
      if (!rWrap) return;
      prefetchCache.clear();
      var sInp = rWrap.querySelector('[data-bcx-q-search]');
      var sSel = rWrap.querySelector('[data-bcx-q-sort]');
      var rMin = rWrap.querySelector('[data-bcx-q-min-price]');
      var rMax = rWrap.querySelector('[data-bcx-q-max-price]');
      var rStk = rWrap.querySelector('[data-bcx-q-in-stock]');
      var rTax2 = rWrap.querySelector('[data-bcx-q-tax2]');
      if (sInp) sInp.value = '';
      if (sSel) sSel.value = 'date_desc';
      if (rMin) rMin.value = '';
      if (rMax) rMax.value = '';
      if (rStk) rStk.checked = false;
      if (rTax2) rTax2.value = '0';
      rWrap.setAttribute('data-current-term2', '0');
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
    var inp = e.target.closest('[data-bcx-q-search], [data-bcx-q-min-price], [data-bcx-q-max-price]');
    if (!inp) return;
    var wrap = inp.closest('.bcx-query-wrap');
    if (!wrap) return;
    clearTimeout(timers.get(wrap));
    timers.set(wrap, setTimeout(function () {
      prefetchCache.clear();
      fetchGrid(wrap, wrap.getAttribute('data-current-term') || '0', 1, false);
    }, 260));
  });

  document.addEventListener('change', function (e) {
    var sel = e.target.closest('[data-bcx-q-sort], [data-bcx-q-in-stock], [data-bcx-q-tax2]');
    if (!sel) return;
    var wrap = sel.closest('.bcx-query-wrap');
    if (wrap) {
      prefetchCache.clear();
      fetchGrid(wrap, wrap.getAttribute('data-current-term') || '0', 1, false);
    }
  });

  // Hydrate initial filter state from URL query parameters (?bcx_term=&bcx_q=&bcx_sort=&bcx_min=&bcx_max=&bcx_stock=)
  if (typeof URLSearchParams !== 'undefined' && window.location.search) {
    var params = new URLSearchParams(window.location.search);
    var initTerm = params.get('bcx_term');
    var initQ = params.get('bcx_q');
    var initSort = params.get('bcx_sort');
    var initMin = params.get('bcx_min');
    var initMax = params.get('bcx_max');
    var initStock = params.get('bcx_stock');
    if (initTerm || initQ || initSort || initMin || initMax || initStock) {
      var firstWrap = document.querySelector('.bcx-query-wrap');
      if (firstWrap) {
        if (initQ) { var searchInp = firstWrap.querySelector('[data-bcx-q-search]'); if (searchInp) searchInp.value = initQ; }
        if (initSort) { var sortSel = firstWrap.querySelector('[data-bcx-q-sort]'); if (sortSel) sortSel.value = initSort; }
        if (initMin) { var minInp = firstWrap.querySelector('[data-bcx-q-min-price]'); if (minInp) minInp.value = initMin; }
        if (initMax) { var maxInp = firstWrap.querySelector('[data-bcx-q-max-price]'); if (maxInp) maxInp.value = initMax; }
        if (initStock === '1') { var stockInp = firstWrap.querySelector('[data-bcx-q-in-stock]'); if (stockInp) stockInp.checked = true; }
        if (initTerm) {
          firstWrap.querySelectorAll('[data-bcx-filter-term]').forEach(function (b) {
            var match = b.getAttribute('data-bcx-filter-term') === initTerm;
            b.className = match ? 'bcx-btn bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm';
            b.setAttribute('aria-pressed', match ? 'true' : 'false');
          });
        }
        renderChips(firstWrap);
        fetchGrid(firstWrap, initTerm || '0', 1, false, true);
      }
    }
  }
})();
