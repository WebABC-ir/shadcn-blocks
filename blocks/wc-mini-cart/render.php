<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-wc-mini-cart' );
shadcn_blocks_enqueue_web_component( 'number-stepper', 'motion' );
if ( function_exists( 'shadcn_blocks_wc_localize_store_api' ) ) {
	shadcn_blocks_wc_localize_store_api( 'shadcn-blocks-wc-mini-cart' );
}

$label     = (string) ( $attributes['label'] ?? __( 'Cart', 'shadcn-blocks' ) );
$title     = (string) ( $attributes['title'] ?? __( 'Your Cart', 'shadcn-blocks' ) );
$threshold = max( 0, (float) ( $attributes['freeShippingThreshold'] ?? 100 ) );
$auto_open = ! empty( $attributes['autoOpenOnAdd'] ) ? '1' : '0';
$count     = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
$cart_url  = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/cart/';
$chk_url   = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '/checkout/';

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-wc-mc' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-bcx-wc-minicart data-threshold="<?php echo esc_attr( (string) $threshold ); ?>" data-auto-open="<?php echo esc_attr( $auto_open ); ?>">
	<button type="button" class="bcx-btn bcx-btn--outline bcx-wc-mc__trigger" data-bcx-mc-open aria-haspopup="dialog">
		<span><?php echo esc_html( $label ); ?></span>
		<span class="bcx-badge bcx-badge--primary" data-bcx-mc-count><?php echo esc_html( (string) $count ); ?></span>
	</button>
	<dialog class="bcx-wc-mc__dialog" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="bcx-wc-mc__panel">
			<div class="bcx-wc-mc__head">
				<strong><?php echo esc_html( $title ); ?></strong>
				<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-mc-close aria-label="<?php esc_attr_e( 'Close cart', 'shadcn-blocks' ); ?>">&times;</button>
			</div>
			<?php if ( $threshold > 0 ) : ?>
				<div class="bcx-wc-mc__ship" data-bcx-mc-shipping data-unlocked="<?php esc_attr_e( 'Free shipping unlocked!', 'shadcn-blocks' ); ?>" data-remaining="<?php esc_attr_e( 'Add %s more for free shipping', 'shadcn-blocks' ); ?>">
					<div data-bcx-mc-ship-text></div>
					<div class="bcx-wc-mc__bar"><div class="bcx-wc-mc__fill" data-bcx-mc-ship-fill></div></div>
				</div>
			<?php endif; ?>
			<div class="bcx-wc-mc__items" data-bcx-mc-items>
				<p class="bcx-wc-mc__empty"><?php esc_html_e( 'Loading cart...', 'shadcn-blocks' ); ?></p>
			</div>
			<div class="bcx-wc-mc__foot">
				<div class="bcx-wc-mc__sub">
					<span><?php esc_html_e( 'Subtotal', 'shadcn-blocks' ); ?></span>
					<span data-bcx-mc-subtotal>—</span>
				</div>
				<div class="bcx-wc-mc__cta">
					<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'View Cart', 'shadcn-blocks' ); ?></a>
					<a class="bcx-btn" href="<?php echo esc_url( $chk_url ); ?>"><?php esc_html_e( 'Checkout', 'shadcn-blocks' ); ?></a>
				</div>
			</div>
		</div>
	</dialog>
</div>
