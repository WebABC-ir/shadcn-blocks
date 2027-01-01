<?php
/**
 * WooCommerce WooKit Suite (Zero-jQuery, OKLCH, RTL-Native).
 *
 * 1. Snackbar WooCommerce Notices (floating OKLCH toasts)
 * 2. Product Size Charts CPT + accessible native <dialog> modal
 * 3. Product Wishlists (guest localStorage + logged-in user meta + [shadcn_wishlist])
 * 4. Archive Secondary Image Hover Swap (pure CSS, zero JS)
 * 5. Extra Category Bottom SEO Description (product_cat term meta)
 * 6. Global Reusable Product Tabs CPT (assigned globally or by category)
 * 7. Dynamic Cart Notice & 1-Click Checkout Order Bump
 *
 * Loaded only when WooCommerce is active and the `shop-kit` module is enabled.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue lightweight WooKit CSS & deferred JS on WooCommerce pages.
 */
function shadcn_blocks_enqueue_shop_kit_assets(): void {
	if ( is_admin() ) {
		return;
	}
	if ( ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'shadcn_wishlist' ) ) ) {
		return;
	}

	$css_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/shop-kit.css' ) ? '/build/css/shop-kit.css' : '/assets/css/shop-kit.css';
	$js_rel  = file_exists( SHADCN_BLOCKS_DIR . '/build/js/shop-kit.js' ) ? '/build/js/shop-kit.js' : '/assets/js/shop-kit.js';
	wp_enqueue_style(
		'shadcn-blocks-shop-kit',
		SHADCN_BLOCKS_URI . $css_rel,
		array(),
		SHADCN_BLOCKS_VERSION
	);
	wp_enqueue_script(
		'shadcn-blocks-shop-kit',
		SHADCN_BLOCKS_URI . $js_rel,
		array(),
		SHADCN_BLOCKS_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'shadcn-blocks-shop-kit',
		'shadcnShopKit',
		array(
			'restUrl'  => esc_url_raw( rest_url( 'shadcn-blocks/v1/wishlist' ) ),
			'restBase' => esc_url_raw( untrailingslashit( rest_url( 'shadcn-blocks/v1' ) ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'loggedIn' => is_user_logged_in(),
			'snackbar' => (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true ),
			'wishlist' => is_user_logged_in() ? array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_shadcn_wishlist', true ) ) : array(),
			'currency' => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$',
			'i18n'     => array(
				'added'       => __( 'Saved to wishlist', 'shadcn-blocks' ),
				'removed'     => __( 'Removed from wishlist', 'shadcn-blocks' ),
				'close'       => __( 'Dismiss notice', 'shadcn-blocks' ),
				'bumpAdded'   => __( 'Offer added to your order', 'shadcn-blocks' ),
				'bumpRemoved' => __( 'Offer removed from your order', 'shadcn-blocks' ),
				'fbtAdded'    => __( 'Selected items added to cart', 'shadcn-blocks' ),
				'voteSaved'   => __( 'Thanks for your feedback', 'shadcn-blocks' ),
				'voteExists'  => __( 'You already voted on this review', 'shadcn-blocks' ),
				'cartAdded'   => __( 'Added to cart', 'shadcn-blocks' ),
				'cartError'   => __( 'Could not add product to cart', 'shadcn-blocks' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'shadcn_blocks_enqueue_shop_kit_assets', 25 );

/**
 * 1. Register Product Size Charts & Global Product Tabs CPTs.
 */
function shadcn_blocks_register_shop_kit_cpts(): void {
	register_post_type(
		'shadcn_size_chart',
		array(
			'labels'          => array(
				'name'          => __( 'Size Charts', 'shadcn-blocks' ),
				'singular_name' => __( 'Size Chart', 'shadcn-blocks' ),
				'add_new_item'  => __( 'Add New Size Chart', 'shadcn-blocks' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=product',
			'show_in_rest'    => true,
			'supports'        => array( 'title', 'editor' ),
			'taxonomies'      => array( 'product_cat' ),
		)
	);

	register_post_type(
		'shadcn_product_tab',
		array(
			'labels'          => array(
				'name'          => __( 'Global Product Tabs', 'shadcn-blocks' ),
				'singular_name' => __( 'Product Tab', 'shadcn-blocks' ),
				'add_new_item'  => __( 'Add New Product Tab', 'shadcn-blocks' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=product',
			'show_in_rest'    => true,
			'supports'        => array( 'title', 'editor', 'page-attributes' ),
			'taxonomies'      => array( 'product_cat' ),
		)
	);
}
add_action( 'init', 'shadcn_blocks_register_shop_kit_cpts' );

/**
 * Flush cached WooKit CPT transients on save/delete/trash.
 *
 * @param int $post_id Changed post ID.
 */
function shadcn_blocks_flush_shop_kit_cpt_caches( int $post_id = 0 ): void {
	$type = $post_id > 0 ? get_post_type( $post_id ) : '';
	if ( '' === $type || 'shadcn_size_chart' === $type ) {
		delete_transient( 'shadcn_blocks_size_chart_map' );
	}
	if ( '' === $type || 'shadcn_product_tab' === $type ) {
		delete_transient( 'shadcn_blocks_product_tab_ids' );
	}
	if ( '' === $type || 'product' === $type ) {
		delete_transient( 'shadcn_blocks_variable_parent_ids' );
	}
}
add_action( 'save_post_shadcn_size_chart', 'shadcn_blocks_flush_shop_kit_cpt_caches' );
add_action( 'save_post_shadcn_product_tab', 'shadcn_blocks_flush_shop_kit_cpt_caches' );
add_action( 'save_post_product', 'shadcn_blocks_flush_shop_kit_cpt_caches' );
add_action( 'deleted_post', 'shadcn_blocks_flush_shop_kit_cpt_caches' );
add_action( 'trashed_post', 'shadcn_blocks_flush_shop_kit_cpt_caches' );
add_action( 'untrashed_post', 'shadcn_blocks_flush_shop_kit_cpt_caches' );

/**
 * Return cached product_cat term_id => size chart post_id map.
 *
 * @return array<int, int>
 */
function shadcn_blocks_get_size_chart_category_map(): array {
	$map = get_transient( 'shadcn_blocks_size_chart_map' );
	if ( is_array( $map ) ) {
		return $map;
	}

	$map   = array();
	$ids   = get_posts(
		array(
			'post_type'              => 'shadcn_size_chart',
			'post_status'            => 'publish',
			'posts_per_page'         => 50,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
		)
	);
	foreach ( $ids as $chart_id ) {
		$terms = wp_get_post_terms( (int) $chart_id, 'product_cat', array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term_id ) {
				$tid = (int) $term_id;
				if ( ! isset( $map[ $tid ] ) ) {
					$map[ $tid ] = (int) $chart_id;
				}
			}
		}
	}

	set_transient( 'shadcn_blocks_size_chart_map', $map, 12 * HOUR_IN_SECONDS );
	return $map;
}

/**
 * 2. Render Size Chart trigger + native <dialog> modal on single product pages.
 */
function shadcn_blocks_render_product_size_chart(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$chart_id = absint( get_post_meta( $product->get_id(), '_shadcn_size_chart_id', true ) );
	$chart    = $chart_id > 0 ? get_post( $chart_id ) : null;

	if ( ! $chart || 'publish' !== $chart->post_status ) {
		$map = shadcn_blocks_get_size_chart_category_map();
		if ( ! empty( $map ) ) {
			$cats = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );
			if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
				foreach ( $cats as $term_id ) {
					$tid = (int) $term_id;
					if ( isset( $map[ $tid ] ) ) {
						$candidate = get_post( $map[ $tid ] );
						if ( $candidate instanceof WP_Post && 'publish' === $candidate->post_status ) {
							$chart = $candidate;
							break;
						}
					}
				}
			}
		}
	}

	if ( ! $chart ) {
		return;
	}

	$dialog_id = 'bcx-size-chart-' . $chart->ID;
	echo '<div class="bcx-size-chart-wrap">';
	echo '<button type="button" class="bcx-size-chart-trigger" data-bcx-open-dialog="' . esc_attr( $dialog_id ) . '">' . esc_html( get_the_title( $chart ) ) . '</button>';
	echo '<dialog id="' . esc_attr( $dialog_id ) . '" class="bcx-shop-dialog" aria-label="' . esc_attr( get_the_title( $chart ) ) . '">';
	echo '<div class="bcx-shop-dialog__inner">';
	echo '<header class="bcx-shop-dialog__head"><h3>' . esc_html( get_the_title( $chart ) ) . '</h3><button type="button" class="bcx-shop-dialog__close" data-bcx-close-dialog aria-label="' . esc_attr__( 'Close', 'shadcn-blocks' ) . '">&times;</button></header>';
	echo '<div class="bcx-shop-dialog__body">' . do_blocks( $chart->post_content ) . '</div>';
	echo '</div></dialog></div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'shadcn_blocks_render_product_size_chart', 15 );

/**
 * 3. Inject Global Product Tabs assigned globally or matching product categories.
 *
 * @param array<string, array<string, mixed>> $tabs Existing WooCommerce product tabs.
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_add_global_product_tabs( array $tabs ): array {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$tab_ids = get_transient( 'shadcn_blocks_product_tab_ids' );
	if ( ! is_array( $tab_ids ) ) {
		$tab_ids = get_posts(
			array(
				'post_type'              => 'shadcn_product_tab',
				'post_status'            => 'publish',
				'posts_per_page'         => 10,
				'orderby'                => 'menu_order',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$tab_ids = array_values( array_map( 'absint', $tab_ids ) );
		set_transient( 'shadcn_blocks_product_tab_ids', $tab_ids, 12 * HOUR_IN_SECONDS );
	}

	if ( empty( $tab_ids ) ) {
		return $tabs;
	}

	$cats    = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );
	$cat_ids = is_wp_error( $cats ) ? array() : array_map( 'absint', $cats );

	foreach ( $tab_ids as $index => $tab_id ) {
		$tab_post = get_post( (int) $tab_id );
		if ( ! $tab_post instanceof WP_Post || 'publish' !== $tab_post->post_status ) {
			continue;
		}
		$tab_cats = wp_get_post_terms( $tab_post->ID, 'product_cat', array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $tab_cats ) && ! empty( $tab_cats ) ) {
			if ( empty( array_intersect( $cat_ids, array_map( 'absint', $tab_cats ) ) ) ) {
				continue;
			}
		}

		$tabs[ 'shadcn_tab_' . $tab_post->ID ] = array(
			'title'    => get_the_title( $tab_post ),
			'priority' => 40 + (int) $tab_post->menu_order + $index,
			'callback' => static function () use ( $tab_post ): void {
				echo '<div class="bcx-global-product-tab">' . do_blocks( $tab_post->post_content ) . '</div>';
			},
		);
	}

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'shadcn_blocks_add_global_product_tabs', 25 );

/**
 * 4. Archive Secondary Image Hover Swap (zero JS).
 */
function shadcn_blocks_render_archive_hover_image(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$gallery_ids = $product->get_gallery_image_ids();
	if ( empty( $gallery_ids ) ) {
		return;
	}
	echo wp_get_attachment_image(
		(int) $gallery_ids[0],
		'woocommerce_thumbnail',
		false,
		array(
			'class'   => 'bcx-wc-hover-img',
			'loading' => 'lazy',
			'alt'     => '',
		)
	);
}
add_action( 'woocommerce_before_shop_loop_item_title', 'shadcn_blocks_render_archive_hover_image', 11 );

/**
 * Render compact archive swatches for variable products.
 *
 * @param WC_Product $product Product object.
 */
function shadcn_blocks_render_archive_swatches( $product ): void {
	if ( ! $product instanceof WC_Product_Variable || ! get_option( 'shadcn_shop_kit_swatches_enabled', true ) ) {
		return;
	}
	$attrs = $product->get_variation_attributes();
	if ( empty( $attrs ) ) {
		return;
	}
	$first = array_key_first( $attrs );
	if ( ! is_string( $first ) || empty( $attrs[ $first ] ) || ! is_array( $attrs[ $first ] ) ) {
		return;
	}

	$attr_key   = 'attribute_' . sanitize_title( $first );
	$is_tax     = taxonomy_exists( $first );
	$is_color   = false !== stripos( $first, 'color' ) || false !== stripos( $first, 'colour' );
	$permalink  = $product->get_permalink();
	$variations = array_slice( (array) $product->get_available_variations(), 0, 36 );
	$var_map    = array();

	foreach ( $variations as $var ) {
		if ( ! is_array( $var ) || empty( $var['attributes'] ) || ! is_array( $var['attributes'] ) ) {
			continue;
		}
		$val = (string) ( $var['attributes'][ $attr_key ] ?? '' );
		if ( '' !== $val && ! isset( $var_map[ $val ] ) ) {
			$var_map[ $val ] = $var;
		}
	}

	echo '<div class="bcx-archive-swatches" role="group" aria-label="' . esc_attr__( 'Available options', 'shadcn-blocks' ) . '">';
	foreach ( array_slice( $attrs[ $first ], 0, 6 ) as $val ) {
		$slug  = (string) $val;
		$label = $slug;
		$color = '';
		if ( $is_tax ) {
			$term = get_term_by( 'slug', $slug, $first );
			if ( $term instanceof WP_Term ) {
				$label = $term->name;
				$color = sanitize_hex_color( (string) get_term_meta( $term->term_id, '_shadcn_swatch_color', true ) ) ?: '';
			}
		}
		if ( '' === $color && $is_color && preg_match( '/^[a-z]{3,20}$/i', $slug ) ) {
			$color = strtolower( $slug );
		}

		$matched    = $var_map[ $slug ] ?? null;
		$img_src    = '';
		$img_srcset = '';
		$price_html = '';
		if ( is_array( $matched ) ) {
			if ( ! empty( $matched['image'] ) && is_array( $matched['image'] ) ) {
				$img_src    = (string) ( $matched['image']['thumb_src'] ?? $matched['image']['src'] ?? '' );
				$img_srcset = (string) ( $matched['image']['srcset'] ?? '' );
			}
			if ( ! empty( $matched['price_html'] ) ) {
				$price_html = wp_kses_post( (string) $matched['price_html'] );
			}
		}
		$opt_url = add_query_arg( $attr_key, $slug, $permalink );
		$style   = '' !== $color ? ' style="background-color:' . esc_attr( $color ) . ';"' : '';
		$cls     = 'bcx-archive-swatch' . ( '' !== $color ? ' bcx-archive-swatch--color' : ' bcx-archive-swatch--label' );

		echo '<button type="button" class="' . esc_attr( $cls ) . '"' . $style
			. ' data-bcx-archive-swatch'
			. ' data-attr="' . esc_attr( $attr_key ) . '"'
			. ' data-val="' . esc_attr( $slug ) . '"'
			. ( '' !== $img_src ? ' data-image="' . esc_url( $img_src ) . '"' : '' )
			. ( '' !== $img_srcset ? ' data-srcset="' . esc_attr( $img_srcset ) . '"' : '' )
			. ( '' !== $price_html ? ' data-price-html="' . esc_attr( $price_html ) . '"' : '' )
			. ' data-url="' . esc_url( $opt_url ) . '"'
			. ' aria-pressed="false"'
			. ' title="' . esc_attr( $label ) . '">';
		if ( '' !== $color ) {
			echo '<span class="screen-reader-text">' . esc_html( $label ) . '</span>';
		} else {
			echo '<span class="bcx-archive-swatch__label">' . esc_html( $label ) . '</span>';
		}
		echo '</button>';
	}
	echo '</div>';
}

/**
 * 5. Wishlist Toggle Button + REST Sync + [shadcn_wishlist] Shortcode.
 */
function shadcn_blocks_render_wishlist_button(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$pid   = (int) $product->get_id();
	$label = sprintf(
		/* translators: %s: product title */
		__( 'Toggle wishlist: %s', 'shadcn-blocks' ),
		$product->get_name()
	);
	echo '<button type="button" class="bcx-wishlist-btn" data-bcx-wishlist="' . $pid . '" aria-pressed="false" aria-label="' . esc_attr( $label ) . '"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg></button>';
}
add_action( 'woocommerce_after_add_to_cart_button', 'shadcn_blocks_render_wishlist_button', 20 );

/**
 * Register REST route to sync logged-in user wishlists.
 */
function shadcn_blocks_register_wishlist_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/wishlist',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => static function (): bool {
					return is_user_logged_in();
				},
				'callback'            => static function (): WP_REST_Response {
					$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_shadcn_wishlist', true ) ) ) ) );
					return rest_ensure_response( array( 'ids' => $ids ) );
				},
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static function (): bool {
					return is_user_logged_in();
				},
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$pid = absint( $request->get_param( 'product_id' ) );
					$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_shadcn_wishlist', true ) ) ) ) );
					if ( $pid > 0 ) {
						if ( in_array( $pid, $ids, true ) ) {
							$ids = array_values( array_diff( $ids, array( $pid ) ) );
						} else {
							$ids[] = $pid;
						}
						update_user_meta( get_current_user_id(), '_shadcn_wishlist', $ids );
					}
					return rest_ensure_response( array( 'ids' => $ids ) );
				},
			),
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_wishlist_rest' );

/**
 * Render [shadcn_wishlist] shortcode grid.
 *
 * @return string
 */
function shadcn_blocks_wishlist_shortcode(): string {
	$ids = is_user_logged_in()
		? array_values( array_unique( array_filter( array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_shadcn_wishlist', true ) ) ) ) )
		: array();

	if ( ! is_user_logged_in() ) {
		return '<div class="bcx-wishlist-grid" data-bcx-wishlist-grid data-bcx-wishlist-guest="1"><p class="bcx-wishlist-empty">' . esc_html__( 'Your wishlist is empty.', 'shadcn-blocks' ) . '</p></div>';
	}

	if ( empty( $ids ) ) {
		return '<div class="bcx-wishlist-empty" data-bcx-wishlist-grid>' . esc_html__( 'Your wishlist is empty.', 'shadcn-blocks' ) . '</div>';
	}

	ob_start();
	echo '<div class="bcx-wishlist-grid" data-bcx-wishlist-grid>';
	foreach ( $ids as $pid ) {
		$prod = wc_get_product( $pid );
		if ( ! $prod ) {
			continue;
		}
		echo '<article class="bcx-wishlist-card">';
		echo '<a href="' . esc_url( $prod->get_permalink() ) . '" class="bcx-wishlist-card__img">' . $prod->get_image( 'woocommerce_thumbnail' ) . '</a>';
		echo '<h4 class="bcx-wishlist-card__title"><a href="' . esc_url( $prod->get_permalink() ) . '">' . esc_html( $prod->get_name() ) . '</a></h4>';
		echo '<div class="bcx-wishlist-card__price">' . wp_kses_post( $prod->get_price_html() ) . '</div>';
		echo '<a href="' . esc_url( $prod->add_to_cart_url() ) . '" class="bc-btn bc-btn--sm bc-btn--primary">' . esc_html( $prod->add_to_cart_text() ) . '</a>';
		echo '</article>';
	}
	echo '</div>';
	return (string) ob_get_clean();
}
add_shortcode( 'shadcn_wishlist', 'shadcn_blocks_wishlist_shortcode' );

/**
 * Public product cards for guest wishlists stored in localStorage.
 */
function shadcn_blocks_register_wishlist_products_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/wishlist-products',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( function_exists( 'shadcn_blocks_rate_limit' ) && ! shadcn_blocks_rate_limit( 'wishlist-products', 30, 60 ) ) {
					return new WP_REST_Response( array( 'items' => array() ), 429 );
				}
				$raw = (string) $request->get_param( 'ids' );
				$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) ), 0, 24 );
				$items = array();
				foreach ( $ids as $pid ) {
					$prod = wc_get_product( $pid );
					if ( ! $prod || 'publish' !== $prod->get_status() ) {
						continue;
					}
					$items[] = array(
						'id'        => $pid,
						'name'      => $prod->get_name(),
						'permalink' => $prod->get_permalink(),
						'price'     => wp_kses_post( $prod->get_price_html() ),
						'image'     => $prod->get_image( 'woocommerce_thumbnail' ),
						'cart_url'  => $prod->add_to_cart_url(),
						'cart_text' => $prod->add_to_cart_text(),
					);
				}
				$response = rest_ensure_response( array( 'items' => $items ) );
				if ( $response instanceof WP_REST_Response ) {
					$response->header( 'Cache-Control', 'public, max-age=60' );
				}
				return $response;
			},
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_wishlist_products_rest' );

/**
 * 6. Extra Bottom SEO Description on Product Categories.
 */
function shadcn_blocks_product_cat_extra_desc_field( WP_Term $term ): void {
	$val = (string) get_term_meta( $term->term_id, '_shadcn_extra_cat_desc', true );
	echo '<tr class="form-field"><th scope="row"><label for="shadcn_extra_cat_desc">' . esc_html__( 'Bottom SEO Description', 'shadcn-blocks' ) . '</label></th><td>';
	wp_editor( $val, 'shadcn_extra_cat_desc', array( 'textarea_name' => 'shadcn_extra_cat_desc', 'textarea_rows' => 6 ) );
	echo '<p class="description">' . esc_html__( 'Displayed below the product grid on this category archive.', 'shadcn-blocks' ) . '</p></td></tr>';
}
add_action( 'product_cat_edit_form_fields', 'shadcn_blocks_product_cat_extra_desc_field', 20 );

/**
 * Save extra category description term meta.
 *
 * @param int $term_id Term ID.
 */
function shadcn_blocks_save_product_cat_extra_desc( int $term_id ): void {
	if ( ! isset( $_POST['shadcn_extra_cat_desc'] ) || ! current_user_can( 'manage_product_terms' ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Handled by WP term save nonce.
	update_term_meta( $term_id, '_shadcn_extra_cat_desc', wp_kses_post( wp_unslash( $_POST['shadcn_extra_cat_desc'] ) ) );
}
add_action( 'edited_product_cat', 'shadcn_blocks_save_product_cat_extra_desc' );

/**
 * Output extra category description below the product archive loop.
 */
function shadcn_blocks_render_product_cat_extra_desc(): void {
	if ( ! is_product_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	$desc = (string) get_term_meta( $term->term_id, '_shadcn_extra_cat_desc', true );
	if ( '' !== trim( $desc ) ) {
		echo '<section class="bcx-extra-cat-desc">' . wp_kses_post( wpautop( $desc ) ) . '</section>';
	}
}
add_action( 'woocommerce_after_shop_loop', 'shadcn_blocks_render_product_cat_extra_desc', 25 );

/**
 * 7. Dynamic Cart Notice & 1-Click Checkout Order Bump (option-driven).
 */
function shadcn_blocks_render_dynamic_cart_notice(): void {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$cfg = get_option( 'shadcn_shop_kit_cart_notice', array() );
	if ( ! is_array( $cfg ) || empty( $cfg['enabled'] ) || empty( $cfg['message'] ) ) {
		return;
	}
	$min = (float) ( $cfg['min_subtotal'] ?? 0 );
	$max = (float) ( $cfg['max_subtotal'] ?? 0 );
	$sub = (float) WC()->cart->get_subtotal();
	if ( $min > 0 && $sub < $min ) {
		return;
	}
	if ( $max > 0 && $sub > $max ) {
		return;
	}
	$remaining = $max > 0 ? wc_price( max( 0, $max - $sub ) ) : '';
	$msg       = str_replace( '{remaining}', $remaining, (string) $cfg['message'] );
	echo '<div class="bcx-cart-notice" role="status">' . wp_kses_post( $msg );
	if ( ! empty( $cfg['cta_label'] ) && ! empty( $cfg['cta_url'] ) ) {
		echo ' <a class="bcx-cart-notice__cta" href="' . esc_url( (string) $cfg['cta_url'] ) . '">' . esc_html( (string) $cfg['cta_label'] ) . '</a>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_cart', 'shadcn_blocks_render_dynamic_cart_notice', 15 );
add_action( 'woocommerce_before_checkout_form', 'shadcn_blocks_render_dynamic_cart_notice', 15 );

/**
 * 8. Product Brands Taxonomy (registered only if not already provided by WooCommerce/plugin).
 */
function shadcn_blocks_register_product_brand_taxonomy(): void {
	if ( taxonomy_exists( 'product_brand' ) ) {
		return;
	}
	register_taxonomy(
		'product_brand',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Brands', 'shadcn-blocks' ),
				'singular_name' => __( 'Brand', 'shadcn-blocks' ),
				'add_new_item'  => __( 'Add New Brand', 'shadcn-blocks' ),
				'search_items'  => __( 'Search Brands', 'shadcn-blocks' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'         => 'brand',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);
}
add_action( 'init', 'shadcn_blocks_register_product_brand_taxonomy', 15 );

/**
 * Inject Product Brand into WooCommerce native Product JSON-LD when missing.
 *
 * @param array<string, mixed> $markup  Product structured data.
 * @param WC_Product           $product Product instance.
 * @return array<string, mixed>
 */
function shadcn_blocks_wc_product_brand_schema( array $markup, $product ): array {
	if ( function_exists( 'shadcn_blocks_has_seo_plugin' ) && shadcn_blocks_has_seo_plugin() ) {
		return $markup;
	}
	if ( ! empty( $markup['brand'] ) || ! $product instanceof WC_Product ) {
		return $markup;
	}
	$brands = wp_get_post_terms( $product->get_id(), 'product_brand', array( 'fields' => 'names' ) );
	if ( ! is_wp_error( $brands ) && ! empty( $brands[0] ) ) {
		$markup['brand'] = array(
			'@type' => 'Brand',
			'name'  => sanitize_text_field( (string) $brands[0] ),
		);
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'shadcn_blocks_wc_product_brand_schema', 20, 2 );

/**
 * Load the WooCommerce cart session for custom REST routes.
 *
 * Store API does this itself. Other REST requests skip frontend cart bootstrap,
 * and wp_loaded has already fired, so get_cart() must pull the session explicitly.
 */
function shadcn_blocks_ensure_wc_cart(): bool {
	if ( ! function_exists( 'WC' ) ) {
		return false;
	}
	if ( ( null === WC()->cart || null === WC()->session ) && function_exists( 'wc_load_cart' ) ) {
		wc_load_cart();
	}
	if ( null === WC()->cart ) {
		return false;
	}
	if ( ! did_action( 'woocommerce_load_cart_from_session' ) ) {
		WC()->cart->get_cart();
	}
	return true;
}

/**
 * 9. Sales Booster — 1-Click Checkout Order Bump.
 */
function shadcn_blocks_render_checkout_order_bump(): void {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$cfg = get_option( 'shadcn_shop_kit_order_bump', array() );
	if ( ! is_array( $cfg ) || empty( $cfg['enabled'] ) || empty( $cfg['product_id'] ) ) {
		return;
	}
	$pid     = absint( $cfg['product_id'] );
	$product = wc_get_product( $pid );
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}

	$in_cart = false;
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) ( $item['product_id'] ?? 0 ) === $pid ) {
			$in_cart = true;
			break;
		}
	}

	$badge    = ! empty( $cfg['badge'] ) ? (string) $cfg['badge'] : __( 'One-Time Offer', 'shadcn-blocks' );
	$headline = ! empty( $cfg['headline'] ) ? (string) $cfg['headline'] : sprintf( __( 'Add %s to your order', 'shadcn-blocks' ), $product->get_name() );
	$desc     = ! empty( $cfg['description'] ) ? (string) $cfg['description'] : wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 18 );

	echo '<aside class="bcx-order-bump" aria-label="' . esc_attr__( 'Order bump offer', 'shadcn-blocks' ) . '">';
	echo '<div class="bcx-order-bump__head"><span class="bcx-order-bump__badge">' . esc_html( $badge ) . '</span><span class="bcx-order-bump__price">' . wp_kses_post( $product->get_price_html() ) . '</span></div>';
	echo '<label class="bcx-order-bump__label">';
	echo '<input type="checkbox" class="bcx-order-bump__check" data-bcx-bump-toggle="' . $pid . '"' . checked( $in_cart, true, false ) . ' />';
	echo '<span class="bcx-order-bump__thumb">' . $product->get_image( array( 56, 56 ) ) . '</span>';
	echo '<span class="bcx-order-bump__body"><strong>' . esc_html( $headline ) . '</strong>';
	if ( '' !== $desc ) {
		echo '<span class="bcx-order-bump__desc">' . esc_html( $desc ) . '</span>';
	}
	echo '</span></label></aside>';
}
add_action( 'woocommerce_review_order_before_submit', 'shadcn_blocks_render_checkout_order_bump', 15 );

/**
 * 10. Sales Booster — Frequently Bought Together (uses native WooCommerce Cross-Sells).
 */
function shadcn_blocks_render_fbt_bundle(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	$cross_ids = array_slice( array_map( 'absint', $product->get_cross_sell_ids() ), 0, 3 );
	if ( empty( $cross_ids ) ) {
		return;
	}

	$bundle = array( $product );
	foreach ( $cross_ids as $cid ) {
		$cp = wc_get_product( $cid );
		if ( $cp && $cp->is_purchasable() && $cp->is_in_stock() && $cp->is_type( 'simple' ) ) {
			$bundle[] = $cp;
		}
	}
	if ( count( $bundle ) < 2 ) {
		return;
	}

	$total = 0.0;
	echo '<section class="bcx-fbt" data-bcx-fbt aria-label="' . esc_attr__( 'Frequently bought together', 'shadcn-blocks' ) . '">';
	echo '<h3 class="bcx-fbt__title">' . esc_html__( 'Frequently Bought Together', 'shadcn-blocks' ) . '</h3>';
	echo '<div class="bcx-fbt__list">';
	foreach ( $bundle as $idx => $item ) {
		$price  = (float) wc_get_price_to_display( $item );
		$total += $price;
		echo '<label class="bcx-fbt__item">';
		echo '<input type="checkbox" checked data-bcx-fbt-item="' . (int) $item->get_id() . '" data-price="' . esc_attr( (string) $price ) . '"' . ( 0 === $idx ? ' disabled' : '' ) . ' />';
		echo '<span class="bcx-fbt__thumb">' . $item->get_image( array( 64, 64 ) ) . '</span>';
		echo '<span class="bcx-fbt__info"><span class="bcx-fbt__name">' . esc_html( $item->get_name() ) . '</span><span class="bcx-fbt__price">' . wp_kses_post( $item->get_price_html() ) . '</span></span>';
		echo '</label>';
	}
	echo '</div>';
	echo '<div class="bcx-fbt__footer">';
	echo '<div class="bcx-fbt__summary">' . esc_html__( 'Total price:', 'shadcn-blocks' ) . ' <strong data-bcx-fbt-total>' . wp_kses_post( wc_price( $total ) ) . '</strong></div>';
	echo '<button type="button" class="bc-btn bc-btn--primary bcx-fbt__btn" data-bcx-fbt-submit>' . esc_html__( 'Add selected to cart', 'shadcn-blocks' ) . '</button>';
	echo '</div></section>';
}
add_action( 'woocommerce_after_single_product_summary', 'shadcn_blocks_render_fbt_bundle', 12 );

/**
 * 11. Advanced Reviews — 5-Star Rating Histogram & Helpful Voting.
 */
function shadcn_blocks_render_review_histogram(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$count = (int) $product->get_review_count();
	if ( $count < 1 ) {
		return;
	}
	$counts = array(
		5 => 0,
		4 => 0,
		3 => 0,
		2 => 0,
		1 => 0,
	);
	$wc_counts = method_exists( $product, 'get_rating_counts' ) ? (array) $product->get_rating_counts() : array();
	if ( ! empty( $wc_counts ) ) {
		foreach ( $wc_counts as $star => $star_cnt ) {
			$s = (int) $star;
			if ( isset( $counts[ $s ] ) ) {
				$counts[ $s ] = absint( $star_cnt );
			}
		}
	} else {
		$reviews = get_comments(
			array(
				'post_id'                   => $product->get_id(),
				'status'                    => 'approve',
				'type'                      => 'review',
				'update_comment_meta_cache' => true,
			)
		);
		foreach ( $reviews as $comment ) {
			$r = (int) get_comment_meta( (int) $comment->comment_ID, 'rating', true );
			if ( isset( $counts[ $r ] ) ) {
				++$counts[ $r ];
			}
		}
	}
	$avg = (float) $product->get_average_rating();
	echo '<div class="bcx-review-summary" aria-label="' . esc_attr__( 'Rating breakdown', 'shadcn-blocks' ) . '">';
	echo '<div class="bcx-review-summary__score"><strong>' . esc_html( number_format_i18n( $avg, 1 ) ) . '</strong><span>' . esc_html( sprintf( _n( '%d review', '%d reviews', $count, 'shadcn-blocks' ), $count ) ) . '</span></div>';
	echo '<div class="bcx-review-summary__bars">';
	foreach ( $counts as $star => $star_count ) {
		$pct = $count > 0 ? round( ( $star_count / $count ) * 100 ) : 0;
		echo '<div class="bcx-review-bar">';
		echo '<span class="bcx-review-bar__label">' . esc_html( sprintf( __( '%d ★', 'shadcn-blocks' ), $star ) ) . '</span>';
		echo '<div class="bcx-review-bar__track" role="progressbar" aria-valuenow="' . (int) $pct . '" aria-valuemin="0" aria-valuemax="100"><span class="bcx-review-bar__fill" style="inline-size:' . (int) $pct . '%"></span></div>';
		echo '<span class="bcx-review-bar__count">' . (int) $star_count . '</span>';
		echo '</div>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_review_before_comment_list', 'shadcn_blocks_render_review_histogram', 10 );

/**
 * Render Helpful Yes/No voting buttons below each product review.
 *
 * @param WP_Comment $comment Review comment object.
 */
function shadcn_blocks_render_review_helpful_buttons( WP_Comment $comment ): void {
	if ( 'review' !== $comment->comment_type ) {
		return;
	}
	$cid  = (int) $comment->comment_ID;
	$up   = absint( get_comment_meta( $cid, '_shadcn_helpful_up', true ) );
	$down = absint( get_comment_meta( $cid, '_shadcn_helpful_down', true ) );
	echo '<div class="bcx-review-helpful" data-bcx-review-id="' . $cid . '">';
	echo '<span class="bcx-review-helpful__label">' . esc_html__( 'Helpful?', 'shadcn-blocks' ) . '</span>';
	echo '<button type="button" class="bcx-review-helpful__btn" data-bcx-review-vote="up" data-comment-id="' . $cid . '" aria-pressed="false">' . esc_html__( 'Yes', 'shadcn-blocks' ) . ' (<span data-bcx-vote-count="up">' . $up . '</span>)</button>';
	echo '<button type="button" class="bcx-review-helpful__btn" data-bcx-review-vote="down" data-comment-id="' . $cid . '" aria-pressed="false">' . esc_html__( 'No', 'shadcn-blocks' ) . ' (<span data-bcx-vote-count="down">' . $down . '</span>)</button>';
	echo '</div>';
}
add_action( 'woocommerce_review_after_comment_text', 'shadcn_blocks_render_review_helpful_buttons', 20 );

/**
 * Register REST routes for Order Bump, Frequently Bought Together, and Review Voting.
 */
function shadcn_blocks_register_shop_kit_booster_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/order-bump',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => 'shadcn_blocks_rest_nonce_permission',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( ! shadcn_blocks_rate_limit( 'order-bump', 20, 60 ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 429 );
				}
				if ( shadcn_blocks_catalog_mode_enabled() ) {
					return new WP_REST_Response( array( 'ok' => false ), 403 );
				}
				if ( ! shadcn_blocks_ensure_wc_cart() ) {
					return new WP_REST_Response( array( 'ok' => false ), 503 );
				}
				$pid    = absint( $request->get_param( 'product_id' ) );
				$action = sanitize_key( (string) $request->get_param( 'action' ) );
				if ( $pid < 1 ) {
					return new WP_REST_Response( array( 'ok' => false ), 400 );
				}
				$in_cart = false;
				if ( 'remove' === $action ) {
					foreach ( WC()->cart->get_cart() as $key => $item ) {
						if ( (int) ( $item['product_id'] ?? 0 ) === $pid ) {
							WC()->cart->remove_cart_item( $key );
						}
					}
				} else {
					$prod = wc_get_product( $pid );
					if ( ! $prod || 'publish' !== $prod->get_status() || ! $prod->is_purchasable() || ! $prod->is_in_stock() ) {
						return new WP_REST_Response( array( 'ok' => false ), 400 );
					}
					WC()->cart->add_to_cart( $pid, 1 );
					$in_cart = true;
				}
				return rest_ensure_response(
					array(
						'ok'         => true,
						'in_cart'    => $in_cart,
						'cart_count' => (int) WC()->cart->get_cart_contents_count(),
					)
				);
			},
		)
	);

	register_rest_route(
		'shadcn-blocks/v1',
		'/fbt-add',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => 'shadcn_blocks_rest_nonce_permission',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( ! shadcn_blocks_rate_limit( 'fbt-add', 20, 60 ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 429 );
				}
				if ( shadcn_blocks_catalog_mode_enabled() ) {
					return new WP_REST_Response( array( 'ok' => false ), 403 );
				}
				if ( ! shadcn_blocks_ensure_wc_cart() ) {
					return new WP_REST_Response( array( 'ok' => false ), 503 );
				}
				$raw_ids = (array) $request->get_param( 'product_ids' );
				$ids     = array_values( array_unique( array_filter( array_map( 'absint', $raw_ids ) ) ) );
				$added   = 0;
				foreach ( array_slice( $ids, 0, 6 ) as $pid ) {
					$prod = wc_get_product( $pid );
					if ( $prod && $prod->is_purchasable() && $prod->is_in_stock() ) {
						if ( WC()->cart->add_to_cart( $pid, 1 ) ) {
							++$added;
						}
					}
				}
				return rest_ensure_response(
					array(
						'ok'         => $added > 0,
						'added'      => $added,
						'cart_count' => (int) WC()->cart->get_cart_contents_count(),
					)
				);
			},
		)
	);

	register_rest_route(
		'shadcn-blocks/v1',
		'/review-vote',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => 'shadcn_blocks_rest_nonce_permission',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( ! shadcn_blocks_rate_limit( 'review-vote', 20, 60 ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 429 );
				}
				$cid  = absint( $request->get_param( 'comment_id' ) );
				$vote = sanitize_key( (string) $request->get_param( 'vote' ) );
				if ( $cid < 1 || ! in_array( $vote, array( 'up', 'down' ), true ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 400 );
				}
				$comment = get_comment( $cid );
				if ( ! $comment || 'review' !== $comment->comment_type || '1' !== (string) $comment->comment_approved ) {
					return new WP_REST_Response( array( 'ok' => false ), 404 );
				}
				$voter = is_user_logged_in()
					? 'u' . get_current_user_id()
					: 'ip' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' ) );
				$seen  = 'bcx_vote_' . $cid . '_' . $voter;
				if ( get_transient( $seen ) ) {
					return rest_ensure_response(
						array(
							'ok'      => false,
							'already' => true,
							'up'      => absint( get_comment_meta( $cid, '_shadcn_helpful_up', true ) ),
							'down'    => absint( get_comment_meta( $cid, '_shadcn_helpful_down', true ) ),
						)
					);
				}
				set_transient( $seen, $vote, 30 * DAY_IN_SECONDS );
				$meta_key = 'up' === $vote ? '_shadcn_helpful_up' : '_shadcn_helpful_down';
				$new_val  = absint( get_comment_meta( $cid, $meta_key, true ) ) + 1;
				update_comment_meta( $cid, $meta_key, $new_val );
				return rest_ensure_response(
					array(
						'ok'   => true,
						'up'   => absint( get_comment_meta( $cid, '_shadcn_helpful_up', true ) ),
						'down' => absint( get_comment_meta( $cid, '_shadcn_helpful_down', true ) ),
					)
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_shop_kit_booster_rest' );

/**
 * 12. Custom Add-to-Cart Button Text (option-driven per product type).
 *
 * @param string     $text    Default WooCommerce button text.
 * @param WC_Product $product Product object.
 */
function shadcn_blocks_custom_atc_text( string $text, $product ): string {
	$cfg = get_option( 'shadcn_shop_kit_atc_text', array() );
	if ( ! is_array( $cfg ) || ! $product instanceof WC_Product ) {
		return $text;
	}
	$type = $product->get_type();
	if ( ! empty( $cfg[ $type ] ) && is_string( $cfg[ $type ] ) ) {
		return sanitize_text_field( $cfg[ $type ] );
	}
	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'shadcn_blocks_custom_atc_text', 20, 2 );

/**
 * Override single product Add-to-Cart button label when configured.
 *
 * @param string $text Default WooCommerce single button text.
 */
function shadcn_blocks_custom_single_atc_text( string $text ): string {
	$cfg = get_option( 'shadcn_shop_kit_atc_text', array() );
	if ( is_array( $cfg ) && ! empty( $cfg['single'] ) && is_string( $cfg['single'] ) ) {
		return sanitize_text_field( $cfg['single'] );
	}
	return $text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'shadcn_blocks_custom_single_atc_text', 20 );

/**
 * 13. Checkout Coupon URL Auto-Apply (?coupon=CODE) with empty-cart session persistence.
 */
function shadcn_blocks_auto_apply_url_coupon(): void {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->session ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public shareable coupon link.
	$raw_code = isset( $_GET['coupon'] ) ? wp_unslash( $_GET['coupon'] ) : '';
	$code     = '' !== $raw_code ? wc_format_coupon_code( sanitize_text_field( (string) $raw_code ) ) : '';

	if ( '' !== $code ) {
		if ( WC()->cart->is_empty() ) {
			WC()->session->set( 'shadcn_pending_coupon', $code );
			if ( ! wc_has_notice( sprintf( __( 'Coupon "%s" will be applied once you add an item to your cart.', 'shadcn-blocks' ), $code ), 'notice' ) ) {
				wc_add_notice( sprintf( __( 'Coupon "%s" will be applied once you add an item to your cart.', 'shadcn-blocks' ), $code ), 'notice' );
			}
		} elseif ( ! WC()->cart->has_discount( $code ) ) {
			WC()->cart->apply_coupon( $code );
			WC()->session->__unset( 'shadcn_pending_coupon' );
		}
		return;
	}

	$pending = (string) WC()->session->get( 'shadcn_pending_coupon', '' );
	if ( '' !== $pending && ! WC()->cart->is_empty() ) {
		if ( ! WC()->cart->has_discount( $pending ) ) {
			WC()->cart->apply_coupon( $pending );
		}
		WC()->session->__unset( 'shadcn_pending_coupon' );
	}
}
add_action( 'wp_loaded', 'shadcn_blocks_auto_apply_url_coupon', 25 );

/**
 * 14. Single-Product AJAX Add-to-Cart REST Endpoint.
 */
function shadcn_blocks_register_ajax_atc_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/ajax-add-to-cart',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => 'shadcn_blocks_rest_nonce_permission',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( ! shadcn_blocks_rate_limit( 'ajax-add-to-cart', 30, 60 ) ) {
					return new WP_REST_Response( array( 'ok' => false, 'message' => __( 'Too many requests.', 'shadcn-blocks' ) ), 429 );
				}
				if ( shadcn_blocks_catalog_mode_enabled() ) {
					return new WP_REST_Response( array( 'ok' => false, 'message' => __( 'Purchasing is disabled.', 'shadcn-blocks' ) ), 403 );
				}
				if ( ! shadcn_blocks_ensure_wc_cart() ) {
					return new WP_REST_Response( array( 'ok' => false, 'message' => __( 'Cart unavailable.', 'shadcn-blocks' ) ), 503 );
				}
				$pid          = absint( $request->get_param( 'product_id' ) );
				$variation_id = absint( $request->get_param( 'variation_id' ) );
				$qty          = max( 1, absint( $request->get_param( 'quantity' ) ?: 1 ) );
				$variation    = array();
				$raw_attrs    = $request->get_param( 'attributes' );
				if ( is_array( $raw_attrs ) ) {
					foreach ( $raw_attrs as $k => $v ) {
						$variation[ sanitize_text_field( (string) $k ) ] = sanitize_text_field( (string) $v );
					}
				}
				if ( $pid < 1 ) {
					return new WP_REST_Response( array( 'ok' => false, 'message' => __( 'Invalid product.', 'shadcn-blocks' ) ), 400 );
				}

				$added = WC()->cart->add_to_cart( $pid, $qty, $variation_id, $variation );
				if ( ! $added ) {
					return new WP_REST_Response(
						array(
							'ok'      => false,
							'message' => __( 'Could not add product to cart.', 'shadcn-blocks' ),
						),
						400
					);
				}

				return rest_ensure_response(
					array(
						'ok'         => true,
						'cart_count' => (int) WC()->cart->get_cart_contents_count(),
						'message'    => __( 'Added to cart', 'shadcn-blocks' ),
					)
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_ajax_atc_rest' );

/**
 * 15. Variable Product Price Display ("From $X" / "Up to $X" instead of range).
 *
 * @param string     $price   Default HTML price range.
 * @param WC_Product $product Variable product instance.
 * @return string
 */
function shadcn_blocks_variable_price_format( string $price, $product ): string {
	$mode = sanitize_key( (string) get_option( 'shadcn_shop_kit_variation_price', 'range' ) );
	if ( 'range' === $mode || '' === $mode || ! $product instanceof WC_Product_Variable ) {
		return $price;
	}
	$prices = $product->get_variation_prices( true );
	if ( empty( $prices['price'] ) ) {
		return $price;
	}
	$min_price = (float) current( $prices['price'] );
	$max_price = (float) end( $prices['price'] );
	if ( $min_price === $max_price ) {
		return $price;
	}

	if ( 'low' === $mode ) {
		/* translators: %s: formatted lowest variation price */
		return sprintf( '<span class="bcx-price-prefix">%s</span> %s', esc_html__( 'From', 'shadcn-blocks' ), wc_price( $min_price ) );
	}
	if ( 'high' === $mode ) {
		/* translators: %s: formatted highest variation price */
		return sprintf( '<span class="bcx-price-prefix">%s</span> %s', esc_html__( 'Up to', 'shadcn-blocks' ), wc_price( $max_price ) );
	}
	return $price;
}
add_filter( 'woocommerce_variable_price_html', 'shadcn_blocks_variable_price_format', 25, 2 );
add_filter( 'woocommerce_variable_sale_price_html', 'shadcn_blocks_variable_price_format', 25, 2 );

/**
 * 16. Zero-jQuery Variation Swatches (accessible radio pills synced to native Woo <select>).
 *
 * @param string               $html Default dropdown HTML.
 * @param array<string, mixed> $args Dropdown arguments.
 * @return string
 */
function shadcn_blocks_variation_swatches_html( string $html, array $args ): string {
	if ( is_admin() || ! get_option( 'shadcn_shop_kit_swatches_enabled', true ) ) {
		return $html;
	}
	$options   = is_array( $args['options'] ?? null ) ? $args['options'] : array();
	$product   = $args['product'] ?? null;
	$attribute = (string) ( $args['attribute'] ?? '' );
	if ( empty( $options ) || ! $product instanceof WC_Product || '' === $attribute ) {
		return $html;
	}

	$selected  = (string) ( $args['selected'] ?? '' );
	$attr_name = 'attribute_' . sanitize_title( $attribute );
	$is_tax    = taxonomy_exists( $attribute );
	$is_color  = false !== stripos( $attribute, 'color' ) || false !== stripos( $attribute, 'colour' );

	$pills = '<div class="bcx-swatches" role="radiogroup" data-bcx-swatch-group="' . esc_attr( $attr_name ) . '" aria-label="' . esc_attr( wc_attribute_label( $attribute, $product ) ) . '">';
	foreach ( $options as $opt ) {
		$val   = (string) $opt;
		$label = $val;
		$color = '';

		if ( $is_tax ) {
			$term = get_term_by( 'slug', $val, $attribute );
			if ( $term instanceof WP_Term ) {
				$label = $term->name;
				$color = sanitize_hex_color( (string) get_term_meta( $term->term_id, '_shadcn_swatch_color', true ) ) ?: '';
			}
		}

		if ( '' === $color && $is_color && preg_match( '/^[a-z]{3,20}$/i', $val ) ) {
			$color = strtolower( $val );
		}

		$checked = ( $selected === $val ) ? 'true' : 'false';
		$cls     = 'bcx-swatch' . ( '' !== $color ? ' bcx-swatch--color' : '' );
		$pills  .= '<button type="button" role="radio" class="' . esc_attr( $cls ) . '" data-bcx-swatch-value="' . esc_attr( $val ) . '" aria-checked="' . $checked . '" title="' . esc_attr( $label ) . '">';
		if ( '' !== $color ) {
			$pills .= '<span class="bcx-swatch__dot" style="background-color:' . esc_attr( $color ) . ';" aria-hidden="true"></span>';
		}
		$pills .= '<span class="bcx-swatch__label">' . esc_html( $label ) . '</span></button>';
	}
	$pills .= '</div>';

	return '<div class="bcx-swatch-field">' . $pills . '<div class="bcx-swatch-native">' . $html . '</div></div>';
}
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'shadcn_blocks_variation_swatches_html', 25, 2 );

/**
 * 17. Lightweight Variation Gallery (admin field + available variation payload).
 */
function shadcn_blocks_variation_gallery_admin_field( int $loop, array $variation_data, WP_Post $variation ): void {
	$ids = (string) get_post_meta( $variation->ID, '_bcx_variation_gallery_ids', true );
	woocommerce_wp_text_input(
		array(
			'id'          => 'bcx_variation_gallery_ids_' . $loop,
			'name'        => 'bcx_variation_gallery_ids[' . $loop . ']',
			'value'       => $ids,
			'label'       => __( 'Variation Gallery Image IDs', 'shadcn-blocks' ),
			'placeholder' => __( 'e.g. 102, 105, 118', 'shadcn-blocks' ),
			'desc_tip'    => true,
			'description' => __( 'Comma-separated media attachment IDs shown when this variation is selected.', 'shadcn-blocks' ),
		)
	);
}
add_action( 'woocommerce_product_after_variable_attributes', 'shadcn_blocks_variation_gallery_admin_field', 15, 3 );

/**
 * Save variation gallery attachment IDs.
 *
 * @param int $variation_id Variation post ID.
 * @param int $loop         Loop index.
 */
function shadcn_blocks_save_variation_gallery_ids( int $variation_id, int $loop ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Handled by WooCommerce variation save nonce.
	if ( ! isset( $_POST['bcx_variation_gallery_ids'][ $loop ] ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$raw   = sanitize_text_field( wp_unslash( (string) $_POST['bcx_variation_gallery_ids'][ $loop ] ) );
	$clean = implode( ',', array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) ) );
	if ( '' !== $clean ) {
		update_post_meta( $variation_id, '_bcx_variation_gallery_ids', $clean );
	} else {
		delete_post_meta( $variation_id, '_bcx_variation_gallery_ids' );
	}
}
add_action( 'woocommerce_save_product_variation', 'shadcn_blocks_save_variation_gallery_ids', 15, 2 );

/**
 * Attach variation gallery image URLs to WooCommerce variation JSON payload.
 *
 * @param array<string, mixed> $data      Variation data array.
 * @param WC_Product           $product   Parent variable product.
 * @param WC_Product_Variation $variation Variation instance.
 * @return array<string, mixed>
 */
function shadcn_blocks_expose_variation_gallery( array $data, $product, $variation ): array {
	if ( ! $variation instanceof WC_Product_Variation ) {
		return $data;
	}
	$raw = (string) get_post_meta( $variation->get_id(), '_bcx_variation_gallery_ids', true );
	if ( '' === $raw ) {
		return $data;
	}
	$gallery = array();
	foreach ( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) as $att_id ) {
		$full  = wp_get_attachment_image_url( $att_id, 'woocommerce_single' );
		$thumb = wp_get_attachment_image_url( $att_id, 'woocommerce_gallery_thumbnail' );
		if ( $full ) {
			$gallery[] = array(
				'id'    => $att_id,
				'src'   => $full,
				'thumb' => $thumb ?: $full,
				'alt'   => (string) get_post_meta( $att_id, '_wp_attachment_image_alt', true ),
			);
		}
	}
	if ( ! empty( $gallery ) ) {
		$data['bcx_variation_gallery'] = $gallery;
	}
	return $data;
}
add_filter( 'woocommerce_available_variation', 'shadcn_blocks_expose_variation_gallery', 20, 3 );

