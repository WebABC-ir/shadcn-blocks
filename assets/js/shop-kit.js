(function () {
  if (window.__bcxShopKitInit) return;
  window.__bcxShopKitInit = true;
  var _skCtrls = new Set();
  window.addEventListener('pagehide', function () { _skCtrls.forEach(function (c) { c.abort(); }); _skCtrls.clear(); });
  function skFetch(url, opts) {
    var ctrl = typeof AbortController === 'function' ? new AbortController() : null;
    opts = Object.assign({ credentials: 'same-origin' }, opts || {});
    if (ctrl) {
      _skCtrls.add(ctrl);
      opts = Object.assign({}, opts, { signal: ctrl.signal });
    }
    return fetch(url, opts).finally(function () { if (ctrl) _skCtrls.delete(ctrl); });
  }

  function invalidateWcStoreCart() {
    if (window.wp && window.wp.data && typeof window.wp.data.dispatch === 'function') {
      var store = window.wp.data.dispatch('wc/store/cart');
      if (store && typeof store.invalidateResolutionForStore === 'function') {
        store.invalidateResolutionForStore();
      }
    }
  }

  function notifyCartUpdated(data) {
    invalidateWcStoreCart();
    document.body.dispatchEvent(new CustomEvent('wc_fragment_refresh', { bubbles: true, detail: data }));
    document.dispatchEvent(new CustomEvent('bcx:cart-updated', { detail: data }));
    document.body.dispatchEvent(new CustomEvent('added_to_cart', { bubbles: true, detail: data }));
  }

  var cfg = window.shadcnShopKit || {};
  var STORAGE_KEY = 'bcx_wishlist_ids';
  var VOTE_KEY = 'bcx_review_votes';
  var restBase = cfg.restBase || (cfg.restUrl ? cfg.restUrl.replace(/\/wishlist\/?$/, '') : '');

  // 1. Snackbar toast helper + auto-upgrade of WooCommerce notices
  var stack = null;
  function getStack() {
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'bcx-snackbar-stack';
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    return stack;
  }

  function showSnackbar(html, isError) {
    var box = document.createElement('div');
    box.className = 'bcx-snackbar' + (isError ? ' bcx-snackbar--error' : '');
    var body = document.createElement('div');
    body.innerHTML = html;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'bcx-snackbar__close';
    btn.setAttribute('aria-label', (cfg.i18n && cfg.i18n.close) || 'Close');
    btn.textContent = '\u00d7';
    btn.addEventListener('click', function () { box.remove(); });
    box.appendChild(body);
    box.appendChild(btn);
    getStack().appendChild(box);
    setTimeout(function () { if (box.parentNode) box.remove(); }, 5500);
  }

  if (cfg.snackbar !== false) {
    document.querySelectorAll('.woocommerce-notices-wrapper .woocommerce-message, .woocommerce-notices-wrapper .woocommerce-error, .woocommerce-notices-wrapper .woocommerce-info').forEach(function (notice) {
      var isErr = notice.classList.contains('woocommerce-error');
      var html = notice.innerHTML.trim();
      if (html) {
        showSnackbar(html, isErr);
        notice.style.display = 'none';
      }
    });
  }

  // 2. Size Chart native <dialog> triggers
  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-bcx-open-dialog]');
    if (openBtn) {
      var dlg = document.getElementById(openBtn.getAttribute('data-bcx-open-dialog'));
      if (dlg && typeof dlg.showModal === 'function') dlg.showModal();
      return;
    }
    var closeBtn = e.target.closest('[data-bcx-close-dialog]');
    if (closeBtn) {
      var parentDlg = closeBtn.closest('dialog');
      if (parentDlg && typeof parentDlg.close === 'function') parentDlg.close();
      return;
    }
    if (e.target && e.target.tagName === 'DIALOG' && e.target.classList.contains('bcx-shop-dialog')) {
      e.target.close();
    }
  });

  // 3. Wishlist state (guest localStorage + logged-in REST sync)
  function getWishlist() {
    if (cfg.loggedIn && Array.isArray(cfg.wishlist)) return cfg.wishlist.slice();
    try {
      var parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      return Array.isArray(parsed) ? parsed.map(Number).filter(Boolean) : [];
    } catch (e) {
      return [];
    }
  }

  function syncButtons(ids) {
    document.querySelectorAll('[data-bcx-wishlist]').forEach(function (btn) {
      var pid = parseInt(btn.getAttribute('data-bcx-wishlist') || '0', 10);
      btn.setAttribute('aria-pressed', ids.indexOf(pid) !== -1 ? 'true' : 'false');
    });
  }

  var currentIds = getWishlist();
  syncButtons(currentIds);

  function renderGuestWishlist() {
    var grid = document.querySelector('[data-bcx-wishlist-guest]');
    if (!grid || cfg.loggedIn || !window.fetch) return;
    var ids = getWishlist();
    if (!ids.length) return;
    var base = cfg.restBase || '';
    skFetch(base + '/wishlist-products?ids=' + encodeURIComponent(ids.join(',')))
      .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
      .then(function (data) {
        var items = data && Array.isArray(data.items) ? data.items : [];
        if (!items.length) return;
        var escAttr = function (value) {
          return String(value || '').replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
          });
        };
        grid.innerHTML = items.map(function (item) {
          var href = escAttr(item.permalink);
          var cart = escAttr(item.cart_url);
          return '<article class="bcx-wishlist-card"><a href="' + href + '" class="bcx-wishlist-card__img">' + (item.image || '') + '</a><h4 class="bcx-wishlist-card__title"><a href="' + href + '"></a></h4><div class="bcx-wishlist-card__price"></div><a class="bc-btn bc-btn--sm bc-btn--primary" href="' + cart + '"></a></article>';
        }).join('');
        Array.prototype.forEach.call(grid.querySelectorAll('.bcx-wishlist-card'), function (card, i) {
          var item = items[i];
          var title = card.querySelector('.bcx-wishlist-card__title a');
          var price = card.querySelector('.bcx-wishlist-card__price');
          var cart = card.querySelector('.bc-btn');
          if (title) title.textContent = item.name || '';
          if (price) price.innerHTML = item.price || '';
          if (cart) cart.textContent = item.cart_text || '';
        });
      })
      .catch(function () {});
  }
  renderGuestWishlist();

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-wishlist]');
    if (!btn) return;
    var pid = parseInt(btn.getAttribute('data-bcx-wishlist') || '0', 10);
    if (!pid) return;

    var prevIds = currentIds.slice();
    var idx = currentIds.indexOf(pid);
    var added = idx === -1;
    if (added) currentIds.push(pid);
    else currentIds.splice(idx, 1);
    syncButtons(currentIds);
    showSnackbar((cfg.i18n && (added ? cfg.i18n.added : cfg.i18n.removed)) || (added ? 'Saved' : 'Removed'), false);

    if (cfg.loggedIn && cfg.restUrl && window.fetch) {
      skFetch(cfg.restUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': cfg.nonce || '',
        },
        body: JSON.stringify({ product_id: pid }),
      })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); })
        .catch(function () {
          currentIds = prevIds;
          syncButtons(currentIds);
          showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not update wishlist', true);
        });
    } else {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(currentIds));
      } catch (err) {}
    }
  });

  // 4. Checkout 1-Click Order Bump
  document.addEventListener('change', function (e) {
    var bump = e.target.closest('[data-bcx-bump-toggle]');
    if (!bump || !restBase || !window.fetch) return;
    var pid = parseInt(bump.getAttribute('data-bcx-bump-toggle') || '0', 10);
    if (!pid) return;
    var prevChecked = !bump.checked;
    var action = bump.checked ? 'add' : 'remove';
    bump.disabled = true;
    bump.setAttribute('aria-busy', 'true');
    showSnackbar((cfg.i18n && (bump.checked ? cfg.i18n.bumpAdded : cfg.i18n.bumpRemoved)) || 'Order updated', false);

    skFetch(restBase + '/order-bump', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.nonce || '',
      },
      body: JSON.stringify({ product_id: pid, action: action }),
    })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (data) {
        if (data && data.ok) {
          invalidateWcStoreCart();
          document.body.dispatchEvent(new CustomEvent('update_checkout', { bubbles: true, detail: data }));
          document.dispatchEvent(new CustomEvent('bcx:cart-updated', { detail: data }));
        } else {
          throw new Error('Failed');
        }
      })
      .catch(function () {
        bump.checked = prevChecked;
        showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not update order', true);
      })
      .finally(function () { bump.disabled = false; bump.removeAttribute('aria-busy'); });
  });

  // 5. Frequently Bought Together live total + batch add to cart
  document.addEventListener('change', function (e) {
    var item = e.target.closest('[data-bcx-fbt-item]');
    if (!item) return;
    var fbt = item.closest('[data-bcx-fbt]');
    if (!fbt) return;
    var total = 0;
    fbt.querySelectorAll('[data-bcx-fbt-item]:checked').forEach(function (cb) {
      total += parseFloat(cb.getAttribute('data-price') || '0') || 0;
    });
    var totalEl = fbt.querySelector('[data-bcx-fbt-total]');
    if (totalEl) {
      totalEl.textContent = (cfg.currency || '$') + total.toFixed(2);
    }
  });

  document.addEventListener('click', function (e) {
    var submit = e.target.closest('[data-bcx-fbt-submit]');
    if (!submit || !restBase || !window.fetch) return;
    var fbt = submit.closest('[data-bcx-fbt]');
    if (!fbt) return;
    var ids = [];
    fbt.querySelectorAll('[data-bcx-fbt-item]:checked').forEach(function (cb) {
      var id = parseInt(cb.getAttribute('data-bcx-fbt-item') || '0', 10);
      if (id > 0) ids.push(id);
    });
    if (!ids.length) return;

    submit.disabled = true;
    skFetch(restBase + '/fbt-add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.nonce || '',
      },
      body: JSON.stringify({ product_ids: ids }),
    })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (data) {
        if (data && data.ok) {
          showSnackbar((cfg.i18n && cfg.i18n.fbtAdded) || 'Selected items added to cart', false);
          notifyCartUpdated(data);
        } else {
          showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not add product to cart', true);
        }
      })
      .catch(function () {
        showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not add product to cart', true);
      })
      .finally(function () { submit.disabled = false; });
  });

  // 6. Helpful Review Voting (with localStorage double-vote guard)
  function getVotedMap() {
    try {
      var parsed = JSON.parse(localStorage.getItem(VOTE_KEY) || '{}');
      return parsed && typeof parsed === 'object' ? parsed : {};
    } catch (e) {
      return {};
    }
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-bcx-review-vote]');
    if (!btn || !restBase || !window.fetch) return;
    var cid = btn.getAttribute('data-comment-id') || '';
    var vote = btn.getAttribute('data-bcx-review-vote') || '';
    if (!cid || (vote !== 'up' && vote !== 'down')) return;

    var voted = getVotedMap();
    if (voted[cid]) {
      showSnackbar((cfg.i18n && cfg.i18n.voteExists) || 'Already voted', false);
      return;
    }

    var box = btn.closest('[data-bcx-review-id]');
    var countEl = box ? box.querySelector('[data-bcx-vote-count="' + vote + '"]') : null;
    var prevCount = countEl ? countEl.textContent : null;
    if (countEl) countEl.textContent = String((parseInt(prevCount || '0', 10) || 0) + 1);
    btn.setAttribute('aria-pressed', 'true');
    btn.disabled = true;
    voted[cid] = vote;
    try { localStorage.setItem(VOTE_KEY, JSON.stringify(voted)); } catch (err) {}
    showSnackbar((cfg.i18n && cfg.i18n.voteSaved) || 'Thanks for your feedback', false);

    skFetch(restBase + '/review-vote', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.nonce || '',
      },
      body: JSON.stringify({ comment_id: parseInt(cid, 10), vote: vote }),
    })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (data) {
        if (data && data.ok && box) {
          var upEl = box.querySelector('[data-bcx-vote-count="up"]');
          var downEl = box.querySelector('[data-bcx-vote-count="down"]');
          if (upEl) upEl.textContent = String(data.up);
          if (downEl) downEl.textContent = String(data.down);
        } else if (!data || !data.ok) {
          throw new Error('Failed');
        }
      })
      .catch(function () {
        if (countEl && prevCount !== null) countEl.textContent = prevCount;
        btn.setAttribute('aria-pressed', 'false');
        delete voted[cid];
        try { localStorage.setItem(VOTE_KEY, JSON.stringify(voted)); } catch (err) {}
      })
      .finally(function () { btn.disabled = false; });
  });

  // 7. Single-Product AJAX Add-to-Cart (simple & variable products)
  document.addEventListener('submit', function (e) {
    var form = e.target && e.target.closest ? e.target.closest('form.cart') : null;
    if (!form || !restBase || !window.fetch) return;
    if (form.classList.contains('grouped_form')) return;

    var submitBtn = form.querySelector('button[type="submit"][name="add-to-cart"], button.single_add_to_cart_button');
    if (!submitBtn || submitBtn.disabled || submitBtn.classList.contains('disabled')) return;

    var pidInput = form.querySelector('input[name="product_id"]') || form.querySelector('input[name="add-to-cart"]') || submitBtn;
    var pid = parseInt((pidInput && pidInput.value) || '0', 10);
    if (!pid) return;

    var varInput = form.querySelector('input[name="variation_id"]');
    var variationId = varInput ? parseInt(varInput.value || '0', 10) : 0;
    if (form.classList.contains('variations_form') && !variationId) return;

    var qtyInput = form.querySelector('input[name="quantity"]');
    var qty = qtyInput ? Math.max(1, parseInt(qtyInput.value || '1', 10)) : 1;

    var attrs = {};
    form.querySelectorAll('select[name^="attribute_"], input[name^="attribute_"]:checked').forEach(function (el) {
      if (el.name && el.value) attrs[el.name] = el.value;
    });

    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.setAttribute('aria-busy', 'true');

    skFetch(restBase + '/ajax-add-to-cart', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.nonce || '',
      },
      body: JSON.stringify({
        product_id: pid,
        variation_id: variationId,
        quantity: qty,
        attributes: attrs,
      }),
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && data.ok) {
          showSnackbar((data.message || (cfg.i18n && cfg.i18n.cartAdded) || 'Added to cart'), false);
          notifyCartUpdated(data);
        } else {
          showSnackbar((data && data.message) || (cfg.i18n && cfg.i18n.cartError) || 'Could not add product to cart', true);
        }
      })
      .catch(function () {
        form.submit();
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.removeAttribute('aria-busy');
      });
  });

  // 8. Zero-jQuery Variation Swatches + Native Variation Matcher
  function matchNativeVariation(form) {
    if (!form) return;
    var raw = form.getAttribute('data-product_variations');
    if (!raw || raw === 'false') return;
    var variations;
    try {
      variations = JSON.parse(raw);
    } catch (err) {
      return;
    }
    if (!Array.isArray(variations) || !variations.length) return;

    var selects = form.querySelectorAll('select[name^="attribute_"]');
    var chosen = {};
    var allChosen = true;
    selects.forEach(function (s) {
      chosen[s.name] = s.value || '';
      if (!s.value) allChosen = false;
    });

    var matched = null;
    if (allChosen) {
      for (var i = 0; i < variations.length; i++) {
        var v = variations[i];
        if (!v || !v.attributes) continue;
        var ok = true;
        for (var k in v.attributes) {
          if (Object.prototype.hasOwnProperty.call(v.attributes, k)) {
            var expected = v.attributes[k];
            if (expected !== '' && expected !== chosen[k]) {
              ok = false;
              break;
            }
          }
        }
        if (ok) {
          matched = v;
          break;
        }
      }
    }

    var varInput = form.querySelector('input[name="variation_id"]');
    if (varInput) varInput.value = matched ? String(matched.variation_id || '') : '';

    var submitBtn = form.querySelector('button.single_add_to_cart_button');
    if (submitBtn) {
      var canBuy = Boolean(matched && matched.is_purchasable !== false && matched.is_in_stock !== false);
      submitBtn.classList.toggle('disabled', !canBuy);
      submitBtn.classList.toggle('wc-variation-selection-needed', !matched);
      submitBtn.disabled = !canBuy;
    }

    var priceBox = form.querySelector('.woocommerce-variation-price');
    if (priceBox && matched && matched.price_html) {
      priceBox.innerHTML = matched.price_html;
    } else if (priceBox && !matched) {
      priceBox.innerHTML = '';
    }

    if (matched && matched.image && matched.image.src) {
      var gallery = document.querySelector('.woocommerce-product-gallery, .bc-wc-gallery');
      var mainImg = gallery ? gallery.querySelector('.woocommerce-product-gallery__image img, img.wp-post-image, [data-wc-gallery-main-img]') : null;
      if (mainImg) {
        mainImg.src = matched.image.src;
        if (matched.image.srcset) mainImg.setAttribute('srcset', matched.image.srcset);
        else mainImg.removeAttribute('srcset');
      }
    }

    document.dispatchEvent(new CustomEvent('found_variation', { detail: matched }));
  }

  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-bcx-swatch-value]') : null;
    if (!btn) return;
    var group = btn.closest('[data-bcx-swatch-group]');
    var field = btn.closest('.bcx-swatch-field');
    if (!group || !field) return;
    var sel = field.querySelector('select');
    if (!sel) return;

    var val = btn.getAttribute('data-bcx-swatch-value') || '';
    var wasChecked = btn.getAttribute('aria-checked') === 'true';
    var nextVal = wasChecked ? '' : val;

    sel.value = nextVal;
    group.querySelectorAll('[data-bcx-swatch-value]').forEach(function (b) {
      b.setAttribute('aria-checked', b.getAttribute('data-bcx-swatch-value') === nextVal ? 'true' : 'false');
    });

    sel.dispatchEvent(new Event('change', { bubbles: true }));
  });

  document.addEventListener('change', function (e) {
    var sel = e.target && e.target.matches && e.target.matches('form.variations_form select[name^="attribute_"]') ? e.target : null;
    if (!sel) return;
    matchNativeVariation(sel.closest('form.variations_form'));
  });

  document.addEventListener('click', function (e) {
    var reset = e.target && e.target.closest ? e.target.closest('.reset_variations') : null;
    if (!reset) return;
    var form = reset.closest('form.variations_form');
    if (!form) return;
    form.querySelectorAll('[data-bcx-swatch-value]').forEach(function (b) {
      b.setAttribute('aria-checked', 'false');
    });
    form.querySelectorAll('select[name^="attribute_"]').forEach(function (s) {
      s.value = '';
    });
    matchNativeVariation(form);
    var strip = document.querySelector('.bcx-var-gallery-strip');
    if (strip) strip.remove();
  });

  // 9. Variation Gallery thumbnail strip swap (pure native CustomEvent)
  function renderVariationGallery(variation) {
    var existing = document.querySelector('.bcx-var-gallery-strip');
    if (existing) existing.remove();
    if (!variation || !Array.isArray(variation.bcx_variation_gallery) || !variation.bcx_variation_gallery.length) return;
    var gallery = document.querySelector('.woocommerce-product-gallery, .bc-wc-gallery');
    if (!gallery) return;

    var strip = document.createElement('div');
    strip.className = 'bcx-var-gallery-strip';
    strip.setAttribute('role', 'list');
    variation.bcx_variation_gallery.forEach(function (img) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'bcx-var-gallery-thumb';
      b.setAttribute('aria-label', img.alt || 'View variation image');
      var im = document.createElement('img');
      im.src = img.thumb || img.src;
      im.alt = img.alt || '';
      im.loading = 'lazy';
      b.appendChild(im);
      b.addEventListener('click', function () {
        var mainImg = gallery.querySelector('.woocommerce-product-gallery__image img, img.wp-post-image, [data-wc-gallery-main-img]');
        if (mainImg) {
          mainImg.src = img.src;
          mainImg.removeAttribute('srcset');
        }
        strip.querySelectorAll('.bcx-var-gallery-thumb').forEach(function (t) {
          t.classList.toggle('is-active', t === b);
        });
      });
      strip.appendChild(b);
    });
    gallery.appendChild(strip);
  }

  document.addEventListener('found_variation', function (e) {
    renderVariationGallery(e.detail || null);
  });

  // 10. Interactive Archive Swatches (preview variation image, price, and preselected URL)
  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-bcx-archive-swatch]') : null;
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();

    var wrap = btn.closest('.bcx-archive-swatches');
    var card = btn.closest('li.product, .wc-block-grid__product, .bc-wc-card, .product');
    if (!wrap || !card) return;

    var wasPressed = btn.getAttribute('aria-pressed') === 'true';
    wrap.querySelectorAll('[data-bcx-archive-swatch]').forEach(function (b) {
      b.setAttribute('aria-pressed', 'false');
    });
    if (!wasPressed) {
      btn.setAttribute('aria-pressed', 'true');
    }

    var img = card.querySelector('img.attachment-woocommerce_thumbnail, img.wp-post-image, .bc-wc-card__thumb img:not(.bc-wc-card__img-secondary)');
    if (img) {
      if (!img.hasAttribute('data-bcx-orig-src')) {
        img.setAttribute('data-bcx-orig-src', img.getAttribute('src') || '');
        img.setAttribute('data-bcx-orig-srcset', img.getAttribute('srcset') || '');
      }
      var nextImg = !wasPressed ? (btn.getAttribute('data-image') || '') : '';
      var nextSrcset = !wasPressed ? (btn.getAttribute('data-srcset') || '') : '';
      if (nextImg) {
        img.setAttribute('src', nextImg);
        if (nextSrcset) img.setAttribute('srcset', nextSrcset);
        else img.removeAttribute('srcset');
      } else {
        img.setAttribute('src', img.getAttribute('data-bcx-orig-src') || '');
        var origSrcset = img.getAttribute('data-bcx-orig-srcset') || '';
        if (origSrcset) img.setAttribute('srcset', origSrcset);
        else img.removeAttribute('srcset');
      }
    }

    var priceEl = card.querySelector('.price');
    if (priceEl) {
      if (!priceEl.hasAttribute('data-bcx-orig-price')) {
        priceEl.setAttribute('data-bcx-orig-price', priceEl.innerHTML);
      }
      var nextPrice = !wasPressed ? (btn.getAttribute('data-price-html') || '') : '';
      priceEl.innerHTML = nextPrice || priceEl.getAttribute('data-bcx-orig-price') || '';
    }

    var link = card.querySelector('a.woocommerce-LoopProduct-link, a.woocommerce-loop-product__link, a.bc-wc-card__link');
    if (link) {
      if (!link.hasAttribute('data-bcx-orig-href')) {
        link.setAttribute('data-bcx-orig-href', link.getAttribute('href') || '');
      }
      var nextUrl = !wasPressed ? (btn.getAttribute('data-url') || '') : '';
      link.setAttribute('href', nextUrl || link.getAttribute('data-bcx-orig-href') || '');
    }
  });

  // 11. Shop Kit Pro — Variation Video Button + Native <dialog> & Gallery Zoom
  function renderVariationVideoAndZoom(variation) {
    var existingBtn = document.querySelector('.bcx-var-video-btn');
    if (existingBtn) existingBtn.remove();
    var gallery = document.querySelector('.woocommerce-product-gallery, .bc-wc-gallery');
    if (!gallery) return;

    if (variation && variation.shadcn_gallery_zoom) {
      gallery.classList.add('bcx-gallery-zoom');
    }

    var videoUrl = variation && variation.shadcn_video_url ? String(variation.shadcn_video_url).trim() : '';
    if (!videoUrl) return;

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'bcx-var-video-btn';
    btn.textContent = '▶ Watch Video';
    btn.addEventListener('click', function () {
      var dlg = document.getElementById('bcx-var-video-dialog');
      if (!dlg) {
        dlg = document.createElement('dialog');
        dlg.id = 'bcx-var-video-dialog';
        dlg.className = 'bcx-shop-dialog';
        dlg.innerHTML = '<div class="bcx-shop-dialog__inner"><header class="bcx-shop-dialog__head"><h3>Product Video</h3><button type="button" class="bcx-shop-dialog__close" data-bcx-close-dialog aria-label="Close">&times;</button></header><div class="bcx-shop-dialog__body" data-bcx-video-mount></div></div>';
        document.body.appendChild(dlg);
      }
      var mount = dlg.querySelector('[data-bcx-video-mount]');
      if (mount) {
        mount.innerHTML = '';
        var safeUrl = '';
        try {
          var parsedUrl = new URL(videoUrl, window.location.origin);
          if (parsedUrl.protocol === 'https:' || parsedUrl.protocol === 'http:') {
            safeUrl = parsedUrl.href;
          }
        } catch (_) { /* ignore malformed URL */ }
        if (!safeUrl) return;
        if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(safeUrl)) {
          var v = document.createElement('video');
          v.src = safeUrl;
          v.controls = true;
          v.autoplay = true;
          v.playsInline = true;
          v.style.width = '100%';
          mount.appendChild(v);
        } else {
          var embedUrl = safeUrl;
          var yt = safeUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{6,})/);
          if (yt) embedUrl = 'https://www.youtube-nocookie.com/embed/' + yt[1] + '?autoplay=1';
          var vm = safeUrl.match(/vimeo\.com\/(\d+)/);
          if (vm) embedUrl = 'https://player.vimeo.com/video/' + vm[1] + '?autoplay=1';
          var iframe = document.createElement('iframe');
          iframe.src = embedUrl;
          iframe.width = '100%';
          iframe.height = '420';
          iframe.loading = 'lazy';
          iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
          iframe.setAttribute('frameborder', '0');
          iframe.setAttribute('allowfullscreen', '');
          iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
          mount.appendChild(iframe);
        }
      }
      dlg.addEventListener('close', function () {
        if (mount) mount.innerHTML = '';
      }, { once: true });
      if (typeof dlg.showModal === 'function') dlg.showModal();
    });
    gallery.appendChild(btn);
  }

  document.addEventListener('found_variation', function (e) {
    renderVariationVideoAndZoom(e.detail || null);
  });

  // 12. Shop Kit Pro — One-Click Product Bundle Add-to-Cart
  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-bcx-bundle-add]') : null;
    if (!btn || !restBase || !window.fetch) return;
    var raw = btn.getAttribute('data-bcx-bundle-add') || '';
    var ids = raw.split(',').map(function (n) { return parseInt(n, 10); }).filter(Boolean);
    if (!ids.length) return;
    btn.disabled = true;
    skFetch(restBase + '/fbt-add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.nonce || '',
      },
      body: JSON.stringify({ product_ids: ids }),
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && data.ok) {
          showSnackbar((cfg.i18n && cfg.i18n.fbtAdded) || 'Bundle added to cart', false);
          notifyCartUpdated(data);
        } else {
          showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not add bundle', true);
        }
      })
      .catch(function () {
        showSnackbar((cfg.i18n && cfg.i18n.cartError) || 'Could not add bundle', true);
      })
      .finally(function () { btn.disabled = false; });
  });

  // 13. Shop Kit Pro — Flux-Style Multi-Step Checkout Switcher
  var stepNav = document.querySelector('[data-bcx-checkout-steps]');
  if (stepNav) {
    var form = document.querySelector('form.woocommerce-checkout');
    var billing = form ? form.querySelector('.woocommerce-billing-fields, #customer_details .col-1') : null;
    var shipping = form ? form.querySelector('.woocommerce-shipping-fields, #customer_details .col-2') : null;
    var review = form ? form.querySelector('#order_review, .woocommerce-checkout-review-order') : null;

    var setStep = function (step) {
      stepNav.querySelectorAll('[data-bcx-step]').forEach(function (b) {
        var active = b.getAttribute('data-bcx-step') === String(step);
        b.classList.toggle('is-active', active);
        if (active) b.setAttribute('aria-current', 'step');
        else b.removeAttribute('aria-current');
      });
      if (billing) billing.style.display = (step === 1) ? '' : 'none';
      if (shipping) shipping.style.display = (step === 2) ? '' : 'none';
      if (review) review.style.display = (step === 3) ? '' : 'none';
    };

    stepNav.addEventListener('click', function (e) {
      var btn = e.target && e.target.closest ? e.target.closest('[data-bcx-step]') : null;
      if (!btn) return;
      var step = parseInt(btn.getAttribute('data-bcx-step') || '1', 10);
      setStep(step);
    });

    if (form && billing && review) {
      setStep(1);
    }
  }
})();
