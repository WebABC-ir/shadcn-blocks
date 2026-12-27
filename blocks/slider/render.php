<?php
/**
 * Carousel / Content Slider block render callback.
 * Supports horizontal or vertical orientation, side/bottom arrow placement,
 * live slide counter (1 / N), keyboard navigation, and RTL-logical swiping.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'content-slider' );

$spv          = max( 1, min( 4, absint( $attributes['slidesPerView'] ?? 1 ) ) );
$gap          = sanitize_text_field( (string) ( $attributes['gap'] ?? '1rem' ) );
$loop         = ! empty( $attributes['loop'] );
$autoplay     = absint( $attributes['autoplayMs'] ?? 0 );
$show_dots    = ! empty( $attributes['showDots'] );
$show_arr     = ! empty( $attributes['showArrows'] );
$show_counter = ! empty( $attributes['showCounter'] );
$arrow_pos    = ( 'sides' === ( $attributes['arrowPosition'] ?? 'bottom' ) ) ? 'sides' : 'bottom';

$wrap_attrs = array(
	'class'                => 'bcx-slider bcx-slider--arrows-' . $arrow_pos,
	'role'                 => 'region',
	'aria-roledescription' => __( 'carousel', 'shadcn-blocks' ),
	'tabindex'             => '0',
	'data-spv'             => (string) $spv,
	'data-loop'            => $loop ? '1' : '0',
	'data-autoplay'        => (string) $autoplay,
	'style'                => sprintf( '--bcx-slides-per-view:%d;--bcx-gap:%s;', $spv, esc_attr( $gap ) ),
);
?>
<sc-content-slider <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-slider__stage">
		<?php if ( $show_arr && 'sides' === $arrow_pos ) : ?>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-slider__arrow bcx-slider__arrow--prev" data-slider-prev data-bcx-slide-prev aria-label="<?php esc_attr_e( 'Previous slide', 'shadcn-blocks' ); ?>">
				<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
			</button>
		<?php endif; ?>

		<div class="bcx-slider__viewport">
			<div class="bcx-slider__track" data-slider-track>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<?php if ( $show_arr && 'sides' === $arrow_pos ) : ?>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-slider__arrow bcx-slider__arrow--next" data-slider-next data-bcx-slide-next aria-label="<?php esc_attr_e( 'Next slide', 'shadcn-blocks' ); ?>">
				<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( ( $show_arr && 'bottom' === $arrow_pos ) || $show_dots || $show_counter ) : ?>
		<div class="bcx-slider__controls">
			<?php if ( $show_arr && 'bottom' === $arrow_pos ) : ?>
				<div style="display:flex;gap:0.5rem;">
					<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-slider-prev data-bcx-slide-prev aria-label="<?php esc_attr_e( 'Previous slide', 'shadcn-blocks' ); ?>">
						<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
					</button>
					<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-slider-next data-bcx-slide-next aria-label="<?php esc_attr_e( 'Next slide', 'shadcn-blocks' ); ?>">
						<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
					</button>
				</div>
			<?php endif; ?>
			<?php if ( $show_dots ) : ?>
				<div class="bcx-slider__dots" data-slider-dots role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'shadcn-blocks' ); ?>"></div>
			<?php endif; ?>
			<?php if ( $show_counter ) : ?>
				<div class="bcx-slider__counter" data-slider-counter aria-live="polite"></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</sc-content-slider>