/**
 * 18. Checkout Field Manager Lite (hide/optionalize non-essential checkout fields).
 *
 * @param array<string, array<string, mixed>> $fields WooCommerce checkout fields.
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_filter_checkout_fields( array $fields ): array {
	$cfg = get_option( 'shadcn_shop_kit_checkout_fields', array() );
	if ( ! is_array( $cfg ) || empty( $cfg ) ) {
		return $fields;
	}
	if ( ! empty( $cfg['hide_company'] ) ) {
		unset( $fields['billing']['billing_company'], $fields['shipping']['shipping_company'] );
	}
	if ( ! empty( $cfg['hide_address_2'] ) ) {
		unset( $fields['billing']['billing_address_2'], $fields['shipping']['shipping_address_2'] );
	}
	if ( ! empty( $cfg['hide_phone'] ) ) {
		unset( $fields['billing']['billing_phone'] );
	} elseif ( ! empty( $cfg['optional_phone'] ) && isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required'] = false;
	}
	if ( ! empty( $cfg['hide_order_notes'] ) ) {
		unset( $fields['order']['order_comments'] );
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'shadcn_blocks_filter_checkout_fields', 30 );

/**
 * Disable order notes section cleanly when hide_order_notes is enabled.
 */
function shadcn_blocks_filter_order_notes_enabled( bool $enabled ): bool {
	$cfg = get_option( 'shadcn_shop_kit_checkout_fields', array() );
	if ( is_array( $cfg ) && ! empty( $cfg['hide_order_notes'] ) ) {
		return false;
	}
	return $enabled;
}
add_filter( 'woocommerce_enable_order_notes_field', 'shadcn_blocks_filter_order_notes_enabled', 30 );

