import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { mediaPosition, mediaUrl, mediaAlt, aspectRatio, mobileMediaFirst } = attributes;
  const cls = [
    'bcx-split',
    mediaPosition === 'end' ? 'bcx-split--media-end' : '',
    mobileMediaFirst ? 'bcx-split--mobile-media-first' : ''
  ].filter(Boolean).join(' ');

  const blockProps = useBlockProps({ className: cls });
  const innerBlocksProps = useInnerBlocksProps({ className: 'bcx-split__content' }, {
    template: [['core/heading', { content: 'Built for speed' }], ['core/paragraph', { content: 'Pair crisp media with arbitrary Gutenberg blocks.' }]]
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Split Content Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Media Placement', 'shadcn-blocks')}
            value={mediaPosition}
            options={[
              { label: __('Start (Left in LTR)', 'shadcn-blocks'), value: 'start' },
              { label: __('End (Right in LTR)', 'shadcn-blocks'), value: 'end' }
            ]}
            onChange={(val) => setAttributes({ mediaPosition: val })}
          />
          <SelectControl
            label={__('Aspect Ratio', 'shadcn-blocks')}
            value={aspectRatio}
            options={[
              { label: '16:9', value: '16/9' },
              { label: '4:3', value: '4/3' },
              { label: '1:1', value: '1/1' },
              { label: 'Auto', value: 'auto' }
            ]}
            onChange={(val) => setAttributes({ aspectRatio: val })}
          />
          <ToggleControl label={__('Show Media First on Mobile', 'shadcn-blocks')} checked={mobileMediaFirst} onChange={(val) => setAttributes({ mobileMediaFirst: val })} />
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(m) => setAttributes({ mediaUrl: m.url || '', mediaAlt: m.alt || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', gap: 8, marginBottom: 12 }}>
                  <Button variant="secondary" onClick={open}>{mediaUrl ? __('Change Media', 'shadcn-blocks') : __('Select Image', 'shadcn-blocks')}</Button>
                  {mediaUrl && <Button isDestructive variant="link" onClick={() => setAttributes({ mediaUrl: '' })}>{__('Remove', 'shadcn-blocks')}</Button>}
                </div>
              )}
            />
          </MediaUploadCheck>
          <TextControl label={__('Alt Text', 'shadcn-blocks')} value={mediaAlt} onChange={(val) => setAttributes({ mediaAlt: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-split__media" style={{ aspectRatio }}>
          {mediaUrl ? <img src={mediaUrl} alt={mediaAlt} /> : <div style={{ padding: '4rem 2rem', textAlign: 'center', color: 'var(--muted-foreground)' }}>{__('Select split media in inspector', 'shadcn-blocks')}</div>}
        </div>
        <div {...innerBlocksProps} />
      </div>
    </>
  );
}
