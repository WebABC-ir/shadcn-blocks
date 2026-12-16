import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl, TextControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { slidesPerView, gap, loop, autoplayMs, showDots, showArrows } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-slider' });
  const innerBlocksProps = useInnerBlocksProps(
    { className: 'bcx-slider__track', style: { '--bcx-slides-per-view': slidesPerView, '--bcx-gap': gap } },
    { template: [['core/group'], ['core/group']] }
  );

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Slider Settings', 'shadcn-blocks')}>
          <RangeControl label={__('Slides Per View', 'shadcn-blocks')} value={slidesPerView} min={1} max={4} onChange={(val) => setAttributes({ slidesPerView: val })} />
          <TextControl label={__('Gap (CSS)', 'shadcn-blocks')} value={gap} onChange={(val) => setAttributes({ gap: val })} />
          <RangeControl label={__('Autoplay Interval (ms, 0 = off)', 'shadcn-blocks')} value={autoplayMs} min={0} max={10000} step={500} onChange={(val) => setAttributes({ autoplayMs: val })} />
          <ToggleControl label={__('Loop Slides', 'shadcn-blocks')} checked={loop} onChange={(val) => setAttributes({ loop: val })} />
          <ToggleControl label={__('Show Prev/Next Arrows', 'shadcn-blocks')} checked={showArrows} onChange={(val) => setAttributes({ showArrows: val })} />
          <ToggleControl label={__('Show Pagination Dots', 'shadcn-blocks')} checked={showDots} onChange={(val) => setAttributes({ showDots: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-slider__viewport">
          <div {...innerBlocksProps} />
        </div>
      </div>
    </>
  );
}
