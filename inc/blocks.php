<?php
/**
 * Custom Gutenberg Block Category & Conditional Registration.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map a block catalog category slug to its dedicated Gutenberg inserter category slug.
 *
 * @param string $catalog_cat Catalog category from shadcn_blocks_get_block_catalog().
 * @return string
 */
function shadcn_blocks_map_inserter_category( string $catalog_cat ): string {
	$map = array(
		'layout'      => 'shadcn-layout',
		'typography'  => 'shadcn-layout',
		'interactive' => 'shadcn-interactive',
		'navigation'  => 'shadcn-interactive',
		'forms'       => 'shadcn-forms',
		'woocommerce' => 'shadcn-ecommerce',
		'marketing'   => 'shadcn-marketing',
		'media'       => 'shadcn-marketing',
		'dynamic'     => 'shadcn-data',
		'utility'     => 'shadcn-data',
	);
	return $map[ $catalog_cat ] ?? 'shadcn-blocks';
}

/**
 * Register modular, domain-separated Shadcn Blocks categories in the Gutenberg inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_register_category( array $categories ): array {
	$entries = array(
		array(
			'slug'  => 'shadcn-layout',
			'title' => __( 'Shadcn: Layout & Typography', 'shadcn-blocks' ),
		),
		array(
			'slug'  => 'shadcn-interactive',
			'title' => __( 'Shadcn: Interactive & Navigation', 'shadcn-blocks' ),
		),
		array(
			'slug'  => 'shadcn-forms',
			'title' => __( 'Shadcn: Forms & Inputs', 'shadcn-blocks' ),
		),
		array(
			'slug'  => 'shadcn-marketing',
			'title' => __( 'Shadcn: Marketing & Media', 'shadcn-blocks' ),
		),
		array(
			'slug'  => 'shadcn-data',
			'title' => __( 'Shadcn: Data & Utility', 'shadcn-blocks' ),
		),
	);

	if ( class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'woocommerce' ) ) {
		$entries[] = array(
			'slug'  => 'shadcn-ecommerce',
			'title' => __( 'Shadcn: E-Commerce', 'shadcn-blocks' ),
		);
	}

	// Keep legacy slug registered as fallback for third-party or custom blocks.
	$entries[] = array(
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

	array_splice( $categories, $insert_idx, 0, $entries );
	return $categories;
}
add_filter( 'block_categories_all', 'shadcn_blocks_register_category', 20 );

/**
 * Assign each Shadcn block to its domain-separated Gutenberg inserter category
 * using the canonical block catalog as the single source of truth.
 *
 * @param array<string, mixed> $metadata Block metadata loaded from block.json.
 * @return array<string, mixed>
 */
function shadcn_blocks_route_block_category( array $metadata ): array {
	$name = (string) ( $metadata['name'] ?? '' );
	if ( 0 !== strpos( $name, 'shadcn-blocks/' ) ) {
		return $metadata;
	}
	static $catalog = null;
	if ( null === $catalog ) {
		$catalog = shadcn_blocks_get_block_catalog();
	}
	$slug = substr( $name, strlen( 'shadcn-blocks/' ) );
	if ( isset( $catalog[ $slug ]['category'] ) ) {
		$metadata['category'] = shadcn_blocks_map_inserter_category( (string) $catalog[ $slug ]['category'] );
	}
	return $metadata;
}
add_filter( 'block_type_metadata', 'shadcn_blocks_route_block_category' );

/**
 * Register all enabled blocks from build/blocks/ (with fallback to blocks/).
 * Uses WordPress 6.7–7.2 block metadata collection manifest when available
 * to eliminate per-request block.json disk reads and JSON parses.
 */
function shadcn_blocks_register_blocks(): void {
	$base_dir = is_dir( SHADCN_BLOCKS_DIR . '/build/blocks' )
		? SHADCN_BLOCKS_DIR . '/build/blocks'
		: SHADCN_BLOCKS_DIR . '/blocks';

	$enabled       = shadcn_blocks_get_enabled_blocks();
	$wc_ready      = class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'woocommerce' );
	$manifest_path = $base_dir . '/blocks-manifest.php';

	if ( is_readable( $manifest_path ) ) {
		if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
			wp_register_block_metadata_collection( $base_dir, $manifest_path );
		}

		$manifest = require $manifest_path;
		if ( is_array( $manifest ) ) {
			foreach ( array_keys( $manifest ) as $slug ) {
				if ( ! $wc_ready && 0 === strpos( (string) $slug, 'wc-' ) ) {
					continue;
				}
				if ( isset( $enabled[ $slug ] ) && ! $enabled[ $slug ] ) {
					continue;
				}
				register_block_type_from_metadata( $base_dir . '/' . $slug );
			}
			return;
		}
	}

	// Fallback without manifest: iterate enabled blocks directly so disabled blocks never touch disk.
	foreach ( $enabled as $slug => $is_enabled ) {
		if ( ! $is_enabled || ( ! $wc_ready && 0 === strpos( (string) $slug, 'wc-' ) ) ) {
			continue;
		}
		$block_dir = $base_dir . '/' . $slug;
		if ( file_exists( $block_dir . '/block.json' ) ) {
			register_block_type_from_metadata( $block_dir );
		}
	}
}
add_action( 'init', 'shadcn_blocks_register_blocks' );

