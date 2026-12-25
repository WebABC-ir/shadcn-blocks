import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl, Button, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { mode, icalUrl, maxEvents, items, enableSchema } = attributes;
  const blockProps = useBlockProps({ style: { display: 'grid', gap: 12 } });
  const update = (idx, key, val) => setAttributes({ items: items.map((it, i) => (i === idx ? { ...it, [key]: val } : it)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Events Source', 'shadcn-blocks')}>
          <SelectControl label={__('Mode', 'shadcn-blocks')} value={mode} options={[{ label: 'Manual Entries', value: 'manual' }, { label: 'External iCal (.ics) Feed', value: 'ical' }]} onChange={(val) => setAttributes({ mode: val })} />
          {mode === 'ical' && (
            <>
              <TextControl label={__('iCal Feed URL (.ics)', 'shadcn-blocks')} value={icalUrl} onChange={(val) => setAttributes({ icalUrl: val })} />
              <RangeControl label={__('Max Events', 'shadcn-blocks')} value={maxEvents} min={1} max={20} onChange={(val) => setAttributes({ maxEvents: val })} />
            </>
          )}
          <ToggleControl label={__('Output Event JSON-LD Schema', 'shadcn-blocks')} checked={!!enableSchema} onChange={(val) => setAttributes({ enableSchema: val })} />
        </PanelBody>
        {mode === 'manual' && (
          <PanelBody title={__('Event Items', 'shadcn-blocks')}>
            {items.map((it, idx) => (
              <div key={idx} style={{ borderBottom: '1px solid #ddd', paddingBottom: 8, marginBottom: 8 }}>
                <TextControl label={__('Date', 'shadcn-blocks')} value={it.date} onChange={(v) => update(idx, 'date', v)} />
                <TextControl label={__('Time', 'shadcn-blocks')} value={it.time} onChange={(v) => update(idx, 'time', v)} />
                <TextControl label={__('Title', 'shadcn-blocks')} value={it.title} onChange={(v) => update(idx, 'title', v)} />
                <TextControl label={__('Location', 'shadcn-blocks')} value={it.location} onChange={(v) => update(idx, 'location', v)} />
                <TextControl label={__('Link URL', 'shadcn-blocks')} value={it.url || ''} onChange={(v) => update(idx, 'url', v)} />
                <Button isDestructive variant="link" onClick={() => setAttributes({ items: items.filter((_, i) => i !== idx) })}>{__('Remove', 'shadcn-blocks')}</Button>
              </div>
            ))}
            <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { date: '2027-04-10', time: '09:00 AM', title: 'New Event', location: 'Online', url: '' }] })}>{__('Add Event', 'shadcn-blocks')}</Button>
          </PanelBody>
        )}
      </InspectorControls>
      <div {...blockProps}>
        {mode === 'ical' ? (
          <div className="bcx-card bcx-card__inner">{`iCal Feed: ${icalUrl || 'Enter .ics URL in inspector'}`}</div>
        ) : items.map((it, idx) => (
          <div key={idx} className="bcx-card bcx-card__inner" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: 12 }}>
            <div>
              <strong>{it.title}</strong>
              <div style={{ fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{`${it.date} · ${it.time} · ${it.location}`}</div>
            </div>
          </div>
        ))}
      </div>
    </>
  );
}
