(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;

  wp.blocks.registerBlockType('shadcn-blocks/embed-lite', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-embed-lite' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Video Embed Settings', initialOpen: true },
            el(TextControl, { label: 'YouTube or Vimeo URL', value: a.url, onChange: function (v) { props.setAttributes({ url: v }); } }),
            el(TextControl, { label: 'Poster Image URL (optional)', value: a.posterUrl, onChange: function (v) { props.setAttributes({ posterUrl: v }); } }),
            el(TextControl, { label: 'Accessible Title', value: a.title, onChange: function (v) { props.setAttributes({ title: v }); } })
          )
        ),
        el('div', blockProps,
          el('p', { style: { padding: '2rem', textAlign: 'center', margin: 0, color: 'var(--muted-foreground)' } }, a.url ? 'Lite Embed: ' + a.url : 'Paste a YouTube or Vimeo URL in block settings.')
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
