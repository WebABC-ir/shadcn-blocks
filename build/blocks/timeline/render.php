<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-timeline' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) : ?>
		<article class="bcx-timeline__item bcx-card bcx-card__inner">
			<span class="bcx-timeline__dot" aria-hidden="true"></span>
			<div style="display:flex;gap:0.5rem;align-items:center;margin-block-end:0.35rem;flex-wrap:wrap;">
				<?php if ( ! empty( $it['date'] ) ) : ?>
					<span style="font-size:0.75rem;font-weight:500;color:var(--muted-foreground);"><?php echo esc_html( (string) $it['date'] ); ?></span>
				<?php endif; ?>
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
		</article>
	<?php endforeach; ?>
</div>
