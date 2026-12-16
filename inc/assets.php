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
	);
}

/**
 * Register frontend styles and modular deferred vanilla JS handles (without enqueuing).
 */
function shadcn_blocks_register_assets(): void {
	$tokens_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/tokens.css' ) ? '/build/css/tokens.css' : '/assets/css/tokens.css';
	$blocks_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/blocks.css' ) ? '/build/css/blocks.css' : '/assets/css/blocks.css';

	wp_register_style(
		'shadcn-blocks-tokens',
		SHADCN_BLOCKS_URI . $tokens_rel,
		array(),
		SHADCN_BLOCKS_VERSION
	);

	$css_deps = shadcn_blocks_is_theme_active() ? array() : array( 'shadcn-blocks-tokens' );

	wp_register_style(
		'shadcn-blocks-css',
		SHADCN_BLOCKS_URI . $blocks_rel,
		$css_deps,
		SHADCN_BLOCKS_VERSION
	);

	if ( ! shadcn_blocks_is_theme_active() ) {
		$inline = shadcn_blocks_get_inline_tokens_css();
		if ( '' !== $inline ) {
			wp_add_inline_style( 'shadcn-blocks-tokens', $inline );
		}
	}

	foreach ( shadcn_blocks_get_script_handles() as $handle => $rel_path ) {
		if ( file_exists( SHADCN_BLOCKS_DIR . $rel_path ) ) {
			wp_register_script(
				$handle,
				SHADCN_BLOCKS_URI . $rel_path,
				array(),
				SHADCN_BLOCKS_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'shadcn_blocks_register_assets', 20 );

/**
 * Enqueue plugin CSS (and standalone tokens if needed) plus specific modular JS handles.
 * Called inside each block's render.php so pages without blocks load 0 KB.
 */
function shadcn_blocks_enqueue_block_assets( string ...$scripts ): void {
	if ( ! wp_style_is( 'shadcn-blocks-css', 'registered' ) ) {
		shadcn_blocks_register_assets();
	}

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
 * Enqueue CSS inside the WP 7.2 iframed block editor.
 */
function shadcn_blocks_enqueue_editor_iframe_assets(): void {
	if ( ! is_admin() ) {
		return;
	}

	$tokens_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/tokens.css' ) ? '/build/css/tokens.css' : '/assets/css/tokens.css';
	$editor_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/editor.css' ) ? '/build/css/editor.css' : '/assets/css/editor.css';
	$blocks_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/blocks.css' ) ? '/build/css/blocks.css' : '/assets/css/blocks.css';

	if ( ! shadcn_blocks_is_theme_active() ) {
		wp_enqueue_style( 'shadcn-blocks-editor-tokens', SHADCN_BLOCKS_URI . $tokens_rel, array(), SHADCN_BLOCKS_VERSION );
		$inline = shadcn_blocks_get_inline_tokens_css();
		if ( '' !== $inline ) {
			wp_add_inline_style( 'shadcn-blocks-editor-tokens', $inline );
		}
	}

	wp_enqueue_style( 'shadcn-blocks-editor-blocks', SHADCN_BLOCKS_URI . $blocks_rel, array(), SHADCN_BLOCKS_VERSION );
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
				'icons'         => array_keys( shadcn_blocks_get_icon_paths() ),
			)
		) . ';',
		'before'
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
		'.is-visible',
		'.is-open',
		'.is-inview',
		'.is-active',
		'.bcx-animate',
		'.bcx-toast',
		'.bcx-lightbox',
		'.bcx-cmdk',
	);
	return array_values( array_unique( array_merge( $list, $selectors ) ) );
}
add_filter( 'litespeed_optm_ucss_whitelist', 'shadcn_blocks_ucss_safelist' );
add_filter( 'rocket_rucss_safelist', 'shadcn_blocks_ucss_safelist' );
