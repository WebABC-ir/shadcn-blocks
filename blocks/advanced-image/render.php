<?php
defined( 'ABSPATH' ) || exit;

$lightbox = ! empty( $attributes['enableLightbox'] );
if ( $lightbox ) {
	shadcn_blocks_enqueue_web_component( 'lightbox' );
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
$img_html   = shadcn_blocks_render_responsive_img(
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
	<?php if ( $lightbox && '' !== $url ) : ?>
		<sc-lightbox class="bcx-adv-img-lightbox">
	<?php endif; ?>
	<div class="bcx-adv-img__frame" style="aspect-ratio:<?php echo esc_attr( $ratio ); ?>;">
		<?php if ( '' !== $img_html ) : ?>
			<?php if ( $lightbox && '' !== $url ) : ?>
				<button type="button" class="bcx-gallery__trigger" data-lightbox-src="<?php echo esc_url( $url ); ?>" data-lightbox-alt="<?php echo esc_attr( $alt ); ?>" data-lightbox-caption="<?php echo esc_attr( $caption ); ?>" aria-label="<?php echo esc_attr( '' !== $alt ? $alt : __( 'View image', 'shadcn-blocks' ) ); ?>">
					<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			<?php else : ?>
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( '' !== $ov_col && $ov_op > 0 ) : ?>
			<div style="position:absolute;inset:0;background:<?php echo esc_attr( $ov_col ); ?>;opacity:<?php echo esc_attr( (string) ( $ov_op / 100 ) ); ?>;pointer-events:none;" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
	<?php if ( $lightbox && '' !== $url ) : ?>
			<dialog class="bcx-sc-lightbox__dialog" aria-label="<?php esc_attr_e( 'Image preview', 'shadcn-blocks' ); ?>">
				<div class="bcx-sc-lightbox__inner">
					<img data-lightbox-image src="" alt="" class="bcx-sc-lightbox__img" />
					<div class="bcx-sc-lightbox__meta">
						<span data-lightbox-caption-text class="bcx-sc-lightbox__caption"></span>
						<span data-lightbox-counter class="bcx-sc-lightbox__counter"></span>
					</div>
					<div class="bcx-sc-lightbox__actions">
						<button type="button" data-lightbox-close class="bcx-btn bcx-btn--sm" aria-label="<?php esc_attr_e( 'Close', 'shadcn-blocks' ); ?>">&times;</button>
					</div>
				</div>
			</dialog>
		</sc-lightbox>
	<?php endif; ?>
	<?php if ( '' !== $caption ) : ?>
		<figcaption class="bcx-gallery__cap"><?php echo esc_html( $caption ); ?></figcaption>
	<?php endif; ?>
</figure>
