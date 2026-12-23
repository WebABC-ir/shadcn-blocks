<?php
/**
 * JIT Scoped CSS Engine with Zero-Write Frontend Emission and Auto-Invalidation.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Collects per-block scoped CSS rules and emits one minified, sanitized <style> block.
 */
class Shadcn_Blocks_JIT_CSS {

	/**
	 * Queued CSS declarations indexed by unique block selector.
	 *
	 * @var array<string, string>
	 */
	private static array $rules = array();

	/**
	 * Keys already emitted in wp_head so wp_footer only flushes late-rendered rules.
	 *
	 * @var array<string, bool>
	 */
	private static array $emitted = array();

	/**
	 * Whether head/footer hooks have been registered.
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
		$sanitized = function_exists( 'shadcn_blocks_sanitize_custom_css' )
			? shadcn_blocks_sanitize_custom_css( $css )
			: wp_strip_all_tags( $css );
		$clean_css = self::minify( $sanitized );
		if ( ! is_string( $clean_key ) || '' === $clean_key || '' === $clean_css ) {
			return;
		}

		self::$rules[ $clean_key ] = $clean_css;

		if ( ! self::$hooked ) {
			self::$hooked = true;
			add_action( 'wp_head', array( __CLASS__, 'render_head' ), 95 );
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
	 * Emit already-collected JIT CSS inside <head> (zero CLS on FSE block themes).
	 */
	public static function render_head(): void {
		self::flush_rules( 'shadcn-blocks-jit-css-head' );
	}

	/**
	 * Emit any remaining late-rendered JIT CSS rules in wp_footer.
	 */
	public static function render(): void {
		self::flush_rules( 'shadcn-blocks-jit-css' );
	}

	/**
	 * Flush un-emitted JIT CSS rules as a single sanitized <style> tag.
	 */
	private static function flush_rules( string $style_id ): void {
		$pending = array();
		foreach ( self::$rules as $k => $css ) {
			if ( ! isset( self::$emitted[ $k ] ) ) {
				$pending[ $k ]         = $css;
				self::$emitted[ $k ] = true;
			}
		}

		if ( empty( $pending ) ) {
			return;
		}

		$compiled = implode( '', $pending );
		if ( '' !== $compiled ) {
			$safe = function_exists( 'shadcn_blocks_sanitize_custom_css' )
				? shadcn_blocks_sanitize_custom_css( $compiled )
				: wp_strip_all_tags( $compiled );
			echo '<style id="' . esc_attr( $style_id ) . '">' . $safe . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Strictly sanitized CSS output.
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
 * Purge any legacy JIT CSS transients and bump cache salt.
 */
function shadcn_blocks_purge_jit_cache( int $post_id = 0 ): void {
	if ( $post_id > 0 && ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) ) {
		return;
	}

	global $wpdb;

	update_option( 'shadcn_blocks_jit_salt', (string) time(), false );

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
add_action( 'update_option_shadcn_blocks_settings', static function (): void {
	shadcn_blocks_purge_jit_cache();
} );