/**
 * Apply checkout field lite settings to default address fields used by Cart/Checkout blocks.
 *
 * @param array<string, array<string, mixed>> $fields Address fields.
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_filter_default_address_fields( array $fields ): array {
	$cfg = get_option( 'shadcn_shop_kit_checkout_fields', array() );
	if ( ! is_array( $cfg ) || empty( $cfg ) ) {
		return $fields;
	}
	if ( ! empty( $cfg['hide_company'] ) ) {
		unset( $fields['company'] );
	}
	if ( ! empty( $cfg['hide_address_2'] ) ) {
		unset( $fields['address_2'] );
	}
	return $fields;
}
add_filter( 'woocommerce_default_address_fields', 'shadcn_blocks_filter_default_address_fields', 30 );

/**
 * Hide or optionalize billing phone for classic and block checkout.
 *
 * @param array<string, array<string, mixed>> $fields Billing fields.
 * @return array<string, array<string, mixed>>
 */
function shadcn_blocks_filter_billing_fields( array $fields ): array {
	$cfg = get_option( 'shadcn_shop_kit_checkout_fields', array() );
	if ( ! is_array( $cfg ) || empty( $cfg ) ) {
		return $fields;
	}
	if ( ! empty( $cfg['hide_phone'] ) ) {
		unset( $fields['billing_phone'] );
	} elseif ( ! empty( $cfg['optional_phone'] ) && isset( $fields['billing_phone'] ) ) {
		$fields['billing_phone']['required'] = false;
	}
	if ( ! empty( $cfg['hide_company'] ) ) {
		unset( $fields['billing_company'] );
	}
	if ( ! empty( $cfg['hide_address_2'] ) ) {
		unset( $fields['billing_address_2'] );
	}
	return $fields;
}
add_filter( 'woocommerce_billing_fields', 'shadcn_blocks_filter_billing_fields', 30 );

