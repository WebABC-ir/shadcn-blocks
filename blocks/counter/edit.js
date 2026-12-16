import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { target, prefix, suffix, decimals, label, visualMode, progressPct } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner bcx-counter' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Stat Counter Settings', 'shadcn-blocks')}>
          <TextControl label={__('Target Number', 'shadcn-blocks')} type="number" value={target} onChange={(val) => setAttributes({ target: Number(val) || 0 })} />
          <TextControl label={__('Prefix', 'shadcn-blocks')} value={prefix} onChange={(val) => setAttributes({ prefix: val })} />
          <TextControl label={__('Suffix', 'shadcn-blocks')} value={suffix} onChange={(val) => setAttributes({ suffix: val })} />
          <RangeControl label={__('Decimal Places', 'shadcn-blocks')} value={decimals} min={0} max={3} onChange={(val) => setAttributes({ decimals: val })} />
          <TextControl label={__('Label', 'shadcn-blocks')} value={label} onChange={(val) => setAttributes({ label: val })} />
          <SelectControl
            label={__('Progress Visual', 'shadcn-blocks')}
            value={visualMode}
            options={[{ label: 'None', value: 'none' }, { label: 'Linear Bar', value: 'bar' }, { label: 'SVG Circle Ring', value: 'ring' }]}
            onChange={(val) => setAttributes({ visualMode: val })}
          />
          {visualMode !== 'none' && <RangeControl label={__('Progress (%)', 'shadcn-blocks')} value={progressPct} min={0} max={100} onChange={(val) => setAttributes({ progressPct: val })} />}
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <div className="bcx-counter__val">{`${prefix}${Number(target).toFixed(decimals)}${suffix}`}</div>
        <div style={{ fontSize: '0.875rem', color: 'var(--muted-foreground)' }}>{label}</div>
      </div>
    </>
  );
}
