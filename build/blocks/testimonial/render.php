<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$items    = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$scroller = 'scroller' === ( $attributes['layout'] ?? 'grid' );
$cols     = max( 1, min( 3, absint( $attributes['columns'] ?? 2 ) ) );
$cls      = $scroller ? 'bcx-scroller' : 'bcx-row';
$style    = $scroller
	? '--bcx-scroller-item-w:20rem;'
	: sprintf( '--bcx-cols-desktop:repeat(%d, minmax(0, 1fr));--bcx-cols-tablet:repeat(%d, minmax(0, 1fr));--bcx-cols-mobile:1fr;', $cols, min( 2, $cols ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $cls, 'style' => $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $item ) : ?>
		<?php
		$author     = (string) ( $item['author'] ?? '' );
		$avatar_url = (string) ( $item['avatarUrl'] ?? '' );
		$parts      = preg_split( '/\s+/', trim( $author ) ) ?: array();
		$init       = strtoupper( substr( (string) ( $parts[0] ?? 'A' ), 0, 1 ) . substr( (string) ( $parts[1] ?? '' ), 0, 1 ) );
		$stars      = max( 1, min( 5, absint( $item['rating'] ?? 5 ) ) );
		?>
		<article class="bcx-card bcx-card--hover bcx-card__inner" style="gap:0.875rem;">
			<div style="display:flex;gap:0.2rem;color:var(--warning);" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'shadcn-blocks' ), $stars ) ); ?>">
				<?php for ( $i = 0; $i < $stars; $i++ ) : ?>
					<?php echo shadcn_blocks_get_svg_icon( 'star', array( 'size' => 15, 'filled' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endfor; ?>
			</div>
			<p style="margin:0;font-size:0.9375rem;line-height:1.65;"><?php echo esc_html( (string) ( $item['quote'] ?? '' ) ); ?></p>
			<div style="margin-block-start:auto;display:flex;align-items:center;gap:0.625rem;">
				<span class="bcx-avatar bcx-avatar--sm" aria-hidden="true">
					<?php if ( '' !== $avatar_url ) : ?>
						<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['avatarId'] ?? 0 ), 'url' => $avatar_url, 'size' => 'thumbnail', 'alt' => $author, 'width' => 48, 'height' => 48, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<?php echo esc_html( $init ); ?>
					<?php endif; ?>
				</span>
				<div style="font-size:0.8125rem;">
					<strong style="display:block;"><?php echo esc_html( $author ); ?></strong>
					<?php if ( ! empty( $item['role'] ) ) : ?>
						<span style="color:var(--muted-foreground);"><?php echo esc_html( (string) $item['role'] ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</div>
