<?php
/**
 * Block Catalog & Extension Module Registry.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical catalog of all 30 companion & standalone blocks.
 *
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_get_block_catalog(): array {
	return array(
		'section'             => array(
			'title'       => __( 'Section / Container', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Universal container with max-width, surfaces, sticky mode, and clickable card links.', 'shadcn-blocks' ),
		),
		'row'                 => array(
			'title'       => __( 'Multi-Column Row', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Responsive CSS Grid row with 1-6 columns, custom ratios, and mobile order reversal.', 'shadcn-blocks' ),
		),
		'split-content'       => array(
			'title'       => __( 'Split Content', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Two-column media + nested blocks layout with logical start/end alignment.', 'shadcn-blocks' ),
		),
		'spacer'              => array(
			'title'       => __( 'Responsive Spacer', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Per-device vertical spacer with optional hairline divider.', 'shadcn-blocks' ),
		),
		'shape-divider'       => array(
			'title'       => __( 'SVG Shape Divider', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Multi-layer SVG section transition divider (wave, curve, tilt, triangle, mountains, zigzag).', 'shadcn-blocks' ),
		),
		'horizontal-scroller' => array(
			'title'       => __( 'Horizontal Scroller', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB / < 1 KB',
			'description' => __( 'Touch-friendly CSS scroll-snap track with optional prev/next controls.', 'shadcn-blocks' ),
		),
		'heading'             => array(
			'title'       => __( 'Advanced Heading', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB / < 1 KB',
			'description' => __( 'Semantic heading with eyebrow badge, gradient text, dynamic field binding, and optional typed animation.', 'shadcn-blocks' ),
		),
		'blockquote'          => array(
			'title'       => __( 'Blockquote', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Editorial pull-quote with border-start, card, or centered styles and author attribution.', 'shadcn-blocks' ),
		),
		'icon-list'           => array(
			'title'       => __( 'Icon List', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Multi-column Lucide icon list with semantic color tokens and optional subtext.', 'shadcn-blocks' ),
		),
		'icon'                => array(
			'title'       => __( 'Icon & Info Box', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '0 KB',
			'description' => __( '50+ inline Lucide icons or sanitized custom SVG with optional Info Box card.', 'shadcn-blocks' ),
		),
		'gallery'             => array(
			'title'       => __( 'Advanced Gallery', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '0 KB / ~1.5 KB',
			'description' => __( 'Grid, Masonry, or Carousel gallery with optional native dialog Lightbox.', 'shadcn-blocks' ),
		),
		'video-popup'         => array(
			'title'       => __( 'Video Popup', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '~1.2 KB',
			'description' => __( 'Poster thumbnail with lazy iframe injection inside a native dialog lightbox.', 'shadcn-blocks' ),
		),
		'slider'              => array(
			'title'       => __( 'Content Slider', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '~1.8 KB',
			'description' => __( 'Accessible InnerBlocks carousel with responsive slides-per-view, RTL arrows, and swipe.', 'shadcn-blocks' ),
		),
		'show-more'           => array(
			'title'       => __( 'Show More / Expand', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 1 KB',
			'description' => __( 'Collapsible content area with fade mask and smooth expand/collapse toggle.', 'shadcn-blocks' ),
		),
		'toast'               => array(
			'title'       => __( 'Toast / Notification', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 1.2 KB',
			'description' => __( 'Dismissible semantic toast triggered on click or page load in logical corners.', 'shadcn-blocks' ),
		),
		'table-of-contents'   => array(
			'title'       => __( 'Table of Contents', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB / < 1 KB',
			'description' => __( 'Auto-generated H2-H4 heading outline with anchor injection and optional scrollspy.', 'shadcn-blocks' ),
		),
		'search'              => array(
			'title'       => __( 'Command Search', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '~1.5 KB',
			'description' => __( 'Inline search or Cmd/Ctrl+K command palette querying WP REST search live.', 'shadcn-blocks' ),
		),
		'cta'                 => array(
			'title'       => __( 'Call to Action', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Conversion banner with eyebrow badge, headline, copy, and primary/secondary actions.', 'shadcn-blocks' ),
		),
		'testimonial'         => array(
			'title'       => __( 'Testimonials', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Grid or scroller of customer reviews with inline SVG star ratings and avatars.', 'shadcn-blocks' ),
		),
		'avatar-group'        => array(
			'title'       => __( 'Avatar Group', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Overlapping avatar stack with fallback initials, status dots, and overflow count.', 'shadcn-blocks' ),
		),
		'team-member'         => array(
			'title'       => __( 'Team / Author Profile', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Team profile or dynamic post author bio card with inline SVG social links.', 'shadcn-blocks' ),
		),
		'logo-cloud'          => array(
			'title'       => __( 'Logo Cloud & Marquee', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Client logos grid or pure-CSS infinite marquee respecting prefers-reduced-motion.', 'shadcn-blocks' ),
		),
		'countdown'           => array(
			'title'       => __( 'Countdown Timer', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '~1.2 KB',
			'description' => __( 'Fixed date or Evergreen localStorage countdown with expiry actions.', 'shadcn-blocks' ),
		),
		'counter'             => array(
			'title'       => __( 'Stat Counter & Ring', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '~1.1 KB',
			'description' => __( 'Scroll-triggered animated numeric counter with optional bar or SVG progress ring.', 'shadcn-blocks' ),
		),
		'social-share'        => array(
			'title'       => __( 'Social Share', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB / < 0.5 KB',
			'description' => __( 'Zero-tracking share links (X, LinkedIn, Facebook, WhatsApp, Telegram, Email) + Copy Link.', 'shadcn-blocks' ),
		),
		'query-grid'          => array(
			'title'       => __( 'Advanced Query Grid', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB / ~1.5 KB',
			'description' => __( 'Post/CPT query loop with live REST taxonomy filters and Load More pagination.', 'shadcn-blocks' ),
		),
		'timeline'            => array(
			'title'       => __( 'Vertical Timeline', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB',
			'description' => __( 'Chronological milestone timeline with start-aligned or alternating layout.', 'shadcn-blocks' ),
		),
		'form'                => array(
			'title'       => __( 'Form Builder', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '~1.5 KB',
			'description' => __( 'AJAX form builder with honeypot, email/DB entry storage, webhooks, and CSV export.', 'shadcn-blocks' ),
		),
		'login-form'          => array(
			'title'       => __( 'Login / Account Card', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '0 KB',
			'description' => __( 'Shadcn styled WordPress login card and logged-in user summary.', 'shadcn-blocks' ),
		),
		'map'                 => array(
			'title'       => __( 'Privacy-First Map', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB / < 0.5 KB',
			'description' => __( 'OpenStreetMap or Google Maps embed with optional zero-KB click-to-load facade.', 'shadcn-blocks' ),
		),
		'advanced-image'      => array(
			'title'       => __( 'Advanced Image & Mask', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '0 KB / ~1.1 KB',
			'description' => __( 'Image block with 10 CSS/SVG blob masks, overlays, hover filters, and optional lightbox.', 'shadcn-blocks' ),
		),
		'image-overlay'       => array(
			'title'       => __( 'Image Overlay Card', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '0 KB',
			'description' => __( 'Linked editorial media card with hover-reactive gradient overlay.', 'shadcn-blocks' ),
		),
		'enhanced-text'       => array(
			'title'       => __( 'Enhanced Editorial Text', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Multi-column editorial text with column rules, drop caps, and highlight box.', 'shadcn-blocks' ),
		),
		'features'            => array(
			'title'       => __( 'Features Showcase', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Multi-column product features and services showcase grid.', 'shadcn-blocks' ),
		),
		'steps'               => array(
			'title'       => __( 'Numbered Steps', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Horizontal or vertical numbered process steps and onboarding stepper.', 'shadcn-blocks' ),
		),
		'alert-dialog'        => array(
			'title'       => __( 'Alert Dialog', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 0.5 KB',
			'description' => __( 'Shadcn confirmation/destructive modal dialog with explicit Cancel/Continue.', 'shadcn-blocks' ),
		),
		'tooltip'             => array(
			'title'       => __( 'Tooltip', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '0 KB',
			'description' => __( 'Pure-CSS accessible hover and focus tooltip with logical placements.', 'shadcn-blocks' ),
		),
		'hover-card'          => array(
			'title'       => __( 'Hover Card', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '0 KB',
			'description' => __( 'Pure-CSS floating profile or link preview card on hover/focus.', 'shadcn-blocks' ),
		),
		'empty-state'         => array(
			'title'       => __( 'Empty State', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Shadcn empty-state card with icon, copy, and primary/secondary actions.', 'shadcn-blocks' ),
		),
		'data-table'          => array(
			'title'       => __( 'Data Table', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB / ~0.9 KB',
			'description' => __( 'Structured table with optional live search filtering, column sorting, and sticky header.', 'shadcn-blocks' ),
		),
		'toggle-group'        => array(
			'title'       => __( 'Toggle Group', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 0.5 KB',
			'description' => __( 'Single or multi-select segmented toggle buttons with optional panel reveal.', 'shadcn-blocks' ),
		),
		'code-block'          => array(
			'title'       => __( 'Code Block & Gist', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB / < 0.4 KB',
			'description' => __( 'Syntax-framed code block with language badge, copy button, or GitHub Gist embed.', 'shadcn-blocks' ),
		),
		'popup'               => array(
			'title'       => __( 'Popup / Trigger Modal', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 1 KB',
			'description' => __( 'InnerBlocks modal popup with Click, Delay, Scroll %, or Exit-Intent triggers & frequency cap.', 'shadcn-blocks' ),
		),
		'register-form'       => array(
			'title'       => __( 'Registration Form', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '< 0.8 KB',
			'description' => __( 'Front-end WordPress user registration card with honeypot and auto-login.', 'shadcn-blocks' ),
		),
		'dynamic-list'        => array(
			'title'       => __( 'Dynamic List & Repeater', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB',
			'description' => __( 'Render dynamic repeating lists from taxonomies, post meta, ACF repeaters, or Meta Box.', 'shadcn-blocks' ),
		),
		'pagination'          => array(
			'title'       => __( 'Shadcn Pagination', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB',
			'description' => __( 'Semantic archive pagination styled with Basecoat buttons and RTL-mirrored icons.', 'shadcn-blocks' ),
		),
		'menu-list'           => array(
			'title'       => __( 'Food / Service Menu List', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Restaurant or service pricing menu with badges and dotted price leaders.', 'shadcn-blocks' ),
		),
		'events'              => array(
			'title'       => __( 'Events & iCal Schedule', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Events schedule supporting manual items or cached external .ics iCal feeds.', 'shadcn-blocks' ),
		),
	);
}

/**
 * Default enabled state map for all blocks.
 *
 * @return array<string, bool>
 */
