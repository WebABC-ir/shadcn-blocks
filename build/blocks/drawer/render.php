<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-drawer' );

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
	<button type="button" class="<?php echo esc_attr( $btn_class ); ?>" data-bcx-drawer-open><?php echo esc_html( $trigger_label ); ?></button>
	<dialog class="bcx-dialog bcx-drawer bcx-drawer--<?php echo esc_attr( $side ); ?>" aria-labelledby="<?php echo esc_attr( $uid . '-title' ); ?>">
		<div class="bcx-drawer__header">
			<div>
				<?php if ( '' !== $title ) : ?>
					<h2 id="<?php echo esc_attr( $uid . '-title' ); ?>" class="bcx-drawer__title"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $description ) : ?>
					<p class="bcx-drawer__desc"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-drawer-close aria-label="<?php esc_attr_e( 'Close drawer', 'shadcn-blocks' ); ?>">&times;</button>
		</div>
		<div class="bcx-drawer__body">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered InnerBlocks. ?>
		</div>
	</dialog>
</div>
