<?php
/**
 * Conditional Frontend Asset Registration, Editor Assets, and Cache Safelists.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return modular vanilla JS script handles map.
 *
 * @return array<string, string>
 */
function shadcn_blocks_get_script_handles(): array {
	return array(
		'shadcn-blocks-animate'        => '/assets/js/animate.js',
		'shadcn-blocks-scroller'       => '/assets/js/scroller.js',
		'shadcn-blocks-typed'          => '/assets/js/typed.js',
		'shadcn-blocks-lightbox'       => '/assets/js/lightbox.js',
		'shadcn-blocks-video-popup'    => '/assets/js/video-popup.js',
		'shadcn-blocks-slider'         => '/assets/js/slider.js',
		'shadcn-blocks-show-more'      => '/assets/js/show-more.js',
		'shadcn-blocks-toast'          => '/assets/js/toast.js',
		'shadcn-blocks-toc'            => '/assets/js/toc.js',
		'shadcn-blocks-command-search' => '/assets/js/command-search.js',
		'shadcn-blocks-countdown'      => '/assets/js/countdown.js',
		'shadcn-blocks-counter'        => '/assets/js/counter.js',
		'shadcn-blocks-copy-link'      => '/assets/js/copy-link.js',
		'shadcn-blocks-query-grid'     => '/assets/js/query-grid.js',
		'shadcn-blocks-form'           => '/assets/js/form.js',
		'shadcn-blocks-map'            => '/assets/js/map.js',
		'shadcn-blocks-alert-dialog'   => '/assets/js/alert-dialog.js',
		'shadcn-blocks-data-table'     => '/assets/js/data-table.js',
		'shadcn-blocks-toggle-group'   => '/assets/js/toggle-group.js',
		'shadcn-blocks-code-copy'      => '/assets/js/code-copy.js',
		'shadcn-blocks-popup'          => '/assets/js/popup.js',
		'shadcn-blocks-register-form'  => '/assets/js/register-form.js',
		'shadcn-blocks-tilt'           => '/assets/js/tilt.js',
		'shadcn-blocks-embed-lite'     => '/assets/js/embed-lite.js',
		'shadcn-blocks-before-after'   => '/assets/js/before-after.js',
		'shadcn-blocks-tabs'           => '/assets/js/tabs.js',
		'shadcn-blocks-pricing'        => '/assets/js/pricing.js',
		'shadcn-blocks-drawer'         => '/assets/js/drawer.js',
		'shadcn-blocks-wc-add-to-cart'   => '/assets/js/wc-add-to-cart.js',
		'shadcn-blocks-wc-mini-cart'     => '/assets/js/wc-mini-cart.js',
		'shadcn-blocks-hotspot'          => '/assets/js/hotspot.js',
		'shadcn-blocks-announcement-bar' => '/assets/js/announcement-bar.js',
		'shadcn-blocks-back-to-top'      => '/assets/js/back-to-top.js',
	);
}

/**
 * Map each frontend JS handle to the block(s) or module(s) that own it.
 * When all owners of a script are disabled, the script handle is never registered.
 *
 * @return array<string, array{blocks?: array<int, string>, modules?: array<int, string>}>
 */
