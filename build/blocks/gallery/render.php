<?php
defined( 'ABSPATH' ) || exit;

$lightbox = ! empty( $attributes['enableLightbox'] );
if ( $lightbox ) {
	shadcn_blocks_enqueue_web_component( 'lightbox' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$images  = is_array( $attributes['images'] ?? null ) ? $attributes['images'] : array();
$layouts = array( 'grid', 'masonry', 'collage', 'offset', 'stacked', 'carousel' );
$layout  = in_array( $attributes['layout'] ?? 'grid', $layouts, true ) ? $attributes['layout'] : 'grid';
$cols    = max( 1, min( 5, absint( $attributes['columns'] ?? 3 ) ) );
$ratio   = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '4/3' ) );

$cls        = 'bcx-gallery' . ( 'grid' !== $layout ? ' bcx-gallery--' . $layout : '' );
$wrap_attrs = array(
	'class' => $cls,
	'style' => '--bcx-gal-cols:' . $cols . ';',
);
?>
<?php if ( $lightbox ) : ?>
<sc-lightbox class="bcx-gallery-lightbox">
<?php endif; ?>
<div <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $images as $img ) : ?>
		<?php
		$img_id   = absint( $img['id'] ?? 0 );
		$url      = (string) ( $img['url'] ?? '' );
		$alt      = (string) ( $img['alt'] ?? '' );
		$cap      = (string) ( $img['caption'] ?? '' );
		$link_url = (string) ( $img['linkUrl'] ?? '' );
		$img_html = shadcn_blocks_render_responsive_img(
			array(
				'id'   => $img_id,
				'url'  => $url,
				'size' => 'medium_large',
				'alt'  => $alt,
			)
		);
		if ( '' === $img_html ) {
			continue;
		}
		?>
		<figure class="bcx-gallery__item"<?php echo in_array( $layout, array( 'grid', 'carousel' ), true ) ? ' style="aspect-ratio:' . esc_attr( $ratio ) . ';"' : ''; ?>>
			<?php if ( '' !== $link_url && ! $lightbox ) : ?>
				<a href="<?php echo esc_url( $link_url ); ?>">
					<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php elseif ( $lightbox && '' !== $url ) : ?>
				<button type="button" class="bcx-gallery__trigger" data-lightbox-src="<?php echo esc_url( $url ); ?>" data-lightbox-alt="<?php echo esc_attr( $alt ); ?>" data-lightbox-caption="<?php echo esc_attr( $cap ); ?>" aria-label="<?php echo esc_attr( '' !== $alt ? $alt : __( 'View image', 'shadcn-blocks' ) ); ?>">
					<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			<?php else : ?>
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( '' !== $cap ) : ?>
				<figcaption class="bcx-gallery__cap"><?php echo esc_html( $cap ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
<?php if ( $lightbox ) : ?>
	<dialog class="bcx-sc-lightbox__dialog" aria-label="<?php esc_attr_e( 'Image preview', 'shadcn-blocks' ); ?>">
		<div class="bcx-sc-lightbox__inner">
			<img data-lightbox-image src="" alt="" class="bcx-sc-lightbox__img" />
			<div class="bcx-sc-lightbox__meta">
				<span data-lightbox-caption-text class="bcx-sc-lightbox__caption"></span>
				<span data-lightbox-counter class="bcx-sc-lightbox__counter"></span>
			</div>
			<div class="bcx-sc-lightbox__actions">
				<button type="button" data-lightbox-prev class="bcx-btn bcx-btn--outline bcx-btn--sm" aria-label="<?php esc_attr_e( 'Previous image', 'shadcn-blocks' ); ?>">&lsaquo;</button>
				<button type="button" data-lightbox-next class="bcx-btn bcx-btn--outline bcx-btn--sm" aria-label="<?php esc_attr_e( 'Next image', 'shadcn-blocks' ); ?>">&rsaquo;</button>
				<button type="button" data-lightbox-close class="bcx-btn bcx-btn--sm" aria-label="<?php esc_attr_e( 'Close', 'shadcn-blocks' ); ?>">&times;</button>
			</div>
		</div>
	</dialog>
</sc-lightbox>
<?php endif; ?>
