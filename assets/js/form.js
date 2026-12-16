(function () {
  if (window.__bcxFormInit) return;
  window.__bcxFormInit = true;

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
    fd.forEach(function (val, key) {
      if (key === 'bcx_hp' || key === 'form_id') return;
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

    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
      body: JSON.stringify({
        form_id: form.getAttribute('data-form-id') || '',
        nonce: form.getAttribute('data-form-nonce') || '',
        honeypot: fd.get('bcx_hp') || '',
        fields: fields
      })
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (btn) btn.disabled = false;
        if (res && res.success) {
          var redirect = form.getAttribute('data-redirect') || '';
          if (redirect) {
            window.location.href = redirect;
            return;
          }
          if (statusEl) {
            statusEl.textContent = res.message || form.getAttribute('data-success-msg') || 'Submitted successfully.';
          }
          form.reset();
        } else if (statusEl) {
          statusEl.textContent = (res && res.message) || 'Submission failed. Please try again.';
        }
      })
      .catch(function () {
        if (btn) btn.disabled = false;
        if (statusEl) statusEl.textContent = 'Network error. Please try again.';
      });
  });
})();
