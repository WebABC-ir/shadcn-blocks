<?php
/**
 * Conversion Engine (Popups, Slide-ins, Banners & In-Content Injections).
 *
 * Zero-bloat Gutenberg CPT with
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
			'show_in_menu'    => false,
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
		'_bcx_conv_roles'             => 'string',  // comma-separated role slugs
		'_bcx_conv_include_ids'       => 'string',  // comma-separated post IDs
		'_bcx_conv_exclude_ids'       => 'string',  // comma-separated post IDs
		'_bcx_conv_cookie'            => 'string',  // optional cookie match name or name=value
		'_bcx_conv_min_page_views'    => 'integer', // minimum site page views before display
		'_bcx_conv_ab_partner'        => 'integer', // paired conversion ID for A/B assignment
		'_bcx_conv_min_cart_items'    => 'integer', // optional WooCommerce min cart item count
		'_bcx_conv_cart_products'     => 'string',  // optional comma-separated WC product IDs in cart
		'_bcx_conv_scroll_px'         => 'integer', // exact pixel scroll trigger
		'_bcx_conv_goal_type'         => 'string',  // any_click | form_submit | button_class
		'_bcx_conv_goal_class'        => 'string',  // CSS class for button_class goal
		'_bcx_conv_auto_close'        => 'integer', // auto-close delay in ms after conversion
		'_bcx_conv_ga4_event'         => 'string',  // custom GA4 event name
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
 * Keep one side of an A/B pair for this visitor.
 */
function shadcn_blocks_conversion_ab_allows( int $post_id ): bool {
	$partner = absint( get_post_meta( $post_id, '_bcx_conv_ab_partner', true ) );
	if ( $partner < 1 || $partner === $post_id || 'shadcn_conversion' !== get_post_type( $partner ) ) {
		return true;
	}

	$experiment = min( $post_id, $partner );
	$cookie     = 'bcx_ab_' . $experiment;
	$bucket     = isset( $_COOKIE[ $cookie ] ) ? sanitize_key( wp_unslash( (string) $_COOKIE[ $cookie ] ) ) : '';
	if ( 'a' !== $bucket && 'b' !== $bucket ) {
		$bucket = 0 === wp_rand( 0, 1 ) ? 'a' : 'b';
		if ( ! headers_sent() ) {
			setcookie( $cookie, $bucket, time() + MONTH_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
		$_COOKIE[ $cookie ] = $bucket;
	}

	$side = $post_id < $partner ? 'a' : 'b';
	return $bucket === $side;
}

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

	$min_cart       = (float) get_post_meta( $post_id, '_bcx_conv_min_cart', true );
	$min_cart_items = (int) get_post_meta( $post_id, '_bcx_conv_min_cart_items', true );
	$cart_products  = trim( (string) get_post_meta( $post_id, '_bcx_conv_cart_products', true ) );
	if ( ( $min_cart > 0 || $min_cart_items > 0 || '' !== $cart_products ) ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return false;
		}
		if ( $min_cart > 0 && (float) WC()->cart->get_subtotal() < $min_cart ) {
			return false;
		}
		if ( $min_cart_items > 0 && (int) WC()->cart->get_cart_contents_count() < $min_cart_items ) {
			return false;
		}
		if ( '' !== $cart_products ) {
			$want_ids  = array_filter( array_map( 'absint', explode( ',', $cart_products ) ) );
			$found_pid = false;
			foreach ( WC()->cart->get_cart() as $cart_item ) {
				$pid = (int) ( $cart_item['product_id'] ?? 0 );
				$vid = (int) ( $cart_item['variation_id'] ?? 0 );
				if ( in_array( $pid, $want_ids, true ) || ( $vid > 0 && in_array( $vid, $want_ids, true ) ) ) {
					$found_pid = true;
					break;
				}
			}
			if ( ! $found_pid ) {
				return false;
			}
		}
	}

	$roles = trim( (string) get_post_meta( $post_id, '_bcx_conv_roles', true ) );
	if ( '' !== $roles ) {
		if ( ! is_user_logged_in() ) {
			return false;
		}
		$allowed = array_filter( array_map( 'sanitize_key', array_map( 'trim', explode( ',', $roles ) ) ) );
		$user    = wp_get_current_user();
		if ( empty( array_intersect( $allowed, (array) $user->roles ) ) ) {
			return false;
		}
	}

	$qid         = (int) get_queried_object_id();
	$include_ids = trim( (string) get_post_meta( $post_id, '_bcx_conv_include_ids', true ) );
	if ( '' !== $include_ids ) {
		$ids = array_filter( array_map( 'absint', explode( ',', $include_ids ) ) );
		if ( ! in_array( $qid, $ids, true ) ) {
			return false;
		}
	}
	$exclude_ids = trim( (string) get_post_meta( $post_id, '_bcx_conv_exclude_ids', true ) );
	if ( '' !== $exclude_ids ) {
		$ids = array_filter( array_map( 'absint', explode( ',', $exclude_ids ) ) );
		if ( in_array( $qid, $ids, true ) ) {
			return false;
		}
	}

	$cookie_rule = trim( (string) get_post_meta( $post_id, '_bcx_conv_cookie', true ) );
	if ( '' !== $cookie_rule ) {
		$parts = explode( '=', $cookie_rule, 2 );
		$name  = sanitize_key( $parts[0] );
		if ( '' === $name || ! isset( $_COOKIE[ $name ] ) ) {
			return false;
		}
		if ( 2 === count( $parts ) && '' !== $parts[1] ) {
			$got = sanitize_text_field( wp_unslash( (string) $_COOKIE[ $name ] ) );
			if ( 0 !== strcasecmp( $got, trim( $parts[1] ) ) ) {
				return false;
			}
		}
	}

	$min_views = (int) get_post_meta( $post_id, '_bcx_conv_min_page_views', true );
	if ( $min_views > 0 ) {
		$seen = isset( $_COOKIE['bcx_pv'] ) ? absint( wp_unslash( (string) $_COOKIE['bcx_pv'] ) ) : 0;
		if ( $seen < $min_views ) {
			return false;
		}
	}

	if ( ! shadcn_blocks_conversion_ab_allows( $post_id ) ) {
		return false;
	}

	$target = sanitize_key( (string) get_post_meta( $post_id, '_bcx_conv_target', true ) );
	switch ( $target ) {
		case 'front_page':
			return is_front_page();
		case 'posts':
			return is_singular( 'post' );
		case 'pages':
			return is_page();
		case 'archives':
			return is_archive();
		case 'search':
			return is_search();
		case 'woocommerce':
			return function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() );
		default:
			return true;
	}
}

