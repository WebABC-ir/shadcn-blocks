import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, ToggleControl } from '@wordpress/components';

const PATHS = {
  wave: 'M0,64 C320,120 640,0 960,64 C1120,96 1280,88 1440,64 L1440,120 L0,120 Z',
  curve: 'M0,0 Q720,120 1440,0 L1440,120 L0,120 Z',
  tilt: 'M0,120 L1440,0 L1440,120 Z',
  triangle: 'M0,120 L720,12 L1440,120 Z',
  mountains: 'M0,120 L260,36 L520,92 L840,18 L1120,86 L1440,28 L1440,120 Z',
  zigzag: 'M0,120 L120,40 L240,120 L360,40 L480,120 L600,40 L720,120 L840,40 L960,120 L1080,40 L1200,120 L1320,40 L1440,120 Z'
};

export default function Edit({ attributes, setAttributes }) {
  const { shape, layers, height, colorToken, flipX, flipY } = attributes;
  const cls = [
    'bcx-shape-divider',
    flipX ? 'bcx-shape-divider--flip-x' : '',
    flipY ? 'bcx-shape-divider--flip-y' : ''
  ].filter(Boolean).join(' ');

  const blockProps = useBlockProps({ className: cls, style: { '--bcx-divider-h': `${height}px`, color: `var(--${colorToken})` } });
  const d = PATHS[shape] || PATHS.wave;

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Shape Divider Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Shape', 'shadcn-blocks')}
            value={shape}
            options={[
              { label: 'Wave', value: 'wave' },
              { label: 'Curve', value: 'curve' },
              { label: 'Tilt', value: 'tilt' },
              { label: 'Triangle', value: 'triangle' },
              { label: 'Mountains', value: 'mountains' },
              { label: 'Zigzag', value: 'zigzag' }
            ]}
            onChange={(val) => setAttributes({ shape: val })}
          />
          <RangeControl label={__('Stacked Layers', 'shadcn-blocks')} value={layers} min={1} max={3} onChange={(val) => setAttributes({ layers: val })} />
          <RangeControl label={__('Height (px)', 'shadcn-blocks')} value={height} min={24} max={220} onChange={(val) => setAttributes({ height: val })} />
          <SelectControl
            label={__('Color Token', 'shadcn-blocks')}
            value={colorToken}
            options={[
              { label: 'Background', value: 'background' },
              { label: 'Muted', value: 'muted' },
              { label: 'Card', value: 'card' },
              { label: 'Primary', value: 'primary' }
            ]}
            onChange={(val) => setAttributes({ colorToken: val })}
          />
          <ToggleControl label={__('Flip Horizontal', 'shadcn-blocks')} checked={flipX} onChange={(val) => setAttributes({ flipX: val })} />
          <ToggleControl label={__('Flip Vertical', 'shadcn-blocks')} checked={flipY} onChange={(val) => setAttributes({ flipY: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
          {layers >= 3 && <path d={d} fill="currentColor" opacity="0.25" transform="translate(0, -14)" />}
          {layers >= 2 && <path d={d} fill="currentColor" opacity="0.5" transform="translate(0, -7)" />}
          <path d={d} fill="currentColor" />
        </svg>
      </div>
    </>
  );
}
