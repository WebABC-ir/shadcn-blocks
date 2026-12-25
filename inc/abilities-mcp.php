<?php
/**
 * WordPress Abilities API (WP 6.9+/7.2), Native MCP JSON-RPC 2.0 Server Endpoint,
 * Resources (including dynamic Consolidated/Standalone SKILLS.md), and Prompts.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/mcp-installer.php';

/**
 * Register the shadcn-blocks Ability Category on wp_abilities_api_categories_init.
 */
function shadcn_blocks_register_ability_category(): void {
	if ( ! function_exists( 'wp_register_ability_category' ) ) {
		return;
	}
	wp_register_ability_category(
		'shadcn-blocks',
		array(
			'label'       => __( 'Shadcn WP Blocks', 'shadcn-blocks' ),
			'description' => __( 'Abilities for inspecting and configuring Shadcn WP blocks, modules, structural styles, conversions, forms, WooKit, and JIT CSS.', 'shadcn-blocks' ),
		)
	);
}
add_action( 'wp_abilities_api_categories_init', 'shadcn_blocks_register_ability_category' );

/**
 * Helper to build standardized MCP tool annotations.
 *
 * @return array<string, bool>
 */
function shadcn_blocks_mcp_annotations( bool $readonly = true, bool $destructive = false, bool $idempotent = true, bool $open_world = false ): array {
	return array(
		'readOnlyHint'    => $readonly,
		'destructiveHint' => $destructive,
		'idempotentHint'  => $idempotent,
		'openWorldHint'   => $open_world,
	);
}

