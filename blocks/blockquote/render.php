<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$variant = in_array( $attributes['variant'] ?? 'border', array( 'border', 'card', 'centered' ), true ) ? $attributes['variant'] : 'border';
$cls     = 'bcx-quote' . ( 'border' !== $variant ? ' bcx-quote--' . $variant : '' );
$quote   = (string) ( $attributes['quote'] ?? '' );
$author  = (string) ( $attributes['author'] ?? '' );
$role    = (string) ( $attributes['role'] ?? '' );
$avatar  = (string) ( $attributes['avatarUrl'] ?? '' );
?>
<blockquote <?php echo get_block_wrapper_attributes( array( 'class' => $cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<p class="bcx-quote__text"><?php echo wp_kses_post( $quote ); ?></p>
	<?php if ( '' !== $author || '' !== $role ) : ?>
		<footer class="bcx-quote__cite">
			<?php if ( '' !== $avatar ) : ?>
				<span class="bcx-avatar bcx-avatar--sm"><img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $author ); ?>" loading="lazy" decoding="async" /></span>
			<?php endif; ?>
			<div>
				<?php if ( '' !== $author ) : ?>
					<strong><?php echo esc_html( $author ); ?></strong>
				<?php endif; ?>
				<?php if ( '' !== $role ) : ?>
					<span style="color:var(--muted-foreground);margin-inline-start:0.375rem;"><?php echo esc_html( $role ); ?></span>
				<?php endif; ?>
			</div>
		</footer>
	<?php endif; ?>
</blockquote>
