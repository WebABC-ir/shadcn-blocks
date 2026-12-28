<?php
/**
 * Block Catalog & Extension Module Registry.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical catalog of companion & standalone blocks.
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
			'description' => __( 'Zero-tracking inline-SVG share bar for Global & Persian networks (X, Telegram, WhatsApp, Bale, Eitaa, Rubika, Soroush+, LinkedIn, Email) + Copy Link & Google Preferred Sources.', 'shadcn-blocks' ),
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
			'description' => __( 'Semantic archive pagination styled with Shadcn buttons and RTL-mirrored icons.', 'shadcn-blocks' ),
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
		'callout'             => array(
			'title'       => __( 'Callout / Admonition', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Semantic info, tip, warning, and destructive callout notice with logical start border.', 'shadcn-blocks' ),
		),
		'skeleton'            => array(
			'title'       => __( 'Skeleton Loader', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Pure-CSS loading placeholder primitives (lines, avatar, media) respecting reduced motion.', 'shadcn-blocks' ),
		),
		'kbd'                 => array(
			'title'       => __( 'Keyboard Shortcut (Kbd)', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Semantic <kbd> shortcut keycaps with separator and optional descriptive label.', 'shadcn-blocks' ),
		),
		'comparison-table'    => array(
			'title'       => __( 'Comparison Table', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Sticky-header feature comparison matrix with check/cross indicators and horizontal scroll.', 'shadcn-blocks' ),
		),
		'before-after'        => array(
			'title'       => __( 'Before / After Slider', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '< 0.4 KB',
			'description' => __( 'Accessible range-driven before/after image comparison slider with logical RTL support.', 'shadcn-blocks' ),
		),
		'embed-lite'          => array(
			'title'       => __( 'Lite Video Embed', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '< 0.5 KB',
			'description' => __( 'Zero-third-party-request YouTube/Vimeo facade that injects iframe only on click.', 'shadcn-blocks' ),
		),
		'accordion'           => array(
			'title'       => __( 'Accordion & FAQ', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS native details/summary accordion with exclusive mode and optional FAQPage JSON-LD schema.', 'shadcn-blocks' ),
		),
		'tabs'                => array(
			'title'       => __( 'Tabs', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 1 KB',
			'description' => __( 'Accessible ARIA tablist with RTL-aware keyboard navigation and optional URL hash sync.', 'shadcn-blocks' ),
		),
		'pricing-table'       => array(
			'title'       => __( 'Pricing Table', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB / < 0.6 KB',
			'description' => __( 'SaaS pricing cards with Monthly/Annual billing toggle, featured tier highlight, and feature lists.', 'shadcn-blocks' ),
		),
		'drawer'              => array(
			'title'       => __( 'Drawer / Sheet', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 0.7 KB',
			'description' => __( 'Slide-over native dialog sheet with InnerBlocks content and RTL-logical side positioning.', 'shadcn-blocks' ),
		),
		'breadcrumbs'         => array(
			'title'       => __( 'Breadcrumbs', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB',
			'description' => __( 'Dynamic WordPress hierarchy trail with automatic BreadcrumbList JSON-LD schema.', 'shadcn-blocks' ),
		),
		'html-sitemap'        => array(
			'title'       => __( 'HTML Sitemap', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS hierarchical HTML sitemap for pages, posts, and categories.', 'shadcn-blocks' ),
		),
		'reading-progress'    => array(
			'title'       => __( 'Reading Progress Bar', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS scroll-driven reading progress indicator using CSS animation-timeline: scroll().', 'shadcn-blocks' ),
		),
		'wc-product-grid'     => array(
			'title'       => __( 'WC Product Grid', 'shadcn-blocks' ),
			'category'    => 'woocommerce',
			'js_budget'   => '0 KB / ~0.9 KB',
			'description' => __( 'Zero-React WooCommerce product grid with dynamic sale/stock/new badges, ratings, and Store API Add to Cart.', 'shadcn-blocks' ),
		),
		'wc-mini-cart'        => array(
			'title'       => __( 'WC Mini Cart Drawer', 'shadcn-blocks' ),
			'category'    => 'woocommerce',
			'js_budget'   => '~1.6 KB',
			'description' => __( 'Slide-over native dialog WooCommerce cart drawer powered by Store API with live free-shipping meter.', 'shadcn-blocks' ),
		),
		'wc-product-badges'   => array(
			'title'       => __( 'WC Dynamic Product Badges', 'shadcn-blocks' ),
			'category'    => 'woocommerce',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS dynamic WooCommerce product badges (-XX% discount, Low Stock, New Arrival, Featured).', 'shadcn-blocks' ),
		),
		'wc-free-shipping-bar' => array(
			'title'       => __( 'WC Free Shipping Progress', 'shadcn-blocks' ),
			'category'    => 'woocommerce',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS WooCommerce free-shipping threshold progress bar computed from live cart subtotal.', 'shadcn-blocks' ),
		),
		'wc-category-showcase' => array(
			'title'       => __( 'WC Category Showcase', 'shadcn-blocks' ),
			'category'    => 'woocommerce',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS responsive WooCommerce product categories grid with thumbnails, counts, and pill variation.', 'shadcn-blocks' ),
		),
		'star-rating'          => array(
			'title'       => __( 'Star Rating & Trust Score', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS fractional SVG star rating badge with review count and optional AggregateRating JSON-LD schema.', 'shadcn-blocks' ),
		),
		'bento-grid'           => array(
			'title'       => __( 'Bento Grid', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS asymmetric 2D CSS Grid bento showcase with configurable cell spans (1x1, 2x1, 1x2, 2x2).', 'shadcn-blocks' ),
		),
		'progress-bar'         => array(
			'title'       => __( 'Progress & Skill Bars', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS multi-item horizontal progress and skill bars with semantic color tokens and ARIA progressbar.', 'shadcn-blocks' ),
		),
		'flip-card'            => array(
			'title'       => __( 'Flip Card', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS accessible 3D front/back flip card on hover or focus-within with reduced-motion cross-fade.', 'shadcn-blocks' ),
		),
		'hotspot'              => array(
			'title'       => __( 'Image Hotspots', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '< 0.8 KB',
			'description' => __( 'Responsive image with percentage-positioned pulsing pins and accessible popover callouts.', 'shadcn-blocks' ),
		),
		'announcement-bar'     => array(
			'title'       => __( 'Announcement / Promo Bar', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB / < 0.6 KB',
			'description' => __( 'Full-width dismissible promo banner with badge, CTA link, and localStorage-persisted dismissal.', 'shadcn-blocks' ),
		),
		'business-hours'       => array(
			'title'       => __( 'Business Hours', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS weekly opening hours table with current-day highlight, live Open/Closed status, and Local SEO JSON-LD.', 'shadcn-blocks' ),
		),
		'back-to-top'          => array(
			'title'       => __( 'Back to Top Button', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '< 0.6 KB',
			'description' => __( 'Floating logical-positioned scroll-to-top button with rAF-throttled scroll threshold and reduced-motion support.', 'shadcn-blocks' ),
		),

		'button-group'         => array(
			'title'       => __( 'Button Group & Dual CTA', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS multi-button group or dual-CTA bar with shadcn variants, Lucide icons, and optional OR divider.', 'shadcn-blocks' ),
		),
		'content-toggle'       => array(
			'title'       => __( 'Content Toggle Switch', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 0.6 KB',
			'description' => __( 'Accessible two-state ARIA switch toggling between two labeled content panels.', 'shadcn-blocks' ),
		),
		'pros-cons'            => array(
			'title'       => __( 'Pros & Cons Verdict', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS editorial Pros & Cons review verdict card with score pill, CTA button, and optional Review JSON-LD.', 'shadcn-blocks' ),
		),
		'social-links'         => array(
			'title'       => __( 'Social Profile Links', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS inline-SVG social profile links for 30 Global & Persian networks (Bale, Eitaa, Aparat, Rubika, Soroush+, etc.) synced with Customizer + Google Preferred Sources.', 'shadcn-blocks' ),
		),
		'trust-badges'         => array(
			'title'       => __( 'Trust & Commerce Badges', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS lazy-loaded Persian & commerce trust badges (eNamad, Samandehi, ZarinPal, Torob, Emalls, Digikala, Snapp! Pay, Shaparak, Zibal, IDPay, Ecunion) + Google Preferred Sources.', 'shadcn-blocks' ),
		),
		'reading-time'         => array(
			'title'       => __( 'Post Meta & Reading Time', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS dynamic post metadata bar showing estimated reading time, word count, date, and primary category.', 'shadcn-blocks' ),
		),
		'coupon-card'          => array(
			'title'       => __( 'Coupon & Promo Code', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB / < 0.5 KB',
			'description' => __( 'Dashed promo deal card with discount badge, expiry notice, CTA link, and 1-click copyable coupon code.', 'shadcn-blocks' ),
		),

		'howto-schema'         => array(
			'title'       => __( 'How-To Guide & Schema', 'shadcn-blocks' ),
			'category'    => 'typography',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS step-by-step How-To guide with total time, cost, supplies chips, and automatic HowTo JSON-LD schema.', 'shadcn-blocks' ),
		),
		'changelog'            => array(
			'title'       => __( 'Changelog & Release Notes', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS versioned software changelog with semantic Added, Fixed, Changed, Security, and Breaking badges.', 'shadcn-blocks' ),
		),
		'audio-player'         => array(
			'title'       => __( 'Audio & Podcast Card', 'shadcn-blocks' ),
			'category'    => 'media',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS native HTML5 audio and podcast episode card with responsive cover art, metadata, and download link.', 'shadcn-blocks' ),
		),
		'file-download'        => array(
			'title'       => __( 'File Download Card', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS shadcn file download card with file-type badge, size/version metadata, and native download CTA.', 'shadcn-blocks' ),
		),
		'post-navigation'      => array(
			'title'       => __( 'Prev / Next Post Navigation', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS dynamic single-post Previous & Next article cards with RTL-aware arrows and optional thumbnails.', 'shadcn-blocks' ),
		),

		'click-to-tweet'       => array(
			'title'       => __( 'Click to Tweet / Share Quote', 'shadcn-blocks' ),
			'category'    => 'marketing',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS shareable pull-quote card with 1-click X/Twitter intent link and optional @via attribution.', 'shadcn-blocks' ),
		),
		'bar-chart'            => array(
			'title'       => __( 'Accessible Bar Chart', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS pure-CSS accessible vertical bar chart with value labels, unit suffix, and semantic color tokens.', 'shadcn-blocks' ),
		),
		'item'                 => array(
			'title'       => __( 'Item List Row', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS shadcn Item row with leading media/icon, title, description, and trailing action or chevron.', 'shadcn-blocks' ),
		),
		'scroll-area'          => array(
			'title'       => __( 'Scroll Area', 'shadcn-blocks' ),
			'category'    => 'layout',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS styled custom scrollbar container with vertical/horizontal orientation and optional edge fade mask.', 'shadcn-blocks' ),
		),
		'sidebar'              => array(
			'title'       => __( 'Sidebar Layout', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '< 0.8 KB',
			'description' => __( 'Collapsible docs/portal sidebar with grouped navigation items, mobile drawer trigger, and logical RTL rail.', 'shadcn-blocks' ),
		),
		'navigation-menu'      => array(
			'title'       => __( 'Navigation Menu', 'shadcn-blocks' ),
			'category'    => 'navigation',
			'js_budget'   => '< 1.2 KB',
			'description' => __( 'Shadcn desktop mega-menu with dropdown panels, featured cards, keyboard navigation, and hover/click triggers.', 'shadcn-blocks' ),
		),
		'questionnaire'        => array(
			'title'       => __( 'Questionnaire / Multi-Step Quiz', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '< 1.2 KB',
			'description' => __( 'Interactive multi-step questionnaire or onboarding quiz with progress bar, single/multi choice, and summary.', 'shadcn-blocks' ),
		),
		'calendar'             => array(
			'title'       => __( 'Calendar', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '< 1.4 KB',
			'description' => __( 'Interactive monthly calendar grid with month navigation, highlighted event dates, and optional selection.', 'shadcn-blocks' ),
		),
		'chart'                => array(
			'title'       => __( 'Chart (SVG)', 'shadcn-blocks' ),
			'category'    => 'dynamic',
			'js_budget'   => '< 0.9 KB',
			'description' => __( 'Server-rendered inline SVG bar, line, area, and donut charts styled with shadcn chart tokens and tooltips.', 'shadcn-blocks' ),
		),
		'combobox'             => array(
			'title'       => __( 'Combobox', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '< 1.1 KB',
			'description' => __( 'Searchable ARIA combobox and listbox for custom jump-to links or WordPress categories and tags.', 'shadcn-blocks' ),
		),
		'date-picker'          => array(
			'title'       => __( 'Date Picker', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '< 1.4 KB',
			'description' => __( 'Popover calendar single-date or date-range picker synced to a hidden ISO input for forms and bookings.', 'shadcn-blocks' ),
		),
		'range-slider'         => array(
			'title'       => __( 'Range Slider', 'shadcn-blocks' ),
			'category'    => 'forms',
			'js_budget'   => '< 1.0 KB',
			'description' => __( 'Shadcn single or dual-thumb range slider with live readout and optional WooCommerce price filter mode.', 'shadcn-blocks' ),
		),
		'spinner'              => array(
			'title'       => __( 'Spinner', 'shadcn-blocks' ),
			'category'    => 'utility',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS accessible shadcn loading spinner with size, label, and inline, badge, or card variants.', 'shadcn-blocks' ),
		),
		'popover'              => array(
			'title'       => __( 'Popover', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '< 0.8 KB',
			'description' => __( 'Click-triggered floating shadcn popover supporting InnerBlocks, logical placements, and Escape dismiss.', 'shadcn-blocks' ),
		),
		'collapsible'          => array(
			'title'       => __( 'Collapsible', 'shadcn-blocks' ),
			'category'    => 'interactive',
			'js_budget'   => '0 KB',
			'description' => __( 'Zero-JS expandable disclosure panel using native details/summary and InnerBlocks.', 'shadcn-blocks' ),
		),
	);
}

/**
 * Default enabled state map for all blocks (pure data, no i18n calls so safe before init).
 *
 * @return array<string, bool>
 */
