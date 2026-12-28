<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<script>
	(function() {
		var root = document.getElementById('bcx-admin-root');
		var restBase = <?php echo wp_json_encode( $rest_base ); ?>;
		var nonce = <?php echo wp_json_encode( $nonce ); ?>;
		var notice = document.getElementById('bcx-toast-bar');
		var activeStyle = <?php echo wp_json_encode( $active_style ); ?>;

		function notify(msg) {
			notice.querySelector('p').textContent = msg;
			notice.style.display = 'block';
			setTimeout(function() { notice.style.display = 'none'; }, 3500);
		}

		function api(path, method, body) {
			return fetch(restBase + path, {
				method: method || 'GET',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
				body: body ? JSON.stringify(body) : undefined
			}).then(function(r) { return r.json(); });
		}

		function syncSubmenuHighlight(tabKey) {
			var menu = document.getElementById('toplevel_page_shadcn-blocks');
			if (!menu) return;
			var targetHref = tabKey === 'blocks' ? 'admin.php?page=shadcn-blocks' : 'admin.php?page=shadcn-blocks&tab=' + tabKey;
			menu.querySelectorAll('.wp-submenu li').forEach(function(li) {
				var a = li.querySelector('a');
				if (!a) return;
				var href = a.getAttribute('href') || '';
				var isMatch = (tabKey === 'blocks')
					? (href === 'admin.php?page=shadcn-blocks' || href === 'shadcn-blocks')
					: (href.indexOf('tab=' + tabKey) !== -1 || href === targetHref);
				li.classList.toggle('current', isMatch);
				a.classList.toggle('current', isMatch);
				if (isMatch) a.setAttribute('aria-current', 'page');
				else a.removeAttribute('aria-current');
			});
		}
		syncSubmenuHighlight(<?php echo wp_json_encode( $active_tab ); ?>);

		root.querySelectorAll('.bcx-admin__tab').forEach(function(tab) {
			tab.addEventListener('click', function() {
				root.querySelectorAll('.bcx-admin__tab').forEach(function(t) { t.setAttribute('aria-selected', 'false'); });
				root.querySelectorAll('.bcx-admin__panel').forEach(function(p) { p.classList.remove('is-active'); });
				tab.setAttribute('aria-selected', 'true');
				var panel = root.querySelector('[data-panel="' + tab.dataset.tab + '"]');
				if (panel) panel.classList.add('is-active');
				syncSubmenuHighlight(tab.dataset.tab);
				if (window.history && window.history.replaceState) {
					var url = new URL(window.location.href);
					if (tab.dataset.tab === 'blocks') { url.searchParams.delete('tab'); }
					else { url.searchParams.set('tab', tab.dataset.tab); }
					window.history.replaceState({}, '', url.toString());
				}
			});
		});

		var searchInput = document.getElementById('bcx-block-search');
		var activeCat = 'all';
		var activeCatLabel = 'All';
		var bulkEnableBtn = root.querySelector('[data-bulk-blocks="1"]');
		var bulkDisableBtn = root.querySelector('[data-bulk-blocks="0"]');
		function syncBulkLabels() {
			if (bulkEnableBtn) bulkEnableBtn.textContent = activeCat === 'all' ? 'Enable All' : ('Enable ' + activeCatLabel);
			if (bulkDisableBtn) bulkDisableBtn.textContent = activeCat === 'all' ? 'Disable All' : ('Disable ' + activeCatLabel);
		}
		function applyBlockFilters() {
			var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
			root.querySelectorAll('[data-block-card]').forEach(function(card) {
				var matchQ = !q || card.dataset.blockCard.indexOf(q) !== -1;
				var matchC = activeCat === 'all' || card.dataset.blockCat === activeCat;
				card.style.display = (matchQ && matchC) ? '' : 'none';
			});
			syncBulkLabels();
		}
		if (searchInput) {
			searchInput.addEventListener('input', applyBlockFilters);
		}
		root.querySelectorAll('[data-cat-filter]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				activeCat = btn.dataset.catFilter;
				activeCatLabel = btn.dataset.catLabel || activeCat;
				root.querySelectorAll('[data-cat-filter]').forEach(function(b) {
					var on = b === btn;
					b.setAttribute('aria-pressed', on ? 'true' : 'false');
					b.classList.toggle('bcx-btn--outline', !on);
				});
				applyBlockFilters();
			});
		});

		root.querySelectorAll('.bcx-block-toggle').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var next = btn.getAttribute('aria-checked') !== 'true';
				btn.setAttribute('aria-checked', next ? 'true' : 'false');
				api('/blocks', 'POST', { blocks: { [btn.dataset.slug]: next } }).then(function() {
					notify('Block state updated.');
				});
			});
		});

		root.querySelectorAll('[data-bulk-blocks]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var enable = btn.dataset.bulkBlocks === '1';
				var payload = {};
				root.querySelectorAll('[data-block-card]').forEach(function(card) {
					if (activeCat !== 'all' && card.dataset.blockCat !== activeCat) return;
					var sw = card.querySelector('.bcx-block-toggle');
					if (!sw) return;
					sw.setAttribute('aria-checked', enable ? 'true' : 'false');
					payload[sw.dataset.slug] = enable;
				});
				api('/blocks', 'POST', { blocks: payload }).then(function() {
					notify((activeCat === 'all' ? 'All blocks' : activeCatLabel + ' blocks') + (enable ? ' enabled.' : ' disabled.'));
				});
			});
		});

		root.querySelectorAll('.bcx-style-pick').forEach(function(card) {
			card.addEventListener('click', function() {
				activeStyle = card.dataset.style;
				root.querySelectorAll('.bcx-style-pick').forEach(function(c) { c.setAttribute('aria-pressed', 'false'); });
				card.setAttribute('aria-pressed', 'true');
				var preview = document.getElementById('bcx-live-preview');
				if (preview) {
					preview.setAttribute('data-shadcn-style', activeStyle);
					var badge = preview.querySelector('.bcx-badge--primary');
					if (badge) badge.textContent = activeStyle.charAt(0).toUpperCase() + activeStyle.slice(1);
				}
				root.setAttribute('data-shadcn-style', activeStyle);
			});
		});

		var paletteSel = document.getElementById('bcx-palette');
		if (paletteSel) {
			paletteSel.addEventListener('change', function() {
				var preview = document.getElementById('bcx-live-preview');
				if (preview) preview.setAttribute('data-theme-palette', paletteSel.value);
				root.setAttribute('data-theme-palette', paletteSel.value);
			});
		}

		document.getElementById('bcx-save-tokens-btn').addEventListener('click', function() {
			api('/settings', 'POST', {
				settings: {
					style_preset: activeStyle,
					palette: document.getElementById('bcx-palette').value,
					color_mode: document.getElementById('bcx-color-mode').value,
					radius: document.getElementById('bcx-radius').value,
					editor_canvas_width: document.getElementById('bcx-editor-width').value,
					global_custom_css: document.getElementById('bcx-global-css').value
				},
				css: document.getElementById('bcx-css-import').value
			}).then(function() { notify('Shadcn style & tokens saved.'); });
		});

		root.querySelectorAll('.bcx-module-toggle').forEach(function(sw) {
			sw.addEventListener('click', function() {
				var next = sw.getAttribute('aria-checked') !== 'true';
				sw.setAttribute('aria-checked', next ? 'true' : 'false');
			});
		});

		document.getElementById('bcx-save-gov-btn').addEventListener('click', function() {
			var mods = {};
			root.querySelectorAll('.bcx-module-toggle').forEach(function(sw) {
				mods[sw.dataset.module] = sw.getAttribute('aria-checked') === 'true';
			});
			api('/settings', 'POST', {
				modules: mods,
				settings: {
					role_lock_non_admins: document.getElementById('bcx-role-lock').checked,
					maintenance_enabled: document.getElementById('bcx-maint-enabled').checked,
					maintenance_mode: document.getElementById('bcx-maint-mode').value,
					maintenance_title: document.getElementById('bcx-maint-title').value,
					maintenance_message: document.getElementById('bcx-maint-msg').value
				}
			}).then(function() { notify('Extensions & governance saved.'); });
		});

		document.getElementById('bcx-save-forms-btn').addEventListener('click', function() {
			api('/settings', 'POST', {
				settings: {
					form_default_email: document.getElementById('bcx-form-email').value,
					captcha_provider: document.getElementById('bcx-captcha-provider').value,
					captcha_site_key: document.getElementById('bcx-captcha-key').value
				}
			}).then(function() { notify('Form settings saved.'); });
		});

		var skSaveBtn = document.getElementById('bcx-save-shopkit-btn');
		if (skSaveBtn) {
			skSaveBtn.addEventListener('click', function() {
				api('/shop-kit', 'POST', {
					cart_notice: {
						enabled: document.getElementById('bcx-sk-notice-enabled').checked,
						message: document.getElementById('bcx-sk-notice-message').value,
						min_subtotal: parseFloat(document.getElementById('bcx-sk-notice-min').value || '0') || 0,
						max_subtotal: parseFloat(document.getElementById('bcx-sk-notice-max').value || '0') || 0,
						cta_label: document.getElementById('bcx-sk-notice-cta-label').value,
						cta_url: document.getElementById('bcx-sk-notice-cta-url').value
					},
					order_bump: {
						enabled: document.getElementById('bcx-sk-bump-enabled').checked,
						product_id: parseInt(document.getElementById('bcx-sk-bump-product').value || '0', 10) || 0,
						badge: document.getElementById('bcx-sk-bump-badge').value,
						headline: document.getElementById('bcx-sk-bump-headline').value,
						description: document.getElementById('bcx-sk-bump-desc').value
					},
					atc_text: {
						simple: document.getElementById('bcx-sk-atc-simple').value,
						variable: document.getElementById('bcx-sk-atc-variable').value,
						single: document.getElementById('bcx-sk-atc-single').value,
						grouped: document.getElementById('bcx-sk-atc-grouped').value,
						external: document.getElementById('bcx-sk-atc-external').value
					},
					variation_price: document.getElementById('bcx-sk-var-price').value,
					swatches_enabled: document.getElementById('bcx-sk-swatches-enabled').checked,
					snackbar_enabled: document.getElementById('bcx-sk-snackbar-enabled').checked,
					catalog_mode: document.getElementById('bcx-sk-catalog-mode').checked,
					show_variations: document.getElementById('bcx-sk-show-variations').checked,
					checkout_fields: {
						hide_company: document.getElementById('bcx-sk-cf-company').checked,
						hide_address_2: document.getElementById('bcx-sk-cf-address2').checked,
						hide_phone: document.getElementById('bcx-sk-cf-phone').checked,
						optional_phone: document.getElementById('bcx-sk-cf-opt-phone').checked,
						hide_order_notes: document.getElementById('bcx-sk-cf-notes').checked
					}
				}).then(function() { notify('WooKit settings saved.'); });
			});
		}

		document.getElementById('bcx-purge-cache-btn').addEventListener('click', function() {
			api('/cache/purge', 'POST', {}).then(function() { notify('JIT CSS cache purged.'); });
		});

		document.getElementById('bcx-import-json-btn').addEventListener('click', function() {
			try {
				var data = JSON.parse(document.getElementById('bcx-io-json').value);
				api('/settings', 'POST', data).then(function() { notify('Configuration imported. Reloading...'); setTimeout(function() { location.reload(); }, 800); });
			} catch (err) {
				notify('Invalid JSON payload.');
			}
		});
	})();
	</script>
