<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-countdown' );

$mode   = 'fixed' === ( $attributes['mode'] ?? 'evergreen' ) ? 'fixed' : 'evergreen';
$target = sanitize_text_field( (string) ( $attributes['targetDate'] ?? '' ) );
$hours  = max( 1, absint( $attributes['evergreenHours'] ?? 48 ) );
$expiry = in_array( $attributes['expiryAction'] ?? 'message', array( 'message', 'hide', 'redirect' ), true ) ? $attributes['expiryAction'] : 'message';
$msg    = (string) ( $attributes['expiryMessage'] ?? __( 'Offer ended.', 'shadcn-blocks' ) );
$redir  = (string) ( $attributes['redirectUrl'] ?? '' );
$uid    = wp_unique_id( 'cd-' );

$wrap_attrs = array(
	'class'                => 'bcx-countdown-wrap',
	'data-uid'             => $uid,
	'data-mode'            => $mode,
	'data-target'          => $target,
	'data-evergreen-hours' => (string) $hours,
	'data-expiry'          => $expiry,
	'data-redirect'        => esc_url( $redir ),
);
?>
<div <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-countdown">
		<div class="bcx-countdown__cell"><span class="bcx-countdown__num" data-cd-d>00</span><span class="bcx-countdown__label"><?php esc_html_e( 'Days', 'shadcn-blocks' ); ?></span></div>
		<div class="bcx-countdown__cell"><span class="bcx-countdown__num" data-cd-h>00</span><span class="bcx-countdown__label"><?php esc_html_e( 'Hours', 'shadcn-blocks' ); ?></span></div>
		<div class="bcx-countdown__cell"><span class="bcx-countdown__num" data-cd-m>00</span><span class="bcx-countdown__label"><?php esc_html_e( 'Minutes', 'shadcn-blocks' ); ?></span></div>
		<div class="bcx-countdown__cell"><span class="bcx-countdown__num" data-cd-s>00</span><span class="bcx-countdown__label"><?php esc_html_e( 'Seconds', 'shadcn-blocks' ); ?></span></div>
	</div>
	<div class="bcx-card bcx-card__inner" data-cd-expired hidden><?php echo esc_html( $msg ); ?></div>
</div>
