<?php
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'shadcn_blocks_render_query_cards' ) && defined( 'SHADCN_BLOCKS_DIR' ) ) {
	require_once SHADCN_BLOCKS_DIR . '/inc/api/rest-api.php';
}

$show_filters   = ! empty( $attributes['showFilters'] );
$show_search    = ! empty( $attributes['showSearch'] );
$show_sort      = ! empty( $attributes['showSort'] );
$show_count     = ! empty( $attributes['showCount'] );
$show_load_more = ! empty( $attributes['showLoadMore'] );

$post_type = sanitize_key( (string) ( $attributes['postType'] ?? 'post' ) );
$taxonomy  = sanitize_key( (string) ( $attributes['taxonomy'] ?? 'category' ) );
$taxonomy2 = sanitize_key( (string) ( $attributes['taxonomy2'] ?? '' ) );
$show_tax2 = ! empty( $attributes['showTax2'] ) && '' !== $taxonomy2 && taxonomy_exists( $taxonomy2 );

if ( $show_filters || $show_load_more || $show_search || $show_sort || $show_tax2 ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-query-grid' );
	if ( $show_filters || $show_tax2 ) {
		shadcn_blocks_enqueue_web_component( 'filter-grid', 'motion' );
	}
} else {
	shadcn_blocks_enqueue_block_assets();
}
$layout    = in_array( $attributes['layout'] ?? 'grid', array( 'grid', 'list', 'masonry' ), true ) ? $attributes['layout'] : 'grid';
$ppp       = max( 1, min( 24, absint( $attributes['postsPerPage'] ?? 6 ) ) );
$cols      = 'list' === $layout ? 1 : max( 1, min( 4, absint( $attributes['columns'] ?? 3 ) ) );
$excerpt   = ! empty( $attributes['showExcerpt'] );
$meta      = ! empty( $attributes['showMeta'] );
$no_res    = (string) ( $attributes['noResultsText'] ?? __( 'No matching posts found.', 'shadcn-blocks' ) );

$card_template = array();
$card_key      = '';
if ( isset( $block ) && $block instanceof WP_Block && ! empty( $block->parsed_block['innerBlocks'] ) && is_array( $block->parsed_block['innerBlocks'] ) ) {
	$card_template = $block->parsed_block['innerBlocks'];
	$card_key      = shadcn_blocks_store_query_card_template( $card_template );
	$card_template = shadcn_blocks_get_query_card_template( $card_key );
}

$result = shadcn_blocks_render_query_cards(
	array(
		'post_type'     => $post_type,
		'taxonomy'      => $taxonomy,
		'term'          => 0,
		'per_page'      => $ppp,
		'paged'         => 1,
		'show_excerpt'  => $excerpt,
		'show_meta'     => $meta,
		'need_found'    => ( $show_count || $show_load_more ),
		'card_template' => $card_template,
	)
);

$terms = ( $show_filters && taxonomy_exists( $taxonomy ) )
	? get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true, 'number' => 8 ) )
	: array();

