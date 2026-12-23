<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$img_id   = absint( $attributes['imageId'] ?? 0 );
$img      = (string) ( $attributes['imageUrl'] ?? '' );
$is_lcp   = ! empty( $attributes['isLcp'] ) || ! empty( $attributes['priority'] );
$eyebrow  = (string) ( $attributes['eyebrow'] ?? '' );
$title    = (string) ( $attributes['title'] ?? '' );
$subtitle = (string) ( $attributes['subtitle'] ?? '' );
$link     = (string) ( $attributes['linkUrl'] ?? '' );
$variant  = 'hover-reveal' === ( $attributes['variant'] ?? 'gradient' ) ? 'hover-reveal' : 'gradient';
$ratio    = sanitize_text_field( (string) ( $attributes['aspectRatio'] ?? '4/3' ) );
$img_html = shadcn_blocks_render_responsive_img(
	array(
		'id'       => $img_id,
		'url'      => $img,
		'size'     => 'large',
		'alt'      => wp_strip_all_tags( $title ),
		'class'    => 'bcx-img-overlay__bg',
		'priority' => $is_lcp,
	)
);
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-img-overlay bcx-img-overlay--' . $variant, 'style' => 'aspect-ratio:' . esc_attr( $ratio ) . ';' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $img_html ) : ?>
		<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<div class="bcx-img-overlay__scrim" aria-hidden="true"></div>
	<?php if ( '' !== $link ) : ?>
		<a class="bcx-stretched-link" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>"></a>
	<?php endif; ?>
	<div class="bcx-img-overlay__content">
		<?php if ( '' !== $eyebrow ) : ?>
			<span class="bcx-badge" style="align-self:flex-start;"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h3 style="margin:0;font-size:1.125rem;font-weight:600;"><?php echo wp_kses_post( $title ); ?></h3>
		<?php endif; ?>
		<?php if ( '' !== $subtitle ) : ?>
			<p style="margin:0;font-size:0.875rem;opacity:0.88;"><?php echo wp_kses_post( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</article>
