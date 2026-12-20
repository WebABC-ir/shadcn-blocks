(function () {
  if (window.__bcxCmdSearchInit) return;
  window.__bcxCmdSearchInit = true;

  function renderResults(listEl, items) {
    if (!items.length) {
      var empty = document.createElement('div');
      empty.style.cssText = 'padding:1rem;font-size:0.875rem;color:var(--muted-foreground);';
      empty.textContent = 'No results found.';
      listEl.replaceChildren(empty);
      return;
    }
    var nodes = items.map(function (it) {
      var a = document.createElement('a');
      var href = '#';
      if (it.url) {
        try {
          var parsed = new URL(it.url, window.location.origin);
          if (parsed.protocol === 'https:' || parsed.protocol === 'http:') {
            href = parsed.href;
          }
        } catch (_) {}
      }
      a.href = href;
      a.textContent = it.title || it.url || '';
      a.style.cssText = 'display:block;padding:0.55rem 0.75rem;border-radius:calc(var(--bcx-radius) - 2px);text-decoration:none;color:var(--foreground);font-size:0.875rem;';
      return a;
    });
    listEl.replaceChildren.apply(listEl, nodes);
  }

  function wireSearch(root) {
    var input = root.querySelector('[data-bcx-search-input]');
    var listEl = root.querySelector('[data-bcx-search-results]');
    var endpoint = root.getAttribute('data-search-endpoint');
    if (!input || !listEl || !endpoint) return;
    var timer = null;

    input.addEventListener('input', function () {
      clearTimeout(timer);
      var q = input.value.trim();
      if (q.length < 2) {
        listEl.innerHTML = '';
        return;
      }
      timer = setTimeout(function () {
        fetch(endpoint + '?search=' + encodeURIComponent(q) + '&per_page=8')
          .then(function (r) { return r.json(); })
          .then(function (data) { renderResults(listEl, Array.isArray(data) ? data : []); })
          .catch(function () { listEl.innerHTML = ''; });
      }, 220);
    });
  }

  document.querySelectorAll('[data-bcx-command-search]').forEach(function (wrap) {
    wireSearch(wrap);
    var dlg = wrap.querySelector('dialog');
    var trigger = wrap.querySelector('[data-bcx-cmdk-open]');
    if (trigger && dlg) {
      trigger.addEventListener('click', function () {
        if (typeof dlg.showModal === 'function') dlg.showModal();
        var inp = dlg.querySelector('[data-bcx-search-input]');
        if (inp) inp.focus();
      });
      dlg.addEventListener('click', function (e) {
        if (e.target === dlg) dlg.close();
      });
    }
  });

  document.addEventListener('keydown', function (e) {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      var dlg = document.querySelector('[data-bcx-command-search] dialog');
      if (dlg) {
        e.preventDefault();
        if (typeof dlg.showModal === 'function') dlg.showModal();
        var inp = dlg.querySelector('[data-bcx-search-input]');
        if (inp) inp.focus();
      }
    }
  });
})();
