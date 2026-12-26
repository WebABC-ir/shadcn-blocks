( function () {
	'use strict';

	function initChart( root ) {
		if ( root.dataset.bcxChartInit ) {
			return;
		}
		root.dataset.bcxChartInit = '1';

		var canvas = root.querySelector( '.bcx-chart__canvas' );
		var tooltip = root.querySelector( '.bcx-chart__tooltip' );
		if ( ! canvas || ! tooltip ) {
			return;
		}

		function showTooltip( target ) {
			var label = target.getAttribute( 'data-label' ) || '';
			var series = target.getAttribute( 'data-series' ) || '';
			var value = target.getAttribute( 'data-value' ) || '';
			var color = target.getAttribute( 'data-color' ) || 'var(--chart-1)';

			tooltip.textContent = '';

			var heading = document.createElement( 'div' );
			heading.style.fontWeight = '600';
			heading.textContent = label;
			tooltip.appendChild( heading );

			var row = document.createElement( 'div' );
			row.className = 'bcx-chart__tooltip-row';

			var swatch = document.createElement( 'span' );
			swatch.className = 'bcx-chart__swatch';
			swatch.style.backgroundColor = color;
			row.appendChild( swatch );

			var text = document.createElement( 'span' );
			text.textContent = ( series && series !== label ? series + ': ' : '' ) + value;
			row.appendChild( text );

			tooltip.appendChild( row );
			tooltip.hidden = false;

			var canvasRect = canvas.getBoundingClientRect();
			var targetRect = target.getBoundingClientRect();
			var x = targetRect.left - canvasRect.left + ( targetRect.width / 2 );
			var y = targetRect.top - canvasRect.top;

			tooltip.style.insetInlineStart = Math.max( 48, Math.min( canvasRect.width - 48, x ) ) + 'px';
			tooltip.style.insetBlockStart = Math.max( 28, y ) + 'px';
		}

		function hideTooltip() {
			tooltip.hidden = true;
		}

		var hits = root.querySelectorAll( '.bcx-chart__hit' );
		hits.forEach( function ( hit ) {
			hit.addEventListener( 'mouseenter', function () { showTooltip( hit ); } );
			hit.addEventListener( 'focus', function () { showTooltip( hit ); } );
			hit.addEventListener( 'mouseleave', hideTooltip );
			hit.addEventListener( 'blur', hideTooltip );
		} );
	}

	function initAll() {
		document.querySelectorAll( '[data-bcx-chart]' ).forEach( initChart );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