/**
 * Internal CPT slugs that must stay out of XML sitemaps.
 *
 * @return array<int, string>
 */
function shadcn_blocks_internal_sitemap_cpts(): array {
	return array( 'shadcn_conversion', 'shadcn_size_chart', 'shadcn_product_tab', 'shadcn_form_entry' );
}

/**
 * Exclude internal Shadcn Blocks CPTs from core XML sitemaps.
 *
 * @param array<string, WP_Post_Type> $post_types Sitemap post types.
 * @return array<string, WP_Post_Type>
 */
function shadcn_blocks_exclude_internal_cpts_from_core_sitemaps( array $post_types ): array {
	foreach ( shadcn_blocks_internal_sitemap_cpts() as $cpt ) {
		unset( $post_types[ $cpt ] );
	}
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'shadcn_blocks_exclude_internal_cpts_from_core_sitemaps' );

/**
 * Exclude internal Shadcn Blocks CPTs from SEO plugin XML sitemaps.
 *
 * @param bool   $excluded  Whether excluded.
 * @param string $post_type Post type slug.
 * @return bool
 */
function shadcn_blocks_exclude_internal_cpts_from_plugin_sitemaps( bool $excluded, string $post_type ): bool {
	if ( in_array( $post_type, shadcn_blocks_internal_sitemap_cpts(), true ) ) {
		return true;
	}
	return $excluded;
}
add_filter( 'wpseo_sitemap_exclude_post_type', 'shadcn_blocks_exclude_internal_cpts_from_plugin_sitemaps', 10, 2 );
add_filter( 'rank_math/sitemap/exclude_post_type', 'shadcn_blocks_exclude_internal_cpts_from_plugin_sitemaps', 10, 2 );

/**
 * Exclude internal CPTs from SEOPress sitemap queries.
 *
 * @param array<string, mixed> $args Query args.
 * @param string               $post_type Post type slug.
 * @return array<string, mixed>
 */
function shadcn_blocks_exclude_internal_cpts_from_seopress_query( array $args, string $post_type = '' ): array {
	$type = '' !== $post_type ? $post_type : (string) ( $args['post_type'] ?? '' );
	if ( in_array( $type, shadcn_blocks_internal_sitemap_cpts(), true ) ) {
		$args['post__in'] = array( 0 );
	}
	return $args;
}
add_filter( 'seopress_sitemaps_single_query', 'shadcn_blocks_exclude_internal_cpts_from_seopress_query', 10, 2 );

// Ensure WordPress loads each block's style.css only when that block actually renders on the page.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * Inject deterministic, unique anchor IDs into H2-H4 headings on singular posts for Table of Contents links.
 */
function shadcn_blocks_inject_heading_anchors( string $content ): string {
	if ( ! is_singular() || false === stripos( $content, '<h' ) ) {
		return $content;
	}
	if ( ! has_block( 'shadcn-blocks/table-of-contents' ) && ! apply_filters( 'shadcn_blocks_force_heading_anchors', false ) ) {
		return $content;
	}

	$used_ids = array();

	return preg_replace_callback(
		'/<h([2-4])([^>]*)>(.*?)<\/h\1>/is',
		static function ( array $m ) use ( &$used_ids ): string {
			if ( preg_match( '/\bid\s*=/i', $m[2] ) ) {
				return $m[0];
			}
			$base = sanitize_title( wp_strip_all_tags( $m[3] ) );
			if ( '' === $base ) {
				return $m[0];
			}
			$id = $base;
			if ( isset( $used_ids[ $base ] ) ) {
				++$used_ids[ $base ];
				$id = $base . '-' . $used_ids[ $base ];
			} else {
				$used_ids[ $base ] = 1;
			}
			return '<h' . $m[1] . ' id="' . esc_attr( $id ) . '"' . $m[2] . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	) ?? $content;
}
if ( shadcn_blocks_is_block_enabled( 'table-of-contents' ) ) {
	add_filter( 'the_content', 'shadcn_blocks_inject_heading_anchors', 12 );
}
