<?php
/**
 * Shadcn Pagination block render callback.
 * Matches shadcn/ui Pagination anatomy: ghost inactive links, outline active page,
 * inline SVG chevron prev/next, and PaginationEllipsis.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$align   = in_array( $attributes['align'] ?? 'center', array( 'flex-start', 'center', 'flex-end', 'start', 'end' ), true ) ? (string) $attributes['align'] : 'center';
$align   = 'start' === $align ? 'flex-start' : ( 'end' === $align ? 'flex-end' : $align );
$prev    = (string) ( $attributes['prevLabel'] ?? __( 'Previous', 'shadcn-blocks' ) );
$next    = (string) ( $attributes['nextLabel'] ?? __( 'Next', 'shadcn-blocks' ) );
$mid     = max( 1, min( 5, absint( $attributes['midSize'] ?? 2 ) ) );
$compact = ! empty( $attributes['compact'] );

$prev_svg = '<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>';
$next_svg = '<svg class="bcx-rtl-flip" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>';

$links = paginate_links(
	array(
		'type'      => 'array',
		'mid_size'  => $mid,
		'prev_text' => $prev_svg . '<span class="bcx-pagination__label">' . esc_html( $prev ) . '</span>',
		'next_text' => '<span class="bcx-pagination__label">' . esc_html( $next ) . '</span>' . $next_svg,
	)
);

if ( empty( $links ) || ! is_array( $links ) ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-pagination-nav' . ( $compact ? ' bcx-pagination-nav--compact' : '' ), 'aria-label' => __( 'Pagination', 'shadcn-blocks' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ul class="bcx-pagination" style="justify-content:<?php echo esc_attr( $align ); ?>;">
		<?php foreach ( $links as $item ) : ?>
			<?php
			$is_current = false !== strpos( $item, 'current' );
			$is_dots    = false !== strpos( $item, 'dots' );
			$is_nav     = false !== strpos( $item, 'prev' ) || false !== strpos( $item, 'next' );
			if ( $is_current ) {
				$cls = 'bcx-pagination__link bcx-pagination__link--active';
			} elseif ( $is_dots ) {
				$cls = 'bcx-pagination__ellipsis';
			} elseif ( $is_nav ) {
				$cls = 'bcx-pagination__link bcx-pagination__link--nav';
			} else {
				$cls = 'bcx-pagination__link';
			}
			$styled = preg_replace( '/class=(["\'])([^"\']*)\1/', 'class="' . esc_attr( $cls ) . ' $2"', $item, 1 ) ?? $item;
			?>
			<li><?php echo $styled; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core paginate_links() HTML with escaped labels/SVGs. ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
