(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var RangeControl = wp.components.RangeControl;

  wp.blocks.registerBlockType('shadcn-blocks/skeleton', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-skeleton-group bcx-skeleton-group--' + (a.variant || 'card') });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Skeleton Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Variant',
              value: a.variant,
              options: [
                { label: 'Card', value: 'card' },
                { label: 'Text', value: 'text' },
                { label: 'Avatar', value: 'avatar' },
                { label: 'Table', value: 'table' }
              ],
              onChange: function (v) { props.setAttributes({ variant: v }); }
            }),
            el(RangeControl, { label: 'Lines', value: a.lines, min: 1, max: 10, onChange: function (v) { props.setAttributes({ lines: v }); } })
          )
        ),
        el('div', blockProps,
          a.variant === 'card' ? el('div', { className: 'bcx-skeleton bcx-skeleton--media' }) : null,
          el('div', { className: 'bcx-skeleton', style: { inlineSize: '100%' } }),
          el('div', { className: 'bcx-skeleton', style: { inlineSize: '65%' } })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
