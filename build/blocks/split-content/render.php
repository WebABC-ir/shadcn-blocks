<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$pos          = 'end' === ( $attributes['mediaPosition'] ?? 'start' ) ? 'end' : 'start';
$media_url    = (string) ( $attributes['mediaUrl'] ?? '' );
$media_alt    = (string) ( $attributes['mediaAlt'] ?? '' );
$aspect_ratio = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '4/3' ) );

$cls = array( 'bcx-split' );
if ( 'end' === $pos ) {
	$cls[] = 'bcx-split--media-end';
}
if ( ! empty( $attributes['mobileMediaFirst'] ) ) {
	$cls[] = 'bcx-split--mobile-media-first';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => implode( ' ', $cls ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-split__media" style="aspect-ratio:<?php echo esc_attr( $aspect_ratio ); ?>;">
		<?php if ( '' !== $media_url ) : ?>
			<img src="<?php echo esc_url( $media_url ); ?>" alt="<?php echo esc_attr( $media_alt ); ?>" loading="lazy" decoding="async" />
		<?php endif; ?>
	</div>
	<div class="bcx-split__content">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
