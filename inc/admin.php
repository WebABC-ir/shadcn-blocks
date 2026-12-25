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
			'post_type'      => 'shadcn_conversion',
			'posts_per_page' => 50,
			'post_status'    => array( 'publish', 'draft', 'pending', 'future' ),
			'orderby'        => 'modified',
			'order'          => 'DESC',
		)
	);

	$entries = get_posts(
		array(
			'post_type'      => 'shadcn_form_entry',
			'posts_per_page' => 20,
			'post_status'    => 'publish',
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
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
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

		<!-- TAB 1: BLOCKS -->
		<section class="bcx-admin__panel<?php echo 'blocks' === $active_tab ? ' is-active' : ''; ?>" data-panel="blocks">
			<?php
			$categories = array_values( array_unique( array_map( static fn( array $m ): string => (string) $m['category'], $catalog ) ) );
			?>
			<div class="bcx-admin__card" style="display:flex;flex-direction:column;gap:0.75rem;">
				<div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;">
					<input type="search" id="bcx-block-search" class="bcx-input" style="max-width:320px;" placeholder="<?php echo esc_attr( sprintf( __( 'Search %d blocks by name or category...', 'shadcn-blocks' ), count( $catalog ) ) ); ?>" />
					<div style="display:flex;gap:0.5rem;">
						<button type="button" class="bcx-btn bcx-btn--secondary" data-bulk-blocks="1"><?php esc_html_e( 'Enable All', 'shadcn-blocks' ); ?></button>
						<button type="button" class="bcx-btn bcx-btn--outline" data-bulk-blocks="0"><?php esc_html_e( 'Disable All', 'shadcn-blocks' ); ?></button>
					</div>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:0.4rem;" id="bcx-cat-filters">
					<button type="button" class="bcx-btn bcx-btn--sm" data-cat-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'shadcn-blocks' ); ?></button>
					<?php foreach ( $categories as $cat ) : ?>
						<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-cat-filter="<?php echo esc_attr( $cat ); ?>" aria-pressed="false"><?php echo esc_html( ucfirst( $cat ) ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="bcx-admin__grid-3" id="bcx-blocks-grid">
				<?php foreach ( $catalog as $slug => $meta ) : ?>
					<?php $is_on = ! empty( $enabled_blocks[ $slug ] ); ?>
					<div class="bcx-block-card" data-block-card="<?php echo esc_attr( strtolower( $meta['title'] . ' ' . $slug . ' ' . $meta['category'] ) ); ?>" data-block-cat="<?php echo esc_attr( (string) $meta['category'] ); ?>">
						<div>
							<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-block-end:0.35rem;">
								<strong style="font-size:0.9375rem;"><?php echo esc_html( (string) $meta['title'] ); ?></strong>
								<button type="button" class="bcx-switch bcx-block-toggle" role="switch" aria-checked="<?php echo $is_on ? 'true' : 'false'; ?>" data-slug="<?php echo esc_attr( $slug ); ?>" aria-label="<?php echo esc_attr( (string) $meta['title'] ); ?>">
									<span class="bcx-switch__thumb"></span>
								</button>
							</div>
							<p style="margin:0;font-size:0.8125rem;color:var(--muted-foreground);"><?php echo esc_html( (string) $meta['description'] ); ?></p>
						</div>
						<?php
						$block_css_file = SHADCN_BLOCKS_DIR . '/build/blocks/' . $slug . '/style.css';
						$css_label      = file_exists( $block_css_file )
							? number_format( (int) filesize( $block_css_file ) / 1024, 2 ) . ' KB'
							: '0 B';
						?>
						<div style="display:flex;gap:0.4rem;flex-wrap:wrap;align-items:center;">
							<span class="bcx-badge"><?php echo esc_html( ucfirst( (string) $meta['category'] ) ); ?></span>
							<span class="bcx-badge"><?php echo esc_html( 'CSS: ' . $css_label ); ?></span>
							<span class="bcx-badge"><?php echo esc_html( 'JS: ' . (string) $meta['js_budget'] ); ?></span>
							<code style="font-size:0.7rem;color:var(--muted-foreground);">shadcn-blocks/<?php echo esc_html( $slug ); ?></code>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- TAB 2: SHADCN STYLES & TOKENS -->
		<section class="bcx-admin__panel<?php echo 'styles' === $active_tab ? ' is-active' : ''; ?>" data-panel="styles">
			<div class="bcx-admin__grid-2">
				<div class="bcx-admin__card">
					<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Official Shadcn Structural Styles', 'shadcn-blocks' ); ?></h2>
					<p style="font-size:0.8125rem;color:var(--muted-foreground);margin-bottom:1rem;"><?php esc_html_e( 'Structural styles transform border-radius, density, control heights, elevation, and typography accents across all blocks.', 'shadcn-blocks' ); ?></p>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<?php foreach ( $styles as $slug => $st ) : ?>
							<button type="button" class="bcx-style-card bcx-style-pick" data-style="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo ( $active_style === $slug ) ? 'true' : 'false'; ?>">
								<div style="display:flex;justify-content:space-between;align-items:center;width:100%;">
									<strong><?php echo esc_html( $st['label'] ); ?></strong>
									<span class="bcx-badge"><?php echo esc_html( $st['tagline'] ); ?></span>
								</div>
								<span style="font-size:0.75rem;color:var(--muted-foreground);"><?php echo esc_html( $st['description'] ); ?></span>
								<span style="font-size:0.7rem;color:var(--muted-foreground);"><?php echo esc_html( sprintf( __( 'Radius: %1$s · Density: %2$s', 'shadcn-blocks' ), $st['radius'], $st['density'] ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="bcx-admin__card">
					<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Live Style Preview', 'shadcn-blocks' ); ?></h2>
					<div id="bcx-live-preview" class="bcx-preview-box" data-shadcn-style="<?php echo esc_attr( $active_style ); ?>" data-theme-palette="<?php echo esc_attr( (string) $settings['palette'] ); ?>">
						<div style="display:flex;justify-content:space-between;align-items:center;margin-block-end:0.75rem;">
							<span class="bcx-badge bcx-badge--primary"><?php echo esc_html( ucfirst( $active_style ) ); ?></span>
							<span style="font-size:0.75rem;color:var(--muted-foreground);"><?php esc_html_e( 'Zero React Frontend', 'shadcn-blocks' ); ?></span>
						</div>
						<h3 style="margin:0 0 0.25rem;font-size:1.05rem;"><?php esc_html_e( 'Deploy faster with Shadcn', 'shadcn-blocks' ); ?></h3>
						<p style="margin:0 0 1rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Switch between Vega, Nova, Maia, Lyra, Mira, and Luma to preview geometry and density live.', 'shadcn-blocks' ); ?></p>
						<div style="display:flex;flex-direction:column;gap:0.65rem;margin-block-end:1rem;">
							<input type="text" class="bcx-input" value="team@webabc.dev" readonly />
							<div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
								<span class="bcx-btn"><?php esc_html_e( 'Primary Action', 'shadcn-blocks' ); ?></span>
								<span class="bcx-btn bcx-btn--outline"><?php esc_html_e( 'Secondary', 'shadcn-blocks' ); ?></span>
							</div>
						</div>
					</div>

					<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

					<div style="display:grid;gap:0.85rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Color Palette (Standalone Mode)', 'shadcn-blocks' ); ?></span>
							<select id="bcx-palette" class="bcx-select">
								<?php foreach ( $palettes as $p_slug => $p_meta ) : ?>
									<option value="<?php echo esc_attr( $p_slug ); ?>" <?php selected( $settings['palette'], $p_slug ); ?>><?php echo esc_html( $p_meta['label'] ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Color Mode', 'shadcn-blocks' ); ?></span>
							<select id="bcx-color-mode" class="bcx-select">
								<option value="system" <?php selected( $settings['color_mode'], 'system' ); ?>><?php esc_html_e( 'System Auto', 'shadcn-blocks' ); ?></option>
								<option value="light" <?php selected( $settings['color_mode'], 'light' ); ?>><?php esc_html_e( 'Light', 'shadcn-blocks' ); ?></option>
								<option value="dark" <?php selected( $settings['color_mode'], 'dark' ); ?>><?php esc_html_e( 'Dark', 'shadcn-blocks' ); ?></option>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Radius Override (optional, blank = use style default)', 'shadcn-blocks' ); ?></span>
							<select id="bcx-radius" class="bcx-select">
								<option value="" <?php selected( $settings['radius'], '' ); ?>><?php esc_html_e( 'Use Active Style Default', 'shadcn-blocks' ); ?></option>
								<option value="0rem" <?php selected( $settings['radius'], '0rem' ); ?>>0rem (Sharp)</option>
								<option value="0.3rem" <?php selected( $settings['radius'], '0.3rem' ); ?>>0.3rem</option>
								<option value="0.5rem" <?php selected( $settings['radius'], '0.5rem' ); ?>>0.5rem</option>
								<option value="0.75rem" <?php selected( $settings['radius'], '0.75rem' ); ?>>0.75rem</option>
								<option value="1rem" <?php selected( $settings['radius'], '1rem' ); ?>>1rem</option>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Paste ui.shadcn.com CSS Variables (:root / .dark)', 'shadcn-blocks' ); ?></span>
							<textarea id="bcx-css-import" class="bcx-textarea" rows="3" placeholder=":root { --primary: 221.2 83.2% 53.3%; }"></textarea>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Editor Canvas Width Override (e.g. 1200px, blank = theme default)', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-editor-width" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['editor_canvas_width'] ?? '' ) ); ?>" placeholder="1280px" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Global Custom CSS (sitewide :root variables, utility classes & @keyframes)', 'shadcn-blocks' ); ?></span>
							<textarea id="bcx-global-css" class="bcx-textarea" rows="4" placeholder=".gs-highlight { background: var(--accent); }"><?php echo esc_textarea( (string) ( $settings['global_custom_css'] ?? '' ) ); ?></textarea>
						</label>
						<button type="button" class="bcx-btn" id="bcx-save-tokens-btn"><?php esc_html_e( 'Save Styles & Tokens', 'shadcn-blocks' ); ?></button>
					</div>
				</div>
			</div>
		</section>

		<!-- TAB 3: EXTENSIONS & GOVERNANCE -->
		<section class="bcx-admin__panel<?php echo 'extensions' === $active_tab ? ' is-active' : ''; ?>" data-panel="extensions">
			<div class="bcx-admin__card">
				<?php
				$mod_cats   = function_exists( 'shadcn_blocks_get_module_categories' ) ? shadcn_blocks_get_module_categories() : array( 'general' => __( 'Extensions', 'shadcn-blocks' ) );
				$mod_active = count( array_filter( $modules ) );
				?>
				<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;margin-block-end:1.25rem;">
					<div>
						<h2 style="margin:0;font-size:1.05rem;"><?php esc_html_e( 'Extension Modules', 'shadcn-blocks' ); ?></h2>
						<p style="margin:0.2rem 0 0;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Disabled modules incur zero PHP parse and zero frontend asset overhead.', 'shadcn-blocks' ); ?></p>
					</div>
					<div style="display:flex;gap:0.5rem;align-items:center;">
						<span class="bcx-badge bcx-badge--primary"><?php echo esc_html( sprintf( __( '%1$d / %2$d Active', 'shadcn-blocks' ), $mod_active, count( $mod_catalog ) ) ); ?></span>
						<span class="bcx-badge"><?php echo esc_html( sprintf( __( 'JIT Cache: %d', 'shadcn-blocks' ), (int) $jit_stats['transient_count'] ) ); ?></span>
					</div>
				</div>

				<?php foreach ( $mod_cats as $cat_key => $cat_label ) : ?>
					<?php
					$cat_items = array_filter( $mod_catalog, static fn( array $m ): bool => ( (string) ( $m['category'] ?? 'general' ) ) === $cat_key );
					if ( empty( $cat_items ) ) {
						continue;
					}
					?>
					<div class="bcx-cat-group">
						<h3 class="bcx-cat-group__title">
							<span><?php echo esc_html( $cat_label ); ?></span>
							<span class="bcx-badge"><?php echo (int) count( $cat_items ); ?></span>
						</h3>
						<div class="bcx-admin__grid-3">
							<?php foreach ( $cat_items as $m_slug => $m_meta ) : ?>
								<div class="bcx-block-card">
									<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.75rem;">
										<strong style="font-size:0.875rem;line-height:1.35;"><?php echo esc_html( (string) $m_meta['label'] ); ?></strong>
										<button type="button" class="bcx-switch bcx-module-toggle" role="switch" aria-checked="<?php echo ! empty( $modules[ $m_slug ] ) ? 'true' : 'false'; ?>" data-module="<?php echo esc_attr( $m_slug ); ?>" aria-label="<?php echo esc_attr( (string) $m_meta['label'] ); ?>">
											<span class="bcx-switch__thumb"></span>
										</button>
									</div>
									<p style="margin:0;font-size:0.78125rem;line-height:1.45;color:var(--muted-foreground);"><?php echo esc_html( (string) $m_meta['description'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="bcx-admin__card">
				<h2 style="margin:0 0 0.75rem;font-size:1.05rem;"><?php esc_html_e( 'Governance & Standalone Maintenance Mode', 'shadcn-blocks' ); ?></h2>
				<div style="margin-block-end:1.15rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;">
						<input type="checkbox" id="bcx-role-lock" <?php checked( ! empty( $settings['role_lock_non_admins'] ) ); ?> />
						<span><?php esc_html_e( 'Lock design & style panels for non-administrator roles (Content-Only Governance)', 'shadcn-blocks' ); ?></span>
					</label>
				</div>
				<div class="bcx-admin__grid-3" style="margin-bottom:1rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;">
						<input type="checkbox" id="bcx-maint-enabled" <?php checked( ! empty( $settings['maintenance_enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable Maintenance / Coming Soon Screen', 'shadcn-blocks' ); ?></span>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'HTTP Status Mode', 'shadcn-blocks' ); ?></span>
						<select id="bcx-maint-mode" class="bcx-select">
							<option value="503" <?php selected( $settings['maintenance_mode'] ?? '503', '503' ); ?>>503 Maintenance (Retry-After)</option>
							<option value="200" <?php selected( $settings['maintenance_mode'] ?? '503', '200' ); ?>>200 Coming Soon</option>
						</select>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Headline', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-maint-title" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['maintenance_title'] ?? '' ) ); ?>" />
					</label>
				</div>
				<label style="display:block;margin-bottom:1rem;">
					<span class="bcx-label"><?php esc_html_e( 'Message', 'shadcn-blocks' ); ?></span>
					<input type="text" id="bcx-maint-msg" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['maintenance_message'] ?? '' ) ); ?>" />
				</label>
				<button type="button" class="bcx-btn" id="bcx-save-gov-btn"><?php esc_html_e( 'Save Extensions & Governance', 'shadcn-blocks' ); ?></button>
			</div>
		</section>

		<!-- TAB: CONVERSIONS -->
		<section class="bcx-admin__panel<?php echo 'conversions' === $active_tab ? ' is-active' : ''; ?>" data-panel="conversions">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<div>
						<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'Conversions (Popups, Slide-ins, Banners & In-Content)', 'shadcn-blocks' ); ?></h2>
						<p style="margin:0.25rem 0 0;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Zero-bloat native <dialog> popups and logical LTR/RTL slide-ins with scheduling, UTM/referrer targeting, and local beacon counters.', 'shadcn-blocks' ); ?></p>
					</div>
					<div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
						<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( admin_url( 'edit.php?post_type=shadcn_conversion' ) ); ?>"><?php esc_html_e( 'Manage All', 'shadcn-blocks' ); ?></a>
						<a class="bcx-btn" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=shadcn_conversion' ) ); ?>"><?php esc_html_e( 'Add New Conversion', 'shadcn-blocks' ); ?></a>
					</div>
				</div>
				<table class="bcx-admin__table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Title', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Type', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Trigger', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Target', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Status', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Impressions / Conversions', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'shadcn-blocks' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $conversions ) ) : ?>
							<tr><td colspan="7" style="color:var(--muted-foreground);"><?php esc_html_e( 'No conversions created yet. Click "Add New Conversion" to create your first popup, slide-in, or banner.', 'shadcn-blocks' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $conversions as $conv ) : ?>
								<?php
								$c_type = (string) get_post_meta( $conv->ID, '_bcx_conv_type', true ) ?: 'popup';
								$c_trig = (string) get_post_meta( $conv->ID, '_bcx_conv_trigger', true ) ?: 'time';
								$c_targ = (string) get_post_meta( $conv->ID, '_bcx_conv_target', true ) ?: 'all';
								$c_imp  = (int) get_post_meta( $conv->ID, '_bcx_conv_impressions', true );
								$c_hit  = (int) get_post_meta( $conv->ID, '_bcx_conv_conversions', true );
								$c_cvr  = $c_imp > 0 ? number_format( ( $c_hit / $c_imp ) * 100, 1 ) . '%' : '—';
								?>
								<tr>
									<td><strong><a href="<?php echo esc_url( (string) get_edit_post_link( $conv->ID ) ); ?>"><?php echo esc_html( $conv->post_title ?: __( '(Untitled)', 'shadcn-blocks' ) ); ?></a></strong></td>
									<td><span class="bcx-badge"><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_type ) ) ); ?></span></td>
									<td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_trig ) ) ); ?></td>
									<td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_targ ) ) ); ?></td>
									<td><span class="bcx-badge <?php echo 'publish' === $conv->post_status ? 'bcx-badge--primary' : ''; ?>"><?php echo esc_html( ucfirst( $conv->post_status ) ); ?></span></td>
									<td><?php echo esc_html( sprintf( '%d / %d (%s)', $c_imp, $c_hit, $c_cvr ) ); ?></td>
									<td><a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( (string) get_edit_post_link( $conv->ID ) ); ?>"><?php esc_html_e( 'Edit', 'shadcn-blocks' ); ?></a></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</section>

		<!-- TAB 4: FORMS & ENTRIES -->
		<section class="bcx-admin__panel<?php echo 'forms' === $active_tab ? ' is-active' : ''; ?>" data-panel="forms">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'Form Configuration & Recent Entries', 'shadcn-blocks' ); ?></h2>
					<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( $export_url ); ?>"><?php esc_html_e( 'Export CSV', 'shadcn-blocks' ); ?></a>
				</div>
				<div class="bcx-admin__grid-3" style="margin-block-end:1.25rem;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Default Recipient Email', 'shadcn-blocks' ); ?></span>
						<input type="email" id="bcx-form-email" class="bcx-input" value="<?php echo esc_attr( (string) $settings['form_default_email'] ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Anti-Spam Provider', 'shadcn-blocks' ); ?></span>
						<select id="bcx-captcha-provider" class="bcx-select">
							<option value="none" <?php selected( $settings['captcha_provider'], 'none' ); ?>><?php esc_html_e( 'Built-in Honeypot + Rate Limit', 'shadcn-blocks' ); ?></option>
							<option value="turnstile" <?php selected( $settings['captcha_provider'], 'turnstile' ); ?>>Cloudflare Turnstile</option>
							<option value="hcaptcha" <?php selected( $settings['captcha_provider'], 'hcaptcha' ); ?>>hCaptcha</option>
							<option value="recaptcha" <?php selected( $settings['captcha_provider'], 'recaptcha' ); ?>>Google reCAPTCHA</option>
						</select>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Captcha Site Key (optional)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-captcha-key" class="bcx-input" value="<?php echo esc_attr( (string) $settings['captcha_site_key'] ); ?>" />
					</label>
				</div>
				<button type="button" class="bcx-btn" id="bcx-save-forms-btn" style="margin-bottom:1.25rem;"><?php esc_html_e( 'Save Form Settings', 'shadcn-blocks' ); ?></button>

				<table class="bcx-admin__table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'ID', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Submission Title', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Date', 'shadcn-blocks' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $entries ) ) : ?>
							<tr><td colspan="3" style="color:var(--muted-foreground);"><?php esc_html_e( 'No form submissions recorded yet.', 'shadcn-blocks' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $entries as $entry ) : ?>
								<tr>
									<td>#<?php echo esc_html( (string) $entry->ID ); ?></td>
									<td><?php echo esc_html( $entry->post_title ); ?></td>
									<td><?php echo esc_html( get_the_date( 'Y-m-d H:i', $entry ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</section>

		<!-- TAB 4B: WOOKIT -->
		<section class="bcx-admin__panel<?php echo 'shopkit' === $active_tab ? ' is-active' : ''; ?>" data-panel="shopkit">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'WooCommerce WooKit Settings', 'shadcn-blocks' ); ?></h2>
					<div style="display:flex;gap:0.5rem;">
						<span class="bcx-badge <?php echo $wc_active ? 'bcx-badge--primary' : ''; ?>"><?php echo $wc_active ? esc_html__( 'WooCommerce Active', 'shadcn-blocks' ) : esc_html__( 'WooCommerce Inactive', 'shadcn-blocks' ); ?></span>
						<span class="bcx-badge"><?php echo ! empty( $modules['shop-kit'] ) ? esc_html__( 'Module Enabled', 'shadcn-blocks' ) : esc_html__( 'Module Disabled', 'shadcn-blocks' ); ?></span>
					</div>
				</div>
				<?php if ( ! $wc_active ) : ?>
					<p style="margin:0 0 1rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Options saved here take effect automatically once WooCommerce is active and the shop-kit module is enabled.', 'shadcn-blocks' ); ?></p>
				<?php endif; ?>

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Dynamic Cart & Checkout Notice', 'shadcn-blocks' ); ?></h3>
				<div style="display:grid;gap:0.85rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-notice-enabled" <?php checked( ! empty( $sk_notice['enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable dynamic cart/checkout notice banner', 'shadcn-blocks' ); ?></span>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Message (use {remaining} for dynamic amount left to reach Max Subtotal)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-notice-message" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['message'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add {remaining} more for free shipping!', 'shadcn-blocks' ); ?>" />
					</label>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Min Subtotal (0 = no minimum)', 'shadcn-blocks' ); ?></span>
							<input type="number" step="0.01" min="0" id="bcx-sk-notice-min" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['min_subtotal'] ?? 0 ) ); ?>" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Max Subtotal (threshold for {remaining})', 'shadcn-blocks' ); ?></span>
							<input type="number" step="0.01" min="0" id="bcx-sk-notice-max" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['max_subtotal'] ?? 0 ) ); ?>" />
						</label>
					</div>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'CTA Label (optional)', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-sk-notice-cta-label" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['cta_label'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Continue shopping', 'shadcn-blocks' ); ?>" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'CTA URL (optional)', 'shadcn-blocks' ); ?></span>
							<input type="url" id="bcx-sk-notice-cta-url" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['cta_url'] ?? '' ) ); ?>" placeholder="/shop/" />
						</label>
					</div>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( '1-Click Checkout Order Bump', 'shadcn-blocks' ); ?></h3>
				<div style="display:grid;gap:0.85rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-bump-enabled" <?php checked( ! empty( $sk_bump['enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable 1-click order bump above the Place Order button', 'shadcn-blocks' ); ?></span>
					</label>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Bump Product', 'shadcn-blocks' ); ?></span>
							<?php if ( ! empty( $sk_products ) ) : ?>
								<select id="bcx-sk-bump-product" class="bcx-select">
									<option value="0"><?php esc_html_e( '— Select product —', 'shadcn-blocks' ); ?></option>
									<?php foreach ( $sk_products as $p ) : ?>
										<option value="<?php echo esc_attr( (string) $p->ID ); ?>" <?php selected( absint( $sk_bump['product_id'] ?? 0 ), $p->ID ); ?>><?php echo esc_html( $p->post_title . ' (#' . $p->ID . ')' ); ?></option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<input type="number" min="0" id="bcx-sk-bump-product" class="bcx-input" value="<?php echo esc_attr( (string) absint( $sk_bump['product_id'] ?? 0 ) ); ?>" placeholder="<?php esc_attr_e( 'Product ID', 'shadcn-blocks' ); ?>" />
							<?php endif; ?>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Badge Label', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-sk-bump-badge" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_bump['badge'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'One-Time Offer', 'shadcn-blocks' ); ?>" />
						</label>
					</div>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Headline (blank = Add {Product Name} to your order)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-bump-headline" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_bump['headline'] ?? '' ) ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Short Description (blank = product short description)', 'shadcn-blocks' ); ?></span>
						<textarea id="bcx-sk-bump-desc" class="bcx-textarea" rows="2"><?php echo esc_textarea( (string) ( $sk_bump['description'] ?? '' ) ); ?></textarea>
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Custom Add-to-Cart Button Text', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Simple Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-simple" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['simple'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add to cart', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Variable Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-variable" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['variable'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Select options', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Single Product Page', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-single" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['single'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add to cart', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Grouped Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-grouped" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['grouped'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'View products', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'External Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-external" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['external'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Buy product', 'shadcn-blocks' ); ?>" />
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Variations, Swatches & Snackbar Notices', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;align-items:center;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Variable Product Price Format', 'shadcn-blocks' ); ?></span>
						<select id="bcx-sk-var-price" class="bcx-select">
							<option value="range" <?php selected( $sk_var_price, 'range' ); ?>><?php esc_html_e( 'Default Range ($10 – $50)', 'shadcn-blocks' ); ?></option>
							<option value="low" <?php selected( $sk_var_price, 'low' ); ?>><?php esc_html_e( 'Lowest Only (From $10)', 'shadcn-blocks' ); ?></option>
							<option value="high" <?php selected( $sk_var_price, 'high' ); ?>><?php esc_html_e( 'Highest Only (Up to $50)', 'shadcn-blocks' ); ?></option>
						</select>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-swatches-enabled" <?php checked( $sk_swatches ); ?> />
						<span><?php esc_html_e( 'Zero-jQuery Variation Swatches', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-snackbar-enabled" <?php checked( $sk_snackbar ); ?> />
						<span><?php esc_html_e( 'Floating OKLCH Snackbar Notices', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-catalog-mode" <?php checked( $sk_catalog ); ?> />
						<span><?php esc_html_e( 'Catalog mode (hide purchase actions)', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-show-variations" <?php checked( $sk_variations ); ?> />
						<span><?php esc_html_e( 'Show single variations in the catalog', 'shadcn-blocks' ); ?></span>
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Checkout Field Manager Lite', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-company" <?php checked( ! empty( $sk_checkout['hide_company'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Company field', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-address2" <?php checked( ! empty( $sk_checkout['hide_address_2'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Address Line 2', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-phone" <?php checked( ! empty( $sk_checkout['hide_phone'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Billing Phone', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-opt-phone" <?php checked( ! empty( $sk_checkout['optional_phone'] ) ); ?> />
						<span><?php esc_html_e( 'Make Phone Optional', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-notes" <?php checked( ! empty( $sk_checkout['hide_order_notes'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Order Notes', 'shadcn-blocks' ); ?></span>
					</label>
				</div>

				<button type="button" class="bcx-btn" id="bcx-save-shopkit-btn"><?php esc_html_e( 'Save WooKit Settings', 'shadcn-blocks' ); ?></button>
			</div>
		</section>

		<!-- TAB 5: MCP, ABILITIES & WP-CLI -->
		<section class="bcx-admin__panel<?php echo 'mcp' === $active_tab ? ' is-active' : ''; ?>" data-panel="mcp">
			<div class="bcx-admin__card">
				<?php
				$mcp_merged   = function_exists( 'shadcn_blocks_mcp_is_merged' ) && shadcn_blocks_mcp_is_merged();
				$mcp_tools    = function_exists( 'shadcn_blocks_mcp_tools' ) ? shadcn_blocks_mcp_tools() : array();
				$mcp_endpoint = $mcp_merged ? esc_url_raw( rest_url( 'shadcn/v1/mcp' ) ) : ( $rest_base . '/mcp' );
				?>
				<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'WordPress Abilities API, MCP Server & WP-CLI', 'shadcn-blocks' ); ?></h2>
				<p>
					<strong><?php echo $mcp_merged ? esc_html__( 'Unified MCP JSON-RPC 2.0 Endpoint (Theme + Blocks Merged):', 'shadcn-blocks' ) : esc_html__( 'MCP JSON-RPC 2.0 Endpoint:', 'shadcn-blocks' ); ?></strong>
					<code>POST <?php echo esc_html( $mcp_endpoint ); ?></code>
					<?php if ( $mcp_merged ) : ?>
						<span style="display:block;margin-top:0.25rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php echo esc_html( sprintf( __( 'Both Shadcn WP Theme and Shadcn WP Blocks are active — their MCP servers are automatically merged into one unified server exposing all %1$d tools. Alias endpoint: %2$s', 'shadcn-blocks' ), count( $mcp_tools ), $rest_base . '/mcp' ) ); ?></span>
					<?php endif; ?>
				</p>
				<p><strong><?php esc_html_e( 'WP Abilities API:', 'shadcn-blocks' ); ?></strong>
					<span class="bcx-badge"><?php echo $abilities_active ? esc_html__( 'Active (WP 6.9+)', 'shadcn-blocks' ) : esc_html__( 'Unavailable', 'shadcn-blocks' ); ?></span>
				</p>
				<pre style="padding:1rem;background:var(--muted);border:1px solid var(--border);border-radius:var(--bcx-radius);overflow:auto;font-size:0.8125rem;">wp shadcn-blocks list
wp shadcn-blocks enable &lt;slug&gt;
wp shadcn-blocks disable &lt;slug&gt;
wp shadcn-blocks style &lt;vega|nova|maia|lyra|mira|luma&gt;
wp shadcn-blocks cache flush
wp shadcn-blocks export --file=shadcn-blocks.json
wp shadcn-blocks import shadcn-blocks.json</pre>
				<?php
				if ( function_exists( 'shadcn_blocks_render_mcp_installer' ) ) {
					shadcn_blocks_render_mcp_installer(
						array(
							'endpoint'      => $mcp_endpoint,
							'skills_url'    => $mcp_merged ? esc_url_raw( rest_url( 'shadcn/v1/skills.md' ) ) : ( $rest_base . '/skills.md' ),
							'skill_name'    => $mcp_merged ? 'shadcn-wp' : 'shadcn-wp-blocks',
							'server_name'   => $mcp_merged ? 'shadcn-wp' : 'shadcn-blocks',
							'merged'        => $mcp_merged,
							'tool_count'    => count( $mcp_tools ),
							'tools'         => $mcp_tools,
							'pass_rest_url' => $rest_base . '/mcp/app-password',
							'nonce'         => $nonce,
							'profile_url'   => admin_url( 'profile.php#application-passwords-section' ),
						)
					);
				}
				?>
			</div>
		</section>

		<!-- TAB 7: IMPORT / EXPORT -->
		<section class="bcx-admin__panel<?php echo 'io' === $active_tab ? ' is-active' : ''; ?>" data-panel="io">
			<div class="bcx-admin__card">
				<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Export / Import Configuration JSON', 'shadcn-blocks' ); ?></h2>
				<textarea id="bcx-io-json" class="bcx-textarea" rows="10"><?php echo esc_textarea( (string) wp_json_encode( array( 'settings' => $settings, 'blocks' => $enabled_blocks, 'modules' => $modules ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ); ?></textarea>
				<div style="margin-top:0.75rem;display:flex;gap:0.5rem;">
					<button type="button" class="bcx-btn" id="bcx-import-json-btn"><?php esc_html_e( 'Import JSON', 'shadcn-blocks' ); ?></button>
				</div>
			</div>
		</section>
	</div>

	<script>
	(function() {
		var root = document.getElementById('bcx-admin-root');
		var restBase = <?php echo wp_json_encode( $rest_base ); ?>;
		var nonce = <?php echo wp_json_encode( $nonce ); ?>;
		var notice = document.getElementById('bcx-toast-bar');
		var activeStyle = <?php echo wp_json_encode( $active_style ); ?>;

		function notify(msg) {
			notice.querySelector('p').textContent = msg;
			notice.style.display = 'block';
			setTimeout(function() { notice.style.display = 'none'; }, 3500);
		}

		function api(path, method, body) {
			return fetch(restBase + path, {
				method: method || 'GET',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
				body: body ? JSON.stringify(body) : undefined
			}).then(function(r) { return r.json(); });
		}

		function syncSubmenuHighlight(tabKey) {
			var menu = document.getElementById('toplevel_page_shadcn-blocks');
			if (!menu) return;
			var targetHref = tabKey === 'blocks' ? 'admin.php?page=shadcn-blocks' : 'admin.php?page=shadcn-blocks&tab=' + tabKey;
			menu.querySelectorAll('.wp-submenu li').forEach(function(li) {
				var a = li.querySelector('a');
				if (!a) return;
				var href = a.getAttribute('href') || '';
				var isMatch = (tabKey === 'blocks')
					? (href === 'admin.php?page=shadcn-blocks' || href === 'shadcn-blocks')
					: (href.indexOf('tab=' + tabKey) !== -1 || href === targetHref);
				li.classList.toggle('current', isMatch);
				a.classList.toggle('current', isMatch);
				if (isMatch) a.setAttribute('aria-current', 'page');
				else a.removeAttribute('aria-current');
			});
		}
		syncSubmenuHighlight(<?php echo wp_json_encode( $active_tab ); ?>);

		root.querySelectorAll('.bcx-admin__tab').forEach(function(tab) {
			tab.addEventListener('click', function() {
				root.querySelectorAll('.bcx-admin__tab').forEach(function(t) { t.setAttribute('aria-selected', 'false'); });
				root.querySelectorAll('.bcx-admin__panel').forEach(function(p) { p.classList.remove('is-active'); });
				tab.setAttribute('aria-selected', 'true');
				var panel = root.querySelector('[data-panel="' + tab.dataset.tab + '"]');
				if (panel) panel.classList.add('is-active');
				syncSubmenuHighlight(tab.dataset.tab);
				if (window.history && window.history.replaceState) {
					var url = new URL(window.location.href);
					if (tab.dataset.tab === 'blocks') { url.searchParams.delete('tab'); }
					else { url.searchParams.set('tab', tab.dataset.tab); }
					window.history.replaceState({}, '', url.toString());
				}
			});
		});

		var searchInput = document.getElementById('bcx-block-search');
		var activeCat = 'all';
		function applyBlockFilters() {
			var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
			root.querySelectorAll('[data-block-card]').forEach(function(card) {
				var matchQ = !q || card.dataset.blockCard.indexOf(q) !== -1;
				var matchC = activeCat === 'all' || card.dataset.blockCat === activeCat;
				card.style.display = (matchQ && matchC) ? '' : 'none';
			});
		}
		if (searchInput) {
			searchInput.addEventListener('input', applyBlockFilters);
		}
		root.querySelectorAll('[data-cat-filter]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				activeCat = btn.dataset.catFilter;
				root.querySelectorAll('[data-cat-filter]').forEach(function(b) {
					var on = b === btn;
					b.setAttribute('aria-pressed', on ? 'true' : 'false');
					b.classList.toggle('bcx-btn--outline', !on);
				});
				applyBlockFilters();
			});
		});

		root.querySelectorAll('.bcx-block-toggle').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var next = btn.getAttribute('aria-checked') !== 'true';
				btn.setAttribute('aria-checked', next ? 'true' : 'false');
				api('/blocks', 'POST', { blocks: { [btn.dataset.slug]: next } }).then(function() {
					notify('Block state updated.');
				});
			});
		});

		root.querySelectorAll('[data-bulk-blocks]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var enable = btn.dataset.bulkBlocks === '1';
				var payload = {};
				root.querySelectorAll('.bcx-block-toggle').forEach(function(sw) {
					sw.setAttribute('aria-checked', enable ? 'true' : 'false');
					payload[sw.dataset.slug] = enable;
				});
				api('/blocks', 'POST', { blocks: payload }).then(function() {
					notify('All blocks updated.');
				});
			});
		});

		root.querySelectorAll('.bcx-style-pick').forEach(function(card) {
			card.addEventListener('click', function() {
				activeStyle = card.dataset.style;
				root.querySelectorAll('.bcx-style-pick').forEach(function(c) { c.setAttribute('aria-pressed', 'false'); });
				card.setAttribute('aria-pressed', 'true');
				var preview = document.getElementById('bcx-live-preview');
				if (preview) {
					preview.setAttribute('data-shadcn-style', activeStyle);
					var badge = preview.querySelector('.bcx-badge--primary');
					if (badge) badge.textContent = activeStyle.charAt(0).toUpperCase() + activeStyle.slice(1);
				}
				root.setAttribute('data-shadcn-style', activeStyle);
			});
		});

		var paletteSel = document.getElementById('bcx-palette');
		if (paletteSel) {
			paletteSel.addEventListener('change', function() {
				var preview = document.getElementById('bcx-live-preview');
				if (preview) preview.setAttribute('data-theme-palette', paletteSel.value);
				root.setAttribute('data-theme-palette', paletteSel.value);
			});
		}

		document.getElementById('bcx-save-tokens-btn').addEventListener('click', function() {
			api('/settings', 'POST', {
				settings: {
					style_preset: activeStyle,
					palette: document.getElementById('bcx-palette').value,
					color_mode: document.getElementById('bcx-color-mode').value,
					radius: document.getElementById('bcx-radius').value,
					editor_canvas_width: document.getElementById('bcx-editor-width').value,
					global_custom_css: document.getElementById('bcx-global-css').value
				},
				css: document.getElementById('bcx-css-import').value
			}).then(function() { notify('Shadcn style & tokens saved.'); });
		});

		root.querySelectorAll('.bcx-module-toggle').forEach(function(sw) {
			sw.addEventListener('click', function() {
				var next = sw.getAttribute('aria-checked') !== 'true';
				sw.setAttribute('aria-checked', next ? 'true' : 'false');
			});
		});

		document.getElementById('bcx-save-gov-btn').addEventListener('click', function() {
			var mods = {};
			root.querySelectorAll('.bcx-module-toggle').forEach(function(sw) {
				mods[sw.dataset.module] = sw.getAttribute('aria-checked') === 'true';
			});
			api('/settings', 'POST', {
				modules: mods,
				settings: {
					role_lock_non_admins: document.getElementById('bcx-role-lock').checked,
					maintenance_enabled: document.getElementById('bcx-maint-enabled').checked,
					maintenance_mode: document.getElementById('bcx-maint-mode').value,
					maintenance_title: document.getElementById('bcx-maint-title').value,
					maintenance_message: document.getElementById('bcx-maint-msg').value
				}
			}).then(function() { notify('Extensions & governance saved.'); });
		});

		document.getElementById('bcx-save-forms-btn').addEventListener('click', function() {
			api('/settings', 'POST', {
				settings: {
					form_default_email: document.getElementById('bcx-form-email').value,
					captcha_provider: document.getElementById('bcx-captcha-provider').value,
					captcha_site_key: document.getElementById('bcx-captcha-key').value
				}
			}).then(function() { notify('Form settings saved.'); });
		});

		var skSaveBtn = document.getElementById('bcx-save-shopkit-btn');
		if (skSaveBtn) {
			skSaveBtn.addEventListener('click', function() {
				api('/shop-kit', 'POST', {
					cart_notice: {
						enabled: document.getElementById('bcx-sk-notice-enabled').checked,
						message: document.getElementById('bcx-sk-notice-message').value,
						min_subtotal: parseFloat(document.getElementById('bcx-sk-notice-min').value || '0') || 0,
						max_subtotal: parseFloat(document.getElementById('bcx-sk-notice-max').value || '0') || 0,
						cta_label: document.getElementById('bcx-sk-notice-cta-label').value,
						cta_url: document.getElementById('bcx-sk-notice-cta-url').value
					},
					order_bump: {
						enabled: document.getElementById('bcx-sk-bump-enabled').checked,
						product_id: parseInt(document.getElementById('bcx-sk-bump-product').value || '0', 10) || 0,
						badge: document.getElementById('bcx-sk-bump-badge').value,
						headline: document.getElementById('bcx-sk-bump-headline').value,
						description: document.getElementById('bcx-sk-bump-desc').value
					},
					atc_text: {
						simple: document.getElementById('bcx-sk-atc-simple').value,
						variable: document.getElementById('bcx-sk-atc-variable').value,
						single: document.getElementById('bcx-sk-atc-single').value,
						grouped: document.getElementById('bcx-sk-atc-grouped').value,
						external: document.getElementById('bcx-sk-atc-external').value
					},
					variation_price: document.getElementById('bcx-sk-var-price').value,
					swatches_enabled: document.getElementById('bcx-sk-swatches-enabled').checked,
					snackbar_enabled: document.getElementById('bcx-sk-snackbar-enabled').checked,
					catalog_mode: document.getElementById('bcx-sk-catalog-mode').checked,
					show_variations: document.getElementById('bcx-sk-show-variations').checked,
					checkout_fields: {
						hide_company: document.getElementById('bcx-sk-cf-company').checked,
						hide_address_2: document.getElementById('bcx-sk-cf-address2').checked,
						hide_phone: document.getElementById('bcx-sk-cf-phone').checked,
						optional_phone: document.getElementById('bcx-sk-cf-opt-phone').checked,
						hide_order_notes: document.getElementById('bcx-sk-cf-notes').checked
					}
				}).then(function() { notify('WooKit settings saved.'); });
			});
		}

		document.getElementById('bcx-purge-cache-btn').addEventListener('click', function() {
			api('/cache/purge', 'POST', {}).then(function() { notify('JIT CSS cache purged.'); });
		});

		document.getElementById('bcx-import-json-btn').addEventListener('click', function() {
			try {
				var data = JSON.parse(document.getElementById('bcx-io-json').value);
				api('/settings', 'POST', data).then(function() { notify('Configuration imported. Reloading...'); setTimeout(function() { location.reload(); }, 800); });
			} catch (err) {
				notify('Invalid JSON payload.');
			}
		});
	})();
	</script>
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
