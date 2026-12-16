import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, RangeControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { align, prevLabel, nextLabel, midSize } = attributes;
  const blockProps = useBlockProps({ style: { display: 'flex', justifyContent: align, gap: 6, flexWrap: 'wrap' } });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Pagination Settings', 'shadcn-blocks')}>
          <SelectControl
            label={__('Alignment', 'shadcn-blocks')}
            value={align}
            options={[{ label: 'Start', value: 'flex-start' }, { label: 'Center', value: 'center' }, { label: 'End', value: 'flex-end' }]}
            onChange={(val) => setAttributes({ align: val })}
          />
          <TextControl label={__('Previous Label', 'shadcn-blocks')} value={prevLabel} onChange={(val) => setAttributes({ prevLabel: val })} />
          <TextControl label={__('Next Label', 'shadcn-blocks')} value={nextLabel} onChange={(val) => setAttributes({ nextLabel: val })} />
          <RangeControl label={__('Mid Size', 'shadcn-blocks')} value={midSize} min={1} max={5} onChange={(val) => setAttributes({ midSize: val })} />
        </PanelBody>
      </InspectorControls>
      <nav {...blockProps} aria-label="Pagination">
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{prevLabel}</span>
        <span className="bcx-btn bcx-btn--sm">1</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">2</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">3</span>
        <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{nextLabel}</span>
      </nav>
    </>
  );
}
