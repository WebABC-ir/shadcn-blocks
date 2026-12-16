import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { title, subtitle, submitLabel, autoLogin, redirectUrl } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner', style: { maxWidth: 440 } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Registration Form Settings', 'shadcn-blocks')}>
          <TextControl label={__('Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <TextControl label={__('Subtitle', 'shadcn-blocks')} value={subtitle} onChange={(val) => setAttributes({ subtitle: val })} />
          <TextControl label={__('Submit Label', 'shadcn-blocks')} value={submitLabel} onChange={(val) => setAttributes({ submitLabel: val })} />
          <ToggleControl label={__('Auto-Login After Registration', 'shadcn-blocks')} checked={autoLogin} onChange={(val) => setAttributes({ autoLogin: val })} />
          <TextControl label={__('Redirect URL (optional)', 'shadcn-blocks')} value={redirectUrl} onChange={(val) => setAttributes({ redirectUrl: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <h3 style={{ margin: '0 0 0.25rem' }}>{title}</h3>
        <p style={{ margin: '0 0 1rem', fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{subtitle}</p>
        <div style={{ display: 'grid', gap: 10 }}>
          <input className="bcx-input" placeholder={__('Username', 'shadcn-blocks')} readOnly />
          <input className="bcx-input" placeholder={__('Email', 'shadcn-blocks')} readOnly />
          <input className="bcx-input" type="password" placeholder={__('Password', 'shadcn-blocks')} readOnly />
          <span className="bcx-btn">{submitLabel}</span>
        </div>
      </div>
    </>
  );
}
