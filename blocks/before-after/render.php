<?php
defined( 'ABSPATH' ) || exit;

$before_url = esc_url( (string) ( $attributes['beforeUrl'] ?? '' ) );
$after_url  = esc_url( (string) ( $attributes['afterUrl'] ?? '' ) );
$before_alt = (string) ( $attributes['beforeAlt'] ?? __( 'Before', 'shadcn-blocks' ) );
$after_alt  = (string) ( $attributes['afterAlt'] ?? __( 'After', 'shadcn-blocks' ) );
$initial    = max( 0, min( 100, (int) ( $attributes['initial'] ?? 50 ) ) );

if ( '' === $before_url || '' === $after_url ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array(
	'class' => 'bcx-before-after',
	'style' => '--bcx-ba-pos:' . $initial . '%;',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img class="bcx-before-after__after" src="<?php echo $after_url; ?>" alt="<?php echo esc_attr( $after_alt ); ?>" loading="lazy" decoding="async" />
	<div class="bcx-before-after__before-wrap">
		<img class="bcx-before-after__before" src="<?php echo $before_url; ?>" alt="<?php echo esc_attr( $before_alt ); ?>" loading="lazy" decoding="async" />
	</div>
	<div class="bcx-before-after__divider" aria-hidden="true"></div>
	<input type="range" class="bcx-before-after__range" min="0" max="100" value="<?php echo esc_attr( (string) $initial ); ?>" aria-label="<?php esc_attr_e( 'Compare before and after image', 'shadcn-blocks' ); ?>" oninput="this.parentElement.style.setProperty('--bcx-ba-pos', this.value + '%')" />
</div>
