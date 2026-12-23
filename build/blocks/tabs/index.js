(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var ToggleControl = wp.components.ToggleControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;
  var Button = wp.components.Button;

  wp.blocks.registerBlockType('shadcn-blocks/tabs', {
    edit: function (props) {
      var a = props.attributes;
      var items = Array.isArray(a.items) ? a.items : [];
      var blockProps = useBlockProps({ className: 'bcx-tabs' });

      function updateItem(idx, key, val) {
        var next = items.map(function (it, i) {
          if (i !== idx) return it;
          var copy = Object.assign({}, it);
          copy[key] = val;
          return copy;
        });
        props.setAttributes({ items: next });
      }

      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Tabs Settings', initialOpen: true },
            el(ToggleControl, { label: 'Sync active tab to URL hash', checked: !!a.syncHash, onChange: function (v) { props.setAttributes({ syncHash: v }); } })
          ),
          el(PanelBody, { title: 'Tabs (' + items.length + ')', initialOpen: true },
            items.map(function (it, idx) {
              return el('div', { key: idx, style: { marginBottom: '12px', paddingBottom: '12px', borderBottom: '1px solid #e4e4e7' } },
                el(TextControl, { label: 'Tab Label', value: it.label || '', onChange: function (v) { updateItem(idx, 'label', v); } }),
                el(TextControl, { label: 'Slug (for URL hash)', value: it.slug || '', onChange: function (v) { updateItem(idx, 'slug', v); } }),
                el(TextareaControl, { label: 'Panel Content', value: it.content || '', onChange: function (v) { updateItem(idx, 'content', v); } }),
                el(Button, { isDestructive: true, isSmall: true, onClick: function () { props.setAttributes({ items: items.filter(function (_, i) { return i !== idx; }) }); } }, 'Remove')
              );
            }),
            el(Button, { variant: 'secondary', onClick: function () { props.setAttributes({ items: items.concat([{ label: 'New Tab', slug: 'tab-' + (items.length + 1), content: 'Tab panel content.' }]) }); } }, '+ Add Tab')
          )
        ),
        el('div', blockProps,
          el('div', { className: 'bcx-tabs__list', role: 'tablist' },
            items.map(function (it, idx) {
              return el('button', { key: idx, type: 'button', className: 'bcx-tabs__trigger' + (idx === 0 ? ' is-active' : ''), role: 'tab', 'aria-selected': idx === 0 ? 'true' : 'false' }, it.label || 'Tab');
            })
          ),
          items[0] ? el('div', { className: 'bcx-tabs__panel is-active' }, items[0].content || '') : null
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
