<?php
/**
 * Shadcn Structural Styles, Design Tokens, Companion Detection & CSS Variable Parser.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Official Shadcn structural style presets.
 *
 * @return array<string, array<string, string>>
 */
function shadcn_blocks_get_style_presets(): array {
	return array(
		'vega' => array(
			'slug'        => 'vega',
			'label'       => 'Vega',
			'tagline'     => __( 'Balanced Classic', 'shadcn-blocks' ),
			'radius'      => '0.5rem',
			'density'     => __( 'Standard', 'shadcn-blocks' ),
			'description' => __( 'The signature balanced shadcn/ui geometry with medium radii and versatile spacing.', 'shadcn-blocks' ),
		),
		'nova' => array(
			'slug'        => 'nova',
			'label'       => 'Nova',
			'tagline'     => __( 'Compact SaaS', 'shadcn-blocks' ),
			'radius'      => '0.425rem',
			'density'     => __( 'Compact', 'shadcn-blocks' ),
			'description' => __( 'Reduced control heights and tighter padding tailored for SaaS dashboards and workflows.', 'shadcn-blocks' ),
		),
		'maia' => array(
			'slug'        => 'maia',
			'label'       => 'Maia',
			'tagline'     => __( 'Soft & Spacious', 'shadcn-blocks' ),
			'radius'      => '0.875rem',
			'density'     => __( 'Spacious', 'shadcn-blocks' ),
			'description' => __( 'Pill-friendly buttons, generous breathing room, and soft rounded cards for consumer sites.', 'shadcn-blocks' ),
		),
		'lyra' => array(
			'slug'        => 'lyra',
			'label'       => 'Lyra',
			'tagline'     => __( 'Sharp & Boxy', 'shadcn-blocks' ),
			'radius'      => '0px',
			'density'     => __( 'Structured', 'shadcn-blocks' ),
			'description' => __( 'Zero-radius square corners, flat crisp borders, and monospace accents for technical UIs.', 'shadcn-blocks' ),
		),
		'mira' => array(
			'slug'        => 'mira',
			'label'       => 'Mira',
			'tagline'     => __( 'Ultra-Dense', 'shadcn-blocks' ),
			'radius'      => '0.35rem',
			'density'     => __( 'Dense', 'shadcn-blocks' ),
			'description' => __( 'Maximum information density with compact controls, slim gaps, and crisp data tables.', 'shadcn-blocks' ),
		),
		'luma' => array(
			'slug'        => 'luma',
			'label'       => 'Luma',
			'tagline'     => __( 'Fluid Elevation', 'shadcn-blocks' ),
			'radius'      => '0.75rem',
			'density'     => __( 'Breathable', 'shadcn-blocks' ),
			'description' => __( 'Smoothly rounded surfaces with layered soft elevation inspired by modern OS aesthetics.', 'shadcn-blocks' ),
		),
		'sera' => array(
			'slug'        => 'sera',
			'label'       => 'Sera',
			'tagline'     => __( 'Editorial Serif', 'shadcn-blocks' ),
			'radius'      => '0.125rem',
			'density'     => __( 'Editorial', 'shadcn-blocks' ),
			'description' => __( 'Editorial typographic preset with sharp corners, serif display headings, and calm reading cadence.', 'shadcn-blocks' ),
		),
		'rhea' => array(
			'slug'        => 'rhea',
			'label'       => 'Rhea',
			'tagline'     => __( 'Compact Rounded', 'shadcn-blocks' ),
			'radius'      => '0.625rem',
			'density'     => __( 'Compact', 'shadcn-blocks' ),
			'description' => __( 'Compact rounded surfaces pairing tight controls with soft curves and light elevation.', 'shadcn-blocks' ),
		),
	);
}

/**
 * Sanitize custom CSS strictly against </style> breakout and dangerous CSS constructs.
 */
