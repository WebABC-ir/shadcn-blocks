<?php
/**
 * Popover block render callback.
 * Accessible click-triggered floating panel supporting InnerBlocks.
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

$uid      = wp_unique_id( 'bcx-popover-' );
$panel_id = $uid . '-panel';

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-popover' );

$btn_class = 'bcx-btn' . ( 'default' !== $trigger_variant ? ' bcx-btn--' . $trigger_variant : '' );

$wrapper = get_block_wrapper_attributes(
	array(
		'class'            => sprintf( 'bcx-popover bcx-popover--%s bcx-popover--align-%s', $side, $align ),
		'data-bcx-popover' => '1',
		'style'            => '--bcx-popover-w:' . esc_attr( $width ) . ';',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<button
		type="button"
		id="<?php echo esc_attr( $uid ); ?>"
		class="<?php echo esc_attr( $btn_class ); ?> bcx-popover__trigger"
		aria-expanded="false"
		aria-haspopup="dialog"
		aria-controls="<?php echo esc_attr( $panel_id ); ?>"
	><?php echo esc_html( $trigger_label ); ?></button>

	<div
		id="<?php echo esc_attr( $panel_id ); ?>"
		class="bcx-popover__content"
		role="dialog"
		aria-labelledby="<?php echo esc_attr( '' !== $title ? $uid . '-title' : $uid ); ?>"
		hidden
	>
		<?php if ( '' !== $title || '' !== $description ) : ?>
			<div class="bcx-popover__header">
				<?php if ( '' !== $title ) : ?>
					<div id="<?php echo esc_attr( $uid . '-title' ); ?>" class="bcx-popover__title"><?php echo esc_html( $title ); ?></div>
				<?php endif; ?>
				<?php if ( '' !== $description ) : ?>
					<p class="bcx-popover__desc"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( '' !== trim( (string) $content ) ) : ?>
			<div class="bcx-popover__body">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</div>
