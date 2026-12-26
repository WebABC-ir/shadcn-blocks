(function () {
  if (window.__bcxCalendarInit) return;
  window.__bcxCalendarInit = true;

  var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];

  function renderMonth(cal, year, month) {
    cal.setAttribute('data-year', String(year));
    cal.setAttribute('data-month', String(month));
    var lbl = cal.querySelector('[data-bcx-cal-label]');
    if (lbl) lbl.textContent = months[month - 1] + ' ' + year;

    var weekStart = parseInt(cal.getAttribute('data-week-start') || '0', 10) === 1 ? 1 : 0;
    var today = cal.getAttribute('data-today') || '';
    var evMap = {};
    try { evMap = JSON.parse(cal.getAttribute('data-events') || '{}') || {}; } catch (_) {}

    var firstDow = new Date(year, month - 1, 1).getDay();
    var daysInM = new Date(year, month, 0).getDate();
    var offset = (firstDow - weekStart + 7) % 7;
    var daysEl = cal.querySelector('[data-bcx-cal-days]');
    if (!daysEl) return;

    var frag = document.createDocumentFragment();
    for (var i = 0; i < offset; i++) {
      var sp = document.createElement('span');
      sp.className = 'bcx-cal__empty';
      sp.setAttribute('aria-hidden', 'true');
      frag.appendChild(sp);
    }
    for (var d = 1; d <= daysInM; d++) {
      var iso = year + '-' + String(month).padStart(2, '0') + '-' + String(d).padStart(2, '0');
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'bcx-cal__day' + (iso === today ? ' is-today' : '') + (evMap[iso] ? ' has-event' : '');
      btn.setAttribute('data-date', iso);
      btn.setAttribute('aria-pressed', 'false');
      var num = document.createElement('span');
      num.textContent = String(d);
      btn.appendChild(num);
      if (evMap[iso]) {
        var dot = document.createElement('span');
        dot.className = 'bcx-cal__dot';
        dot.setAttribute('aria-hidden', 'true');
        btn.appendChild(dot);
      }
      frag.appendChild(btn);
    }
    daysEl.replaceChildren(frag);
  }

  document.addEventListener('click', function (e) {
    var nav = e.target.closest('[data-bcx-cal-prev],[data-bcx-cal-next]');
    if (nav) {
      var cal = nav.closest('[data-bcx-calendar="1"]');
      if (!cal) return;
      var y = parseInt(cal.getAttribute('data-year') || '2026', 10);
      var m = parseInt(cal.getAttribute('data-month') || '1', 10);
      if (nav.hasAttribute('data-bcx-cal-prev')) { m -= 1; if (m < 1) { m = 12; y -= 1; } }
      else { m += 1; if (m > 12) { m = 1; y += 1; } }
      renderMonth(cal, y, m);
      return;
    }

    var dayBtn = e.target.closest('.bcx-cal__day');
    if (dayBtn) {
      var c = dayBtn.closest('[data-bcx-calendar="1"]');
      if (!c) return;
      c.querySelectorAll('.bcx-cal__day[aria-pressed="true"]').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
      dayBtn.setAttribute('aria-pressed', 'true');
      var iso = dayBtn.getAttribute('data-date') || '';
      var evBox = c.querySelector('[data-bcx-cal-events]');
      if (!evBox) return;
      var evMap = {};
      try { evMap = JSON.parse(c.getAttribute('data-events') || '{}') || {}; } catch (_) {}
      var list = evMap[iso] || [];
      if (!list.length) {
        evBox.hidden = true;
        evBox.replaceChildren();
        return;
      }
      var nodes = list.map(function (ev) {
        var el = ev.url ? document.createElement('a') : document.createElement('span');
        el.className = 'bcx-cal__event-link';
        if (ev.url) el.href = ev.url;
        el.textContent = iso + ' — ' + (ev.title || '');
        return el;
      });
      evBox.replaceChildren.apply(evBox, nodes);
      evBox.hidden = false;
    }
  });
})();
