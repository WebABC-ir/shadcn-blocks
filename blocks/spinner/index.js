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

	registerBlockType( 'shadcn-blocks/spinner', {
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
						{ title: __( 'Spinner Settings', 'shadcn-blocks' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Size', 'shadcn-blocks' ),
							value: attrs.size,
							options: [
								{ label: 'SM', value: 'sm' },
								{ label: 'MD', value: 'md' },
								{ label: 'LG', value: 'lg' },
								{ label: 'XL', value: 'xl' }
							],
							onChange: function ( v ) { setAttributes( { size: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Variant', 'shadcn-blocks' ),
							value: attrs.variant,
							options: [
								{ label: __( 'Inline', 'shadcn-blocks' ), value: 'inline' },
								{ label: __( 'Badge Pill', 'shadcn-blocks' ), value: 'badge' },
								{ label: __( 'Card', 'shadcn-blocks' ), value: 'card' }
							],
							onChange: function ( v ) { setAttributes( { variant: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Alignment', 'shadcn-blocks' ),
							value: attrs.align,
							options: [
								{ label: __( 'Start', 'shadcn-blocks' ), value: 'start' },
								{ label: __( 'Center', 'shadcn-blocks' ), value: 'center' },
								{ label: __( 'End', 'shadcn-blocks' ), value: 'end' }
							],
							onChange: function ( v ) { setAttributes( { align: v } ); }
						} ),
						el( ToggleControl, {
							label: __( 'Show Label', 'shadcn-blocks' ),
							checked: !! attrs.showLabel,
							onChange: function ( v ) { setAttributes( { showLabel: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Label / Screen Reader Text', 'shadcn-blocks' ),
							value: attrs.label,
							onChange: function ( v ) { setAttributes( { label: v } ); }
						} )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-spinner-block bcx-spinner-block--' + attrs.variant + ' bcx-spinner-block--align-' + attrs.align } ),
					el( 'span', { className: 'bcx-spinner-block__inner' },
						el( 'span', { className: 'bcx-spinner' } ),
						attrs.showLabel && attrs.label && el( 'span', { className: 'bcx-spinner-block__label' }, attrs.label )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
