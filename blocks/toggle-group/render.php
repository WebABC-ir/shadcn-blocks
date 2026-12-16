<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-toggle-group' );

$multi  = ! empty( $attributes['multi'] );
$panels = ! empty( $attributes['showPanels'] );
$items  = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-tg-wrap', 'data-multi' => $multi ? '1' : '0' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div role="group" style="display:inline-flex;flex-wrap:wrap;gap:0.25rem;padding:0.25rem;background:var(--muted);border:1px solid var(--border);border-radius:var(--bcx-radius);">
		<?php foreach ( $items as $idx => $it ) : ?>
			<?php $active = ( 0 === $idx ); ?>
			<button
				type="button"
				class="bcx-btn bcx-btn--sm<?php echo $active ? '' : ' bcx-btn--outline'; ?>"
				data-bcx-tg-btn
				data-idx="<?php echo esc_attr( (string) $idx ); ?>"
				aria-pressed="<?php echo $active ? 'true' : 'false'; ?>"
			><?php echo esc_html( (string) ( $it['label'] ?? '' ) ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php if ( $panels && ! $multi ) : ?>
		<?php foreach ( $items as $idx => $it ) : ?>
			<div class="bcx-card bcx-card__inner" style="margin-block-start:0.75rem;" data-bcx-tg-panel data-idx="<?php echo esc_attr( (string) $idx ); ?>"<?php echo 0 === $idx ? '' : ' hidden'; ?>>
				<?php echo wp_kses_post( (string) ( $it['content'] ?? '' ) ); ?>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