$wrap_attrs = array(
	'class'             => 'bcx-query-wrap',
	'data-endpoint'     => esc_url_raw( rest_url( 'shadcn-blocks/v1/query' ) ),
	'data-post-type'    => $post_type,
	'data-taxonomy'     => $taxonomy,
	'data-tax2'          => $show_tax2 ? $taxonomy2 : '',
	'data-current-term2' => '0',
	'data-per-page'     => (string) $ppp,
	'data-show-excerpt' => $excerpt ? '1' : '0',
	'data-show-meta'    => $meta ? '1' : '0',
	'data-no-results'   => $no_res,
	'data-current-page' => '1',
	'data-current-term' => '0',
	'data-current-sort' => 'date_desc',
	'data-card-key'     => $card_key,
);
$grid_cls = 'bcx-query-grid' . ( 'masonry' === $layout ? ' bcx-query-grid--masonry' : '' );
?>
<div <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_search || $show_sort || $show_count ) : ?>
		<div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;margin-block-end:1rem;">
			<div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;">
				<?php if ( $show_search ) : ?>
					<input type="search" class="bcx-input" data-bcx-q-search style="inline-size:15rem;" placeholder="<?php esc_attr_e( 'Search posts...', 'shadcn-blocks' ); ?>" />
				<?php endif; ?>
				<?php if ( $show_sort ) : ?>
					<select class="bcx-select" data-bcx-q-sort style="inline-size:auto;">
						<option value="date_desc"><?php esc_html_e( 'Newest First', 'shadcn-blocks' ); ?></option>
						<option value="date_asc"><?php esc_html_e( 'Oldest First', 'shadcn-blocks' ); ?></option>
						<option value="title_asc"><?php esc_html_e( 'Title A-Z', 'shadcn-blocks' ); ?></option>
						<?php if ( 'product' === $post_type ) : ?>
							<option value="price_asc"><?php esc_html_e( 'Price: Low to High', 'shadcn-blocks' ); ?></option>
							<option value="price_desc"><?php esc_html_e( 'Price: High to Low', 'shadcn-blocks' ); ?></option>
						<?php endif; ?>
					</select>
				<?php endif; ?>
				<?php if ( 'product' === $post_type && ( $show_filters || ! empty( $attributes['showPriceRange'] ) ) ) : ?>
					<input type="number" min="0" step="1" class="bcx-input" data-bcx-q-min-price style="inline-size:6.5rem;" placeholder="<?php esc_attr_e( 'Min $', 'shadcn-blocks' ); ?>" aria-label="<?php esc_attr_e( 'Minimum price', 'shadcn-blocks' ); ?>" />
					<input type="number" min="0" step="1" class="bcx-input" data-bcx-q-max-price style="inline-size:6.5rem;" placeholder="<?php esc_attr_e( 'Max $', 'shadcn-blocks' ); ?>" aria-label="<?php esc_attr_e( 'Maximum price', 'shadcn-blocks' ); ?>" />
					<label style="display:inline-flex;align-items:center;gap:0.35rem;font-size:0.8125rem;cursor:pointer;">
						<input type="checkbox" data-bcx-q-in-stock />
						<span><?php esc_html_e( 'In stock', 'shadcn-blocks' ); ?></span>
					</label>
				<?php endif; ?>
				<?php if ( $show_search || $show_sort || $show_filters ) : ?>
					<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-q-reset><?php esc_html_e( 'Reset', 'shadcn-blocks' ); ?></button>
				<?php endif; ?>
			</div>
			<?php if ( $show_count ) : ?>
				<span class="bcx-badge bcx-badge--secondary" data-bcx-q-count><?php echo esc_html( sprintf( __( '%d results', 'shadcn-blocks' ), (int) $result['found'] ) ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php
	$terms2 = ( $show_tax2 )
		? get_terms( array( 'taxonomy' => $taxonomy2, 'hide_empty' => true, 'number' => 12 ) )
		: array();
	?>
	<?php if ( $show_tax2 && is_array( $terms2 ) && ! empty( $terms2 ) ) : ?>
		<div style="margin-block-end:0.75rem;">
			<label class="bcx-label" for="bcx-q-tax2-<?php echo esc_attr( (string) wp_unique_id() ); ?>"><?php echo esc_html( get_taxonomy( $taxonomy2 )->labels->singular_name ?? $taxonomy2 ); ?></label>
			<select class="bcx-select" data-bcx-q-tax2>
				<option value="0"><?php esc_html_e( 'All', 'shadcn-blocks' ); ?></option>
				<?php foreach ( $terms2 as $term2 ) : ?>
					<option value="<?php echo esc_attr( (string) $term2->term_id ); ?>"><?php echo esc_html( $term2->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php endif; ?>

	<?php if ( $show_filters && is_array( $terms ) && ! empty( $terms ) ) : ?>
		<div class="bcx-filter-pills" role="group" aria-label="<?php esc_attr_e( 'Filter posts', 'shadcn-blocks' ); ?>">
			<button type="button" class="bcx-btn bcx-btn--sm" data-bcx-filter-term="0" aria-pressed="true"><?php esc_html_e( 'All', 'shadcn-blocks' ); ?></button>
			<?php foreach ( $terms as $term ) : ?>
				<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-filter-term="<?php echo esc_attr( (string) $term->term_id ); ?>" aria-pressed="false">
					<?php echo esc_html( $term->name ); ?> <span style="opacity:0.65;font-size:0.75em;">(<?php echo (int) $term->count; ?>)</span>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="bcx-filter-chips" data-bcx-q-chips style="display:none;flex-wrap:wrap;gap:0.4rem;margin-block-end:0.875rem;"></div>

	<div class="<?php echo esc_attr( $grid_cls ); ?>" style="--bcx-q-cols-desktop:<?php echo esc_attr( (string) $cols ); ?>;--bcx-q-cols-tablet:<?php echo esc_attr( (string) min( 2, $cols ) ); ?>;--bcx-q-cols-mobile:1;">
		<?php echo '' !== $result['html'] ? $result['html'] : '<p style="color:var(--muted-foreground);">' . esc_html( $no_res ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<?php if ( $show_load_more && ! empty( $result['has_more'] ) ) : ?>
		<div style="text-align:center;margin-block-start:1.75rem;">
			<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-load-more><?php esc_html_e( 'Load More', 'shadcn-blocks' ); ?></button>
		</div>
	<?php endif; ?>
</div>
