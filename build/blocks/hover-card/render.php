<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$trig   = (string) ( $attributes['triggerLabel'] ?? '@shadcn' );
$url    = (string) ( $attributes['triggerUrl'] ?? '#' );
$title  = (string) ( $attributes['title'] ?? '' );
$badge  = (string) ( $attributes['badge'] ?? '' );
$desc   = (string) ( $attributes['description'] ?? '' );
$meta   = (string) ( $attributes['footerMeta'] ?? '' );
$avatar = (string) ( $attributes['avatarUrl'] ?? '' );
$align  = 'end' === ( $attributes['align'] ?? 'start' ) ? 'end' : 'start';
$init   = strtoupper( substr( wp_strip_all_tags( $title ?: 'S' ), 0, 2 ) );
?>
<span <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-hover-card-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<a href="<?php echo esc_url( $url ); ?>" class="bcx-btn bcx-btn--outline bcx-btn--sm"><?php echo esc_html( $trig ); ?></a>
	<span class="bcx-hover-card bcx-hover-card--<?php echo esc_attr( $align ); ?>">
		<span style="display:flex;align-items:center;gap:0.75rem;margin-block-end:0.5rem;">
			<span class="bcx-avatar bcx-avatar--sm">
				<?php if ( '' !== $avatar ) : ?>
					<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['avatarId'] ?? 0 ), 'url' => $avatar, 'size' => 'thumbnail', 'alt' => $title, 'width' => 32, 'height' => 32, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<?php echo esc_html( $init ); ?>
				<?php endif; ?>
			</span>
			<span>
				<strong style="display:block;font-size:0.9375rem;"><?php echo esc_html( $title ); ?></strong>
				<?php if ( '' !== $badge ) : ?>
					<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</span>
		</span>
		<?php if ( '' !== $desc ) : ?>
			<span style="display:block;font-size:0.8125rem;color:var(--muted-foreground);line-height:1.55;"><?php echo esc_html( $desc ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $meta ) : ?>
			<span style="display:block;margin-block-start:0.625rem;font-size:0.75rem;color:var(--muted-foreground);"><?php echo esc_html( $meta ); ?></span>
		<?php endif; ?>
	</span>
</span>