/**
 * Execute get-status ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_get_status(): array {
	$catalog = shadcn_blocks_get_block_catalog();
	$enabled = array_filter( shadcn_blocks_get_enabled_blocks() );
	$modules = shadcn_blocks_get_modules();
	$jit     = class_exists( 'Shadcn_Blocks_JIT_CSS' ) ? Shadcn_Blocks_JIT_CSS::get_stats() : array( 'salt' => '1', 'transient_count' => 0 );
	$merged  = shadcn_blocks_mcp_is_merged();
	$tools   = shadcn_blocks_mcp_tools();

	return array(
		'plugin_version'  => SHADCN_BLOCKS_VERSION,
		'operating_mode'  => shadcn_blocks_is_theme_active() ? 'companion' : 'standalone',
		'theme_active'    => shadcn_blocks_is_theme_active(),
		'mcp_merged'      => $merged,
		'mcp_server_name' => $merged ? 'shadcn-wp-mcp' : 'shadcn-blocks-mcp',
		'mcp_tool_count'  => count( $tools ),
		'mcp_endpoint'    => $merged ? rest_url( 'shadcn/v1/mcp' ) : rest_url( 'shadcn-blocks/v1/mcp' ),
		'skills_md_url'   => $merged ? rest_url( 'shadcn/v1/skills.md' ) : rest_url( 'shadcn-blocks/v1/skills.md' ),
		'skills_md_mode'  => $merged ? 'consolidated' : 'blocks-standalone',
		'active_style'    => shadcn_blocks_get_active_style(),
		'blocks_enabled'  => count( $enabled ),
		'blocks_total'    => count( $catalog ),
		'modules_enabled' => count( array_filter( $modules ) ),
		'modules_total'   => count( $modules ),
		'jit_cache'       => $jit,
		'woocommerce'     => class_exists( 'WooCommerce' ),
	);
}

/**
 * Execute list-blocks ability with optional category/search filtering.
 *
 * @param array<string, mixed> $input Optional filters.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_blocks( array $input = array() ): array {
	$catalog = shadcn_blocks_get_block_catalog();
	$enabled = shadcn_blocks_get_enabled_blocks();
	$cat     = sanitize_key( (string) ( $input['category'] ?? '' ) );
	$search  = strtolower( trim( sanitize_text_field( (string) ( $input['search'] ?? '' ) ) ) );

	if ( '' !== $cat || '' !== $search ) {
		$filtered_cat = array();
		$filtered_en  = array();
		foreach ( $catalog as $slug => $meta ) {
			if ( '' !== $cat && (string) ( $meta['category'] ?? '' ) !== $cat ) {
				continue;
			}
			if ( '' !== $search ) {
				$haystack = strtolower( $slug . ' ' . ( $meta['title'] ?? '' ) . ' ' . ( $meta['description'] ?? '' ) . ' ' . ( $meta['category'] ?? '' ) );
				if ( false === strpos( $haystack, $search ) ) {
					continue;
				}
			}
			$filtered_cat[ $slug ] = $meta;
			$filtered_en[ $slug ]  = ! empty( $enabled[ $slug ] );
		}
		return array(
			'total'   => count( $filtered_cat ),
			'enabled' => $filtered_en,
			'catalog' => $filtered_cat,
		);
	}

	return array(
		'total'   => count( $catalog ),
		'enabled' => $enabled,
		'catalog' => $catalog,
	);
}

/**
 * Execute toggle-block ability (single slug, bulk map, or enable_all/disable_all).
 *
 * @param array<string, mixed> $input Input parameters.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_ability_toggle_block( array $input ): array|WP_Error {
	$catalog = shadcn_blocks_get_block_catalog();
	$action  = sanitize_key( (string) ( $input['action'] ?? '' ) );

	if ( 'enable_all' === $action || 'disable_all' === $action ) {
		$target = ( 'enable_all' === $action );
		$states = array();
		foreach ( array_keys( $catalog ) as $slug ) {
			$states[ $slug ] = $target;
		}
		update_option( 'shadcn_blocks_enabled_blocks', $states );
		shadcn_blocks_purge_jit_cache();
		return array(
			'action' => $action,
			'states' => shadcn_blocks_get_enabled_blocks( true ),
		);
	}

	if ( ! empty( $input['blocks'] ) && is_array( $input['blocks'] ) ) {
		$states = shadcn_blocks_get_enabled_blocks();
		foreach ( $input['blocks'] as $slug => $state ) {
			$key = sanitize_key( (string) $slug );
			if ( array_key_exists( $key, $catalog ) ) {
				$states[ $key ] = (bool) $state;
			}
		}
		update_option( 'shadcn_blocks_enabled_blocks', $states );
		shadcn_blocks_purge_jit_cache();
		return array(
			'updated' => true,
			'states'  => shadcn_blocks_get_enabled_blocks( true ),
		);
	}

	$slug = sanitize_key( (string) ( $input['slug'] ?? '' ) );
	if ( '' === $slug || ! array_key_exists( $slug, $catalog ) ) {
		return new WP_Error( 'shadcn_blocks_invalid_slug', __( 'Unknown block slug. Provide "slug" + "enabled", a "blocks" map, or "action" (enable_all/disable_all).', 'shadcn-blocks' ) );
	}
	$enabled = (bool) ( $input['enabled'] ?? true );
	$states  = shadcn_blocks_set_block_state( $slug, $enabled );
	return array(
		'slug'    => $slug,
		'enabled' => $enabled,
		'states'  => $states,
	);
}

/**
 * Execute list-modules ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_modules(): array {
	return array(
		'modules' => shadcn_blocks_get_modules(),
		'catalog' => shadcn_blocks_get_module_catalog(),
	);
}

/**
 * Execute toggle-module ability (single or bulk).
 *
 * @param array<string, mixed> $input Input parameters.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_ability_toggle_module( array $input ): array|WP_Error {
	$mods = shadcn_blocks_get_modules();

	if ( ! empty( $input['modules'] ) && is_array( $input['modules'] ) ) {
		foreach ( $input['modules'] as $k => $v ) {
			$key = sanitize_key( (string) $k );
			if ( array_key_exists( $key, $mods ) ) {
				$mods[ $key ] = (bool) $v;
			}
		}
		update_option( 'shadcn_blocks_modules', $mods );
		shadcn_blocks_purge_jit_cache();
		return array(
			'updated' => true,
			'modules' => shadcn_blocks_get_modules( true ),
		);
	}

	$module = sanitize_key( (string) ( $input['module'] ?? '' ) );
	if ( '' === $module || ! array_key_exists( $module, $mods ) || ! array_key_exists( 'enabled', $input ) ) {
		return new WP_Error( 'shadcn_blocks_invalid_module', __( 'Provide valid "module" + "enabled" or a "modules" map.', 'shadcn-blocks' ) );
	}
	$mods[ $module ] = (bool) $input['enabled'];
	update_option( 'shadcn_blocks_modules', $mods );
	shadcn_blocks_purge_jit_cache();
	return array(
		'updated' => true,
		'module'  => $module,
		'enabled' => $mods[ $module ],
		'modules' => shadcn_blocks_get_modules( true ),
	);
}

/**
 * Execute get-tokens ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_get_tokens(): array {
	return array(
		'active_style' => shadcn_blocks_get_active_style(),
		'styles'       => shadcn_blocks_get_style_presets(),
		'settings'     => shadcn_blocks_get_settings(),
		'inline_css'   => shadcn_blocks_get_inline_tokens_css(),
		'theme_active' => shadcn_blocks_is_theme_active(),
	);
}

/**
 * Execute update-tokens ability.
 *
 * @param array<string, mixed> $input Input parameters.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_update_tokens( array $input ): array {
	$current = shadcn_blocks_get_settings();
	if ( ! empty( $input['css'] ) && is_string( $input['css'] ) ) {
		$parsed = shadcn_blocks_parse_css_variables( $input['css'] );
		if ( ! empty( $parsed['light'] ) ) {
			$input['custom_tokens_light'] = array_merge( (array) ( $current['custom_tokens_light'] ?? array() ), $parsed['light'] );
		}
		if ( ! empty( $parsed['dark'] ) ) {
			$input['custom_tokens_dark'] = array_merge( (array) ( $current['custom_tokens_dark'] ?? array() ), $parsed['dark'] );
		}
		unset( $input['css'] );
	}

	$clean = shadcn_blocks_sanitize_settings( array_merge( $current, $input ) );
	update_option( 'shadcn_blocks_settings', $clean );
	shadcn_blocks_purge_jit_cache();

	return array(
		'updated'      => true,
		'active_style' => shadcn_blocks_get_active_style(),
		'settings'     => $clean,
	);
}

/**
 * Execute purge-jit-cache ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_purge_cache(): array {
	shadcn_blocks_purge_jit_cache();
	return array(
		'purged'    => true,
		'timestamp' => gmdate( 'c' ),
		'jit_cache' => class_exists( 'Shadcn_Blocks_JIT_CSS' ) ? Shadcn_Blocks_JIT_CSS::get_stats() : array(),
	);
}

/**
 * Execute list-patterns ability (with optional content & slug filter).
 *
 * @param array<string, mixed> $input Optional filters.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_patterns( array $input = array() ): array {
	if ( ! function_exists( 'shadcn_blocks_get_patterns_catalog' ) && function_exists( 'shadcn_blocks_require_module' ) ) {
		shadcn_blocks_require_module( '/inc/patterns.php' );
	}
	$patterns        = function_exists( 'shadcn_blocks_get_patterns_catalog' ) ? shadcn_blocks_get_patterns_catalog() : array();
	$include_content = ! empty( $input['include_content'] );
	$slug_filter     = sanitize_key( (string) ( $input['slug'] ?? '' ) );
	$out             = array();

	foreach ( $patterns as $slug => $meta ) {
		if ( '' !== $slug_filter && $slug !== $slug_filter ) {
			continue;
		}
		$row = array(
			'title'       => $meta['title'] ?? '',
			'description' => $meta['description'] ?? '',
		);
		if ( $include_content ) {
			$row['content'] = (string) ( $meta['content'] ?? '' );
		}
		$out[ $slug ] = $row;
	}
	return array(
		'total'    => count( $out ),
		'patterns' => $out,
	);
}

/**
 * Execute list-conversions ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_conversions(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'shadcn_conversion',
			'posts_per_page' => 50,
			'post_status'    => array( 'publish', 'draft', 'pending', 'future' ),
			'orderby'        => 'modified',
			'order'          => 'DESC',
		)
	);
	$out = array();
	foreach ( $posts as $conv ) {
		$imp   = (int) get_post_meta( $conv->ID, '_bcx_conv_impressions', true );
		$hits  = (int) get_post_meta( $conv->ID, '_bcx_conv_conversions', true );
		$out[] = array(
			'id'          => $conv->ID,
			'title'       => $conv->post_title,
			'status'      => $conv->post_status,
			'type'        => (string) get_post_meta( $conv->ID, '_bcx_conv_type', true ) ?: 'popup',
			'trigger'     => (string) get_post_meta( $conv->ID, '_bcx_conv_trigger', true ) ?: 'time',
			'delay'       => (int) get_post_meta( $conv->ID, '_bcx_conv_delay', true ),
			'scroll'      => (int) get_post_meta( $conv->ID, '_bcx_conv_scroll', true ),
			'target'      => (string) get_post_meta( $conv->ID, '_bcx_conv_target', true ) ?: 'all',
			'device'      => (string) get_post_meta( $conv->ID, '_bcx_conv_device', true ) ?: 'all',
			'auth'        => (string) get_post_meta( $conv->ID, '_bcx_conv_auth', true ) ?: 'any',
			'cooldown'    => (int) get_post_meta( $conv->ID, '_bcx_conv_cooldown', true ),
			'impressions' => $imp,
			'conversions' => $hits,
			'cvr_percent' => $imp > 0 ? round( ( $hits / $imp ) * 100, 2 ) : 0.0,
		);
	}
	return array(
		'total'       => count( $out ),
		'conversions' => $out,
	);
}

/**
 * Execute manage-conversion ability (create or update a shadcn_conversion CPT).
 *
 * @param array<string, mixed> $input Conversion parameters.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_ability_manage_conversion( array $input ): array|WP_Error {
	$post_id = absint( $input['post_id'] ?? 0 );
	$title   = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
	$status  = sanitize_key( (string) ( $input['status'] ?? 'draft' ) );
	if ( ! in_array( $status, array( 'publish', 'draft', 'pending' ), true ) ) {
		$status = 'draft';
	}

	if ( $post_id > 0 ) {
		$existing = get_post( $post_id );
		if ( ! $existing || 'shadcn_conversion' !== $existing->post_type ) {
			return new WP_Error( 'shadcn_blocks_invalid_conversion', __( 'Conversion campaign not found.', 'shadcn-blocks' ) );
		}
		$postarr = array( 'ID' => $post_id );
		if ( '' !== $title ) {
			$postarr['post_title'] = $title;
		}
		if ( isset( $input['status'] ) ) {
			$postarr['post_status'] = $status;
		}
		if ( isset( $input['content'] ) && is_string( $input['content'] ) ) {
			$postarr['post_content'] = wp_kses_post( $input['content'] );
		}
		$res = wp_update_post( $postarr, true );
	} else {
		if ( '' === $title ) {
			return new WP_Error( 'shadcn_blocks_invalid_params', __( 'Parameter "title" is required when creating a conversion.', 'shadcn-blocks' ) );
		}
		$res = wp_insert_post(
			array(
				'post_type'    => 'shadcn_conversion',
				'post_title'   => $title,
				'post_status'  => $status,
				'post_content' => isset( $input['content'] ) && is_string( $input['content'] ) ? wp_kses_post( $input['content'] ) : '',
			),
			true
		);
	}

	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$cid = (int) $res;

	$meta_map = array(
		'type'     => array( '_bcx_conv_type', array( 'popup', 'slidein', 'banner', 'in_content' ) ),
		'trigger'  => array( '_bcx_conv_trigger', array( 'time', 'scroll', 'exit_intent', 'load', 'click' ) ),
		'position' => array( '_bcx_conv_position', array( 'end', 'start', 'top', 'bottom' ) ),
		'target'   => array( '_bcx_conv_target', array( 'all', 'front_page', 'posts', 'pages', 'woocommerce' ) ),
		'auth'     => array( '_bcx_conv_auth', array( 'any', 'logged_in', 'logged_out' ) ),
		'device'   => array( '_bcx_conv_device', array( 'all', 'desktop', 'mobile' ) ),
	);
	foreach ( $meta_map as $arg_key => list( $meta_key, $allowed ) ) {
		if ( isset( $input[ $arg_key ] ) ) {
			$val = sanitize_key( (string) $input[ $arg_key ] );
			if ( in_array( $val, $allowed, true ) ) {
				update_post_meta( $cid, $meta_key, $val );
			}
		}
	}

	$int_map = array(
		'delay'     => '_bcx_conv_delay',
		'scroll'    => '_bcx_conv_scroll',
		'cooldown'  => '_bcx_conv_cooldown',
		'paragraph' => '_bcx_conv_paragraph',
	);
	foreach ( $int_map as $arg_key => $meta_key ) {
		if ( isset( $input[ $arg_key ] ) ) {
			update_post_meta( $cid, $meta_key, max( 0, (int) $input[ $arg_key ] ) );
		}
	}

	if ( function_exists( 'shadcn_blocks_flush_conversion_ids_cache' ) ) {
		shadcn_blocks_flush_conversion_ids_cache( $cid );
	}

	return array(
		'saved'   => true,
		'post_id' => $cid,
		'status'  => get_post_status( $cid ),
	);
}

/**
 * Execute list-entries ability with optional form_id and limit.
 *
 * @param array<string, mixed> $input Optional filters.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_entries( array $input = array() ): array {
	$limit   = max( 1, min( 100, absint( $input['limit'] ?? 25 ) ) );
	$form_id = sanitize_key( (string) ( $input['form_id'] ?? '' ) );
	$q_args  = array(
		'post_type'      => 'shadcn_form_entry',
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
	);
	if ( '' !== $form_id ) {
		$q_args['meta_key']   = '_shadcn_blocks_form_id';
		$q_args['meta_value'] = $form_id;
	}
	$posts = get_posts( $q_args );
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
	return array(
		'total'   => count( $out ),
		'entries' => $out,
	);
}

/**
 * Execute get-form-settings ability (forms + governance + standalone maintenance).
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_get_form_settings(): array {
	$s = shadcn_blocks_get_settings();
	return array(
		'form_default_email'   => (string) ( $s['form_default_email'] ?? '' ),
		'captcha_provider'     => (string) ( $s['captcha_provider'] ?? 'none' ),
		'captcha_site_key'     => (string) ( $s['captcha_site_key'] ?? '' ),
		'role_lock_non_admins' => ! empty( $s['role_lock_non_admins'] ),
		'maintenance_enabled'  => ! empty( $s['maintenance_enabled'] ),
		'maintenance_mode'     => (string) ( $s['maintenance_mode'] ?? '503' ),
		'maintenance_title'    => (string) ( $s['maintenance_title'] ?? '' ),
		'maintenance_message'  => (string) ( $s['maintenance_message'] ?? '' ),
	);
}

/**
 * Execute update-form-settings ability.
 *
 * @param array<string, mixed> $input Settings to update.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_update_form_settings( array $input ): array {
	$allowed = array(
		'form_default_email', 'captcha_provider', 'captcha_site_key',
		'role_lock_non_admins', 'maintenance_enabled', 'maintenance_mode',
		'maintenance_title', 'maintenance_message',
	);
	$patch = array();
	foreach ( $allowed as $k ) {
		if ( array_key_exists( $k, $input ) ) {
			$patch[ $k ] = $input[ $k ];
		}
	}
	$clean = shadcn_blocks_sanitize_settings( array_merge( shadcn_blocks_get_settings(), $patch ) );
	update_option( 'shadcn_blocks_settings', $clean );
	return array(
		'updated'  => true,
		'settings' => shadcn_blocks_ability_get_form_settings(),
	);
}

/**
 * Execute get-shop-kit ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_get_shop_kit(): array {
	return array(
		'woocommerce_active' => class_exists( 'WooCommerce' ),
		'module_enabled'     => shadcn_blocks_is_module_enabled( 'shop-kit' ),
		'cart_notice'        => (array) get_option( 'shadcn_shop_kit_cart_notice', array() ),
		'order_bump'         => (array) get_option( 'shadcn_shop_kit_order_bump', array() ),
		'atc_text'           => (array) get_option( 'shadcn_shop_kit_atc_text', array() ),
		'variation_price'    => (string) get_option( 'shadcn_shop_kit_variation_price', 'range' ),
		'swatches_enabled'   => (bool) get_option( 'shadcn_shop_kit_swatches_enabled', true ),
		'snackbar_enabled'   => (bool) get_option( 'shadcn_shop_kit_snackbar_enabled', true ),
		'catalog_mode'       => (bool) get_option( 'shadcn_shop_kit_catalog_mode', false ),
		'show_variations'    => (bool) get_option( 'shadcn_shop_kit_show_variations', false ),
		'checkout_fields'    => (array) get_option( 'shadcn_shop_kit_checkout_fields', array() ),
	);
}

/**
 * Execute update-shop-kit ability.
 *
 * @param array<string, mixed> $body Partial WooKit payload.
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_update_shop_kit( array $body ): array {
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
	foreach (
		array(
			'swatches_enabled' => 'shadcn_shop_kit_swatches_enabled',
			'snackbar_enabled' => 'shadcn_shop_kit_snackbar_enabled',
			'catalog_mode'     => 'shadcn_shop_kit_catalog_mode',
			'show_variations'  => 'shadcn_shop_kit_show_variations',
		) as $key => $opt
	) {
		if ( array_key_exists( $key, $body ) ) {
			update_option( $opt, ! empty( $body[ $key ] ) );
		}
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

	return array_merge( array( 'updated' => true ), shadcn_blocks_ability_get_shop_kit() );
}

/**
 * Execute export-config ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_export_config(): array {
	return array(
		'version'     => SHADCN_BLOCKS_VERSION,
		'exported_at' => gmdate( 'c' ),
		'settings'    => shadcn_blocks_get_settings(),
		'blocks'      => shadcn_blocks_get_enabled_blocks(),
		'modules'     => shadcn_blocks_get_modules(),
		'shop_kit'    => shadcn_blocks_ability_get_shop_kit(),
	);
}

/**
 * Execute import-config ability.
 *
 * @param array<string, mixed> $input Bundle payload.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_ability_import_config( array $input ): array|WP_Error {
	$bundle = isset( $input['bundle'] ) && is_array( $input['bundle'] ) ? $input['bundle'] : array();
	if ( empty( $bundle ) ) {
		return new WP_Error( 'shadcn_blocks_invalid_params', __( 'Parameter "bundle" must be a non-empty object.', 'shadcn-blocks' ) );
	}
	if ( isset( $bundle['settings'] ) && is_array( $bundle['settings'] ) ) {
		update_option( 'shadcn_blocks_settings', shadcn_blocks_sanitize_settings( array_merge( shadcn_blocks_get_settings(), $bundle['settings'] ) ) );
	}
	if ( isset( $bundle['blocks'] ) && is_array( $bundle['blocks'] ) ) {
		shadcn_blocks_ability_toggle_block( array( 'blocks' => $bundle['blocks'] ) );
	}
	if ( isset( $bundle['modules'] ) && is_array( $bundle['modules'] ) ) {
		shadcn_blocks_ability_toggle_module( array( 'modules' => $bundle['modules'] ) );
	}
	if ( isset( $bundle['shop_kit'] ) && is_array( $bundle['shop_kit'] ) ) {
		shadcn_blocks_ability_update_shop_kit( $bundle['shop_kit'] );
	}
	shadcn_blocks_purge_jit_cache();
	return array(
		'imported'  => true,
		'timestamp' => gmdate( 'c' ),
	);
}

/**
 * Register all 18 WordPress Abilities on wp_abilities_api_init.
 */
