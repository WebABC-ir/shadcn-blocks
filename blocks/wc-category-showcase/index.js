(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-category-showcase', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-cats-wrap' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Category Query', initialOpen: true },
            el(RangeControl, { label: 'Columns', value: a.columns, min: 1, max: 6, onChange: function (v) { props.setAttributes({ columns: v }); } }),
            el(RangeControl, { label: 'Max Categories', value: a.limit, min: 1, max: 24, onChange: function (v) { props.setAttributes({ limit: v }); } }),
            el(ToggleControl, { label: 'Top-level categories only', checked: !!a.parentOnly, onChange: function (v) { props.setAttributes({ parentOnly: v }); } }),
            el(ToggleControl, { label: 'Hide empty categories', checked: !!a.hideEmpty, onChange: function (v) { props.setAttributes({ hideEmpty: v }); } }),
            el(ToggleControl, { label: 'Show product counts', checked: !!a.showCount, onChange: function (v) { props.setAttributes({ showCount: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-card bcx-card__inner' },
            el('strong', null, 'WC Category Showcase'),
            el('p', { style: { margin: '0.25rem 0 0', opacity: 0.75 } },
              a.columns + ' columns · up to ' + a.limit + ' WooCommerce categories')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
