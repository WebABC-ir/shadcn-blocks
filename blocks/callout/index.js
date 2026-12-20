(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;

  wp.blocks.registerBlockType('shadcn-blocks/callout', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-callout bcx-callout--' + (a.variant || 'info') });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Callout Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Variant',
              value: a.variant,
              options: [
                { label: 'Info', value: 'info' },
                { label: 'Tip', value: 'tip' },
                { label: 'Success', value: 'success' },
                { label: 'Warning', value: 'warning' },
                { label: 'Destructive', value: 'destructive' }
              ],
              onChange: function (v) { props.setAttributes({ variant: v }); }
            }),
            el(TextControl, { label: 'Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } }),
            el(TextareaControl, { label: 'Content', value: a.content, onChange: function (v) { props.setAttributes({ content: v }); } })
          )
        ),
        el('aside', blockProps,
          a.title ? el('p', { className: 'bcx-callout__title' }, a.title) : null,
          el('div', { className: 'bcx-callout__body' }, a.content)
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