function shadcn_blocks_register_abilities(): void {
	if ( ! function_exists( 'wp_register_ability' ) || ! shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
		return;
	}

	$abilities = array(
		'get-status'           => array( 'Get Shadcn Blocks Status', 'Returns plugin version, operating mode, active style, block/module counts, and JIT stats.', 'shadcn_blocks_ability_get_status', 'edit_posts', true ),
		'list-blocks'          => array( 'List Shadcn Blocks', 'Returns all 88 Shadcn WP blocks and their enabled states with optional category/search filter.', 'shadcn_blocks_ability_list_blocks', 'edit_posts', true ),
		'toggle-block'         => array( 'Toggle Shadcn Block(s)', 'Enables or disables one, multiple, or all Shadcn WP blocks.', 'shadcn_blocks_ability_toggle_block', 'manage_options', false ),
		'list-modules'         => array( 'List Shadcn Extension Modules', 'Returns all 15 plugin extension modules and their enabled states.', 'shadcn_blocks_ability_list_modules', 'edit_posts', true ),
		'toggle-module'        => array( 'Toggle Shadcn Extension Module(s)', 'Enables or disables one or more plugin extension modules.', 'shadcn_blocks_ability_toggle_module', 'manage_options', false ),
		'get-tokens'           => array( 'Get Shadcn Styles & Tokens', 'Reads active Shadcn structural style (vega/nova/maia/lyra/mira/luma/sera/rhea) and token settings.', 'shadcn_blocks_ability_get_tokens', 'edit_posts', true ),
		'update-tokens'        => array( 'Update Shadcn Styles & Tokens', 'Updates structural style preset, palette, color mode, radius, custom CSS, or raw CSS variables.', 'shadcn_blocks_ability_update_tokens', 'manage_options', false ),
		'list-patterns'        => array( 'List Shadcn Block Patterns', 'Lists built-in Shadcn WP section patterns with optional Gutenberg markup.', 'shadcn_blocks_ability_list_patterns', 'edit_posts', true ),
		'list-conversions'     => array( 'List Shadcn Conversions', 'Lists Conversion Engine popups, slide-ins, banners, and analytics.', 'shadcn_blocks_ability_list_conversions', 'edit_posts', true ),
		'manage-conversion'    => array( 'Manage Shadcn Conversion', 'Creates or updates a Conversion Engine popup, slide-in, banner, or in-content campaign.', 'shadcn_blocks_ability_manage_conversion', 'manage_options', false ),
		'list-entries'         => array( 'List Shadcn Form Entries', 'Lists recent form submissions stored in WordPress with submitted fields.', 'shadcn_blocks_ability_list_entries', 'manage_options', true ),
		'get-form-settings'    => array( 'Get Form & Governance Settings', 'Reads form recipient email, anti-spam provider, role lock, and standalone maintenance settings.', 'shadcn_blocks_ability_get_form_settings', 'manage_options', true ),
		'update-form-settings' => array( 'Update Form & Governance Settings', 'Updates form recipient email, captcha provider, role lock, or standalone maintenance settings.', 'shadcn_blocks_ability_update_form_settings', 'manage_options', false ),
		'get-shop-kit'         => array( 'Get WooCommerce WooKit Settings', 'Reads all WooCommerce WooKit settings (cart notice, order bump, swatches, checkout fields).', 'shadcn_blocks_ability_get_shop_kit', 'manage_options', true ),
		'update-shop-kit'      => array( 'Update WooCommerce WooKit Settings', 'Updates any subset of WooCommerce WooKit settings.', 'shadcn_blocks_ability_update_shop_kit', 'manage_options', false ),
		'purge-jit-cache'      => array( 'Purge Shadcn Blocks JIT Cache', 'Flushes all cached per-block JIT CSS transients.', 'shadcn_blocks_ability_purge_cache', 'manage_options', false ),
		'export-config'        => array( 'Export Shadcn Blocks Config', 'Exports full plugin settings, blocks, modules, and WooKit configuration bundle.', 'shadcn_blocks_ability_export_config', 'manage_options', true ),
		'import-config'        => array( 'Import Shadcn Blocks Config', 'Imports a plugin JSON configuration bundle and purges JIT cache.', 'shadcn_blocks_ability_import_config', 'manage_options', false ),
	);

	foreach ( $abilities as $slug => list( $label, $desc, $cb, $cap, $readonly ) ) {
		wp_register_ability(
			'shadcn-blocks/' . $slug,
			array(
				'label'                 => $label,
				'description'           => $desc,
				'category'              => 'shadcn-blocks',
				'execute_callback'      => $cb,
				'required_capabilities' => array( $cap ),
				'output_schema'         => array( 'type' => 'object' ),
				'meta'                  => array(
					'annotations' => array( 'readonly' => $readonly ),
					'public'      => true,
				),
			)
		);
	}
}
add_action( 'wp_abilities_api_init', 'shadcn_blocks_register_abilities' );

