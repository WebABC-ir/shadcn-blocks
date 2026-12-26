( function () {
	'use strict';

	function initRangeSlider( root ) {
		if ( root.dataset.bcxRsliderInit ) {
			return;
		}
		root.dataset.bcxRsliderInit = '1';

		var mode = root.dataset.bcxRslider === 'range' ? 'range' : 'single';
		var min = parseFloat( root.dataset.min || '0' );
		var max = parseFloat( root.dataset.max || '100' );
		var step = parseFloat( root.dataset.step || '1' );
		var prefix = root.dataset.prefix || '';
		var suffix = root.dataset.suffix || '';
		var minInput = root.querySelector( '.bcx-rslider__input--min' );
		var maxInput = root.querySelector( '.bcx-rslider__input--max' );
		var output = root.querySelector( '.bcx-rslider__output' );
		var applyBtn = root.querySelector( '[data-bcx-rs-apply]' );

		if ( ! minInput ) {
			return;
		}

		function fmt( n ) {
			var s = Number.isInteger( n ) ? String( n ) : String( Number( n.toFixed( 2 ) ) );
			return prefix + s + suffix;
		}

		function sync( active ) {
			var v1 = parseFloat( minInput.value );
			var v2 = maxInput ? parseFloat( maxInput.value ) : max;

			if ( mode === 'range' && maxInput ) {
				if ( v1 > v2 - step ) {
					if ( active === 'min' ) {
						v1 = Math.max( min, v2 - step );
						minInput.value = String( v1 );
					} else {
						v2 = Math.min( max, v1 + step );
						maxInput.value = String( v2 );
					}
				}
			}

			var span = Math.max( 0.0001, max - min );
			var startPct = mode === 'range' ? ( ( v1 - min ) / span ) * 100 : 0;
			var endPct = mode === 'range' ? ( ( v2 - min ) / span ) * 100 : ( ( v1 - min ) / span ) * 100;

			root.style.setProperty( '--bcx-rs-start', startPct.toFixed( 2 ) + '%' );
			root.style.setProperty( '--bcx-rs-end', endPct.toFixed( 2 ) + '%' );

			if ( output ) {
				output.textContent = mode === 'range' ? ( fmt( v1 ) + ' – ' + fmt( v2 ) ) : fmt( v1 );
			}

			root.dispatchEvent( new CustomEvent( 'shadcn:slider-change', {
				bubbles: true,
				detail: mode === 'range' ? { min: v1, max: v2 } : { value: v1 }
			} ) );
		}

		minInput.addEventListener( 'input', function () { sync( 'min' ); } );
		if ( maxInput ) {
			maxInput.addEventListener( 'input', function () { sync( 'max' ); } );
		}

		if ( applyBtn && root.dataset.wcPriceFilter === '1' ) {
			applyBtn.addEventListener( 'click', function () {
				var url = new URL( window.location.href );
				url.searchParams.set( 'min_price', minInput.value );
				if ( maxInput ) {
					url.searchParams.set( 'max_price', maxInput.value );
				}
				url.searchParams.delete( 'paged' );
				window.location.assign( url.toString() );
			} );
		}

		sync( 'min' );
	}

	function initAll() {
		document.querySelectorAll( '[data-bcx-rslider]' ).forEach( initRangeSlider );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
