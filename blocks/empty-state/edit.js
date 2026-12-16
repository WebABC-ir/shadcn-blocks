import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { icon, title, description, primaryLabel, primaryUrl, secondaryLabel, secondaryUrl, dashed } = attributes;
  const icons = (window.shadcnBlocksConfig && window.shadcnBlocksConfig.icons) || ['layers', 'sparkles', 'search', 'bookmark'];
  const blockProps = useBlockProps({ className: `bcx-empty${dashed ? ' bcx-empty--dashed' : ''}` });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Empty State Settings', 'shadcn-blocks')}>
          <SelectControl label={__('Icon', 'shadcn-blocks')} value={icon} options={icons.map((i) => ({ label: i, value: i }))} onChange={(val) => setAttributes({ icon: val })} />
          <ToggleControl label={__('Dashed Border', 'shadcn-blocks')} checked={dashed} onChange={(val) => setAttributes({ dashed: val })} />
          <TextControl label={__('Primary Label', 'shadcn-blocks')} value={primaryLabel} onChange={(val) => setAttributes({ primaryLabel: val })} />
          <TextControl label={__('Primary URL', 'shadcn-blocks')} value={primaryUrl} onChange={(val) => setAttributes({ primaryUrl: val })} />
          <TextControl label={__('Secondary Label', 'shadcn-blocks')} value={secondaryLabel} onChange={(val) => setAttributes({ secondaryLabel: val })} />
          <TextControl label={__('Secondary URL', 'shadcn-blocks')} value={secondaryUrl} onChange={(val) => setAttributes({ secondaryUrl: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className="bcx-icon-badge" aria-hidden="true">&#9633;</span>
        <RichText tagName="h3" style={{ margin: 0, fontSize: '1.125rem' }} value={title} onChange={(val) => setAttributes({ title: val })} />
        <RichText tagName="p" style={{ margin: 0, fontSize: '0.875rem', color: 'var(--muted-foreground)', maxWidth: 420 }} value={description} onChange={(val) => setAttributes({ description: val })} />
        <div style={{ display: 'flex', gap: 8, flexWrap: 'wrap', justifyContent: 'center' }}>
          {primaryLabel && <span className="bcx-btn bcx-btn--sm">{primaryLabel}</span>}
          {secondaryLabel && <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{secondaryLabel}</span>}
        </div>
      </div>
    </>
  );
}
