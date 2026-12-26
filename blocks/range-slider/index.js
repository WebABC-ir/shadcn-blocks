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
	var __ = wp.i18n.__;

	registerBlockType( 'shadcn-blocks/range-slider', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;
			var min = Number( attrs.min || 0 );
			var max = Math.max( min + 1, Number( attrs.max || 100 ) );
			var v1 = Math.max( min, Math.min( max, Number( attrs.value || 0 ) ) );
			var v2 = Math.max( v1, Math.min( max, Number( attrs.valueMax || max ) ) );
			var startPct = attrs.mode === 'range' ? ( ( v1 - min ) / ( max - min ) ) * 100 : 0;
			var endPct = attrs.mode === 'range' ? ( ( v2 - min ) / ( max - min ) ) * 100 : ( ( v1 - min ) / ( max - min ) ) * 100;

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Slider Settings', 'shadcn-blocks' ), initialOpen: true },
						el( TextControl, { label: __( 'Label', 'shadcn-blocks' ), value: attrs.label, onChange: function ( v ) { setAttributes( { label: v } ); } } ),
						el( TextControl, { label: __( 'Description', 'shadcn-blocks' ), value: attrs.description, onChange: function ( v ) { setAttributes( { description: v } ); } } ),
						el( SelectControl, {
							label: __( 'Mode', 'shadcn-blocks' ),
							value: attrs.mode,
							options: [
								{ label: __( 'Single Value', 'shadcn-blocks' ), value: 'single' },
								{ label: __( 'Dual Range (Min / Max)', 'shadcn-blocks' ), value: 'range' }
							],
							onChange: function ( v ) { setAttributes( { mode: v } ); }
						} ),
						el( TextControl, { label: __( 'Min', 'shadcn-blocks' ), type: 'number', value: attrs.min, onChange: function ( v ) { setAttributes( { min: Number( v ) } ); } } ),
						el( TextControl, { label: __( 'Max', 'shadcn-blocks' ), type: 'number', value: attrs.max, onChange: function ( v ) { setAttributes( { max: Number( v ) } ); } } ),
						el( TextControl, { label: __( 'Step', 'shadcn-blocks' ), type: 'number', value: attrs.step, onChange: function ( v ) { setAttributes( { step: Number( v ) || 1 } ); } } ),
						el( TextControl, { label: __( 'Default Value', 'shadcn-blocks' ), type: 'number', value: attrs.value, onChange: function ( v ) { setAttributes( { value: Number( v ) } ); } } ),
						attrs.mode === 'range' && el( TextControl, { label: __( 'Default Max Value', 'shadcn-blocks' ), type: 'number', value: attrs.valueMax, onChange: function ( v ) { setAttributes( { valueMax: Number( v ) } ); } } ),
						el( TextControl, { label: __( 'Prefix (e.g. $)', 'shadcn-blocks' ), value: attrs.prefix, onChange: function ( v ) { setAttributes( { prefix: v } ); } } ),
						el( TextControl, { label: __( 'Suffix (e.g. %, km)', 'shadcn-blocks' ), value: attrs.suffix, onChange: function ( v ) { setAttributes( { suffix: v } ); } } ),
						el( ToggleControl, {
							label: __( 'WooCommerce Price Filter Mode', 'shadcn-blocks' ),
							help: __( 'Submits ?min_price & ?max_price to filter WooCommerce shop archives.', 'shadcn-blocks' ),
							checked: !! attrs.wcPriceFilter,
							onChange: function ( v ) { setAttributes( { wcPriceFilter: v, mode: v ? 'range' : attrs.mode } ); }
						} )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-rslider', style: { '--bcx-rs-start': startPct + '%', '--bcx-rs-end': endPct + '%' } } ),
					el( 'div', { className: 'bcx-rslider__header' },
						el( 'span', { className: 'bcx-rslider__label' }, attrs.label ),
						el( 'span', { className: 'bcx-rslider__output' },
							attrs.mode === 'range'
								? ( attrs.prefix + v1 + attrs.suffix + ' – ' + attrs.prefix + v2 + attrs.suffix )
								: ( attrs.prefix + v1 + attrs.suffix )
						)
					),
					el( 'div', { className: 'bcx-rslider__track-wrap' },
						el( 'div', { className: 'bcx-rslider__track' },
							el( 'div', { className: 'bcx-rslider__fill' } )
						)
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
