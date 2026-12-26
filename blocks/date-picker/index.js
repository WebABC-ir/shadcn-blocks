( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var __ = wp.i18n.__;

	registerBlockType( 'shadcn-blocks/date-picker', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Date Picker Settings', 'shadcn-blocks' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Label', 'shadcn-blocks' ),
							value: attrs.label,
							onChange: function ( v ) { setAttributes( { label: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Placeholder', 'shadcn-blocks' ),
							value: attrs.placeholder,
							onChange: function ( v ) { setAttributes( { placeholder: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Selection Mode', 'shadcn-blocks' ),
							value: attrs.mode,
							options: [
								{ label: __( 'Single Date', 'shadcn-blocks' ), value: 'single' },
								{ label: __( 'Date Range', 'shadcn-blocks' ), value: 'range' }
							],
							onChange: function ( v ) { setAttributes( { mode: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Form Field Name', 'shadcn-blocks' ),
							value: attrs.fieldName,
							onChange: function ( v ) { setAttributes( { fieldName: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Default Value (YYYY-MM-DD)', 'shadcn-blocks' ),
							value: attrs.defaultValue,
							onChange: function ( v ) { setAttributes( { defaultValue: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Minimum Date (YYYY-MM-DD)', 'shadcn-blocks' ),
							value: attrs.minDate,
							onChange: function ( v ) { setAttributes( { minDate: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Maximum Date (YYYY-MM-DD)', 'shadcn-blocks' ),
							value: attrs.maxDate,
							onChange: function ( v ) { setAttributes( { maxDate: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Week Starts On', 'shadcn-blocks' ),
							value: String( attrs.weekStartsOn || 0 ),
							options: [
								{ label: __( 'Sunday', 'shadcn-blocks' ), value: '0' },
								{ label: __( 'Monday', 'shadcn-blocks' ), value: '1' },
								{ label: __( 'Saturday', 'shadcn-blocks' ), value: '6' }
							],
							onChange: function ( v ) { setAttributes( { weekStartsOn: Number( v ) } ); }
						} ),
						el( TextControl, {
							label: __( 'Helper Text', 'shadcn-blocks' ),
							value: attrs.helperText,
							onChange: function ( v ) { setAttributes( { helperText: v } ); }
						} )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-datepicker' } ),
					attrs.label && el( 'span', { className: 'bcx-datepicker__label' }, attrs.label ),
					el(
						'div',
						{ className: 'bcx-datepicker__trigger' },
						el( 'span', { style: { opacity: 0.6 } }, '📅' ),
						el( 'span', { className: 'bcx-datepicker__display' + ( attrs.defaultValue ? '' : ' is-placeholder' ) }, attrs.defaultValue || attrs.placeholder )
					),
					attrs.helperText && el( 'p', { className: 'bcx-field-desc' }, attrs.helperText )
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
