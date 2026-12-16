import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, ToggleControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { title, maxDepth, defaultOpen, scrollspy } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-card bcx-card__inner' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Table of Contents Settings', 'shadcn-blocks')}>
          <TextControl label={__('Title', 'shadcn-blocks')} value={title} onChange={(val) => setAttributes({ title: val })} />
          <RangeControl label={__('Max Heading Level (H2-H4)', 'shadcn-blocks')} value={maxDepth} min={2} max={4} onChange={(val) => setAttributes({ maxDepth: val })} />
          <ToggleControl label={__('Expanded by Default', 'shadcn-blocks')} checked={defaultOpen} onChange={(val) => setAttributes({ defaultOpen: val })} />
          <ToggleControl label={__('Enable Scrollspy Highlight', 'shadcn-blocks')} checked={scrollspy} onChange={(val) => setAttributes({ scrollspy: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        <strong style={{ display: 'block', marginBottom: 8 }}>{title}</strong>
        <ul className="bcx-toc__list">
          <li><span className="bcx-toc__link">1. Introduction (auto-detected)</span></li>
          <li className="bcx-toc__item--h3"><span className="bcx-toc__link">1.1 Key Specifications</span></li>
          <li><span className="bcx-toc__link">2. Summary</span></li>
        </ul>
      </div>
    </>
  );
}
