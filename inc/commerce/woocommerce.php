<?php
/**
 * WooCommerce Performance Optimizer, HPOS/Blocks Compatibility & Built-in WC Block Enhancer.
 * Loaded strictly when WooCommerce is active and the 'woocommerce' module is enabled.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check if the current page is a native WooCommerce page or contains WC / Shadcn WC blocks.
 */
function shadcn_blocks_is_wc_context(): bool {
	if (
		( function_exists( 'is_woocommerce' ) && is_woocommerce() )
		|| ( function_exists( 'is_cart' ) && is_cart() )
		|| ( function_exists( 'is_checkout' ) && is_checkout() )
		|| ( function_exists( 'is_account_page' ) && is_account_page() )
	) {
		return true;
	}

	if ( is_singular() ) {
		$post = get_post();
		if ( $post instanceof WP_Post ) {
			$content = (string) $post->post_content;
			if (
				false !== strpos( $content, 'wp:woocommerce/' )
				|| false !== strpos( $content, 'wp:shadcn-blocks/wc-' )
				|| has_shortcode( $content, 'woocommerce_cart' )
				|| has_shortcode( $content, 'woocommerce_checkout' )
				|| has_shortcode( $content, 'woocommerce_my_account' )
				|| has_shortcode( $content, 'products' )
			) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Dequeue heavy WooCommerce frontend styles & cart-fragments on non-shop pages.
 */
function shadcn_blocks_wc_optimize_assets(): void {
	if ( is_admin() || shadcn_blocks_is_wc_context() ) {
		return;
	}

	$styles = array(
		'woocommerce-general',
		'woocommerce-layout',
		'woocommerce-smallscreen',
		'woocommerce-inline',
		'woocommerce-blocktheme',
		'wc-blocks-style',
		'wc-blocks-vendors-style',
		'wc-blocks-packages-style',
		'brands-styles',
	);
	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}

	// Dequeue WooCommerce frontend scripts (and their jQuery dependency chain) on non-shop pages;
	// our wc-mini-cart uses Store API directly on demand.
	$scripts = array(
		'wc-cart-fragments',
		'wc-add-to-cart',
		'wc-add-to-cart-variation',
		'woocommerce',
		'jquery-blockui',
		'js-cookie',
		'sourcebuster-js',
		'wc-order-attribution',
	);
	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'shadcn_blocks_wc_optimize_assets', 999 );

/**
 * Register Shadcn Block Style Variations on built-in WooCommerce core blocks.
 */
function shadcn_blocks_wc_register_core_block_styles(): void {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	$map = array(
		'woocommerce/product-collection' => array(
			array( 'name' => 'shadcn-card', 'label' => __( 'Shadcn Card Grid', 'shadcn-blocks' ) ),
			array( 'name' => 'shadcn-minimal', 'label' => __( 'Shadcn Minimal', 'shadcn-blocks' ) ),
		),
		'woocommerce/all-products'       => array(
			array( 'name' => 'shadcn-card', 'label' => __( 'Shadcn Card Grid', 'shadcn-blocks' ) ),
		),
		'woocommerce/product-button'     => array(
			array( 'name' => 'shadcn-primary', 'label' => __( 'Shadcn Primary', 'shadcn-blocks' ) ),
			array( 'name' => 'shadcn-outline', 'label' => __( 'Shadcn Outline', 'shadcn-blocks' ) ),
		),
		'woocommerce/product-sale-badge' => array(
			array( 'name' => 'shadcn-destructive', 'label' => __( 'Shadcn Destructive Pill', 'shadcn-blocks' ) ),
		),
		'woocommerce/mini-cart'          => array(
			array( 'name' => 'shadcn-outline', 'label' => __( 'Shadcn Outline', 'shadcn-blocks' ) ),
		),
		'woocommerce/cart'               => array(
			array( 'name' => 'shadcn-clean', 'label' => __( 'Shadcn Clean Surface', 'shadcn-blocks' ) ),
		),
		'woocommerce/checkout'           => array(
			array( 'name' => 'shadcn-clean', 'label' => __( 'Shadcn Clean Surface', 'shadcn-blocks' ) ),
		),
	);

	foreach ( $map as $block_name => $styles ) {
		foreach ( $styles as $style ) {
			register_block_style( $block_name, $style );
		}
	}
}
add_action( 'init', 'shadcn_blocks_wc_register_core_block_styles', 20 );

/**
 * Enqueue the lightweight Shadcn WooCommerce core-blocks stylesheet on demand.
 */
function shadcn_blocks_wc_enqueue_bridge_css(): void {
	static $enqueued = false;
	if ( $enqueued ) {
		return;
	}
	$enqueued = true;

	$rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/woocommerce-blocks.css' )
		? '/build/css/woocommerce-blocks.css'
		: '/assets/css/woocommerce-blocks.css';

	wp_register_style(
		'shadcn-blocks-wc-bridge',
		SHADCN_BLOCKS_URI . $rel,
		array(),
		SHADCN_BLOCKS_VERSION
	);
	wp_style_add_data( 'shadcn-blocks-wc-bridge', 'path', SHADCN_BLOCKS_DIR . $rel );
	wp_enqueue_style( 'shadcn-blocks-wc-bridge' );
}

/**
 * Enhance built-in WooCommerce blocks on render:
 * - Lazy-enqueues the Shadcn WC bridge stylesheet only when a woocommerce/* block renders.
 * - Upgrades woocommerce/product-sale-badge plain "Sale" text to exact "-XX%" percentage when possible.
 *
 * @param string               $block_content Rendered HTML.
 * @param array<string, mixed> $block         Parsed block array.
 */
function shadcn_blocks_wc_enhance_core_blocks( string $block_content, array $block ): string {
	if ( is_admin() || '' === trim( $block_content ) ) {
		return $block_content;
	}

	$name = (string) ( $block['blockName'] ?? '' );
	if ( 0 !== strpos( $name, 'woocommerce/' ) ) {
		return $block_content;
	}

	shadcn_blocks_wc_enqueue_bridge_css();

	if ( 'woocommerce/product-sale-badge' === $name && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product instanceof WC_Product && $product->is_on_sale() ) {
			$reg  = (float) $product->get_regular_price();
			$sale = (float) $product->get_sale_price();
			if ( $reg > 0 && $sale > 0 && $sale < $reg ) {
				$pct           = (int) round( ( ( $reg - $sale ) / $reg ) * 100 );
				$block_content = preg_replace(
					'/>\s*' . preg_quote( __( 'Sale', 'woocommerce' ), '/' ) . '\s*</i',
					'>-' . $pct . '%<',
					$block_content,
					1
				) ?? $block_content;
			}
		}
	}

	return $block_content;
}
add_filter( 'render_block', 'shadcn_blocks_wc_enhance_core_blocks', 15, 2 );

/**
 * Enqueue WC bridge CSS & lightweight Shadcn enhancements (single product tabs keyboard nav +
 * searchable Country/State/City select) on WooCommerce single product, checkout & account pages.
 */
function shadcn_blocks_wc_enqueue_page_enhancements(): void {
	if ( is_admin() ) {
		return;
	}
	$is_product  = function_exists( 'is_product' ) && is_product();
	$is_checkout = ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'is_account_page' ) && is_account_page() );
	if ( ! $is_product && ! $is_checkout ) {
		return;
	}
	shadcn_blocks_wc_enqueue_bridge_css();
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-wc-enhancements' );
}
add_action( 'wp_enqueue_scripts', 'shadcn_blocks_wc_enqueue_page_enhancements', 30 );

