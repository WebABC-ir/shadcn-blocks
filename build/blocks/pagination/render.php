<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$align = in_array( $attributes['align'] ?? 'center', array( 'flex-start', 'center', 'flex-end' ), true ) ? $attributes['align'] : 'center';
$prev  = (string) ( $attributes['prevLabel'] ?? __( 'Previous', 'shadcn-blocks' ) );
$next  = (string) ( $attributes['nextLabel'] ?? __( 'Next', 'shadcn-blocks' ) );
$mid   = max( 1, min( 5, absint( $attributes['midSize'] ?? 2 ) ) );

$links = paginate_links(
	array(
		'type'      => 'array',
		'mid_size'  => $mid,
		'prev_text' => '<span class="bcx-rtl-flip" aria-hidden="true">&lsaquo;</span> ' . esc_html( $prev ),
		'next_text' => esc_html( $next ) . ' <span class="bcx-rtl-flip" aria-hidden="true">&rsaquo;</span>',
	)
);

if ( empty( $links ) || ! is_array( $links ) ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'aria-label' => __( 'Pagination', 'shadcn-blocks' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ul class="bcx-pagination" style="justify-content:<?php echo esc_attr( $align ); ?>;">
		<?php foreach ( $links as $item ) : ?>
			<?php
			$is_current = false !== strpos( $item, 'current' );
			$is_dots    = false !== strpos( $item, 'dots' );
			$cls        = $is_current ? 'bcx-btn bcx-btn--sm' : ( $is_dots ? 'bcx-btn bcx-btn--ghost bcx-btn--sm' : 'bcx-btn bcx-btn--outline bcx-btn--sm' );
			$styled     = preg_replace( '/class=(["\'])([^"\']*)\1/', 'class="' . esc_attr( $cls ) . ' $2"', $item, 1 ) ?? $item;
			?>
			<li><?php echo wp_kses_post( $styled ); ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
