<?php
/**
 * Render callback: Social Share Bar (Global + Persian inline SVGs, Copy Link, Native Web Share, Print, Google Preferred Sources).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$show_copy         = ! empty( $attributes['showCopy'] );
$show_native_share = ! empty( $attributes['showNativeShare'] );
$show_print        = ! empty( $attributes['showPrint'] );

if ( $show_copy ) {
	shadcn_blocks_enqueue_web_component( 'copy-button' );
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
		<sc-copy-button value="<?php echo esc_url( $url ); ?>" copied-label="<?php esc_attr_e( 'Copied!', 'shadcn-blocks' ); ?>">
			<button type="button" class="bcx-btn bcx-btn--secondary bcx-btn--sm bcx-sshare__copy">
				<?php echo shadcn_blocks_get_svg_icon( 'copy', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span data-copy-label><?php esc_html_e( 'Copy Link', 'shadcn-blocks' ); ?></span>
			</button>
		</sc-copy-button>
	<?php endif; ?>
	<?php if ( $show_native_share ) : ?>
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm bcx-sshare__native" onclick="if(navigator.share){navigator.share({title:this.dataset.shareTitle,url:this.dataset.shareUrl}).catch(function(){});}" data-share-title="<?php echo esc_attr( $title ); ?>" data-share-url="<?php echo esc_url( $url ); ?>">
			<?php echo shadcn_blocks_get_svg_icon( 'share', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Share…', 'shadcn-blocks' ); ?></span>
		</button>
	<?php endif; ?>
	<?php if ( $show_print ) : ?>
		<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm bcx-sshare__print" onclick="window.print()">
			<span><?php esc_html_e( 'Print', 'shadcn-blocks' ); ?></span>
		</button>
	<?php endif; ?>
</div>
