<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$d = max( 4, absint( $attributes['desktopHeight'] ?? 48 ) );
$t = max( 4, absint( $attributes['tabletHeight'] ?? 36 ) );
$m = max( 4, absint( $attributes['mobileHeight'] ?? 24 ) );

$style = sprintf( '--bcx-space-desktop:%dpx;--bcx-space-tablet:%dpx;--bcx-space-mobile:%dpx;', $d, $t, $m );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-spacer', 'style' => $style, 'aria-hidden' => 'true' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $attributes['showDivider'] ) ) : ?>
		<span class="bcx-spacer__line"></span>
	<?php endif; ?>
</div>
