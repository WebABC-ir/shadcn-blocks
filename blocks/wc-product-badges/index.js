(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-product-badges', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-badges' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Badge Rules', initialOpen: true },
            el(RangeControl, { label: 'New Arrival Window (days)', value: a.newDays, min: 0, max: 90, onChange: function (v) { props.setAttributes({ newDays: v }); } }),
            el(RangeControl, { label: 'Low Stock Threshold', value: a.lowStockThreshold, min: 1, max: 25, onChange: function (v) { props.setAttributes({ lowStockThreshold: v }); } }),
            el(RangeControl, { label: 'Max Badges Displayed', value: a.maxBadges, min: 1, max: 5, onChange: function (v) { props.setAttributes({ maxBadges: v }); } })
          )
        ),
        el('div', blockProps,
          el('span', { className: 'bcx-badge bcx-badge--destructive' }, '-25%'),
          el('span', { className: 'bcx-badge bcx-badge--primary' }, 'New'),
          el('span', { className: 'bcx-badge bcx-badge--secondary' }, 'Only 3 left')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
