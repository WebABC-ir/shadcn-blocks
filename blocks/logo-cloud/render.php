<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$title = (string) ( $attributes['title'] ?? '' );
$mode  = 'marquee' === ( $attributes['mode'] ?? 'grid' ) ? 'marquee' : 'grid';
$logos = is_array( $attributes['logos'] ?? null ) ? $attributes['logos'] : array();

$render_logo = static function ( array $lg ): string {
	$name = (string) ( $lg['name'] ?? '' );
	$url  = (string) ( $lg['url'] ?? '' );
	if ( '' !== $url ) {
		return shadcn_blocks_render_responsive_img( array( 'id' => absint( $logo['id'] ?? 0 ), 'url' => $url, 'size' => 'medium', 'alt' => $name, 'style' => 'max-block-size:2rem;width:auto;opacity:0.75;', 'width' => 120, 'height' => 32, 'fetchpriority' => 'low' ) );
	}
	return '<span class="bcx-badge bcx-badge--outline" style="padding:0.45rem 0.9rem;font-size:0.875rem;">' . esc_html( $name ) . '</span>';
};
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $title ) : ?>
		<p style="text-align:center;font-size:0.8125rem;color:var(--muted-foreground);margin:0 0 1.25rem;"><?php echo esc_html( $title ); ?></p>
	<?php endif; ?>
	<?php if ( 'marquee' === $mode ) : ?>
		<div class="bcx-logos-marquee">
			<div class="bcx-logos-marquee__track">
				<?php foreach ( array_merge( $logos, $logos ) as $lg ) : ?>
					<div><?php echo $render_logo( (array) $lg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="bcx-logos-grid">
			<?php foreach ( $logos as $lg ) : ?>
				<div><?php echo $render_logo( (array) $lg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
