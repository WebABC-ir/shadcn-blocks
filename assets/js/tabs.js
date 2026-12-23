(function () {
  if (window.__bcxTabsInit) return;
  window.__bcxTabsInit = true;

  function activateTab(root, idx, focusTab) {
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
    var panels = Array.prototype.slice.call(root.querySelectorAll('[role="tabpanel"]'));
    if (!tabs.length) return;
    var safeIdx = ((idx % tabs.length) + tabs.length) % tabs.length;

    tabs.forEach(function (t, i) {
      var active = i === safeIdx;
      t.setAttribute('aria-selected', active ? 'true' : 'false');
      t.setAttribute('tabindex', active ? '0' : '-1');
      t.classList.toggle('is-active', active);
    });

    panels.forEach(function (p, i) {
      var active = i === safeIdx;
      p.hidden = !active;
      p.classList.toggle('is-active', active);
    });

    if (focusTab && tabs[safeIdx]) {
      tabs[safeIdx].focus();
    }

    var slug = tabs[safeIdx] && tabs[safeIdx].getAttribute('data-tab-slug');
    if (slug && root.getAttribute('data-sync-hash') === '1' && window.history && window.history.replaceState) {
      window.history.replaceState(null, '', '#' + encodeURIComponent(slug));
    }
  }

  document.querySelectorAll('.bcx-tabs').forEach(function (root) {
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
    if (root.getAttribute('data-sync-hash') === '1' && window.location.hash) {
      var targetSlug = decodeURIComponent(window.location.hash.slice(1));
      var matchIdx = tabs.findIndex(function (t) { return t.getAttribute('data-tab-slug') === targetSlug; });
      if (matchIdx >= 0) activateTab(root, matchIdx, false);
    }

    root.addEventListener('click', function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (!tab || !root.contains(tab)) return;
      var idx = tabs.indexOf(tab);
      if (idx >= 0) activateTab(root, idx, false);
    });

    root.addEventListener('keydown', function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (!tab || !root.contains(tab)) return;
      var idx = tabs.indexOf(tab);
      if (idx < 0) return;
      var isRtl = getComputedStyle(root).direction === 'rtl';
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        activateTab(root, isRtl ? idx - 1 : idx + 1, true);
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        activateTab(root, isRtl ? idx + 1 : idx - 1, true);
      } else if (e.key === 'Home') {
        e.preventDefault();
        activateTab(root, 0, true);
      } else if (e.key === 'End') {
        e.preventDefault();
        activateTab(root, tabs.length - 1, true);
      }
    });
  });
})();