function shadcn_blocks_sanitize_custom_css( string $css ): string {
	$css = wp_strip_all_tags( $css );
	$css = str_ireplace( array( '</style', '<style', '<script', '</script' ), '', $css );
	$css = preg_replace( '/@import\b[^;]*;?/i', '', $css ) ?? $css;
	$css = preg_replace( '/(expression|javascript|vbscript|behavior|-moz-binding)\s*[:(]/i', '', $css ) ?? $css;
	$css = preg_replace( '/url\s*\(\s*[\'"]?\s*(javascript|data:text\/html)/i', 'url(blocked:', $css ) ?? $css;
	return trim( $css );
}

/**
 * Check whether the companion Shadcn WP theme is active.
 */
function shadcn_blocks_is_theme_active(): bool {
	return defined( 'SHADCN_VERSION' );
}

/**
 * Default plugin settings.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_default_settings(): array {
	return array(
		'style_preset'         => 'vega',
		'palette'              => 'zinc',
		'color_mode'           => 'system',
		'radius'               => '',
		'content_width'        => '768px',
		'wide_width'           => '1280px',
		'editor_canvas_width'  => '',
		'global_custom_css'    => '',
		'custom_tokens_light'  => array(),
		'custom_tokens_dark'   => array(),
		'jit_css_enabled'      => true,
		'role_lock_non_admins' => false,
		'form_default_email'   => (string) get_option( 'admin_email', '' ),
		'captcha_provider'     => 'none',
		'captcha_site_key'     => '',
		'captcha_secret_key'   => '',
		'maintenance_enabled'  => false,
		'maintenance_mode'     => '503',
		'maintenance_title'    => 'Scheduled Maintenance',
		'maintenance_message'  => 'We are updating the site and will be back shortly.',
	);
}

/**
 * Retrieve merged plugin settings with per-request static memoization.
 *
 * @param bool $fresh Force re-read from database/object cache.
 * @return array<string, mixed>
 */
