(function () {
  if (window.__bcxCmdSearchInit) return;
  window.__bcxCmdSearchInit = true;

  var lastTrigger = null;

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
      a.setAttribute('role', 'option');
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

    listEl.setAttribute('role', 'listbox');
    listEl.setAttribute('aria-live', 'polite');

    var timer = null;
    var controller = null;
    window.addEventListener('pagehide', function () {
      clearTimeout(timer);
      if (controller) {
        controller.abort();
        controller = null;
      }
    });

    input.addEventListener('input', function () {
      clearTimeout(timer);
      if (controller) {
        controller.abort();
        controller = null;
      }
      var q = input.value.trim();
      if (q.length < 2) {
        listEl.replaceChildren();
        return;
      }
      timer = setTimeout(function () {
        controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
        var opts = controller ? { signal: controller.signal } : {};
        listEl.setAttribute('aria-busy', 'true');
        listEl.innerHTML = '<div style="padding:0.75rem;display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;color:var(--muted-foreground);"><span class="bcx-spinner" aria-hidden="true"></span><span>Searching...</span></div>';
        fetch(endpoint + '?search=' + encodeURIComponent(q) + '&per_page=8', opts)
          .then(function (r) { return r.json(); })
          .then(function (data) { renderResults(listEl, Array.isArray(data) ? data : []); })
          .catch(function (err) {
            if (err && err.name === 'AbortError') return;
            listEl.replaceChildren();
          })
          .finally(function () { listEl.removeAttribute('aria-busy'); });
      }, 220);
    });

    root.addEventListener('keydown', function (e) {
      if (e.isComposing || e.keyCode === 229) return;
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      var links = Array.prototype.slice.call(listEl.querySelectorAll('a[href]'));
      if (!links.length) return;
      e.preventDefault();
      var idx = links.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') {
        links[(idx + 1) % links.length].focus();
      } else {
        links[idx <= 0 ? links.length - 1 : idx - 1].focus();
      }
    });
  }

  function openDialog(dlg, trigger) {
    lastTrigger = trigger || document.activeElement;
    if (typeof dlg.showModal === 'function' && !dlg.open) dlg.showModal();
    var inp = dlg.querySelector('[data-bcx-search-input]');
    if (inp) inp.focus();
  }

  document.querySelectorAll('[data-bcx-command-search]').forEach(function (wrap) {
    wireSearch(wrap);
    var dlg = wrap.querySelector('dialog');
    var trigger = wrap.querySelector('[data-bcx-cmdk-open]');
    if (trigger && dlg) {
      trigger.addEventListener('click', function () { openDialog(dlg, trigger); });
      dlg.addEventListener('click', function (e) {
        if (e.target === dlg) dlg.close();
      });
      dlg.addEventListener('close', function () {
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
          lastTrigger.focus();
          lastTrigger = null;
        }
      });
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.isComposing || e.keyCode === 229) return;
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      var dlg = document.querySelector('[data-bcx-command-search] dialog');
      if (dlg) {
        e.preventDefault();
        openDialog(dlg, document.activeElement);
      }
    }
  });
})();