/**
 * Plugin-only MCP tool definitions (18 tools).
 *
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_mcp_own_tools(): array {
	return array(
		array(
			'name'        => 'shadcn_blocks_get_status',
			'title'       => 'Get Shadcn Blocks Status',
			'description' => 'Read plugin version, operating mode (Companion/Standalone), active style, enabled block/module counts, JIT cache stats, WooCommerce status, and MCP/SKILLS endpoints.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_list_blocks',
			'title'       => 'List Shadcn Blocks',
			'description' => 'List all 88 Shadcn WP blocks and their enabled states, with optional category or search filter.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'category' => array( 'type' => 'string', 'description' => 'Optional category (layout, typography, media, interactive, navigation, marketing, dynamic, forms, utility, woocommerce).' ),
					'search'   => array( 'type' => 'string', 'description' => 'Optional keyword filter.' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_toggle_block',
			'title'       => 'Toggle Shadcn Block(s)',
			'description' => 'Enable or disable a single block (slug + enabled), multiple blocks (blocks map), or all blocks (action: enable_all | disable_all).',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'slug'    => array( 'type' => 'string' ),
					'enabled' => array( 'type' => 'boolean' ),
					'blocks'  => array( 'type' => 'object', 'description' => 'Optional bulk map of { slug: boolean }.' ),
					'action'  => array( 'type' => 'string', 'enum' => array( 'enable_all', 'disable_all' ) ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_list_modules',
			'title'       => 'List Extension Modules',
			'description' => 'List all 15 Shadcn WP Blocks extension modules with descriptions and enabled states.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_toggle_module',
			'title'       => 'Toggle Extension Module(s)',
			'description' => 'Enable or disable one extension module (module + enabled) or multiple modules in bulk (modules map).',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'module'  => array( 'type' => 'string' ),
					'enabled' => array( 'type' => 'boolean' ),
					'modules' => array( 'type' => 'object' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_get_tokens',
			'title'       => 'Get Block Styles & Tokens',
			'description' => 'Read active Shadcn structural style (vega, nova, maia, lyra, mira, luma, sera, rhea) and design tokens.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_update_tokens',
			'title'       => 'Update Block Styles & Tokens',
			'description' => 'Update structural style preset, palette, color mode, radius, editor canvas width, global custom CSS, or import raw CSS variables.',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'style_preset'        => array( 'type' => 'string', 'enum' => array( 'vega', 'nova', 'maia', 'lyra', 'mira', 'luma', 'sera', 'rhea' ) ),
					'palette'             => array( 'type' => 'string' ),
					'color_mode'          => array( 'type' => 'string', 'enum' => array( 'system', 'light', 'dark' ) ),
					'radius'              => array( 'type' => 'string' ),
					'editor_canvas_width' => array( 'type' => 'string' ),
					'global_custom_css'   => array( 'type' => 'string' ),
					'css'                 => array( 'type' => 'string' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_list_patterns',
			'title'       => 'List Block Patterns',
			'description' => 'List built-in Shadcn WP section patterns; set include_content=true to return full Gutenberg block markup.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'slug'            => array( 'type' => 'string', 'description' => 'Optional single pattern slug.' ),
					'include_content' => array( 'type' => 'boolean', 'description' => 'Include raw Gutenberg block markup.' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_list_conversions',
			'title'       => 'List Conversion Campaigns',
			'description' => 'List all Conversion Engine popups, slide-ins, banners, and in-content campaigns with impressions, conversions, and CVR.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_manage_conversion',
			'title'       => 'Create/Update Conversion Campaign',
			'description' => 'Create a new Conversion Engine popup/slide-in/banner or update an existing one by post_id.',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, false, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'post_id'  => array( 'type' => 'integer', 'description' => 'Existing conversion post ID to update (omit to create).' ),
					'title'    => array( 'type' => 'string' ),
					'status'   => array( 'type' => 'string', 'enum' => array( 'draft', 'publish', 'pending' ) ),
					'content'  => array( 'type' => 'string', 'description' => 'Gutenberg block markup for the campaign.' ),
					'type'     => array( 'type' => 'string', 'enum' => array( 'popup', 'slidein', 'banner', 'in_content' ) ),
					'trigger'  => array( 'type' => 'string', 'enum' => array( 'time', 'scroll', 'exit_intent', 'load', 'click' ) ),
					'delay'    => array( 'type' => 'integer' ),
					'scroll'   => array( 'type' => 'integer' ),
					'target'   => array( 'type' => 'string', 'enum' => array( 'all', 'front_page', 'posts', 'pages', 'woocommerce' ) ),
					'device'   => array( 'type' => 'string', 'enum' => array( 'all', 'desktop', 'mobile' ) ),
					'auth'     => array( 'type' => 'string', 'enum' => array( 'any', 'logged_in', 'logged_out' ) ),
					'cooldown' => array( 'type' => 'integer' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_list_entries',
			'title'       => 'List Form Entries',
			'description' => 'List recent Shadcn Form Builder submissions with submitted field payloads, filterable by form_id and limit.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'form_id' => array( 'type' => 'string' ),
					'limit'   => array( 'type' => 'integer', 'description' => 'Max entries (1-100, default 25).' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_get_form_settings',
			'title'       => 'Get Form & Governance Settings',
			'description' => 'Read form default recipient email, anti-spam provider, non-admin role lock, and standalone maintenance screen settings.',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_update_form_settings',
			'title'       => 'Update Form & Governance Settings',
			'description' => 'Update form recipient email, captcha provider/site key, role lock, or standalone maintenance settings.',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'form_default_email'   => array( 'type' => 'string' ),
					'captcha_provider'     => array( 'type' => 'string', 'enum' => array( 'none', 'turnstile', 'hcaptcha', 'recaptcha' ) ),
					'captcha_site_key'     => array( 'type' => 'string' ),
					'role_lock_non_admins' => array( 'type' => 'boolean' ),
					'maintenance_enabled'  => array( 'type' => 'boolean' ),
					'maintenance_mode'     => array( 'type' => 'string', 'enum' => array( '503', '200' ) ),
					'maintenance_title'    => array( 'type' => 'string' ),
					'maintenance_message'  => array( 'type' => 'string' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_get_shop_kit',
			'title'       => 'Get WooCommerce WooKit Settings',
			'description' => 'Read all WooCommerce WooKit settings (cart notice, order bump, add-to-cart text, variation prices, swatches, snackbar, catalog mode, checkout fields).',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_update_shop_kit',
			'title'       => 'Update WooCommerce WooKit Settings',
			'description' => 'Partially or fully update WooCommerce WooKit settings without overwriting unspecified sections.',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'cart_notice'      => array( 'type' => 'object' ),
					'order_bump'       => array( 'type' => 'object' ),
					'atc_text'         => array( 'type' => 'object' ),
					'variation_price'  => array( 'type' => 'string', 'enum' => array( 'range', 'low', 'high' ) ),
					'swatches_enabled' => array( 'type' => 'boolean' ),
					'snackbar_enabled' => array( 'type' => 'boolean' ),
					'catalog_mode'     => array( 'type' => 'boolean' ),
					'show_variations'  => array( 'type' => 'boolean' ),
					'checkout_fields'  => array( 'type' => 'object' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_purge_jit_cache',
			'title'       => 'Purge JIT CSS Cache',
			'description' => 'Purge all cached per-block JIT CSS transients and return updated cache stats.',
			'annotations' => shadcn_blocks_mcp_annotations( false, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_export_config',
			'title'       => 'Export Blocks Config Bundle',
			'description' => 'Export full plugin configuration bundle (settings, blocks, modules, shop_kit).',
			'annotations' => shadcn_blocks_mcp_annotations( true, false, true, false ),
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_import_config',
			'title'       => 'Import Blocks Config Bundle',
			'description' => 'Import a plugin configuration JSON bundle safely and purge JIT CSS cache.',
			'annotations' => shadcn_blocks_mcp_annotations( false, true, true, false ),
			'inputSchema' => array(
				'type'       => 'object',
				'required'   => array( 'bundle' ),
				'properties' => array(
					'bundle' => array( 'type' => 'object' ),
				),
			),
		),
	);
}

/**
 * Whether plugin + theme MCP servers are merged into a single unified toolset.
 */
