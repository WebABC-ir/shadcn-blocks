import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { triggerText, tooltipText, placement } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-tooltip-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Tooltip Settings', 'shadcn-blocks')}>
          <TextControl label={__('Trigger Label', 'shadcn-blocks')} value={triggerText} onChange={(val) => setAttributes({ triggerText: val })} />
          <TextControl label={__('Tooltip Content', 'shadcn-blocks')} value={tooltipText} onChange={(val) => setAttributes({ tooltipText: val })} />
          <SelectControl
            label={__('Placement', 'shadcn-blocks')}
            value={placement}
            options={[
              { label: 'Top', value: 'top' },
              { label: 'Bottom', value: 'bottom' },
              { label: 'Start (Left in LTR)', value: 'start' },
              { label: 'End (Right in LTR)', value: 'end' }
            ]}
            onChange={(val) => setAttributes({ placement: val })}
          />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{triggerText}</span>
        <span style={{ marginInlineStart: 8, fontSize: '0.75rem', color: 'var(--muted-foreground)' }}>({tooltipText})</span>
      </div>
    </>
  );
}
