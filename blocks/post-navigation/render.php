<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$prev_label   = (string) ( $attributes['prevLabel'] ?? __( 'Previous Article', 'shadcn-blocks' ) );
$next_label   = (string) ( $attributes['nextLabel'] ?? __( 'Next Article', 'shadcn-blocks' ) );
$show_thumb   = ! empty( $attributes['showThumb'] );
$in_same_term = ! empty( $attributes['inSameTerm'] );

$prev_post = get_previous_post( $in_same_term );
$next_post = get_next_post( $in_same_term );

if ( ! ( $prev_post instanceof WP_Post ) && ! ( $next_post instanceof WP_Post ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'      => 'bcx-pnav',
		'aria-label' => __( 'Post navigation', 'shadcn-blocks' ),
	)
);
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div>
		<?php if ( $prev_post instanceof WP_Post ) :
			$thumb_id = $show_thumb ? (int) get_post_thumbnail_id( $prev_post->ID ) : 0;
			?>
			<a class="bcx-pnav__card bcx-pnav__card--prev" href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" rel="prev">
				<?php if ( $thumb_id > 0 ) : echo shadcn_blocks_render_responsive_img( array( 'id' => $thumb_id, 'size' => 'thumbnail', 'alt' => get_the_title( $prev_post ), 'class' => 'bcx-pnav__thumb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endif; ?>
				<div>
					<span class="bcx-pnav__eyebrow"><?php echo shadcn_blocks_render_icon( 'arrow-left', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $prev_label ); ?></span></span>
					<span class="bcx-pnav__title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
				</div>
			</a>
		<?php endif; ?>
	</div>
	<div>
		<?php if ( $next_post instanceof WP_Post ) :
			$thumb_id = $show_thumb ? (int) get_post_thumbnail_id( $next_post->ID ) : 0;
			?>
			<a class="bcx-pnav__card bcx-pnav__card--next" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" rel="next">
				<div>
					<span class="bcx-pnav__eyebrow"><span><?php echo esc_html( $next_label ); ?></span><?php echo shadcn_blocks_render_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="bcx-pnav__title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
				</div>
				<?php if ( $thumb_id > 0 ) : echo shadcn_blocks_render_responsive_img( array( 'id' => $thumb_id, 'size' => 'thumbnail', 'alt' => get_the_title( $next_post ), 'class' => 'bcx-pnav__thumb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endif; ?>
			</a>
		<?php endif; ?>
	</div>
</nav>