function shadcn_blocks_mcp_is_merged(): bool {
	return shadcn_blocks_is_theme_active()
		&& function_exists( 'shadcn_mcp_theme_tool_definitions' )
		&& function_exists( 'shadcn_mcp_execute_tool' )
		&& ( ! function_exists( 'shadcn_is_module_enabled' ) || shadcn_is_module_enabled( 'mcp-server' ) );
}

/**
 * Merged MCP tool definitions (plugin + theme when both are active).
 *
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_mcp_tools(): array {
	$tools = shadcn_blocks_mcp_own_tools();
	if ( shadcn_blocks_mcp_is_merged() ) {
		$seen = array_fill_keys( array_column( $tools, 'name' ), true );
		foreach ( shadcn_mcp_theme_tool_definitions() as $tool ) {
			$tname = (string) ( $tool['name'] ?? '' );
			if ( '' !== $tname && ! isset( $seen[ $tname ] ) ) {
				$tools[]        = $tool;
				$seen[ $tname ] = true;
			}
		}
	}
	return $tools;
}

/**
 * Return plugin-owned MCP prompts.
 *
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_mcp_own_prompts(): array {
	return array(
		array(
			'name'        => 'shadcn_blocks_audit_stack',
			'description' => 'Audit enabled Shadcn WP Blocks, extension modules, and JIT cache to minimize frontend footprint.',
			'arguments'   => array(),
		),
		array(
			'name'        => 'shadcn_blocks_build_conversion',
			'description' => 'Draft and create a targeted Conversion Engine popup, slide-in, or banner campaign.',
			'arguments'   => array(
				array(
					'name'        => 'goal',
					'description' => 'Campaign objective (e.g. newsletter signup, exit-intent discount, cart recovery).',
					'required'    => true,
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_configure_wookit',
			'description' => 'Review and optimize WooCommerce WooKit settings (free shipping notice, order bump, checkout fields).',
			'arguments'   => array(),
		),
	);
}

/**
 * Resolve a plugin-owned MCP prompt.
 *
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_mcp_get_prompt( string $name, array $args ): array|WP_Error {
	switch ( $name ) {
		case 'shadcn_blocks_audit_stack':
			return array(
				'description' => 'Audit Shadcn WP Blocks enabled blocks and modules.',
				'messages'    => array(
					array(
						'role'    => 'user',
						'content' => array(
							'type' => 'text',
							'text' => 'Call `shadcn_blocks_get_status`, `shadcn_blocks_list_modules`, and `shadcn_blocks_list_blocks`. Identify unused block categories (such as WooCommerce blocks if WooCommerce is inactive) and propose a lean block/module configuration.',
						),
					),
				),
			);

		case 'shadcn_blocks_build_conversion':
			$goal = sanitize_textarea_field( (string) ( $args['goal'] ?? 'Newsletter signup popup' ) );
			return array(
				'description' => 'Build a Conversion Engine campaign.',
				'messages'    => array(
					array(
						'role'    => 'user',
						'content' => array(
							'type' => 'text',
							'text' => "Create a draft Conversion Engine campaign for: {$goal}.\n1. Call `shadcn_blocks_list_conversions` to avoid overlapping triggers.\n2. Use `shadcn_blocks_manage_conversion` with status `draft`, clean Shadcn block markup, appropriate `type`, `trigger`, `target`, and `cooldown`.",
						),
					),
				),
			);

		case 'shadcn_blocks_configure_wookit':
			return array(
				'description' => 'Optimize WooCommerce WooKit settings.',
				'messages'    => array(
					array(
						'role'    => 'user',
						'content' => array(
							'type' => 'text',
							'text' => 'Call `shadcn_blocks_get_shop_kit` and recommend conversion-focused improvements for cart notices, 1-click order bumps, swatches, snackbar notices, and checkout field reduction.',
						),
					),
				),
			);

		default:
			return new WP_Error( 'unknown_prompt', 'Unknown MCP prompt name.' );
	}
}

/**
 * Return SKILLS.md markdown: Consolidated when merged with Theme, or standalone Blocks SKILLS.md otherwise.
 */
