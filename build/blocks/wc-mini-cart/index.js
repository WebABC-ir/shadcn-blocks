(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-mini-cart', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-mc' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Mini Cart Settings', initialOpen: true },
            el(TextControl, { label: 'Trigger Label', value: a.label, onChange: function (v) { props.setAttributes({ label: v }); } }),
            el(TextControl, { label: 'Drawer Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(RangeControl, { label: 'Free Shipping Threshold (0 = hide)', value: a.freeShippingThreshold, min: 0, max: 1000, step: 5, onChange: function (v) { props.setAttributes({ freeShippingThreshold: v }); } }),
            el(ToggleControl, { label: 'Auto-open drawer on Add to Cart', checked: !!a.autoOpenOnAdd, onChange: function (v) { props.setAttributes({ autoOpenOnAdd: v }); } })
          )
        ),
        el('div', blockProps,
          el('span', { className: 'bcx-btn bcx-btn--outline bcx-wc-mc__trigger' },
            el('span', null, a.label || 'Cart'),
            el('span', { className: 'bcx-badge bcx-badge--primary' }, '2')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
