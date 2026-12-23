<?php
defined( 'ABSPATH' ) || exit;

$lightbox = ! empty( $attributes['enableLightbox'] );
if ( $lightbox ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-lightbox' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$img_id  = absint( $attributes['id'] ?? ( $attributes['imageId'] ?? 0 ) );
$url     = (string) ( $attributes['url'] ?? '' );
$alt     = (string) ( $attributes['alt'] ?? '' );
$caption = (string) ( $attributes['caption'] ?? '' );
$is_lcp  = ! empty( $attributes['isLcp'] ) || ! empty( $attributes['priority'] );
$ratio   = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '16/9' ) );
$masks   = array( 'none', 'circle', 'squircle', 'arch', 'pill', 'hexagon', 'diamond', 'blob-1', 'blob-2', 'blob-3' );
$mask    = in_array( $attributes['mask'] ?? 'none', $masks, true ) ? $attributes['mask'] : 'none';
$filters = array( 'none', 'zoom', 'grayscale-to-color', 'brighten' );
$hover   = in_array( $attributes['hoverFilter'] ?? 'zoom', $filters, true ) ? $attributes['hoverFilter'] : 'zoom';
$ov_col  = sanitize_text_field( (string) ( $attributes['overlayColor'] ?? '' ) );
$ov_op   = max( 0, min( 90, (int) ( $attributes['overlayOpacity'] ?? 0 ) ) );

$cls        = 'bcx-adv-img bcx-adv-img--mask-' . $mask . ' bcx-adv-img--hover-' . $hover;
$wrap_attrs = array( 'class' => $cls, 'style' => 'margin:0;' );
if ( $lightbox ) {
	$wrap_attrs['data-bcx-lightbox'] = '1';
}
$img_html = shadcn_blocks_render_responsive_img(
	array(
		'id'       => $img_id,
		'url'      => $url,
		'size'     => 'large',
		'alt'      => $alt,
		'priority' => $is_lcp,
	)
);
?>
<figure <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-adv-img__frame" style="aspect-ratio:<?php echo esc_attr( $ratio ); ?>;">
		<?php if ( '' !== $img_html ) : ?>
			<?php if ( $lightbox && '' !== $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" data-bcx-lightbox-trigger data-alt="<?php echo esc_attr( $alt ); ?>" data-caption="<?php echo esc_attr( $caption ); ?>">
					<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( '' !== $ov_col && $ov_op > 0 ) : ?>
			<div style="position:absolute;inset:0;background:<?php echo esc_attr( $ov_col ); ?>;opacity:<?php echo esc_attr( (string) ( $ov_op / 100 ) ); ?>;pointer-events:none;" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $caption ) : ?>
		<figcaption class="bcx-gallery__cap"><?php echo esc_html( $caption ); ?></figcaption>
	<?php endif; ?>
</figure>
