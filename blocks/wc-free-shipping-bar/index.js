(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-free-shipping-bar', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-ship' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Free Shipping Goal', initialOpen: true },
            el(RangeControl, { label: 'Threshold Amount', value: a.threshold, min: 1, max: 2000, step: 5, onChange: function (v) { props.setAttributes({ threshold: v }); } }),
            el(TextControl, { label: 'Remaining Message ({amount})', value: a.remainingText, onChange: function (v) { props.setAttributes({ remainingText: v }); } }),
            el(TextControl, { label: 'Unlocked Message', value: a.unlockedText, onChange: function (v) { props.setAttributes({ unlockedText: v }); } })
          )
        ),
        el('div', blockProps,
          el('p', { className: 'bcx-wc-ship__text' }, (a.remainingText || '').replace('{amount}', '$35.00')),
          el('div', { className: 'bcx-wc-ship__track' },
            el('div', { className: 'bcx-wc-ship__fill', style: { inlineSize: '65%' } })
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
