<?php
/**
 * Custom Gutenberg Block Category & Conditional Registration.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Shadcn Blocks category in the Gutenberg inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_register_category( array $categories ): array {
	$entry = array(
		'slug'  => 'shadcn-blocks',
		'title' => __( 'Shadcn Blocks', 'shadcn-blocks' ),
	);

	// Place right after the theme's 'shadcn' category if active, otherwise at index 0.
	$insert_idx = 0;
	foreach ( $categories as $idx => $cat ) {
		if ( isset( $cat['slug'] ) && 'shadcn' === $cat['slug'] ) {
			$insert_idx = (int) $idx + 1;
			break;
		}
	}

	array_splice( $categories, $insert_idx, 0, array( $entry ) );
	return $categories;
}
add_filter( 'block_categories_all', 'shadcn_blocks_register_category', 20 );

/**
 * Register all enabled blocks from build/blocks/ (with fallback to blocks/).
 */
function shadcn_blocks_register_blocks(): void {
	$base_dir = is_dir( SHADCN_BLOCKS_DIR . '/build/blocks' )
		? SHADCN_BLOCKS_DIR . '/build/blocks'
		: SHADCN_BLOCKS_DIR . '/blocks';

	$dirs = glob( $base_dir . '/*', GLOB_ONLYDIR );
	if ( ! is_array( $dirs ) ) {
		return;
	}

	$enabled = shadcn_blocks_get_enabled_blocks();

	foreach ( $dirs as $block_dir ) {
		$slug = basename( $block_dir );
		if ( isset( $enabled[ $slug ] ) && ! $enabled[ $slug ] ) {
			continue;
		}
		if ( file_exists( $block_dir . '/block.json' ) ) {
			register_block_type_from_metadata( $block_dir );
		}
	}
}
add_action( 'init', 'shadcn_blocks_register_blocks' );
