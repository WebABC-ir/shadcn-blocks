import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, TextControl, TextareaControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { authorMode, name, role, bio, avatarUrl, githubUrl, twitterUrl, linkedinUrl } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card--hover bcx-card__inner' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Profile Settings', 'shadcn-blocks')}>
          <ToggleControl label={__('Auto-Bind Current Post Author', 'shadcn-blocks')} checked={authorMode} onChange={(val) => setAttributes({ authorMode: val })} />
          {!authorMode && (
            <>
              <TextControl label={__('Name', 'shadcn-blocks')} value={name} onChange={(val) => setAttributes({ name: val })} />
              <TextControl label={__('Role / Badge', 'shadcn-blocks')} value={role} onChange={(val) => setAttributes({ role: val })} />
              <TextareaControl label={__('Bio', 'shadcn-blocks')} value={bio} onChange={(val) => setAttributes({ bio: val })} />
              <MediaUploadCheck>
                <MediaUpload
                  onSelect={(m) => setAttributes({ avatarUrl: m.url || '' })}
                  allowedTypes={['image']}
                  render={({ open }) => (
                    <Button variant="secondary" onClick={open}>{avatarUrl ? __('Change Avatar', 'shadcn-blocks') : __('Select Avatar', 'shadcn-blocks')}</Button>
                  )}
                />
              </MediaUploadCheck>
            </>
          )}
          <TextControl label={__('GitHub URL', 'shadcn-blocks')} value={githubUrl} onChange={(val) => setAttributes({ githubUrl: val })} />
          <TextControl label={__('X / Twitter URL', 'shadcn-blocks')} value={twitterUrl} onChange={(val) => setAttributes({ twitterUrl: val })} />
          <TextControl label={__('LinkedIn URL', 'shadcn-blocks')} value={linkedinUrl} onChange={(val) => setAttributes({ linkedinUrl: val })} />
        </PanelBody>
      </InspectorControls>
      <article {...blockProps}>
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.875rem', marginBottom: '0.75rem' }}>
          <span className="bcx-avatar bcx-avatar--lg">
            {avatarUrl ? <img src={avatarUrl} alt={name} /> : (name || 'U').slice(0, 2).toUpperCase()}
          </span>
          <div>
            <strong style={{ display: 'block' }}>{authorMode ? __('(Current Post Author)', 'shadcn-blocks') : name}</strong>
            {role && <span className="bcx-badge bcx-badge--secondary" style={{ marginTop: 4 }}>{role}</span>}
          </div>
        </div>
        <p style={{ margin: 0, fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{bio}</p>
      </article>
    </>
  );
}
