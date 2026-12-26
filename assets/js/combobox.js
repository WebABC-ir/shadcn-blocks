( function () {
	'use strict';

	function initCombobox( root ) {
		if ( root.dataset.bcxComboboxInit ) {
			return;
		}
		root.dataset.bcxComboboxInit = '1';

		var trigger = root.querySelector( '.bcx-combobox__trigger' );
		var valueEl = root.querySelector( '.bcx-combobox__value' );
		var hiddenInput = root.querySelector( '.bcx-combobox__hidden' );
		var popover = root.querySelector( '.bcx-combobox__popover' );
		var search = root.querySelector( '.bcx-combobox__search' );
		var emptyEl = root.querySelector( '.bcx-combobox__empty' );
		var options = Array.prototype.slice.call( root.querySelectorAll( '.bcx-combobox__option' ) );
		var shouldNavigate = root.dataset.navigate === 'true';

		if ( ! trigger || ! popover ) {
			return;
		}

		var activeIndex = -1;

		function visibleOptions() {
			return options.filter( function ( opt ) { return ! opt.hidden; } );
		}

		function setActive( index ) {
			var vis = visibleOptions();
			options.forEach( function ( o ) { o.removeAttribute( 'data-active' ); } );
			if ( ! vis.length ) {
				activeIndex = -1;
				return;
			}
			activeIndex = ( index + vis.length ) % vis.length;
			vis[ activeIndex ].setAttribute( 'data-active', 'true' );
			vis[ activeIndex ].scrollIntoView( { block: 'nearest' } );
		}

		function open() {
			popover.hidden = false;
			trigger.setAttribute( 'aria-expanded', 'true' );
			if ( search ) {
				search.value = '';
				filter( '' );
				search.focus();
			}
		}

		function close( restoreFocus ) {
			popover.hidden = true;
			trigger.setAttribute( 'aria-expanded', 'false' );
			activeIndex = -1;
			if ( restoreFocus ) {
				trigger.focus();
			}
		}

		function filter( term ) {
			var q = term.trim().toLowerCase();
			var shown = 0;
			options.forEach( function ( opt ) {
				var label = ( opt.dataset.label || '' ).toLowerCase();
				var match = ! q || label.indexOf( q ) !== -1;
				opt.hidden = ! match;
				if ( match ) {
					shown++;
				}
			} );
			if ( emptyEl ) {
				emptyEl.hidden = shown > 0;
			}
			setActive( shown > 0 ? 0 : -1 );
		}

		function selectOption( opt ) {
			options.forEach( function ( o ) { o.setAttribute( 'aria-selected', 'false' ); } );
			opt.setAttribute( 'aria-selected', 'true' );

			var label = opt.dataset.label || '';
			var val = opt.dataset.value || '';
			var url = opt.dataset.url || '';

			if ( valueEl ) {
				valueEl.textContent = label;
			}
			if ( hiddenInput ) {
				hiddenInput.value = val;
				hiddenInput.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}

			root.dispatchEvent( new CustomEvent( 'shadcn:combobox-change', {
				bubbles: true,
				detail: { label: label, value: val, url: url }
			} ) );

			close( true );

			if ( shouldNavigate && url ) {
				window.location.assign( url );
			}
		}

		trigger.addEventListener( 'click', function () {
			if ( popover.hidden ) {
				open();
			} else {
				close( false );
			}
		} );

		if ( search ) {
			search.addEventListener( 'input', function () {
				filter( search.value );
			} );
			search.addEventListener( 'keydown', function ( e ) {
				var vis = visibleOptions();
				if ( e.key === 'ArrowDown' ) {
					e.preventDefault();
					setActive( activeIndex + 1 );
				} else if ( e.key === 'ArrowUp' ) {
					e.preventDefault();
					setActive( activeIndex - 1 );
				} else if ( e.key === 'Enter' && activeIndex >= 0 && vis[ activeIndex ] ) {
					e.preventDefault();
					selectOption( vis[ activeIndex ] );
				} else if ( e.key === 'Escape' ) {
					e.preventDefault();
					close( true );
				}
			} );
		}

		options.forEach( function ( opt ) {
			opt.addEventListener( 'click', function () { selectOption( opt ); } );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! popover.hidden && ! root.contains( e.target ) ) {
				close( false );
			}
		} );
	}

	function initAll() {
		document.querySelectorAll( '[data-bcx-combobox]' ).forEach( initCombobox );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
