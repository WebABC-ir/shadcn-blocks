import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { quote, author, role, variant, avatarUrl, enableShareX } = attributes;
  const cls = `bcx-quote${variant !== 'border' ? ` bcx-quote--${variant}` : ''}`;
  const blockProps = useBlockProps({ className: cls });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Blockquote Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Variant', 'shadcn-blocks')}
            value={variant}
            options={[
              { label: __('Border Start', 'shadcn-blocks'), value: 'border' },
              { label: __('Card', 'shadcn-blocks'), value: 'card' },
              { label: __('Centered', 'shadcn-blocks'), value: 'centered' }
            ]}
            onChange={(val) => setAttributes({ variant: val })}
          />
          <TextControl label={__('Author Name', 'shadcn-blocks')} value={author} onChange={(val) => setAttributes({ author: val })} />
          <TextControl label={__('Author Role / Source', 'shadcn-blocks')} value={role} onChange={(val) => setAttributes({ role: val })} />
          <ToggleControl label={__('Show Click-to-Post on X Button', 'shadcn-blocks')} checked={enableShareX} onChange={(val) => setAttributes({ enableShareX: val })} />
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(m) => setAttributes({ avatarUrl: m.url || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', gap: 8 }}>
                  <Button variant="secondary" onClick={open}>{avatarUrl ? __('Change Avatar', 'shadcn-blocks') : __('Select Avatar', 'shadcn-blocks')}</Button>
                  {avatarUrl && <Button isDestructive variant="link" onClick={() => setAttributes({ avatarUrl: '' })}>{__('Clear', 'shadcn-blocks')}</Button>}
                </div>
              )}
            />
          </MediaUploadCheck>
        </PanelBody>
      </InspectorControls>
      <blockquote {...blockProps}>
        <RichText tagName="p" className="bcx-quote__text" value={quote} onChange={(val) => setAttributes({ quote: val })} />
        <footer className="bcx-quote__cite">
          {avatarUrl && <span className="bcx-avatar bcx-avatar--sm"><img src={avatarUrl} alt={author} /></span>}
          <div>
            <strong>{author}</strong>
            {role && <span style={{ color: 'var(--muted-foreground)', marginInlineStart: 6 }}>{role}</span>}
          </div>
        </footer>
      </blockquote>
    </>
  );
}