function shadcn_blocks_default_blocks_state(): array {
	return array(
		'section'              => true,
		'row'                  => true,
		'split-content'        => true,
		'spacer'               => true,
		'shape-divider'        => true,
		'horizontal-scroller'  => true,
		'heading'              => true,
		'blockquote'           => true,
		'icon-list'            => true,
		'icon'                 => true,
		'gallery'              => true,
		'video-popup'          => true,
		'slider'               => true,
		'show-more'            => true,
		'toast'                => true,
		'table-of-contents'    => true,
		'search'               => true,
		'cta'                  => true,
		'testimonial'          => true,
		'avatar-group'         => true,
		'team-member'          => true,
		'logo-cloud'           => true,
		'countdown'            => true,
		'counter'              => true,
		'social-share'         => true,
		'query-grid'           => true,
		'timeline'             => true,
		'form'                 => true,
		'login-form'           => true,
		'map'                  => true,
		'advanced-image'       => true,
		'image-overlay'        => true,
		'enhanced-text'        => true,
		'features'             => true,
		'steps'                => true,
		'alert-dialog'         => true,
		'tooltip'              => true,
		'hover-card'           => true,
		'empty-state'          => true,
		'data-table'           => true,
		'toggle-group'         => true,
		'code-block'           => true,
		'popup'                => true,
		'register-form'        => true,
		'dynamic-list'         => true,
		'pagination'           => true,
		'menu-list'            => true,
		'events'               => true,
		'callout'              => true,
		'skeleton'             => true,
		'kbd'                  => true,
		'comparison-table'     => true,
		'before-after'         => true,
		'embed-lite'           => true,
		'accordion'            => true,
		'tabs'                 => true,
		'pricing-table'        => true,
		'drawer'               => true,
		'breadcrumbs'          => true,
		'html-sitemap'         => true,
		'reading-progress'     => true,
		'wc-product-grid'      => true,
		'wc-mini-cart'         => true,
		'wc-product-badges'    => true,
		'wc-free-shipping-bar' => true,
		'wc-category-showcase' => true,
		'star-rating'          => true,
		'bento-grid'           => true,
		'progress-bar'         => true,
		'flip-card'            => true,
		'hotspot'              => true,
		'announcement-bar'     => true,
		'business-hours'       => true,
		'back-to-top'          => true,
		'button-group'         => true,
		'content-toggle'       => true,
		'pros-cons'            => true,
		'social-links'         => true,
		'trust-badges'         => true,
		'reading-time'         => true,
		'coupon-card'          => true,
		'howto-schema'         => true,
		'changelog'            => true,
		'audio-player'         => true,
		'file-download'        => true,
		'post-navigation'      => true,
		'click-to-tweet'       => true,
		'bar-chart'            => true,
		'item'                 => true,
		'scroll-area'          => true,
		'sidebar'              => true,
		'navigation-menu'      => true,
		'questionnaire'        => true,
		'calendar'             => true,
		'chart'                => true,
		'combobox'             => true,
		'date-picker'          => true,
		'range-slider'         => true,
		'spinner'              => true,
		'popover'              => true,
		'collapsible'          => true,
	);
}

