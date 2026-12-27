<?php
/**
 * Conditional Frontend Asset Registration, Editor Assets, and Cache Safelists.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical registry of modular vanilla JS frontend scripts and their owning blocks/modules.
 * Single source of truth for both script paths and modular conditional registration.
 *
 * @return array<string, array{path: string, blocks?: array<int, string>, modules?: array<int, string>, requires_wc?: bool}>
 */
function shadcn_blocks_get_scripts_registry(): array {
	return array(
		'shadcn-blocks-animate'          => array( 'path' => '/assets/js/animate.js', 'modules' => array( 'scroll-animations' ) ),
		'shadcn-blocks-tilt'             => array( 'path' => '/assets/js/tilt.js', 'modules' => array( 'scroll-animations' ) ),
		'shadcn-blocks-scroller'         => array( 'path' => '/assets/js/scroller.js', 'blocks' => array( 'horizontal-scroller' ) ),
		'shadcn-blocks-typed'            => array( 'path' => '/assets/js/typed.js', 'blocks' => array( 'heading' ) ),
		'shadcn-blocks-lightbox'         => array( 'path' => '/assets/js/lightbox.js', 'blocks' => array( 'gallery', 'advanced-image' ) ),
		'shadcn-blocks-video-popup'      => array( 'path' => '/assets/js/video-popup.js', 'blocks' => array( 'video-popup' ) ),
		'shadcn-blocks-slider'           => array( 'path' => '/assets/js/slider.js', 'blocks' => array( 'slider' ) ),
		'shadcn-blocks-show-more'        => array( 'path' => '/assets/js/show-more.js', 'blocks' => array( 'show-more' ) ),
		'shadcn-blocks-toast'            => array( 'path' => '/assets/js/toast.js', 'blocks' => array( 'toast' ) ),
		'shadcn-blocks-toc'              => array( 'path' => '/assets/js/toc.js', 'blocks' => array( 'table-of-contents' ) ),
		'shadcn-blocks-command-search'   => array( 'path' => '/assets/js/command-search.js', 'blocks' => array( 'search' ) ),
		'shadcn-blocks-countdown'        => array( 'path' => '/assets/js/countdown.js', 'blocks' => array( 'countdown' ) ),
		'shadcn-blocks-counter'          => array( 'path' => '/assets/js/counter.js', 'blocks' => array( 'counter' ) ),
		'shadcn-blocks-copy-link'        => array( 'path' => '/assets/js/copy-link.js', 'blocks' => array( 'social-share' ) ),
		'shadcn-blocks-query-grid'       => array( 'path' => '/assets/js/query-grid.js', 'blocks' => array( 'query-grid' ) ),
		'shadcn-blocks-form'             => array( 'path' => '/assets/js/form.js', 'blocks' => array( 'form' ) ),
		'shadcn-blocks-map'              => array( 'path' => '/assets/js/map.js', 'blocks' => array( 'map' ) ),
		'shadcn-blocks-alert-dialog'     => array( 'path' => '/assets/js/alert-dialog.js', 'blocks' => array( 'alert-dialog' ) ),
		'shadcn-blocks-data-table'       => array( 'path' => '/assets/js/data-table.js', 'blocks' => array( 'data-table' ) ),
		'shadcn-blocks-toggle-group'     => array( 'path' => '/assets/js/toggle-group.js', 'blocks' => array( 'toggle-group' ) ),
		'shadcn-blocks-code-copy'        => array( 'path' => '/assets/js/code-copy.js', 'blocks' => array( 'code-block', 'coupon-card' ) ),
		'shadcn-blocks-popup'            => array( 'path' => '/assets/js/popup.js', 'blocks' => array( 'popup' ) ),
		'shadcn-blocks-register-form'    => array( 'path' => '/assets/js/register-form.js', 'blocks' => array( 'register-form' ) ),
		'shadcn-blocks-embed-lite'       => array( 'path' => '/assets/js/embed-lite.js', 'blocks' => array( 'embed-lite' ) ),
		'shadcn-blocks-before-after'     => array( 'path' => '/assets/js/before-after.js', 'blocks' => array( 'before-after' ) ),
		'shadcn-blocks-tabs'             => array( 'path' => '/assets/js/tabs.js', 'blocks' => array( 'tabs' ) ),
		'shadcn-blocks-pricing'          => array( 'path' => '/assets/js/pricing.js', 'blocks' => array( 'pricing-table' ) ),
		'shadcn-blocks-drawer'           => array( 'path' => '/assets/js/drawer.js', 'blocks' => array( 'drawer' ) ),
		'shadcn-blocks-wc-add-to-cart'   => array( 'path' => '/assets/js/wc-add-to-cart.js', 'blocks' => array( 'wc-product-grid' ), 'requires_wc' => true ),
		'shadcn-blocks-wc-mini-cart'     => array( 'path' => '/assets/js/wc-mini-cart.js', 'blocks' => array( 'wc-mini-cart' ), 'requires_wc' => true ),
		'shadcn-blocks-hotspot'          => array( 'path' => '/assets/js/hotspot.js', 'blocks' => array( 'hotspot' ) ),
		'shadcn-blocks-announcement-bar' => array( 'path' => '/assets/js/announcement-bar.js', 'blocks' => array( 'announcement-bar' ) ),
		'shadcn-blocks-back-to-top'      => array( 'path' => '/assets/js/back-to-top.js', 'blocks' => array( 'back-to-top' ) ),
		'shadcn-blocks-content-toggle'   => array( 'path' => '/assets/js/content-toggle.js', 'blocks' => array( 'content-toggle' ) ),
		'shadcn-blocks-sidebar'          => array( 'path' => '/assets/js/sidebar.js', 'blocks' => array( 'sidebar' ) ),
		'shadcn-blocks-navigation-menu'  => array( 'path' => '/assets/js/navigation-menu.js', 'blocks' => array( 'navigation-menu' ) ),
		'shadcn-blocks-questionnaire'    => array( 'path' => '/assets/js/questionnaire.js', 'blocks' => array( 'questionnaire' ) ),
		'shadcn-blocks-calendar'         => array( 'path' => '/assets/js/calendar.js', 'blocks' => array( 'calendar' ) ),
		'shadcn-blocks-chart'            => array( 'path' => '/assets/js/chart.js', 'blocks' => array( 'chart' ) ),
		'shadcn-blocks-combobox'         => array( 'path' => '/assets/js/combobox.js', 'blocks' => array( 'combobox' ) ),
		'shadcn-blocks-date-picker'      => array( 'path' => '/assets/js/date-picker.js', 'blocks' => array( 'date-picker' ) ),
		'shadcn-blocks-range-slider'     => array( 'path' => '/assets/js/range-slider.js', 'blocks' => array( 'range-slider' ) ),
		'shadcn-blocks-popover'          => array( 'path' => '/assets/js/popover.js', 'blocks' => array( 'popover' ) ),
		'shadcn-blocks-wc-enhancements'  => array( 'path' => '/assets/js/wc-enhancements.js', 'blocks' => array( 'form' ), 'modules' => array( 'woocommerce' ) ),
	);
}