function shadcn_blocks_mcp_get_skills_markdown( string $scope = 'auto' ): string {
	$scope = sanitize_key( $scope );
	if ( shadcn_blocks_mcp_is_merged() && function_exists( 'shadcn_mcp_get_skills_markdown' ) ) {
		return shadcn_mcp_get_skills_markdown( $scope );
	}
	$file = SHADCN_BLOCKS_DIR . '/SKILLS.md';
	return file_exists( $file ) ? (string) file_get_contents( $file ) : '';
}

/**
 * Return MCP resources list for plugin endpoint (merged when both active).
 */
function shadcn_blocks_mcp_resources_list(): array {
	if ( shadcn_blocks_mcp_is_merged() && function_exists( 'shadcn_mcp_resources_list' ) ) {
		return shadcn_mcp_resources_list();
	}
	return array(
		array(
			'uri'         => 'shadcn://skills.md',
			'name'        => 'Shadcn WP Blocks SKILLS.md',
			'description' => 'Standalone AI agent skill instructions for Shadcn WP Blocks (18 tools).',
			'mimeType'    => 'text/markdown',
		),
		array(
			'uri'         => 'shadcn://blocks/skills.md',
			'name'        => 'Shadcn WP Blocks SKILLS.md',
			'description' => 'Standalone AI agent skill instructions for Shadcn WP Blocks (18 tools).',
			'mimeType'    => 'text/markdown',
		),
		array(
			'uri'         => 'shadcn://status',
			'name'        => 'Shadcn WP Blocks Live Status',
			'description' => 'Live JSON status snapshot of plugin version, operating mode, blocks, modules, and JIT cache.',
			'mimeType'    => 'application/json',
		),
	);
}