function shadcn_blocks_default_blocks_state(): array {
	$defaults = array();
	foreach ( array_keys( shadcn_blocks_get_block_catalog() ) as $slug ) {
		$defaults[ $slug ] = true;
	}
	return $defaults;
}

/**
 * Return current enabled/disabled map for all 30 blocks.
 *
 * @return array<string, bool>
 */
function shadcn_blocks_get_enabled_blocks(): array {
	$defaults = shadcn_blocks_default_blocks_state();
	$saved    = get_option( 'shadcn_blocks_enabled_blocks', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$out = array();
	foreach ( $defaults as $slug => $default_val ) {
		$out[ $slug ] = array_key_exists( $slug, $saved ) ? (bool) $saved[ $slug ] : $default_val;
	}
	return $out;
}

/**
 * Check whether a specific block slug is enabled.
 */
function shadcn_blocks_is_block_enabled( string $slug ): bool {
	$slug   = sanitize_key( $slug );
	$states = shadcn_blocks_get_enabled_blocks();
	return ! empty( $states[ $slug ] );
}

/**
 * Toggle a block enabled/disabled state and persist.
 *
 * @return array<string, bool>
 */
function shadcn_blocks_set_block_state( string $slug, bool $enabled ): array {
	$slug   = sanitize_key( $slug );
	$states = shadcn_blocks_get_enabled_blocks();
	if ( array_key_exists( $slug, $states ) ) {
		$states[ $slug ] = $enabled;
		update_option( 'shadcn_blocks_enabled_blocks', $states );
		if ( function_exists( 'shadcn_blocks_purge_jit_cache' ) ) {
			shadcn_blocks_purge_jit_cache();
		}
	}
	return $states;
}

/**
 * Extension module catalog.
 *
 * @return array<string, array<string, string>>
 */
function shadcn_blocks_get_module_catalog(): array {
	return array(
		'shadcn-styles'         => array(
			'label'       => __( 'Shadcn Structural Styles (Vega, Nova, Maia, Lyra, Mira, Luma)', 'shadcn-blocks' ),
			'description' => __( 'Global and per-block structural style presets controlling geometry, density, radius, and shadows.', 'shadcn-blocks' ),
		),
		'responsive-visibility' => array(
			'label'       => __( 'Responsive Device Visibility', 'shadcn-blocks' ),
			'description' => __( 'Per-block Hide on Desktop, Tablet, and Mobile toggles across all blocks.', 'shadcn-blocks' ),
		),
		'conditional-display'   => array(
			'label'       => __( 'Conditional Display Engine', 'shadcn-blocks' ),
			'description' => __( 'Server-side visibility rules for login state, user roles, date windows, and query parameters.', 'shadcn-blocks' ),
		),
		'scroll-animations'     => array(
			'label'       => __( 'Entrance Scroll Animations', 'shadcn-blocks' ),
			'description' => __( 'Lightweight IntersectionObserver entrance animations respecting prefers-reduced-motion.', 'shadcn-blocks' ),
		),
		'dynamic-data'          => array(
			'label'       => __( 'Dynamic Content Binding', 'shadcn-blocks' ),
			'description' => __( 'Bind block text to Post Meta, ACF, Meta Box, Pods, Taxonomy, or WooCommerce fields.', 'shadcn-blocks' ),
		),
		'copy-paste-styles'     => array(
			'label'       => __( 'Cross-Page Copy / Paste Styles', 'shadcn-blocks' ),
			'description' => __( 'Toolbar action to copy visual block attributes between blocks and pages.', 'shadcn-blocks' ),
		),
		'role-controls'         => array(
			'label'       => __( 'Role-Based Design Lock', 'shadcn-blocks' ),
			'description' => __( 'Restrict block style/layout inspector controls for non-administrator roles.', 'shadcn-blocks' ),
		),
		'jit-css'               => array(
			'label'       => __( 'JIT Scoped CSS Cache', 'shadcn-blocks' ),
			'description' => __( 'Minified per-block scoped CSS cached with 1-day TTL and automatic invalidation.', 'shadcn-blocks' ),
		),
		'form-entries'          => array(
			'label'       => __( 'Form Entries CPT & CSV Export', 'shadcn-blocks' ),
			'description' => __( 'Store form submissions in WordPress and export entries to CSV.', 'shadcn-blocks' ),
		),
		'mcp-abilities'         => array(
			'label'       => __( 'WordPress Abilities API & MCP Server', 'shadcn-blocks' ),
			'description' => __( 'Expose plugin capabilities to WordPress Abilities API (WP 6.9+) and MCP JSON-RPC.', 'shadcn-blocks' ),
		),
	);
}

/**
 * Return current extension module states.
 *
 * @return array<string, bool>
 */
function shadcn_blocks_get_modules(): array {
	$catalog = shadcn_blocks_get_module_catalog();
	$saved   = get_option( 'shadcn_blocks_modules', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$out = array();
	foreach ( array_keys( $catalog ) as $slug ) {
		$out[ $slug ] = array_key_exists( $slug, $saved ) ? (bool) $saved[ $slug ] : true;
	}
	return $out;
}

/**
 * Check if an extension module is enabled.
 */
function shadcn_blocks_is_module_enabled( string $slug ): bool {
	$slug = sanitize_key( $slug );
	$mods = shadcn_blocks_get_modules();
	return ! empty( $mods[ $slug ] );
}
