( function () {
	'use strict';

	/**
	 * Zero-React, Zero-Select2 Shadcn Searchable Select progressive enhancement
	 * for WooCommerce Country / State / City selectors and any [data-bcx-searchable-select] <select>.
	 */
	function upgradeSelect( select ) {
		if ( ! select || select.tagName !== 'SELECT' || select.dataset.bcxComboEnhanced ) {
			return;
		}
		// Skip if Select2/SelectWoo already wrapped it, unless explicitly marked for shadcn upgrade.
		if ( select.classList.contains( 'select2-hidden-accessible' ) && ! select.hasAttribute( 'data-bcx-searchable-select' ) ) {
			return;
		}
		select.dataset.bcxComboEnhanced = '1';

		var wrap = document.createElement( 'div' );
		wrap.className = 'bcx-wc-combo';
		select.parentNode.insertBefore( wrap, select );
		wrap.appendChild( select );

		select.classList.add( 'bcx-wc-combo__native' );
		select.setAttribute( 'tabindex', '-1' );
		select.setAttribute( 'aria-hidden', 'true' );

		var trigger = document.createElement( 'button' );
		trigger.type = 'button';
		trigger.className = 'bcx-wc-combo__trigger';
		trigger.setAttribute( 'role', 'combobox' );
		trigger.setAttribute( 'aria-expanded', 'false' );
		trigger.setAttribute( 'aria-haspopup', 'listbox' );

		var valSpan = document.createElement( 'span' );
		valSpan.className = 'bcx-wc-combo__value';
		trigger.appendChild( valSpan );

		var icon = document.createElementNS( 'http://www.w3.org/2000/svg', 'svg' );
		icon.setAttribute( 'viewBox', '0 0 24 24' );
		icon.setAttribute( 'width', '15' );
		icon.setAttribute( 'height', '15' );
		icon.setAttribute( 'fill', 'none' );
		icon.setAttribute( 'stroke', 'currentColor' );
		icon.setAttribute( 'stroke-width', '2' );
		icon.setAttribute( 'aria-hidden', 'true' );
		icon.innerHTML = '<path d="m7 15 5 5 5-5"></path><path d="m7 9 5-5 5 5"></path>';
		trigger.appendChild( icon );

		var popover = document.createElement( 'div' );
		popover.className = 'bcx-wc-combo__popover';
		popover.hidden = true;

		var search = document.createElement( 'input' );
		search.type = 'search';
		search.className = 'bcx-wc-combo__search';
		search.placeholder = select.dataset.searchPlaceholder || 'Search...';
		search.autocomplete = 'off';
		popover.appendChild( search );

		var list = document.createElement( 'ul' );
		list.className = 'bcx-wc-combo__list';
		list.setAttribute( 'role', 'listbox' );
		popover.appendChild( list );

		wrap.appendChild( trigger );
		wrap.appendChild( popover );

		function syncLabel() {
			var opt = select.options[ select.selectedIndex ];
			valSpan.textContent = opt ? opt.textContent.trim() : ( select.dataset.placeholder || 'Select...' );
		}

		function rebuildOptions( query ) {
			var q = ( query || '' ).trim().toLowerCase();
			list.textContent = '';
			var count = 0;
			Array.prototype.forEach.call( select.options, function ( opt ) {
				var text = ( opt.textContent || '' ).trim();
				if ( ! text || ( q && text.toLowerCase().indexOf( q ) === -1 ) ) {
					return;
				}
				var li = document.createElement( 'li' );
				li.className = 'bcx-wc-combo__option';
				li.setAttribute( 'role', 'option' );
				li.setAttribute( 'aria-selected', opt.selected ? 'true' : 'false' );
				li.dataset.value = opt.value;
				li.textContent = text;
				li.addEventListener( 'click', function () {
					select.value = opt.value;
					select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
					syncLabel();
					close( true );
				} );
				list.appendChild( li );
				count++;
			} );
			if ( count === 0 ) {
				var empty = document.createElement( 'li' );
				empty.className = 'bcx-wc-combo__empty';
				empty.textContent = 'No matches';
				list.appendChild( empty );
			}
		}

		function open() {
			popover.hidden = false;
			trigger.setAttribute( 'aria-expanded', 'true' );
			search.value = '';
			rebuildOptions( '' );
			search.focus();
		}

		function close( restore ) {
			popover.hidden = true;
			trigger.setAttribute( 'aria-expanded', 'false' );
			if ( restore ) {
				trigger.focus();
			}
		}

		trigger.addEventListener( 'click', function () {
			if ( popover.hidden ) open();
			else close( false );
		} );

		search.addEventListener( 'input', function () {
			rebuildOptions( search.value );
		} );

		search.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				e.preventDefault();
				close( true );
			} else if ( e.key === 'Enter' ) {
				var first = list.querySelector( '.bcx-wc-combo__option' );
				if ( first ) {
					e.preventDefault();
					first.click();
				}
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! popover.hidden && ! wrap.contains( e.target ) ) {
				close( false );
			}
		} );

		select.addEventListener( 'change', syncLabel );

		// Watch for WooCommerce dynamically swapping State/City <option> lists when Country changes.
		if ( 'MutationObserver' in window ) {
			new MutationObserver( function () {
				syncLabel();
				if ( ! popover.hidden ) {
					rebuildOptions( search.value );
				}
			} ).observe( select, { childList: true, subtree: true, attributes: true } );
		}

		syncLabel();
	}

	/**
	 * Accessible RTL-aware keyboard navigation for WooCommerce Single Product Tabs.
	 */
	function enhanceProductTabs() {
		document.querySelectorAll( '.woocommerce-tabs ul.tabs' ).forEach( function ( list ) {
			if ( list.dataset.bcxTabsInit ) return;
			list.dataset.bcxTabsInit = '1';
			var links = Array.prototype.slice.call( list.querySelectorAll( 'a' ) );
			if ( ! links.length ) return;

			list.addEventListener( 'keydown', function ( e ) {
				var idx = links.indexOf( document.activeElement );
				if ( idx === -1 ) return;
				var isRtl = document.documentElement.dir === 'rtl';
				var next = -1;
				if ( e.key === 'ArrowRight' ) next = ( idx + ( isRtl ? -1 : 1 ) + links.length ) % links.length;
				else if ( e.key === 'ArrowLeft' ) next = ( idx + ( isRtl ? 1 : -1 ) + links.length ) % links.length;
				else if ( e.key === 'Home' ) next = 0;
				else if ( e.key === 'End' ) next = links.length - 1;

				if ( next >= 0 ) {
					e.preventDefault();
					links[ next ].focus();
					links[ next ].click();
				}
			} );
		} );
	}

	function initAll() {
		var selectors = 'select[data-bcx-searchable-select], .woocommerce-checkout select.country_select, .woocommerce-checkout select.state_select, .woocommerce-address-fields select.country_select, .woocommerce-address-fields select.state_select, select#billing_city, select#shipping_city';
		document.querySelectorAll( selectors ).forEach( upgradeSelect );
		enhanceProductTabs();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
