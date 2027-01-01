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

	$taxonomy   = sanitize_key( (string) ( $args['taxonomy'] ?? 'category' ) );
	$term_id    = absint( $args['term'] ?? 0 );
	$raw_terms  = (string) ( $args['terms'] ?? '' );
	$term_ids   = '' !== $raw_terms ? array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw_terms ) ) ) ) ) : array();
	if ( $term_id > 0 && ! in_array( $term_id, $term_ids, true ) ) {
		$term_ids[] = $term_id;
	}
	$tax2       = sanitize_key( (string) ( $args['tax2'] ?? '' ) );
	$term2      = absint( $args['term2'] ?? 0 );
	$min_price  = isset( $args['min_price'] ) && '' !== (string) $args['min_price'] && is_numeric( $args['min_price'] ) ? (float) $args['min_price'] : null;
	$max_price  = isset( $args['max_price'] ) && '' !== (string) $args['max_price'] && is_numeric( $args['max_price'] ) ? (float) $args['max_price'] : null;
	$in_stock   = ! empty( $args['in_stock'] );
	$per_page   = max( 1, min( 24, absint( $args['per_page'] ?? 6 ) ) );
	$paged      = max( 1, absint( $args['paged'] ?? 1 ) );
	$search     = sanitize_text_field( (string) ( $args['search'] ?? '' ) );
	$orderby    = sanitize_key( (string) ( $args['orderby'] ?? 'date_desc' ) );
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
	} elseif ( 'price_asc' === $orderby ) {
		$q_args['meta_key'] = '_price';
		$q_args['orderby']  = 'meta_value_num';
		$q_args['order']    = 'ASC';
	} elseif ( 'price_desc' === $orderby ) {
		$q_args['meta_key'] = '_price';
		$q_args['orderby']  = 'meta_value_num';
		$q_args['order']    = 'DESC';
	} else {
		$q_args['orderby'] = 'date';
		$q_args['order']   = 'DESC';
	}

	$tax_query = array();
	if ( ! empty( $term_ids ) && $has_tax ) {
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'field'    => 'term_id',
			'terms'    => $term_ids,
		);
	}
	if ( $term2 > 0 && '' !== $tax2 && taxonomy_exists( $tax2 ) ) {
		$tax_query[] = array(
			'taxonomy' => $tax2,
			'field'    => 'term_id',
			'terms'    => $term2,
		);
	}
	if ( ! empty( $tax_query ) ) {
		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}
		$q_args['tax_query'] = $tax_query;
	}

	$meta_query = array();
	if ( null !== $min_price ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => $min_price,
			'type'    => 'NUMERIC',
			'compare' => '>=',
		);
	}
	if ( null !== $max_price ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => $max_price,
			'type'    => 'NUMERIC',
			'compare' => '<=',
		);
	}
	if ( $in_stock ) {
		$meta_query[] = array(
			'key'     => '_stock_status',
			'value'   => 'instock',
			'compare' => '=',
		);
	}
	if ( ! empty( $meta_query ) ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$q_args['meta_query'] = $meta_query;
	}

	$query          = new WP_Query( $q_args );
	$html           = '';
	$card_template  = isset( $args['card_template'] ) && is_array( $args['card_template'] ) ? $args['card_template'] : array();

	if ( $query->have_posts() ) {
		ob_start();
		while ( $query->have_posts() ) {
			$query->the_post();
			if ( ! empty( $card_template ) ) {
				echo shadcn_blocks_render_query_card_template( $card_template, (int) get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				continue;
			}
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
 * Keep only the block fields needed to re-render a saved card template.
 *
 * @param array<int, mixed> $blocks Parsed blocks.
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_sanitize_query_card_template( array $blocks ): array {
	$clean = array();
	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}
		$name = sanitize_text_field( (string) ( $block['blockName'] ?? '' ) );
		if ( '' === $name || ! WP_Block_Type_Registry::get_instance()->is_registered( $name ) ) {
			continue;
		}
		$inner = isset( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] )
			? shadcn_blocks_sanitize_query_card_template( $block['innerBlocks'] )
			: array();
		$clean[] = array(
			'blockName'    => $name,
			'attrs'        => isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array(),
			'innerBlocks'  => $inner,
			'innerHTML'    => isset( $block['innerHTML'] ) ? (string) $block['innerHTML'] : '',
			'innerContent' => isset( $block['innerContent'] ) && is_array( $block['innerContent'] ) ? $block['innerContent'] : array(),
		);
	}
	return $clean;
}

/**
 * Persist a card template so filter and Load More can re-render the same blocks.
 *
 * @param array<int, mixed> $blocks Parsed inner blocks.
 */
function shadcn_blocks_store_query_card_template( array $blocks ): string {
	$clean = shadcn_blocks_sanitize_query_card_template( $blocks );
	if ( empty( $clean ) ) {
		return '';
	}
	$key = substr( md5( (string) wp_json_encode( $clean ) ), 0, 16 );
	set_transient( 'bcx_qcard_' . $key, $clean, WEEK_IN_SECONDS );
	return $key;
}

/**
 * Load a previously rendered card template.
 *
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_get_query_card_template( string $key ): array {
	$key = strtolower( preg_replace( '/[^a-f0-9]/', '', $key ) ?? '' );
	if ( 16 !== strlen( $key ) ) {
		return array();
	}
	$stored = get_transient( 'bcx_qcard_' . $key );
	return is_array( $stored ) ? shadcn_blocks_sanitize_query_card_template( $stored ) : array();
}

/**
 * Render one query card from an inner-block template in the current post context.
 *
 * @param array<int, array<string, mixed>> $blocks Card template blocks.
 */
