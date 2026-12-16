import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { content, columns, columnRule, dropCap, variant } = attributes;
  const cls = [
    'bcx-etext',
    `bcx-etext--${variant}`,
    dropCap ? 'bcx-etext--dropcap' : '',
    columnRule ? 'bcx-etext--rule' : ''
  ].filter(Boolean).join(' ');
  const blockProps = useBlockProps({ className: cls, style: { '--bcx-text-cols': columns } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Editorial Text Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Style Variant', 'shadcn-blocks')}
            value={variant}
            options={[
              { label: 'Plain Editorial', value: 'plain' },
              { label: 'Lead Paragraph', value: 'lead' },
              { label: 'Highlight Callout Box', value: 'highlight' }
            ]}
            onChange={(val) => setAttributes({ variant: val })}
          />
          <RangeControl label={__('Columns', 'shadcn-blocks')} value={columns} min={1} max={3} onChange={(val) => setAttributes({ columns: val })} />
          {columns > 1 && <ToggleControl label={__('Show Column Divider Rule', 'shadcn-blocks')} checked={columnRule} onChange={(val) => setAttributes({ columnRule: val })} />}
          <ToggleControl label={__('Drop Cap First Letter', 'shadcn-blocks')} checked={dropCap} onChange={(val) => setAttributes({ dropCap: val })} />
        </PanelBody>
      </InspectorControls>
      <RichText tagName="div" {...blockProps} value={content} onChange={(val) => setAttributes({ content: val })} placeholder={__('Write editorial copy...', 'shadcn-blocks')} />
    </>
  );
}
