<?php
defined( 'ABSPATH' ) || exit;

$lightbox = ! empty( $attributes['enableLightbox'] );
if ( $lightbox ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-lightbox' );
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
if ( $lightbox ) {
	$wrap_attrs['data-bcx-lightbox'] = '1';
}
?>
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
				<a href="<?php echo esc_url( $url ); ?>" data-bcx-lightbox-trigger data-alt="<?php echo esc_attr( $alt ); ?>" data-caption="<?php echo esc_attr( $cap ); ?>">
					<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( '' !== $cap ) : ?>
				<figcaption class="bcx-gallery__cap"><?php echo esc_html( $cap ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
