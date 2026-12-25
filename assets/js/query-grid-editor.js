(function () {
  var blocks = window.wp && window.wp.blocks;
  var element = window.wp && window.wp.element;
  var blockEditor = window.wp && window.wp.blockEditor;
  if (!blocks || !element || !blockEditor) return;

  var el = element.createElement;
  var InnerBlocks = blockEditor.InnerBlocks;
  var template = [
    ['core/post-featured-image', { isLink: true }],
    ['core/post-title', { level: 3, isLink: true }],
    ['core/post-excerpt', { moreText: '' }],
  ];

  function registerCardTemplate() {
    var type = blocks.getBlockType('shadcn-blocks/query-grid');
    if (!type || type.__bcxInnerCards) return;
    var originalEdit = type.edit;
    blocks.unregisterBlockType('shadcn-blocks/query-grid');
    blocks.registerBlockType('shadcn-blocks/query-grid', Object.assign({}, type, {
      __bcxInnerCards: true,
      edit: function (props) {
        return el(
          element.Fragment,
          null,
          originalEdit(props),
          el(
            'div',
            { className: 'bcx-query-card-template' },
            el('p', { className: 'bcx-query-card-template__label' }, 'Card template'),
            el(InnerBlocks, {
              template: template,
              templateLock: false,
              renderAppender: InnerBlocks.ButtonBlockAppender,
            })
          )
        );
      },
      save: function () {
        return el(InnerBlocks.Content);
      },
      deprecated: [
        {
          save: function () {
            return null;
          },
        },
      ],
    }));
  }

  if (window.wp.domReady) {
    window.wp.domReady(registerCardTemplate);
  } else {
    registerCardTemplate();
  }
})();
