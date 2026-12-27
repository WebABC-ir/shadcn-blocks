<?php
defined( 'ABSPATH' ) || exit;

$scrollspy = ! empty( $attributes['scrollspy'] );
if ( $scrollspy ) {
	shadcn_blocks_enqueue_web_component( 'toc' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$title     = (string) ( $attributes['title'] ?? __( 'On This Page', 'shadcn-blocks' ) );
$max_depth = max( 2, min( 4, absint( $attributes['maxDepth'] ?? 3 ) ) );
$open      = ! empty( $attributes['defaultOpen'] );

$post = get_post();
$raw  = $post instanceof WP_Post ? $post->post_content : '';
$headings = array();

if ( '' !== $raw && preg_match_all( '/<h([2-4])([^>]*)>(.*?)<\/h\1>/is', $raw, $matches, PREG_SET_ORDER ) ) {
	$used_ids = array();
	foreach ( $matches as $m ) {
		$lvl = (int) $m[1];
		if ( $lvl > $max_depth ) {
			continue;
		}
		$label = trim( wp_strip_all_tags( $m[3] ) );
		if ( '' === $label ) {
			continue;
		}
		if ( preg_match( '/\bid=["\']([^"\']+)["\']/i', $m[2], $id_m ) ) {
			$id = sanitize_title( $id_m[1] );
			if ( '' !== $id && ! isset( $used_ids[ $id ] ) ) {
				$used_ids[ $id ] = 1;
			}
		} else {
			$base = sanitize_title( $label );
			if ( '' === $base ) {
				continue;
			}
			$id = $base;
			if ( isset( $used_ids[ $base ] ) ) {
				++$used_ids[ $base ];
				$id = $base . '-' . $used_ids[ $base ];
			} else {
				$used_ids[ $base ] = 1;
			}
		}
		$headings[] = array(
			'level' => $lvl,
			'id'    => $id,
			'label' => $label,
		);
	}
}

if ( empty( $headings ) ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card__inner', 'aria-label' => $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<details<?php echo $open ? ' open' : ''; ?>>
		<summary style="cursor:pointer;font-weight:600;font-size:0.9375rem;"><?php echo esc_html( $title ); ?></summary>
		<?php if ( $scrollspy ) : ?>
			<sc-toc>
		<?php endif; ?>
		<ul class="bcx-toc__list">
			<?php foreach ( $headings as $h ) : ?>
				<li class="bcx-toc__item--h<?php echo esc_attr( (string) $h['level'] ); ?>">
					<a class="bcx-toc__link" href="#<?php echo esc_attr( $h['id'] ); ?>"><?php echo esc_html( $h['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $scrollspy ) : ?>
			</sc-toc>
		<?php endif; ?>
	</details>
</nav>
