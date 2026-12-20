(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/kbd', {
    edit: function (props) {
      var a = props.attributes;
      var parts = (a.keys || '').split('+').map(function (s) { return s.trim(); }).filter(Boolean);
      var blockProps = useBlockProps({ className: 'bcx-kbd-group' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Shortcut Settings', initialOpen: true },
            el(TextControl, { label: 'Keys (use + to separate)', value: a.keys, onChange: function (v) { props.setAttributes({ keys: v }); } }),
            el(TextControl, { label: 'Description Label', value: a.label, onChange: function (v) { props.setAttributes({ label: v }); } })
          )
        ),
        el('span', blockProps,
          parts.map(function (k, i) { return el('kbd', { key: i, className: 'bcx-kbd' }, k); }),
          a.label ? el('span', { className: 'bcx-kbd-label' }, a.label) : null
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
