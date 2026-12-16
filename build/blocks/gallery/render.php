<?php
defined( 'ABSPATH' ) || exit;

$lightbox = ! empty( $attributes['enableLightbox'] );
if ( $lightbox ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-lightbox' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$images = is_array( $attributes['images'] ?? null ) ? $attributes['images'] : array();
$layout = 'masonry' === ( $attributes['layout'] ?? 'grid' ) ? 'masonry' : 'grid';
$cols   = max( 1, min( 5, absint( $attributes['columns'] ?? 3 ) ) );
$ratio  = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '4/3' ) );

$cls        = 'bcx-gallery' . ( 'masonry' === $layout ? ' bcx-gallery--masonry' : '' );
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
		$url = (string) ( $img['url'] ?? '' );
		$alt = (string) ( $img['alt'] ?? '' );
		$cap = (string) ( $img['caption'] ?? '' );
		if ( '' === $url ) {
			continue;
		}
		?>
		<figure class="bcx-gallery__item"<?php echo 'grid' === $layout ? ' style="aspect-ratio:' . esc_attr( $ratio ) . ';"' : ''; ?>>
			<?php if ( $lightbox ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" data-bcx-lightbox-trigger data-alt="<?php echo esc_attr( $alt ); ?>" data-caption="<?php echo esc_attr( $cap ); ?>">
					<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" />
				</a>
			<?php else : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" />
			<?php endif; ?>
			<?php if ( '' !== $cap ) : ?>
				<figcaption class="bcx-gallery__cap"><?php echo esc_html( $cap ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