function shadcn_blocks_get_script_owners(): array {
	return array(
		'shadcn-blocks-animate'        => array( 'modules' => array( 'scroll-animations' ) ),
		'shadcn-blocks-tilt'           => array( 'modules' => array( 'scroll-animations' ) ),
		'shadcn-blocks-scroller'       => array( 'blocks' => array( 'horizontal-scroller' ) ),
		'shadcn-blocks-typed'          => array( 'blocks' => array( 'heading' ) ),
		'shadcn-blocks-lightbox'       => array( 'blocks' => array( 'gallery', 'advanced-image' ) ),
		'shadcn-blocks-video-popup'    => array( 'blocks' => array( 'video-popup' ) ),
		'shadcn-blocks-slider'         => array( 'blocks' => array( 'slider' ) ),
		'shadcn-blocks-show-more'      => array( 'blocks' => array( 'show-more' ) ),
		'shadcn-blocks-toast'          => array( 'blocks' => array( 'toast' ) ),
		'shadcn-blocks-toc'            => array( 'blocks' => array( 'table-of-contents' ) ),
		'shadcn-blocks-command-search' => array( 'blocks' => array( 'search' ) ),
		'shadcn-blocks-countdown'      => array( 'blocks' => array( 'countdown' ) ),
		'shadcn-blocks-counter'        => array( 'blocks' => array( 'counter' ) ),
		'shadcn-blocks-copy-link'      => array( 'blocks' => array( 'social-share' ) ),
		'shadcn-blocks-query-grid'     => array( 'blocks' => array( 'query-grid' ) ),
		'shadcn-blocks-form'           => array( 'blocks' => array( 'form' ) ),
		'shadcn-blocks-map'            => array( 'blocks' => array( 'map' ) ),
		'shadcn-blocks-alert-dialog'   => array( 'blocks' => array( 'alert-dialog' ) ),
		'shadcn-blocks-data-table'     => array( 'blocks' => array( 'data-table' ) ),
		'shadcn-blocks-toggle-group'   => array( 'blocks' => array( 'toggle-group' ) ),
		'shadcn-blocks-code-copy'      => array( 'blocks' => array( 'code-block' ) ),
		'shadcn-blocks-popup'          => array( 'blocks' => array( 'popup' ) ),
		'shadcn-blocks-register-form'  => array( 'blocks' => array( 'register-form' ) ),
		'shadcn-blocks-embed-lite'     => array( 'blocks' => array( 'embed-lite' ) ),
		'shadcn-blocks-before-after'   => array( 'blocks' => array( 'before-after' ) ),
		'shadcn-blocks-tabs'           => array( 'blocks' => array( 'tabs' ) ),
		'shadcn-blocks-pricing'        => array( 'blocks' => array( 'pricing-table' ) ),
		'shadcn-blocks-drawer'         => array( 'blocks' => array( 'drawer' ) ),
		'shadcn-blocks-wc-add-to-cart'   => array( 'blocks' => array( 'wc-product-grid' ), 'requires_wc' => true ),
		'shadcn-blocks-wc-mini-cart'     => array( 'blocks' => array( 'wc-mini-cart' ), 'requires_wc' => true ),
		'shadcn-blocks-hotspot'          => array( 'blocks' => array( 'hotspot' ) ),
		'shadcn-blocks-announcement-bar' => array( 'blocks' => array( 'announcement-bar' ) ),
		'shadcn-blocks-back-to-top'      => array( 'blocks' => array( 'back-to-top' ) ),
	);
}

/**
 * Check whether at least one owning block or module for a JS handle is enabled.
 *
 * @param string $handle Script handle.
 * @return bool
 */
