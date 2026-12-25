<?php
/**
 * WordPress Abilities API (WP 6.9+/7.2) & Native MCP JSON-RPC 2.0 Server Endpoint.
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
			'description' => __( 'Abilities for inspecting and configuring Shadcn WP blocks, structural styles, and JIT CSS.', 'shadcn-blocks' ),
		)
	);
}
add_action( 'wp_abilities_api_categories_init', 'shadcn_blocks_register_ability_category' );

/**
 * Execute list-blocks ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_blocks(): array {
	return array(
		'catalog' => shadcn_blocks_get_block_catalog(),
		'enabled' => shadcn_blocks_get_enabled_blocks(),
	);
}

/**
 * Execute toggle-block ability.
 *
 * @param array<string, mixed> $input Input parameters.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_ability_toggle_block( array $input ): array|WP_Error {
	$slug = sanitize_key( (string) ( $input['slug'] ?? '' ) );
	if ( '' === $slug || ! array_key_exists( $slug, shadcn_blocks_get_block_catalog() ) ) {
		return new WP_Error( 'shadcn_blocks_invalid_slug', __( 'Unknown block slug.', 'shadcn-blocks' ) );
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
 * Execute get-tokens ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_get_tokens(): array {
	return array(
		'active_style'  => shadcn_blocks_get_active_style(),
		'styles'        => shadcn_blocks_get_style_presets(),
		'settings'      => shadcn_blocks_get_settings(),
		'inline_css'    => shadcn_blocks_get_inline_tokens_css(),
		'theme_active'  => shadcn_blocks_is_theme_active(),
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
	);
}

/**
 * Execute list-patterns ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_patterns(): array {
	$patterns = function_exists( 'shadcn_blocks_get_patterns_catalog' ) ? shadcn_blocks_get_patterns_catalog() : array();
	$out      = array();
	foreach ( $patterns as $slug => $meta ) {
		$out[ $slug ] = array(
			'title'       => $meta['title'] ?? '',
			'description' => $meta['description'] ?? '',
		);
	}
	return array( 'patterns' => $out );
}

/**
 * Execute list-entries ability.
 *
 * @return array<string, mixed>
 */
function shadcn_blocks_ability_list_entries(): array {
	$posts = get_posts( array( 'post_type' => 'shadcn_form_entry', 'posts_per_page' => 25, 'post_status' => 'publish' ) );
	$out   = array();
	foreach ( $posts as $p ) {
		$out[] = array(
			'id'      => $p->ID,
			'title'   => $p->post_title,
			'date'    => $p->post_date,
			'form_id' => get_post_meta( $p->ID, '_shadcn_blocks_form_id', true ),
		);
	}
	return array( 'entries' => $out );
}

/**
 * Register all 5 WordPress Abilities on wp_abilities_api_init.
 */
