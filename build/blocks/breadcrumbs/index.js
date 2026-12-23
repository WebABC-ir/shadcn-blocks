(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var ToggleControl = wp.components.ToggleControl;

  wp.blocks.registerBlockType('shadcn-blocks/breadcrumbs', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-breadcrumbs' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Breadcrumbs Settings', initialOpen: true },
            el(TextControl, { label: 'Home Label', value: a.homeLabel || 'Home', onChange: function (v) { props.setAttributes({ homeLabel: v }); } }),
            el(TextControl, { label: 'Separator', value: a.separator || '/', onChange: function (v) { props.setAttributes({ separator: v }); } }),
            el(ToggleControl, { label: 'Show Current Page', checked: !!a.showCurrent, onChange: function (v) { props.setAttributes({ showCurrent: v }); } }),
            el(ToggleControl, { label: 'Output BreadcrumbList JSON-LD', checked: !!a.outputSchema, onChange: function (v) { props.setAttributes({ outputSchema: v }); } })
          )
        ),
        el('nav', blockProps,
          el('ol', { className: 'bcx-breadcrumbs__list' },
            el('li', null, a.homeLabel || 'Home'),
            el('li', { className: 'bcx-breadcrumbs__sep', 'aria-hidden': 'true' }, a.separator || '/'),
            el('li', null, 'Category'),
            a.showCurrent ? el('li', { className: 'bcx-breadcrumbs__sep', 'aria-hidden': 'true' }, a.separator || '/') : null,
            a.showCurrent ? el('li', { className: 'is-current' }, 'Current Page') : null
          )
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
