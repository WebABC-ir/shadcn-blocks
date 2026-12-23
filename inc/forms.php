<?php
/**
 * Forms CPT, Submission Handler, Spam Guard, Webhooks, and CSV Export.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register private CPT for storing form submissions.
 */
function shadcn_blocks_register_form_entry_cpt(): void {
	if ( function_exists( 'shadcn_blocks_is_module_enabled' ) && ! shadcn_blocks_is_module_enabled( 'form-entries' ) ) {
		return;
	}

	register_post_type(
		'shadcn_form_entry',
		array(
			'labels'       => array(
				'name'          => __( 'Form Entries', 'shadcn-blocks' ),
				'singular_name' => __( 'Form Entry', 'shadcn-blocks' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => false,
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'shadcn_blocks_register_form_entry_cpt' );

/**
 * Process a public form submission securely.
 *
 * @param array<string, mixed> $payload Submitted JSON payload.
 * @return array<string, mixed>|WP_Error
 */
function shadcn_blocks_process_form_submission( array $payload ): array|WP_Error {
	$form_id  = sanitize_key( (string) ( $payload['form_id'] ?? 'contact-form' ) );
	$honeypot = trim( (string) ( $payload['honeypot'] ?? '' ) );

	if ( '' !== $honeypot ) {
		return new WP_Error( 'shadcn_blocks_spam', __( 'Spam verification failed.', 'shadcn-blocks' ), array( 'status' => 400 ) );
	}

	// Simple IP rate limit (max 5 submissions per 60s).
	$ip_hash  = wp_hash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' ) );
	$rl_key   = 'shadcn_blocks_rl_' . $ip_hash;
	$attempts = (int) get_transient( $rl_key );
	if ( $attempts >= 5 ) {
		return new WP_Error( 'shadcn_blocks_rate_limit', __( 'Too many submissions. Please wait a minute.', 'shadcn-blocks' ), array( 'status' => 429 ) );
	}
	set_transient( $rl_key, $attempts + 1, MINUTE_IN_SECONDS );

	$raw_fields = is_array( $payload['fields'] ?? null ) ? $payload['fields'] : array();
	if ( empty( $raw_fields ) ) {
		return new WP_Error( 'shadcn_blocks_empty_form', __( 'No form fields submitted.', 'shadcn-blocks' ), array( 'status' => 400 ) );
	}

	$clean = array();
	foreach ( $raw_fields as $k => $v ) {
		$key = sanitize_key( (string) $k );
		if ( '' === $key ) {
			continue;
		}
		if ( is_array( $v ) ) {
			$clean[ $key ] = implode( ', ', array_map( 'sanitize_text_field', $v ) );
		} elseif ( false !== strpos( $key, 'email' ) ) {
			$clean[ $key ] = sanitize_email( (string) $v );
		} else {
			$clean[ $key ] = sanitize_textarea_field( (string) $v );
		}
	}

	$saved_cfgs = get_option( 'shadcn_blocks_form_configs', array() );
	if ( is_array( $saved_cfgs ) && isset( $saved_cfgs[ $form_id ] ) && is_array( $saved_cfgs[ $form_id ] ) ) {
		$cfg = $saved_cfgs[ $form_id ];
	} else {
		$legacy = get_transient( 'shadcn_blocks_form_cfg_' . $form_id );
		$cfg    = is_array( $legacy ) ? $legacy : array();
	}
	$settings = shadcn_blocks_get_settings();

	// Verify configured CAPTCHA provider (Turnstile, hCaptcha, or reCAPTCHA).
	$captcha_provider = (string) ( $settings['captcha_provider'] ?? 'none' );
	$captcha_secret   = trim( (string) ( $settings['captcha_secret_key'] ?? '' ) );
	if ( 'none' !== $captcha_provider && '' !== $captcha_secret ) {
		$token = sanitize_text_field( (string) ( $payload['captcha_token'] ?? '' ) );
		if ( '' === $token ) {
			return new WP_Error( 'shadcn_blocks_captcha_missing', __( 'Please complete the security verification.', 'shadcn-blocks' ), array( 'status' => 400 ) );
		}
		$verify_endpoints = array(
			'turnstile' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			'hcaptcha'  => 'https://hcaptcha.com/siteverify',
			'recaptcha' => 'https://www.google.com/recaptcha/api/siteverify',
		);
		if ( isset( $verify_endpoints[ $captcha_provider ] ) ) {
			$verify_resp = wp_safe_remote_post(
				$verify_endpoints[ $captcha_provider ],
				array(
					'timeout' => 6,
					'body'    => array(
						'secret'   => $captcha_secret,
						'response' => $token,
						'remoteip' => (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ),
					),
				)
			);
			$verify_json = ! is_wp_error( $verify_resp ) ? json_decode( (string) wp_remote_retrieve_body( $verify_resp ), true ) : null;
			if ( ! is_array( $verify_json ) || empty( $verify_json['success'] ) ) {
				return new WP_Error( 'shadcn_blocks_captcha_failed', __( 'Security verification failed. Please try again.', 'shadcn-blocks' ), array( 'status' => 400 ) );
			}
		}
	}

	$recipient = ! empty( $cfg['recipient'] ) ? sanitize_email( (string) $cfg['recipient'] ) : sanitize_email( (string) ( $settings['form_default_email'] ?? '' ) );
	$save_db   = array_key_exists( 'save', $cfg ) ? (bool) $cfg['save'] : true;
	$webhook   = ! empty( $cfg['webhook'] ) ? esc_url_raw( (string) $cfg['webhook'] ) : '';
	$success   = ! empty( $cfg['success'] ) ? (string) $cfg['success'] : __( 'Thanks! Your submission has been received.', 'shadcn-blocks' );

	$summary_lines = array();
	foreach ( $clean as $k => $v ) {
		$summary_lines[] = sprintf( '%s: %s', ucfirst( str_replace( '_', ' ', $k ) ), $v );
	}
	$body_text = implode( "\n", $summary_lines );

	$entry_id = 0;
	if ( $save_db && post_type_exists( 'shadcn_form_entry' ) ) {
		$title_hint = $clean['email'] ?? ( $clean['name'] ?? $form_id );
		$inserted   = wp_insert_post(
			array(
				'post_type'    => 'shadcn_form_entry',
				'post_status'  => 'publish',
				'post_title'   => sprintf( '[%s] %s', $form_id, sanitize_text_field( (string) $title_hint ) ),
				'post_content' => $body_text,
			),
			true
		);
		if ( ! is_wp_error( $inserted ) ) {
			$entry_id = (int) $inserted;
			update_post_meta( $entry_id, '_shadcn_blocks_form_id', $form_id );
			update_post_meta( $entry_id, '_shadcn_blocks_form_data', $clean );
		}
	}

	if ( is_email( $recipient ) ) {
		/* translators: %s: form slug */
		$subject = sprintf( __( 'New form submission: %s', 'shadcn-blocks' ), $form_id );
		wp_mail( $recipient, $subject, $body_text );
	}

	if ( ! empty( $cfg['auto_respond'] ) && ! empty( $clean['email'] ) && is_email( (string) $clean['email'] ) ) {
		$ar_subject = ! empty( $cfg['auto_subject'] ) ? (string) $cfg['auto_subject'] : __( 'We received your message', 'shadcn-blocks' );
		$ar_message = ! empty( $cfg['auto_message'] ) ? (string) $cfg['auto_message'] : __( 'Thank you for reaching out.', 'shadcn-blocks' );
		wp_mail( (string) $clean['email'], $ar_subject, $ar_message );
	}

	if ( '' !== $webhook && wp_http_validate_url( $webhook ) ) {
		wp_safe_remote_post(
			$webhook,
			array(
				'timeout'  => 5,
				'blocking' => false,
				'headers'  => array( 'Content-Type' => 'application/json' ),
				'body'     => (string) wp_json_encode(
					array(
						'form_id' => $form_id,
						'fields'  => $clean,
						'site'    => home_url( '/' ),
					)
				),
			)
		);
	}

	return array(
		'success'  => true,
		'entry_id' => $entry_id,
		'message'  => $success,
	);
}

/**
 * Export stored form entries as CSV (manage_options + nonce protected).
 */
function shadcn_blocks_export_entries_csv(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'shadcn-blocks' ), 403 );
	}
	check_admin_referer( 'shadcn_blocks_export_entries' );

	$entries = get_posts(
		array(
			'post_type'      => 'shadcn_form_entry',
			'posts_per_page' => 500,
			'post_status'    => 'publish',
		)
	);

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=shadcn-blocks-entries-' . gmdate( 'Y-m-d' ) . '.csv' );

	$out = fopen( 'php://output', 'w' );
	if ( false === $out ) {
		exit;
	}
	$csv_safe = static function ( string $val ): string {
		if ( '' !== $val && in_array( $val[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
			return "'" . $val;
		}
		return $val;
	};

	fputcsv( $out, array( 'ID', 'Form ID', 'Title', 'Date', 'Data' ) );
	foreach ( $entries as $entry ) {
		$fid  = (string) get_post_meta( $entry->ID, '_shadcn_blocks_form_id', true );
		$data = get_post_meta( $entry->ID, '_shadcn_blocks_form_data', true );
		fputcsv(
			$out,
			array(
				$entry->ID,
				$csv_safe( $fid ),
				$csv_safe( (string) $entry->post_title ),
				$entry->post_date,
				$csv_safe( is_array( $data ) ? (string) wp_json_encode( $data ) : (string) $entry->post_content ),
			)
		);
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_shadcn_blocks_export_entries', 'shadcn_blocks_export_entries_csv' );
