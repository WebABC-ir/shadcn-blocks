<?php
/**
 * JIT Scoped CSS Engine with 1-Day TTL Cache and Auto-Invalidation.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Collects per-block scoped CSS rules and emits one minified <style> block.
 */
class Shadcn_Blocks_JIT_CSS {

	/**
	 * Queued CSS declarations indexed by unique block selector.
	 *
	 * @var array<string, string>
	 */
	private static array $rules = array();

	/**
	 * Whether wp_footer hook has been registered.
	 */
	private static bool $hooked = false;

	/**
	 * Register a scoped CSS rule for the current request.
	 */
	public static function add( string $key, string $css ): void {
		if ( function_exists( 'shadcn_blocks_is_module_enabled' ) && ! shadcn_blocks_is_module_enabled( 'jit-css' ) ) {
			return;
		}
		$settings = function_exists( 'shadcn_blocks_get_settings' ) ? shadcn_blocks_get_settings() : array();
		if ( isset( $settings['jit_css_enabled'] ) && ! $settings['jit_css_enabled'] ) {
			return;
		}

		$clean_key = preg_replace( '/[^a-zA-Z0-9_\-]/', '', $key );
		$clean_css = self::minify( $css );
		if ( ! is_string( $clean_key ) || '' === $clean_key || '' === $clean_css ) {
			return;
		}

		self::$rules[ $clean_key ] = $clean_css;

		if ( ! self::$hooked ) {
			self::$hooked = true;
			add_action( 'wp_footer', array( __CLASS__, 'render' ), 90 );
		}
	}

	/**
	 * Minify raw CSS safely.
	 */
	public static function minify( string $css ): string {
		$css = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css ) ?? $css;
		$css = preg_replace( '/\s+/', ' ', $css ) ?? $css;
		$css = str_replace( array( ': ', ' {', '{ ', '; ', ' }', ', ' ), array( ':', '{', '{', ';', '}', ',' ), $css );
		return trim( $css );
	}

	/**
	 * Compute cache key for the current post/URI and JIT salt.
	 */
	private static function get_cache_key(): string {
		$salt   = (string) get_option( 'shadcn_blocks_jit_salt', '1' );
		$target = is_singular() ? 'post_' . (string) get_queried_object_id() : 'url_' . md5( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ) );
		return 'shadcn_blocks_jit_' . md5( $salt . '|' . $target );
	}

	/**
	 * Render collected JIT CSS once in wp_footer and cache with 1-day TTL.
	 */
	public static function render(): void {
		$cache_key = self::get_cache_key();
		$compiled  = '';

		if ( ! empty( self::$rules ) ) {
			$compiled = implode( '', self::$rules );
			set_transient( $cache_key, $compiled, DAY_IN_SECONDS );
			wp_cache_set( $cache_key, $compiled, 'shadcn_blocks_jit', DAY_IN_SECONDS );
		} else {
			$cached = wp_cache_get( $cache_key, 'shadcn_blocks_jit' );
			if ( false === $cached ) {
				$cached = get_transient( $cache_key );
			}
			if ( is_string( $cached ) ) {
				$compiled = $cached;
			}
		}

		if ( '' !== $compiled ) {
			echo '<style id="shadcn-blocks-jit-css">' . wp_strip_all_tags( $compiled ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Return cache stats for admin diagnostics.
	 *
	 * @return array{salt: string, transient_count: int}
	 */
	public static function get_stats(): array {
		global $wpdb;
		$count = 0;
		if ( $wpdb instanceof wpdb ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$count = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s",
					$wpdb->esc_like( '_transient_shadcn_blocks_jit_' ) . '%'
				)
			);
		}
		return array(
			'salt'            => (string) get_option( 'shadcn_blocks_jit_salt', '1' ),
			'transient_count' => $count,
		);
	}
}

/**
 * Purge all JIT CSS transients and bump cache salt.
 */
function shadcn_blocks_purge_jit_cache(): void {
	global $wpdb;

	update_option( 'shadcn_blocks_jit_salt', (string) time() );

	if ( $wpdb instanceof wpdb ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_shadcn_blocks_jit_' ) . '%',
				$wpdb->esc_like( '_transient_timeout_shadcn_blocks_jit_' ) . '%'
			)
		);
	}

	if ( function_exists( 'wp_cache_flush_group' ) ) {
		wp_cache_flush_group( 'shadcn_blocks_jit' );
	}
}

add_action( 'save_post', 'shadcn_blocks_purge_jit_cache' );
add_action( 'update_option_shadcn_blocks_settings', 'shadcn_blocks_purge_jit_cache' );
