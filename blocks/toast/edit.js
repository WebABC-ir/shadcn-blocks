import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl, RangeControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { triggerLabel, title, description, position, durationMs, autoShow } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-toast-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Toast Settings', 'shadcn-blocks')}>
          <ToggleControl label={__('Auto-Show on Page Load', 'shadcn-blocks')} checked={autoShow} onChange={(val) => setAttributes({ autoShow: val })} />
          {!autoShow && <TextControl label={__('Trigger Button Label', 'shadcn-blocks')} value={triggerLabel} onChange={(val) => setAttributes({ triggerLabel: val })} />}
          <TextControl label={__('Toast Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextControl label={__('Toast Description', 'shadcn-blocks')} value={description} onChange={(val) => setAttributes({ description: val })} />
          <SelectControl
            label={__('Logical Position', 'shadcn-blocks')}
            value={position}
            options={[
              { label: 'Bottom End', value: 'bottom-end' },
              { label: 'Bottom Start', value: 'bottom-start' },
              { label: 'Top End', value: 'top-end' },
              { label: 'Top Start', value: 'top-start' }
            ]}
            onChange={(val) => setAttributes({ position: val })}
          />
          <RangeControl label={__('Auto Dismiss (ms)', 'shadcn-blocks')} value={durationMs} min={1000} max={15000} step={500} onChange={(val) => setAttributes({ durationMs: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-toast">
          <div>
            <strong style={{ display: 'block', fontSize: '0.875rem' }}>{title}</strong>
            <span style={{ fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{description}</span>
          </div>
          {!autoShow && <span className="bcx-badge">{triggerLabel}</span>}
        </div>
      </div>
    </>
  );
}
