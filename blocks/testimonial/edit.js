import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { items, columns, layout } = attributes;
  const isScroller = layout === 'scroller';
  const blockProps = useBlockProps({
    className: isScroller ? 'bcx-scroller' : 'bcx-row',
    style: isScroller ? { '--bcx-scroller-item-w': '20rem' } : {
      '--bcx-cols-desktop': `repeat(${columns}, minmax(0, 1fr))`,
      '--bcx-cols-tablet': 'repeat(2, minmax(0, 1fr))',
      '--bcx-cols-mobile': '1fr'
    }
  });

  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Testimonials Settings', 'shadcn-blocks')}>
          <SelectControl label={__('Layout', 'shadcn-blocks')} value={layout} options={[{ label: 'Grid', value: 'grid' }, { label: 'Horizontal Scroller', value: 'scroller' }]} onChange={(val) => setAttributes({ layout: val })} />
          {!isScroller && <RangeControl label={__('Columns', 'shadcn-blocks')} value={columns} min={1} max={3} onChange={(val) => setAttributes({ columns: val })} />}
        </PanelBody>
        <PanelBody title={__('Testimonial Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextareaControl label={__('Quote', 'shadcn-blocks')} value={it.quote} onChange={(v) => update(idx, 'quote', v)} />
              <TextControl label={__('Author', 'shadcn-blocks')} value={it.author} onChange={(v) => update(idx, 'author', v)} />
              <TextControl label={__('Role / Company', 'shadcn-blocks')} value={it.role} onChange={(v) => update(idx, 'role', v)} />
              <TextControl label={__('Avatar Image URL (optional)', 'shadcn-blocks')} value={it.avatarUrl || ''} onChange={(v) => update(idx, 'avatarUrl', v)} />
              <RangeControl label={__('Rating (1-5)', 'shadcn-blocks')} value={it.rating || 5} min={1} max={5} onChange={(v) => update(idx, 'rating', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { quote: 'Great experience.', author: 'Alex Doe', role: 'Customer', rating: 5 }] })}>{__('Add Testimonial', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {items.map((it, idx) => (
          <article key={idx} className="bcx-card bcx-card--hover bcx-card__inner" style={{ gap: '0.75rem' }}>
            <div style={{ color: 'var(--warning)' }}>{'★'.repeat(it.rating || 5)}</div>
            <p style={{ margin: 0, fontSize: '0.9375rem', lineHeight: 1.6 }}>{it.quote}</p>
            <div style={{ marginTop: 'auto', fontSize: '0.8125rem' }}>
              <strong>{it.author}</strong>
              {it.role && <span style={{ color: 'var(--muted-foreground)', marginInlineStart: 6 }}>{it.role}</span>}
            </div>
          </article>
        ))}
      </div>
    </>
  );
}
