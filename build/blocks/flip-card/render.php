<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$h = max( 160, min( 560, absint( $attributes['minHeight'] ?? 240 ) ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-flip', 'tabindex' => '0', 'style' => '--bcx-flip-h:' . $h . 'px;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-flip__inner">
		<div class="bcx-flip__face bcx-flip__front">
			<?php if ( ! empty( $attributes['frontBadge'] ) ) : ?>
				<div><span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $attributes['frontBadge'] ); ?></span></div>
			<?php endif; ?>
			<h3 class="bcx-flip__title"><?php echo esc_html( (string) ( $attributes['frontTitle'] ?? '' ) ); ?></h3>
			<p class="bcx-flip__text"><?php echo esc_html( (string) ( $attributes['frontText'] ?? '' ) ); ?></p>
		</div>
		<div class="bcx-flip__face bcx-flip__back">
			<h3 class="bcx-flip__title"><?php echo esc_html( (string) ( $attributes['backTitle'] ?? '' ) ); ?></h3>
			<p class="bcx-flip__text"><?php echo esc_html( (string) ( $attributes['backText'] ?? '' ) ); ?></p>
			<?php if ( ! empty( $attributes['ctaLabel'] ) && ! empty( $attributes['ctaUrl'] ) ) : ?>
				<div style="margin-block-start:0.25rem;">
					<a class="bcx-btn bcx-btn--secondary bcx-btn--sm" href="<?php echo esc_url( (string) $attributes['ctaUrl'] ); ?>"><?php echo esc_html( (string) $attributes['ctaLabel'] ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