/**
 * Read MCP resource on plugin endpoint.
 *
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_mcp_read_resource( string $uri ): array|WP_Error {
	if ( shadcn_blocks_mcp_is_merged() && function_exists( 'shadcn_mcp_read_resource' ) ) {
		return shadcn_mcp_read_resource( $uri );
	}
	switch ( $uri ) {
		case 'shadcn://skills.md':
		case 'shadcn://blocks/skills.md':
			return array(
				'contents' => array(
					array(
						'uri'      => $uri,
						'mimeType' => 'text/markdown',
						'text'     => shadcn_blocks_mcp_get_skills_markdown( 'blocks' ),
					),
				),
			);
		case 'shadcn://status':
			return array(
				'contents' => array(
					array(
						'uri'      => $uri,
						'mimeType' => 'application/json',
						'text'     => (string) wp_json_encode( shadcn_blocks_ability_get_status(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ),
					),
				),
			);
		default:
			return new WP_Error( 'resource_not_found', 'Unknown MCP resource URI.' );
	}
}

/**
 * Execute a plugin-owned MCP tool by name.
 *
 * @param string               $name Tool name.
 * @param array<string, mixed> $args Arguments.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_execute_mcp_tool( string $name, array $args ): array|WP_Error {
	return match ( $name ) {
		'shadcn_blocks_get_status'           => shadcn_blocks_ability_get_status(),
		'shadcn_blocks_list_blocks'          => shadcn_blocks_ability_list_blocks( $args ),
		'shadcn_blocks_toggle_block'         => shadcn_blocks_ability_toggle_block( $args ),
		'shadcn_blocks_list_modules'         => shadcn_blocks_ability_list_modules(),
		'shadcn_blocks_toggle_module'        => shadcn_blocks_ability_toggle_module( $args ),
		'shadcn_blocks_get_tokens'           => shadcn_blocks_ability_get_tokens(),
		'shadcn_blocks_update_tokens'        => shadcn_blocks_ability_update_tokens( $args ),
		'shadcn_blocks_list_patterns'        => shadcn_blocks_ability_list_patterns( $args ),
		'shadcn_blocks_list_conversions'     => shadcn_blocks_ability_list_conversions(),
		'shadcn_blocks_manage_conversion'    => shadcn_blocks_ability_manage_conversion( $args ),
		'shadcn_blocks_list_entries'         => shadcn_blocks_ability_list_entries( $args ),
		'shadcn_blocks_get_form_settings'    => shadcn_blocks_ability_get_form_settings(),
		'shadcn_blocks_update_form_settings' => shadcn_blocks_ability_update_form_settings( $args ),
		'shadcn_blocks_get_shop_kit'         => shadcn_blocks_ability_get_shop_kit(),
		'shadcn_blocks_update_shop_kit'      => shadcn_blocks_ability_update_shop_kit( $args ),
		'shadcn_blocks_purge_jit_cache'      => shadcn_blocks_ability_purge_cache(),
		'shadcn_blocks_export_config'        => shadcn_blocks_ability_export_config(),
		'shadcn_blocks_import_config'        => shadcn_blocks_ability_import_config( $args ),
		default                              => new WP_Error( 'unknown_tool', 'Unknown tool name.' ),
	};
}

/**
 * Handle JSON-RPC 2.0 MCP POST /wp-json/shadcn-blocks/v1/mcp requests.
 */
