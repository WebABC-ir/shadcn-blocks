import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { title, subtitle, submitLabel, redirectUrl, showLostPassword } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner', style: { maxWidth: 420 } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Login Card Settings', 'shadcn-blocks')}>
          <TextControl label={__('Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextControl label={__('Subtitle', 'shadcn-blocks')} value={subtitle} onChange={(val) => setAttributes({ subtitle: val })} />
          <TextControl label={__('Submit Label', 'shadcn-blocks')} value={submitLabel} onChange={(val) => setAttributes({ submitLabel: val })} />
          <TextControl label={__('Redirect After Login URL', 'shadcn-blocks')} value={redirectUrl} onChange={(val) => setAttributes({ redirectUrl: val })} />
          <ToggleControl label={__('Show Lost Password Link', 'shadcn-blocks')} checked={showLostPassword} onChange={(val) => setAttributes({ showLostPassword: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <h3 style={{ margin: '0 0 0.25rem' }}>{title}</h3>
        <p style={{ margin: '0 0 1rem', fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{subtitle}</p>
        <div style={{ display: 'grid', gap: 12 }}>
          <div><span className="bcx-label">{__('Username or Email', 'shadcn-blocks')}</span><input className="bcx-input" readOnly /></div>
          <div><span className="bcx-label">{__('Password', 'shadcn-blocks')}</span><input type="password" className="bcx-input" readOnly /></div>
          <span className="bcx-btn" style={{ width: '100%' }}>{submitLabel}</span>
        </div>
      </div>
    </>
  );
}
