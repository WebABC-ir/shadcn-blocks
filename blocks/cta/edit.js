import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { eyebrow, title, description, primaryLabel, primaryUrl, secondaryLabel, secondaryUrl, layout, surface } = attributes;
  const cls = `bcx-cta bcx-cta--${layout} bcx-cta--${surface}`;
  const blockProps = useBlockProps({ className: cls });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('CTA Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Layout', 'shadcn-blocks')}
            value={layout}
            options={[{ label: 'Split', value: 'split' }, { label: 'Centered', value: 'centered' }]}
            onChange={(val) => setAttributes({ layout: val })}
          />
          <SelectControl
            label={__('Surface', 'shadcn-blocks')}
            value={surface}
            options={[
              { label: 'Card', value: 'card' },
              { label: 'Muted', value: 'muted' },
              { label: 'Primary', value: 'primary' }
            ]}
            onChange={(val) => setAttributes({ surface: val })}
          />
          <TextControl label={__('Eyebrow', 'shadcn-blocks')} value={eyebrow} onChange={(val) => setAttributes({ eyebrow: val })} />
          <TextControl label={__('Primary Button Label', 'shadcn-blocks')} value={primaryLabel} onChange={(val) => setAttributes({ primaryLabel: val })} />
          <TextControl label={__('Primary Button URL', 'shadcn-blocks')} value={primaryUrl} onChange={(val) => setAttributes({ primaryUrl: val })} />
          <TextControl label={__('Secondary Button Label', 'shadcn-blocks')} value={secondaryLabel} onChange={(val) => setAttributes({ secondaryLabel: val })} />
          <TextControl label={__('Secondary Button URL', 'shadcn-blocks')} value={secondaryUrl} onChange={(val) => setAttributes({ secondaryUrl: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div style={{ maxWidth: '40rem', marginInline: layout === 'centered' ? 'auto' : undefined }}>
          {eyebrow && <span className="bcx-eyebrow" style={{ marginBottom: 10 }}>{eyebrow}</span>}
          <RichText tagName="h2" className="bcx-heading bcx-heading--md" value={title} onChange={(val) => setAttributes({ title: val })} />
          <RichText tagName="p" style={{ margin: '0.5rem 0 0', opacity: 0.85 }} value={description} onChange={(val) => setAttributes({ description: val })} />
        </div>
        <div style={{ display: 'flex', gap: 10, justifyContent: layout === 'centered' ? 'center' : 'flex-start', marginTop: layout === 'centered' ? 20 : 0, flexWrap: 'wrap' }}>
          {primaryLabel && <span className="bcx-btn">{primaryLabel}</span>}
          {secondaryLabel && <span className="bcx-btn bcx-btn--outline">{secondaryLabel}</span>}
        </div>
      </div>
    </>
  );
}
