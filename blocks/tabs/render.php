<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-tabs' );

$items     = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$sync_hash = ! empty( $attributes['syncHash'] );
$uid       = wp_unique_id( 'bcx-tabs-' );

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array(
	'class'          => 'bcx-tabs',
	'data-sync-hash' => $sync_hash ? '1' : '0',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-tabs__list" role="tablist">
		<?php foreach ( $items as $idx => $item ) : ?>
			<?php
			$label  = (string) ( $item['label'] ?? '' );
			$slug   = sanitize_title( (string) ( $item['slug'] ?? $label ) );
			$icon   = sanitize_key( (string) ( $item['icon'] ?? '' ) );
			$badge  = sanitize_text_field( (string) ( $item['badge'] ?? '' ) );
			$active = 0 === $idx;
			?>
			<button
				type="button"
				id="<?php echo esc_attr( $uid . '-tab-' . $idx ); ?>"
				class="bcx-tabs__trigger<?php echo $active ? ' is-active' : ''; ?>"
				role="tab"
				aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
				aria-controls="<?php echo esc_attr( $uid . '-panel-' . $idx ); ?>"
				tabindex="<?php echo $active ? '0' : '-1'; ?>"
				data-tab-slug="<?php echo esc_attr( $slug ); ?>"
			>
				<?php if ( '' !== $icon && function_exists( 'shadcn_blocks_get_icon_svg' ) ) : ?>
					<span class="bcx-tabs__icon" aria-hidden="true"><?php echo shadcn_blocks_get_icon_svg( $icon, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
				<span><?php echo esc_html( $label ); ?></span>
				<?php if ( '' !== $badge ) : ?>
					<span class="bcx-tabs__badge"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</button>
		<?php endforeach; ?>
	</div>
	<?php foreach ( $items as $idx => $item ) : ?>
		<?php
		$content = (string) ( $item['content'] ?? '' );
		$active  = 0 === $idx;
		?>
		<div
			id="<?php echo esc_attr( $uid . '-panel-' . $idx ); ?>"
			class="bcx-tabs__panel<?php echo $active ? ' is-active' : ''; ?>"
			role="tabpanel"
			aria-labelledby="<?php echo esc_attr( $uid . '-tab-' . $idx ); ?>"
			<?php echo $active ? '' : 'hidden'; ?>
		><?php echo wp_kses_post( wpautop( $content ) ); ?></div>
	<?php endforeach; ?>
</div>
