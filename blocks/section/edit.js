import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, RangeControl, TextControl, Button } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { maxWidth, surface, padding, sticky, stickyOffset, clickableUrl, bgImage, overlayOpacity } = attributes;

  const classes = [
    'bcx-section',
    `bcx-section--surface-${surface}`,
    `bcx-section--pad-${padding}`,
    sticky ? 'bcx-section--sticky' : ''
  ].filter(Boolean).join(' ');

  const blockProps = useBlockProps({
    className: classes,
    style: bgImage ? { backgroundImage: `url(${bgImage})`, backgroundSize: 'cover', backgroundPosition: 'center' } : undefined
  });
  const innerBlocksProps = useInnerBlocksProps({ className: `bcx-section__inner bcx-section__inner--${maxWidth}` });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Section Layout', 'shadcn-blocks')}>
          <SelectControl
            label={__('Content Width', 'shadcn-blocks')}
            value={maxWidth}
            options={[
              { label: __('Content (768px)', 'shadcn-blocks'), value: 'content' },
              { label: __('Wide (1280px)', 'shadcn-blocks'), value: 'wide' },
              { label: __('Full Bleed', 'shadcn-blocks'), value: 'full' }
            ]}
            onChange={(val) => setAttributes({ maxWidth: val })}
          />
          <SelectControl
            label={__('Surface', 'shadcn-blocks')}
            value={surface}
            options={[
              { label: __('Transparent', 'shadcn-blocks'), value: 'transparent' },
              { label: __('Background', 'shadcn-blocks'), value: 'background' },
              { label: __('Card', 'shadcn-blocks'), value: 'card' },
              { label: __('Muted', 'shadcn-blocks'), value: 'muted' },
              { label: __('Primary', 'shadcn-blocks'), value: 'primary' }
            ]}
            onChange={(val) => setAttributes({ surface: val })}
          />
          <SelectControl
            label={__('Vertical Padding', 'shadcn-blocks')}
            value={padding}
            options={[
              { label: __('None', 'shadcn-blocks'), value: 'none' },
              { label: __('Small', 'shadcn-blocks'), value: 'sm' },
              { label: __('Medium (Default)', 'shadcn-blocks'), value: 'md' },
              { label: __('Large', 'shadcn-blocks'), value: 'lg' }
            ]}
            onChange={(val) => setAttributes({ padding: val })}
          />
          <ToggleControl label={__('Sticky Section', 'shadcn-blocks')} checked={sticky} onChange={(val) => setAttributes({ sticky: val })} />
          {sticky && (
            <RangeControl label={__('Sticky Top Offset (px)', 'shadcn-blocks')} value={stickyOffset} min={0} max={200} onChange={(val) => setAttributes({ stickyOffset: val })} />
          )}
          <TextControl label={__('Clickable Card URL (optional)', 'shadcn-blocks')} value={clickableUrl} onChange={(val) => setAttributes({ clickableUrl: val })} />
        </PanelBody>
        <PanelBody title={__('Background Media', 'shadcn-blocks')} initialOpen={false}>
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(media) => setAttributes({ bgImage: media.url || '' })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', gap: 8, marginBottom: 12 }}>
                  <Button variant="secondary" onClick={open}>{bgImage ? __('Change Image', 'shadcn-blocks') : __('Select Image', 'shadcn-blocks')}</Button>
                  {bgImage && <Button isDestructive variant="link" onClick={() => setAttributes({ bgImage: '' })}>{__('Clear', 'shadcn-blocks')}</Button>}
                </div>
              )}
            />
          </MediaUploadCheck>
          {bgImage && (
            <RangeControl label={__('Overlay Opacity (%)', 'shadcn-blocks')} value={overlayOpacity} min={0} max={95} onChange={(val) => setAttributes({ overlayOpacity: val })} />
          )}
        </PanelBody>
      </InspectorControls>
      <section {...blockProps}>
        <div {...innerBlocksProps} />
      </section>
    </>
  );
}
