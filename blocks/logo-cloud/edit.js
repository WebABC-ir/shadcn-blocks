import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { title, mode, logos } = attributes;
  const blockProps = useBlockProps();

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Logo Cloud Settings', 'shadcn-blocks')}>
          <TextControl label={__('Eyebrow / Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <SelectControl
            label={__('Display Mode', 'shadcn-blocks')}
            value={mode}
            options={[{ label: 'Responsive Grid', value: 'grid' }, { label: 'Pure-CSS Infinite Marquee', value: 'marquee' }]}
            onChange={(val) => setAttributes({ mode: val })}
          />
        </PanelBody>
        <PanelBody title={__('Logos', 'shadcn-blocks')}>
          {logos.map((lg, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 8, marginBottom: 8 }}>
              <TextControl label={__('Brand Name', 'shadcn-blocks')} value={lg.name} onChange={(v) => setAttributes({ logos: logos.map((l, i) => (i === idx ? { ...l, name: v } : l)) })} />
              <TextControl label={__('Image URL (optional)', 'shadcn-blocks')} value={lg.url} onChange={(v) => setAttributes({ logos: logos.map((l, i) => (i === idx ? { ...l, url: v } : l)) })} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ logos: logos.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ logos: [...logos, { name: 'Partner', url: '' }] })}>{__('Add Logo', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {title && <p style={{ textAlign: 'center', fontSize: '0.8125rem', color: 'var(--muted-foreground)', marginBottom: 16 }}>{title}</p>}
        <div className="bcx-logos-grid">
          {logos.map((lg, idx) => (
            <div key={idx} className="bcx-badge bcx-badge--outline" style={{ padding: '0.5rem 1rem', fontSize: '0.875rem' }}>
              {lg.url ? <img src={lg.url} alt={lg.name} style={{ maxHeight: 28 }} /> : lg.name}
            </div>
          ))}
        </div>
      </div>
    </>
  );
}
