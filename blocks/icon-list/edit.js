import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { items, columns, iconColor } = attributes;
  const blockProps = useBlockProps({
    className: 'bcx-icon-list',
    style: { '--bcx-list-cols': columns }
  });

  const updateItem = (idx, key, val) => {
    setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });
  };

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Icon List Settings', 'shadcn-blocks')}>
          <RangeControl label={__('Columns', 'shadcn-blocks')} value={columns} min={1} max={3} onChange={(val) => setAttributes({ columns: val })} />
          <SelectControl
            label={__('Icon Color Token', 'shadcn-blocks')}
            value={iconColor}
            options={[
              { label: 'Primary', value: 'primary' },
              { label: 'Success', value: 'success' },
              { label: 'Muted', value: 'muted' },
              { label: 'Destructive', value: 'destructive' }
            ]}
            onChange={(val) => setAttributes({ iconColor: val })}
          />
        </PanelBody>
        <PanelBody title={__('List Items', 'shadcn-blocks')}>
          {items.map((it, idx) => (
            <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 10, marginBottom: 10 }}>
              <TextControl label={__('Icon Slug (Lucide)', 'shadcn-blocks')} value={it.icon} onChange={(v) => updateItem(idx, 'icon', v)} />
              <TextControl label={__('Text', 'shadcn-blocks')} value={it.text} onChange={(v) => updateItem(idx, 'text', v)} />
              <TextControl label={__('Subtext (optional)', 'shadcn-blocks')} value={it.subtext || ''} onChange={(v) => updateItem(idx, 'subtext', v)} />
              <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
            </div>
          ))}
          <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { icon: 'check-circle', text: 'New feature item', subtext: '' }] })}>{__('Add Item', 'shadcn-blocks')}</Button>
        </PanelBody>
      </InspectorControls>
      <ul {...blockProps}>
        {items.map((it, idx) => (
          <li key={idx} className="bcx-icon-list__item">
            <span className={`bcx-icon-list__icon bcx-icon-list__icon--${iconColor}`} aria-hidden="true">&#10003;</span>
            <div>
              <div>{it.text}</div>
              {it.subtext && <div style={{ fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{it.subtext}</div>}
            </div>
          </li>
        ))}
      </ul>
    </>
  );
}
