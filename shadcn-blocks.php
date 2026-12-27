<?php
/**
 * Plugin Name:       Shadcn WP Blocks
 * Plugin URI:        https://github.com/WebABC-ir/shadcn-blocks
 * Description:       Modern WordPress Gutenberg Block Suite & Core Block Extender powered by shadcn-web Light DOM Web Components (@ui-sdk/web) and all 8 official shadcn/ui structural styles (Vega, Nova, Maia, Lyra, Mira, Luma, Sera, Rhea) with zero React runtime on the public frontend.
 * Version:           0.10.4
 * Requires at least: 6.8
 * Tested up to:      7.2
 * Requires PHP:      8.1
 * Author:            WebABC
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       shadcn-blocks
 * Domain Path:       /languages
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

define( 'SHADCN_BLOCKS_VERSION', '0.10.4' );
define( 'SHADCN_BLOCKS_FILE', __FILE__ );
define( 'SHADCN_BLOCKS_DIR', untrailingslashit( plugin_dir_path( __FILE__ ) ) );
define( 'SHADCN_BLOCKS_URI', untrailingslashit( plugin_dir_url( __FILE__ ) ) );

/**
 * Load a plugin module file if it exists.
 *
 * @param string $relative_path Path relative to plugin root.
 */
function shadcn_blocks_require_module( string $relative_path ): void {
	$path = SHADCN_BLOCKS_DIR . $relative_path;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

/**
 * Plugin activation routine.
 */
function shadcn_blocks_activate(): void {
	if ( false === get_option( 'shadcn_blocks_settings', false ) && function_exists( 'shadcn_blocks_default_settings' ) ) {
		add_option( 'shadcn_blocks_settings', shadcn_blocks_default_settings() );
	}
	if ( false === get_option( 'shadcn_blocks_jit_salt', false ) ) {
		add_option( 'shadcn_blocks_jit_salt', (string) time() );
	}
	if ( function_exists( 'shadcn_blocks_register_form_entry_cpt' ) ) {
		shadcn_blocks_register_form_entry_cpt();
		flush_rewrite_rules( false );
	}
}
register_activation_hook( __FILE__, 'shadcn_blocks_activate' );

/**
 * Plugin deactivation routine.
 */
function shadcn_blocks_deactivate(): void {
	if ( function_exists( 'shadcn_blocks_purge_jit_cache' ) ) {
		shadcn_blocks_purge_jit_cache();
	}
}
register_deactivation_hook( __FILE__, 'shadcn_blocks_deactivate' );

// 1. Core modules (always loaded).
$shadcn_blocks_core_modules = array(
	'/inc/modules.php',
	'/inc/security.php',
	'/inc/tokens.php',
	'/inc/jit-css.php',
	'/inc/svg-icons.php',
	'/inc/social-badges.php',
	'/inc/assets.php',
	'/inc/blocks.php',
	'/inc/block-extensions.php',
	'/inc/page-assets.php',
	'/inc/lottie.php',
);

foreach ( $shadcn_blocks_core_modules as $shadcn_blocks_module ) {
	shadcn_blocks_require_module( $shadcn_blocks_module );
}

// 2. Conditional & context-gated modules (zero PHP overhead when owning blocks/modules are disabled).
if ( shadcn_blocks_is_module_enabled( 'dynamic-data' ) ) {
	shadcn_blocks_require_module( '/inc/dynamic-data.php' );
}

if ( shadcn_blocks_is_block_enabled( 'form' ) || shadcn_blocks_is_module_enabled( 'form-entries' ) ) {
	shadcn_blocks_require_module( '/inc/forms.php' );
}

// Lazy-load REST API routes on rest_api_init (priority 1) so public HTML pages skip parsing 17.7 KB of PHP.
add_action(
	'rest_api_init',
	static function (): void {
		shadcn_blocks_require_module( '/inc/rest-api.php' );
	},
	1
);

if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	shadcn_blocks_require_module( '/inc/patterns.php' );
}
if ( ! is_admin() ) {
	shadcn_blocks_require_module( '/inc/maintenance.php' );
}

// Lazy-load Shadcn Card styling exclusively on wp-login.php (0 KB public frontend overhead).
add_action(
	'login_init',
	static function (): void {
		if ( shadcn_blocks_is_module_enabled( 'wp-login-card' ) ) {
			shadcn_blocks_require_module( '/inc/login-card.php' );
		}
	},
	1
);

if ( ! is_admin() && get_option( 'shadcn_blocks_external_links_enabled', false ) ) {
	shadcn_blocks_require_module( '/inc/external-links.php' );
}

if ( shadcn_blocks_is_module_enabled( 'infinite-scroll' ) ) {
	shadcn_blocks_require_module( '/inc/infinite-scroll.php' );
}

if ( shadcn_blocks_is_module_enabled( 'conversions' ) ) {
	shadcn_blocks_require_module( '/inc/conversions.php' );
}

if ( shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
	if ( is_admin() ) {
		shadcn_blocks_require_module( '/inc/abilities-mcp.php' );
	} else {
		$shadcn_blocks_load_abilities = static function (): void {
			shadcn_blocks_require_module( '/inc/abilities-mcp.php' );
		};
		add_action( 'rest_api_init', $shadcn_blocks_load_abilities, 1 );
		add_action( 'wp_abilities_api_categories_init', $shadcn_blocks_load_abilities, 1 );
		add_action( 'wp_abilities_api_init', $shadcn_blocks_load_abilities, 1 );
	}
}

if ( is_admin() ) {
	shadcn_blocks_require_module( '/inc/admin.php' );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	shadcn_blocks_require_module( '/inc/cli.php' );
}

// 3. WooCommerce integration (zero PHP/CSS/JS overhead when WooCommerce is inactive or module is disabled).
add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', SHADCN_BLOCKS_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', SHADCN_BLOCKS_FILE, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		if ( class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'woocommerce' ) ) {
			shadcn_blocks_require_module( '/inc/woocommerce.php' );
		}
		if ( class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'shop-kit' ) ) {
			shadcn_blocks_require_module( '/inc/shop-kit.php' );
		}
	},
	20
);
