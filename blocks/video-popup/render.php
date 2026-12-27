<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'embed-lite' );

$video_url = (string) ( $attributes['videoUrl'] ?? '' );
$poster    = (string) ( $attributes['posterUrl'] ?? '' );
$ratio     = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '16/9' ) );
$title     = (string) ( $attributes['title'] ?? __( 'Play Video', 'shadcn-blocks' ) );
?>
<sc-embed-lite mode="dialog" src="<?php echo esc_url( $video_url ); ?>" title="<?php echo esc_attr( $title ); ?>" <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-video-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-video-poster" style="aspect-ratio:<?php echo esc_attr( $ratio ); ?>;min-height:12rem;">
		<?php if ( '' !== $poster ) : ?>
			<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['posterId'] ?? 0 ), 'url' => $poster, 'size' => 'large', 'alt' => $title, 'width' => 1280, 'height' => 720, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<button type="button" class="bcx-video-play" data-embed-play data-embed-src="<?php echo esc_url( $video_url ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
			<?php echo shadcn_blocks_get_svg_icon( 'play', array( 'size' => 24, 'filled' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>
	<dialog class="bcx-dialog" style="width:min(92vw,56rem);">
		<div style="display:flex;justify-content:flex-end;padding:0.5rem 0.75rem;border-block-end:1px solid var(--border);">
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-embed-close aria-label="<?php esc_attr_e( 'Close video', 'shadcn-blocks' ); ?>">&times;</button>
		</div>
		<div data-embed-slot></div>
	</dialog>
</sc-embed-lite>
<?php
if ( ! empty( $attributes['enableSchema'] ) && '' !== $video_url && function_exists( 'shadcn_blocks_render_json_ld' ) ) {
	$v_schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'VideoObject',
		'name'        => wp_strip_all_tags( $title ),
		'description' => wp_strip_all_tags( (string) ( $attributes['description'] ?? $title ) ),
		'embedUrl'    => esc_url_raw( $video_url ),
		'uploadDate'  => ! empty( $attributes['uploadDate'] ) ? sanitize_text_field( (string) $attributes['uploadDate'] ) : get_the_date( DATE_W3C ),
	);
	if ( '' !== $poster ) {
		$v_schema['thumbnailUrl'] = esc_url_raw( $poster );
	}
	echo shadcn_blocks_render_json_ld( $v_schema ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
?>
