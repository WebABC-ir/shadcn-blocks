<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
	return;
}

$product = wc_get_product( get_the_ID() );
if ( ! $product instanceof WC_Product ) {
	return;
}

$new_days = max( 0, absint( $attributes['newDays'] ?? 14 ) );
$low_qty  = max( 1, absint( $attributes['lowStockThreshold'] ?? 5 ) );
$max_num  = max( 1, min( 5, absint( $attributes['maxBadges'] ?? 3 ) ) );

$badges = function_exists( 'shadcn_blocks_wc_compute_badges' )
	? array_slice( shadcn_blocks_wc_compute_badges( $product, $new_days, $low_qty ), 0, $max_num )
	: array();

if ( empty( $badges ) ) {
	return;
}

shadcn_blocks_enqueue_block_assets();
$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-wc-badges' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $badges as $b ) : ?>
		<span class="bcx-badge bcx-badge--<?php echo esc_attr( $b['variant'] ); ?>"><?php echo esc_html( $b['label'] ); ?></span>
	<?php endforeach; ?>
</div>
