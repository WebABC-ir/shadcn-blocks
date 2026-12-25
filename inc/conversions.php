<?php
/**
 * Conversion Engine (Popups, Slide-ins, Banners & In-Content Injections).
 *
 * Cherry-picked from Kadence Conversions: zero-bloat Gutenberg CPT with
 * native <dialog> popups, logical LTR/RTL slide-ins, smart triggers (time,
 * scroll, exit-intent, click, WooCommerce cart), scheduling/targeting rules,
 * and navigator.sendBeacon() local impression/conversion counters.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the shadcn_conversion CPT.
 */
function shadcn_blocks_register_conversion_cpt(): void {
	register_post_type(
		'shadcn_conversion',
		array(
			'labels'          => array(
				'name'          => __( 'Conversions', 'shadcn-blocks' ),
				'singular_name' => __( 'Conversion', 'shadcn-blocks' ),
				'add_new_item'  => __( 'Add New Conversion', 'shadcn-blocks' ),
				'edit_item'     => __( 'Edit Conversion', 'shadcn-blocks' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'shadcn-blocks',
			'show_in_rest'    => true,
			'supports'        => array( 'title', 'editor', 'custom-fields' ),
			'capability_type' => 'page',
		)
	);

	$meta_fields = array(
		'_bcx_conv_type'          => 'string',  // popup | slidein | banner | in_content
		'_bcx_conv_trigger'       => 'string',  // time | scroll | exit_intent | load | click
		'_bcx_conv_delay'         => 'integer', // seconds (time trigger)
		'_bcx_conv_scroll'        => 'integer', // percent 1-100 (scroll trigger)
		'_bcx_conv_selector'      => 'string',  // CSS selector (click trigger)
		'_bcx_conv_position'      => 'string',  // end | start | top | bottom
		'_bcx_conv_paragraph'     => 'integer', // after Nth paragraph (in_content)
		'_bcx_conv_cooldown'      => 'integer', // days to hide after dismiss
		'_bcx_conv_target'        => 'string',  // all | front_page | posts | pages | woocommerce
		'_bcx_conv_auth'          => 'string',  // any | logged_in | logged_out
		'_bcx_conv_device'        => 'string',  // all | desktop | mobile
		'_bcx_conv_min_cart'      => 'number',  // optional WooCommerce cart subtotal threshold
		'_bcx_conv_starts'            => 'string',  // optional YYYY-MM-DD HH:MM
		'_bcx_conv_expires'           => 'string',  // optional YYYY-MM-DD HH:MM
		'_bcx_conv_recurring_days'    => 'string',  // comma-separated weekday slugs e.g. mon,fri,sat,sun
		'_bcx_conv_recurring_start'   => 'string',  // optional HH:MM daily window start
		'_bcx_conv_recurring_stop'    => 'string',  // optional HH:MM daily window end
		'_bcx_conv_utm_param'         => 'string',  // optional query match e.g. utm_source=newsletter
		'_bcx_conv_referrer'          => 'string',  // optional HTTP_REFERER substring match
		'_bcx_conv_suppress_converted' => 'boolean', // hide permanently after conversion
		'_bcx_conv_impressions'       => 'integer',
		'_bcx_conv_conversions'       => 'integer',
	);

	foreach ( $meta_fields as $key => $type ) {
		register_post_meta(
			'shadcn_conversion',
			$key,
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'auth_callback'     => static function (): bool {
					return current_user_can( 'edit_pages' );
				},
			)
		);
	}
}
add_action( 'init', 'shadcn_blocks_register_conversion_cpt' );

/**
 * Evaluate whether a conversion post should display on the current frontend request.
 *
 * @param int $post_id Conversion post ID.
 * @return bool
 */
function shadcn_blocks_conversion_matches_request( int $post_id ): bool {
	$now     = current_time( 'timestamp' );
	$starts  = (string) get_post_meta( $post_id, '_bcx_conv_starts', true );
	$expires = (string) get_post_meta( $post_id, '_bcx_conv_expires', true );

	if ( '' !== $starts && strtotime( $starts ) > $now ) {
		return false;
	}
	if ( '' !== $expires && strtotime( $expires ) < $now ) {
		return false;
	}

	$rec_days = trim( (string) get_post_meta( $post_id, '_bcx_conv_recurring_days', true ) );
	if ( '' !== $rec_days ) {
		$allowed_days = array_map( 'strtolower', array_map( 'trim', explode( ',', $rec_days ) ) );
		$today_slug   = strtolower( wp_date( 'D', $now ) );
		$today_num    = (string) wp_date( 'w', $now );
		if ( ! in_array( $today_slug, $allowed_days, true ) && ! in_array( $today_num, $allowed_days, true ) ) {
			return false;
		}
	}

	$rec_start = trim( (string) get_post_meta( $post_id, '_bcx_conv_recurring_start', true ) );
	$rec_stop  = trim( (string) get_post_meta( $post_id, '_bcx_conv_recurring_stop', true ) );
	if ( '' !== $rec_start || '' !== $rec_stop ) {
		$hhmm = wp_date( 'H:i', $now );
		if ( '' !== $rec_start && $hhmm < $rec_start ) {
			return false;
		}
		if ( '' !== $rec_stop && $hhmm > $rec_stop ) {
			return false;
		}
	}

	$utm = trim( (string) get_post_meta( $post_id, '_bcx_conv_utm_param', true ) );
	if ( '' !== $utm ) {
		$parts = explode( '=', $utm, 2 );
		$qkey  = sanitize_key( $parts[0] );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' === $qkey || ! isset( $_GET[ $qkey ] ) ) {
			return false;
		}
		if ( 2 === count( $parts ) && '' !== $parts[1] ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$qval = sanitize_text_field( wp_unslash( (string) $_GET[ $qkey ] ) );
			if ( 0 !== strcasecmp( $qval, trim( $parts[1] ) ) ) {
				return false;
			}
		}
	}

	$ref_match = trim( (string) get_post_meta( $post_id, '_bcx_conv_referrer', true ) );
	if ( '' !== $ref_match ) {
		$referer = isset( $_SERVER['HTTP_REFERER'] ) ? sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_REFERER'] ) ) : '';
		if ( '' === $referer || false === stripos( $referer, $ref_match ) ) {
			return false;
		}
	}

	$auth = sanitize_key( (string) get_post_meta( $post_id, '_bcx_conv_auth', true ) );
	if ( 'logged_in' === $auth && ! is_user_logged_in() ) {
		return false;
	}
	if ( 'logged_out' === $auth && is_user_logged_in() ) {
		return false;
	}

	$min_cart = (float) get_post_meta( $post_id, '_bcx_conv_min_cart', true );
	if ( $min_cart > 0 && function_exists( 'WC' ) && WC()->cart ) {
		if ( (float) WC()->cart->get_subtotal() < $min_cart ) {
			return false;
		}
	}

	$target = sanitize_key( (string) get_post_meta( $post_id, '_bcx_conv_target', true ) );
	switch ( $target ) {
		case 'front_page':
			return is_front_page();
		case 'posts':
			return is_singular( 'post' );
		case 'pages':
			return is_page();
		case 'woocommerce':
			return function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() );
		default:
			return true;
	}
}

