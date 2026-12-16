import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { layout, items } = attributes;
  const blockProps = useBlockProps({ className: `bcx-steps bcx-steps--${layout}` });
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Steps Layout', 'shadcn-blocks')}>
          <SelectControl label={__('Orientation', 'shadcn-blocks')} value={layout} options={[{ label: 'Horizontal Grid', value: 'horizontal' }, { label: 'Vertical Rail', value: 'vertical' }]} onChange={(val) => setAttributes({ layout: val })} />
        </PanelBody>
        <PanelBody title={__('Step Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextControl label={__('Step Number', 'shadcn-blocks')} value={it.number} onChange={(v) => update(idx, 'number', v)} />
              <TextControl label={__('Badge (optional)', 'shadcn-blocks')} value={it.badge || ''} onChange={(v) => update(idx, 'badge', v)} />
              <TextControl label={__('Title', 'shadcn-blocks')} value={it.title} onChange={(v) => update(idx, 'title', v)} />
              <TextareaControl label={__('Description', 'shadcn-blocks')} value={it.description} onChange={(v) => update(idx, 'description', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { number: `0${items.length + 1}`, badge: '', title: 'Next Step', description: 'Step details.' }] })}>{__('Add Step', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {items.map((it, idx) => (
          <div key={idx} className="bcx-card bcx-card__inner bcx-steps__item">
            <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: 8 }}>
              <span className="bcx-steps__num">{it.number}</span>
              {it.badge && <span className="bcx-badge bcx-badge--secondary">{it.badge}</span>}
            </div>
            <strong style={{ display: 'block', marginBottom: 4 }}>{it.title}</strong>
            <p style={{ margin: 0, fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{it.description}</p>
          </div>
        ))}
      </div>
    </>
  );
}
