import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, ToggleControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { images, layout, columns, aspectRatio, enableLightbox } = attributes;
  const cls = `bcx-gallery${layout === 'masonry' ? ' bcx-gallery--masonry' : ''}`;
  const blockProps = useBlockProps({ className: cls, style: { '--bcx-gal-cols': columns } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Gallery Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Layout', 'shadcn-blocks')}
            value={layout}
            options={[
              { label: 'Grid', value: 'grid' },
              { label: 'Masonry', value: 'masonry' }
            ]}
            onChange={(val) => setAttributes({ layout: val })}
          />
          <RangeControl label={__('Columns', 'shadcn-blocks')} value={columns} min={1} max={5} onChange={(val) => setAttributes({ columns: val })} />
          {layout === 'grid' && (
            <SelectControl
              label={__('Aspect Ratio', 'shadcn-blocks')}
              value={aspectRatio}
              options={[
                { label: '1:1', value: '1/1' },
                { label: '4:3', value: '4/3' },
                { label: '16:9', value: '16/9' },
                { label: 'Auto', value: 'auto' }
              ]}
              onChange={(val) => setAttributes({ aspectRatio: val })}
            />
          )}
          <ToggleControl label={__('Enable Native Lightbox', 'shadcn-blocks')} checked={enableLightbox} onChange={(val) => setAttributes({ enableLightbox: val })} />
          <MediaUploadCheck>
            <MediaUpload
              multiple
              gallery
              value={images.map((i) => i.id).filter(Boolean)}
              onSelect={(selected) => setAttributes({
                images: selected.map((m) => ({ id: m.id, url: m.url, alt: m.alt || '', caption: m.caption || '' }))
              })}
              allowedTypes={['image']}
              render={({ open }) => (
                <Button variant="primary" onClick={open}>{images.length ? __('Edit Gallery Images', 'shadcn-blocks') : __('Select Gallery Images', 'shadcn-blocks')}</Button>
              )}
            />
          </MediaUploadCheck>
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {images.length === 0 ? (
          <div className="bcx-card bcx-card__inner" style={{ gridColumn: '1 / -1', textAlign: 'center', color: 'var(--muted-foreground)' }}>
            {__('Select images in the inspector to populate the Basecoat gallery.', 'shadcn-blocks')}
          </div>
        ) : images.map((img, idx) => (
          <figure key={idx} className="bcx-gallery__item" style={layout === 'grid' ? { aspectRatio } : undefined}>
            <img src={img.url} alt={img.alt} />
            {img.caption && <figcaption className="bcx-gallery__cap">{img.caption}</figcaption>}
          </figure>
        ))}
      </div>
    </>
  );
}
