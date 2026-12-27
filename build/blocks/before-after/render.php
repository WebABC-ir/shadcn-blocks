<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'before-after' );

$before_url = esc_url( (string) ( $attributes['beforeUrl'] ?? '' ) );
$after_url  = esc_url( (string) ( $attributes['afterUrl'] ?? '' ) );
$before_alt = (string) ( $attributes['beforeAlt'] ?? __( 'Before', 'shadcn-blocks' ) );
$after_alt  = (string) ( $attributes['afterAlt'] ?? __( 'After', 'shadcn-blocks' ) );
$initial    = max( 0, min( 100, (int) ( $attributes['initial'] ?? 50 ) ) );

if ( '' === $before_url || '' === $after_url ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bcx-before-after',
		'value' => (string) $initial,
		'style' => '--sc-position:' . $initial . '%;',
	)
);
?>
<sc-before-after <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['afterId'] ?? 0 ), 'url' => (string) ( $attributes['afterUrl'] ?? '' ), 'size' => 'large', 'alt' => $after_alt, 'class' => 'bcx-before-after__after' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<div class="bcx-before-after__before-wrap">
		<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['beforeId'] ?? 0 ), 'url' => (string) ( $attributes['beforeUrl'] ?? '' ), 'size' => 'large', 'alt' => $before_alt, 'class' => 'bcx-before-after__before' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="bcx-before-after__divider" data-handle tabindex="0" aria-label="<?php esc_attr_e( 'Compare before and after image', 'shadcn-blocks' ); ?>"></div>
</sc-before-after>