function shadcn_blocks_is_script_needed( string $handle ): bool {
	$owners = shadcn_blocks_get_script_owners();
	if ( ! isset( $owners[ $handle ] ) ) {
		return true;
	}
	$spec = $owners[ $handle ];
	if ( ! empty( $spec['requires_wc'] ) && ( ! class_exists( 'WooCommerce' ) || ! shadcn_blocks_is_module_enabled( 'woocommerce' ) ) ) {
		return false;
	}
	if ( ! empty( $spec['blocks'] ) ) {
		foreach ( $spec['blocks'] as $slug ) {
			if ( shadcn_blocks_is_block_enabled( $slug ) ) {
				return true;
			}
		}
	}
	if ( ! empty( $spec['modules'] ) ) {
		foreach ( $spec['modules'] as $mod ) {
			if ( shadcn_blocks_is_module_enabled( $mod ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Resolve the base CSS stylesheet relative path (modular base.css with legacy fallback).
 * Memoized statically per request to avoid repeated filesystem stat() calls.
 *
 * @return string
 */
function shadcn_blocks_get_base_css_rel(): string {
	static $resolved = null;
	if ( null !== $resolved ) {
		return $resolved;
	}
	if ( file_exists( SHADCN_BLOCKS_DIR . '/build/css/base.css' ) ) {
		$resolved = '/build/css/base.css';
	} elseif ( file_exists( SHADCN_BLOCKS_DIR . '/assets/css/base.css' ) ) {
		$resolved = '/assets/css/base.css';
	} else {
		$resolved = file_exists( SHADCN_BLOCKS_DIR . '/build/css/blocks.css' ) ? '/build/css/blocks.css' : '/assets/css/blocks.css';
	}
	return $resolved;
}

/**
 * Register frontend styles (and optionally a specific subset of modular JS handles).
 * Called lazily when a block renders so pages without plugin blocks incur 0 disk stats and 0 KB.
 *
 * @param array<int, string>|null $only_scripts Optional list of script handles to register; null registers all enabled.
 */
function shadcn_blocks_register_assets( ?array $only_scripts = null ): void {
	static $styles_registered = false;
	static $has_build_js      = null;

	if ( ! $styles_registered ) {
		$styles_registered = true;
		$tokens_rel        = file_exists( SHADCN_BLOCKS_DIR . '/build/css/tokens.css' ) ? '/build/css/tokens.css' : '/assets/css/tokens.css';
		$base_rel          = shadcn_blocks_get_base_css_rel();

		wp_register_style(
			'shadcn-blocks-tokens',
			SHADCN_BLOCKS_URI . $tokens_rel,
			array(),
			SHADCN_BLOCKS_VERSION
		);
		wp_style_add_data( 'shadcn-blocks-tokens', 'path', SHADCN_BLOCKS_DIR . $tokens_rel );

		$css_deps = shadcn_blocks_is_theme_active() ? array() : array( 'shadcn-blocks-tokens' );

		wp_register_style(
			'shadcn-blocks-css',
			SHADCN_BLOCKS_URI . $base_rel,
			$css_deps,
			SHADCN_BLOCKS_VERSION
		);
		wp_style_add_data( 'shadcn-blocks-css', 'path', SHADCN_BLOCKS_DIR . $base_rel );

		if ( ! shadcn_blocks_is_theme_active() ) {
			$inline = shadcn_blocks_get_inline_tokens_css();
			if ( '' !== $inline ) {
				wp_add_inline_style( 'shadcn-blocks-tokens', $inline );
			}
		}
	}

	$handles = shadcn_blocks_get_script_handles();
	$targets = null === $only_scripts ? array_keys( $handles ) : $only_scripts;

	if ( empty( $targets ) ) {
		return;
	}

	if ( null === $has_build_js ) {
		$has_build_js = is_dir( SHADCN_BLOCKS_DIR . '/build/js' );
	}

	foreach ( $targets as $handle ) {
		if ( ! isset( $handles[ $handle ] ) || wp_script_is( $handle, 'registered' ) ) {
			continue;
		}
		if ( ! shadcn_blocks_is_script_needed( $handle ) ) {
			continue;
		}
		$rel_path  = $handles[ $handle ];
		$final_rel = $rel_path;
		if ( $has_build_js ) {
			$min_rel = str_replace( '/assets/js/', '/build/js/', $rel_path );
			if ( file_exists( SHADCN_BLOCKS_DIR . $min_rel ) ) {
				$final_rel = $min_rel;
			}
		}
		wp_register_script(
			$handle,
			SHADCN_BLOCKS_URI . $final_rel,
			array(),
			SHADCN_BLOCKS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}

/**
 * Enqueue plugin base CSS (and standalone tokens if needed) plus specific modular JS handles.
 * Per-block CSS is enqueued automatically by WordPress via each block.json's "style": "file:./style.css".
 */
function shadcn_blocks_enqueue_block_assets( string ...$scripts ): void {
	shadcn_blocks_register_assets( $scripts );

	if ( ! shadcn_blocks_is_theme_active() ) {
		wp_enqueue_style( 'shadcn-blocks-tokens' );
	}
	wp_enqueue_style( 'shadcn-blocks-css' );

	foreach ( $scripts as $handle ) {
		if ( '' !== $handle && wp_script_is( $handle, 'registered' ) ) {
			wp_enqueue_script( $handle );
		}
	}
}

/**
 * Expand WordPress's inline CSS budget to 32 KB when plugin styles are enqueued
 * so base.css (11.6 KB) + tokens.css (3.5 KB) + small per-block style.css chunks
 * inline cleanly instead of falling back to extra render-blocking <link> requests.
 *
 * @param int $limit Default byte limit (20000).
 * @return int
 */
function shadcn_blocks_styles_inline_size_limit( int $limit ): int {
	if ( wp_style_is( 'shadcn-blocks-css', 'enqueued' ) || wp_style_is( 'shadcn-blocks-wc-bridge', 'enqueued' ) ) {
		return max( $limit, 32768 );
	}
	return $limit;
}
add_filter( 'styles_inline_size_limit', 'shadcn_blocks_styles_inline_size_limit' );

/**
 * Queue a single LCP image <link rel="preload"> or third-party <link rel="preconnect">
 * for emission in wp_head (works on FSE block themes where blocks render before wp_head).
 *
 * @param array<string, mixed>|null $entry Preload/preconnect entry or null to flush.
 */
function shadcn_blocks_resource_hint_queue( ?array $entry = null ): void {
	static $lcp_preload = null;
	static $preconnects = array();
	static $hooked      = false;

	if ( is_array( $entry ) ) {
		$type = (string) ( $entry['type'] ?? '' );
		if ( 'lcp' === $type && null === $lcp_preload && ! empty( $entry['href'] ) ) {
			$lcp_preload = $entry;
		} elseif ( 'preconnect' === $type && ! empty( $entry['origin'] ) ) {
			$preconnects[ (string) $entry['origin'] ] = true;
		}

		if ( ! $hooked ) {
			$hooked = true;
			add_action(
				'wp_head',
				static function (): void {
					shadcn_blocks_resource_hint_queue( null );
				},
				2
			);
		}
		return;
	}

	foreach ( array_keys( $preconnects ) as $origin ) {
		echo '<link rel="preconnect" href="' . esc_url( $origin ) . '" crossorigin />' . "\n";
	}
	$preconnects = array();

	if ( is_array( $lcp_preload ) && ! empty( $lcp_preload['href'] ) ) {
		$attrs = 'rel="preload" as="image" href="' . esc_url( (string) $lcp_preload['href'] ) . '" fetchpriority="high"';
		if ( ! empty( $lcp_preload['srcset'] ) ) {
			$attrs .= ' imagesrcset="' . esc_attr( (string) $lcp_preload['srcset'] ) . '"';
		}
		if ( ! empty( $lcp_preload['sizes'] ) ) {
			$attrs .= ' imagesizes="' . esc_attr( (string) $lcp_preload['sizes'] ) . '"';
		}
		echo '<link ' . $attrs . ' />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped per attribute above.
		$lcp_preload = false;
	}
}

/**
 * Queue a third-party origin for <link rel="preconnect"> on the current page.
 */
function shadcn_blocks_add_preconnect_origin( string $origin ): void {
	$origin = esc_url_raw( $origin );
	if ( '' !== $origin ) {
		shadcn_blocks_resource_hint_queue(
			array(
				'type'   => 'preconnect',
				'origin' => $origin,
			)
		);
	}
}

/**
 * Render a responsive, CLS-safe, LCP-aware <img> element.
 * Uses wp_get_attachment_image() for full srcset/sizes/width/height when an attachment ID exists.
 *
 * @param array{id?: int, url?: string, size?: string, alt?: string, class?: string, priority?: bool, sizes?: string} $args Image config.
 * @return string
 */
function shadcn_blocks_render_responsive_img( array $args ): string {
	$id            = absint( $args['id'] ?? 0 );
	$url           = (string) ( $args['url'] ?? '' );
	$size          = (string) ( $args['size'] ?? 'large' );
	$alt           = (string) ( $args['alt'] ?? '' );
	$class         = (string) ( $args['class'] ?? '' );
	$style         = (string) ( $args['style'] ?? '' );
	$width         = absint( $args['width'] ?? 0 );
	$height        = absint( $args['height'] ?? 0 );
	$priority      = ! empty( $args['priority'] );
	$fetchpriority = $priority ? 'high' : ( in_array( $args['fetchpriority'] ?? '', array( 'high', 'low' ), true ) ? (string) $args['fetchpriority'] : '' );

	$img_attrs = array(
		'alt'      => $alt,
		'loading'  => $priority ? 'eager' : 'lazy',
		'decoding' => $priority ? 'sync' : 'async',
	);
	if ( '' !== $class ) {
		$img_attrs['class'] = $class;
	}
	if ( '' !== $style ) {
		$img_attrs['style'] = $style;
	}
	if ( '' !== $fetchpriority ) {
		$img_attrs['fetchpriority'] = $fetchpriority;
	}
	if ( ! empty( $args['sizes'] ) ) {
		$img_attrs['sizes'] = (string) $args['sizes'];
	}

	if ( $id > 0 ) {
		if ( $priority ) {
			$src    = wp_get_attachment_image_url( $id, $size );
			$srcset = wp_get_attachment_image_srcset( $id, $size );
			$sizes  = ! empty( $args['sizes'] ) ? (string) $args['sizes'] : (string) wp_get_attachment_image_sizes( $id, $size );
			if ( $src ) {
				shadcn_blocks_resource_hint_queue(
					array(
						'type'   => 'lcp',
						'href'   => $src,
						'srcset' => is_string( $srcset ) ? $srcset : '',
						'sizes'  => $sizes,
					)
				);
			}
		}
		$html = wp_get_attachment_image( $id, $size, false, $img_attrs );
		if ( '' !== $html ) {
			return $html;
		}
	}

	if ( '' === $url ) {
		return '';
	}

	if ( $priority ) {
		shadcn_blocks_resource_hint_queue(
			array(
				'type' => 'lcp',
				'href' => $url,
			)
		);
	}

	$attr_str = '';
	if ( '' !== $class ) {
		$attr_str .= ' class="' . esc_attr( $class ) . '"';
	}
	$attr_str .= ' src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"';
	if ( $width > 0 ) {
		$attr_str .= ' width="' . $width . '"';
	}
	if ( $height > 0 ) {
		$attr_str .= ' height="' . $height . '"';
	}
	if ( '' !== $style ) {
		$attr_str .= ' style="' . esc_attr( $style ) . '"';
	}
	$attr_str .= ' loading="' . ( $priority ? 'eager' : 'lazy' ) . '"';
	$attr_str .= ' decoding="' . ( $priority ? 'sync' : 'async' ) . '"';
	if ( '' !== $fetchpriority ) {
		$attr_str .= ' fetchpriority="' . esc_attr( $fetchpriority ) . '"';
	}

	return '<img' . $attr_str . ' />';
}

/**
 * Register a WP 6.8+ Speculation Rules moderate prefetch rule for product/post cards
 * when wc-product-grid or query-grid is enabled (zero overhead on non-matching pages).
 *
 * @param mixed $speculation_rules WP_Speculation_Rules instance.
 */
function shadcn_blocks_register_speculation_rules( $speculation_rules ): void {
	if ( ! is_object( $speculation_rules ) || ! method_exists( $speculation_rules, 'add_rule' ) ) {
		return;
	}
	$selectors = array();
	if ( shadcn_blocks_is_block_enabled( 'wc-product-grid' ) && class_exists( 'WooCommerce' ) ) {
		$selectors[] = '.bcx-wc-card a';
	}
	if ( shadcn_blocks_is_block_enabled( 'query-grid' ) ) {
		$selectors[] = '.bcx-qcard a';
	}
	if ( empty( $selectors ) ) {
		return;
	}
	$speculation_rules->add_rule(
		'prefetch',
		'shadcn-blocks-card-prefetch',
		array(
			'source'    => 'document',
			'where'     => array(
				'selector_matches' => implode( ', ', $selectors ),
			),
			'eagerness' => 'moderate',
		)
	);
}
add_action( 'wp_load_speculation_rules', 'shadcn_blocks_register_speculation_rules' );

/**
 * Enqueue shared base CSS inside the WP 7.2 iframed block editor.
 * Individual enabled block styles are loaded automatically via each block.json's "style" field.
 */
function shadcn_blocks_enqueue_editor_iframe_assets(): void {
	if ( ! is_admin() ) {
		return;
	}

	$tokens_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/tokens.css' ) ? '/build/css/tokens.css' : '/assets/css/tokens.css';
	$editor_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/editor.css' ) ? '/build/css/editor.css' : '/assets/css/editor.css';
	$base_rel   = shadcn_blocks_get_base_css_rel();

	if ( ! shadcn_blocks_is_theme_active() ) {
		wp_enqueue_style( 'shadcn-blocks-editor-tokens', SHADCN_BLOCKS_URI . $tokens_rel, array(), SHADCN_BLOCKS_VERSION );
		$inline = shadcn_blocks_get_inline_tokens_css();
		if ( '' !== $inline ) {
			wp_add_inline_style( 'shadcn-blocks-editor-tokens', $inline );
		}
	}

	wp_enqueue_style( 'shadcn-blocks-editor-blocks', SHADCN_BLOCKS_URI . $base_rel, array(), SHADCN_BLOCKS_VERSION );
	wp_enqueue_style( 'shadcn-blocks-editor', SHADCN_BLOCKS_URI . $editor_rel, array( 'shadcn-blocks-editor-blocks' ), SHADCN_BLOCKS_VERSION );

	$settings = shadcn_blocks_get_settings();
	if ( ! empty( $settings['editor_canvas_width'] ) ) {
		wp_add_inline_style(
			'shadcn-blocks-editor',
			'.editor-styles-wrapper .is-root-container{max-inline-size:' . esc_attr( (string) $settings['editor_canvas_width'] ) . ';margin-inline:auto;}'
		);
	}
}
add_action( 'enqueue_block_assets', 'shadcn_blocks_enqueue_editor_iframe_assets' );

/**
 * Register the single consolidated Gutenberg editor blocks bundle (replaces 65 per-block editor requests).
 * Only registered in admin/editor contexts so public frontend incurs zero overhead.
 */
function shadcn_blocks_register_editor_bundle(): void {
	if ( ! is_admin() ) {
		return;
	}
	$bundle_js    = SHADCN_BLOCKS_DIR . '/build/editor/blocks.js';
	$bundle_asset = SHADCN_BLOCKS_DIR . '/build/editor/blocks.asset.php';
	if ( ! file_exists( $bundle_js ) ) {
		return;
	}
	$meta = file_exists( $bundle_asset ) ? require $bundle_asset : array(
		'dependencies' => array( 'react-jsx-runtime', 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n' ),
		'version'      => SHADCN_BLOCKS_VERSION,
	);
	wp_register_script(
		'shadcn-blocks-editor-bundle',
		SHADCN_BLOCKS_URI . '/build/editor/blocks.js',
		(array) ( $meta['dependencies'] ?? array() ),
		(string) ( $meta['version'] ?? SHADCN_BLOCKS_VERSION ),
		true
	);
}
add_action( 'init', 'shadcn_blocks_register_editor_bundle', 5 );

/**
 * Enqueue global editor extensions bundle and localize plugin configuration.
 */
function shadcn_blocks_enqueue_block_editor_assets(): void {
	$ext_js    = SHADCN_BLOCKS_DIR . '/build/extensions/index.js';
	$ext_asset = SHADCN_BLOCKS_DIR . '/build/extensions/index.asset.php';

	if ( file_exists( $ext_js ) ) {
		$meta = file_exists( $ext_asset ) ? require $ext_asset : array(
			'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-hooks', 'wp-i18n' ),
			'version'      => SHADCN_BLOCKS_VERSION,
		);
		wp_enqueue_script(
			'shadcn-blocks-extensions',
			SHADCN_BLOCKS_URI . '/build/extensions/index.js',
			(array) ( $meta['dependencies'] ?? array() ),
			(string) ( $meta['version'] ?? SHADCN_BLOCKS_VERSION ),
			true
		);
	}

	$settings = shadcn_blocks_get_settings();
	$styles   = array();
	foreach ( shadcn_blocks_get_style_presets() as $slug => $meta ) {
		$styles[] = array(
			'value' => $slug,
			'label' => $meta['label'] . ' — ' . $meta['tagline'],
		);
	}

	wp_add_inline_script(
		'wp-blocks',
		'window.shadcnBlocksConfig = ' . wp_json_encode(
			array(
				'activeStyle'   => shadcn_blocks_get_active_style(),
				'styles'        => $styles,
				'modules'       => shadcn_blocks_get_modules(),
				'roleLocked'    => ! empty( $settings['role_lock_non_admins'] ) && ! current_user_can( 'manage_options' ),
				'isThemeActive' => shadcn_blocks_is_theme_active(),
				'enabledBlocks' => shadcn_blocks_get_enabled_blocks(),
				'wcReady'       => class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'woocommerce' ),
				'icons'         => array_keys( shadcn_blocks_get_icon_paths() ),
			)
		) . ';',
		'before'
	);

	// Expose the LCP priority ToggleControl in Gutenberg InspectorControls for hero media blocks.
	wp_add_inline_script(
		'shadcn-blocks-extensions',
		'(function(wp){if(!wp||!wp.hooks||!wp.compose||!wp.element||!wp.blockEditor||!wp.components)return;var targets=["shadcn-blocks/advanced-image","shadcn-blocks/split-content","shadcn-blocks/image-overlay"];var el=wp.element.createElement;wp.hooks.addFilter("editor.BlockEdit","shadcn-blocks/lcp-toggle",wp.compose.createHigherOrderComponent(function(BlockEdit){return function(props){if(targets.indexOf(props.name)===-1)return el(BlockEdit,props);return el(wp.element.Fragment,null,el(BlockEdit,props),el(wp.blockEditor.InspectorControls,null,el(wp.components.PanelBody,{title:"Performance (LCP)",initialOpen:false},el(wp.components.ToggleControl,{label:"Priority / Above-the-fold (LCP)",help:"Preloads image in <head> with fetchpriority=high and disables lazy loading.",checked:!!(props.attributes&&props.attributes.isLcp),onChange:function(v){props.setAttributes({isLcp:!!v});}}))));};},"withShadcnLcpToggle"));})(window.wp);',
		'after'
	);
}
add_action( 'enqueue_block_editor_assets', 'shadcn_blocks_enqueue_block_editor_assets' );

/**
 * LiteSpeed Cache & WP Rocket UCSS Safelist.
 *
 * @param array<int, string> $list Existing safelist selectors.
 * @return array<int, string>
 */
function shadcn_blocks_ucss_safelist( array $list ): array {
	$selectors = array(
		'[data-shadcn-style]',
		'[data-shadcn-style="vega"]',
		'[data-shadcn-style="nova"]',
		'[data-shadcn-style="maia"]',
		'[data-shadcn-style="lyra"]',
		'[data-shadcn-style="mira"]',
		'[data-shadcn-style="luma"]',
		'[data-shadcn-style="sera"]',
		'[data-shadcn-style="rhea"]',
		'.bcx-surface-card',
		'.bcx-surface-muted',
		'.bcx-surface-bordered',
		'.bcx-surface-glass',
		'.is-visible',
		'.is-open',
		'.is-inview',
		'.is-active',
	);
	if ( shadcn_blocks_is_module_enabled( 'scroll-animations' ) ) {
		$selectors[] = '.bcx-animate';
	}
	if ( shadcn_blocks_is_block_enabled( 'toast' ) ) {
		$selectors[] = '.bcx-toast';
	}
	if ( shadcn_blocks_is_block_enabled( 'gallery' ) || shadcn_blocks_is_block_enabled( 'advanced-image' ) ) {
		$selectors[] = '.bcx-lightbox';
	}
	if ( shadcn_blocks_is_block_enabled( 'search' ) ) {
		$selectors[] = '.bcx-cmdk';
	}
	return array_values( array_unique( array_merge( $list, $selectors ) ) );
}
add_filter( 'litespeed_optm_ucss_whitelist', 'shadcn_blocks_ucss_safelist' );
add_filter( 'rocket_rucss_safelist', 'shadcn_blocks_ucss_safelist' );
