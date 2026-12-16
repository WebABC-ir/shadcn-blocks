import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { provider, query, lat, lng, zoom, height, facade } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-map-wrap', style: { height } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Map Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Map Provider', 'shadcn-blocks')}
            value={provider}
            options={[{ label: 'OpenStreetMap (No API Key)', value: 'osm' }, { label: 'Google Maps Embed', value: 'google' }]}
            onChange={(val) => setAttributes({ provider: val })}
          />
          {provider === 'google' ? (
            <TextControl label={__('Address / Place Query', 'shadcn-blocks')} value={query} onChange={(val) => setAttributes({ query: val })} />
          ) : (
            <>
              <TextControl label={__('Latitude', 'shadcn-blocks')} value={lat} onChange={(val) => setAttributes({ lat: val })} />
              <TextControl label={__('Longitude', 'shadcn-blocks')} value={lng} onChange={(val) => setAttributes({ lng: val })} />
            </>
          )}
          <RangeControl label={__('Zoom', 'shadcn-blocks')} value={zoom} min={2} max={18} onChange={(val) => setAttributes({ zoom: val })} />
          <RangeControl label={__('Height (px)', 'shadcn-blocks')} value={height} min={180} max={640} onChange={(val) => setAttributes({ height: val })} />
          <ToggleControl label={__('Privacy Click-to-Load Facade (0 KB until click)', 'shadcn-blocks')} checked={facade} onChange={(val) => setAttributes({ facade: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-map-facade">
          <strong>{provider === 'google' ? query : `${lat}, ${lng}`}</strong>
          <span className="bcx-badge">{facade ? __('Click-to-Load Facade Enabled', 'shadcn-blocks') : __('Direct Iframe', 'shadcn-blocks')}</span>
        </div>
      </div>
    </>
  );
}
