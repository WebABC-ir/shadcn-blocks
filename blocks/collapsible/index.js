(function () {
	var wp = window.wp || {};
	if (!wp.blocks || !wp.element || !wp.blockEditor || !wp.components) return;
	var el = wp.element.createElement;
	var __ = wp.i18n ? wp.i18n.__ : function (s) { return s; };
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var SelectControl = wp.components.SelectControl;

	wp.blocks.registerBlockType('shadcn-blocks/collapsible', {
		edit: function (props) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __('Collapsible Settings', 'shadcn-blocks'), initialOpen: true },
						el(TextControl, {
							label: __('Trigger Title', 'shadcn-blocks'),
							value: a.title || '',
							onChange: function (v) { set({ title: v }); },
						}),
						el(TextControl, {
							label: __('Optional Badge', 'shadcn-blocks'),
							value: a.badge || '',
							onChange: function (v) { set({ badge: v }); },
						}),
						el(SelectControl, {
							label: __('Variant', 'shadcn-blocks'),
							value: a.variant || 'card',
							options: [
								{ label: __('Card', 'shadcn-blocks'), value: 'card' },
								{ label: __('Bordered', 'shadcn-blocks'), value: 'bordered' },
								{ label: __('Ghost', 'shadcn-blocks'), value: 'ghost' },
							],
							onChange: function (v) { set({ variant: v }); },
						}),
						el(ToggleControl, {
							label: __('Open by Default', 'shadcn-blocks'),
							checked: !!a.defaultOpen,
							onChange: function (v) { set({ defaultOpen: v }); },
						})
					)
				),
				el(
					'div',
					useBlockProps({ className: 'bcx-collapsible bcx-collapsible--' + (a.variant || 'card') }),
					el(
						'div',
						{ className: 'bcx-collapsible__trigger' },
						el('span', { className: 'bcx-collapsible__title-wrap' },
							el('strong', null, a.title || __('Show additional options', 'shadcn-blocks')),
							a.badge ? el('span', { className: 'bcx-badge bcx-badge--secondary' }, a.badge) : null
						),
						el('span', { className: 'bcx-collapsible__chevron' }, '⌄')
					),
					el(
						'div',
						{ className: 'bcx-collapsible__content' },
						el(InnerBlocks, { template: [['core/paragraph', { placeholder: __('Add collapsible content (shipping details, coupon code, specs)...', 'shadcn-blocks') }]] })
					)
				)
			);
		},
		save: function () {
			return el(InnerBlocks.Content);
		},
	});
})();
