<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$cols    = max( 1, min( 4, absint( $attributes['columns'] ?? 3 ) ) );
$surface = 'flush' === ( $attributes['surface'] ?? 'card' ) ? 'flush' : 'card';
$items   = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$style   = sprintf( '--bcx-cols-desktop:repeat(%d, minmax(0, 1fr));--bcx-cols-tablet:repeat(%d, minmax(0, 1fr));--bcx-cols-mobile:1fr;', $cols, min( 2, $cols ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-row', 'style' => $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) : ?>
		<?php
		$icon = shadcn_blocks_get_svg_icon( sanitize_key( (string) ( $it['icon'] ?? 'sparkles' ) ), array( 'size' => 20 ) );
		if ( '' === $icon ) {
			$icon = shadcn_blocks_get_svg_icon( 'sparkles', array( 'size' => 20 ) );
		}
		?>
		<article class="<?php echo 'card' === $surface ? 'bcx-card bcx-card--hover bcx-card__inner' : ''; ?>" style="display:flex;flex-direction:column;gap:0.625rem;">
			<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
				<span class="bcx-icon-badge"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php if ( ! empty( $it['badge'] ) ) : ?>
					<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $it['badge'] ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $it['title'] ) ) : ?>
				<h3 style="margin:0;font-size:1.0625rem;font-weight:600;"><?php echo esc_html( (string) $it['title'] ); ?></h3>
			<?php endif; ?>
			<?php if ( ! empty( $it['description'] ) ) : ?>
				<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);line-height:1.6;"><?php echo esc_html( (string) $it['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $it['linkLabel'] ) && ! empty( $it['linkUrl'] ) ) : ?>
				<div style="margin-block-start:auto;padding-block-start:0.375rem;">
					<a href="<?php echo esc_url( (string) $it['linkUrl'] ); ?>" style="font-size:0.875rem;font-weight:500;color:var(--primary);text-decoration:none;display:inline-flex;align-items:center;gap:0.25rem;">
						<span><?php echo esc_html( (string) $it['linkLabel'] ); ?></span>
						<span class="bcx-rtl-flip" aria-hidden="true">&rarr;</span>
					</a>
				</div>
			<?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
