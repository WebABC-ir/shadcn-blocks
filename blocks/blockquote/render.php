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
	<?php if ( '' !== $author || '' !== $role || ! empty( $attributes['enableShareX'] ) ) : ?>
		<footer class="bcx-quote__cite" style="justify-content:space-between;flex-wrap:wrap;">
			<div style="display:flex;align-items:center;gap:0.75rem;">
				<?php if ( '' !== $avatar ) : ?>
					<span class="bcx-avatar bcx-avatar--sm"><?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['avatarId'] ?? 0 ), 'url' => $avatar, 'size' => 'thumbnail', 'alt' => $author, 'width' => 36, 'height' => 36, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
				<div>
					<?php if ( '' !== $author ) : ?>
						<strong><?php echo esc_html( $author ); ?></strong>
					<?php endif; ?>
					<?php if ( '' !== $role ) : ?>
						<span style="color:var(--muted-foreground);margin-inline-start:0.375rem;"><?php echo esc_html( $role ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $attributes['enableShareX'] ) ) : ?>
				<?php
				$tweet_url = function_exists( 'shadcn_build_social_share_url' )
					? shadcn_build_social_share_url( 'x', get_permalink() ?: home_url( '/' ), wp_strip_all_tags( $quote ) )
					: 'https://twitter.com/intent/tweet?text=' . rawurlencode( wp_strip_all_tags( $quote ) ) . '&url=' . rawurlencode( get_permalink() ?: home_url( '/' ) );
				$x_icon = function_exists( 'shadcn_render_social_svg' )
					? shadcn_render_social_svg( 'x', 14 )
					: shadcn_blocks_get_svg_icon( 'twitter', array( 'size' => 14 ) );
				?>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $tweet_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo $x_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Post on X', 'shadcn-blocks' ); ?></span>
				</a>
			<?php endif; ?>
		</footer>
	<?php endif; ?>
</blockquote>
