<?php
/**
 * Spinner block render callback.
 * Zero-JS accessible shadcn loading indicator.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$size       = in_array( $attributes['size'] ?? 'md', array( 'sm', 'md', 'lg', 'xl' ), true ) ? (string) $attributes['size'] : 'md';
$variant    = in_array( $attributes['variant'] ?? 'inline', array( 'inline', 'badge', 'card' ), true ) ? (string) $attributes['variant'] : 'inline';
$align      = in_array( $attributes['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$label      = sanitize_text_field( (string) ( $attributes['label'] ?? __( 'Loading...', 'shadcn-blocks' ) ) );
$show_label = ! empty( $attributes['showLabel'] );

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => sprintf( 'bcx-spinner-block bcx-spinner-block--%s bcx-spinner-block--align-%s', $variant, $align ),
		'role'  => 'status',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="bcx-spinner-block__inner">
		<svg class="bcx-spinner-svg bcx-spinner-svg--<?php echo esc_attr( $size ); ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
		</svg>
		<?php if ( $show_label && '' !== $label ) : ?>
			<span class="bcx-spinner-block__label"><?php echo esc_html( $label ); ?></span>
		<?php else : ?>
			<span class="screen-reader-text"><?php echo esc_html( '' !== $label ? $label : __( 'Loading', 'shadcn-blocks' ) ); ?></span>
		<?php endif; ?>
	</span>
</div>