/**
 * Flush cached published conversion IDs whenever a conversion CPT changes.
 *
 * @param int $post_id Changed post ID.
 */
function shadcn_blocks_flush_conversion_ids_cache( int $post_id = 0 ): void {
	if ( $post_id > 0 && 'shadcn_conversion' !== get_post_type( $post_id ) ) {
		return;
	}
	delete_transient( 'shadcn_blocks_conversion_ids' );
}
add_action( 'save_post_shadcn_conversion', 'shadcn_blocks_flush_conversion_ids_cache' );
add_action( 'deleted_post', 'shadcn_blocks_flush_conversion_ids_cache' );
add_action( 'trashed_post', 'shadcn_blocks_flush_conversion_ids_cache' );
add_action( 'untrashed_post', 'shadcn_blocks_flush_conversion_ids_cache' );

/**
 * Fetch matching published conversions for the current request (transient + request memoized).
 *
 * @return WP_Post[]
 */
function shadcn_blocks_get_active_conversions(): array {
	static $cached = null;
	if ( null !== $cached ) {
		return $cached;
	}
	if ( is_admin() || is_feed() || is_preview() ) {
		$cached = array();
		return $cached;
	}

	$ids = get_transient( 'shadcn_blocks_conversion_ids' );
	if ( ! is_array( $ids ) ) {
		$ids = get_posts(
			array(
				'post_type'              => 'shadcn_conversion',
				'post_status'            => 'publish',
				'posts_per_page'         => 20,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$ids = array_values( array_map( 'absint', $ids ) );
		set_transient( 'shadcn_blocks_conversion_ids', $ids, 12 * HOUR_IN_SECONDS );
	}

	if ( empty( $ids ) ) {
		$cached = array();
		return $cached;
	}

	$matched = array();
	foreach ( $ids as $post_id ) {
		$post = get_post( (int) $post_id );
		if ( $post instanceof WP_Post && 'publish' === $post->post_status && shadcn_blocks_conversion_matches_request( $post->ID ) ) {
			$matched[] = $post;
		}
	}

	$cached = $matched;
	return $cached;
}

/**
 * Render active overlay conversions (popup, slidein, banner) in wp_footer.
 */
function shadcn_blocks_render_overlay_conversions(): void {
	$items = shadcn_blocks_get_active_conversions();
	if ( empty( $items ) ) {
		return;
	}

	$overlays = array();
	foreach ( $items as $item ) {
		$type = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_type', true ) );
		if ( '' === $type ) {
			$type = 'popup';
		}
		if ( 'in_content' !== $type ) {
			$overlays[] = array( $item, $type );
		}
	}

	if ( empty( $overlays ) ) {
		return;
	}

	$css_rel = file_exists( SHADCN_BLOCKS_DIR . '/build/css/conversions.css' ) ? '/build/css/conversions.css' : '/assets/css/conversions.css';
	$js_rel  = file_exists( SHADCN_BLOCKS_DIR . '/build/js/conversions.js' ) ? '/build/js/conversions.js' : '/assets/js/conversions.js';
	wp_enqueue_style(
		'shadcn-blocks-conversions',
		SHADCN_BLOCKS_URI . $css_rel,
		array(),
		SHADCN_BLOCKS_VERSION
	);
	wp_enqueue_script(
		'shadcn-blocks-conversions',
		SHADCN_BLOCKS_URI . $js_rel,
		array(),
		SHADCN_BLOCKS_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'shadcn-blocks-conversions',
		'shadcnConversions',
		array(
			'endpoint' => esc_url_raw( rest_url( 'shadcn-blocks/v1/conversion-event' ) ),
		)
	);

	foreach ( $overlays as list( $item, $type ) ) {
		$trigger  = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_trigger', true ) ) ?: 'time';
		$delay    = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_delay', true ) );
		$scroll   = max( 0, min( 100, (int) get_post_meta( $item->ID, '_bcx_conv_scroll', true ) ) );
		$selector = sanitize_text_field( (string) get_post_meta( $item->ID, '_bcx_conv_selector', true ) );
		$position = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_position', true ) ) ?: ( 'banner' === $type ? 'top' : 'end' );
		$cooldown = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_cooldown', true ) );
		$device   = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_device', true ) ) ?: 'all';
		$suppress = get_post_meta( $item->ID, '_bcx_conv_suppress_converted', true );
		$sup_flag = ( '' === $suppress || (bool) $suppress ) ? '1' : '0';
		$content  = do_blocks( $item->post_content );

		$attrs = sprintf(
			'class="bcx-conv bcx-conv--%1$s bcx-conv--pos-%2$s" data-bcx-conv-id="%3$d" data-bcx-trigger="%4$s" data-bcx-delay="%5$d" data-bcx-scroll="%6$d" data-bcx-selector="%7$s" data-bcx-cooldown="%8$d" data-bcx-device="%9$s" data-bcx-suppress-converted="%11$s" aria-label="%10$s"',
			esc_attr( $type ),
			esc_attr( $position ),
			(int) $item->ID,
			esc_attr( $trigger ),
			$delay,
			$scroll,
			esc_attr( $selector ),
			$cooldown,
			esc_attr( $device ),
			esc_attr( get_the_title( $item ) ),
			esc_attr( $sup_flag )
		);

		$close_btn = '<button type="button" class="bcx-conv__close" data-bcx-conv-close aria-label="' . esc_attr__( 'Close', 'shadcn-blocks' ) . '">&times;</button>';

		if ( 'popup' === $type ) {
			echo '<dialog ' . $attrs . '><div class="bcx-conv__surface">' . $close_btn . '<div class="bcx-conv__body">' . $content . '</div></div></dialog>';
		} else {
			echo '<aside ' . $attrs . ' hidden><div class="bcx-conv__surface">' . $close_btn . '<div class="bcx-conv__body">' . $content . '</div></div></aside>';
		}
	}
}
add_action( 'wp_footer', 'shadcn_blocks_render_overlay_conversions', 40 );

/**
 * Inject in_content conversions after paragraph N on singular posts.
 *
 * @param string $content Post HTML content.
 * @return string
 */
function shadcn_blocks_inject_in_content_conversions( string $content ): string {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$items = shadcn_blocks_get_active_conversions();
	if ( empty( $items ) ) {
		return $content;
	}

	foreach ( $items as $item ) {
		if ( 'in_content' !== get_post_meta( $item->ID, '_bcx_conv_type', true ) ) {
			continue;
		}
		$after_p = max( 1, (int) get_post_meta( $item->ID, '_bcx_conv_paragraph', true ) );
		$block   = '<div class="bcx-conv bcx-conv--in-content" data-bcx-conv-id="' . (int) $item->ID . '">' . do_blocks( $item->post_content ) . '</div>';
		$parts   = explode( '</p>', $content );
		if ( count( $parts ) > $after_p ) {
			$parts[ $after_p - 1 ] .= '</p>' . $block;
			$content                = implode( '</p>', $parts );
		} else {
			$content .= $block;
		}
	}

	return $content;
}
add_filter( 'the_content', 'shadcn_blocks_inject_in_content_conversions', 25 );

/**
 * Register lightweight sendBeacon analytics REST endpoint for conversions.
 */
function shadcn_blocks_register_conversion_analytics_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/conversion-event',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => '__return_true',
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				$id    = absint( $request->get_param( 'id' ) );
				$event = sanitize_key( (string) $request->get_param( 'event' ) );
				if ( $id <= 0 || 'shadcn_conversion' !== get_post_type( $id ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 400 );
				}
				if ( ! in_array( $event, array( 'impression', 'conversion' ), true ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 400 );
				}
				$key   = 'impression' === $event ? '_bcx_conv_impressions' : '_bcx_conv_conversions';
				$count = (int) get_post_meta( $id, $key, true );
				update_post_meta( $id, $key, $count + 1 );
				return new WP_REST_Response( array( 'ok' => true ), 200 );
			},
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_conversion_analytics_rest' );

/**
 * Exclude internal non-public Shadcn Blocks CPTs from core, Yoast, and Rank Math XML sitemaps.
 *
 * @param array<string, WP_Post_Type> $post_types Sitemap post types.
 * @return array<string, WP_Post_Type>
 */
function shadcn_blocks_exclude_internal_cpts_from_sitemaps( array $post_types ): array {
	foreach ( array( 'shadcn_conversion', 'shadcn_size_chart', 'shadcn_product_tab', 'shadcn_form_entry' ) as $cpt ) {
		unset( $post_types[ $cpt ] );
	}
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'shadcn_blocks_exclude_internal_cpts_from_sitemaps' );

/**
 * Exclude internal Shadcn Blocks CPTs from Yoast SEO and Rank Math XML sitemaps.
 *
 * @param bool   $excluded  Whether excluded.
 * @param string $post_type Post type slug.
 * @return bool
 */
function shadcn_blocks_exclude_internal_cpts_from_seo_sitemaps( bool $excluded, string $post_type ): bool {
	if ( in_array( $post_type, array( 'shadcn_conversion', 'shadcn_size_chart', 'shadcn_product_tab', 'shadcn_form_entry' ), true ) ) {
		return true;
	}
	return $excluded;
}
add_filter( 'wpseo_sitemap_exclude_post_type', 'shadcn_blocks_exclude_internal_cpts_from_seo_sitemaps', 10, 2 );
add_filter( 'rank_math/sitemap/exclude_post_type', 'shadcn_blocks_exclude_internal_cpts_from_seo_sitemaps', 10, 2 );
