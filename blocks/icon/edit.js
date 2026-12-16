import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { icon, customSvg, shape, size, title, description, linkUrl, cardMode, animation } = attributes;
  const icons = (window.shadcnBlocksConfig && window.shadcnBlocksConfig.icons) || ['sparkles', 'zap', 'shield', 'layers', 'code', 'rocket'];
  const blockProps = useBlockProps({ className: `bcx-icon-box${cardMode ? ' bcx-card bcx-card--hover bcx-card__inner' : ''}` });

  const badgeCls = [
    'bcx-icon-badge',
    shape === 'circle' ? 'bcx-icon-badge--circle' : '',
    shape === 'primary' ? 'bcx-icon-badge--primary' : '',
    animation && animation !== 'none' ? `bcx-svg-anim--${animation}` : ''
  ].filter(Boolean).join(' ');

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Icon & Box Settings', 'shadcn-blocks')}>
          <SelectControl label={__('Lucide Icon', 'shadcn-blocks')} value={icon} options={icons.map((i) => ({ label: i, value: i }))} onChange={(val) => setAttributes({ icon: val })} />
          <SelectControl
            label={__('Badge Style', 'shadcn-blocks')}
            value={shape}
            options={[
              { label: 'Rounded Secondary', value: 'rounded' },
              { label: 'Circle Secondary', value: 'circle' },
              { label: 'Primary Filled', value: 'primary' }
            ]}
            onChange={(val) => setAttributes({ shape: val })}
          />
          <SelectControl
            label={__('SVG Animation', 'shadcn-blocks')}
            value={animation}
            options={[
              { label: 'None', value: 'none' },
              { label: 'Stroke Draw', value: 'draw' },
              { label: 'Pulse', value: 'pulse' },
              { label: 'Float', value: 'float' },
              { label: 'Spin Slow', value: 'spin-slow' },
              { label: 'Scale Hover', value: 'scale-hover' }
            ]}
            onChange={(val) => setAttributes({ animation: val })}
          />
          <RangeControl label={__('Icon Size (px)', 'shadcn-blocks')} value={size} min={14} max={48} onChange={(val) => setAttributes({ size: val })} />
          <ToggleControl label={__('Render as Info Box Card', 'shadcn-blocks')} checked={cardMode} onChange={(val) => setAttributes({ cardMode: val })} />
          <TextControl label={__('Link URL (optional)', 'shadcn-blocks')} value={linkUrl} onChange={(val) => setAttributes({ linkUrl: val })} />
          <TextareaControl label={__('Custom Sanitized SVG (optional)', 'shadcn-blocks')} value={customSvg} onChange={(val) => setAttributes({ customSvg: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className={badgeCls} aria-hidden="true">&#10022;</span>
        <RichText tagName="h3" style={{ margin: 0, fontSize: '1.05rem', fontWeight: 600 }} value={title} onChange={(val) => setAttributes({ title: val })} placeholder={__('Title...', 'shadcn-blocks')} />
        <RichText tagName="p" style={{ margin: 0, fontSize: '0.875rem', color: 'var(--muted-foreground)' }} value={description} onChange={(val) => setAttributes({ description: val })} placeholder={__('Description...', 'shadcn-blocks')} />
      </div>
    </>
  );
}
