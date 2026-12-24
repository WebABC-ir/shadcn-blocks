<?php
/**
 * Render callback: Social Share Bar (Global + Persian inline SVGs, Copy Link, Google Preferred Sources).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$show_copy = ! empty( $attributes['showCopy'] );
if ( $show_copy ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-copy-link' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$url   = get_permalink() ?: home_url( '/' );
$title = get_the_title() ?: get_bloginfo( 'name' );

$share_html = '';
if ( function_exists( 'shadcn_render_social_share' ) ) {
	$share_html = shadcn_render_social_share(
		array(
			'url'                    => $url,
			'title'                  => $title,
			'label'                  => (string) ( $attributes['label'] ?? '' ),
			'networks'               => (string) ( $attributes['networks'] ?? '' ),
			'variant'                => (string) ( $attributes['variant'] ?? 'outline' ),
			'icon_size'              => (int) ( $attributes['iconSize'] ?? 16 ),
			'show_labels'            => isset( $attributes['showLabels'] ) ? (bool) $attributes['showLabels'] : true,
			'align'                  => (string) ( $attributes['align'] ?? 'start' ),
			'show_google_preferred'  => ! empty( $attributes['showGooglePreferred'] ),
			'google_preferred_url'   => (string) ( $attributes['googlePreferredUrl'] ?? '' ),
			'google_preferred_label' => (string) ( $attributes['googlePreferredLabel'] ?? '' ),
		)
	);
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-sshare-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $share_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php if ( $show_copy ) : ?>
		<button type="button" class="bcx-btn bcx-btn--secondary bcx-btn--sm bcx-sshare__copy" data-bcx-copy-url="<?php echo esc_url( $url ); ?>" data-copied-label="<?php esc_attr_e( 'Copied!', 'shadcn-blocks' ); ?>">
			<?php echo shadcn_blocks_get_svg_icon( 'copy', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Copy Link', 'shadcn-blocks' ); ?></span>
		</button>
	<?php endif; ?>
</div>