/**
 * Count frontend page views for conversion targeting.
 */
function shadcn_blocks_track_conversion_page_views(): void {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || headers_sent() ) {
		return;
	}
	$seen = isset( $_COOKIE['bcx_pv'] ) ? absint( wp_unslash( (string) $_COOKIE['bcx_pv'] ) ) : 0;
	++$seen;
	setcookie( 'bcx_pv', (string) $seen, time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE['bcx_pv'] = (string) $seen;
}
add_action( 'template_redirect', 'shadcn_blocks_track_conversion_page_views', 1 );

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
	$tokens = array();
	foreach ( $overlays as list( $item ) ) {
		$tokens[ (string) $item->ID ] = shadcn_blocks_conversion_event_token( (int) $item->ID );
	}
	wp_localize_script(
		'shadcn-blocks-conversions',
		'shadcnConversions',
		array(
			'endpoint' => esc_url_raw( rest_url( 'shadcn-blocks/v1/conversion-event' ) ),
			'tokens'   => $tokens,
			'nonce'    => wp_create_nonce( 'wp_rest' ),
		)
	);

	foreach ( $overlays as list( $item, $type ) ) {
		$trigger    = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_trigger', true ) ) ?: 'time';
		$delay      = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_delay', true ) );
		$scroll     = max( 0, min( 100, (int) get_post_meta( $item->ID, '_bcx_conv_scroll', true ) ) );
		$scroll_px  = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_scroll_px', true ) );
		$selector   = sanitize_text_field( (string) get_post_meta( $item->ID, '_bcx_conv_selector', true ) );
		$position   = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_position', true ) ) ?: ( 'banner' === $type ? 'top' : 'end' );
		$cooldown   = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_cooldown', true ) );
		$device     = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_device', true ) ) ?: 'all';
		$suppress   = get_post_meta( $item->ID, '_bcx_conv_suppress_converted', true );
		$sup_flag   = ( '' === $suppress || (bool) $suppress ) ? '1' : '0';
		$goal_type  = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_goal_type', true ) ) ?: 'any_click';
		$goal_class = sanitize_html_class( (string) get_post_meta( $item->ID, '_bcx_conv_goal_class', true ) );
		$auto_close = max( 0, (int) get_post_meta( $item->ID, '_bcx_conv_auto_close', true ) );
		$ga4_event  = sanitize_key( (string) get_post_meta( $item->ID, '_bcx_conv_ga4_event', true ) );
		$content    = do_blocks( $item->post_content );

		$attrs = sprintf(
			'class="bcx-conv bcx-conv--%1$s bcx-conv--pos-%2$s" data-bcx-conv-id="%3$d" data-bcx-trigger="%4$s" data-bcx-delay="%5$d" data-bcx-scroll="%6$d" data-bcx-scroll-px="%12$d" data-bcx-selector="%7$s" data-bcx-cooldown="%8$d" data-bcx-device="%9$s" data-bcx-suppress-converted="%11$s" data-bcx-goal-type="%13$s" data-bcx-goal-class="%14$s" data-bcx-auto-close="%15$d" data-bcx-ga4-event="%16$s" aria-label="%10$s"',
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
			esc_attr( $sup_flag ),
			$scroll_px,
			esc_attr( $goal_type ),
			esc_attr( $goal_class ),
			$auto_close,
			esc_attr( $ga4_event )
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
		$type = (string) get_post_meta( $item->ID, '_bcx_conv_type', true );
		if ( ! in_array( $type, array( 'in_content', 'content_end' ), true ) ) {
			continue;
		}
		$block = '<div class="bcx-conv bcx-conv--in-content" data-bcx-conv-id="' . (int) $item->ID . '">' . do_blocks( $item->post_content ) . '</div>';
		if ( 'content_end' === $type ) {
			$content .= $block;
			continue;
		}
		$after_p = max( 1, (int) get_post_meta( $item->ID, '_bcx_conv_paragraph', true ) );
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
			'permission_callback' => static function ( WP_REST_Request $request ) {
				$id    = absint( $request->get_param( 'id' ) );
				$token = (string) $request->get_param( 'token' );
				if ( shadcn_blocks_verify_conversion_event_token( $id, $token ) ) {
					return true;
				}
				return shadcn_blocks_rest_nonce_permission( $request );
			},
			'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
				if ( ! shadcn_blocks_rate_limit( 'conversion-event', 40, 60 ) ) {
					return new WP_REST_Response( array( 'ok' => false ), 429 );
				}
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
 * Register conversion targeting metabox.
 */
function shadcn_blocks_register_conversion_metabox(): void {
	add_meta_box(
		'shadcn-blocks-conversion-targeting',
		__( 'Conversion Targeting', 'shadcn-blocks' ),
		'shadcn_blocks_render_conversion_metabox',
		'shadcn_conversion',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'shadcn_blocks_register_conversion_metabox' );

/**
 * Render conversion targeting fields.
 *
 * @param WP_Post $post Current conversion post.
 */
function shadcn_blocks_render_conversion_metabox( WP_Post $post ): void {
	wp_nonce_field( 'shadcn_blocks_save_conversion', 'shadcn_blocks_conversion_nonce' );
	$fields = array(
		'_bcx_conv_type'               => (string) get_post_meta( $post->ID, '_bcx_conv_type', true ) ?: 'popup',
		'_bcx_conv_trigger'            => (string) get_post_meta( $post->ID, '_bcx_conv_trigger', true ) ?: 'time',
		'_bcx_conv_target'             => (string) get_post_meta( $post->ID, '_bcx_conv_target', true ) ?: 'all',
		'_bcx_conv_auth'               => (string) get_post_meta( $post->ID, '_bcx_conv_auth', true ) ?: 'any',
		'_bcx_conv_device'             => (string) get_post_meta( $post->ID, '_bcx_conv_device', true ) ?: 'all',
		'_bcx_conv_goal_type'          => (string) get_post_meta( $post->ID, '_bcx_conv_goal_type', true ) ?: 'any_click',
		'_bcx_conv_goal_class'         => (string) get_post_meta( $post->ID, '_bcx_conv_goal_class', true ),
		'_bcx_conv_auto_close'         => (string) get_post_meta( $post->ID, '_bcx_conv_auto_close', true ),
		'_bcx_conv_ga4_event'          => (string) get_post_meta( $post->ID, '_bcx_conv_ga4_event', true ),
		'_bcx_conv_roles'              => (string) get_post_meta( $post->ID, '_bcx_conv_roles', true ),
		'_bcx_conv_include_ids'        => (string) get_post_meta( $post->ID, '_bcx_conv_include_ids', true ),
		'_bcx_conv_exclude_ids'        => (string) get_post_meta( $post->ID, '_bcx_conv_exclude_ids', true ),
		'_bcx_conv_cookie'             => (string) get_post_meta( $post->ID, '_bcx_conv_cookie', true ),
		'_bcx_conv_min_page_views'     => (string) get_post_meta( $post->ID, '_bcx_conv_min_page_views', true ),
		'_bcx_conv_delay'              => (string) get_post_meta( $post->ID, '_bcx_conv_delay', true ),
		'_bcx_conv_scroll'             => (string) get_post_meta( $post->ID, '_bcx_conv_scroll', true ),
		'_bcx_conv_scroll_px'          => (string) get_post_meta( $post->ID, '_bcx_conv_scroll_px', true ),
		'_bcx_conv_paragraph'          => (string) get_post_meta( $post->ID, '_bcx_conv_paragraph', true ),
		'_bcx_conv_starts'             => (string) get_post_meta( $post->ID, '_bcx_conv_starts', true ),
		'_bcx_conv_expires'            => (string) get_post_meta( $post->ID, '_bcx_conv_expires', true ),
		'_bcx_conv_utm_param'          => (string) get_post_meta( $post->ID, '_bcx_conv_utm_param', true ),
		'_bcx_conv_referrer'           => (string) get_post_meta( $post->ID, '_bcx_conv_referrer', true ),
		'_bcx_conv_min_cart'           => (string) get_post_meta( $post->ID, '_bcx_conv_min_cart', true ),
		'_bcx_conv_min_cart_items'     => (string) get_post_meta( $post->ID, '_bcx_conv_min_cart_items', true ),
		'_bcx_conv_cart_products'      => (string) get_post_meta( $post->ID, '_bcx_conv_cart_products', true ),
		'_bcx_conv_cooldown'           => (string) get_post_meta( $post->ID, '_bcx_conv_cooldown', true ),
		'_bcx_conv_selector'           => (string) get_post_meta( $post->ID, '_bcx_conv_selector', true ),
		'_bcx_conv_position'           => (string) get_post_meta( $post->ID, '_bcx_conv_position', true ) ?: 'end',
		'_bcx_conv_recurring_days'     => (string) get_post_meta( $post->ID, '_bcx_conv_recurring_days', true ),
		'_bcx_conv_suppress_converted' => (string) get_post_meta( $post->ID, '_bcx_conv_suppress_converted', true ),
		'_bcx_conv_ab_partner'         => (string) get_post_meta( $post->ID, '_bcx_conv_ab_partner', true ),
	);
	echo '<table class="form-table" role="presentation"><tbody>';
	$selects = array(
		'_bcx_conv_type'      => array( 'popup', 'slidein', 'banner', 'in_content', 'content_end' ),
		'_bcx_conv_trigger'   => array( 'time', 'scroll', 'pixel_scroll', 'end_of_content', 'exit_intent', 'load', 'click' ),
		'_bcx_conv_target'    => array( 'all', 'front_page', 'posts', 'pages', 'archives', 'search', 'woocommerce' ),
		'_bcx_conv_auth'      => array( 'any', 'logged_in', 'logged_out' ),
		'_bcx_conv_device'    => array( 'all', 'desktop', 'mobile' ),
		'_bcx_conv_goal_type' => array( 'any_click', 'form_submit', 'button_class' ),
	);
	foreach ( $selects as $key => $options ) {
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( str_replace( '_bcx_conv_', '', $key ) ) . '</label></th><td><select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
		foreach ( $options as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $fields[ $key ], $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select></td></tr>';
	}
	foreach ( array( '_bcx_conv_goal_class', '_bcx_conv_auto_close', '_bcx_conv_ga4_event', '_bcx_conv_roles', '_bcx_conv_include_ids', '_bcx_conv_exclude_ids', '_bcx_conv_cookie', '_bcx_conv_min_page_views', '_bcx_conv_delay', '_bcx_conv_scroll', '_bcx_conv_scroll_px', '_bcx_conv_paragraph', '_bcx_conv_starts', '_bcx_conv_expires', '_bcx_conv_utm_param', '_bcx_conv_referrer', '_bcx_conv_min_cart', '_bcx_conv_min_cart_items', '_bcx_conv_cart_products', '_bcx_conv_cooldown', '_bcx_conv_selector', '_bcx_conv_recurring_days', '_bcx_conv_ab_partner' ) as $key ) {
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( str_replace( '_bcx_conv_', '', $key ) ) . '</label></th><td><input class="regular-text" type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $fields[ $key ] ) . '" /></td></tr>';
	}
	echo '<tr><th><label for="_bcx_conv_position">position</label></th><td><select id="_bcx_conv_position" name="_bcx_conv_position">';
	foreach ( array( 'end', 'start', 'top', 'bottom' ) as $pos ) {
		echo '<option value="' . esc_attr( $pos ) . '" ' . selected( $fields['_bcx_conv_position'], $pos, false ) . '>' . esc_html( $pos ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th>suppress converted</th><td><label><input type="checkbox" name="_bcx_conv_suppress_converted" value="1" ' . checked( $fields['_bcx_conv_suppress_converted'], '1', false ) . ' /> Hide after conversion</label></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save conversion targeting metabox.
 *
 * @param int $post_id Conversion post ID.
 */
function shadcn_blocks_save_conversion_metabox( int $post_id ): void {
	if ( ! isset( $_POST['shadcn_blocks_conversion_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( (string) $_POST['shadcn_blocks_conversion_nonce'] ) ), 'shadcn_blocks_save_conversion' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'shadcn_conversion' !== get_post_type( $post_id ) ) {
		return;
	}
	$map = array(
		'_bcx_conv_type'           => 'sanitize_key',
		'_bcx_conv_trigger'        => 'sanitize_key',
		'_bcx_conv_target'         => 'sanitize_key',
		'_bcx_conv_auth'           => 'sanitize_key',
		'_bcx_conv_device'         => 'sanitize_key',
		'_bcx_conv_goal_type'      => 'sanitize_key',
		'_bcx_conv_goal_class'     => 'sanitize_html_class',
		'_bcx_conv_auto_close'     => 'absint',
		'_bcx_conv_ga4_event'      => 'sanitize_key',
		'_bcx_conv_roles'          => 'sanitize_text_field',
		'_bcx_conv_include_ids'    => 'sanitize_text_field',
		'_bcx_conv_exclude_ids'    => 'sanitize_text_field',
		'_bcx_conv_cookie'         => 'sanitize_text_field',
		'_bcx_conv_min_page_views' => 'absint',
		'_bcx_conv_delay'          => 'absint',
		'_bcx_conv_scroll'         => 'absint',
		'_bcx_conv_scroll_px'      => 'absint',
		'_bcx_conv_paragraph'      => 'absint',
		'_bcx_conv_starts'         => 'sanitize_text_field',
		'_bcx_conv_expires'        => 'sanitize_text_field',
		'_bcx_conv_utm_param'      => 'sanitize_text_field',
		'_bcx_conv_referrer'       => 'sanitize_text_field',
		'_bcx_conv_min_cart'       => 'floatval',
		'_bcx_conv_min_cart_items' => 'absint',
		'_bcx_conv_cart_products'  => 'sanitize_text_field',
		'_bcx_conv_cooldown'       => 'absint',
		'_bcx_conv_selector'       => 'sanitize_text_field',
		'_bcx_conv_position'       => 'sanitize_key',
		'_bcx_conv_recurring_days' => 'sanitize_text_field',
		'_bcx_conv_ab_partner'     => 'absint',
	);
	foreach ( $map as $key => $cb ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_post_meta( $post_id, $key, $cb( $raw ) );
	}
	update_post_meta( $post_id, '_bcx_conv_suppress_converted', ! empty( $_POST['_bcx_conv_suppress_converted'] ) );

	$partner = absint( get_post_meta( $post_id, '_bcx_conv_ab_partner', true ) );
	if ( $partner > 0 && $partner !== $post_id && 'shadcn_conversion' === get_post_type( $partner ) ) {
		update_post_meta( $partner, '_bcx_conv_ab_partner', $post_id );
	}
}
add_action( 'save_post_shadcn_conversion', 'shadcn_blocks_save_conversion_metabox' );

/**
 * 10 prebuilt conversion templates (popups, slide-ins, banners, and in-content offers).
 *
 * @return array<string,array<string,mixed>>
 */
function shadcn_blocks_get_conversion_templates(): array {
	return array(
		'newsletter-modal'     => array(
			'title'   => __( 'Newsletter Signup Modal', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'popup', '_bcx_conv_trigger' => 'time', '_bcx_conv_delay' => 6, '_bcx_conv_goal_type' => 'form_submit', '_bcx_conv_auto_close' => 1500, '_bcx_conv_ga4_event' => 'newsletter_signup' ),
			'content' => '<!-- wp:heading {"level":3} --><h3>Get weekly product &amp; design notes</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Join 10,000+ readers. One concise email every Tuesday, unsubscribe anytime.</p><!-- /wp:paragraph --><!-- wp:shadcn/form {"submitLabel":"Subscribe"} /-->',
		),
		'exit-intent-discount' => array(
			'title'   => __( 'Exit-Intent 15% Discount', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'popup', '_bcx_conv_trigger' => 'exit_intent', '_bcx_conv_goal_type' => 'button_class', '_bcx_conv_goal_class' => 'bcx-goal-cta', '_bcx_conv_ga4_event' => 'exit_discount_claim' ),
			'content' => '<!-- wp:shadcn/badge {"text":"Wait — 15% Off","variant":"secondary"} /--><!-- wp:heading {"level":3} --><h3>Take 15% off your first order</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Use code <strong>WELCOME15</strong> at checkout before this offer expires.</p><!-- /wp:paragraph --><!-- wp:shadcn/button {"text":"Claim 15% Off","url":"/shop/","className":"bcx-goal-cta"} /-->',
		),
		'sticky-promo-bar'     => array(
			'title'   => __( 'Sticky Top Promo Banner', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'banner', '_bcx_conv_position' => 'top', '_bcx_conv_trigger' => 'load', '_bcx_conv_ga4_event' => 'promo_banner_click' ),
			'content' => '<!-- wp:paragraph --><p><strong>Spring Sale:</strong> Free express shipping on orders over $75. <a href="/shop/" data-bcx-conv-goal="1">Shop now &rarr;</a></p><!-- /wp:paragraph -->',
		),
		'slidein-lead-magnet'  => array(
			'title'   => __( 'Slide-In Lead Magnet', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'slidein', '_bcx_conv_position' => 'end', '_bcx_conv_trigger' => 'scroll', '_bcx_conv_scroll' => 50, '_bcx_conv_goal_type' => 'form_submit', '_bcx_conv_ga4_event' => 'lead_magnet_download' ),
			'content' => '<!-- wp:heading {"level":4} --><h4>Download the Free Checklist</h4><!-- /wp:heading --><!-- wp:paragraph --><p>A 12-point launch audit used by high-converting WordPress teams.</p><!-- /wp:paragraph --><!-- wp:shadcn/form {"submitLabel":"Send Checklist"} /-->',
		),
		'cart-abandonment'     => array(
			'title'   => __( 'WooCommerce Cart Saver', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'popup', '_bcx_conv_trigger' => 'exit_intent', '_bcx_conv_target' => 'woocommerce', '_bcx_conv_min_cart_items' => 1, '_bcx_conv_ga4_event' => 'cart_recovery_click' ),
			'content' => '<!-- wp:heading {"level":3} --><h3>Still thinking it over?</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Complete your order in the next 15 minutes for complimentary priority shipping.</p><!-- /wp:paragraph --><!-- wp:shadcn/button {"text":"Return to Checkout","url":"/checkout/"} /-->',
		),
		'cookie-notice-bar'    => array(
			'title'   => __( 'Bottom Privacy & Cookie Notice', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'banner', '_bcx_conv_position' => 'bottom', '_bcx_conv_trigger' => 'load', '_bcx_conv_cooldown' => 90, '_bcx_conv_auto_close' => 200 ),
			'content' => '<!-- wp:paragraph --><p>We use essential cookies to keep this site fast and reliable. <a href="/privacy-policy/">Learn more</a></p><!-- /wp:paragraph --><!-- wp:shadcn/button {"text":"Accept","url":"#","className":"bcx-goal-cta"} /-->',
		),
		'webinar-registration' => array(
			'title'   => __( 'Live Webinar Registration', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'popup', '_bcx_conv_trigger' => 'pixel_scroll', '_bcx_conv_scroll_px' => 900, '_bcx_conv_goal_type' => 'form_submit', '_bcx_conv_ga4_event' => 'webinar_register' ),
			'content' => '<!-- wp:shadcn/badge {"text":"Live Workshop","variant":"secondary"} /--><!-- wp:heading {"level":3} --><h3>Reserve your seat for Thursday</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Live Q&amp;A and walkthrough covering speed, SEO, and WooCommerce conversion.</p><!-- /wp:paragraph --><!-- wp:shadcn/form {"submitLabel":"Save My Seat"} /-->',
		),
		'flash-sale-countdown' => array(
			'title'   => __( 'Flash Sale Countdown Slide-In', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'slidein', '_bcx_conv_position' => 'end', '_bcx_conv_trigger' => 'time', '_bcx_conv_delay' => 4, '_bcx_conv_ga4_event' => 'flash_sale_click' ),
			'content' => '<!-- wp:heading {"level":4} --><h4>48-Hour Flash Sale</h4><!-- /wp:heading --><!-- wp:shadcn/countdown /--><!-- wp:shadcn/button {"text":"Shop the Sale","url":"/shop/"} /-->',
		),
		'end-of-post-cta'      => array(
			'title'   => __( 'End-of-Article Upgrade Offer', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'slidein', '_bcx_conv_position' => 'end', '_bcx_conv_trigger' => 'end_of_content', '_bcx_conv_target' => 'posts', '_bcx_conv_ga4_event' => 'end_of_content_cta' ),
			'content' => '<!-- wp:heading {"level":4} --><h4>Enjoyed this guide?</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Get the companion templates and weekly deep-dives straight to your inbox.</p><!-- /wp:paragraph --><!-- wp:shadcn/button {"text":"Get Free Templates","url":"/subscribe/"} /-->',
		),
		'vip-member-gate'      => array(
			'title'   => __( 'VIP Member Exclusive Offer', 'shadcn-blocks' ),
			'meta'    => array( '_bcx_conv_type' => 'in_content', '_bcx_conv_paragraph' => 3, '_bcx_conv_auth' => 'logged_in', '_bcx_conv_ga4_event' => 'vip_offer_click' ),
			'content' => '<!-- wp:shadcn/card {"title":"Member-Only Bonus","description":"Exclusive perk for logged-in members.","shadow":true} --><!-- wp:paragraph --><p>Unlock early access to new releases and 20% member pricing.</p><!-- /wp:paragraph --><!-- wp:shadcn/button {"text":"Access Member Perks","url":"/account/"} /--><!-- /wp:shadcn/card -->',
		),
	);
}

/**
 * REST endpoints to list and instantiate prebuilt conversion templates.
 */
function shadcn_blocks_register_conversion_template_rest(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/conversion-templates',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => static function (): bool {
				return current_user_can( 'edit_pages' );
			},
			'callback'            => static function (): WP_REST_Response {
				$out = array();
				foreach ( shadcn_blocks_get_conversion_templates() as $slug => $tpl ) {
					$out[] = array(
						'slug'  => $slug,
						'title' => $tpl['title'],
						'type'  => $tpl['meta']['_bcx_conv_type'] ?? 'popup',
					);
				}
				return rest_ensure_response( array( 'templates' => $out ) );
			},
		)
	);
	register_rest_route(
		'shadcn-blocks/v1',
		'/conversion-templates/create',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => static function (): bool {
				return current_user_can( 'edit_pages' );
			},
			'callback'            => static function ( WP_REST_Request $request ) {
				$slug = sanitize_key( (string) $request->get_param( 'slug' ) );
				$all  = shadcn_blocks_get_conversion_templates();
				if ( ! isset( $all[ $slug ] ) ) {
					return new WP_Error( 'invalid_template', __( 'Unknown conversion template.', 'shadcn-blocks' ), array( 'status' => 400 ) );
				}
				$tpl     = $all[ $slug ];
				$post_id = wp_insert_post(
					array(
						'post_type'    => 'shadcn_conversion',
						'post_status'  => 'draft',
						'post_title'   => $tpl['title'],
						'post_content' => $tpl['content'],
					),
					true
				);
				if ( is_wp_error( $post_id ) ) {
					return $post_id;
				}
				foreach ( (array) ( $tpl['meta'] ?? array() ) as $mk => $mv ) {
					update_post_meta( (int) $post_id, $mk, $mv );
				}
				return rest_ensure_response(
					array(
						'ok'       => true,
						'post_id'  => (int) $post_id,
						'edit_url' => get_edit_post_link( (int) $post_id, 'raw' ),
					)
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_conversion_template_rest' );
