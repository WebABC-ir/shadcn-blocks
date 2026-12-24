<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-back-to-top' );

$threshold = max( 80, min( 2000, absint( $attributes['threshold'] ?? 320 ) ) );
$label     = (string) ( $attributes['label'] ?? __( 'Back to top', 'shadcn-blocks' ) );
$pos       = 'start' === ( $attributes['position'] ?? 'end' ) ? 'start' : 'end';
?>
<button type="button" <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-btt' . ( 'start' === $pos ? ' bcx-btt--start' : '' ), 'data-bcx-btt' => '1', 'data-threshold' => (string) $threshold, 'aria-label' => $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
</button>
