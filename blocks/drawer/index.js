(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var InnerBlocks = wp.blockEditor.InnerBlocks;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/drawer', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-drawer-editor bcx-card bcx-card__inner' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Drawer Settings', initialOpen: true },
            el(TextControl, { label: 'Trigger Button Label', value: a.triggerLabel || '', onChange: function (v) { props.setAttributes({ triggerLabel: v }); } }),
            el(SelectControl, {
              label: 'Trigger Style',
              value: a.triggerVariant || 'outline',
              options: [
                { label: 'Primary', value: 'primary' },
                { label: 'Outline', value: 'outline' },
                { label: 'Ghost', value: 'ghost' }
              ],
              onChange: function (v) { props.setAttributes({ triggerVariant: v }); }
            }),
            el(SelectControl, {
              label: 'Slide-In Side (RTL-aware)',
              value: a.side || 'end',
              options: [
                { label: 'Inline End (Right LTR / Left RTL)', value: 'end' },
                { label: 'Inline Start (Left LTR / Right RTL)', value: 'start' },
                { label: 'Bottom Sheet', value: 'bottom' }
              ],
              onChange: function (v) { props.setAttributes({ side: v }); }
            }),
            el(TextControl, { label: 'Drawer Title', value: a.title || '', onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(TextControl, { label: 'Description', value: a.description || '', onChange: function (v) { props.setAttributes({ description: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '0.75rem' } },
            el('strong', null, 'Drawer: ' + (a.title || a.triggerLabel || 'Sheet')),
            el('span', { className: 'bcx-badge bcx-badge--secondary' }, a.side || 'end')
          ),
          el(InnerBlocks, null)
        )
      );
    },
    save: function () { return el(InnerBlocks.Content, null); }
  });
})(window.wp);
