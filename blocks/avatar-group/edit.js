import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { avatars, size, overflowCount, caption } = attributes;
  const blockProps = useBlockProps({ style: { display: 'flex', alignItems: 'center', gap: '0.875rem', flexWrap: 'wrap' } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Avatar Group Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Size', 'shadcn-blocks')}
            value={size}
            options={[{ label: 'Small', value: 'sm' }, { label: 'Medium', value: 'md' }, { label: 'Large', value: 'lg' }]}
            onChange={(val) => setAttributes({ size: val })}
          />
          <TextControl label={__('Overflow Badge (e.g. +12)', 'shadcn-blocks')} value={overflowCount} onChange={(val) => setAttributes({ overflowCount: val })} />
          <TextControl label={__('Caption', 'shadcn-blocks')} value={caption} onChange={(val) => setAttributes({ caption: val })} />
        </PanelBody>
        <PanelBody title={__('Avatars', 'shadcn-blocks')}>
          {avatars.map((av, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 8, marginBottom: 8 }}>
              <TextControl label={__('Name', 'shadcn-blocks')} value={av.name} onChange={(v) => setAttributes({ avatars: avatars.map((a, i) => (i === idx ? { ...a, name: v } : a)) })} />
              <TextControl label={__('Image URL (optional)', 'shadcn-blocks')} value={av.url} onChange={(v) => setAttributes({ avatars: avatars.map((a, i) => (i === idx ? { ...a, url: v } : a)) })} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ avatars: avatars.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ avatars: [...avatars, { name: 'Sam Taylor', url: '' }] })}>{__('Add Avatar', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-avatar-group">
          {avatars.map((av, idx) => (
            <span key={idx} className={`bcx-avatar bcx-avatar--${size}`}>
              {av.url ? <img src={av.url} alt={av.name} /> : (av.name || 'U').slice(0, 2).toUpperCase()}
            </span>
          ))}
          {overflowCount && <span className={`bcx-avatar bcx-avatar--${size}`}>{overflowCount}</span>}
        </div>
        {caption && <span style={{ fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{caption}</span>}
      </div>
    </>
  );
}
