( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var __ = wp.i18n.__;

	registerBlockType( 'shadcn-blocks/popover', {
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
						{ title: __( 'Popover Settings', 'shadcn-blocks' ), initialOpen: true },
						el( TextControl, { label: __( 'Trigger Label', 'shadcn-blocks' ), value: attrs.triggerLabel, onChange: function ( v ) { setAttributes( { triggerLabel: v } ); } } ),
						el( SelectControl, {
							label: __( 'Trigger Style', 'shadcn-blocks' ),
							value: attrs.triggerVariant,
							options: [
								{ label: __( 'Outline', 'shadcn-blocks' ), value: 'outline' },
								{ label: __( 'Primary', 'shadcn-blocks' ), value: 'default' },
								{ label: __( 'Secondary', 'shadcn-blocks' ), value: 'secondary' },
								{ label: __( 'Ghost', 'shadcn-blocks' ), value: 'ghost' }
							],
							onChange: function ( v ) { setAttributes( { triggerVariant: v } ); }
						} ),
						el( TextControl, { label: __( 'Header Title', 'shadcn-blocks' ), value: attrs.title, onChange: function ( v ) { setAttributes( { title: v } ); } } ),
						el( TextControl, { label: __( 'Header Description', 'shadcn-blocks' ), value: attrs.description, onChange: function ( v ) { setAttributes( { description: v } ); } } ),
						el( SelectControl, {
							label: __( 'Placement Side', 'shadcn-blocks' ),
							value: attrs.side,
							options: [
								{ label: __( 'Bottom', 'shadcn-blocks' ), value: 'bottom' },
								{ label: __( 'Top', 'shadcn-blocks' ), value: 'top' },
								{ label: __( 'Inline Start', 'shadcn-blocks' ), value: 'start' },
								{ label: __( 'Inline End', 'shadcn-blocks' ), value: 'end' }
							],
							onChange: function ( v ) { setAttributes( { side: v } ); }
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
						el( TextControl, { label: __( 'Panel Width (e.g. 20rem)', 'shadcn-blocks' ), value: attrs.width, onChange: function ( v ) { setAttributes( { width: v } ); } } )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-popover', style: { display: 'block' } } ),
					el( 'span', { className: 'bcx-btn bcx-btn--outline bcx-btn--sm', style: { marginBottom: '0.5rem' } }, attrs.triggerLabel ),
					el(
						'div',
						{ style: { border: '1px solid var(--border)', borderRadius: '0.75rem', padding: '0.875rem', background: 'var(--card)', maxWidth: attrs.width || '20rem' } },
						attrs.title && el( 'div', { className: 'bcx-popover__title' }, attrs.title ),
						attrs.description && el( 'p', { className: 'bcx-popover__desc', style: { marginBottom: '0.5rem' } }, attrs.description ),
						el( InnerBlocks, { templateLock: false } )
					)
				)
			);
		},
		save: function () {
			return wp.element.createElement( wp.blockEditor.InnerBlocks.Content );
		}
	} );
} )( window.wp );
