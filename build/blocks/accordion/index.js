(function (wp) {
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var ToggleControl = wp.components.ToggleControl;
  var TextControl = wp.components.TextControl;
  var TextareaControl = wp.components.TextareaControl;
  var Button = wp.components.Button;

  wp.blocks.registerBlockType('shadcn-blocks/accordion', {
    edit: function (props) {
      var a = props.attributes;
      var items = Array.isArray(a.items) ? a.items : [];
      var blockProps = useBlockProps({ className: 'bcx-accordion' });

      function updateItem(idx, key, val) {
        var next = items.map(function (it, i) {
          if (i !== idx) return it;
          var copy = Object.assign({}, it);
          copy[key] = val;
          return copy;
        });
        props.setAttributes({ items: next });
      }

      function addItem() {
        props.setAttributes({ items: items.concat([{ question: 'New question', answer: 'Answer text...' }]) });
      }

      function removeItem(idx) {
        props.setAttributes({ items: items.filter(function (_, i) { return i !== idx; }) });
      }

      return el(wp.element.Fragment, null,
        el(InspectorControls, null,
          el(PanelBody, { title: 'Accordion Settings', initialOpen: true },
            el(ToggleControl, { label: 'Exclusive (one open at a time)', checked: !!a.exclusive, onChange: function (v) { props.setAttributes({ exclusive: v }); } }),
            el(ToggleControl, { label: 'Open first item by default', checked: !!a.firstOpen, onChange: function (v) { props.setAttributes({ firstOpen: v }); } }),
            el(ToggleControl, { label: 'Output FAQPage JSON-LD Schema', checked: !!a.faqSchema, onChange: function (v) { props.setAttributes({ faqSchema: v }); } })
          ),
          el(PanelBody, { title: 'Items (' + items.length + ')', initialOpen: false },
            items.map(function (it, idx) {
              return el('div', { key: idx, style: { marginBottom: '12px', paddingBottom: '12px', borderBottom: '1px solid #e4e4e7' } },
                el(TextControl, { label: 'Question #' + (idx + 1), value: it.question || '', onChange: function (v) { updateItem(idx, 'question', v); } }),
                el(TextareaControl, { label: 'Answer', value: it.answer || '', onChange: function (v) { updateItem(idx, 'answer', v); } }),
                el(Button, { isDestructive: true, isSmall: true, onClick: function () { removeItem(idx); } }, 'Remove')
              );
            }),
            el(Button, { variant: 'secondary', onClick: addItem }, '+ Add Item')
          )
        ),
        el('div', blockProps,
          items.map(function (it, idx) {
            return el('details', { key: idx, className: 'bcx-accordion__item', open: idx === 0 && a.firstOpen },
              el('summary', { className: 'bcx-accordion__trigger' }, it.question || 'Untitled'),
              el('div', { className: 'bcx-accordion__content' }, it.answer || '')
            );
          })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
