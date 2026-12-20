<?php
defined( 'ABSPATH' ) || exit;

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
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-embed-src="<?php echo esc_url( $embed_url ); ?>">
	<?php if ( '' !== $poster ) : ?>
		<img class="bcx-embed-lite__poster" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" />
	<?php endif; ?>
	<button type="button" class="bcx-embed-lite__play" aria-label="<?php echo esc_attr( $title ); ?>" onclick="var p=this.parentElement,f=document.createElement('iframe');f.src=p.getAttribute('data-embed-src');f.title=this.getAttribute('aria-label')||'Video';f.setAttribute('allow','autoplay; encrypted-media; picture-in-picture');f.allowFullscreen=true;f.style.cssText='position:absolute;inset:0;width:100%;height:100%;border:0;';p.replaceChildren(f);">
		<span aria-hidden="true">&#9654;</span>
	</button>
</div>
