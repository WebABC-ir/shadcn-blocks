import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { triggerType, buttonLabel, title, description, delayMs, scrollPct, frequencyHours, maxWidth } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner' });
  const innerBlocksProps = useInnerBlocksProps({ style: { marginTop: 12 } }, {
    template: [['core/paragraph', { content: 'Add any blocks inside this popup modal.' }]]
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Popup Trigger & Rules', 'shadcn-blocks')}>
          <SelectControl
            label={__('Trigger Type', 'shadcn-blocks')}
            value={triggerType}
            options={[
              { label: 'Button Click', value: 'click' },
              { label: 'Time Delay (Auto)', value: 'delay' },
              { label: 'Scroll Depth %', value: 'scroll' },
              { label: 'Exit Intent (Mouse Leave)', value: 'exit' }
            ]}
            onChange={(val) => setAttributes({ triggerType: val })}
          />
          {triggerType === 'click' && <TextControl label={__('Trigger Button Label', 'shadcn-blocks')} value={buttonLabel} onChange={(val) => setAttributes({ buttonLabel: val })} />}
          {triggerType === 'delay' && <RangeControl label={__('Delay (ms)', 'shadcn-blocks')} value={delayMs} min={500} max={15000} step={500} onChange={(val) => setAttributes({ delayMs: val })} />}
          {triggerType === 'scroll' && <RangeControl label={__('Scroll Threshold (%)', 'shadcn-blocks')} value={scrollPct} min={10} max={95} onChange={(val) => setAttributes({ scrollPct: val })} />}
          <RangeControl label={__('Frequency Cap (Hours, 0 = always)', 'shadcn-blocks')} value={frequencyHours} min={0} max={720} onChange={(val) => setAttributes({ frequencyHours: val })} />
          <TextControl label={__('Modal Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextControl label={__('Modal Description', 'shadcn-blocks')} value={description} onChange={(val) => setAttributes({ description: val })} />
          <SelectControl
            label={__('Modal Width', 'shadcn-blocks')}
            value={maxWidth}
            options={[{ label: 'Small (24rem)', value: '24rem' }, { label: 'Medium (32rem)', value: '32rem' }, { label: 'Large (48rem)', value: '48rem' }]}
            onChange={(val) => setAttributes({ maxWidth: val })}
          />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <strong>{title}</strong>
          <span className="bcx-badge">{`Trigger: ${triggerType}`}</span>
        </div>
        {description && <p style={{ margin: '0.25rem 0 0', fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{description}</p>}
        <div {...innerBlocksProps} />
      </div>
    </>
  );
}
