import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { triggerLabel, triggerUrl, title, badge, description, footerMeta, avatarUrl, align } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-hover-card-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Hover Card Settings', 'shadcn-blocks')}>
          <TextControl label={__('Trigger Label', 'shadcn-blocks')} value={triggerLabel} onChange={(val) => setAttributes({ triggerLabel: val })} />
          <TextControl label={__('Trigger URL', 'shadcn-blocks')} value={triggerUrl} onChange={(val) => setAttributes({ triggerUrl: val })} />
          <TextControl label={__('Card Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextControl label={__('Badge', 'shadcn-blocks')} value={badge} onChange={(val) => setAttributes({ badge: val })} />
          <TextareaControl label={__('Description', 'shadcn-blocks')} value={description} onChange={(val) => setAttributes({ description: val })} />
          <TextControl label={__('Footer Meta', 'shadcn-blocks')} value={footerMeta} onChange={(val) => setAttributes({ footerMeta: val })} />
          <TextControl label={__('Avatar URL (optional)', 'shadcn-blocks')} value={avatarUrl} onChange={(val) => setAttributes({ avatarUrl: val })} />
          <SelectControl label={__('Alignment', 'shadcn-blocks')} value={align} options={[{ label: 'Start', value: 'start' }, { label: 'End', value: 'end' }]} onChange={(val) => setAttributes({ align: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{triggerLabel}</span>
        <div className="bcx-card bcx-card__inner" style={{ marginTop: 8, maxWidth: 320, gap: '0.4rem' }}>
          <strong>{title}</strong>
          <p style={{ margin: 0, fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{description}</p>
        </div>
      </div>
    </>
  );
}
