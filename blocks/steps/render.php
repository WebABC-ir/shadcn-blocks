<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$layout = 'vertical' === ( $attributes['layout'] ?? 'horizontal' ) ? 'vertical' : 'horizontal';
$items  = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-steps bcx-steps--' . $layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) : ?>
		<div class="bcx-card bcx-card__inner bcx-steps__item">
			<div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;margin-block-end:0.625rem;">
				<span class="bcx-steps__num"><?php echo esc_html( (string) ( $it['number'] ?? '01' ) ); ?></span>
				<?php if ( ! empty( $it['badge'] ) ) : ?>
					<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $it['badge'] ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $it['title'] ) ) : ?>
				<h3 style="margin:0 0 0.35rem;font-size:1rem;font-weight:600;"><?php echo esc_html( (string) $it['title'] ); ?></h3>
			<?php endif; ?>
			<?php if ( ! empty( $it['description'] ) ) : ?>
				<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);line-height:1.6;"><?php echo esc_html( (string) $it['description'] ); ?></p>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