/**
 * Return current enabled/disabled map for all catalog blocks (memoized per request).
 *
 * @param bool $fresh Force re-read from database/object cache.
 * @return array<string, bool>
 */
function shadcn_blocks_get_enabled_blocks( bool $fresh = false ): array {
	static $cached = null;
	if ( ! $fresh && is_array( $cached ) ) {
		return $cached;
	}
	$defaults = shadcn_blocks_default_blocks_state();
	$saved    = get_option( 'shadcn_blocks_enabled_blocks', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$out = array();
	foreach ( $defaults as $slug => $default_val ) {
		$out[ $slug ] = array_key_exists( $slug, $saved ) ? (bool) $saved[ $slug ] : $default_val;
	}
	$cached = $out;
	return $cached;
}

/**
 * Reset memoized enabled-blocks map when the option changes.
 */
function shadcn_blocks_reset_enabled_blocks_cache(): void {
	shadcn_blocks_get_enabled_blocks( true );
}
add_action( 'add_option_shadcn_blocks_enabled_blocks', 'shadcn_blocks_reset_enabled_blocks_cache' );
add_action( 'update_option_shadcn_blocks_enabled_blocks', 'shadcn_blocks_reset_enabled_blocks_cache' );
add_action( 'delete_option_shadcn_blocks_enabled_blocks', 'shadcn_blocks_reset_enabled_blocks_cache' );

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
 * Ordered, human-readable labels for Block Catalog categories.
 *
 * @return array<string, string>
 */
function shadcn_blocks_get_block_category_labels(): array {
	return array(
		'layout'      => __( 'Layout', 'shadcn-blocks' ),
		'typography'  => __( 'Typography', 'shadcn-blocks' ),
		'interactive' => __( 'Interactive', 'shadcn-blocks' ),
		'navigation'  => __( 'Navigation', 'shadcn-blocks' ),
		'forms'       => __( 'Forms & Inputs', 'shadcn-blocks' ),
		'woocommerce' => __( 'E-Commerce', 'shadcn-blocks' ),
		'marketing'   => __( 'Marketing', 'shadcn-blocks' ),
		'media'       => __( 'Media', 'shadcn-blocks' ),
		'dynamic'     => __( 'Dynamic Data', 'shadcn-blocks' ),
		'utility'     => __( 'Utility', 'shadcn-blocks' ),
	);
}

/**
 * Check whether at least one block in a given catalog category is currently active.
 *
 * @param string $category Catalog category slug (e.g. 'forms', 'woocommerce', 'dynamic').
 * @return bool
 */
function shadcn_blocks_is_block_category_active( string $category ): bool {
	if ( 'woocommerce' === $category && ( ! class_exists( 'WooCommerce' ) || ! shadcn_blocks_is_module_enabled( 'woocommerce' ) ) ) {
		return false;
	}
	$enabled = shadcn_blocks_get_enabled_blocks();
	foreach ( shadcn_blocks_get_block_catalog() as $slug => $meta ) {
		if ( ( $meta['category'] ?? '' ) === $category && ! empty( $enabled[ $slug ] ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Ordered category labels for Extension Modules UI grouping.
 *
 * @return array<string, string>
 */
function shadcn_blocks_get_module_categories(): array {
	return array(
		'design-ux'   => __( 'Design & Editor UX', 'shadcn-blocks' ),
		'forms'       => __( 'Forms & Lead Capture', 'shadcn-blocks' ),
		'ecommerce'   => __( 'E-Commerce & WooCommerce', 'shadcn-blocks' ),
		'performance' => __( 'Dynamic Data & Performance', 'shadcn-blocks' ),
		'seo-ai'      => __( 'SEO, Schema & AI / MCP', 'shadcn-blocks' ),
	);
}

/**
 * Extension module catalog.
 *
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_get_module_catalog(): array {
	return array(
		'shadcn-styles'         => array(
			'label'       => __( 'Shadcn Structural Styles (Vega, Nova, Maia, Lyra, Mira, Luma, Sera, Rhea)', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Global and per-block structural style presets controlling geometry, density, radius, and shadows.', 'shadcn-blocks' ),
		),
		'responsive-visibility' => array(
			'label'       => __( 'Responsive Device Visibility', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Per-block Hide on Desktop, Tablet, and Mobile toggles across all blocks.', 'shadcn-blocks' ),
		),
		'conditional-display'   => array(
			'label'       => __( 'Conditional Display Engine', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Server-side visibility rules for login state, user roles, date windows, and query parameters.', 'shadcn-blocks' ),
		),
		'scroll-animations'     => array(
			'label'       => __( 'Entrance Scroll Animations', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Lightweight IntersectionObserver entrance animations respecting prefers-reduced-motion.', 'shadcn-blocks' ),
		),
		'copy-paste-styles'     => array(
			'label'       => __( 'Cross-Page Copy / Paste Styles', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Toolbar action to copy visual block attributes between blocks and pages.', 'shadcn-blocks' ),
		),
		'role-controls'         => array(
			'label'       => __( 'Role-Based Design Lock', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Restrict block style/layout inspector controls for non-administrator roles.', 'shadcn-blocks' ),
		),
		'wp-login-card'         => array(
			'label'       => __( 'Shadcn Card for wp-login.php', 'shadcn-blocks' ),
			'category'    => 'design-ux',
			'description' => __( 'Style the native WordPress login, registration, and lost-password screens as a Shadcn Card (0 KB frontend cost).', 'shadcn-blocks' ),
		),
		'dynamic-data'          => array(
			'label'       => __( 'Dynamic Content Binding', 'shadcn-blocks' ),
			'category'    => 'performance',
			'description' => __( 'Bind block text to Post Meta, ACF, Meta Box, Pods, Taxonomy, or WooCommerce fields.', 'shadcn-blocks' ),
		),
		'jit-css'               => array(
			'label'       => __( 'JIT Scoped CSS Cache', 'shadcn-blocks' ),
			'category'    => 'performance',
			'description' => __( 'Minified per-block scoped CSS cached with 1-day TTL and automatic invalidation.', 'shadcn-blocks' ),
		),
		'infinite-scroll'       => array(
			'label'       => __( 'Infinite Scroll Archives', 'shadcn-blocks' ),
			'category'    => 'performance',
			'description' => __( 'IntersectionObserver progressive auto-load for paginated blog and WooCommerce product archives.', 'shadcn-blocks' ),
			'default'     => false,
		),
		'conversions'           => array(
			'label'       => __( 'Conversion Engine (Popups, Slide-ins & Banners)', 'shadcn-blocks' ),
			'category'    => 'forms',
			'description' => __( 'Gutenberg-powered conversion campaigns with exit-intent, scroll, time, and WooCommerce triggers plus local sendBeacon analytics.', 'shadcn-blocks' ),
		),
		'form-entries'          => array(
			'label'       => __( 'Form Entries CPT & CSV Export', 'shadcn-blocks' ),
			'category'    => 'forms',
			'description' => __( 'Store form submissions in WordPress and export entries to CSV.', 'shadcn-blocks' ),
		),
		'woocommerce'           => array(
			'label'       => __( 'WooCommerce Optimizer & Blocks', 'shadcn-blocks' ),
			'category'    => 'ecommerce',
			'description' => __( 'Dequeue unused WC assets on non-shop pages, style core WC blocks with Shadcn WP tokens, and enable WC blocks.', 'shadcn-blocks' ),
		),
		'shop-kit'              => array(
			'label'       => __( 'WooCommerce WooKit Suite', 'shadcn-blocks' ),
			'category'    => 'ecommerce',
			'description' => __( 'Snackbar notices, size charts modal, wishlists, archive hover image swap, extra category SEO description, global tabs, and dynamic cart notices.', 'shadcn-blocks' ),
		),
		'content-schema'        => array(
			'label'       => __( 'Block Content Schema', 'shadcn-blocks' ),
			'category'    => 'seo-ai',
			'description' => __( 'FAQ, HowTo, Review, Event, Video, and LocalBusiness JSON-LD from blocks. Auto-yields to SEO plugins.', 'shadcn-blocks' ),
		),
		'mcp-abilities'         => array(
			'label'       => __( 'WordPress Abilities API & MCP Server', 'shadcn-blocks' ),
			'category'    => 'seo-ai',
			'description' => __( 'Expose plugin capabilities to WordPress Abilities API (WP 6.9+) and MCP JSON-RPC (merges automatically with Shadcn Theme).', 'shadcn-blocks' ),
		),
	);
}

/**
 * Default enabled state map for extension modules (pure data, no i18n calls so safe before init).
 *
 * @return array<string, bool>
 */
function shadcn_blocks_default_modules_state(): array {
	return array(
		'shadcn-styles'         => true,
		'responsive-visibility' => true,
		'conditional-display'   => true,
		'scroll-animations'     => true,
		'copy-paste-styles'     => true,
		'role-controls'         => true,
		'wp-login-card'         => true,
		'dynamic-data'          => true,
		'jit-css'               => true,
		'infinite-scroll'       => false,
		'conversions'           => true,
		'form-entries'          => true,
		'woocommerce'           => true,
		'shop-kit'              => true,
		'content-schema'        => true,
		'mcp-abilities'         => true,
	);
}

/**
 * Return current extension module states (memoized per request).
 *
 * @param bool $fresh Force re-read from database/object cache.
 * @return array<string, bool>
 */
function shadcn_blocks_get_modules( bool $fresh = false ): array {
	static $cached = null;
	if ( ! $fresh && is_array( $cached ) ) {
		return $cached;
	}
	$defaults = shadcn_blocks_default_modules_state();
	$saved    = get_option( 'shadcn_blocks_modules', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$out = array();
	foreach ( $defaults as $slug => $default ) {
		$out[ $slug ] = array_key_exists( $slug, $saved ) ? (bool) $saved[ $slug ] : $default;
	}
	$cached = $out;
	return $cached;
}

/**
 * Reset memoized extension module states when the option changes.
 */
function shadcn_blocks_reset_modules_cache(): void {
	shadcn_blocks_get_modules( true );
}
add_action( 'add_option_shadcn_blocks_modules', 'shadcn_blocks_reset_modules_cache' );
add_action( 'update_option_shadcn_blocks_modules', 'shadcn_blocks_reset_modules_cache' );
add_action( 'delete_option_shadcn_blocks_modules', 'shadcn_blocks_reset_modules_cache' );

/**
 * Check if an extension module is enabled.
 */
function shadcn_blocks_is_module_enabled( string $slug ): bool {
	$slug = sanitize_key( $slug );
	$mods = shadcn_blocks_get_modules();
	return ! empty( $mods[ $slug ] );
}
