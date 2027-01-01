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

	$cfg = shadcn_blocks_resolve_form_config( $form_id, absint( $payload['post_id'] ?? 0 ) );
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

	shadcn_blocks_dispatch_esp_subscriber( $cfg, $settings, $clean );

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
			'post_type'              => 'shadcn_form_entry',
			'posts_per_page'         => 500,
			'post_status'            => 'publish',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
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

/**
 * Build a stored form config array from block attributes.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return array<string, mixed>
 */
function shadcn_blocks_form_config_from_attributes( array $attributes ): array {
	return array(
		'recipient'    => sanitize_email( (string) ( $attributes['recipientEmail'] ?? '' ) ),
		'webhook'      => esc_url_raw( (string) ( $attributes['webhookUrl'] ?? '' ) ),
		'save'         => ! empty( $attributes['saveEntry'] ),
		'success'      => (string) ( $attributes['successMessage'] ?? '' ),
		'auto_respond' => ! empty( $attributes['autoRespond'] ),
		'auto_subject' => sanitize_text_field( (string) ( $attributes['autoRespondSubject'] ?? '' ) ),
		'auto_message' => sanitize_textarea_field( (string) ( $attributes['autoRespondMessage'] ?? '' ) ),
		'esp_provider' => sanitize_key( (string) ( $attributes['espProvider'] ?? '' ) ),
		'esp_endpoint' => esc_url_raw( (string) ( $attributes['espEndpoint'] ?? '' ) ),
		'esp_api_key'  => sanitize_text_field( (string) ( $attributes['espApiKey'] ?? '' ) ),
		'esp_list_id'  => sanitize_text_field( (string) ( $attributes['espListId'] ?? '' ) ),
		'esp_tags'     => sanitize_text_field( (string) ( $attributes['espTags'] ?? '' ) ),
	);
}

/**
 * Collect form configs from parsed blocks.
 *
 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
 * @param array<string, array<string, mixed>> $out Collected configs keyed by form ID.
 */
function shadcn_blocks_collect_form_configs( array $blocks, array &$out ): void {
	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}
		if ( 'shadcn-blocks/form' === ( $block['blockName'] ?? '' ) ) {
			$attrs   = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
			$form_id = sanitize_key( (string) ( $attrs['formId'] ?? 'contact-form' ) );
			if ( '' !== $form_id ) {
				$out[ $form_id ] = shadcn_blocks_form_config_from_attributes( $attrs );
			}
		}
		if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
			shadcn_blocks_collect_form_configs( $block['innerBlocks'], $out );
		}
	}
}

/**
 * Persist form configs when a post is saved in admin/editor context.
 *
 * @param int $post_id Saved post ID.
 */
