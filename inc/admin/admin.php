<?php
/**
 * Shadcn Blocks Admin Dashboard (shadcn/ui styled wp-admin interface).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register top-level Shadcn Blocks admin menu page.
 */
function shadcn_blocks_register_admin_menu(): void {
	$icon_svg = 'data:image/svg+xml;base64,' . base64_encode(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>'
	);

	add_menu_page(
		__( 'Shadcn Blocks', 'shadcn-blocks' ),
		__( 'Shadcn Blocks', 'shadcn-blocks' ),
		'manage_options',
		'shadcn-blocks',
		'shadcn_blocks_render_admin_page',
		$icon_svg,
		59
	);

	$submenus = array(
		'blocks'      => array( __( 'Blocks', 'shadcn-blocks' ), 'shadcn-blocks' ),
		'styles'      => array( __( 'Styles & Tokens', 'shadcn-blocks' ), 'shadcn-blocks&tab=styles' ),
		'extensions'  => array( __( 'Extensions', 'shadcn-blocks' ), 'shadcn-blocks&tab=extensions' ),
		'conversions' => array( __( 'Conversions', 'shadcn-blocks' ), 'shadcn-blocks&tab=conversions' ),
		'forms'       => array( __( 'Forms & Entries', 'shadcn-blocks' ), 'shadcn-blocks&tab=forms' ),
		'shopkit'     => array( __( 'WooKit', 'shadcn-blocks' ), 'shadcn-blocks&tab=shopkit' ),
		'mcp'         => array( __( 'MCP & WP-CLI', 'shadcn-blocks' ), 'shadcn-blocks&tab=mcp' ),
		'io'          => array( __( 'Import / Export', 'shadcn-blocks' ), 'shadcn-blocks&tab=io' ),
	);

	foreach ( $submenus as $tab_key => list( $label, $slug ) ) {
		add_submenu_page(
			'shadcn-blocks',
			$label . ' — ' . __( 'Shadcn Blocks', 'shadcn-blocks' ),
			$label,
			'manage_options',
			$slug,
			'shadcn_blocks_render_admin_page'
		);
	}
}
add_action( 'admin_menu', 'shadcn_blocks_register_admin_menu' );

/**
 * Add quick action links on the Plugins list screen.
 *
 * @param array<int|string, string> $links Existing action links.
 * @return array<int|string, string>
 */
function shadcn_blocks_plugin_action_links( array $links ): array {
	$custom = array(
		'settings' => sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=shadcn-blocks' ) ),
			esc_html__( 'Settings', 'shadcn-blocks' )
		),
		'styles'   => sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=shadcn-blocks&tab=styles' ) ),
			esc_html__( 'Styles', 'shadcn-blocks' )
		),
	);
	return array_merge( $custom, $links );
}
add_filter( 'plugin_action_links_' . plugin_basename( SHADCN_BLOCKS_FILE ), 'shadcn_blocks_plugin_action_links' );

/**
 * Keep the active Shadcn Blocks submenu highlighted when on tab URLs or editing a Conversion CPT.
 *
 * @param string|null $parent_file Active parent menu slug.
 * @return string|null
 */
function shadcn_blocks_highlight_parent_menu( ?string $parent_file ): ?string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'shadcn_conversion' === $screen->post_type ) {
		return 'shadcn-blocks';
	}
	return $parent_file;
}
add_filter( 'parent_file', 'shadcn_blocks_highlight_parent_menu' );

/**
 * Highlight the matching Shadcn Blocks submenu entry based on ?tab= or Conversion CPT screen.
 *
 * @param string|null $submenu_file Active submenu slug.
 * @return string|null
 */
function shadcn_blocks_highlight_submenu( ?string $submenu_file ): ?string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'shadcn_conversion' === $screen->post_type ) {
		return 'shadcn-blocks&tab=conversions';
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['page'], $_GET['tab'] ) && 'shadcn-blocks' === $_GET['page'] ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = sanitize_key( wp_unslash( (string) $_GET['tab'] ) );
		if ( in_array( $tab, array( 'styles', 'extensions', 'conversions', 'forms', 'shopkit', 'mcp', 'io' ), true ) ) {
			return 'shadcn-blocks&tab=' . $tab;
		}
	}
	return $submenu_file;
}
add_filter( 'submenu_file', 'shadcn_blocks_highlight_submenu', 20 );

