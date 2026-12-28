<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) ) {
	return;
}

$show_atc = ! empty( $attributes['showAddToCart'] ) && ( ! function_exists( 'shadcn_blocks_catalog_mode_enabled' ) || ! shadcn_blocks_catalog_mode_enabled() );
if ( $show_atc ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-wc-add-to-cart' );
	shadcn_blocks_enqueue_web_component( 'filter-grid', 'status-tag', 'motion' );
	if ( function_exists( 'shadcn_blocks_wc_localize_store_api' ) ) {
		shadcn_blocks_wc_localize_store_api( 'shadcn-blocks-wc-add-to-cart' );
	}
} else {
	shadcn_blocks_enqueue_block_assets();
	if ( ! empty( $attributes['showBadges'] ) ) {
		shadcn_blocks_enqueue_web_component( 'status-tag' );
	}
}

$cols        = max( 1, min( 6, absint( $attributes['columns'] ?? 3 ) ) );
$per_page    = max( 1, min( 24, absint( $attributes['perPage'] ?? 6 ) ) );
$source      = sanitize_key( (string) ( $attributes['source'] ?? 'newest' ) );
$category    = sanitize_text_field( (string) ( $attributes['category'] ?? '' ) );
$show_badges = ! empty( $attributes['showBadges'] );
$show_rating = ! empty( $attributes['showRating'] );
$ratio       = preg_replace( '/[^0-9\/\.]/', '', (string) ( $attributes['aspectRatio'] ?? '4/5' ) ) ?: '4/5';

$args = array(
	'status' => 'publish',
	'limit'  => $per_page,
	'return' => 'objects',
);

if ( '' !== $category ) {
	$args['category'] = array_map( 'sanitize_title', array_filter( array_map( 'trim', explode( ',', $category ) ) ) );
}

switch ( $source ) {
	case 'featured':
		$args['featured'] = true;
		break;
	case 'on_sale':
		$sale_ids = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();
		$args['include'] = ! empty( $sale_ids ) ? array_slice( $sale_ids, 0, $per_page ) : array( 0 );
		break;
	case 'best_selling':
		$args['orderby'] = 'popularity';
		$args['order']   = 'DESC';
		break;
	case 'price_asc':
		$args['orderby'] = 'price';
		$args['order']   = 'ASC';
		break;
	default:
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
		break;
}

$products = wc_get_products( $args );
if ( empty( $products ) ) {
	return;
}

$is_lcp  = ! empty( $attributes['isLcp'] );
$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bcx-wc-grid-wrap',
		'style' => '--bcx-wc-cols:' . $cols . ';--bcx-wc-ratio:' . esc_attr( $ratio ) . ';',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-wc-grid">
		<?php foreach ( $products as $idx => $product ) : ?>
			<?php
			if ( ! $product instanceof WC_Product ) {
				continue;
			}
			$pid        = $product->get_id();
			$img_id     = (int) $product->get_image_id();
			$fallback   = ( 0 === $img_id && function_exists( 'wc_placeholder_img_src' ) ) ? wc_placeholder_img_src( 'woocommerce_thumbnail' ) : '';
			$card_prio  = $is_lcp && $idx < $cols;
			$img_html   = shadcn_blocks_render_responsive_img(
				array(
					'id'       => $img_id,
					'url'      => $fallback,
					'size'     => 'woocommerce_thumbnail',
					'alt'      => $product->get_name(),
					'class'    => 'bcx-wc-card__img',
					'priority' => $card_prio,
				)
			);
			$badges     = ( $show_badges && function_exists( 'shadcn_blocks_wc_compute_badges' ) ) ? shadcn_blocks_wc_compute_badges( $product ) : array();
			$can_ajax   = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
			?>
			<article class="bcx-card bcx-card--hover bcx-wc-card">
				<div class="bcx-wc-card__media">
					<?php if ( ! empty( $badges ) ) : ?>
						<div class="bcx-wc-card__badges">
							<?php foreach ( array_slice( $badges, 0, 2 ) as $b ) : ?>
								<span class="bcx-badge bcx-badge--<?php echo esc_attr( $b['variant'] ); ?>"><?php echo esc_html( $b['label'] ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( '' !== $img_html ) : ?>
						<a href="<?php echo esc_url( $product->get_permalink() ); ?>">
							<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
				<div class="bcx-card__inner bcx-wc-card__body">
					<h3 class="bcx-wc-card__title">
						<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
					</h3>
					<?php if ( $show_rating && $product->get_rating_count() > 0 ) : ?>
						<div class="bcx-wc-card__rating">
							&#9733; <?php echo esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) ); ?>
							<span>(<?php echo esc_html( (string) $product->get_review_count() ); ?>)</span>
						</div>
					<?php endif; ?>
					<div class="bcx-wc-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					<?php
					if ( function_exists( 'shadcn_blocks_render_archive_swatches' ) ) {
						shadcn_blocks_render_archive_swatches( $product );
					}
					?>
					<?php if ( $show_atc ) : ?>
						<div class="bcx-wc-card__actions">
							<?php if ( $can_ajax ) : ?>
								<button type="button" class="bcx-btn bcx-btn--sm ui-press" data-bcx-wc-atc="<?php echo esc_attr( (string) $pid ); ?>">
									<?php echo esc_html( $product->add_to_cart_text() ); ?>
								</button>
							<?php else : ?>
								<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $product->get_permalink() ); ?>">
									<?php echo esc_html( $product->add_to_cart_text() ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</div>
