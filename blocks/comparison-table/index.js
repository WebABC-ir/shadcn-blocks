(function (wp) {
  var el = wp.element.createElement;
  var useBlockProps = wp.blockEditor.useBlockProps;

  wp.blocks.registerBlockType('shadcn-blocks/comparison-table', {
    edit: function (props) {
      var a = props.attributes;
      var cols = Array.isArray(a.columns) ? a.columns : [];
      var rows = Array.isArray(a.rows) ? a.rows : [];
      var blockProps = useBlockProps({ className: 'bcx-comparison-wrap' });
      return el('div', blockProps,
        el('table', { className: 'bcx-comparison-table' },
          el('thead', null, el('tr', null, cols.map(function (c, i) { return el('th', { key: i }, c); }))),
          el('tbody', null, rows.map(function (r, ri) {
            return el('tr', { key: ri }, r.map(function (cell, ci) {
              return el(ci === 0 ? 'th' : 'td', { key: ci }, cell === 'yes' ? '✓' : cell === 'no' ? '—' : cell);
            }));
          }))
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
