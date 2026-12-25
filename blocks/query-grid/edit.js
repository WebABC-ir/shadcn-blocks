import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, InnerBlocks } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, ToggleControl, SelectControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { postType, taxonomy, postsPerPage, columns, layout, showFilters, showSearch, showSort, showCount, showLoadMore, showPriceRange, showExcerpt, showMeta, noResultsText } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-query-wrap' });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Query Grid Settings', 'shadcn-blocks')}>
          <TextControl label={__('Post Type Slug', 'shadcn-blocks')} value={postType} onChange={(val) => setAttributes({ postType: val })} />
          <TextControl label={__('Filter Taxonomy Slug', 'shadcn-blocks')} value={taxonomy} onChange={(val) => setAttributes({ taxonomy: val })} />
          <ToggleControl label={__('Show Second Taxonomy Filter', 'shadcn-blocks')} checked={!!attributes.showTax2} onChange={(val) => setAttributes({ showTax2: val })} />
          {attributes.showTax2 && (
            <TextControl label={__('Second Taxonomy Slug', 'shadcn-blocks')} value={attributes.taxonomy2 || ''} onChange={(val) => setAttributes({ taxonomy2: val })} />
          )}
          <SelectControl label={__('Layout', 'shadcn-blocks')} value={layout} options={[{ label: 'Grid', value: 'grid' }, { label: 'List', value: 'list' }, { label: 'Masonry', value: 'masonry' }]} onChange={(val) => setAttributes({ layout: val })} />
          <RangeControl label={__('Posts Per Page', 'shadcn-blocks')} value={postsPerPage} min={1} max={24} onChange={(val) => setAttributes({ postsPerPage: val })} />
          <RangeControl label={__('Desktop Columns', 'shadcn-blocks')} value={columns} min={1} max={4} onChange={(val) => setAttributes({ columns: val })} />
          <ToggleControl label={__('Show Live Taxonomy Filters', 'shadcn-blocks')} checked={showFilters} onChange={(val) => setAttributes({ showFilters: val })} />
          <ToggleControl label={__('Show Live Search Input', 'shadcn-blocks')} checked={showSearch} onChange={(val) => setAttributes({ showSearch: val })} />
          <ToggleControl label={__('Show Sort Dropdown', 'shadcn-blocks')} checked={showSort} onChange={(val) => setAttributes({ showSort: val })} />
          <ToggleControl label={__('Show Result Count', 'shadcn-blocks')} checked={showCount} onChange={(val) => setAttributes({ showCount: val })} />
          <ToggleControl label={__('Show Load More Button', 'shadcn-blocks')} checked={showLoadMore} onChange={(val) => setAttributes({ showLoadMore: val })} />
          <ToggleControl label={__('Show Price Range Filter', 'shadcn-blocks')} checked={!!showPriceRange} onChange={(val) => setAttributes({ showPriceRange: val })} />
          <ToggleControl label={__('Show Excerpt', 'shadcn-blocks')} checked={showExcerpt} onChange={(val) => setAttributes({ showExcerpt: val })} />
          <ToggleControl label={__('Show Date & Reading Time', 'shadcn-blocks')} checked={showMeta} onChange={(val) => setAttributes({ showMeta: val })} />
          <TextControl label={__('No Results Text', 'shadcn-blocks')} value={noResultsText} onChange={(val) => setAttributes({ noResultsText: val })} />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {showFilters && (
          <div className="bcx-filter-pills">
            <span className="bcx-btn bcx-btn--sm">{__('All', 'shadcn-blocks')}</span>
            <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{__('Category 1', 'shadcn-blocks')}</span>
            <span className="bcx-btn bcx-btn--outline bcx-btn--sm">{__('Category 2', 'shadcn-blocks')}</span>
          </div>
        )}
        <div className="bcx-query-grid" style={{ '--bcx-q-cols-desktop': columns }}>
          {[1, 2, 3].slice(0, columns).map((i) => (
            <article key={i} className="bcx-card bcx-card--hover bcx-card__inner" style={{ gap: '0.5rem' }}>
              <span className="bcx-badge bcx-badge--secondary" style={{ alignSelf: 'flex-start' }}>{postType}</span>
              <h3 style={{ margin: 0, fontSize: '1.05rem' }}>{`Sample ${postType} #${i}`}</h3>
              {showExcerpt && <p style={{ margin: 0, fontSize: '0.8125rem', color: 'var(--muted-foreground)' }}>{__('Server-rendered post preview card.', 'shadcn-blocks')}</p>}
            </article>
          ))}
        </div>
        <div className="bcx-query-card-template">
          <p className="bcx-query-card-template__label">{__('Card template', 'shadcn-blocks')}</p>
          <InnerBlocks
            template={[
              ['core/post-featured-image', { isLink: true }],
              ['core/post-title', { level: 3, isLink: true }],
              ['core/post-excerpt', { moreText: '' }],
            ]}
            renderAppender={InnerBlocks.ButtonBlockAppender}
          />
        </div>
      </div>
    </>
  );
}