/**
 * Enqueue WC bridge CSS inside the block editor iframe when WooCommerce is active.
 */
function shadcn_blocks_wc_editor_bridge_css(): void {
	if ( is_admin() ) {
		shadcn_blocks_wc_enqueue_bridge_css();
	}
}
add_action( 'enqueue_block_assets', 'shadcn_blocks_wc_editor_bridge_css' );

/**
 * Helper: compute dynamic badges for a WooCommerce product.
 *
 * @param WC_Product $product  WooCommerce product instance.
 * @param int        $new_days Number of days to mark as "New".
 * @param int        $low_qty  Stock threshold for "Low Stock".
 * @return array<int, array{label: string, variant: string}>
 */
function shadcn_blocks_wc_compute_badges( WC_Product $product, int $new_days = 14, int $low_qty = 5 ): array {
	$badges = array();

	if ( ! $product->is_in_stock() ) {
		$badges[] = array(
			'label'   => __( 'Out of stock', 'shadcn-blocks' ),
			'variant' => 'outline',
		);
		return $badges;
	}

	if ( $product->is_on_sale() ) {
		$reg  = (float) $product->get_regular_price();
		$sale = (float) $product->get_sale_price();
		if ( $reg > 0 && $sale > 0 && $sale < $reg ) {
			$pct      = (int) round( ( ( $reg - $sale ) / $reg ) * 100 );
			$badges[] = array(
				'label'   => '-' . $pct . '%',
				'variant' => 'destructive',
			);
		} else {
			$badges[] = array(
				'label'   => __( 'Sale', 'shadcn-blocks' ),
				'variant' => 'destructive',
			);
		}
	}

	if ( $product->managing_stock() ) {
		$qty = $product->get_stock_quantity();
		if ( null !== $qty && $qty > 0 && $qty <= $low_qty ) {
			/* translators: %d: remaining stock quantity */
			$badges[] = array(
				'label'   => sprintf( __( 'Only %d left', 'shadcn-blocks' ), $qty ),
				'variant' => 'secondary',
			);
		}
	}

	if ( $new_days > 0 ) {
		$created = $product->get_date_created();
		if ( $created && ( time() - $created->getTimestamp() ) < ( $new_days * DAY_IN_SECONDS ) ) {
			$badges[] = array(
				'label'   => __( 'New', 'shadcn-blocks' ),
				'variant' => 'primary',
			);
		}
	}

	if ( $product->is_featured() ) {
		$badges[] = array(
			'label'   => __( 'Featured', 'shadcn-blocks' ),
			'variant' => 'secondary',
		);
	}

	return $badges;
}

