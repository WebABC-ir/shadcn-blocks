<?php
/**
 * Progressive Infinite Scroll / Auto-Load Archives (IntersectionObserver, Zero jQuery).
 *
 * Loaded only when the `infinite-scroll` module is enabled.
 * Automatically activates on blog archives, home, search, and WooCommerce shop/product archives
 * that expose a standard next-page pagination link.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue lightweight IntersectionObserver infinite scroll script on paginated archive views.
 */
function shadcn_blocks_enqueue_infinite_scroll(): void {
	if ( is_admin() || is_singular() ) {
		return;
	}

	$is_wc_archive = function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
	if ( ! ( is_home() || is_archive() || is_search() || $is_wc_archive ) ) {
		return;
	}

	$js_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/js/infinite-scroll.js' ) ? '/build/js/infinite-scroll.js' : '/assets/js/infinite-scroll.js';
	wp_enqueue_script(
		'shadcn-blocks-infinite-scroll',
		SHADCN_BLOCKS_URI . $js_rel,
		array(),
		SHADCN_BLOCKS_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'shadcn-blocks-infinite-scroll',
		'shadcnInfiniteScroll',
		array(
			'loading' => __( 'Loading more...', 'shadcn-blocks' ),
			'done'    => __( 'You have reached the end.', 'shadcn-blocks' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'shadcn_blocks_enqueue_infinite_scroll', 30 );