function shadcn_blocks_get_settings( bool $fresh = false ): array {
	static $cached = null;
	if ( ! $fresh && is_array( $cached ) ) {
		return $cached;
	}
	$saved = get_option( 'shadcn_blocks_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$cached = wp_parse_args( $saved, shadcn_blocks_default_settings() );
	return $cached;
}

/**
 * Invalidate memoized plugin settings whenever the option changes.
 */
function shadcn_blocks_reset_settings_cache(): void {
	shadcn_blocks_get_settings( true );
}
add_action( 'add_option_shadcn_blocks_settings', 'shadcn_blocks_reset_settings_cache' );
add_action( 'update_option_shadcn_blocks_settings', 'shadcn_blocks_reset_settings_cache' );
add_action( 'delete_option_shadcn_blocks_settings', 'shadcn_blocks_reset_settings_cache' );

/**
 * Sanitize plugin settings array.
 *
 * @param array<string, mixed> $input Raw settings payload.
 * @return array<string, mixed>
 */
function shadcn_blocks_sanitize_settings( array $input ): array {
	$defaults = shadcn_blocks_default_settings();
	$styles   = array_keys( shadcn_blocks_get_style_presets() );
	$palettes = array( 'zinc', 'slate', 'neutral', 'stone', 'rose', 'blue', 'emerald' );
	$modes    = array( 'system', 'light', 'dark' );
	$radii    = array( '', '0rem', '0.3rem', '0.5rem', '0.75rem', '1rem' );
	$captchas = array( 'none', 'turnstile', 'hcaptcha', 'recaptcha' );

	$out = $defaults;

	$out['style_preset'] = in_array( $input['style_preset'] ?? '', $styles, true ) ? (string) $input['style_preset'] : $defaults['style_preset'];
	$out['palette']      = in_array( $input['palette'] ?? '', $palettes, true ) ? (string) $input['palette'] : $defaults['palette'];
	$out['color_mode']   = in_array( $input['color_mode'] ?? '', $modes, true ) ? (string) $input['color_mode'] : $defaults['color_mode'];
	$out['radius']       = in_array( $input['radius'] ?? '', $radii, true ) ? (string) $input['radius'] : $defaults['radius'];

	$out['content_width']       = sanitize_text_field( (string) ( $input['content_width'] ?? $defaults['content_width'] ) );
	$out['wide_width']          = sanitize_text_field( (string) ( $input['wide_width'] ?? $defaults['wide_width'] ) );
	$out['editor_canvas_width'] = sanitize_text_field( (string) ( $input['editor_canvas_width'] ?? '' ) );
	$out['global_custom_css']   = shadcn_blocks_sanitize_custom_css( (string) ( $input['global_custom_css'] ?? '' ) );

	foreach ( array( 'custom_tokens_light', 'custom_tokens_dark' ) as $bucket ) {
		$clean = array();
		if ( ! empty( $input[ $bucket ] ) && is_array( $input[ $bucket ] ) ) {
			foreach ( $input[ $bucket ] as $k => $v ) {
				$key = preg_replace( '/[^a-z0-9\-]/', '', strtolower( (string) $k ) );
				$val = sanitize_text_field( (string) $v );
				if ( is_string( $key ) && '' !== $key && '' !== $val ) {
					$clean[ $key ] = $val;
				}
			}
		}
		$out[ $bucket ] = $clean;
	}

	$out['jit_css_enabled']      = ! empty( $input['jit_css_enabled'] );
	$out['role_lock_non_admins'] = ! empty( $input['role_lock_non_admins'] );
	$out['form_default_email']   = sanitize_email( (string) ( $input['form_default_email'] ?? $defaults['form_default_email'] ) );
	$out['captcha_provider']     = in_array( $input['captcha_provider'] ?? '', $captchas, true ) ? (string) $input['captcha_provider'] : 'none';
	$out['captcha_site_key']     = sanitize_text_field( (string) ( $input['captcha_site_key'] ?? '' ) );
	$out['captcha_secret_key']   = sanitize_text_field( (string) ( $input['captcha_secret_key'] ?? '' ) );
	$out['maintenance_enabled']  = ! empty( $input['maintenance_enabled'] );
	$out['maintenance_mode']     = in_array( $input['maintenance_mode'] ?? '', array( '503', '200' ), true ) ? (string) $input['maintenance_mode'] : '503';
	$out['maintenance_title']    = sanitize_text_field( (string) ( $input['maintenance_title'] ?? $defaults['maintenance_title'] ) );
	$out['maintenance_message']  = sanitize_textarea_field( (string) ( $input['maintenance_message'] ?? $defaults['maintenance_message'] ) );

	return $out;
}

/**
 * Parse pasted shadcn/ui CSS variables (:root and .dark blocks).
 *
 * @return array{light: array<string, string>, dark: array<string, string>}
 */
function shadcn_blocks_parse_css_variables( string $css ): array {
	if ( function_exists( 'shadcn_parse_shadcn_css_variables' ) ) {
		return shadcn_parse_shadcn_css_variables( $css );
	}
	$light   = array();
	$dark    = array();
	$allowed = array(
		'background', 'foreground', 'card', 'card-foreground', 'popover', 'popover-foreground',
		'primary', 'primary-foreground', 'secondary', 'secondary-foreground', 'muted', 'muted-foreground',
		'accent', 'accent-foreground', 'destructive', 'destructive-foreground', 'border', 'input', 'ring', 'radius',
	);

	$extract = static function ( string $block ) use ( $allowed ): array {
		$vars = array();
		if ( preg_match_all( '/--([a-z0-9\-]+)\s*:\s*([^;}{]+);/i', $block, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $m ) {
				$name = strtolower( trim( $m[1] ) );
				$val  = trim( wp_strip_all_tags( $m[2] ) );
				if ( in_array( $name, $allowed, true ) && '' !== $val ) {
					if ( preg_match( '/^\d+(?:\.\d+)?\s+\d+(?:\.\d+)?%\s+\d+(?:\.\d+)?%$/', $val ) ) {
						$val = 'hsl(' . $val . ')';
					}
					$vars[ $name ] = $val;
				}
			}
		}
		return $vars;
	};

	if ( preg_match( '/:root\s*\{([^}]*)\}/is', $css, $root_match ) ) {
		$light = $extract( $root_match[1] );
	} elseif ( false === strpos( $css, '.dark' ) ) {
		$light = $extract( $css );
	}

	if ( preg_match( '/\.dark\s*\{([^}]*)\}/is', $css, $dark_match ) ) {
		$dark = $extract( $dark_match[1] );
	}

	return array(
		'light' => $light,
		'dark'  => $dark,
	);
}

/**
 * Get the active global shadcn style preset slug.
 */
function shadcn_blocks_get_active_style(): string {
	$styles = shadcn_blocks_get_style_presets();
	if ( shadcn_blocks_is_theme_active() && function_exists( 'shadcn_get_active_style' ) ) {
		$theme_style = sanitize_key( (string) shadcn_get_active_style() );
		if ( isset( $styles[ $theme_style ] ) ) {
			return $theme_style;
		}
	}
	$settings = shadcn_blocks_get_settings();
	$preset   = (string) ( $settings['style_preset'] ?? 'vega' );
	return isset( $styles[ $preset ] ) ? $preset : 'vega';
}

/**
 * Build inline CSS variable overrides for standalone mode or custom tokens.
 */
function shadcn_blocks_get_inline_tokens_css(): string {
	$s   = shadcn_blocks_get_settings();
	$css = '';

	$root_vars = array();
	if ( '' !== (string) $s['radius'] ) {
		$root_vars[] = '--radius:' . esc_attr( (string) $s['radius'] );
		$root_vars[] = '--bcx-radius:' . esc_attr( (string) $s['radius'] );
	}
	if ( ! shadcn_blocks_is_theme_active() ) {
		$root_vars[] = '--bc-container-content:' . esc_attr( (string) $s['content_width'] );
		$root_vars[] = '--bc-container-wide:' . esc_attr( (string) $s['wide_width'] );
	}
	foreach ( (array) $s['custom_tokens_light'] as $k => $v ) {
		$root_vars[] = '--' . esc_attr( (string) $k ) . ':' . esc_attr( (string) $v );
	}

	if ( ! empty( $root_vars ) ) {
		$css .= ':root{' . implode( ';', $root_vars ) . ';}';
	}

	if ( ! empty( $s['custom_tokens_dark'] ) ) {
		$dark_vars = array();
		foreach ( (array) $s['custom_tokens_dark'] as $k => $v ) {
			$dark_vars[] = '--' . esc_attr( (string) $k ) . ':' . esc_attr( (string) $v );
		}
		if ( ! empty( $dark_vars ) ) {
			$css .= '.dark{' . implode( ';', $dark_vars ) . ';}';
		}
	}

	if ( ! empty( $s['global_custom_css'] ) && class_exists( 'Shadcn_Blocks_JIT_CSS' ) ) {
		$css .= Shadcn_Blocks_JIT_CSS::minify( wp_strip_all_tags( (string) $s['global_custom_css'] ) );
	}

	return (string) apply_filters( 'shadcn_blocks_inline_tokens_css', $css, $s );
}

/**
 * Attach data-shadcn-style (and data-theme-palette when standalone) to <html>.
 */
function shadcn_blocks_language_attributes( string $output ): string {
	$theme_owns_style = shadcn_blocks_is_theme_active() && function_exists( 'shadcn_styles_language_attributes' );

	if ( ! $theme_owns_style && shadcn_blocks_is_module_enabled( 'shadcn-styles' ) ) {
		$style = shadcn_blocks_get_active_style();
		if ( false === strpos( $output, 'data-shadcn-style=' ) ) {
			$output .= ' data-shadcn-style="' . esc_attr( $style ) . '"';
		}
	}

	if ( ! shadcn_blocks_is_theme_active() ) {
		$settings = shadcn_blocks_get_settings();
		$palette  = (string) ( $settings['palette'] ?? 'zinc' );
		if ( 'zinc' !== $palette && false === strpos( $output, 'data-theme-palette=' ) ) {
			$output .= ' data-theme-palette="' . esc_attr( $palette ) . '"';
		}
	}

	return $output;
}
add_filter( 'language_attributes', 'shadcn_blocks_language_attributes', 20 );

/**
 * Add shadcn-style-<slug> to frontend body classes (syncing with theme when active).
 *
 * @param array<int, string> $classes Body CSS classes.
 * @return array<int, string>
 */
function shadcn_blocks_body_class( array $classes ): array {
	if ( shadcn_blocks_is_module_enabled( 'shadcn-styles' ) ) {
		$style = ( shadcn_blocks_is_theme_active() && function_exists( 'shadcn_get_active_style' ) )
			? (string) shadcn_get_active_style()
			: shadcn_blocks_get_active_style();
		$cls   = 'shadcn-style-' . $style;
		if ( ! in_array( $cls, $classes, true ) ) {
			$classes[] = $cls;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'shadcn_blocks_body_class' );

/**
 * Zero-FOUC dark mode script in <head> ONLY in standalone mode when theme is not active.
 */
function shadcn_blocks_standalone_dark_mode(): void {
	if ( shadcn_blocks_is_theme_active() ) {
		return;
	}
	$settings = shadcn_blocks_get_settings();
	$mode     = (string) ( $settings['color_mode'] ?? 'system' );
	if ( 'light' === $mode ) {
		return;
	}
	echo '<script data-no-optimize="1" data-nowprocket>(function(){try{var d=document.documentElement,m=' . wp_json_encode( $mode ) . ',s=localStorage.getItem("shadcn-theme");if(s==="dark"||(!s&&(m==="dark"||(m==="system"&&window.matchMedia("(prefers-color-scheme:dark)").matches)))){d.classList.add("dark")}}catch(e){/* storage blocked */}})();</script>' . "\n";
}
add_action( 'wp_head', 'shadcn_blocks_standalone_dark_mode', 1 );

/**
 * Bridge plugin custom tokens into the Shadcn theme inline CSS when theme is active.
 */
function shadcn_blocks_bridge_theme_tokens( string $css ): string {
	$plugin_css = shadcn_blocks_get_inline_tokens_css();
	return '' !== $plugin_css ? $css . $plugin_css : $css;
}
add_filter( 'shadcn_inline_tokens_css', 'shadcn_blocks_bridge_theme_tokens', 20 );

/**
 * Sync JIT cache flush when Shadcn theme regenerates assets.
 */
add_action(
	'shadcn_regenerate_assets',
	static function (): void {
		if ( function_exists( 'shadcn_blocks_purge_jit_cache' ) ) {
			shadcn_blocks_purge_jit_cache();
		}
	}
);

/**
 * Retrieve all WooCommerce WooKit settings as a normalized array.
 * Single source of truth shared by REST API, MCP Abilities, and Admin UI.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_get_shop_kit_settings(): array {
	return array(
		'cart_notice'      => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
		'order_bump'       => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
		'atc_text'         => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
		'variation_price'  => (string) get_option( 'shadcn_shop_kit_variation_price', 'range' ),
		'swatches_enabled' => (bool) get_option( 'shadcn_shop_kit_swatches_enabled', true ),
		'snackbar_enabled' => (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true ),
		'catalog_mode'     => (bool) get_option( 'shadcn_shop_kit_catalog_mode', false ),
		'show_variations'  => (bool) get_option( 'shadcn_shop_kit_show_variations', false ),
		'checkout_fields'  => (array) get_option( 'shadcn_shop_kit_checkout_fields', array() ),
	);
}

/**
 * Sanitize and persist a partial or full WooCommerce WooKit settings payload.
 *
 * @param array<string, mixed> $body Partial WooKit payload.
 * @return array<string, mixed> Updated normalized WooKit settings.
 */
function shadcn_blocks_update_shop_kit_settings( array $body ): array {
	if ( isset( $body['cart_notice'] ) && is_array( $body['cart_notice'] ) ) {
		$cn = $body['cart_notice'];
		update_option(
			'shadcn_shop_kit_cart_notice',
			array(
				'enabled'      => ! empty( $cn['enabled'] ),
				'message'      => wp_kses_post( (string) ( $cn['message'] ?? '' ) ),
				'min_subtotal' => max( 0.0, (float) ( $cn['min_subtotal'] ?? 0 ) ),
				'max_subtotal' => max( 0.0, (float) ( $cn['max_subtotal'] ?? 0 ) ),
				'cta_label'    => sanitize_text_field( (string) ( $cn['cta_label'] ?? '' ) ),
				'cta_url'      => esc_url_raw( (string) ( $cn['cta_url'] ?? '' ) ),
			)
		);
	}

	if ( isset( $body['order_bump'] ) && is_array( $body['order_bump'] ) ) {
		$ob = $body['order_bump'];
		update_option(
			'shadcn_shop_kit_order_bump',
			array(
				'enabled'     => ! empty( $ob['enabled'] ),
				'product_id'  => absint( $ob['product_id'] ?? 0 ),
				'badge'       => sanitize_text_field( (string) ( $ob['badge'] ?? '' ) ),
				'headline'    => sanitize_text_field( (string) ( $ob['headline'] ?? '' ) ),
				'description' => sanitize_textarea_field( (string) ( $ob['description'] ?? '' ) ),
			)
		);
	}

	if ( isset( $body['atc_text'] ) && is_array( $body['atc_text'] ) ) {
		$at = $body['atc_text'];
		update_option(
			'shadcn_shop_kit_atc_text',
			array(
				'simple'   => sanitize_text_field( (string) ( $at['simple'] ?? '' ) ),
				'variable' => sanitize_text_field( (string) ( $at['variable'] ?? '' ) ),
				'grouped'  => sanitize_text_field( (string) ( $at['grouped'] ?? '' ) ),
				'external' => sanitize_text_field( (string) ( $at['external'] ?? '' ) ),
				'single'   => sanitize_text_field( (string) ( $at['single'] ?? '' ) ),
			)
		);
	}

	if ( isset( $body['variation_price'] ) ) {
		$vp = sanitize_key( (string) $body['variation_price'] );
		if ( in_array( $vp, array( 'range', 'low', 'high' ), true ) ) {
			update_option( 'shadcn_shop_kit_variation_price', $vp );
		}
	}

	foreach (
		array(
			'swatches_enabled' => 'shadcn_shop_kit_swatches_enabled',
			'snackbar_enabled' => 'shadcn_shop_kit_snackbar_enabled',
			'catalog_mode'     => 'shadcn_shop_kit_catalog_mode',
			'show_variations'  => 'shadcn_shop_kit_show_variations',
		) as $key => $opt
	) {
		if ( array_key_exists( $key, $body ) ) {
			update_option( $opt, ! empty( $body[ $key ] ) );
		}
	}

	if ( isset( $body['checkout_fields'] ) && is_array( $body['checkout_fields'] ) ) {
		$cf = $body['checkout_fields'];
		update_option(
			'shadcn_shop_kit_checkout_fields',
			array(
				'hide_company'     => ! empty( $cf['hide_company'] ),
				'hide_address_2'   => ! empty( $cf['hide_address_2'] ),
				'hide_phone'       => ! empty( $cf['hide_phone'] ),
				'optional_phone'   => ! empty( $cf['optional_phone'] ),
				'hide_order_notes' => ! empty( $cf['hide_order_notes'] ),
			)
		);
	}

	return shadcn_blocks_get_shop_kit_settings();
}
