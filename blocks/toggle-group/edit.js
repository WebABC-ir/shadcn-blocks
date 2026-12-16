import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { multi, showPanels, items } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-tg-wrap' });
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Toggle Group Settings', 'shadcn-blocks')}>
          <ToggleControl label={__('Allow Multi-Select', 'shadcn-blocks')} checked={multi} onChange={(val) => setAttributes({ multi: val })} />
          <ToggleControl label={__('Show Linked Content Panel', 'shadcn-blocks')} checked={showPanels} onChange={(val) => setAttributes({ showPanels: val })} />
        </PanelBody>
        <PanelBody title={__('Toggle Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 8, marginBottom: 8 }}>
              <TextControl label={__('Label', 'shadcn-blocks')} value={it.label} onChange={(v) => update(idx, 'label', v)} />
              {showPanels && <TextareaControl label={__('Panel Content', 'shadcn-blocks')} value={it.content || ''} onChange={(v) => update(idx, 'content', v)} />}
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { label: 'Option', content: 'Details.' }] })}>{__('Add Option', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div style={{ display: 'inline-flex', gap: 4, padding: 4, background: 'var(--muted)', borderRadius: 'var(--bcx-radius)', border: '1px solid var(--border)' }}>
          {items.map((it, idx) => (
            <span key={idx} className={`bcx-btn bcx-btn--sm${idx === 0 ? '' : ' bcx-btn--outline'}`}>{it.label}</span>
          ))}
        </div>
        {showPanels && items[0] && (
          <div className="bcx-card bcx-card__inner" style={{ marginTop: 10 }}>{items[0].content}</div>
        )}
      </div>
    </>
  );
}
