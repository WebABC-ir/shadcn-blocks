import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { columns, surface, items } = attributes;
  const blockProps = useBlockProps({
    className: 'bcx-row',
    style: {
      '--bcx-cols-desktop': `repeat(${columns}, minmax(0, 1fr))`,
      '--bcx-cols-tablet': 'repeat(2, minmax(0, 1fr))',
      '--bcx-cols-mobile': '1fr'
    }
  });
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Features Grid Settings', 'shadcn-blocks')}>
          <RangeControl label={__('Desktop Columns', 'shadcn-blocks')} value={columns} min={1} max={4} onChange={(val) => setAttributes({ columns: val })} />
          <SelectControl label={__('Item Surface', 'shadcn-blocks')} value={surface} options={[{ label: 'Cards', value: 'card' }, { label: 'Flush', value: 'flush' }]} onChange={(val) => setAttributes({ surface: val })} />
        </PanelBody>
        <PanelBody title={__('Feature Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextControl label={__('Icon (Lucide)', 'shadcn-blocks')} value={it.icon} onChange={(v) => update(idx, 'icon', v)} />
              <TextControl label={__('Badge (optional)', 'shadcn-blocks')} value={it.badge || ''} onChange={(v) => update(idx, 'badge', v)} />
              <TextControl label={__('Title', 'shadcn-blocks')} value={it.title} onChange={(v) => update(idx, 'title', v)} />
              <TextareaControl label={__('Description', 'shadcn-blocks')} value={it.description} onChange={(v) => update(idx, 'description', v)} />
              <TextControl label={__('Link Label', 'shadcn-blocks')} value={it.linkLabel || ''} onChange={(v) => update(idx, 'linkLabel', v)} />
              <TextControl label={__('Link URL', 'shadcn-blocks')} value={it.linkUrl || ''} onChange={(v) => update(idx, 'linkUrl', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { icon: 'sparkles', badge: '', title: 'New Feature', description: 'Feature description.', linkLabel: '', linkUrl: '' }] })}>{__('Add Feature', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {items.map((it, idx) => (
          <article key={idx} className={surface === 'card' ? 'bcx-card bcx-card--hover bcx-card__inner' : ''} style={{ display: 'flex', flexDirection: 'column', gap: '0.625rem' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
              <span className="bcx-icon-badge" aria-hidden="true">&#10022;</span>
              {it.badge && <span className="bcx-badge bcx-badge--secondary">{it.badge}</span>}
            </div>
            <strong style={{ fontSize: '1.05rem' }}>{it.title}</strong>
            <p style={{ margin: 0, fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{it.description}</p>
          </article>
        ))}
      </div>
    </>
  );
}
