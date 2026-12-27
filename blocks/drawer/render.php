<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'drawer' );

$trigger_label   = (string) ( $attributes['triggerLabel'] ?? __( 'Open Drawer', 'shadcn-blocks' ) );
$trigger_variant = sanitize_key( (string) ( $attributes['triggerVariant'] ?? 'outline' ) );
$title           = (string) ( $attributes['title'] ?? '' );
$description     = (string) ( $attributes['description'] ?? '' );
$side            = in_array( $attributes['side'] ?? 'end', array( 'start', 'end', 'bottom' ), true ) ? (string) $attributes['side'] : 'end';
$uid             = wp_unique_id( 'bcx-drawer-' );
$btn_class       = 'primary' === $trigger_variant ? 'bcx-btn' : ( 'ghost' === $trigger_variant ? 'bcx-btn bcx-btn--ghost' : 'bcx-btn bcx-btn--outline' );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-drawer-wrap' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ui-drawer id="<?php echo esc_attr( $uid ); ?>" side="<?php echo esc_attr( $side ); ?>">
		<ui-drawer-trigger class="<?php echo esc_attr( $btn_class ); ?>">
			<?php echo esc_html( $trigger_label ); ?>
		</ui-drawer-trigger>
		<ui-drawer-backdrop class="bcx-drawer__backdrop" hidden></ui-drawer-backdrop>
		<ui-drawer-content class="bcx-dialog bcx-drawer bcx-drawer--<?php echo esc_attr( $side ); ?>" hidden>
			<div class="bcx-drawer__header">
				<div>
					<?php if ( '' !== $title ) : ?>
						<ui-drawer-title class="bcx-drawer__title"><?php echo esc_html( $title ); ?></ui-drawer-title>
					<?php endif; ?>
					<?php if ( '' !== $description ) : ?>
						<ui-drawer-description class="bcx-drawer__desc"><?php echo esc_html( $description ); ?></ui-drawer-description>
					<?php endif; ?>
				</div>
				<ui-drawer-close class="bcx-btn bcx-btn--ghost bcx-btn--sm" aria-label="<?php esc_attr_e( 'Close drawer', 'shadcn-blocks' ); ?>">&times;</ui-drawer-close>
			</div>
			<div class="bcx-drawer__body">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered InnerBlocks. ?>
			</div>
		</ui-drawer-content>
	</ui-drawer>
</div>
