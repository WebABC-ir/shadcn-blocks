( function () {
	'use strict';

	function initPopover( root ) {
		if ( root.dataset.bcxPopoverInit ) {
			return;
		}
		root.dataset.bcxPopoverInit = '1';

		var trigger = root.querySelector( '.bcx-popover__trigger' );
		var panel = root.querySelector( '.bcx-popover__content' );
		if ( ! trigger || ! panel ) {
			return;
		}

		function open() {
			// Close any other open popovers on the page.
			document.querySelectorAll( '[data-bcx-popover] .bcx-popover__content:not([hidden])' ).forEach( function ( other ) {
				if ( other !== panel ) {
					other.hidden = true;
					var otherBtn = other.parentElement && other.parentElement.querySelector( '.bcx-popover__trigger' );
					if ( otherBtn ) {
						otherBtn.setAttribute( 'aria-expanded', 'false' );
					}
				}
			} );
			panel.hidden = false;
			trigger.setAttribute( 'aria-expanded', 'true' );
		}

		function close( restoreFocus ) {
			panel.hidden = true;
			trigger.setAttribute( 'aria-expanded', 'false' );
			if ( restoreFocus ) {
				trigger.focus();
			}
		}

		trigger.addEventListener( 'click', function () {
			if ( panel.hidden ) {
				open();
			} else {
				close( false );
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! panel.hidden && ! root.contains( e.target ) ) {
				close( false );
			}
		} );

		root.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && ! panel.hidden ) {
				e.preventDefault();
				close( true );
			}
		} );
	}

	function initAll() {
		document.querySelectorAll( '[data-bcx-popover]' ).forEach( initPopover );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
