import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, ToggleControl } from '@wordpress/components';

const RATIO_TEMPLATES = {
  'equal-2': 'repeat(2, minmax(0, 1fr))',
  'equal-3': 'repeat(3, minmax(0, 1fr))',
  'equal-4': 'repeat(4, minmax(0, 1fr))',
  'equal-5': 'repeat(5, minmax(0, 1fr))',
  'equal-6': 'repeat(6, minmax(0, 1fr))',
  '2fr-1fr': '2fr 1fr',
  '1fr-2fr': '1fr 2fr',
  '3fr-1fr': '3fr 1fr',
  '1fr-2fr-1fr': '1fr 2fr 1fr'
};

export default function Edit({ attributes, setAttributes }) {
  const { ratio, tabletCols, mobileCols, gap, alignItems, reverseMobile } = attributes;

  const blockProps = useBlockProps({
    className: `bcx-row${reverseMobile ? ' bcx-row--reverse-mobile' : ''}`,
    style: {
      '--bcx-cols-desktop': RATIO_TEMPLATES[ratio] || RATIO_TEMPLATES['equal-2'],
      '--bcx-cols-tablet': `repeat(${tabletCols}, minmax(0, 1fr))`,
      '--bcx-cols-mobile': `repeat(${mobileCols}, minmax(0, 1fr))`,
      '--bcx-row-gap': gap,
      '--bcx-align': alignItems
    }
  });

  const innerBlocksProps = useInnerBlocksProps(blockProps, {
    template: [['core/group'], ['core/group']]
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Grid Columns & Ratios', 'shadcn-blocks')}>
          <SelectControl
            label={__('Desktop Columns / Ratio', 'shadcn-blocks')}
            value={ratio}
            options={[
              { label: '2 Equal Columns', value: 'equal-2' },
              { label: '3 Equal Columns', value: 'equal-3' },
              { label: '4 Equal Columns', value: 'equal-4' },
              { label: '5 Equal Columns', value: 'equal-5' },
              { label: '6 Equal Columns', value: 'equal-6' },
              { label: '2 : 1 Asymmetric', value: '2fr-1fr' },
              { label: '1 : 2 Asymmetric', value: '1fr-2fr' },
              { label: '3 : 1 Sidebar', value: '3fr-1fr' },
              { label: '1 : 2 : 1 Editorial', value: '1fr-2fr-1fr' }
            ]}
            onChange={(val) => setAttributes({ ratio: val })}
          />
          <RangeControl label={__('Tablet Columns', 'shadcn-blocks')} value={tabletCols} min={1} max={4} onChange={(val) => setAttributes({ tabletCols: val })} />
          <RangeControl label={__('Mobile Columns', 'shadcn-blocks')} value={mobileCols} min={1} max={2} onChange={(val) => setAttributes({ mobileCols: val })} />
          <SelectControl
            label={__('Grid Gap', 'shadcn-blocks')}
            value={gap}
            options={[
              { label: 'Compact (0.75rem)', value: '0.75rem' },
              { label: 'Standard (1.5rem)', value: '1.5rem' },
              { label: 'Relaxed (2.25rem)', value: '2.25rem' },
              { label: 'Wide (3rem)', value: '3rem' }
            ]}
            onChange={(val) => setAttributes({ gap: val })}
          />
          <SelectControl
            label={__('Vertical Alignment', 'shadcn-blocks')}
            value={alignItems}
            options={[
              { label: 'Stretch', value: 'stretch' },
              { label: 'Start', value: 'start' },
              { label: 'Center', value: 'center' },
              { label: 'End', value: 'end' }
            ]}
            onChange={(val) => setAttributes({ alignItems: val })}
          />
          <ToggleControl label={__('Reverse Order on Mobile', 'shadcn-blocks')} checked={reverseMobile} onChange={(val) => setAttributes({ reverseMobile: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...innerBlocksProps} />
    </>
  );
}
