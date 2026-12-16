import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { tag, text, eyebrow, size, align, gradient, typedWords, dynamicSource, dynamicKey } = attributes;
  const blockProps = useBlockProps({
    className: 'bcx-heading-wrap',
    style: { textAlign: align, alignItems: align === 'center' ? 'center' : align === 'end' ? 'flex-end' : 'flex-start' }
  });

  const Tag = tag || 'h2';

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Heading Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('HTML Tag', 'shadcn-blocks')}
            value={tag}
            options={['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div'].map((t) => ({ label: t.toUpperCase(), value: t }))}
            onChange={(val) => setAttributes({ tag: val })}
          />
          <SelectControl
            label={__('Fluid Size', 'shadcn-blocks')}
            value={size}
            options={[
              { label: 'Small', value: 'sm' },
              { label: 'Medium', value: 'md' },
              { label: 'Large', value: 'lg' },
              { label: 'Extra Large', value: 'xl' }
            ]}
            onChange={(val) => setAttributes({ size: val })}
          />
          <SelectControl
            label={__('Alignment', 'shadcn-blocks')}
            value={align}
            options={[
              { label: 'Start', value: 'start' },
              { label: 'Center', value: 'center' },
              { label: 'End', value: 'end' }
            ]}
            onChange={(val) => setAttributes({ align: val })}
          />
          <TextControl label={__('Eyebrow / Kicker Badge', 'shadcn-blocks')} value={eyebrow} onChange={(val) => setAttributes({ eyebrow: val })} />
          <ToggleControl label={__('Subtle Gradient Text', 'shadcn-blocks')} checked={gradient} onChange={(val) => setAttributes({ gradient: val })} />
          <TextControl label={__('Typed Words (comma-separated, optional)', 'shadcn-blocks')} value={typedWords} onChange={(val) => setAttributes({ typedWords: val })} />
        </PanelBody>
        <PanelBody title={__('Dynamic Field Binding', 'shadcn-blocks')} initialOpen={false}>
          <SelectControl
            label={__('Source', 'shadcn-blocks')}
            value={dynamicSource}
            options={[
              { label: 'None (Static)', value: 'none' },
              { label: 'WP Core', value: 'wp' },
              { label: 'Post Meta', value: 'post_meta' },
              { label: 'ACF', value: 'acf' },
              { label: 'Meta Box', value: 'metabox' },
              { label: 'Pods', value: 'pods' }
            ]}
            onChange={(val) => setAttributes({ dynamicSource: val })}
          />
          {dynamicSource !== 'none' && (
            <TextControl label={__('Field Key', 'shadcn-blocks')} value={dynamicKey} onChange={(val) => setAttributes({ dynamicKey: val })} />
          )}
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {eyebrow && <span className="bcx-eyebrow">{eyebrow}</span>}
        <RichText
          tagName={Tag}
          className={`bcx-heading bcx-heading--${size}${gradient ? ' bcx-heading--gradient' : ''}`}
          value={text}
          onChange={(val) => setAttributes({ text: val })}
          placeholder={__('Write heading...', 'shadcn-blocks')}
        />
      </div>
    </>
  );
}
