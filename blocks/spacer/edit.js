import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { desktopHeight, tabletHeight, mobileHeight, showDivider } = attributes;
  const blockProps = useBlockProps({
    className: 'bcx-spacer',
    style: {
      '--bcx-space-desktop': `${desktopHeight}px`,
      '--bcx-space-tablet': `${tabletHeight}px`,
      '--bcx-space-mobile': `${mobileHeight}px`,
      border: '1px dashed var(--border)'
    }
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Spacer Dimensions', 'shadcn-blocks')}>
          <RangeControl label={__('Desktop Height (px)', 'shadcn-blocks')} value={desktopHeight} min={4} max={240} onChange={(val) => setAttributes({ desktopHeight: val })} />
          <RangeControl label={__('Tablet Height (px)', 'shadcn-blocks')} value={tabletHeight} min={4} max={200} onChange={(val) => setAttributes({ tabletHeight: val })} />
          <RangeControl label={__('Mobile Height (px)', 'shadcn-blocks')} value={mobileHeight} min={4} max={160} onChange={(val) => setAttributes({ mobileHeight: val })} />
          <ToggleControl label={__('Show Center Divider Line', 'shadcn-blocks')} checked={showDivider} onChange={(val) => setAttributes({ showDivider: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>{showDivider && <span className="bcx-spacer__line" />}</div>
    </>
  );
}
