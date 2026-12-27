<?php
defined( 'ABSPATH' ) || exit;

$show_arrows = ! empty( $attributes['showArrows'] );
if ( $show_arrows ) {
	shadcn_blocks_enqueue_web_component( 'snap-carousel' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$item_width = sanitize_text_field( (string) ( $attributes['itemWidth'] ?? '18rem' ) );
$gap        = sanitize_text_field( (string) ( $attributes['gap'] ?? '1rem' ) );
$track_cls  = 'bcx-scroller' . ( ! empty( $attributes['hideScrollbar'] ) ? ' bcx-scroller--hide-bar' : '' );
$style      = sprintf( '--bcx-scroller-item-w:%s;--bcx-gap:%s;', esc_attr( $item_width ), esc_attr( $gap ) );
$wrapper    = get_block_wrapper_attributes( array( 'class' => 'bcx-scroller-wrap' ) );
?>
<?php if ( $show_arrows ) : ?>
<sc-snap-carousel <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="display:block;">
	<div class="bcx-scroller__nav">
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-snap-prev aria-label="<?php esc_attr_e( 'Scroll previous', 'shadcn-blocks' ); ?>">
			<span class="bcx-rtl-flip" aria-hidden="true">&#8592;</span>
		</button>
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-snap-next aria-label="<?php esc_attr_e( 'Scroll next', 'shadcn-blocks' ); ?>">
			<span class="bcx-rtl-flip" aria-hidden="true">&#8594;</span>
		</button>
	</div>
	<div class="<?php echo esc_attr( $track_cls ); ?>" data-snap-track style="<?php echo esc_attr( $style ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</sc-snap-carousel>
<?php else : ?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="<?php echo esc_attr( $track_cls ); ?>" style="<?php echo esc_attr( $style ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
<?php endif; ?>
