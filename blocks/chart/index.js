( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;
	var Button = wp.components.Button;
	var __ = wp.i18n.__;

	registerBlockType( 'shadcn-blocks/chart', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;
			var data = Array.isArray( attrs.data ) ? attrs.data : [];

			function updateRow( index, key, val ) {
				var next = data.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					var copy = Object.assign( {}, item );
					copy[ key ] = key === 'label' ? val : Number( val || 0 );
					return copy;
				} );
				setAttributes( { data: next } );
			}

			function addRow() {
				setAttributes( {
					data: data.concat( [ { label: 'Item ' + ( data.length + 1 ), value: 100, value2: 60 } ] )
				} );
			}

			function removeRow( index ) {
				setAttributes( {
					data: data.filter( function ( _, i ) { return i !== index; } )
				} );
			}

			var maxVal = Math.max.apply( null, data.map( function ( d ) { return Math.max( Number( d.value ) || 0, Number( d.value2 ) || 0 ); } ).concat( [ 1 ] ) );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Chart Settings', 'shadcn-blocks' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Chart Type', 'shadcn-blocks' ),
							value: attrs.chartType,
							options: [
								{ label: __( 'Bar', 'shadcn-blocks' ), value: 'bar' },
								{ label: __( 'Line', 'shadcn-blocks' ), value: 'line' },
								{ label: __( 'Area', 'shadcn-blocks' ), value: 'area' },
								{ label: __( 'Donut', 'shadcn-blocks' ), value: 'donut' }
							],
							onChange: function ( v ) { setAttributes( { chartType: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Title', 'shadcn-blocks' ),
							value: attrs.title,
							onChange: function ( v ) { setAttributes( { title: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Description', 'shadcn-blocks' ),
							value: attrs.description,
							onChange: function ( v ) { setAttributes( { description: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Unit (e.g. $, %, k)', 'shadcn-blocks' ),
							value: attrs.unit,
							onChange: function ( v ) { setAttributes( { unit: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Unit Position', 'shadcn-blocks' ),
							value: attrs.unitPosition,
							options: [
								{ label: __( 'Suffix (100%)', 'shadcn-blocks' ), value: 'suffix' },
								{ label: __( 'Prefix ($100)', 'shadcn-blocks' ), value: 'prefix' }
							],
							onChange: function ( v ) { setAttributes( { unitPosition: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Series 1 Label', 'shadcn-blocks' ),
							value: attrs.series1Label,
							onChange: function ( v ) { setAttributes( { series1Label: v } ); }
						} ),
						attrs.chartType !== 'donut' && el( TextControl, {
							label: __( 'Series 2 Label (optional)', 'shadcn-blocks' ),
							value: attrs.series2Label,
							onChange: function ( v ) { setAttributes( { series2Label: v } ); }
						} ),
						el( RangeControl, {
							label: __( 'Height (px)', 'shadcn-blocks' ),
							value: attrs.height,
							min: 180,
							max: 480,
							onChange: function ( v ) { setAttributes( { height: v } ); }
						} ),
						el( ToggleControl, {
							label: __( 'Show Legend', 'shadcn-blocks' ),
							checked: !! attrs.showLegend,
							onChange: function ( v ) { setAttributes( { showLegend: v } ); }
						} ),
						attrs.chartType !== 'donut' && el( ToggleControl, {
							label: __( 'Show Gridlines', 'shadcn-blocks' ),
							checked: !! attrs.showGrid,
							onChange: function ( v ) { setAttributes( { showGrid: v } ); }
						} ),
						attrs.chartType !== 'donut' && el( ToggleControl, {
							label: __( 'Show Value Labels', 'shadcn-blocks' ),
							checked: !! attrs.showValues,
							onChange: function ( v ) { setAttributes( { showValues: v } ); }
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Data Points', 'shadcn-blocks' ), initialOpen: false },
						data.map( function ( item, i ) {
							return el(
								'div',
								{ key: i, style: { paddingBottom: '12px', marginBottom: '12px', borderBottom: '1px solid #e5e7eb' } },
								el( TextControl, {
									label: __( 'Label', 'shadcn-blocks' ),
									value: item.label || '',
									onChange: function ( v ) { updateRow( i, 'label', v ); }
								} ),
								el( TextControl, {
									label: __( 'Value', 'shadcn-blocks' ),
									type: 'number',
									value: item.value,
									onChange: function ( v ) { updateRow( i, 'value', v ); }
								} ),
								attrs.series2Label && attrs.chartType !== 'donut' && el( TextControl, {
									label: __( 'Value 2', 'shadcn-blocks' ),
									type: 'number',
									value: item.value2,
									onChange: function ( v ) { updateRow( i, 'value2', v ); }
								} ),
								el( Button, { isDestructive: true, isSmall: true, onClick: function () { removeRow( i ); } }, __( 'Remove', 'shadcn-blocks' ) )
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addRow }, __( 'Add Data Point', 'shadcn-blocks' ) )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-chart' } ),
					el( 'div', { className: 'bcx-chart__header' },
						attrs.title && el( 'div', { className: 'bcx-chart__title' }, attrs.title ),
						attrs.description && el( 'div', { className: 'bcx-chart__desc' }, attrs.description )
					),
					el(
						'div',
						{ style: { display: 'flex', alignItems: 'flex-end', gap: '8px', height: '140px', padding: '12px 0' } },
						data.map( function ( d, i ) {
							var pct = Math.max( 6, Math.round( ( ( Number( d.value ) || 0 ) / maxVal ) * 100 ) );
							return el(
								'div',
								{ key: i, style: { flex: 1, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '6px', height: '100%', justifyContent: 'flex-end' } },
								el( 'div', { style: { width: '100%', maxWidth: '36px', height: pct + '%', background: 'var(--chart-1, #e76e50)', borderRadius: '4px 4px 0 0' } } ),
								el( 'span', { style: { fontSize: '11px', color: 'var(--muted-foreground)' } }, d.label )
							);
						} )
					),
					el( 'div', { style: { fontSize: '12px', color: 'var(--muted-foreground)' } },
						__( 'Type: ', 'shadcn-blocks' ) + attrs.chartType.toUpperCase() + ' · ' + data.length + ' ' + __( 'points', 'shadcn-blocks' )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
