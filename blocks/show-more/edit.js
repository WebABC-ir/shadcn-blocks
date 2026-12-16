import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { collapsedHeight, moreLabel, lessLabel, fadeMask } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-show-more is-expanded' });
  const innerBlocksProps = useInnerBlocksProps({ className: 'bcx-show-more__body' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Show More Settings', 'shadcn-blocks')}>
          <RangeControl label={__('Collapsed Height (px)', 'shadcn-blocks')} value={collapsedHeight} min={60} max={600} onChange={(val) => setAttributes({ collapsedHeight: val })} />
          <TextControl label={__('Expand Label', 'shadcn-blocks')} value={moreLabel} onChange={(val) => setAttributes({ moreLabel: val })} />
          <TextControl label={__('Collapse Label', 'shadcn-blocks')} value={lessLabel} onChange={(val) => setAttributes({ lessLabel: val })} />
          <ToggleControl label={__('Fade Gradient Mask', 'shadcn-blocks')} checked={fadeMask} onChange={(val) => setAttributes({ fadeMask: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div {...innerBlocksProps} />
        <div style={{ marginTop: 12 }}>
          <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{moreLabel}</span>
        </div>
      </div>
    </>
  );
}
