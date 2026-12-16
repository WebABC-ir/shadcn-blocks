<?php
defined( 'ABSPATH' ) || exit;

$show_filters   = ! empty( $attributes['showFilters'] );
$show_load_more = ! empty( $attributes['showLoadMore'] );

if ( $show_filters || $show_load_more ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-query-grid' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$post_type = sanitize_key( (string) ( $attributes['postType'] ?? 'post' ) );
$taxonomy  = sanitize_key( (string) ( $attributes['taxonomy'] ?? 'category' ) );
$ppp       = max( 1, min( 24, absint( $attributes['postsPerPage'] ?? 6 ) ) );
$cols      = max( 1, min( 4, absint( $attributes['columns'] ?? 3 ) ) );
$excerpt   = ! empty( $attributes['showExcerpt'] );
$meta      = ! empty( $attributes['showMeta'] );

$result = shadcn_blocks_render_query_cards(
	array(
		'post_type'    => $post_type,
		'taxonomy'     => $taxonomy,
		'term'         => 0,
		'per_page'     => $ppp,
		'paged'        => 1,
		'show_excerpt' => $excerpt,
		'show_meta'    => $meta,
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
	'data-per-page'     => (string) $ppp,
	'data-show-excerpt' => $excerpt ? '1' : '0',
	'data-show-meta'    => $meta ? '1' : '0',
	'data-current-page' => '1',
	'data-current-term' => '0',
);
?>
<div <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_filters && is_array( $terms ) && ! empty( $terms ) ) : ?>
		<div class="bcx-filter-pills" role="group" aria-label="<?php esc_attr_e( 'Filter posts', 'shadcn-blocks' ); ?>">
			<button type="button" class="bcx-btn bcx-btn--sm" data-bcx-filter-term="0" aria-pressed="true"><?php esc_html_e( 'All', 'shadcn-blocks' ); ?></button>
			<?php foreach ( $terms as $term ) : ?>
				<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-filter-term="<?php echo esc_attr( (string) $term->term_id ); ?>" aria-pressed="false">
					<?php echo esc_html( $term->name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="bcx-query-grid" style="--bcx-q-cols-desktop:<?php echo esc_attr( (string) $cols ); ?>;--bcx-q-cols-tablet:<?php echo esc_attr( (string) min( 2, $cols ) ); ?>;--bcx-q-cols-mobile:1;">
		<?php echo $result['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<?php if ( $show_load_more && ! empty( $result['has_more'] ) ) : ?>
		<div style="text-align:center;margin-block-start:1.75rem;">
			<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-load-more><?php esc_html_e( 'Load More', 'shadcn-blocks' ); ?></button>
		</div>
	<?php endif; ?>
</div>