function shadcn_blocks_mcp_handle_request( WP_REST_Request $request ): WP_REST_Response {
	$payload = $request->get_json_params();
	if ( ! is_array( $payload ) || '2.0' !== (string) ( $payload['jsonrpc'] ?? '' ) || ! is_string( $payload['method'] ?? null ) ) {
		return new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => null, 'error' => array( 'code' => -32600, 'message' => 'Invalid JSON-RPC 2.0 request.' ) ), 200 );
	}

	$id     = $payload['id'] ?? null;
	$method = (string) $payload['method'];
	$params = is_array( $payload['params'] ?? null ) ? $payload['params'] : array();
	$merged = shadcn_blocks_mcp_is_merged();

	$ok  = static fn( array $res ) => new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => $res ), 200 );
	$err = static fn( int $code, string $msg ) => new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => $id, 'error' => array( 'code' => $code, 'message' => $msg ) ), 200 );

	switch ( $method ) {
		case 'initialize':
			return $ok(
				array(
					'protocolVersion' => '2024-11-05',
					'capabilities'    => array(
						'tools'     => array( 'listChanged' => false ),
						'resources' => array( 'subscribe' => false, 'listChanged' => false ),
						'prompts'   => array( 'listChanged' => false ),
					),
					'serverInfo'      => array(
						'name'    => $merged ? 'shadcn-wp-mcp' : 'shadcn-blocks-mcp',
						'version' => SHADCN_BLOCKS_VERSION,
					),
					'instructions'    => 'Read the `shadcn://skills.md` resource for complete tool usage guidelines and workflows.',
				)
			);
		case 'notifications/initialized':
		case 'ping':
			return $ok( array() );
		case 'tools/list':
			return $ok( array( 'tools' => shadcn_blocks_mcp_tools() ) );
		case 'tools/call':
			$name = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
			$args = is_array( $params['arguments'] ?? null ) ? $params['arguments'] : array();
			if ( 0 === strpos( $name, 'shadcn_blocks_' ) ) {
				$res = shadcn_blocks_execute_mcp_tool( $name, $args );
			} elseif ( $merged ) {
				$res = shadcn_mcp_execute_tool( $name, $args );
			} else {
				$res = new WP_Error( 'unknown_tool', 'Unknown tool name.' );
			}

			if ( is_wp_error( $res ) ) {
				return $ok( array( 'content' => array( array( 'type' => 'text', 'text' => $res->get_error_message() ) ), 'isError' => true ) );
			}
			return $ok( array( 'content' => array( array( 'type' => 'text', 'text' => (string) wp_json_encode( $res, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) ), 'isError' => false ) );
		case 'resources/list':
			return $ok( array( 'resources' => shadcn_blocks_mcp_resources_list() ) );
		case 'resources/read':
			$uri = trim( (string) ( $params['uri'] ?? '' ) );
			if ( '' === $uri ) {
				return $err( -32602, 'Missing resource uri.' );
			}
			$res = shadcn_blocks_mcp_read_resource( $uri );
			return is_wp_error( $res ) ? $err( -32002, $res->get_error_message() ) : $ok( $res );
		case 'prompts/list':
			$prompts = ( $merged && function_exists( 'shadcn_mcp_prompts_list' ) ) ? shadcn_mcp_prompts_list() : shadcn_blocks_mcp_own_prompts();
			return $ok( array( 'prompts' => $prompts ) );
		case 'prompts/get':
			$pname = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
			$pargs = is_array( $params['arguments'] ?? null ) ? $params['arguments'] : array();
			if ( '' === $pname ) {
				return $err( -32602, 'Missing prompt name.' );
			}
			$res = ( $merged && function_exists( 'shadcn_mcp_get_prompt' ) ) ? shadcn_mcp_get_prompt( $pname, $pargs ) : shadcn_blocks_mcp_get_prompt( $pname, $pargs );
			return is_wp_error( $res ) ? $err( -32602, $res->get_error_message() ) : $ok( $res );
		default:
			return $err( -32601, 'Method not found.' );
	}
}

/**
 * Serve raw text/markdown for /shadcn-blocks/v1/skills.md.
 */
function shadcn_blocks_mcp_serve_markdown_response( bool $served, WP_HTTP_Response $result, WP_REST_Request $request ): bool {
	if ( '/shadcn-blocks/v1/skills.md' !== $request->get_route() ) {
		return $served;
	}
	$data = $result->get_data();
	if ( is_string( $data ) ) {
		$merged = shadcn_blocks_mcp_is_merged();
		header( 'Content-Type: text/markdown; charset=utf-8' );
		header( 'X-Shadcn-Skills-Mode: ' . ( $merged ? 'consolidated' : 'blocks-standalone' ) );
		if ( '1' === (string) $request->get_param( 'download' ) ) {
			$fname = $merged ? 'shadcn-wp-SKILL.md' : 'shadcn-wp-blocks-SKILL.md';
			header( 'Content-Disposition: attachment; filename="' . $fname . '"' );
		}
		echo $data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return true;
	}
	return $served;
}
add_filter( 'rest_pre_serve_request', 'shadcn_blocks_mcp_serve_markdown_response', 10, 3 );

add_action(
	'rest_api_init',
	static function (): void {
		if ( ! shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
			return;
		}
		$perm = static fn(): bool => current_user_can( 'manage_options' );
		register_rest_route(
			'shadcn-blocks/v1',
			'/mcp',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => $perm,
				'callback'            => 'shadcn_blocks_mcp_handle_request',
			)
		);
		register_rest_route(
			'shadcn-blocks/v1',
			'/skills.md',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => $perm,
				'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
					$scope = sanitize_key( (string) ( $request->get_param( 'scope' ) ?: 'auto' ) );
					return new WP_REST_Response( shadcn_blocks_mcp_get_skills_markdown( $scope ), 200 );
				},
			)
		);
	}
);
