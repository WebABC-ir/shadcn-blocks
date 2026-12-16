import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { itemWidth, gap, hideScrollbar, showArrows } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-scroller-wrap' });
  const innerBlocksProps = useInnerBlocksProps(
    {
      className: `bcx-scroller${hideScrollbar ? ' bcx-scroller--hide-bar' : ''}`,
      style: { '--bcx-scroller-item-w': itemWidth, '--bcx-gap': gap }
    },
    {
      orientation: 'horizontal',
      template: [['core/group'], ['core/group'], ['core/group']]
    }
  );

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Scroller Settings', 'shadcn-blocks')}>
          <TextControl label={__('Item Width (CSS)', 'shadcn-blocks')} value={itemWidth} onChange={(val) => setAttributes({ itemWidth: val })} />
          <TextControl label={__('Gap (CSS)', 'shadcn-blocks')} value={gap} onChange={(val) => setAttributes({ gap: val })} />
          <ToggleControl label={__('Hide Scrollbar', 'shadcn-blocks')} checked={hideScrollbar} onChange={(val) => setAttributes({ hideScrollbar: val })} />
          <ToggleControl label={__('Show Prev/Next Buttons', 'shadcn-blocks')} checked={showArrows} onChange={(val) => setAttributes({ showArrows: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {showArrows && (
          <div className="bcx-scroller__nav">
            <span className="bcx-btn bcx-btn--outline bcx-btn--sm">&larr;</span>
            <span className="bcx-btn bcx-btn--outline bcx-btn--sm">&rarr;</span>
          </div>
        )}
        <div {...innerBlocksProps} />
      </div>
    </>
  );
}
