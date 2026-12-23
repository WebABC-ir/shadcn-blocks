<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$pos          = 'end' === ( $attributes['mediaPosition'] ?? 'start' ) ? 'end' : 'start';
$media_id     = absint( $attributes['mediaId'] ?? 0 );
$media_url    = (string) ( $attributes['mediaUrl'] ?? '' );
$media_alt    = (string) ( $attributes['mediaAlt'] ?? '' );
$is_lcp       = ! empty( $attributes['isLcp'] ) || ! empty( $attributes['priority'] );
$aspect_ratio = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '4/3' ) );

$cls = array( 'bcx-split' );
if ( 'end' === $pos ) {
	$cls[] = 'bcx-split--media-end';
}
if ( ! empty( $attributes['mobileMediaFirst'] ) ) {
	$cls[] = 'bcx-split--mobile-media-first';
}
$img_html = shadcn_blocks_render_responsive_img(
	array(
		'id'       => $media_id,
		'url'      => $media_url,
		'size'     => 'large',
		'alt'      => $media_alt,
		'priority' => $is_lcp,
	)
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => implode( ' ', $cls ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-split__media" style="aspect-ratio:<?php echo esc_attr( $aspect_ratio ); ?>;">
		<?php if ( '' !== $img_html ) : ?>
			<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</div>
	<div class="bcx-split__content">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
