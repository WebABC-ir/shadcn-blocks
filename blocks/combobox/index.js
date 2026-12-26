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
	var Button = wp.components.Button;
	var __ = wp.i18n.__;

	registerBlockType( 'shadcn-blocks/combobox', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;
			var items = Array.isArray( attrs.items ) ? attrs.items : [];

			function updateItem( index, key, val ) {
				setAttributes( {
					items: items.map( function ( item, i ) {
						if ( i !== index ) { return item; }
						var copy = Object.assign( {}, item );
						copy[ key ] = val;
						return copy;
					} )
				} );
			}

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Combobox Settings', 'shadcn-blocks' ), initialOpen: true },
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
						el( TextControl, {
							label: __( 'Search Placeholder', 'shadcn-blocks' ),
							value: attrs.searchPlaceholder,
							onChange: function ( v ) { setAttributes( { searchPlaceholder: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Empty State Text', 'shadcn-blocks' ),
							value: attrs.emptyText,
							onChange: function ( v ) { setAttributes( { emptyText: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Options Source', 'shadcn-blocks' ),
							value: attrs.source,
							options: [
								{ label: __( 'Custom Items', 'shadcn-blocks' ), value: 'custom' },
								{ label: __( 'Post Categories', 'shadcn-blocks' ), value: 'category' },
								{ label: __( 'Post Tags', 'shadcn-blocks' ), value: 'post_tag' }
							],
							onChange: function ( v ) { setAttributes( { source: v } ); }
						} ),
						el( ToggleControl, {
							label: __( 'Navigate to URL on select', 'shadcn-blocks' ),
							checked: !! attrs.navigateOnSelect,
							onChange: function ( v ) { setAttributes( { navigateOnSelect: v } ); }
						} ),
						el( TextControl, {
							label: __( 'Hidden Input Name (optional)', 'shadcn-blocks' ),
							value: attrs.fieldName,
							onChange: function ( v ) { setAttributes( { fieldName: v } ); }
						} )
					),
					attrs.source === 'custom' && el(
						PanelBody,
						{ title: __( 'Custom Options', 'shadcn-blocks' ), initialOpen: false },
						items.map( function ( item, i ) {
							return el(
								'div',
								{ key: i, style: { paddingBottom: '12px', marginBottom: '12px', borderBottom: '1px solid #e5e7eb' } },
								el( TextControl, {
									label: __( 'Label', 'shadcn-blocks' ),
									value: item.label || '',
									onChange: function ( v ) { updateItem( i, 'label', v ); }
								} ),
								el( TextControl, {
									label: __( 'Value', 'shadcn-blocks' ),
									value: item.value || '',
									onChange: function ( v ) { updateItem( i, 'value', v ); }
								} ),
								el( TextControl, {
									label: __( 'URL (optional)', 'shadcn-blocks' ),
									value: item.url || '',
									onChange: function ( v ) { updateItem( i, 'url', v ); }
								} ),
								el( Button, {
									isDestructive: true,
									isSmall: true,
									onClick: function () {
										setAttributes( { items: items.filter( function ( _, idx ) { return idx !== i; } ) } );
									}
								}, __( 'Remove', 'shadcn-blocks' ) )
							);
						} ),
						el( Button, {
							variant: 'secondary',
							onClick: function () {
								setAttributes( { items: items.concat( [ { label: 'Option ' + ( items.length + 1 ), value: 'option-' + ( items.length + 1 ), url: '' } ] ) } );
							}
						}, __( 'Add Option', 'shadcn-blocks' ) )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'bcx-combobox' } ),
					attrs.label && el( 'span', { className: 'bcx-combobox__label' }, attrs.label ),
					el(
						'div',
						{ className: 'bcx-combobox__trigger' },
						el( 'span', { className: 'bcx-combobox__value' }, attrs.placeholder ),
						el( 'span', { style: { opacity: 0.55 } }, '↕' )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