/**
 * Whether the catalog is in browse-only mode.
 */
function shadcn_blocks_catalog_mode_enabled(): bool {
	return (bool) get_option( 'shadcn_shop_kit_catalog_mode', false );
}

/**
 * Hide purchase actions while catalog mode is on.
 *
 * @param bool $purchasable Whether the product can be purchased.
 */
function shadcn_blocks_catalog_mode_purchasable( bool $purchasable ): bool {
	return shadcn_blocks_catalog_mode_enabled() ? false : $purchasable;
}
add_filter( 'woocommerce_is_purchasable', 'shadcn_blocks_catalog_mode_purchasable', 40 );

/**
 * Show each published variation as its own catalog item.
 */
function shadcn_blocks_show_variations_enabled(): bool {
	return (bool) get_option( 'shadcn_shop_kit_show_variations', false );
}

/**
 * Include variations in the shop query and drop their variable parents.
 *
 * @param WP_Query $query Product query.
 */
function shadcn_blocks_show_variations_query( $query ): void {
	if ( ! shadcn_blocks_show_variations_enabled() || ! $query instanceof WP_Query ) {
		return;
	}

	// Keep the product archive query var so the shop template still resolves.
	add_filter( 'posts_clauses', 'shadcn_blocks_show_variations_clauses', 20, 2 );

	$parent_ids = get_transient( 'shadcn_blocks_variable_parent_ids' );
	if ( ! is_array( $parent_ids ) ) {
		$parent_ids = get_posts(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => 500,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'tax_query'              => array(
					array(
						'taxonomy' => 'product_type',
						'field'    => 'slug',
						'terms'    => 'variable',
					),
				),
			)
		);
		$parent_ids = array_values( array_map( 'absint', $parent_ids ) );
		set_transient( 'shadcn_blocks_variable_parent_ids', $parent_ids, 12 * HOUR_IN_SECONDS );
	}
	if ( ! empty( $parent_ids ) ) {
		$excluded = array_map( 'absint', (array) $query->get( 'post__not_in' ) );
		$query->set( 'post__not_in', array_values( array_unique( array_merge( $excluded, $parent_ids ) ) ) );
	}
}
add_action( 'woocommerce_product_query', 'shadcn_blocks_show_variations_query' );

