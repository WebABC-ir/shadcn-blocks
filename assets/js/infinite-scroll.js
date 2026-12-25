(function () {
  if (window.__bcxInfiniteScrollInit || typeof IntersectionObserver === 'undefined') return;
  window.__bcxInfiniteScrollInit = true;

  var cfg = window.shadcnInfiniteScroll || {};

  function findPagination() {
    return document.querySelector('.woocommerce-pagination, .wp-block-query-pagination, nav.pagination, .nav-links');
  }

  function findNextLink(pager) {
    if (!pager) return null;
    return pager.querySelector('a.next, a.next.page-numbers, .wp-block-query-pagination-next, a[rel="next"]');
  }

  function findContainer() {
    return document.querySelector('.woocommerce ul.products, .wp-block-post-template, main .posts-grid, main ul.products');
  }

  var pager = findPagination();
  var nextLink = findNextLink(pager);
  var container = findContainer();
  if (!pager || !nextLink || !container) return;

  var loading = false;
  var activeCtrl = null;
  var nextUrl = nextLink.getAttribute('href') || '';
  if (!nextUrl) return;

  var sentinel = document.createElement('div');
  sentinel.className = 'bcx-infinite-sentinel';
  sentinel.setAttribute('aria-live', 'polite');
  sentinel.style.cssText = 'text-align:center;padding:1.25rem 0;font-size:0.875rem;color:var(--muted-foreground,oklch(0.556 0 0));';
  pager.parentNode.insertBefore(sentinel, pager);

  // Keep native pagination hidden only while JS observer runs successfully.
  pager.style.display = 'none';

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting || loading || !nextUrl) return;
      loading = true;
      container.setAttribute('aria-busy', 'true');
      sentinel.textContent = cfg.loading || 'Loading more...';
      if (activeCtrl) activeCtrl.abort();
      activeCtrl = typeof AbortController === 'function' ? new AbortController() : null;

      fetch(nextUrl, { credentials: 'same-origin', signal: activeCtrl ? activeCtrl.signal : undefined })
        .then(function (res) {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.text();
        })
        .then(function (html) {
          var doc = new DOMParser().parseFromString(html, 'text/html');
          var newContainer = doc.querySelector('.woocommerce ul.products, .wp-block-post-template, main .posts-grid, main ul.products');
          if (newContainer) {
            Array.prototype.slice.call(newContainer.children).forEach(function (child) {
              container.appendChild(document.importNode(child, true));
            });
          }

          var newPager = doc.querySelector('.woocommerce-pagination, .wp-block-query-pagination, nav.pagination, .nav-links');
          var newNext = findNextLink(newPager);
          if (newNext && newNext.getAttribute('href')) {
            nextUrl = newNext.getAttribute('href');
            sentinel.textContent = '';
            document.dispatchEvent(new CustomEvent('bcx:archive-appended', { detail: { url: nextUrl } }));
          } else {
            nextUrl = '';
            observer.disconnect();
            sentinel.textContent = cfg.done || '';
          }
        })
        .catch(function () {
          observer.disconnect();
          sentinel.textContent = '';
          pager.style.display = '';
        })
        .finally(function () {
          loading = false;
          container.removeAttribute('aria-busy');
        });
    });
  }, { rootMargin: '250px 0px' });
  window.addEventListener('pagehide', function () { if (activeCtrl) activeCtrl.abort(); });

  observer.observe(sentinel);
})();
