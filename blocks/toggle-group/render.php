<?php
defined( 'ABSPATH' ) || exit;

$multi  = ! empty( $attributes['multi'] );
$panels = ! empty( $attributes['showPanels'] );
$items  = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$single = 1 === count( $items );

if ( $panels && ! $multi && ! $single ) {
	shadcn_blocks_enqueue_web_component( 'tabs' );
} else {
	shadcn_blocks_enqueue_web_component( 'toggle-group' );
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-tg-wrap', 'data-multi' => ( $multi || $single ) ? '1' : '0' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $single ) : ?>
		<?php $it = $items[0]; ?>
		<ui-toggle>
			<button type="button" class="bcx-toggle">
				<?php if ( ! empty( $it['icon'] ) && function_exists( 'shadcn_blocks_render_icon' ) ) : ?>
					<?php echo shadcn_blocks_render_icon( (string) $it['icon'], 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<span><?php echo esc_html( (string) ( $it['label'] ?? '' ) ); ?></span>
			</button>
		</ui-toggle>
	<?php elseif ( $panels && ! $multi ) : ?>
		<ui-tabs default-value="tg-0">
			<ui-tabs-list style="display:inline-flex;flex-wrap:wrap;gap:0.25rem;padding:0.25rem;background:var(--muted);border:1px solid var(--border);border-radius:var(--bcx-radius);">
				<?php foreach ( $items as $idx => $it ) : ?>
					<ui-tabs-trigger class="bcx-btn bcx-btn--sm bcx-btn--outline" value="<?php echo esc_attr( 'tg-' . $idx ); ?>">
						<?php if ( ! empty( $it['icon'] ) && function_exists( 'shadcn_blocks_render_icon' ) ) : ?>
							<?php echo shadcn_blocks_render_icon( (string) $it['icon'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span><?php echo esc_html( (string) ( $it['label'] ?? '' ) ); ?></span>
					</ui-tabs-trigger>
				<?php endforeach; ?>
			</ui-tabs-list>
			<?php foreach ( $items as $idx => $it ) : ?>
				<ui-tabs-panel class="bcx-card bcx-card__inner" style="display:block;margin-block-start:0.75rem;" value="<?php echo esc_attr( 'tg-' . $idx ); ?>"<?php echo 0 === $idx ? '' : ' hidden'; ?>>
					<?php echo wp_kses_post( (string) ( $it['content'] ?? '' ) ); ?>
				</ui-tabs-panel>
			<?php endforeach; ?>
		</ui-tabs>
	<?php else : ?>
		<ui-toggle-group type="<?php echo $multi ? 'multiple' : 'single'; ?>" default-value="tg-0" style="display:inline-flex;flex-wrap:wrap;gap:0.25rem;padding:0.25rem;background:var(--muted);border:1px solid var(--border);border-radius:var(--bcx-radius);">
			<?php foreach ( $items as $idx => $it ) : ?>
				<ui-toggle value="<?php echo esc_attr( 'tg-' . $idx ); ?>">
					<button type="button" class="bcx-btn bcx-btn--sm bcx-btn--outline">
						<?php if ( ! empty( $it['icon'] ) && function_exists( 'shadcn_blocks_render_icon' ) ) : ?>
							<?php echo shadcn_blocks_render_icon( (string) $it['icon'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span><?php echo esc_html( (string) ( $it['label'] ?? '' ) ); ?></span>
					</button>
				</ui-toggle>
			<?php endforeach; ?>
		</ui-toggle-group>
	<?php endif; ?>
</div>