/**
 * Enqueue admin dashboard CSS only on our plugin admin page.
 */
function shadcn_blocks_enqueue_admin_assets( string $hook_suffix ): void {
	if ( 'toplevel_page_shadcn-blocks' !== $hook_suffix ) {
		return;
	}

	$admin_css = file_exists( SHADCN_BLOCKS_DIR . '/build/css/admin.css' ) ? '/build/css/admin.css' : '/assets/css/admin.css';
	wp_enqueue_style( 'shadcn-blocks-admin', SHADCN_BLOCKS_URI . $admin_css, array(), SHADCN_BLOCKS_VERSION );

	$inline = shadcn_blocks_get_inline_tokens_css();
	if ( '' !== $inline ) {
		wp_add_inline_style( 'shadcn-blocks-admin', $inline );
	}
}
add_action( 'admin_enqueue_scripts', 'shadcn_blocks_enqueue_admin_assets' );

/**
 * Render the Shadcn Blocks Admin Dashboard.
 */
function shadcn_blocks_render_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings       = shadcn_blocks_get_settings();
	$styles         = shadcn_blocks_get_style_presets();
	$active_style   = shadcn_blocks_get_active_style();
	$catalog        = shadcn_blocks_get_block_catalog();
	$enabled_blocks = shadcn_blocks_get_enabled_blocks();
	$modules        = shadcn_blocks_get_modules();
	$mod_catalog    = shadcn_blocks_get_module_catalog();
	$jit_stats      = class_exists( 'Shadcn_Blocks_JIT_CSS' ) ? Shadcn_Blocks_JIT_CSS::get_stats() : array( 'salt' => '1', 'transient_count' => 0 );
	$rest_base      = esc_url_raw( rest_url( 'shadcn-blocks/v1' ) );
	$nonce          = wp_create_nonce( 'wp_rest' );
	$theme_active   = shadcn_blocks_is_theme_active();

	$palettes = array(
		'zinc'    => array( 'label' => 'Zinc', 'hex' => '#18181b' ),
		'slate'   => array( 'label' => 'Slate', 'hex' => '#0f172a' ),
		'neutral' => array( 'label' => 'Neutral', 'hex' => '#171717' ),
		'stone'   => array( 'label' => 'Stone', 'hex' => '#1c1917' ),
		'rose'    => array( 'label' => 'Rose', 'hex' => '#e11d48' ),
		'blue'    => array( 'label' => 'Blue', 'hex' => '#2563eb' ),
		'emerald' => array( 'label' => 'Emerald', 'hex' => '#059669' ),
	);

	$allowed_tabs = array( 'blocks', 'styles', 'extensions', 'conversions', 'forms', 'shopkit', 'mcp', 'io' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$req_tab      = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( (string) $_GET['tab'] ) ) : 'blocks';
	$active_tab   = in_array( $req_tab, $allowed_tabs, true ) ? $req_tab : 'blocks';

	$conversions = get_posts(
		array(
			'post_type'              => 'shadcn_conversion',
			'posts_per_page'         => 50,
			'post_status'            => array( 'publish', 'draft', 'pending', 'future' ),
			'orderby'                => 'modified',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$entries = get_posts(
		array(
			'post_type'              => 'shadcn_form_entry',
			'posts_per_page'         => 20,
			'post_status'            => 'publish',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$abilities_active = function_exists( 'wp_get_abilities' );
	$export_url       = wp_nonce_url( admin_url( 'admin-post.php?action=shadcn_blocks_export_entries' ), 'shadcn_blocks_export_entries' );
	$wc_active        = class_exists( 'WooCommerce' );
	$sk_notice        = (array) get_option( 'shadcn_shop_kit_cart_notice', array() );
	$sk_bump          = (array) get_option( 'shadcn_shop_kit_order_bump', array() );
	$sk_atc           = (array) get_option( 'shadcn_shop_kit_atc_text', array() );
	$sk_var_price     = (string) get_option( 'shadcn_shop_kit_variation_price', 'range' );
	$sk_swatches      = (bool) get_option( 'shadcn_shop_kit_swatches_enabled', true );
	$sk_snackbar      = (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true );
	$sk_catalog       = (bool) get_option( 'shadcn_shop_kit_catalog_mode', false );
	$sk_variations    = (bool) get_option( 'shadcn_shop_kit_show_variations', false );
	$sk_checkout      = (array) get_option( 'shadcn_shop_kit_checkout_fields', array() );
	$sk_products      = $wc_active ? get_posts(
		array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 100,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	) : array();
	?>
	<div class="wrap bcx-admin" id="bcx-admin-root" data-shadcn-style="<?php echo esc_attr( $active_style ); ?>" data-theme-palette="<?php echo esc_attr( (string) $settings['palette'] ); ?>">
		<div class="bcx-admin__header">
			<div>
				<h1 class="bcx-admin__title">
					<?php echo shadcn_blocks_get_svg_icon( 'layout-grid', array( 'size' => 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Shadcn WP Blocks', 'shadcn-blocks' ); ?></span>
					<span class="bcx-badge bcx-badge--primary">v<?php echo esc_html( SHADCN_BLOCKS_VERSION ); ?></span>
				</h1>
				<p class="bcx-admin__sub">
					<?php
					echo $theme_active
						? esc_html( sprintf( __( 'Companion Mode Active — Extending Shadcn WP Theme tokens with %1$d modular zero-React blocks & %2$d structural styles.', 'shadcn-blocks' ), count( $catalog ), count( $styles ) ) )
						: esc_html( sprintf( __( 'Standalone Mode Active — Serving built-in Shadcn WP tokens, %1$d shadcn/ui structural styles, and %2$d modular zero-React blocks.', 'shadcn-blocks' ), count( $styles ), count( $catalog ) ) );
					?>
				</p>
			</div>
			<div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
				<span class="bcx-badge"><?php echo esc_html( sprintf( __( 'Style: %s', 'shadcn-blocks' ), ucfirst( $active_style ) ) ); ?></span>
				<?php if ( $theme_active ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=shadcn-theme' ) ); ?>" class="bcx-btn bcx-btn--outline"><?php esc_html_e( 'Shadcn Theme', 'shadcn-blocks' ); ?></a>
				<?php endif; ?>
				<button type="button" class="bcx-btn bcx-btn--outline" id="bcx-purge-cache-btn">
					<?php esc_html_e( 'Purge JIT Cache', 'shadcn-blocks' ); ?>
				</button>
			</div>
		</div>

		<div id="bcx-toast-bar" class="notice notice-success is-dismissible" style="display:none;margin-inline:0;"><p></p></div>

		<div class="bcx-admin__tabs" role="tablist">
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'blocks' === $active_tab ? 'true' : 'false'; ?>" data-tab="blocks"><?php echo esc_html( sprintf( __( 'Blocks (%d)', 'shadcn-blocks' ), count( $catalog ) ) ); ?></button>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'styles' === $active_tab ? 'true' : 'false'; ?>" data-tab="styles"><?php esc_html_e( 'Styles & Tokens', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'extensions' === $active_tab ? 'true' : 'false'; ?>" data-tab="extensions"><?php esc_html_e( 'Extensions', 'shadcn-blocks' ); ?></button>
			<span class="bcx-admin__tab-sep" aria-hidden="true"></span>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'conversions' === $active_tab ? 'true' : 'false'; ?>" data-tab="conversions"><?php echo esc_html( sprintf( __( 'Conversions (%d)', 'shadcn-blocks' ), count( $conversions ) ) ); ?></button>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'forms' === $active_tab ? 'true' : 'false'; ?>" data-tab="forms"><?php esc_html_e( 'Forms & Entries', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'shopkit' === $active_tab ? 'true' : 'false'; ?>" data-tab="shopkit"><?php esc_html_e( 'WooKit', 'shadcn-blocks' ); ?></button>
			<span class="bcx-admin__tab-sep" aria-hidden="true"></span>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'mcp' === $active_tab ? 'true' : 'false'; ?>" data-tab="mcp"><?php esc_html_e( 'MCP & WP-CLI', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-admin__tab" role="tab" aria-selected="<?php echo 'io' === $active_tab ? 'true' : 'false'; ?>" data-tab="io"><?php esc_html_e( 'Import / Export', 'shadcn-blocks' ); ?></button>
		</div>

		<?php require __DIR__ . '/tabs/tab-blocks.php'; ?>

		<?php require __DIR__ . '/tabs/tab-styles.php'; ?>

		<?php require __DIR__ . '/tabs/tab-extensions.php'; ?>

		<?php require __DIR__ . '/tabs/tab-conversions.php'; ?>

		<?php require __DIR__ . '/tabs/tab-forms.php'; ?>

		<?php require __DIR__ . '/tabs/tab-shopkit.php'; ?>

		<?php require __DIR__ . '/tabs/tab-mcp.php'; ?>

		<?php require __DIR__ . '/tabs/tab-io.php'; ?>
	</div>

		<?php require __DIR__ . '/tabs/scripts.php'; ?>
	<?php
}

/**
 * Register Shadcn WP Blocks diagnostics in Tools -> Site Health -> Info.
 *
 * @param array<string, array<string, mixed>> $info Existing Site Health debug sections.
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_site_health_debug_info( array $info ): array {
	$catalog = shadcn_blocks_get_block_catalog();
	$enabled = array_filter( shadcn_blocks_get_enabled_blocks() );
	$modules = array_keys( array_filter( shadcn_blocks_get_modules() ) );
	$jit     = class_exists( 'Shadcn_Blocks_JIT_CSS' ) ? Shadcn_Blocks_JIT_CSS::get_stats() : array( 'transient_count' => 0 );

	$info['shadcn-blocks'] = array(
		'label'  => __( 'Shadcn WP Blocks', 'shadcn-blocks' ),
		'fields' => array(
			'version'      => array(
				'label' => __( 'Plugin Version', 'shadcn-blocks' ),
				'value' => SHADCN_BLOCKS_VERSION,
			),
			'mode'         => array(
				'label' => __( 'Operating Mode', 'shadcn-blocks' ),
				'value' => shadcn_blocks_is_theme_active() ? __( 'Companion (Shadcn WP Theme)', 'shadcn-blocks' ) : __( 'Standalone', 'shadcn-blocks' ),
			),
			'active_style' => array(
				'label' => __( 'Active Style Preset', 'shadcn-blocks' ),
				'value' => shadcn_blocks_get_active_style(),
			),
			'blocks'       => array(
				'label' => __( 'Enabled Blocks', 'shadcn-blocks' ),
				'value' => sprintf( '%d / %d', count( $enabled ), count( $catalog ) ),
			),
			'modules'      => array(
				'label' => __( 'Active Modules', 'shadcn-blocks' ),
				'value' => ! empty( $modules ) ? implode( ', ', $modules ) : __( 'None', 'shadcn-blocks' ),
			),
			'jit_cache'    => array(
				'label' => __( 'JIT CSS Cache Entries', 'shadcn-blocks' ),
				'value' => (string) (int) ( $jit['transient_count'] ?? 0 ),
			),
			'woocommerce'  => array(
				'label' => __( 'WooCommerce Bridge', 'shadcn-blocks' ),
				'value' => class_exists( 'WooCommerce' ) ? __( 'Active', 'shadcn-blocks' ) : __( 'Inactive (zero overhead)', 'shadcn-blocks' ),
			),
		),
	);

	return $info;
}
add_filter( 'debug_information', 'shadcn_blocks_site_health_debug_info' );
