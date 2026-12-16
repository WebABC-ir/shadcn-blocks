<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$max_width = in_array( $attributes['maxWidth'] ?? 'wide', array( 'content', 'wide', 'full' ), true ) ? $attributes['maxWidth'] : 'wide';
$surface   = in_array( $attributes['surface'] ?? 'transparent', array( 'transparent', 'background', 'card', 'muted', 'primary' ), true ) ? $attributes['surface'] : 'transparent';
$padding   = in_array( $attributes['padding'] ?? 'md', array( 'none', 'sm', 'md', 'lg' ), true ) ? $attributes['padding'] : 'md';
$sticky    = ! empty( $attributes['sticky'] );
$offset    = absint( $attributes['stickyOffset'] ?? 0 );
$bg_image  = (string) ( $attributes['bgImage'] ?? '' );
$overlay   = max( 0, min( 95, (int) ( $attributes['overlayOpacity'] ?? 50 ) ) );
$link_url  = (string) ( $attributes['clickableUrl'] ?? '' );

$classes = array(
	'bcx-section',
	'bcx-section--surface-' . $surface,
	'bcx-section--pad-' . $padding,
);
if ( $sticky ) {
	$classes[] = 'bcx-section--sticky';
}

$styles = array();
if ( $sticky && $offset > 0 ) {
	$styles[] = '--bcx-sticky-offset:' . $offset . 'px';
}
if ( '' !== $bg_image ) {
	$styles[] = 'background-image:url(' . esc_url( $bg_image ) . ')';
	$styles[] = 'background-size:cover';
	$styles[] = 'background-position:center';
}

$wrap_attrs = array( 'class' => implode( ' ', $classes ) );
if ( ! empty( $styles ) ) {
	$wrap_attrs['style'] = implode( ';', $styles );
}
?>
<section <?php echo get_block_wrapper_attributes( $wrap_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $bg_image && $overlay > 0 ) : ?>
		<div class="bcx-section__overlay" style="background:rgba(9,9,11,<?php echo esc_attr( (string) ( $overlay / 100 ) ); ?>);" aria-hidden="true"></div>
	<?php endif; ?>
	<?php if ( '' !== $link_url ) : ?>
		<a class="bcx-stretched-link" href="<?php echo esc_url( $link_url ); ?>" aria-label="<?php esc_attr_e( 'Open section link', 'shadcn-blocks' ); ?>"></a>
	<?php endif; ?>
	<div class="bcx-section__inner bcx-section__inner--<?php echo esc_attr( $max_width ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
