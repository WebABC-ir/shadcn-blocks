<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-back-to-top' );

$threshold = max( 80, min( 2000, absint( $attributes['threshold'] ?? 320 ) ) );
$label     = (string) ( $attributes['label'] ?? __( 'Back to top', 'shadcn-blocks' ) );
$pos       = 'start' === ( $attributes['position'] ?? 'end' ) ? 'start' : 'end';
?>
<button type="button" <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-btt' . ( 'start' === $pos ? ' bcx-btt--start' : '' ), 'data-bcx-btt' => '1', 'data-threshold' => (string) $threshold, 'aria-label' => $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo shadcn_blocks_render_icon( 'arrow-up', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>
