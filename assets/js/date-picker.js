( function () {
	'use strict';

	function toIso( y, m, d ) {
		return y + '-' + String( m + 1 ).padStart( 2, '0' ) + '-' + String( d ).padStart( 2, '0' );
	}

	function parseIso( str ) {
		if ( ! /^\d{4}-\d{2}-\d{2}$/.test( str || '' ) ) {
			return null;
		}
		var parts = str.split( '-' );
		return new Date( Number( parts[0] ), Number( parts[1] ) - 1, Number( parts[2] ) );
	}

	function initDatePicker( root ) {
		if ( root.dataset.bcxDatepickerInit ) {
			return;
		}
		root.dataset.bcxDatepickerInit = '1';

		var trigger = root.querySelector( '.bcx-datepicker__trigger' );
		var display = root.querySelector( '.bcx-datepicker__display' );
		var input = root.querySelector( '.bcx-datepicker__input' );
		var popover = root.querySelector( '.bcx-datepicker__popover' );
		var monthEl = root.querySelector( '.bcx-datepicker__month' );
		var weekdaysEl = root.querySelector( '.bcx-datepicker__weekdays' );
		var gridEl = root.querySelector( '.bcx-datepicker__grid' );

		if ( ! trigger || ! popover || ! gridEl ) {
			return;
		}

		var mode = root.dataset.mode === 'range' ? 'range' : 'single';
		var minIso = root.dataset.min || '';
		var maxIso = root.dataset.max || '';
		var weekStart = Number( root.dataset.weekStart || 0 );
		var placeholder = root.dataset.placeholder || '';
		var locale = root.dataset.locale || undefined;

		var now = new Date();
		var todayIso = toIso( now.getFullYear(), now.getMonth(), now.getDate() );
		var startIso = '';
		var endIso = '';

		if ( input && input.value ) {
			var split = input.value.split( ' to ' );
			if ( parseIso( split[0] ) ) {
				startIso = split[0];
			}
			if ( mode === 'range' && split[1] && parseIso( split[1] ) ) {
				endIso = split[1];
			}
		}

		var initialDate = parseIso( startIso ) || now;
		var viewYear = initialDate.getFullYear();
		var viewMonth = initialDate.getMonth();

		var monthFmt;
		var dayFmt;
		var weekdayFmt;
		try {
			monthFmt = new Intl.DateTimeFormat( locale, { month: 'long', year: 'numeric' } );
			dayFmt = new Intl.DateTimeFormat( locale, { month: 'short', day: 'numeric', year: 'numeric' } );
			weekdayFmt = new Intl.DateTimeFormat( locale, { weekday: 'narrow' } );
		} catch ( e ) {
			monthFmt = new Intl.DateTimeFormat( undefined, { month: 'long', year: 'numeric' } );
			dayFmt = new Intl.DateTimeFormat( undefined, { month: 'short', day: 'numeric', year: 'numeric' } );
			weekdayFmt = new Intl.DateTimeFormat( undefined, { weekday: 'narrow' } );
		}

		if ( weekdaysEl ) {
			weekdaysEl.textContent = '';
			for ( var w = 0; w < 7; w++ ) {
				var refDay = new Date( 2024, 0, 7 + ( ( weekStart + w ) % 7 ) );
				var span = document.createElement( 'span' );
				span.textContent = weekdayFmt.format( refDay );
				weekdaysEl.appendChild( span );
			}
		}

		function syncDisplay() {
			var isoVal = '';
			var textVal = placeholder;

			if ( startIso ) {
				var d1 = parseIso( startIso );
				if ( mode === 'range' && endIso ) {
					var d2 = parseIso( endIso );
					isoVal = startIso + ' to ' + endIso;
					textVal = dayFmt.format( d1 ) + ' – ' + dayFmt.format( d2 );
				} else {
					isoVal = startIso;
					textVal = dayFmt.format( d1 );
				}
			}

			if ( input ) {
				input.value = isoVal;
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}
			if ( display ) {
				display.textContent = textVal;
				display.classList.toggle( 'is-placeholder', ! isoVal );
			}
			root.dispatchEvent( new CustomEvent( 'shadcn:date-change', {
				bubbles: true,
				detail: { value: isoVal, start: startIso, end: endIso }
			} ) );
		}

		function renderMonth() {
			if ( monthEl ) {
				monthEl.textContent = monthFmt.format( new Date( viewYear, viewMonth, 1 ) );
			}
			gridEl.textContent = '';

			var firstDay = new Date( viewYear, viewMonth, 1 ).getDay();
			var offset = ( firstDay - weekStart + 7 ) % 7;
			var daysInMonth = new Date( viewYear, viewMonth + 1, 0 ).getDate();

			for ( var i = 0; i < offset; i++ ) {
				gridEl.appendChild( document.createElement( 'span' ) );
			}

			for ( var d = 1; d <= daysInMonth; d++ ) {
				var iso = toIso( viewYear, viewMonth, d );
				var btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = 'bcx-datepicker__day';
				btn.textContent = String( d );
				btn.dataset.iso = iso;

				if ( iso === todayIso ) {
					btn.classList.add( 'is-today' );
				}
				if ( iso === startIso || iso === endIso ) {
					btn.classList.add( 'is-selected' );
					btn.setAttribute( 'aria-pressed', 'true' );
				} else if ( mode === 'range' && startIso && endIso && iso > startIso && iso < endIso ) {
					btn.classList.add( 'is-in-range' );
				}

				if ( ( minIso && iso < minIso ) || ( maxIso && iso > maxIso ) ) {
					btn.disabled = true;
				}

				btn.addEventListener( 'click', ( function ( chosen ) {
					return function () {
						if ( mode === 'single' ) {
							startIso = chosen;
							endIso = '';
							syncDisplay();
							renderMonth();
							close( true );
						} else {
							if ( ! startIso || ( startIso && endIso ) ) {
								startIso = chosen;
								endIso = '';
							} else if ( chosen < startIso ) {
								endIso = startIso;
								startIso = chosen;
							} else {
								endIso = chosen;
							}
							syncDisplay();
							renderMonth();
							if ( startIso && endIso ) {
								close( true );
							}
						}
					};
				} )( iso ) );

				gridEl.appendChild( btn );
			}
		}

		function open() {
			renderMonth();
			popover.hidden = false;
			trigger.setAttribute( 'aria-expanded', 'true' );
		}

		function close( restoreFocus ) {
			popover.hidden = true;
			trigger.setAttribute( 'aria-expanded', 'false' );
			if ( restoreFocus ) {
				trigger.focus();
			}
		}

		trigger.addEventListener( 'click', function () {
			if ( popover.hidden ) {
				open();
			} else {
				close( false );
			}
		} );

		root.querySelectorAll( '.bcx-datepicker__nav-btn' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var dir = Number( btn.dataset.dir || 0 );
				viewMonth += dir;
				if ( viewMonth < 0 ) {
					viewMonth = 11;
					viewYear -= 1;
				} else if ( viewMonth > 11 ) {
					viewMonth = 0;
					viewYear += 1;
				}
				renderMonth();
			} );
		} );

		root.querySelectorAll( '.bcx-datepicker__action' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				if ( btn.dataset.action === 'today' ) {
					viewYear = now.getFullYear();
					viewMonth = now.getMonth();
					startIso = todayIso;
					endIso = '';
					syncDisplay();
					renderMonth();
				} else if ( btn.dataset.action === 'clear' ) {
					startIso = '';
					endIso = '';
					syncDisplay();
					renderMonth();
				}
			} );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! popover.hidden && ! root.contains( e.target ) ) {
				close( false );
			}
		} );

		root.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && ! popover.hidden ) {
				e.preventDefault();
				close( true );
			}
		} );

		if ( startIso ) {
			syncDisplay();
		}
	}

	function initAll() {
		document.querySelectorAll( '[data-bcx-datepicker]' ).forEach( initDatePicker );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
