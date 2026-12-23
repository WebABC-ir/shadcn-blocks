<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

shadcn_blocks_enqueue_block_assets();

$threshold = max( 1, (float) ( $attributes['threshold'] ?? 100 ) );
$subtotal  = ( function_exists( 'WC' ) && WC()->cart ) ? (float) WC()->cart->get_subtotal() : 0.0;
$pct       = (int) min( 100, round( ( $subtotal / $threshold ) * 100 ) );
$remaining = max( 0.0, $threshold - $subtotal );

$rem_tpl  = (string) ( $attributes['remainingText'] ?? __( 'Add {amount} more to unlock Free Shipping!', 'shadcn-blocks' ) );
$done_txt = (string) ( $attributes['unlockedText'] ?? __( 'You have unlocked Free Shipping!', 'shadcn-blocks' ) );

$formatted = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $remaining ) ) : number_format_i18n( $remaining, 2 );
$message   = ( $remaining <= 0.0 ) ? $done_txt : str_replace( '{amount}', $formatted, $rem_tpl );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-wc-ship' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="status" aria-live="polite">
	<p class="bcx-wc-ship__text"><?php echo esc_html( $message ); ?></p>
	<div class="bcx-wc-ship__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( (string) $pct ); ?>">
		<div class="bcx-wc-ship__fill" style="inline-size:<?php echo esc_attr( (string) $pct ); ?>%;"></div>
	</div>
</div>
