<?php
defined( 'ABSPATH' ) || exit;

$show_arrows = ! empty( $attributes['showArrows'] );
if ( $show_arrows ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-scroller' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$item_width = sanitize_text_field( (string) ( $attributes['itemWidth'] ?? '18rem' ) );
$gap        = sanitize_text_field( (string) ( $attributes['gap'] ?? '1rem' ) );
$track_cls  = 'bcx-scroller' . ( ! empty( $attributes['hideScrollbar'] ) ? ' bcx-scroller--hide-bar' : '' );
$style      = sprintf( '--bcx-scroller-item-w:%s;--bcx-gap:%s;', esc_attr( $item_width ), esc_attr( $gap ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-scroller-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_arrows ) : ?>
		<div class="bcx-scroller__nav">
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-scroll-dir="prev" aria-label="<?php esc_attr_e( 'Scroll previous', 'shadcn-blocks' ); ?>">
				<span class="bcx-rtl-flip" aria-hidden="true">&#8592;</span>
			</button>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-scroll-dir="next" aria-label="<?php esc_attr_e( 'Scroll next', 'shadcn-blocks' ); ?>">
				<span class="bcx-rtl-flip" aria-hidden="true">&#8594;</span>
			</button>
		</div>
	<?php endif; ?>
	<div class="<?php echo esc_attr( $track_cls ); ?>" style="<?php echo esc_attr( $style ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
