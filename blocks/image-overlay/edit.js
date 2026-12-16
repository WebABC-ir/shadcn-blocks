import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck, RichText } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { imageUrl, eyebrow, title, subtitle, linkUrl, variant, aspectRatio } = attributes;
  const blockProps = useBlockProps({ className: `bcx-img-overlay bcx-img-overlay--${variant}`, style: { aspectRatio } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Image Overlay Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Overlay Style', 'shadcn-blocks')}
            value={variant}
            options={[
              { label: 'Always Visible Gradient', value: 'gradient' },
              { label: 'Reveal Content on Hover', value: 'hover-reveal' }
            ]}
            onChange={(val) => setAttributes({ variant: val })}
          />
          <SelectControl
            label={__('Aspect Ratio', 'shadcn-blocks')}
            value={aspectRatio}
            options={[{ label: '1:1', value: '1/1' }, { label: '4:3', value: '4/3' }, { label: '16:9', value: '16/9' }, { label: '3:4', value: '3/4' }]}
            onChange={(val) => setAttributes({ aspectRatio: val })}
          />
          <TextControl label={__('Eyebrow Badge', 'shadcn-blocks')} value={eyebrow} onChange={(val) => setAttributes({ eyebrow: val })} />
          <TextControl label={__('Destination URL', 'shadcn-blocks')} value={linkUrl} onChange={(val) => setAttributes({ linkUrl: val })} />
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(m) => setAttributes({ imageUrl: m.url || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <Button variant="secondary" onClick={open}>{imageUrl ? __('Change Image', 'shadcn-blocks') : __('Select Image', 'shadcn-blocks')}</Button>
              )}
            />
          </MediaUploadCheck>
        </PanelBody>
      </InspectorControls>
      <article {...blockProps}>
        {imageUrl && <img src={imageUrl} alt={title} className="bcx-img-overlay__bg" />}
        <div className="bcx-img-overlay__scrim" />
        <div className="bcx-img-overlay__content">
          {eyebrow && <span className="bcx-badge" style={{ alignSelf: 'flex-start' }}>{eyebrow}</span>}
          <RichText tagName="h3" style={{ margin: 0, fontSize: '1.125rem' }} value={title} onChange={(val) => setAttributes({ title: val })} />
          <RichText tagName="p" style={{ margin: 0, fontSize: '0.875rem', opacity: 0.85 }} value={subtitle} onChange={(val) => setAttributes({ subtitle: val })} />
        </div>
      </article>
    </>
  );
}
