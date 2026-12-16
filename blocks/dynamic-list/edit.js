import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { source, key, subKey, display } = attributes;
  const blockProps = useBlockProps({ style: { display: 'flex', gap: 8, flexWrap: 'wrap' } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Dynamic List Source', 'shadcn-blocks')}>
          <SelectControl
            label={__('Source', 'shadcn-blocks')}
            value={source}
            options={[
              { label: 'Post Categories', value: 'categories' },
              { label: 'Post Tags', value: 'tags' },
              { label: 'Custom Taxonomy', value: 'taxonomy' },
              { label: 'Post Meta (comma/array)', value: 'post_meta' },
              { label: 'ACF Repeater', value: 'acf_repeater' },
              { label: 'Meta Box Group', value: 'metabox_group' }
            ]}
            onChange={(val) => setAttributes({ source: val })}
          />
          {['taxonomy', 'post_meta', 'acf_repeater', 'metabox_group'].includes(source) && (
            <TextControl label={__('Taxonomy / Field Key', 'shadcn-blocks')} value={key} onChange={(val) => setAttributes({ key: val })} />
          )}
          {['acf_repeater', 'metabox_group'].includes(source) && (
            <TextControl label={__('Repeater Subfield Key', 'shadcn-blocks')} value={subKey} onChange={(val) => setAttributes({ subKey: val })} />
          )}
          <SelectControl
            label={__('Display Style', 'shadcn-blocks')}
            value={display}
            options={[{ label: 'Badges', value: 'badges' }, { label: 'Bulleted List', value: 'list' }, { label: 'Cards', value: 'cards' }]}
            onChange={(val) => setAttributes({ display: val })}
          />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <span className="bcx-badge">{`${source}: Item 1`}</span>
        <span className="bcx-badge bcx-badge--secondary">{`${source}: Item 2`}</span>
        <span className="bcx-badge bcx-badge--outline">{`${source}: Item 3`}</span>
      </div>
    </>
  );
}
