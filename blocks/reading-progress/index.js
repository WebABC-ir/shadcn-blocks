(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var RangeControl = wp.components.RangeControl;
  var SelectControl = wp.components.SelectControl;

  wp.blocks.registerBlockType('shadcn-blocks/reading-progress', {
    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps({ className: 'bcx-reading-progress-editor' });
      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Reading Progress Settings', initialOpen: true },
            el(RangeControl, { label: 'Bar Height (px)', value: a.height || 3, min: 2, max: 10, onChange: function (v) { props.setAttributes({ height: v }); } }),
            el(SelectControl, {
              label: 'Position',
              value: a.position || 'top',
              options: [
                { label: 'Fixed Top', value: 'top' },
                { label: 'Fixed Bottom', value: 'bottom' }
              ],
              onChange: function (v) { props.setAttributes({ position: v }); }
            })
          )
        ),
        el('div', blockProps,
          el('div', { style: { fontSize: '0.75rem', color: 'var(--muted-foreground,#71717a)', marginBottom: '4px' } }, 'Reading Progress Bar (' + (a.position || 'top') + ', ' + (a.height || 3) + 'px, 0 KB JS)'),
          el('div', { style: { height: (a.height || 3) + 'px', background: 'var(--primary,#18181b)', width: '45%', borderRadius: '999px' } })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
