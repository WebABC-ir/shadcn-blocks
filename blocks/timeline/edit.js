import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { items } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-timeline' });
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Timeline Milestones', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextControl label={__('Date / Label', 'shadcn-blocks')} value={it.date} onChange={(v) => update(idx, 'date', v)} />
              <TextControl label={__('Badge (optional)', 'shadcn-blocks')} value={it.badge || ''} onChange={(v) => update(idx, 'badge', v)} />
              <TextControl label={__('Title', 'shadcn-blocks')} value={it.title} onChange={(v) => update(idx, 'title', v)} />
              <TextareaControl label={__('Description', 'shadcn-blocks')} value={it.description} onChange={(v) => update(idx, 'description', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { date: '2027', badge: 'Milestone', title: 'New Release', description: 'Milestone summary.' }] })}>{__('Add Milestone', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {items.map((it, idx) => (
          <div key={idx} className="bcx-timeline__item bcx-card bcx-card__inner">
            <span className="bcx-timeline__dot" aria-hidden="true" />
            <div style={{ display: 'flex', gap: 8, alignItems: 'center', marginBottom: 4 }}>
              <span style={{ fontSize: '0.75rem', color: 'var(--muted-foreground)' }}>{it.date}</span>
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
