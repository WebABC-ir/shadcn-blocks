import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { filename, language, code, gistUrl, showCopy } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-code-block' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Code Block Settings', 'shadcn-blocks')}>
          <TextControl label={__('Filename Header', 'shadcn-blocks')} value={filename} onChange={(val) => setAttributes({ filename: val })} />
          <TextControl label={__('Language Badge', 'shadcn-blocks')} value={language} onChange={(val) => setAttributes({ language: val })} />
          <TextareaControl label={__('Code Content', 'shadcn-blocks')} rows={8} value={code} onChange={(val) => setAttributes({ code: val })} />
          <TextControl label={__('Or GitHub Gist URL (optional)', 'shadcn-blocks')} value={gistUrl} onChange={(val) => setAttributes({ gistUrl: val })} />
          <ToggleControl label={__('Show Copy Button', 'shadcn-blocks')} checked={showCopy} onChange={(val) => setAttributes({ showCopy: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', padding: '0.5rem 0.875rem', borderBottom: '1px solid var(--border)', background: 'var(--muted)' }}>
          <span style={{ fontFamily: 'var(--font-mono)', fontSize: '0.8125rem' }}>{filename || gistUrl}</span>
          <div style={{ display: 'flex', gap: 6, alignItems: 'center' }}>
            {language && <span className="bcx-badge">{language}</span>}
            {showCopy && <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{__('Copy', 'shadcn-blocks')}</span>}
          </div>
        </div>
        <pre style={{ margin: 0, padding: '1rem', overflow: 'auto', fontFamily: 'var(--font-mono)', fontSize: '0.8125rem' }}>
          <code>{gistUrl ? `Gist: ${gistUrl}` : code}</code>
        </pre>
      </div>
    </>
  );
}