function shadcn_blocks_register_abilities(): void {
	if ( ! function_exists( 'wp_register_ability' ) || ! shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
		return;
	}

	wp_register_ability(
		'shadcn-blocks/list-blocks',
		array(
			'label'                 => __( 'List Shadcn Blocks', 'shadcn-blocks' ),
			'description'           => __( 'Returns all 30 Shadcn WP blocks and their enabled states.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_list_blocks',
			'required_capabilities' => array( 'edit_posts' ),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => true ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/toggle-block',
		array(
			'label'                 => __( 'Toggle Shadcn Block', 'shadcn-blocks' ),
			'description'           => __( 'Enables or disables a Shadcn WP block by slug.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_toggle_block',
			'required_capabilities' => array( 'manage_options' ),
			'input_schema'          => array(
				'type'       => 'object',
				'required'   => array( 'slug', 'enabled' ),
				'properties' => array(
					'slug'    => array( 'type' => 'string' ),
					'enabled' => array( 'type' => 'boolean' ),
				),
			),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => false ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/get-tokens',
		array(
			'label'                 => __( 'Get Shadcn Styles & Tokens', 'shadcn-blocks' ),
			'description'           => __( 'Reads active Shadcn structural style (vega/nova/maia/lyra/mira/luma) and token settings.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_get_tokens',
			'required_capabilities' => array( 'edit_posts' ),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => true ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/update-tokens',
		array(
			'label'                 => __( 'Update Shadcn Styles & Tokens', 'shadcn-blocks' ),
			'description'           => __( 'Updates structural style preset, palette, color mode, radius, or raw CSS variables.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_update_tokens',
			'required_capabilities' => array( 'manage_options' ),
			'input_schema'          => array(
				'type'       => 'object',
				'properties' => array(
					'style_preset' => array( 'type' => 'string', 'enum' => array( 'vega', 'nova', 'maia', 'lyra', 'mira', 'luma' ) ),
					'palette'      => array( 'type' => 'string' ),
					'color_mode'   => array( 'type' => 'string', 'enum' => array( 'system', 'light', 'dark' ) ),
					'radius'       => array( 'type' => 'string' ),
					'css'          => array( 'type' => 'string' ),
				),
			),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => false ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/purge-jit-cache',
		array(
			'label'                 => __( 'Purge Shadcn Blocks JIT Cache', 'shadcn-blocks' ),
			'description'           => __( 'Flushes all cached per-block JIT CSS transients.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_purge_cache',
			'required_capabilities' => array( 'manage_options' ),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => false ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/list-patterns',
		array(
			'label'                 => __( 'List Shadcn Block Patterns', 'shadcn-blocks' ),
			'description'           => __( 'Lists built-in Shadcn WP section patterns.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_list_patterns',
			'required_capabilities' => array( 'edit_posts' ),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => true ),
				'public'      => true,
			),
		)
	);

	wp_register_ability(
		'shadcn-blocks/list-entries',
		array(
			'label'                 => __( 'List Shadcn Form Entries', 'shadcn-blocks' ),
			'description'           => __( 'Lists recent form submissions stored in WordPress.', 'shadcn-blocks' ),
			'category'              => 'shadcn-blocks',
			'execute_callback'      => 'shadcn_blocks_ability_list_entries',
			'required_capabilities' => array( 'manage_options' ),
			'output_schema'         => array( 'type' => 'object' ),
			'meta'                  => array(
				'annotations' => array( 'readonly' => true ),
				'public'      => true,
			),
		)
	);
}
add_action( 'wp_abilities_api_init', 'shadcn_blocks_register_abilities' );

/**
 * Plugin-only MCP tool definitions (7 tools).
 *
 * @return array<int, array<string, mixed>>
 */
function shadcn_blocks_mcp_own_tools(): array {
	return array(
		array(
			'name'        => 'shadcn_blocks_list_blocks',
			'description' => 'List all Shadcn WP blocks and their enabled states.',
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_toggle_block',
			'description' => 'Enable or disable a Shadcn WP block by slug.',
			'inputSchema' => array(
				'type'       => 'object',
				'required'   => array( 'slug', 'enabled' ),
				'properties' => array(
					'slug'    => array( 'type' => 'string' ),
					'enabled' => array( 'type' => 'boolean' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_get_tokens',
			'description' => 'Read active Shadcn structural style (vega, nova, maia, lyra, mira, luma, sera, rhea) and design tokens.',
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_update_tokens',
			'description' => 'Update structural style preset, palette, color mode, radius, or import CSS variables.',
			'inputSchema' => array(
				'type'       => 'object',
				'properties' => array(
					'style_preset' => array( 'type' => 'string', 'enum' => array( 'vega', 'nova', 'maia', 'lyra', 'mira', 'luma', 'sera', 'rhea' ) ),
					'palette'      => array( 'type' => 'string' ),
					'color_mode'   => array( 'type' => 'string', 'enum' => array( 'system', 'light', 'dark' ) ),
					'radius'       => array( 'type' => 'string' ),
					'css'          => array( 'type' => 'string' ),
				),
			),
		),
		array(
			'name'        => 'shadcn_blocks_purge_jit_cache',
			'description' => 'Purge all cached per-block JIT CSS transients.',
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_list_patterns',
			'description' => 'List built-in Shadcn WP block patterns.',
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
		array(
			'name'        => 'shadcn_blocks_list_entries',
			'description' => 'List recent Shadcn Form Builder entries.',
			'inputSchema' => array( 'type' => 'object', 'properties' => (object) array() ),
		),
	);
}

/**
 * Whether plugin + theme MCP servers are merged into a single unified toolset.
 */
function shadcn_blocks_mcp_is_merged(): bool {
	return shadcn_blocks_is_theme_active() && function_exists( 'shadcn_mcp_theme_tool_definitions' ) && function_exists( 'shadcn_mcp_execute_tool' );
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
 * Execute a plugin-owned MCP tool by name.
 *
 * @param string               $name Tool name.
 * @param array<string, mixed> $args Arguments.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_execute_mcp_tool( string $name, array $args ): array|WP_Error {
	return match ( $name ) {
		'shadcn_blocks_list_blocks'     => shadcn_blocks_ability_list_blocks(),
		'shadcn_blocks_toggle_block'    => shadcn_blocks_ability_toggle_block( $args ),
		'shadcn_blocks_get_tokens'      => shadcn_blocks_ability_get_tokens(),
		'shadcn_blocks_update_tokens'   => shadcn_blocks_ability_update_tokens( $args ),
		'shadcn_blocks_purge_jit_cache' => shadcn_blocks_ability_purge_cache(),
		'shadcn_blocks_list_patterns'   => shadcn_blocks_ability_list_patterns(),
		'shadcn_blocks_list_entries'    => shadcn_blocks_ability_list_entries(),
		default                         => new WP_Error( 'unknown_tool', 'Unknown tool name.' ),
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

	$ok = static fn( array $res ) => new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => $res ), 200 );

	switch ( $method ) {
		case 'initialize':
			return $ok(
				array(
					'protocolVersion' => '2024-11-05',
					'capabilities'    => array( 'tools' => array( 'listChanged' => false ) ),
					'serverInfo'      => array(
						'name'    => $merged ? 'shadcn-wp-mcp' : 'shadcn-blocks-mcp',
						'version' => SHADCN_BLOCKS_VERSION,
					),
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
		default:
			return new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => $id, 'error' => array( 'code' => -32601, 'message' => 'Method not found.' ) ), 200 );
	}
}

add_action(
	'rest_api_init',
	static function (): void {
		if ( ! shadcn_blocks_is_module_enabled( 'mcp-abilities' ) ) {
			return;
		}
		register_rest_route(
			'shadcn-blocks/v1',
			'/mcp',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'callback'            => 'shadcn_blocks_mcp_handle_request',
			)
		);
	}
);
