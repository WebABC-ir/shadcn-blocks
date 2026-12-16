import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { sectionTitle, columns, items } = attributes;
  const blockProps = useBlockProps();
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Menu Settings', 'shadcn-blocks')}>
          <TextControl label={__('Section Title', 'shadcn-blocks')} value={sectionTitle} onChange={(val) => setAttributes({ sectionTitle: val })} />
          <RangeControl label={__('Columns', 'shadcn-blocks')} value={columns} min={1} max={2} onChange={(val) => setAttributes({ columns: val })} />
        </PanelBody>
        <PanelBody title={__('Menu Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 8, marginBottom: 8 }}>
              <TextControl label={__('Item Name', 'shadcn-blocks')} value={it.name} onChange={(v) => update(idx, 'name', v)} />
              <TextControl label={__('Price', 'shadcn-blocks')} value={it.price} onChange={(v) => update(idx, 'price', v)} />
              <TextControl label={__('Badge (optional)', 'shadcn-blocks')} value={it.badge || ''} onChange={(v) => update(idx, 'badge', v)} />
              <TextareaControl label={__('Description', 'shadcn-blocks')} value={it.description || ''} onChange={(v) => update(idx, 'description', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { name: 'New Dish', price: '$10.00', description: '', badge: '' }] })}>{__('Add Item', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {sectionTitle && <h3 style={{ marginTop: 0 }}>{sectionTitle}</h3>}
        <div className="bcx-row" style={{ '--bcx-cols-desktop': `repeat(${columns}, minmax(0, 1fr))` }}>
          {items.map((it, idx) => (
            <div key={idx} className="bcx-card bcx-card__inner" style={{ gap: '0.35rem' }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline', gap: 8 }}>
                <strong>{it.name}</strong>
                <span style={{ fontWeight: 700, fontVariantNumeric: 'tabular-nums' }}>{it.price}</span>
              </div>
              {it.description && <p style={{ margin: 0, fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{it.description}</p>}
            </div>
          ))}
        </div>
      </div>
    </>
  );
}
