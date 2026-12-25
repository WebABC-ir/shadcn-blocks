(function () {
  if (window.__bcxFormInit) return;
  window.__bcxFormInit = true;
  var activeControllers = new Set();
  window.addEventListener('pagehide', function () { activeControllers.forEach(function (c) { c.abort(); }); activeControllers.clear(); });

  function evaluateConditions(form) {
    var conditionals = form.querySelectorAll('[data-show-if-field]');
    if (!conditionals.length) return;
    var fd = new FormData(form);
    conditionals.forEach(function (box) {
      var target = box.getAttribute('data-show-if-field');
      var expected = box.getAttribute('data-show-if-value') || '';
      var op = box.getAttribute('data-show-if-op') || 'equals';
      var actual = String(fd.get(target) || '');
      var show = true;
      if (op === 'not_empty') show = actual.trim() !== '';
      else if (op === 'is_empty') show = actual.trim() === '';
      else if (op === 'not_equals') show = actual !== expected;
      else if (op === 'contains') show = expected !== '' && actual.toLowerCase().indexOf(expected.toLowerCase()) !== -1;
      else show = expected === '' ? actual.trim() !== '' : actual === expected;
      box.style.display = show ? '' : 'none';
      box.querySelectorAll('input,select,textarea').forEach(function (el) {
        el.disabled = !show;
      });
    });
  }

  document.querySelectorAll('.bcx-form').forEach(evaluateConditions);
  document.addEventListener('input', function (e) {
    var f = e.target.closest('.bcx-form');
    if (f) evaluateConditions(f);
  });
  document.addEventListener('change', function (e) {
    var f = e.target.closest('.bcx-form');
    if (f) evaluateConditions(f);
  });

  document.addEventListener('submit', function (e) {
    var form = e.target.closest('.bcx-form');
    if (!form) return;
    e.preventDefault();

    var statusEl = form.querySelector('[data-bcx-form-status]');
    var btn = form.querySelector('button[type="submit"]');
    var endpoint = form.getAttribute('data-endpoint');
    var nonce = form.getAttribute('data-nonce') || '';
    if (!endpoint) return;

    var fd = new FormData(form);
    var fields = {};
    var captchaToken = '';
    fd.forEach(function (val, key) {
      if (key === 'bcx_hp' || key === 'form_id') return;
      if (key === 'cf-turnstile-response' || key === 'h-captcha-response' || key === 'g-recaptcha-response') {
        captchaToken = String(val || '');
        return;
      }
      if (Object.prototype.hasOwnProperty.call(fields, key)) {
        fields[key] = Array.isArray(fields[key]) ? fields[key].concat(val) : [fields[key], val];
      } else {
        fields[key] = val;
      }
    });

    if (btn) btn.disabled = true;
    if (statusEl) {
      statusEl.hidden = false;
      statusEl.textContent = form.getAttribute('data-sending-label') || 'Sending...';
    }

    form.setAttribute('aria-busy', 'true');
    var ctrl = typeof AbortController === 'function' ? new AbortController() : null;
    if (ctrl) activeControllers.add(ctrl);
    fetch(endpoint, {
      method: 'POST',
      signal: ctrl ? ctrl.signal : undefined,
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
      body: JSON.stringify({
        form_id: form.getAttribute('data-form-id') || '',
        post_id: parseInt(form.getAttribute('data-post-id') || '0', 10) || 0,
        nonce: form.getAttribute('data-form-nonce') || '',
        honeypot: fd.get('bcx_hp') || '',
        captcha_token: captchaToken,
        fields: fields
      })
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        form.removeAttribute('aria-busy');
        if (btn) btn.disabled = false;
        if (res && res.success) {
          form.dispatchEvent(new CustomEvent('bcx:form:submitted', { bubbles: true, detail: { formId: form.getAttribute('data-form-id') || '', fields: fields } }));
          var redirect = form.getAttribute('data-redirect') || '';
          if (redirect) {
            window.location.href = redirect;
            return;
          }
          if (statusEl) {
            statusEl.textContent = res.message || form.getAttribute('data-success-msg') || 'Submitted successfully.';
          }
          form.reset();
          evaluateConditions(form);
        } else if (statusEl) {
          statusEl.textContent = (res && res.message) || 'Submission failed. Please try again.';
        }
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        if (statusEl) statusEl.textContent = 'Network error. Please try again.';
      })
      .finally(function () {
        if (ctrl) activeControllers.delete(ctrl);
        form.removeAttribute('aria-busy');
        if (btn) btn.disabled = false;
      });
  });
})();
