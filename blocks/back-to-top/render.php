<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'back-to-top' );

$threshold = max( 80, min( 2000, absint( $attributes['threshold'] ?? 320 ) ) );
$label     = (string) ( $attributes['label'] ?? __( 'Back to top', 'shadcn-blocks' ) );
$pos       = 'start' === ( $attributes['position'] ?? 'end' ) ? 'start' : 'end';
?>
<sc-back-to-top threshold="<?php echo esc_attr( (string) $threshold ); ?>" hidden>
	<button type="button" <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-btt is-visible' . ( 'start' === $pos ? ' bcx-btt--start' : '' ), 'aria-label' => $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php echo shadcn_blocks_render_icon( 'arrow-up', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</sc-back-to-top>
