(function () {
  if (window.__bcxDataTableInit) return;
  window.__bcxDataTableInit = true;

  document.querySelectorAll('.bcx-data-table').forEach(function (wrap) {
    var search = wrap.querySelector('[data-bcx-dt-search]');
    var tbody = wrap.querySelector('tbody');
    if (!tbody) return;
    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));

    if (search) {
      search.addEventListener('input', function () {
        var q = search.value.toLowerCase().trim();
        rows.forEach(function (tr) {
          tr.style.display = (!q || tr.textContent.toLowerCase().indexOf(q) !== -1) ? '' : 'none';
        });
      });
    }

    var sortBtns = Array.prototype.slice.call(wrap.querySelectorAll('[data-bcx-dt-sort]'));
    sortBtns.forEach(function (btn, colIdx) {
      var dir = 1;
      btn.addEventListener('click', function () {
        dir = -dir;
        sortBtns.forEach(function (other) {
          var th = other.closest('th');
          if (th) th.setAttribute('aria-sort', other === btn ? (dir === 1 ? 'ascending' : 'descending') : 'none');
        });
        rows.sort(function (a, b) {
          var av = (a.children[colIdx] ? a.children[colIdx].textContent : '').trim();
          var bv = (b.children[colIdx] ? b.children[colIdx].textContent : '').trim();
          var an = parseFloat(av.replace(/[^0-9.\-]/g, ''));
          var bn = parseFloat(bv.replace(/[^0-9.\-]/g, ''));
          if (!isNaN(an) && !isNaN(bn) && av.match(/^\s*[$€£]?-?\d/)) {
            return (an - bn) * dir;
          }
          return av.localeCompare(bv) * dir;
        });
        rows.forEach(function (tr) { tbody.appendChild(tr); });
      });
    });
  });
})();
