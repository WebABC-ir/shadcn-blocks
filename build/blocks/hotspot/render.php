<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_web_component( 'hotspot' );

$img_html = shadcn_blocks_render_responsive_img(
	array(
		'id'    => absint( $attributes['imageId'] ?? 0 ),
		'url'   => (string) ( $attributes['imageUrl'] ?? '' ),
		'size'  => 'large',
		'alt'   => (string) ( $attributes['imageAlt'] ?? '' ),
		'class' => 'bcx-hotspot__img',
	)
);
$pins = is_array( $attributes['pins'] ?? null ) ? $attributes['pins'] : array();
?>
<sc-hotspot <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-hotspot' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="display:block;">
	<?php if ( '' !== $img_html ) : ?>
		<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<?php foreach ( $pins as $idx => $pin ) : ?>
		<?php
		$x     = max( 2, min( 98, (float) ( $pin['x'] ?? 50 ) ) );
		$y     = max( 2, min( 98, (float) ( $pin['y'] ?? 50 ) ) );
		$title = (string) ( $pin['title'] ?? '' );
		$desc  = (string) ( $pin['description'] ?? '' );
		$url   = (string) ( $pin['url'] ?? '' );
		?>
		<div class="bcx-hotspot__item" style="inset-inline-start:<?php echo esc_attr( (string) $x ); ?>%;inset-block-start:<?php echo esc_attr( (string) $y ); ?>%;">
			<button type="button" class="bcx-hotspot__pin" data-hotspot-pin aria-expanded="false" aria-label="<?php echo esc_attr( '' !== $title ? $title : sprintf( __( 'Hotspot %d', 'shadcn-blocks' ), $idx + 1 ) ); ?>">+</button>
			<div class="bcx-hotspot__pop" data-hotspot-popover role="region">
				<?php if ( '' !== $title ) : ?><strong><?php echo esc_html( $title ); ?></strong><?php endif; ?>
				<?php if ( '' !== $desc ) : ?><p style="margin:0;color:var(--muted-foreground);"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
				<?php if ( '' !== $url ) : ?><a href="<?php echo esc_url( $url ); ?>" style="display:inline-block;margin-block-start:0.35rem;font-weight:600;"><?php esc_html_e( 'View details', 'shadcn-blocks' ); ?></a><?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</sc-hotspot>