function shadcn_blocks_persist_form_configs_on_save( int $post_id ): void {
	if ( $post_id <= 0 || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$content = (string) get_post_field( 'post_content', $post_id );
	if ( '' === $content || false === strpos( $content, 'shadcn-blocks/form' ) ) {
		return;
	}
	$found = array();
	shadcn_blocks_collect_form_configs( parse_blocks( $content ), $found );
	if ( empty( $found ) ) {
		return;
	}
	$all = get_option( 'shadcn_blocks_form_configs', array() );
	if ( ! is_array( $all ) ) {
		$all = array();
	}
	foreach ( $found as $form_id => $cfg ) {
		$all[ $post_id . ':' . $form_id ] = $cfg;
		unset( $all[ $form_id ] );
	}
	update_option( 'shadcn_blocks_form_configs', $all, false );
}
add_action( 'save_post', 'shadcn_blocks_persist_form_configs_on_save' );

/**
 * Resolve a form config from the saved option, then from the source post.
 *
 * @param string $form_id Form ID.
 * @param int    $post_id Optional source post ID.
 * @return array<string, mixed>
 */
function shadcn_blocks_resolve_form_config( string $form_id, int $post_id = 0 ): array {
	$saved = get_option( 'shadcn_blocks_form_configs', array() );
	if ( is_array( $saved ) && $post_id > 0 ) {
		$scoped = $post_id . ':' . $form_id;
		if ( isset( $saved[ $scoped ] ) && is_array( $saved[ $scoped ] ) ) {
			return $saved[ $scoped ];
		}
	}
	if ( is_array( $saved ) && isset( $saved[ $form_id ] ) && is_array( $saved[ $form_id ] ) ) {
		return $saved[ $form_id ];
	}

	$legacy = get_transient( 'shadcn_blocks_form_cfg_' . $form_id );
	if ( is_array( $legacy ) ) {
		return $legacy;
	}

	if ( $post_id > 0 ) {
		$post = get_post( $post_id );
		if ( $post instanceof WP_Post && is_post_publicly_viewable( $post ) ) {
			$content = (string) $post->post_content;
			if ( '' !== $content && false !== strpos( $content, 'shadcn-blocks/form' ) ) {
				$found = array();
				shadcn_blocks_collect_form_configs( parse_blocks( $content ), $found );
				if ( isset( $found[ $form_id ] ) ) {
					return $found[ $form_id ];
				}
			}
		}
	}

	return array();
}

/**
 * Dispatch a form subscriber to a configured Email Service Provider (Mailchimp, Brevo, ConvertKit).
 *
 * @param array<string, mixed>  $cfg      Resolved form configuration.
 * @param array<string, mixed>  $settings Global plugin settings.
 * @param array<string, string> $clean    Sanitized form field map.
 */
function shadcn_blocks_dispatch_esp_subscriber( array $cfg, array $settings, array $clean ): void {
	$provider = sanitize_key( (string) ( $cfg['esp_provider'] ?? ( $settings['esp_provider'] ?? '' ) ) );
	if ( '' === $provider || 'none' === $provider ) {
		return;
	}

	$email = '';
	foreach ( $clean as $k => $v ) {
		if ( false !== strpos( $k, 'email' ) && is_email( $v ) ) {
			$email = sanitize_email( $v );
			break;
		}
	}
	if ( '' === $email ) {
		return;
	}

	$api_key  = trim( (string) ( $cfg['esp_api_key'] ?? ( $settings[ 'esp_' . $provider . '_api_key' ] ?? '' ) ) );
	$list_id  = trim( (string) ( $cfg['esp_list_id'] ?? ( $settings[ 'esp_' . $provider . '_list_id' ] ?? '' ) ) );
	$endpoint = esc_url_raw( (string) ( $cfg['esp_endpoint'] ?? ( $settings[ 'esp_' . $provider . '_endpoint' ] ?? '' ) ) );
	$tags     = array_values( array_filter( array_map( 'trim', explode( ',', (string) ( $cfg['esp_tags'] ?? '' ) ) ) ) );
	$name     = sanitize_text_field( (string) ( $clean['name'] ?? ( $clean['first_name'] ?? '' ) ) );

	if ( '' === $api_key || '' === $list_id ) {
		return;
	}

	$scheme  = 'https://';
	$headers = array( 'Content-Type' => 'application/json' );
	$body    = array();

	if ( 'mailchimp' === $provider ) {
		$parts = explode( '-', $api_key );
		$dc    = count( $parts ) > 1 ? sanitize_key( (string) end( $parts ) ) : '';
		if ( '' === $endpoint && '' !== $dc ) {
			$endpoint = $scheme . $dc . '.api.mailchimp.com/3.0/lists/' . rawurlencode( $list_id ) . '/members';
		}
		$headers['Authorization'] = 'Basic ' . base64_encode( 'anystring:' . $api_key );
		$body                     = array(
			'email_address' => $email,
			'status'        => 'subscribed',
		);
		if ( '' !== $name ) {
			$body['merge_fields'] = array( 'FNAME' => $name );
		}
		if ( ! empty( $tags ) ) {
			$body['tags'] = $tags;
		}
	} elseif ( 'brevo' === $provider ) {
		if ( '' === $endpoint ) {
			$endpoint = $scheme . 'api.brevo.com/v3/contacts';
		}
		$headers['api-key'] = $api_key;
		$body               = array(
			'email'         => $email,
			'listIds'       => array( absint( $list_id ) ),
			'updateEnabled' => true,
		);
		if ( '' !== $name ) {
			$body['attributes'] = array( 'FIRSTNAME' => $name );
		}
	} elseif ( 'convertkit' === $provider ) {
		if ( '' === $endpoint ) {
			$endpoint = $scheme . 'api.convertkit.com/v3/forms/' . rawurlencode( $list_id ) . '/subscribe';
		}
		$body = array(
			'api_key' => $api_key,
			'email'   => $email,
		);
		if ( '' !== $name ) {
			$body['first_name'] = $name;
		}
		if ( ! empty( $tags ) ) {
			$body['tags'] = array_values( array_filter( array_map( 'absint', $tags ) ) );
		}
	} else {
		return;
	}

	$endpoint = (string) apply_filters( 'shadcn_blocks_esp_endpoint', $endpoint, $provider, $list_id, $cfg );
	if ( '' === $endpoint || ! wp_http_validate_url( $endpoint ) ) {
		return;
	}

	wp_safe_remote_post(
		$endpoint,
		array(
			'timeout'  => 5,
			'blocking' => false,
			'headers'  => $headers,
			'body'     => (string) wp_json_encode( $body ),
		)
	);
}