/**
 * Return modular vanilla JS script handles map (derived from registry).
 *
 * @return array<string, string>
 */
function shadcn_blocks_get_script_handles(): array {
	$handles = array();
	foreach ( shadcn_blocks_get_scripts_registry() as $handle => $spec ) {
		$handles[ $handle ] = $spec['path'];
	}
	return $handles;
}


/**
 * Detect major SEO plugins without depending on the theme.
 */
function shadcn_blocks_has_seo_plugin(): bool {
	if ( function_exists( 'shadcn_has_seo_plugin' ) ) {
		return shadcn_has_seo_plugin();
	}

	if ( defined( 'RANK_MATH_VERSION' )
		|| defined( 'WPSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
		|| defined( 'AIOSEO_VERSION' ) ) {
		return true;
	}

	if ( ! defined( 'WEBABC_VERSION' ) || ! class_exists( '\WebABC\Seo\Manager' ) || ! class_exists( '\WebABC\Modules' ) || ! \WebABC\Modules::enabled( 'seo_suite' ) ) {
		return false;
	}

	$opts = \WebABC\Seo\Manager::all();
	return empty( \WebABC\Seo\Manager::is_companion_mode() ) && ! empty( $opts['standalone_seo_enabled'] );
}

/**
 * Whether plugin content schema should print.
 * Yields when a dedicated SEO plugin is active, the content-schema module is off,
 * or the theme native SEO / schema toggles are off.
 */
function shadcn_blocks_should_output_content_schema(): bool {
	if ( function_exists( 'shadcn_blocks_is_module_enabled' ) && ! shadcn_blocks_is_module_enabled( 'content-schema' ) ) {
		return false;
	}
	if ( shadcn_blocks_has_seo_plugin() ) {
		return false;
	}
	if ( function_exists( 'shadcn_is_module_enabled' ) && ! shadcn_is_module_enabled( 'native-seo' ) ) {
		return false;
	}
	if ( function_exists( 'shadcn_get_theme_settings' ) ) {
		$settings = shadcn_get_theme_settings();
		if ( empty( $settings['allow_theme_schema'] ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Normalize an event date/time pair to ISO-8601 for JSON-LD.
 *
 * @param string $date Event date.
 * @param string $time Event time, including 12-hour labels such as 10:00 AM.
 * @return string
 */
function shadcn_blocks_event_schema_datetime( string $date, string $time = '' ): string {
	$date = trim( $date );
	$time = trim( $time );
	if ( '' === $date ) {
		return '';
	}

	$candidate = '' !== $time ? $date . ' ' . $time : $date;
	try {
		$dt = new DateTimeImmutable( $candidate, wp_timezone() );
	} catch ( Exception $e ) {
		$ts = strtotime( $candidate );
		if ( false === $ts ) {
			return '' !== $time ? $date . 'T' . $time : $date;
		}
		$dt = ( new DateTimeImmutable( '@' . $ts ) )->setTimezone( wp_timezone() );
	}

	return '' !== $time ? $dt->format( DATE_W3C ) : $dt->format( 'Y-m-d' );
}

/**
 * Render a safely encoded Schema.org JSON-LD <script> tag.
 *
 * @param array<string, mixed> $schema Structured data payload.
 * @return string
 */
function shadcn_blocks_render_json_ld( array $schema ): string {
	if ( ! shadcn_blocks_should_output_content_schema() ) {
		return '';
	}
	$json = wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG );
	if ( ! is_string( $json ) || '' === $json ) {
		return '';
	}
	return '<script type="application/ld+json">' . $json . '</script>';
}

/**
 * Check whether at least one owning block or module for a JS handle is enabled.
 *
 * @param string $handle Script handle.
 * @return bool
 */
function shadcn_blocks_is_script_needed( string $handle ): bool {
	$registry = shadcn_blocks_get_scripts_registry();
	if ( ! isset( $registry[ $handle ] ) ) {
		return true;
	}
	$spec = $registry[ $handle ];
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
 * Resolve the base CSS stylesheet relative path (memoized per request).
 *
 * @return string
 */
function shadcn_blocks_get_base_css_rel(): string {
	static $resolved = null;
	if ( null !== $resolved ) {
		return $resolved;
	}
	if ( shadcn_blocks_is_theme_active() && file_exists( SHADCN_BLOCKS_DIR . '/build/css/base-companion.css' ) ) {
		$resolved = '/build/css/base-companion.css';
		return $resolved;
	}
	$resolved = file_exists( SHADCN_BLOCKS_DIR . '/build/css/base.css' ) ? '/build/css/base.css' : '/assets/css/base.css';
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
 * Register self-hosted shadcn-web Light DOM Web Component ES modules and base UI SDK CSS.
 * Reuses theme-registered handles in Companion Mode so zero duplicate JS/CSS is ever loaded.
 */
function shadcn_blocks_register_web_components(): void {
	static $registered = false;
	if ( $registered ) {
		return;
	}
	$registered = true;

	if ( function_exists( 'shadcn_register_web_components' ) ) {
		shadcn_register_web_components();
	}

	$vendor_dir = SHADCN_BLOCKS_DIR . '/assets/vendor/shadcn-web';
	$vendor_uri = SHADCN_BLOCKS_URI . '/assets/vendor/shadcn-web';

	if ( ! wp_style_is( 'shadcn-web-core-css', 'registered' ) && file_exists( $vendor_dir . '/ui-sdk-web.min.css' ) ) {
		wp_register_style(
			'shadcn-web-core-css',
			$vendor_uri . '/ui-sdk-web.min.css',
			array(),
			SHADCN_BLOCKS_VERSION
		);
		wp_style_add_data( 'shadcn-web-core-css', 'path', $vendor_dir . '/ui-sdk-web.min.css' );
	}

	if ( ! function_exists( 'wp_register_script_module' ) ) {
		return;
	}

	$modules = array(
		'tabs',
		'popover',
		'drawer',
		'alert-dialog',
		'combobox',
		'toggle-group',
		'navigation-menu',
		'before-after',
		'announcement-bar',
		'show-more',
		'back-to-top',
		'copy-button',
		'countdown',
		'counter',
		'pricing-toggle',
		'toc',
		'lightbox',
		'agent',
	);

	foreach ( $modules as $slug ) {
		if ( file_exists( $vendor_dir . '/' . $slug . '.js' ) ) {
			wp_register_script_module(
				'shadcn-web-' . $slug,
				$vendor_uri . '/' . $slug . '.js',
				array(),
				SHADCN_BLOCKS_VERSION
			);
		}
	}
}

/**
 * Enqueue plugin base CSS plus one or more self-hosted shadcn-web Light DOM Web Component ES modules.
 *
 * @param string ...$slugs Module slugs (e.g. 'tabs', 'popover', 'drawer', 'alert-dialog', 'announcement-bar', 'show-more', 'back-to-top').
 */
function shadcn_blocks_enqueue_web_component( string ...$slugs ): void {
	shadcn_blocks_enqueue_block_assets();
	shadcn_blocks_register_web_components();

	if ( wp_style_is( 'shadcn-web-core-css', 'registered' ) ) {
		wp_enqueue_style( 'shadcn-web-core-css' );
	}

	if ( ! function_exists( 'wp_enqueue_script_module' ) ) {
		return;
	}

	foreach ( $slugs as $slug ) {
		$slug = sanitize_key( $slug );
		if ( '' !== $slug ) {
			wp_enqueue_script_module( 'shadcn-web-' . $slug );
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
		return max( $limit, shadcn_blocks_is_theme_active() ? 81920 : 32768 );
	}
	return $limit;
}
add_filter( 'styles_inline_size_limit', 'shadcn_blocks_styles_inline_size_limit' );

/**
 * In Companion Mode, merge deduplicated plugin base CSS directly into the theme's
 * shadcn-app style handle so WordPress emits a single combined inline <style> block
 * instead of separate theme + plugin style elements or extra <link> requests.
 */
function shadcn_blocks_merge_companion_css(): void {
	if ( is_admin() || ! shadcn_blocks_is_theme_active() ) {
		return;
	}
	if ( ! wp_style_is( 'shadcn-app', 'enqueued' ) || ! wp_style_is( 'shadcn-blocks-css', 'enqueued' ) ) {
		return;
	}
	$base_path = SHADCN_BLOCKS_DIR . shadcn_blocks_get_base_css_rel();
	if ( ! file_exists( $base_path ) ) {
		return;
	}
	static $merged = false;
	if ( $merged ) {
		return;
	}
	$css = file_get_contents( $base_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( is_string( $css ) && '' !== $css ) {
		wp_add_inline_style( 'shadcn-app', $css );
		wp_dequeue_style( 'shadcn-blocks-css' );
		$merged = true;
	}
}
add_action( 'wp_print_styles', 'shadcn_blocks_merge_companion_css', 1 );

/**
 * Map a local stylesheet/script URL to an absolute filesystem path within the active
 * Shadcn plugin or theme directory (returns empty string for external or non-matching URLs).
 *
 * @param string $src Asset URL.
 * @return string
 */
function shadcn_blocks_resolve_local_asset_path( string $src ): string {
	if ( '' === $src ) {
		return '';
	}
	$clean = strtok( $src, '?' );
	if ( ! is_string( $clean ) ) {
		return '';
	}
	if ( 0 === strpos( $clean, SHADCN_BLOCKS_URI ) ) {
		$path = SHADCN_BLOCKS_DIR . substr( $clean, strlen( SHADCN_BLOCKS_URI ) );
		return is_file( $path ) ? $path : '';
	}
	if ( defined( 'SHADCN_URI' ) && defined( 'SHADCN_DIR' ) && 0 === strpos( $clean, SHADCN_URI ) ) {
		$path = SHADCN_DIR . substr( $clean, strlen( SHADCN_URI ) );
		return is_file( $path ) ? $path : '';
	}
	return '';
}

/**
 * In Companion Mode, merge 2+ queued local deferred Shadcn theme/plugin footer scripts
 * into a single cached bundle under wp-content/uploads/shadcn-cache/ to minimize HTTP requests.
 * Preserves any wp_localize_script / before-inline data right before the bundle and skips
 * scripts with `after` inline payloads so execution order never changes.
 */
function shadcn_blocks_merge_companion_scripts(): void {
	if ( is_admin() || ! shadcn_blocks_is_theme_active() || ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		return;
	}
	global $wp_scripts;
	if ( ! ( $wp_scripts instanceof WP_Scripts ) || empty( $wp_scripts->queue ) ) {
		return;
	}

	$candidates = array();
	$hash_parts = array();

	foreach ( $wp_scripts->queue as $handle ) {
		if ( 0 !== strpos( $handle, 'shadcn-' ) ) {
			continue;
		}
		$obj = $wp_scripts->registered[ $handle ] ?? null;
		if ( ! $obj || ! is_string( $obj->src ) || '' === $obj->src ) {
			continue;
		}
		if ( ! empty( $obj->extra['after'] ) ) {
			continue;
		}
		if ( ! empty( $obj->deps ) ) {
			continue;
		}
		$path = shadcn_blocks_resolve_local_asset_path( $obj->src );
		if ( '' === $path ) {
			continue;
		}
		$candidates[ $handle ] = array(
			'path'   => $path,
			'before' => ! empty( $obj->extra['before'] ) ? (array) $obj->extra['before'] : array(),
			'data'   => ! empty( $obj->extra['data'] ) ? (string) $obj->extra['data'] : '',
		);
		$hash_parts[] = $handle . ':' . (string) filemtime( $path ) . ':' . (string) $obj->ver;
	}

	if ( count( $candidates ) < 2 ) {
		return;
	}

	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) || empty( $uploads['baseurl'] ) ) {
		return;
	}

	$cache_dir = trailingslashit( $uploads['basedir'] ) . 'shadcn-cache';
	$cache_url = trailingslashit( $uploads['baseurl'] ) . 'shadcn-cache';
	$hash      = substr( md5( implode( '|', $hash_parts ) ), 0, 16 );
	$file      = $cache_dir . '/companion-' . $hash . '.js';
	$url       = $cache_url . '/companion-' . $hash . '.js';

	if ( ! file_exists( $file ) ) {
		if ( ! wp_mkdir_p( $cache_dir ) ) {
			return;
		}
		$chunks = array();
		foreach ( $candidates as $handle => $info ) {
			$js = file_get_contents( $info['path'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( is_string( $js ) && '' !== trim( $js ) ) {
				$chunks[] = '/* ' . $handle . ' */' . "\n" . trim( $js ) . ';';
			}
		}
		if ( empty( $chunks ) ) {
			return;
		}
		if ( false === file_put_contents( $file, implode( "\n", $chunks ), LOCK_EX ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			return;
		}
		// Prune stale companion bundles (keep current + recent files within 1 hour, cap at 6 total).
		$existing = glob( $cache_dir . '/companion-*.js' );
		if ( is_array( $existing ) && count( $existing ) > 6 ) {
			usort(
				$existing,
				static function ( string $a, string $b ): int {
					return (int) @filemtime( $b ) <=> (int) @filemtime( $a );
				}
			);
			$cutoff = time() - HOUR_IN_SECONDS;
			foreach ( array_slice( $existing, 6 ) as $stale_file ) {
				if ( $stale_file !== $file && (int) @filemtime( $stale_file ) < $cutoff ) {
					@unlink( $stale_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
				}
			}
		}
	}

	$before_lines = array();
	foreach ( $candidates as $handle => $info ) {
		if ( '' !== $info['data'] ) {
			$before_lines[] = $info['data'];
		}
		foreach ( $info['before'] as $line ) {
			if ( is_string( $line ) && '' !== $line ) {
				$before_lines[] = $line;
			}
		}
		wp_dequeue_script( $handle );
		$wp_scripts->done[] = $handle;
	}

	if ( ! empty( $before_lines ) ) {
		echo '<script>' . implode( "\n", $before_lines ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core localized JS output.
	}
	echo '<script src="' . esc_url( $url ) . '" defer data-shadcn-companion-bundle="1"></script>' . "\n";
}
add_action( 'wp_print_footer_scripts', 'shadcn_blocks_merge_companion_scripts', 1 );

/**
 * Check whether the plugin has queued or emitted an explicit LCP image preload on this request.
 *
 * @return bool
 */
function shadcn_blocks_has_lcp_preload(): bool {
	return (bool) shadcn_blocks_resource_hint_queue( array( 'type' => 'query_lcp' ) );
}

/**
 * Queue a single LCP image <link rel="preload"> or third-party <link rel="preconnect">
 * for emission in wp_head (works on FSE block themes where blocks render before wp_head).
 *
 * @param array<string, mixed>|null $entry Preload/preconnect entry or null to flush.
 * @return bool True when querying LCP state and a preload was queued/emitted.
 */
function shadcn_blocks_resource_hint_queue( ?array $entry = null ): bool {
	static $lcp_preload = null;
	static $lcp_emitted = false;
	static $preconnects = array();
	static $hooked      = false;

	if ( is_array( $entry ) ) {
		$type = (string) ( $entry['type'] ?? '' );
		if ( 'query_lcp' === $type ) {
			return $lcp_emitted || ( is_array( $lcp_preload ) && ! empty( $lcp_preload['href'] ) );
		}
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
		return false;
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
		$lcp_emitted = true;
	}

	return $lcp_emitted;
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
		'decoding' => 'async',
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
		$raw_sizes          = (string) $args['sizes'];
		$img_attrs['sizes'] = ( ! $priority && 0 !== strpos( $raw_sizes, 'auto' ) ) ? 'auto, ' . $raw_sizes : $raw_sizes;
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
		} elseif ( empty( $img_attrs['sizes'] ) ) {
			$auto_sizes = wp_get_attachment_image_sizes( $id, $size );
			if ( is_string( $auto_sizes ) && '' !== $auto_sizes && 0 !== strpos( $auto_sizes, 'auto' ) ) {
				$img_attrs['sizes'] = 'auto, ' . $auto_sizes;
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
	$attr_str .= ' decoding="async"';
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
	if ( is_user_logged_in() || ! is_object( $speculation_rules ) || ! method_exists( $speculation_rules, 'add_rule' ) ) {
		return;
	}
	// Avoid duplicating moderate prefetch rules when the Shadcn theme already emits document-wide rules.
	if ( shadcn_blocks_is_theme_active() && function_exists( 'shadcn_get_theme_settings' ) ) {
		$theme_settings = shadcn_get_theme_settings();
		if ( ! empty( $theme_settings['speculation_rules'] ) ) {
			return;
		}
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
				'and' => array(
					array( 'selector_matches' => implode( ', ', $selectors ) ),
					array( 'not' => array( 'href_matches' => array( '/wp-admin/*', '/wp-login.php*', '/cart/*', '/checkout/*', '/my-account/*', '*?*add-to-cart*' ) ) ),
					array( 'not' => array( 'selector_matches' => '[rel~="nofollow"], [download]' ) ),
				),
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
 * Register the single consolidated Gutenberg editor blocks bundle (replaces per-block editor requests).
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

	$query_editor_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/js/query-grid-editor.js' ) ? '/build/js/query-grid-editor.js' : '/assets/js/query-grid-editor.js';
	$query_editor     = SHADCN_BLOCKS_DIR . $query_editor_rel;
	if ( file_exists( $query_editor ) ) {
		wp_enqueue_script(
			'shadcn-blocks-query-grid-editor',
			SHADCN_BLOCKS_URI . $query_editor_rel,
			array( 'shadcn-blocks-editor-bundle', 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-dom-ready' ),
			(string) filemtime( $query_editor ),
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
 * CSS Purge Safelist.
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
