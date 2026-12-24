<?php
/**
 * Render callback: Social Profile Links (Global + Persian inline SVGs, Customizer sync, Google Preferred Sources).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

if ( ! function_exists( 'shadcn_render_social_links' ) ) {
	return;
}

$html = shadcn_render_social_links(
	array(
		'use_customizer'         => ! empty( $attributes['useCustomizer'] ),
		'links'                  => is_array( $attributes['links'] ?? null ) ? $attributes['links'] : array(),
		'variant'                => (string) ( $attributes['variant'] ?? 'outline' ),
		'icon_size'              => (int) ( $attributes['iconSize'] ?? 18 ),
		'show_labels'            => ! empty( $attributes['showLabels'] ),
		'align'                  => (string) ( $attributes['align'] ?? 'start' ),
		'show_google_preferred'  => ! empty( $attributes['showGooglePreferred'] ),
		'google_preferred_url'   => (string) ( $attributes['googlePreferredUrl'] ?? '' ),
		'google_preferred_label' => (string) ( $attributes['googlePreferredLabel'] ?? '' ),
	)
);

if ( '' === $html ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-slinks-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