/**
 * Enrich Woo Product JSON-LD with GTIN / MPN identifiers.
 *
 * @param array<string, mixed> $markup  Product structured data.
 * @param WC_Product           $product Product instance.
 * @return array<string, mixed>
 */
function shadcn_blocks_wc_product_identifier_schema( array $markup, $product ): array {
	if ( function_exists( 'shadcn_blocks_has_seo_plugin' ) && shadcn_blocks_has_seo_plugin() ) {
		return $markup;
	}
	if ( ! $product instanceof WC_Product ) {
		return $markup;
	}
	$product_id = $product->get_id();
	$gtin       = '';
	if ( method_exists( $product, 'get_global_unique_id' ) ) {
		$gtin = trim( (string) $product->get_global_unique_id() );
	}
	if ( '' === $gtin ) {
		$gtin = trim( (string) get_post_meta( $product_id, '_shadcn_gtin', true ) );
	}
	$mpn = trim( (string) get_post_meta( $product_id, '_shadcn_mpn', true ) );
	if ( '' === $mpn ) {
		$mpn = trim( (string) $product->get_sku() );
	}
	if ( '' !== $gtin && empty( $markup['gtin'] ) && empty( $markup['gtin13'] ) && empty( $markup['gtin14'] ) ) {
		$digits = preg_replace( '/\D+/', '', $gtin ) ?? '';
		$key    = 14 === strlen( $digits ) ? 'gtin14' : ( 13 === strlen( $digits ) ? 'gtin13' : ( 8 === strlen( $digits ) ? 'gtin8' : 'gtin' ) );
		$markup[ $key ] = sanitize_text_field( $gtin );
	}
	if ( '' !== $mpn && empty( $markup['mpn'] ) ) {
		$markup['mpn'] = sanitize_text_field( $mpn );
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'shadcn_blocks_wc_product_identifier_schema', 25, 2 );

/**
 * Product data fields for GTIN / MPN.
 */
function shadcn_blocks_wc_identifier_product_fields(): void {
	echo '<div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_shadcn_gtin',
			'label'       => __( 'GTIN / EAN / UPC', 'shadcn-blocks' ),
			'desc_tip'    => true,
			'description' => __( 'Used in Product schema when WooCommerce has no global unique ID.', 'shadcn-blocks' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_shadcn_mpn',
			'label'       => __( 'MPN', 'shadcn-blocks' ),
			'desc_tip'    => true,
			'description' => __( 'Manufacturer part number for Product schema. Falls back to SKU.', 'shadcn-blocks' ),
		)
	);
	echo '</div>';
}
add_action( 'woocommerce_product_options_inventory_product_data', 'shadcn_blocks_wc_identifier_product_fields' );

/**
 * Save GTIN / MPN product fields.
 *
 * @param WC_Product $product Product instance.
 */
function shadcn_blocks_wc_save_identifier_fields( $product ): void {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	if ( isset( $_POST['_shadcn_gtin'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( '_shadcn_gtin', sanitize_text_field( wp_unslash( (string) $_POST['_shadcn_gtin'] ) ) );
	}
	if ( isset( $_POST['_shadcn_mpn'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( '_shadcn_mpn', sanitize_text_field( wp_unslash( (string) $_POST['_shadcn_mpn'] ) ) );
	}
}
add_action( 'woocommerce_admin_process_product_object', 'shadcn_blocks_wc_save_identifier_fields' );

/**
 * Helper: output Store API config once when an interactive WC block script loads.
 */
function shadcn_blocks_wc_localize_store_api( string $handle ): void {
	static $done = array();
	if ( isset( $done[ $handle ] ) ) {
		return;
	}
	$done[ $handle ] = true;

	$currency = array(
		'symbol'   => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$',
		'position' => (string) get_option( 'woocommerce_currency_pos', 'left' ),
		'decimals' => function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2,
	);

	wp_add_inline_script(
		$handle,
		'window.shadcnBlocksWc = Object.assign(window.shadcnBlocksWc || {}, ' . wp_json_encode(
			array(
				'storeApi'    => esc_url_raw( rest_url( 'wc/store/v1' ) ),
				'nonce'       => wp_create_nonce( 'wc_store_api' ),
				'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? esc_url_raw( wc_get_cart_url() ) : '/cart/',
				'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? esc_url_raw( wc_get_checkout_url() ) : '/checkout/',
				'currency'    => $currency,
				'i18n'        => array(
					'added'   => __( 'Added', 'shadcn-blocks' ),
					'adding'  => __( 'Adding...', 'shadcn-blocks' ),
					'error'   => __( 'Could not add to cart.', 'shadcn-blocks' ),
					'empty'   => __( 'Your cart is empty.', 'shadcn-blocks' ),
					'remove'  => __( 'Remove', 'shadcn-blocks' ),
				),
			)
		) . ');',
		'before'
	);
}
