<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'tabs', 'motion' );

$items     = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$sync_hash = ! empty( $attributes['syncHash'] );
$uid       = wp_unique_id( 'bcx-tabs-' );

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'          => 'bcx-tabs',
		'data-sync-hash' => $sync_hash ? '1' : '0',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ui-tabs default-value="tab-0">
		<ui-tabs-list class="bcx-tabs__list" data-motion-tabs>
			<?php foreach ( $items as $idx => $item ) : ?>
				<?php
				$label = (string) ( $item['label'] ?? '' );
				$slug  = sanitize_title( (string) ( $item['slug'] ?? $label ) );
				$icon  = sanitize_key( (string) ( $item['icon'] ?? '' ) );
				$badge = sanitize_text_field( (string) ( $item['badge'] ?? '' ) );
				?>
				<ui-tabs-trigger
					id="<?php echo esc_attr( $uid . '-tab-' . $idx ); ?>"
					class="bcx-tabs__trigger"
					value="<?php echo esc_attr( 'tab-' . $idx ); ?>"
					aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
					data-state="<?php echo 0 === $idx ? 'active' : 'inactive'; ?>"
					data-tab-slug="<?php echo esc_attr( $slug ); ?>"
				>
					<?php if ( '' !== $icon && function_exists( 'shadcn_blocks_get_icon_svg' ) ) : ?>
						<span class="bcx-tabs__icon" aria-hidden="true"><?php echo shadcn_blocks_get_icon_svg( $icon, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php endif; ?>
					<span><?php echo esc_html( $label ); ?></span>
					<?php if ( '' !== $badge ) : ?>
						<span class="bcx-tabs__badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</ui-tabs-trigger>
			<?php endforeach; ?>
		</ui-tabs-list>
		<?php foreach ( $items as $idx => $item ) : ?>
			<?php
			$content = (string) ( $item['content'] ?? '' );
			$active  = 0 === $idx;
			?>
			<ui-tabs-panel
				id="<?php echo esc_attr( $uid . '-panel-' . $idx ); ?>"
				class="bcx-tabs__panel"
				value="<?php echo esc_attr( 'tab-' . $idx ); ?>"
				<?php echo $active ? '' : 'hidden'; ?>
			><?php echo wp_kses_post( wpautop( $content ) ); ?></ui-tabs-panel>
		<?php endforeach; ?>
	</ui-tabs>
</div>
