<?php
defined( 'ABSPATH' ) || exit;

$facade = ! empty( $attributes['facade'] );
if ( $facade ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-map' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$provider = 'google' === ( $attributes['provider'] ?? 'osm' ) ? 'google' : 'osm';
$query    = (string) ( $attributes['query'] ?? 'San Francisco, CA' );
$lat      = (float) ( $attributes['lat'] ?? 37.7749 );
$lng      = (float) ( $attributes['lng'] ?? -122.4194 );
$zoom     = max( 2, min( 18, absint( $attributes['zoom'] ?? 13 ) ) );
$height   = max( 180, min( 640, absint( $attributes['height'] ?? 360 ) ) );

if ( 'google' === $provider ) {
	$src   = 'https://maps.google.com/maps?q=' . rawurlencode( $query ) . '&z=' . $zoom . '&output=embed';
	$label = $query;
} else {
	$delta = 0.02;
	$bbox  = sprintf( '%F,%F,%F,%F', $lng - $delta, $lat - $delta, $lng + $delta, $lat + $delta );
	$src   = 'https://www.openstreetmap.org/export/embed.html?bbox=' . rawurlencode( $bbox ) . '&layer=mapnik&marker=' . rawurlencode( $lat . ',' . $lng );
	$label = sprintf( '%s, %s', $lat, $lng );
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-map-wrap', 'style' => 'height:' . $height . 'px;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $facade ) : ?>
		<div class="bcx-map-facade">
			<?php echo shadcn_blocks_get_svg_icon( 'map-pin', array( 'size' => 28 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div style="font-size:0.875rem;color:var(--muted-foreground);"><?php echo esc_html( $label ); ?></div>
			<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-map-load data-map-src="<?php echo esc_url( $src ); ?>" data-map-title="<?php echo esc_attr( $label ); ?>">
				<?php esc_html_e( 'Load Interactive Map', 'shadcn-blocks' ); ?>
			</button>
		</div>
	<?php else : ?>
		<iframe src="<?php echo esc_url( $src ); ?>" title="<?php echo esc_attr( $label ); ?>" loading="lazy" style="width:100%;height:100%;border:0;display:block;"></iframe>
	<?php endif; ?>
</div>
