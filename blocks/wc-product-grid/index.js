(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/wc-product-grid', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-wc-grid-wrap' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Product Query', initialOpen: true },
            el(SelectControl, {
              label: 'Product Source',
              value: a.source,
              options: [
                { label: 'Newest', value: 'newest' },
                { label: 'Featured', value: 'featured' },
                { label: 'On Sale', value: 'on_sale' },
                { label: 'Best Selling', value: 'best_selling' },
                { label: 'Price: Low to High', value: 'price_asc' }
              ],
              onChange: function (v) { props.setAttributes({ source: v }); }
            }),
            el(TextControl, { label: 'Category Slugs (comma-separated)', value: a.category, onChange: function (v) { props.setAttributes({ category: v }); } }),
            el(RangeControl, { label: 'Columns', value: a.columns, min: 1, max: 6, onChange: function (v) { props.setAttributes({ columns: v }); } }),
            el(RangeControl, { label: 'Products Count', value: a.perPage, min: 1, max: 24, onChange: function (v) { props.setAttributes({ perPage: v }); } }),
            el(ToggleControl, { label: 'Show Dynamic Badges (-XX%, New, Low Stock)', checked: !!a.showBadges, onChange: function (v) { props.setAttributes({ showBadges: v }); } }),
            el(ToggleControl, { label: 'Show Star Ratings', checked: !!a.showRating, onChange: function (v) { props.setAttributes({ showRating: v }); } }),
            el(ToggleControl, { label: 'Show AJAX Add to Cart Button', checked: !!a.showAddToCart, onChange: function (v) { props.setAttributes({ showAddToCart: v }); } }),
            el(ToggleControl, { label: 'Priority Load First Row (LCP)', checked: !!a.isLcp, onChange: function (v) { props.setAttributes({ isLcp: v }); } })
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-card bcx-card__inner' },
            el('strong', null, 'WC Product Grid'),
            el('p', { style: { margin: '0.25rem 0 0', opacity: 0.75 } },
              'Source: ' + a.source + ' · ' + a.columns + ' cols · ' + a.perPage + ' items (Server-rendered WooCommerce query)')
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
