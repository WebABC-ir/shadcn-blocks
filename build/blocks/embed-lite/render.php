<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'embed-lite' );

$raw_url = trim( (string) ( $attributes['url'] ?? '' ) );
$title   = (string) ( $attributes['title'] ?? __( 'Play video', 'shadcn-blocks' ) );
$poster  = esc_url( (string) ( $attributes['posterUrl'] ?? '' ) );

$embed_url = '';
if ( preg_match( '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{6,})/', $raw_url, $m ) ) {
	$embed_url = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1';
	if ( '' === $poster ) {
		$poster = 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
	}
} elseif ( preg_match( '/vimeo\.com\/(\d+)/', $raw_url, $m ) ) {
	$embed_url = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
}

if ( '' === $embed_url ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-embed-lite' ) );
?>
<sc-embed-lite <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> src="<?php echo esc_url( $embed_url ); ?>" title="<?php echo esc_attr( $title ); ?>" style="display:block;">
	<?php if ( '' !== $poster ) : ?>
		<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['posterId'] ?? 0 ), 'url' => $poster, 'size' => 'large', 'alt' => $title, 'class' => 'bcx-embed-lite__poster', 'width' => 1280, 'height' => 720, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<button type="button" class="bcx-embed-lite__play" data-embed-play aria-label="<?php echo esc_attr( $title ); ?>">
		<span aria-hidden="true">&#9654;</span>
	</button>
</sc-embed-lite>
