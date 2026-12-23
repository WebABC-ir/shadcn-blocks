<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) || ! taxonomy_exists( 'product_cat' ) ) {
	return;
}

$cols        = max( 1, min( 6, absint( $attributes['columns'] ?? 4 ) ) );
$limit       = max( 1, min( 24, absint( $attributes['limit'] ?? 8 ) ) );
$hide_empty  = ! empty( $attributes['hideEmpty'] );
$show_count  = ! empty( $attributes['showCount'] );
$parent_only = ! empty( $attributes['parentOnly'] );

$term_args = array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => $hide_empty,
	'number'     => $limit,
	'orderby'    => 'count',
	'order'      => 'DESC',
);
if ( $parent_only ) {
	$term_args['parent'] = 0;
}

$terms = get_terms( $term_args );
if ( ! is_array( $terms ) || is_wp_error( $terms ) || empty( $terms ) ) {
	return;
}

shadcn_blocks_enqueue_block_assets();
$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bcx-wc-cats-wrap',
		'style' => '--bcx-wc-cat-cols:' . $cols . ';',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-wc-cats">
		<?php foreach ( $terms as $term ) : ?>
			<?php
			$link = get_term_link( $term );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$thumb_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
			$img_html = $thumb_id > 0 ? shadcn_blocks_render_responsive_img(
				array(
					'id'    => $thumb_id,
					'size'  => 'medium',
					'alt'   => $term->name,
					'class' => 'bcx-wc-cat__img',
				)
			) : '';
			?>
			<a class="bcx-card bcx-card--hover bcx-wc-cat" href="<?php echo esc_url( $link ); ?>">
				<?php if ( '' !== $img_html ) : ?>
					<div class="bcx-wc-cat__media">
						<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
				<div class="bcx-card__inner bcx-wc-cat__body">
					<span class="bcx-wc-cat__name"><?php echo esc_html( $term->name ); ?></span>
					<?php if ( $show_count ) : ?>
						<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $term->count ); ?></span>
					<?php endif; ?>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</div>
