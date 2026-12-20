(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/before-after', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-before-after', style: { '--bcx-ba-pos': (a.initial || 50) + '%' } });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Comparison Images', initialOpen: true },
            el(TextControl, { label: 'Before Image URL', value: a.beforeUrl, onChange: function (v) { props.setAttributes({ beforeUrl: v }); } }),
            el(TextControl, { label: 'Before Alt Text', value: a.beforeAlt, onChange: function (v) { props.setAttributes({ beforeAlt: v }); } }),
            el(TextControl, { label: 'After Image URL', value: a.afterUrl, onChange: function (v) { props.setAttributes({ afterUrl: v }); } }),
            el(TextControl, { label: 'After Alt Text', value: a.afterAlt, onChange: function (v) { props.setAttributes({ afterAlt: v }); } }),
            el(RangeControl, { label: 'Initial Split (%)', value: a.initial, min: 0, max: 100, onChange: function (v) { props.setAttributes({ initial: v }); } })
          )
        ),
        el('div', blockProps,
          a.beforeUrl && a.afterUrl
            ? el('span', { style: { fontSize: '0.875rem', color: 'var(--muted-foreground)' } }, 'Before / After slider preview ready')
            : el('p', { style: { padding: '2rem', textAlign: 'center', margin: 0, color: 'var(--muted-foreground)' } }, 'Add Before and After image URLs in block settings.')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
