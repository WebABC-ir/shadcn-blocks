<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-slider' );

$spv       = max( 1, min( 4, absint( $attributes['slidesPerView'] ?? 1 ) ) );
$gap       = sanitize_text_field( (string) ( $attributes['gap'] ?? '1rem' ) );
$loop      = ! empty( $attributes['loop'] );
$autoplay  = absint( $attributes['autoplayMs'] ?? 0 );
$show_dots = ! empty( $attributes['showDots'] );
$show_arr  = ! empty( $attributes['showArrows'] );

$wrap_attrs = array(
	'class'         => 'bcx-slider',
	'data-spv'      => (string) $spv,
	'data-loop'     => $loop ? '1' : '0',
	'data-autoplay' => (string) $autoplay,
	'style'         => sprintf( '--bcx-slides-per-view:%d;--bcx-gap:%s;', $spv, esc_attr( $gap ) ),
);
?>
<div <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-slider__viewport">
		<div class="bcx-slider__track">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
	<?php if ( $show_arr || $show_dots ) : ?>
		<div class="bcx-slider__controls">
			<?php if ( $show_arr ) : ?>
				<div style="display:flex;gap:0.5rem;">
					<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-slide-prev aria-label="<?php esc_attr_e( 'Previous slide', 'shadcn-blocks' ); ?>">
						<span class="bcx-rtl-flip" aria-hidden="true">&#8592;</span>
					</button>
					<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-slide-next aria-label="<?php esc_attr_e( 'Next slide', 'shadcn-blocks' ); ?>">
						<span class="bcx-rtl-flip" aria-hidden="true">&#8594;</span>
					</button>
				</div>
			<?php endif; ?>
			<?php if ( $show_dots ) : ?>
				<div class="bcx-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'shadcn-blocks' ); ?>"></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
