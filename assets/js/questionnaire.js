(function () {
  if (window.__bcxQuestInit) return;
  window.__bcxQuestInit = true;

  function syncStep(form, index) {
    var steps = Array.prototype.slice.call(form.querySelectorAll('[data-bcx-quest-step]'));
    var total = steps.length;
    if (!total) return;
    index = Math.max(0, Math.min(total - 1, index));
    form.setAttribute('data-current', String(index));

    steps.forEach(function (st, i) { st.hidden = i !== index; });
    var cur = steps[index];
    var skippable = cur && cur.getAttribute('data-skippable') === '1';

    var prev = form.querySelector('[data-bcx-quest-prev]');
    var next = form.querySelector('[data-bcx-quest-next]');
    var skip = form.querySelector('[data-bcx-quest-skip]');
    var submit = form.querySelector('[data-bcx-quest-submit]');
    var counter = form.querySelector('[data-bcx-quest-counter]');
    var bar = form.querySelector('[data-bcx-quest-bar]');

    if (prev) prev.hidden = index === 0;
    if (next) next.hidden = index === total - 1;
    if (submit) submit.hidden = index !== total - 1;
    if (skip) skip.hidden = !skippable || index === total - 1;
    if (counter) counter.textContent = 'Question ' + (index + 1) + ' of ' + total;
    if (bar) {
      bar.setAttribute('aria-valuenow', String(index + 1));
      var fill = bar.querySelector('.bcx-quest__fill');
      if (fill) fill.style.inlineSize = (((index + 1) / total) * 100).toFixed(2) + '%';
    }
  }

  function hasAnswer(step) {
    if (step.getAttribute('data-skippable') === '1') return true;
    var type = step.getAttribute('data-type');
    if (type === 'text') {
      var inp = step.querySelector('input,textarea');
      return inp && inp.value.trim() !== '';
    }
    return !!step.querySelector('input:checked');
  }

  document.querySelectorAll('[data-bcx-quest]').forEach(function (f) { syncStep(f, 0); });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-quest-prev],[data-bcx-quest-next],[data-bcx-quest-skip]');
    if (!btn) return;
    var form = btn.closest('[data-bcx-quest]');
    if (!form) return;
    var curIdx = parseInt(form.getAttribute('data-current') || '0', 10) || 0;
    var steps = form.querySelectorAll('[data-bcx-quest-step]');
    var curStep = steps[curIdx];
    var err = curStep && curStep.querySelector('[data-bcx-quest-error]');

    if (btn.hasAttribute('data-bcx-quest-prev')) {
      if (err) err.hidden = true;
      syncStep(form, curIdx - 1);
      return;
    }
    if (btn.hasAttribute('data-bcx-quest-skip')) {
      if (err) err.hidden = true;
      syncStep(form, curIdx + 1);
      return;
    }
    if (curStep && !hasAnswer(curStep)) {
      if (err) {
        err.textContent = 'Please select or enter an answer to continue.';
        err.hidden = false;
      }
      return;
    }
    if (err) err.hidden = true;
    syncStep(form, curIdx + 1);
  });

  document.addEventListener('submit', function (e) {
    var form = e.target.closest('[data-bcx-quest]');
    if (!form) return;
    e.preventDefault();
    var curIdx = parseInt(form.getAttribute('data-current') || '0', 10) || 0;
    var curStep = form.querySelectorAll('[data-bcx-quest-step]')[curIdx];
    if (curStep && !hasAnswer(curStep)) {
      var err = curStep.querySelector('[data-bcx-quest-error]');
      if (err) {
        err.textContent = 'Please answer this question before submitting.';
        err.hidden = false;
      }
      return;
    }
    var statusEl = form.querySelector('[data-bcx-quest-status]');
    var submitBtn = form.querySelector('[data-bcx-quest-submit]');
    var spinner = form.querySelector('[data-bcx-quest-spinner]');
    var endpoint = form.getAttribute('data-endpoint');
    if (!endpoint) return;

    var fd = new FormData(form);
    var fields = {};
    fd.forEach(function (val, key) {
      if (key === 'bcx_hp') return;
      var k = key.replace(/\[\]$/, '');
      if (Object.prototype.hasOwnProperty.call(fields, k)) {
        fields[k] = Array.isArray(fields[k]) ? fields[k].concat(val) : [fields[k], val];
      } else {
        fields[k] = val;
      }
    });

    if (submitBtn) submitBtn.disabled = true;
    if (spinner) spinner.hidden = false;
    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': form.getAttribute('data-nonce') || '' },
      body: JSON.stringify({
        form_id: form.getAttribute('data-form-id') || '',
        post_id: parseInt(form.getAttribute('data-post-id') || '0', 10) || 0,
        nonce: form.getAttribute('data-form-nonce') || '',
        honeypot: fd.get('bcx_hp') || '',
        fields: fields
      })
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.textContent = (res && res.success) ? (res.message || form.getAttribute('data-success-msg')) : ((res && res.message) || 'Could not submit responses.');
        }
        if (res && res.success) {
          form.reset();
          syncStep(form, 0);
        }
      })
      .catch(function () {
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.textContent = 'Network error. Please try again.';
        }
      })
      .finally(function () {
        if (submitBtn) submitBtn.disabled = false;
        if (spinner) spinner.hidden = true;
      });
  });
})();
