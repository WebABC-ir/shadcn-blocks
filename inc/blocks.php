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

/**
 * Inject deterministic anchor IDs into H2-H4 headings on singular posts for Table of Contents links.
 */
function shadcn_blocks_inject_heading_anchors( string $content ): string {
	if ( ! is_singular() || false === stripos( $content, '<h' ) ) {
		return $content;
	}

	return preg_replace_callback(
		'/<h([2-4])([^>]*)>(.*?)<\/h\1>/is',
		static function ( array $m ): string {
			if ( preg_match( '/\bid\s*=/i', $m[2] ) ) {
				return $m[0];
			}
			$id = sanitize_title( wp_strip_all_tags( $m[3] ) );
			if ( '' === $id ) {
				return $m[0];
			}
			return '<h' . $m[1] . ' id="' . esc_attr( $id ) . '"' . $m[2] . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	) ?? $content;
}
add_filter( 'the_content', 'shadcn_blocks_inject_heading_anchors', 12 );