function shadcn_blocks_render_query_card_template( array $blocks, int $post_id ): string {
	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$context = array(
		'postId'   => $post_id,
		'postType' => $post->post_type,
	);
	$html = '<article class="bcx-card bcx-card--hover bcx-qcard bcx-qcard--template">';
	foreach ( $blocks as $parsed ) {
		$html .= ( new WP_Block( $parsed, $context ) )->render();
	}
	$html .= '</article>';
	return $html;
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
					if ( function_exists( 'shadcn_blocks_rate_limit' ) && ! shadcn_blocks_rate_limit( 'query', 60, 60 ) ) {
						return new WP_REST_Response( array( 'html' => '', 'found' => 0, 'has_more' => false ), 429 );
					}
					$result = shadcn_blocks_render_query_cards(
						array(
							'post_type'    => (string) $request->get_param( 'post_type' ),
							'taxonomy'     => (string) $request->get_param( 'taxonomy' ),
							'term'         => (int) $request->get_param( 'term' ),
							'terms'        => (string) $request->get_param( 'terms' ),
							'tax2'         => (string) $request->get_param( 'tax2' ),
							'term2'        => (int) $request->get_param( 'term2' ),
							'min_price'    => $request->get_param( 'min_price' ),
							'max_price'    => $request->get_param( 'max_price' ),
							'in_stock'     => '1' === (string) $request->get_param( 'in_stock' ),
							'per_page'     => (int) $request->get_param( 'per_page' ),
							'paged'        => (int) $request->get_param( 'paged' ),
							'search'       => (string) $request->get_param( 'search' ),
							'orderby'      => (string) $request->get_param( 'orderby' ),
							'show_excerpt'   => '1' === (string) $request->get_param( 'excerpt' ),
							'show_meta'      => '1' === (string) $request->get_param( 'meta' ),
							'card_template'  => shadcn_blocks_get_query_card_template( (string) $request->get_param( 'card_key' ) ),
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
					$posts = get_posts(
						array(
							'post_type'              => 'shadcn_form_entry',
							'posts_per_page'         => 50,
							'post_status'            => 'publish',
							'no_found_rows'          => true,
							'update_post_term_cache' => false,
						)
					);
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
							'cart_notice'      => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
							'order_bump'       => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
							'atc_text'         => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
							'variation_price'  => (string) get_option( 'shadcn_shop_kit_variation_price', 'range' ),
							'swatches_enabled' => (bool) get_option( 'shadcn_shop_kit_swatches_enabled', true ),
							'snackbar_enabled' => (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true ),
							'catalog_mode'     => (bool) get_option( 'shadcn_shop_kit_catalog_mode', false ),
							'show_variations'  => (bool) get_option( 'shadcn_shop_kit_show_variations', false ),
							'checkout_fields'  => (array) get_option( 'shadcn_shop_kit_checkout_fields', array() ),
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

					if ( isset( $body['variation_price'] ) ) {
						$vp = sanitize_key( (string) $body['variation_price'] );
						if ( in_array( $vp, array( 'range', 'low', 'high' ), true ) ) {
							update_option( 'shadcn_shop_kit_variation_price', $vp );
						}
					}

					if ( array_key_exists( 'swatches_enabled', $body ) ) {
						update_option( 'shadcn_shop_kit_swatches_enabled', ! empty( $body['swatches_enabled'] ) );
					}

					if ( array_key_exists( 'snackbar_enabled', $body ) ) {
						update_option( 'shadcn_shop_kit_snackbar_enabled', ! empty( $body['snackbar_enabled'] ) );
					}

					if ( array_key_exists( 'catalog_mode', $body ) ) {
						update_option( 'shadcn_shop_kit_catalog_mode', ! empty( $body['catalog_mode'] ) );
					}

					if ( array_key_exists( 'show_variations', $body ) ) {
						update_option( 'shadcn_shop_kit_show_variations', ! empty( $body['show_variations'] ) );
					}

					if ( isset( $body['checkout_fields'] ) && is_array( $body['checkout_fields'] ) ) {
						$cf = $body['checkout_fields'];
						update_option(
							'shadcn_shop_kit_checkout_fields',
							array(
								'hide_company'     => ! empty( $cf['hide_company'] ),
								'hide_address_2'   => ! empty( $cf['hide_address_2'] ),
								'hide_phone'       => ! empty( $cf['hide_phone'] ),
								'optional_phone'   => ! empty( $cf['optional_phone'] ),
								'hide_order_notes' => ! empty( $cf['hide_order_notes'] ),
							)
						);
					}

					return new WP_REST_Response(
						array(
							'updated'          => true,
							'cart_notice'      => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
							'order_bump'       => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
							'atc_text'         => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
							'variation_price'  => (string) get_option( 'shadcn_shop_kit_variation_price', 'range' ),
							'swatches_enabled' => (bool) get_option( 'shadcn_shop_kit_swatches_enabled', true ),
							'snackbar_enabled' => (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true ),
							'catalog_mode'     => (bool) get_option( 'shadcn_shop_kit_catalog_mode', false ),
							'show_variations'  => (bool) get_option( 'shadcn_shop_kit_show_variations', false ),
							'checkout_fields'  => (array) get_option( 'shadcn_shop_kit_checkout_fields', array() ),
						),
						200
					);
				},
			),
		)
	);
}
add_action( 'rest_api_init', 'shadcn_blocks_register_rest_routes' );
