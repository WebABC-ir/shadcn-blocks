<?php
/**
 * Popover block render callback.
 * Accessible click-triggered floating panel powered by `@ui-sdk/web/popover`.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$trigger_label   = sanitize_text_field( (string) ( $attributes['triggerLabel'] ?? __( 'Open Popover', 'shadcn-blocks' ) ) );
$trigger_variant = in_array( $attributes['triggerVariant'] ?? 'outline', array( 'default', 'outline', 'secondary', 'ghost' ), true ) ? (string) $attributes['triggerVariant'] : 'outline';
$title           = sanitize_text_field( (string) ( $attributes['title'] ?? '' ) );
$description     = sanitize_text_field( (string) ( $attributes['description'] ?? '' ) );
$side            = in_array( $attributes['side'] ?? 'bottom', array( 'bottom', 'top', 'start', 'end' ), true ) ? (string) $attributes['side'] : 'bottom';
$align           = in_array( $attributes['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$width           = sanitize_text_field( (string) ( $attributes['width'] ?? '20rem' ) );
if ( ! preg_match( '/^\d+(?:\.\d+)?(?:px|rem|em|vw|%)$/', $width ) ) {
	$width = '20rem';
}

$uid = wp_unique_id( 'bcx-popover-' );

shadcn_blocks_enqueue_web_component( 'popover' );

$btn_class = 'bcx-btn' . ( 'default' !== $trigger_variant ? ' bcx-btn--' . $trigger_variant : '' );

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => sprintf( 'bcx-popover bcx-popover--%s bcx-popover--align-%s', $side, $align ),
		'style' => '--bcx-popover-w:' . esc_attr( $width ) . ';',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ui-popover id="<?php echo esc_attr( $uid ); ?>" placement="<?php echo esc_attr( $side ); ?>">
		<ui-popover-trigger class="<?php echo esc_attr( $btn_class ); ?> bcx-popover__trigger">
			<?php echo esc_html( $trigger_label ); ?>
		</ui-popover-trigger>

		<ui-popover-content class="bcx-popover__content" hidden>
			<?php if ( '' !== $title || '' !== $description ) : ?>
				<div class="bcx-popover__header">
					<?php if ( '' !== $title ) : ?>
						<ui-popover-title class="bcx-popover__title"><?php echo esc_html( $title ); ?></ui-popover-title>
					<?php endif; ?>
					<?php if ( '' !== $description ) : ?>
						<ui-popover-description class="bcx-popover__desc"><?php echo esc_html( $description ); ?></ui-popover-description>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) $content ) ) : ?>
				<div class="bcx-popover__body">
					<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</ui-popover-content>
	</ui-popover>
</div>
