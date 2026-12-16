import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { label, showCopy } = attributes;
  const blockProps = useBlockProps({ style: { display: 'flex', alignItems: 'center', gap: '0.5rem', flexWrap: 'wrap' } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Social Share Settings', 'shadcn-blocks')}>
          <TextControl label={__('Label', 'shadcn-blocks')} value={label} onChange={(val) => setAttributes({ label: val })} />
          <ToggleControl label={__('Include Copy Link Button', 'shadcn-blocks')} checked={showCopy} onChange={(val) => setAttributes({ showCopy: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {label && <span style={{ fontSize: '0.875rem', fontWeight: 500 }}>{label}</span>}
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">X</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">LinkedIn</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">Facebook</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">Email</span>
        {showCopy && <span className="bcx-btn bcx-btn--secondary bcx-btn--sm">{__('Copy Link', 'shadcn-blocks')}</span>}
      </div>
    </>
  );
}
