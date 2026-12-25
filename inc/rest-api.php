<?php
/**
 * REST API Endpoints & Query Grid Card Renderer.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render query cards HTML safely for SSR and REST AJAX filter/pagination.
 *
 * @param array<string, mixed> $args Query arguments.
 * @return array{html: string, has_more: bool, found: int}
 */
function shadcn_blocks_render_query_cards( array $args ): array {
	$public_types = get_post_types( array( 'public' => true ), 'names' );
	$post_type    = sanitize_key( (string) ( $args['post_type'] ?? 'post' ) );
	if ( ! in_array( $post_type, $public_types, true ) ) {
		$post_type = 'post';
	}

	$taxonomy = sanitize_key( (string) ( $args['taxonomy'] ?? 'category' ) );
	$term_id  = absint( $args['term'] ?? 0 );
	$per_page = max( 1, min( 24, absint( $args['per_page'] ?? 6 ) ) );
	$paged    = max( 1, absint( $args['paged'] ?? 1 ) );
	$search   = sanitize_text_field( (string) ( $args['search'] ?? '' ) );
	$orderby  = sanitize_key( (string) ( $args['orderby'] ?? 'date_desc' ) );
	$excerpt    = ! empty( $args['show_excerpt'] );
	$meta       = ! empty( $args['show_meta'] );
	$need_found = array_key_exists( 'need_found', $args ) ? (bool) $args['need_found'] : true;
	$has_tax    = '' !== $taxonomy && taxonomy_exists( $taxonomy );

	$q_args = array(
		'post_type'              => $post_type,
		'post_status'            => 'publish',
		'posts_per_page'         => $per_page,
		'paged'                  => $paged,
		'no_found_rows'          => ! $need_found,
		'update_post_term_cache' => $has_tax,
	);

	if ( '' !== $search ) {
		$q_args['s'] = $search;
	}
	if ( 'date_asc' === $orderby ) {
		$q_args['orderby'] = 'date';
		$q_args['order']   = 'ASC';
	} elseif ( 'title_asc' === $orderby ) {
		$q_args['orderby'] = 'title';
		$q_args['order']   = 'ASC';
	} else {
		$q_args['orderby'] = 'date';
		$q_args['order']   = 'DESC';
	}

	if ( $term_id > 0 && $has_tax ) {
		$q_args['tax_query'] = array(
			array(
				'taxonomy' => $taxonomy,
				'field'    => 'term_id',
				'terms'    => $term_id,
			),
		);
	}

	$query = new WP_Query( $q_args );
	$html  = '';

	if ( $query->have_posts() ) {
		ob_start();
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid      = get_the_ID();
			$thumb_id = (int) get_post_thumbnail_id( $pid );
			$mins     = 1;
			if ( $meta ) {
				$plain = wp_strip_all_tags( (string) get_post_field( 'post_content', $pid ) );
				$words = (int) preg_match_all( '/[\p{L}\p{N}]+/u', $plain );
				$mins  = max( 1, (int) ceil( $words / 200 ) );
			}
			$terms = $has_tax ? get_the_terms( $pid, $taxonomy ) : array();
			$badge = ( is_array( $terms ) && ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';
			?>
			<article class="bcx-card bcx-card--hover bcx-qcard">
				<?php if ( $thumb_id > 0 ) : ?>
					<div class="bcx-qcard__media">
						<?php
						echo shadcn_blocks_render_responsive_img(
							array(
								'id'    => $thumb_id,
								'size'  => 'medium_large',
								'alt'   => get_the_title(),
								'class' => 'bcx-qcard__img',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</div>
				<?php endif; ?>
				<div class="bcx-card__inner bcx-qcard__body">
					<?php if ( '' !== $badge ) : ?>
						<span class="bcx-badge bcx-badge--secondary bcx-qcard__badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<h3 class="bcx-qcard__title">
						<a class="bcx-stretched-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					<?php if ( $excerpt ) : ?>
						<p class="bcx-qcard__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
					<?php endif; ?>
					<?php if ( $meta ) : ?>
						<div class="bcx-qcard__meta">
							<span><?php echo esc_html( get_the_date() ); ?></span>
							<span><?php echo esc_html( sprintf( __( '%d min read', 'shadcn-blocks' ), $mins ) ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</article>
			<?php
		}
		wp_reset_postdata();
		$html = (string) ob_get_clean();
	}

	return array(
		'html'     => $html,
		'has_more' => $need_found ? ( $paged < (int) $query->max_num_pages ) : false,
		'found'    => $need_found ? (int) $query->found_posts : (int) $query->post_count,
	);
}

/**
 * Register shadcn-blocks/v1 REST routes.
 */
function shadcn_blocks_register_rest_routes(): void {
	register_rest_route(
		'shadcn-blocks/v1',
		'/settings',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function (): WP_REST_Response {
					return new WP_REST_Response(
						array(
							'settings'     => shadcn_blocks_get_settings(),
							'active_style' => shadcn_blocks_get_active_style(),
							'styles'       => shadcn_blocks_get_style_presets(),
							'modules'      => shadcn_blocks_get_modules(),
							'blocks'       => shadcn_blocks_get_enabled_blocks(),
						),
						200
					);
				},
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$body    = $request->get_json_params();
					$body    = is_array( $body ) ? $body : array();
					$current = shadcn_blocks_get_settings();

					if ( ! empty( $body['settings'] ) && is_array( $body['settings'] ) ) {
						$merged = array_merge( $current, $body['settings'] );
					} else {
						$merged = $current;
					}

					if ( ! empty( $body['css'] ) && is_string( $body['css'] ) ) {
						$parsed = shadcn_blocks_parse_css_variables( $body['css'] );
						if ( ! empty( $parsed['light'] ) ) {
							$merged['custom_tokens_light'] = array_merge( (array) ( $merged['custom_tokens_light'] ?? array() ), $parsed['light'] );
						}
						if ( ! empty( $parsed['dark'] ) ) {
							$merged['custom_tokens_dark'] = array_merge( (array) ( $merged['custom_tokens_dark'] ?? array() ), $parsed['dark'] );
						}
					}

					$clean = shadcn_blocks_sanitize_settings( $merged );
					update_option( 'shadcn_blocks_settings', $clean );

					if ( ! empty( $body['modules'] ) && is_array( $body['modules'] ) ) {
						$mods = shadcn_blocks_get_modules();
						foreach ( $body['modules'] as $k => $v ) {
							$key = sanitize_key( (string) $k );
							if ( array_key_exists( $key, $mods ) ) {
								$mods[ $key ] = (bool) $v;
							}
						}
						update_option( 'shadcn_blocks_modules', $mods );
					}

					if ( ! empty( $body['blocks'] ) && is_array( $body['blocks'] ) ) {
						foreach ( $body['blocks'] as $slug => $state ) {
							shadcn_blocks_set_block_state( (string) $slug, (bool) $state );
						}
					}

					shadcn_blocks_purge_jit_cache();

					return new WP_REST_Response(
						array(
							'updated'  => true,
							'settings' => $clean,
							'modules'  => shadcn_blocks_get_modules(),
							'blocks'   => shadcn_blocks_get_enabled_blocks(),
						),
						200
					);
				},
			),
		)
	);

	register_rest_route(
		'shadcn-blocks/v1',
		'/blocks',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static fn(): WP_REST_Response => new WP_REST_Response(
					array(
						'catalog' => shadcn_blocks_get_block_catalog(),
						'enabled' => shadcn_blocks_get_enabled_blocks(),
					),
					200
				),
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$body   = $request->get_json_params();
					$blocks = is_array( $body['blocks'] ?? null ) ? $body['blocks'] : array();
					foreach ( $blocks as $slug => $state ) {
						shadcn_blocks_set_block_state( (string) $slug, (bool) $state );
					}
					return new WP_REST_Response( array( 'enabled' => shadcn_blocks_get_enabled_blocks() ), 200 );
				},
			),
		)
	);

	register_rest_route(
		'shadcn-blocks/v1',
		'/cache/purge',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
			'callback'            => static function (): WP_REST_Response {
				shadcn_blocks_purge_jit_cache();
				return new WP_REST_Response( array( 'purged' => true ), 200 );
			},
		)
	);

	if ( shadcn_blocks_is_block_enabled( 'query-grid' ) ) {
		register_rest_route(
			'shadcn-blocks/v1',
			'/query',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => '__return_true',
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$result = shadcn_blocks_render_query_cards(
						array(
							'post_type'    => (string) $request->get_param( 'post_type' ),
							'taxonomy'     => (string) $request->get_param( 'taxonomy' ),
							'term'         => (int) $request->get_param( 'term' ),
							'per_page'     => (int) $request->get_param( 'per_page' ),
							'paged'        => (int) $request->get_param( 'paged' ),
							'search'       => (string) $request->get_param( 'search' ),
							'orderby'      => (string) $request->get_param( 'orderby' ),
							'show_excerpt' => '1' === (string) $request->get_param( 'excerpt' ),
							'show_meta'    => '1' === (string) $request->get_param( 'meta' ),
						)
					);
					$response = new WP_REST_Response( $result, 200 );
					$response->header( 'Cache-Control', 'public, max-age=60' );
					return $response;
				},
			)
		);
	}

	if ( shadcn_blocks_is_block_enabled( 'form' ) && function_exists( 'shadcn_blocks_process_form_submission' ) ) {
		register_rest_route(
			'shadcn-blocks/v1',
			'/form/submit',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => '__return_true',
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$payload = $request->get_json_params();
					$payload = is_array( $payload ) ? $payload : array();
					$form_id = sanitize_key( (string) ( $payload['form_id'] ?? '' ) );
					$f_nonce = (string) ( $payload['nonce'] ?? '' );

					if ( '' === $form_id || ! wp_verify_nonce( $f_nonce, 'shadcn_blocks_form_' . $form_id ) ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Invalid security token.', 'shadcn-blocks' ) ), 403 );
					}

					$res = shadcn_blocks_process_form_submission( $payload );
					if ( is_wp_error( $res ) ) {
						$code = (int) ( $res->get_error_data()['status'] ?? 400 );
						return new WP_REST_Response( array( 'success' => false, 'message' => $res->get_error_message() ), $code );
					}
					return new WP_REST_Response( $res, 200 );
				},
			)
		);
	}

	if ( shadcn_blocks_is_block_enabled( 'form' ) || shadcn_blocks_is_module_enabled( 'form-entries' ) ) {
		register_rest_route(
			'shadcn-blocks/v1',
			'/form/entries',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function (): WP_REST_Response {
					$posts = get_posts( array( 'post_type' => 'shadcn_form_entry', 'posts_per_page' => 50, 'post_status' => 'publish' ) );
					$out   = array();
					foreach ( $posts as $p ) {
						$out[] = array(
							'id'      => $p->ID,
							'title'   => $p->post_title,
							'date'    => $p->post_date,
							'form_id' => get_post_meta( $p->ID, '_shadcn_blocks_form_id', true ),
							'fields'  => get_post_meta( $p->ID, '_shadcn_blocks_form_data', true ),
						);
					}
					return new WP_REST_Response( array( 'entries' => $out ), 200 );
				},
			)
		);
	}

	if ( shadcn_blocks_is_block_enabled( 'register-form' ) ) {
		register_rest_route(
			'shadcn-blocks/v1',
			'/auth/register',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => '__return_true',
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					if ( ! get_option( 'users_can_register' ) ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Registration is disabled.', 'shadcn-blocks' ) ), 403 );
					}
					$body = $request->get_json_params();
					$body = is_array( $body ) ? $body : array();

					if ( ! wp_verify_nonce( (string) ( $body['reg_nonce'] ?? '' ), 'shadcn_blocks_register' ) ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Invalid security token.', 'shadcn-blocks' ) ), 403 );
					}
					if ( '' !== trim( (string) ( $body['honeypot'] ?? '' ) ) ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Spam check failed.', 'shadcn-blocks' ) ), 400 );
					}

					$ip_hash = wp_hash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' ) );
					$rl_key  = 'shadcn_blocks_reg_rl_' . $ip_hash;
					$tries   = (int) get_transient( $rl_key );
					if ( $tries >= 5 ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Too many registration attempts.', 'shadcn-blocks' ) ), 429 );
					}
					set_transient( $rl_key, $tries + 1, 10 * MINUTE_IN_SECONDS );

					$username = sanitize_user( (string) ( $body['username'] ?? '' ), true );
					$email    = sanitize_email( (string) ( $body['email'] ?? '' ) );
					$password = (string) ( $body['password'] ?? '' );

					if ( '' === $username || ! is_email( $email ) || strlen( $password ) < 8 ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Valid username, email, and 8+ char password are required.', 'shadcn-blocks' ) ), 400 );
					}

					$user_id = wp_insert_user(
						array(
							'user_login' => $username,
							'user_email' => $email,
							'user_pass'  => $password,
							'first_name' => sanitize_text_field( (string) ( $body['first_name'] ?? '' ) ),
							'last_name'  => sanitize_text_field( (string) ( $body['last_name'] ?? '' ) ),
							'role'       => 'subscriber',
						)
					);

					if ( is_wp_error( $user_id ) ) {
						return new WP_REST_Response( array( 'success' => false, 'message' => $user_id->get_error_message() ), 400 );
					}

					// Do not trust client-supplied auto_login flags; require explicit server-side filter approval.
					if ( apply_filters( 'shadcn_blocks_register_auto_login', false, (int) $user_id ) ) {
						wp_set_current_user( (int) $user_id );
						wp_set_auth_cookie( (int) $user_id );
					}

					return new WP_REST_Response(
						array(
							'success' => true,
							'user_id' => (int) $user_id,
							'message' => __( 'Account created successfully.', 'shadcn-blocks' ),
						),
						200
					);
				},
			)
		);
	}
	register_rest_route(
		'shadcn-blocks/v1',
		'/shop-kit',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function (): WP_REST_Response {
					return new WP_REST_Response(
						array(
							'cart_notice' => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
							'order_bump'  => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
							'atc_text'    => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
						),
						200
					);
				},
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$body = $request->get_json_params();
					$body = is_array( $body ) ? $body : array();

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

					return new WP_REST_Response(
						array(
							'updated'     => true,
							'cart_notice' => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
							'order_bump'  => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
							'atc_text'    => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
						),
						200
					);
				},
			),
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_rest_routes' );
