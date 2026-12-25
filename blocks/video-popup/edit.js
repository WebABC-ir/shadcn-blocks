import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl, Button, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { videoUrl, posterUrl, aspectRatio, title, enableSchema } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-video-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Video Popup Settings', 'shadcn-blocks')}>
          <TextControl label={__('Video URL (YouTube / Vimeo / MP4)', 'shadcn-blocks')} value={videoUrl} onChange={(val) => setAttributes({ videoUrl: val })} />
          <TextControl label={__('Accessible Label / Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <SelectControl
            label={__('Aspect Ratio', 'shadcn-blocks')}
            value={aspectRatio}
            options={[
              { label: '16:9', value: '16/9' },
              { label: '4:3', value: '4/3' },
              { label: '21:9', value: '21/9' }
            ]}
            onChange={(val) => setAttributes({ aspectRatio: val })}
          />
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(m) => setAttributes({ posterUrl: m.url || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', gap: 8 }}>
                  <Button variant="secondary" onClick={open}>{posterUrl ? __('Change Poster', 'shadcn-blocks') : __('Select Poster Image', 'shadcn-blocks')}</Button>
                  {posterUrl && <Button isDestructive variant="link" onClick={() => setAttributes({ posterUrl: '' })}>{__('Clear', 'shadcn-blocks')}</Button>}
                </div>
              )}
            />
          </MediaUploadCheck>
          <ToggleControl label={__('Output VideoObject JSON-LD Schema', 'shadcn-blocks')} checked={!!enableSchema} onChange={(val) => setAttributes({ enableSchema: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-video-poster" style={{ aspectRatio, minHeight: 200 }}>
          {posterUrl ? <img src={posterUrl} alt={title} /> : <div style={{ padding: '4rem 2rem', textAlign: 'center', color: '#fafafa' }}>{title}</div>}
          <span className="bcx-video-play" aria-hidden="true">&#9654;</span>
        </div>
      </div>
    </>
  );
}
