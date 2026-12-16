import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl, ToggleControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { url, alt, caption, aspectRatio, mask, hoverFilter, overlayColor, overlayOpacity, enableLightbox } = attributes;
  const blockProps = useBlockProps({ className: `bcx-adv-img bcx-adv-img--mask-${mask} bcx-adv-img--hover-${hoverFilter}` });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Image & Mask Settings', 'shadcn-blocks')}>
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(m) => setAttributes({ url: m.url || '', alt: m.alt || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', gap: 8, marginBottom: 12 }}>
                  <Button variant="secondary" onClick={open}>{url ? __('Change Image', 'shadcn-blocks') : __('Select Image', 'shadcn-blocks')}</Button>
                  {url && <Button isDestructive variant="link" onClick={() => setAttributes({ url: '' })}>{__('Clear', 'shadcn-blocks')}</Button>}
                </div>
              )}
            />
          </MediaUploadCheck>
          <TextControl label={__('Image URL', 'shadcn-blocks')} value={url} onChange={(val) => setAttributes({ url: val })} />
          <TextControl label={__('Alt Text', 'shadcn-blocks')} value={alt} onChange={(val) => setAttributes({ alt: val })} />
          <TextControl label={__('Caption', 'shadcn-blocks')} value={caption} onChange={(val) => setAttributes({ caption: val })} />
          <SelectControl
            label={__('Aspect Ratio', 'shadcn-blocks')}
            value={aspectRatio}
            options={[
              { label: 'Auto', value: 'auto' },
              { label: '1:1 Square', value: '1/1' },
              { label: '4:3 Classic', value: '4/3' },
              { label: '16:9 Wide', value: '16/9' },
              { label: '3:4 Portrait', value: '3/4' }
            ]}
            onChange={(val) => setAttributes({ aspectRatio: val })}
          />
          <SelectControl
            label={__('Mask Shape', 'shadcn-blocks')}
            value={mask}
            options={[
              { label: 'None (Radius Token)', value: 'none' },
              { label: 'Circle', value: 'circle' },
              { label: 'Squircle', value: 'squircle' },
              { label: 'Arch', value: 'arch' },
              { label: 'Pill', value: 'pill' },
              { label: 'Hexagon', value: 'hexagon' },
              { label: 'Diamond', value: 'diamond' },
              { label: 'Organic Blob 1', value: 'blob-1' },
              { label: 'Organic Blob 2', value: 'blob-2' },
              { label: 'Organic Blob 3', value: 'blob-3' }
            ]}
            onChange={(val) => setAttributes({ mask: val })}
          />
          <SelectControl
            label={__('Hover Filter', 'shadcn-blocks')}
            value={hoverFilter}
            options={[
              { label: 'None', value: 'none' },
              { label: 'Zoom', value: 'zoom' },
              { label: 'Grayscale to Color', value: 'grayscale-to-color' },
              { label: 'Brighten', value: 'brighten' }
            ]}
            onChange={(val) => setAttributes({ hoverFilter: val })}
          />
          <TextControl label={__('Overlay Color (hex/rgba)', 'shadcn-blocks')} value={overlayColor} onChange={(val) => setAttributes({ overlayColor: val })} />
          <RangeControl label={__('Overlay Opacity (%)', 'shadcn-blocks')} value={overlayOpacity} min={0} max={90} onChange={(val) => setAttributes({ overlayOpacity: val })} />
          <ToggleControl label={__('Open in Native Lightbox', 'shadcn-blocks')} checked={enableLightbox} onChange={(val) => setAttributes({ enableLightbox: val })} />
        </PanelBody>
      </InspectorControls>
      <figure {...blockProps} style={{ margin: 0 }}>
        <div className="bcx-adv-img__frame" style={{ aspectRatio }}>
          {url ? <img src={url} alt={alt} /> : <div style={{ padding: '3.5rem 1.5rem', textAlign: 'center', color: 'var(--muted-foreground)' }}>{__('Select image in inspector', 'shadcn-blocks')}</div>}
        </div>
        {caption && <figcaption className="bcx-gallery__cap">{caption}</figcaption>}
      </figure>
    </>
  );
}
