<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$avatars  = is_array( $attributes['avatars'] ?? null ) ? $attributes['avatars'] : array();
$size     = in_array( $attributes['size'] ?? 'md', array( 'sm', 'md', 'lg' ), true ) ? $attributes['size'] : 'md';
$overflow = (string) ( $attributes['overflowCount'] ?? '' );
$caption  = (string) ( $attributes['caption'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'style' => 'display:flex;align-items:center;gap:0.875rem;flex-wrap:wrap;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-avatar-group">
		<?php foreach ( $avatars as $av ) : ?>
			<?php
			$name  = (string) ( $av['name'] ?? 'User' );
			$url   = (string) ( $av['url'] ?? '' );
			$parts = preg_split( '/\s+/', trim( $name ) ) ?: array();
			$init  = strtoupper( substr( (string) ( $parts[0] ?? 'U' ), 0, 1 ) . substr( (string) ( $parts[1] ?? '' ), 0, 1 ) );
			?>
			<span class="bcx-avatar bcx-avatar--<?php echo esc_attr( $size ); ?>" title="<?php echo esc_attr( $name ); ?>">
				<?php if ( '' !== $url ) : ?>
					<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $av['id'] ?? 0 ), 'url' => $url, 'size' => 'thumbnail', 'alt' => $name, 'width' => 40, 'height' => 40, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<?php echo esc_html( $init ); ?>
				<?php endif; ?>
			</span>
		<?php endforeach; ?>
		<?php if ( '' !== $overflow ) : ?>
			<span class="bcx-avatar bcx-avatar--<?php echo esc_attr( $size ); ?>" style="background:var(--secondary);color:var(--secondary-foreground);"><?php echo esc_html( $overflow ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $caption ) : ?>
		<span style="font-size:0.875rem;color:var(--muted-foreground);"><?php echo esc_html( $caption ); ?></span>
	<?php endif; ?>
</div>
