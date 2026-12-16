(function () {
  if (window.__bcxRegisterFormInit) return;
  window.__bcxRegisterFormInit = true;

  document.addEventListener('submit', function (e) {
    var form = e.target.closest('.bcx-register-form');
    if (!form) return;
    e.preventDefault();

    var status = form.querySelector('[data-bcx-reg-status]');
    var btn = form.querySelector('button[type="submit"]');
    var endpoint = form.getAttribute('data-endpoint');
    var fd = new FormData(form);
    if (!endpoint) return;

    if (btn) btn.disabled = true;
    if (status) {
      status.hidden = false;
      status.textContent = 'Creating account...';
    }

    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': form.getAttribute('data-nonce') || '' },
      body: JSON.stringify({
        reg_nonce: form.getAttribute('data-reg-nonce') || '',
        honeypot: fd.get('bcx_hp') || '',
        username: fd.get('username') || '',
        email: fd.get('email') || '',
        first_name: fd.get('first_name') || '',
        last_name: fd.get('last_name') || '',
        password: fd.get('password') || '',
        auto_login: form.getAttribute('data-auto-login') === '1'
      })
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (btn) btn.disabled = false;
        if (res && res.success) {
          var redir = form.getAttribute('data-redirect') || '';
          if (redir) {
            window.location.href = redir;
            return;
          }
          if (status) status.textContent = res.message || 'Account created.';
          form.reset();
        } else if (status) {
          status.textContent = (res && res.message) || 'Registration failed.';
        }
      })
      .catch(function () {
        if (btn) btn.disabled = false;
        if (status) status.textContent = 'Network error. Please try again.';
      });
  });
})();
