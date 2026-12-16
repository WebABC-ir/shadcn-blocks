<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$icon_name = sanitize_key( (string) ( $attributes['icon'] ?? 'sparkles' ) );
$size      = max( 14, min( 48, absint( $attributes['size'] ?? 22 ) ) );
$custom    = trim( (string) ( $attributes['customSvg'] ?? '' ) );
$svg       = '' !== $custom ? shadcn_blocks_sanitize_svg( $custom ) : shadcn_blocks_get_svg_icon( $icon_name, array( 'size' => $size ) );
if ( '' === $svg ) {
	$svg = shadcn_blocks_get_svg_icon( 'sparkles', array( 'size' => $size ) );
}

$shape     = in_array( $attributes['shape'] ?? 'rounded', array( 'rounded', 'circle', 'primary' ), true ) ? $attributes['shape'] : 'rounded';
$card_mode = ! empty( $attributes['cardMode'] );
$link_url  = (string) ( $attributes['linkUrl'] ?? '' );
$title     = (string) ( $attributes['title'] ?? '' );
$desc      = (string) ( $attributes['description'] ?? '' );
$anims     = array( 'none', 'draw', 'pulse', 'float', 'spin-slow', 'scale-hover' );
$anim      = in_array( $attributes['animation'] ?? 'none', $anims, true ) ? $attributes['animation'] : 'none';

$wrap_cls  = 'bcx-icon-box' . ( $card_mode ? ' bcx-card bcx-card--hover bcx-card__inner' : '' );
$badge_cls = 'bcx-icon-badge';
if ( 'circle' === $shape ) {
	$badge_cls .= ' bcx-icon-badge--circle';
} elseif ( 'primary' === $shape ) {
	$badge_cls .= ' bcx-icon-badge--primary';
}
if ( 'none' !== $anim ) {
	$badge_cls .= ' bcx-svg-anim--' . $anim;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $wrap_cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $link_url && $card_mode ) : ?>
		<a class="bcx-stretched-link" href="<?php echo esc_url( $link_url ); ?>" aria-label="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>"></a>
	<?php endif; ?>
	<span class="<?php echo esc_attr( $badge_cls ); ?>"><?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<?php if ( '' !== $title ) : ?>
		<h3 style="margin:0;font-size:1.05rem;font-weight:600;"><?php echo wp_kses_post( $title ); ?></h3>
	<?php endif; ?>
	<?php if ( '' !== $desc ) : ?>
		<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);line-height:1.55;"><?php echo wp_kses_post( $desc ); ?></p>
	<?php endif; ?>
</div>
