<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$title = (string) ( $attributes['sectionTitle'] ?? '' );
$cols  = max( 1, min( 2, absint( $attributes['columns'] ?? 2 ) ) );
$items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $title ) : ?>
		<h3 style="margin:0 0 1rem;font-size:1.25rem;font-weight:700;"><?php echo esc_html( $title ); ?></h3>
	<?php endif; ?>
	<div class="bcx-row" style="--bcx-cols-desktop:repeat(<?php echo esc_attr( (string) $cols ); ?>, minmax(0, 1fr));--bcx-cols-tablet:repeat(<?php echo esc_attr( (string) $cols ); ?>, minmax(0, 1fr));--bcx-cols-mobile:1fr;">
		<?php foreach ( $items as $it ) : ?>
			<div class="bcx-card bcx-card__inner" style="gap:0.4rem;">
				<div class="bcx-menu-row">
					<span style="font-weight:600;display:inline-flex;align-items:center;gap:0.4rem;">
						<span><?php echo esc_html( (string) ( $it['name'] ?? '' ) ); ?></span>
						<?php if ( ! empty( $it['badge'] ) ) : ?>
							<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $it['badge'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="bcx-menu-leader" aria-hidden="true"></span>
					<span style="font-weight:700;font-variant-numeric:tabular-nums;"><?php echo esc_html( (string) ( $it['price'] ?? '' ) ); ?></span>
				</div>
				<?php if ( ! empty( $it['description'] ) ) : ?>
					<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);line-height:1.55;"><?php echo esc_html( (string) $it['description'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
