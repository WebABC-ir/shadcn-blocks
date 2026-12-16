import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, SelectControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { triggerLabel, triggerVariant, title, description, cancelLabel, confirmLabel, confirmUrl, destructive } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-alert-dialog-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Alert Dialog Settings', 'shadcn-blocks')}>
          <TextControl label={__('Trigger Label', 'shadcn-blocks')} value={triggerLabel} onChange={(val) => setAttributes({ triggerLabel: val })} />
          <SelectControl
            label={__('Trigger Variant', 'shadcn-blocks')}
            value={triggerVariant}
            options={[{ label: 'Default', value: 'default' }, { label: 'Outline', value: 'outline' }, { label: 'Destructive', value: 'destructive' }]}
            onChange={(val) => setAttributes({ triggerVariant: val })}
          />
          <TextControl label={__('Dialog Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextareaControl label={__('Description', 'shadcn-blocks')} value={description} onChange={(val) => setAttributes({ description: val })} />
          <TextControl label={__('Cancel Label', 'shadcn-blocks')} value={cancelLabel} onChange={(val) => setAttributes({ cancelLabel: val })} />
          <TextControl label={__('Confirm Label', 'shadcn-blocks')} value={confirmLabel} onChange={(val) => setAttributes({ confirmLabel: val })} />
          <TextControl label={__('Confirm URL', 'shadcn-blocks')} value={confirmUrl} onChange={(val) => setAttributes({ confirmUrl: val })} />
          <ToggleControl label={__('Destructive Confirm Style', 'shadcn-blocks')} checked={destructive} onChange={(val) => setAttributes({ destructive: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className={`bcx-btn${triggerVariant !== 'default' ? ` bcx-btn--${triggerVariant}` : ''}`}>{triggerLabel}</span>
      </div>
    </>
  );
}
