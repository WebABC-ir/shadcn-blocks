<?php
/**
 * WP-CLI Commands for Shadcn WP Blocks.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'WP_CLI' ) && WP_CLI ) {

	/**
	 * Manage Shadcn WP Blocks, structural styles, JIT CSS cache, and settings.
	 */
	class Shadcn_Blocks_CLI_Command {

		/**
		 * List all 30 registered blocks and their enabled/disabled states.
		 *
		 * ## EXAMPLES
		 *
		 *     wp shadcn-blocks list
		 */
		public function list(): void {
			$catalog = shadcn_blocks_get_block_catalog();
			$enabled = shadcn_blocks_get_enabled_blocks();
			$rows    = array();

			foreach ( $catalog as $slug => $meta ) {
				$rows[] = array(
					'slug'      => $slug,
					'status'    => ! empty( $enabled[ $slug ] ) ? 'enabled' : 'disabled',
					'category'  => (string) $meta['category'],
					'js_budget' => (string) $meta['js_budget'],
					'title'     => (string) $meta['title'],
				);
			}

			WP_CLI\Utils\format_items( 'table', $rows, array( 'slug', 'status', 'category', 'js_budget', 'title' ) );
		}

		/**
		 * Enable a block by slug.
		 *
		 * ## OPTIONS
		 *
		 * <slug>
		 * : Block slug (e.g. query-grid, form).
		 *
		 * @param array<int, string> $args Positional args.
		 */
		public function enable( array $args ): void {
			$slug = sanitize_key( (string) ( $args[0] ?? '' ) );
			if ( '' === $slug || ! array_key_exists( $slug, shadcn_blocks_get_block_catalog() ) ) {
				WP_CLI::error( __( 'Unknown block slug. Run `wp shadcn-blocks list`.', 'shadcn-blocks' ) );
			}
			shadcn_blocks_set_block_state( $slug, true );
			WP_CLI::success( sprintf( __( 'Enabled block "%s".', 'shadcn-blocks' ), $slug ) );
		}

		/**
		 * Disable a block by slug.
		 *
		 * ## OPTIONS
		 *
		 * <slug>
		 * : Block slug.
		 *
		 * @param array<int, string> $args Positional args.
		 */
		public function disable( array $args ): void {
			$slug = sanitize_key( (string) ( $args[0] ?? '' ) );
			if ( '' === $slug || ! array_key_exists( $slug, shadcn_blocks_get_block_catalog() ) ) {
				WP_CLI::error( __( 'Unknown block slug. Run `wp shadcn-blocks list`.', 'shadcn-blocks' ) );
			}
			shadcn_blocks_set_block_state( $slug, false );
			WP_CLI::success( sprintf( __( 'Disabled block "%s".', 'shadcn-blocks' ), $slug ) );
		}

		/**
		 * Get or set the active Shadcn structural style preset (vega, nova, maia, lyra, mira, luma).
		 *
		 * ## OPTIONS
		 *
		 * [<preset>]
		 * : Optional preset slug to activate.
		 *
		 * @param array<int, string> $args Positional args.
		 */
		public function style( array $args ): void {
			$presets = shadcn_blocks_get_style_presets();
			if ( empty( $args[0] ) ) {
				WP_CLI::line( 'Active style: ' . shadcn_blocks_get_active_style() );
				return;
			}
			$target = sanitize_key( (string) $args[0] );
			if ( ! isset( $presets[ $target ] ) ) {
				WP_CLI::error( 'Invalid style. Choose: ' . implode( ', ', array_keys( $presets ) ) );
			}
			$settings                 = shadcn_blocks_get_settings();
			$settings['style_preset'] = $target;
			update_option( 'shadcn_blocks_settings', shadcn_blocks_sanitize_settings( $settings ) );
			shadcn_blocks_purge_jit_cache();
			WP_CLI::success( sprintf( __( 'Switched global Shadcn style to "%s".', 'shadcn-blocks' ), $target ) );
		}

		/**
		 * Manage JIT CSS cache.
		 *
		 * ## OPTIONS
		 *
		 * <action>
		 * : Action: `flush`.
		 *
		 * @param array<int, string> $args Positional args.
		 */
		public function cache( array $args ): void {
			$action = strtolower( (string) ( $args[0] ?? '' ) );
			if ( 'flush' !== $action ) {
				WP_CLI::error( __( 'Unknown cache action. Use `flush`.', 'shadcn-blocks' ) );
			}
			shadcn_blocks_purge_jit_cache();
			WP_CLI::success( __( 'Purged Shadcn Blocks JIT CSS cache.', 'shadcn-blocks' ) );
		}

		/**
		 * Export plugin settings, enabled blocks, and modules to JSON.
		 *
		 * ## OPTIONS
		 *
		 * [--file=<path>]
		 * : Optional file path.
		 *
		 * @param array<int, string>    $args       Positional args.
		 * @param array<string, string> $assoc_args Associative args.
		 */
		public function export( array $args, array $assoc_args ): void {
			$bundle = array(
				'version'  => SHADCN_BLOCKS_VERSION,
				'settings' => shadcn_blocks_get_settings(),
				'blocks'   => shadcn_blocks_get_enabled_blocks(),
				'modules'  => shadcn_blocks_get_modules(),
				'shop_kit' => shadcn_blocks_get_shop_kit_settings(),
			);
			$json   = (string) wp_json_encode( $bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
			$file   = $assoc_args['file'] ?? null;

			if ( null !== $file && '' !== trim( $file ) ) {
				if ( false === file_put_contents( $file, $json . "\n" ) ) {
					WP_CLI::error( __( 'Failed to write export file.', 'shadcn-blocks' ) );
				}
				WP_CLI::success( sprintf( __( 'Exported settings to %s.', 'shadcn-blocks' ), $file ) );
				return;
			}
			WP_CLI::line( $json );
		}

		/**
		 * Import plugin settings from JSON file.
		 *
		 * ## OPTIONS
		 *
		 * <file>
		 * : Path to JSON file.
		 *
		 * @param array<int, string> $args Positional args.
		 */
		public function import( array $args ): void {
			$file = $args[0] ?? null;
			if ( null === $file || ! is_readable( $file ) ) {
				WP_CLI::error( __( 'Provide a readable JSON file path.', 'shadcn-blocks' ) );
			}
			$raw     = file_get_contents( $file );
			$payload = false !== $raw ? json_decode( $raw, true ) : null;
			if ( ! is_array( $payload ) ) {
				WP_CLI::error( __( 'Invalid JSON file.', 'shadcn-blocks' ) );
			}
			if ( isset( $payload['settings'] ) && is_array( $payload['settings'] ) ) {
				update_option( 'shadcn_blocks_settings', shadcn_blocks_sanitize_settings( $payload['settings'] ) );
			}
			if ( isset( $payload['blocks'] ) && is_array( $payload['blocks'] ) ) {
				foreach ( $payload['blocks'] as $slug => $state ) {
					shadcn_blocks_set_block_state( (string) $slug, (bool) $state );
				}
			}
			if ( isset( $payload['modules'] ) && is_array( $payload['modules'] ) ) {
				$mods = shadcn_blocks_get_modules();
				foreach ( $payload['modules'] as $k => $v ) {
					$key = sanitize_key( (string) $k );
					if ( array_key_exists( $key, $mods ) ) {
						$mods[ $key ] = (bool) $v;
					}
				}
				update_option( 'shadcn_blocks_modules', $mods );
			}
			if ( isset( $payload['shop_kit'] ) && is_array( $payload['shop_kit'] ) ) {
				shadcn_blocks_update_shop_kit_settings( $payload['shop_kit'] );
			}
			shadcn_blocks_purge_jit_cache();
			WP_CLI::success( __( 'Imported Shadcn Blocks configuration.', 'shadcn-blocks' ) );
		}
	}

	WP_CLI::add_command( 'shadcn-blocks', 'Shadcn_Blocks_CLI_Command' );
}
