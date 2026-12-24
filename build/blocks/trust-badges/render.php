<?php
/**
 * Render callback: Trust & Commerce Badges (eNamad, Samandehi, ZarinPal, Torob, etc.) + Google Preferred Sources.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

if ( ! function_exists( 'shadcn_render_trust_badges' ) ) {
	return;
}

$html = shadcn_render_trust_badges(
	array(
		'use_customizer'        => ! empty( $attributes['useCustomizer'] ),
		'badges'                => is_array( $attributes['badges'] ?? null ) ? $attributes['badges'] : array(),
		'layout'                => (string) ( $attributes['layout'] ?? 'cards' ),
		'align'                 => (string) ( $attributes['align'] ?? 'start' ),
		'grayscale'             => ! empty( $attributes['grayscale'] ),
		'show_sub'              => isset( $attributes['showSub'] ) ? (bool) $attributes['showSub'] : true,
		'show_google_preferred' => ! empty( $attributes['showGooglePreferred'] ),
	)
);

if ( '' === $html ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-tbadges-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
