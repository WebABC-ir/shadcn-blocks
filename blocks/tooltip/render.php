<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$trig  = (string) ( $attributes['triggerText'] ?? '' );
$tip   = (string) ( $attributes['tooltipText'] ?? '' );
$place = in_array( $attributes['placement'] ?? 'top', array( 'top', 'bottom', 'start', 'end' ), true ) ? $attributes['placement'] : 'top';
$tid   = wp_unique_id( 'bcx-tip-' );
?>
<span <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-tooltip-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" aria-describedby="<?php echo esc_attr( $tid ); ?>">
		<?php echo esc_html( $trig ); ?>
	</button>
	<span id="<?php echo esc_attr( $tid ); ?>" role="tooltip" class="bcx-tooltip bcx-tooltip--<?php echo esc_attr( $place ); ?>">
		<?php echo esc_html( $tip ); ?>
	</span>
</span>