/**
 * Let the product archive SQL include published variations.
 *
 * @param array<string, string> $clauses Query clauses.
 * @return array<string, string>
 */
function shadcn_blocks_show_variations_clauses( array $clauses, $query = null ): array {
	if ( ! $query instanceof WP_Query || 'product_query' !== $query->get( 'wc_query' ) ) {
		return $clauses;
	}
	global $wpdb;
	$clauses['where'] = (string) preg_replace(
		'/\b' . preg_quote( $wpdb->posts, '/' ) . '\.post_type\s*=\s*\'product\'/',
		$wpdb->posts . '.post_type IN (\'product\',\'product_variation\')',
		(string) $clauses['where'],
		1
	);
	return $clauses;
}

/**
 * Let published variations appear in catalog loops when that mode is on.
 *
 * @param bool $visible    Current visibility.
 * @param int  $product_id Product or variation ID.
 */
function shadcn_blocks_variation_catalog_visibility( bool $visible, int $product_id ): bool {
	if ( $visible || ! shadcn_blocks_show_variations_enabled() ) {
		return $visible;
	}
	$product = wc_get_product( $product_id );
	return $product instanceof WC_Product && $product->is_type( 'variation' ) && 'publish' === get_post_status( $product_id );
}
add_filter( 'woocommerce_product_is_visible', 'shadcn_blocks_variation_catalog_visibility', 20, 2 );

/**
 * Load Shop Kit Pro extensions (Checkout Blocks fields, variation video/zoom,
 * linked variations, product bundles, configurator add-ons, multi-step checkout).
 */
if ( file_exists( __DIR__ . '/shop-kit-pro.php' ) ) {
	require_once __DIR__ . '/shop-kit-pro.php';
}
