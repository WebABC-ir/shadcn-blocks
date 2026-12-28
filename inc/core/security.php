<?php
/**
 * Public REST nonce, campaign token, and rate-limit helpers.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Verify a WordPress REST nonce from the request header or body.
 */
function shadcn_blocks_verify_rest_nonce( WP_REST_Request $request ): bool {
	$nonce = (string) $request->get_header( 'X-WP-Nonce' );
	if ( '' === $nonce ) {
		$nonce = (string) $request->get_param( 'nonce' );
	}
	if ( '' === $nonce ) {
		$payload = $request->get_json_params();
		if ( is_array( $payload ) ) {
			$nonce = (string) ( $payload['nonce'] ?? '' );
		}
	}

	return '' !== $nonce && (bool) wp_verify_nonce( $nonce, 'wp_rest' );
}

/**
 * Permission callback for public mutating routes that already localize wp_rest.
 *
 * @return true|WP_Error
 */
function shadcn_blocks_rest_nonce_permission( WP_REST_Request $request ) {
	if ( ! shadcn_blocks_verify_rest_nonce( $request ) ) {
		return new WP_Error(
			'shadcn_blocks_invalid_nonce',
			__( 'Invalid security token.', 'shadcn-blocks' ),
			array( 'status' => 403 )
		);
	}

	return true;
}

/**
 * Per-IP rate limit. Returns false when the caller exceeded the budget.
 */
function shadcn_blocks_rate_limit( string $bucket, int $max = 30, int $window = 60 ): bool {
	$ip    = (string) ( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' );
	$key   = 'bcx_rl_' . md5( $bucket . '|' . $ip );
	$count = (int) get_transient( $key );
	if ( $count >= $max ) {
		return false;
	}
	set_transient( $key, $count + 1, $window );
	return true;
}

/**
 * Signed token for sendBeacon conversion analytics.
 */
function shadcn_blocks_conversion_event_token( int $post_id ): string {
	return hash_hmac( 'sha256', (string) $post_id, wp_salt( 'nonce' ) );
}

/**
 * Verify a conversion analytics token.
 */
function shadcn_blocks_verify_conversion_event_token( int $post_id, string $token ): bool {
	if ( $post_id <= 0 || '' === $token ) {
		return false;
	}
	return hash_equals( shadcn_blocks_conversion_event_token( $post_id ), $token );
}
