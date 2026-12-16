<?php
/**
 * Plugin Name:       Shadcn Basecoat Blocks
 * Plugin URI:        https://github.com/WebABC-ir/shadcn-blocks
 * Description:       Modern WordPress Gutenberg Block Suite delivering shadcn/ui structural styles (Vega, Nova, Maia, Lyra, Mira, Luma) via Basecoat (Tailwind CSS + modular vanilla JS) with zero React runtime on the public frontend.
 * Version:           0.7.1
 * Requires at least: 6.6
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

define( 'SHADCN_BLOCKS_VERSION', '0.7.1' );
define( 'SHADCN_BLOCKS_FILE', __FILE__ );
define( 'SHADCN_BLOCKS_DIR', untrailingslashit( plugin_dir_path( __FILE__ ) ) );
define( 'SHADCN_BLOCKS_URI', untrailingslashit( plugin_dir_url( __FILE__ ) ) );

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

$shadcn_blocks_modules = array(
	'/inc/modules.php',
	'/inc/tokens.php',
	'/inc/jit-css.php',
	'/inc/svg-icons.php',
	'/inc/assets.php',
	'/inc/dynamic-data.php',
	'/inc/blocks.php',
	'/inc/block-extensions.php',
	'/inc/forms.php',
	'/inc/patterns.php',
	'/inc/page-assets.php',
	'/inc/maintenance.php',
	'/inc/rest-api.php',
	'/inc/abilities-mcp.php',
	'/inc/admin.php',
	'/inc/cli.php',
);

foreach ( $shadcn_blocks_modules as $shadcn_blocks_module ) {
	$shadcn_blocks_path = SHADCN_BLOCKS_DIR . $shadcn_blocks_module;
	if ( file_exists( $shadcn_blocks_path ) ) {
		require_once $shadcn_blocks_path;
	}
}
