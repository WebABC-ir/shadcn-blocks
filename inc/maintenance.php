<?php
/**
 * Standalone Coming Soon & Maintenance Mode (503 / 200 with Admin Bypass).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render maintenance / coming soon screen when enabled and theme maintenance is not active.
 */
function shadcn_blocks_maybe_render_maintenance(): void {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}
	// Yield to Shadcn theme maintenance mode if theme module is enabled.
	if ( function_exists( 'shadcn_is_module_enabled' ) && shadcn_is_module_enabled( 'maintenance-mode' ) ) {
		$theme_maint = get_option( 'shadcn_maintenance_mode', array() );
		if ( ! empty( $theme_maint['enabled'] ) ) {
			return;
		}
	}

	$req_uri = (string) ( $_SERVER['REQUEST_URI'] ?? '' );
	if ( false !== strpos( $req_uri, 'wp-login.php' ) || false !== strpos( $req_uri, 'sitemap' ) ) {
		return;
	}

	$s = shadcn_blocks_get_settings();
	if ( empty( $s['maintenance_enabled'] ) ) {
		return;
	}

	$is_503  = '200' !== ( $s['maintenance_mode'] ?? '503' );
	$title   = (string) ( $s['maintenance_title'] ?? __( 'Scheduled Maintenance', 'shadcn-blocks' ) );
	$message = (string) ( $s['maintenance_message'] ?? __( 'We are updating the site and will be back shortly.', 'shadcn-blocks' ) );

	if ( $is_503 ) {
		status_header( 503 );
		header( 'Retry-After: 3600' );
	} else {
		status_header( 200 );
	}
	nocache_headers();
	?>
	<!doctype html>
	<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title><?php echo esc_html( $title ); ?></title>
		<style>
			body{margin:0;min-height:100vh;display:grid;place-items:center;padding:1.5rem;font-family:system-ui,-apple-system,sans-serif;background:#fafafa;color:#09090b;}
			.card{max-width:30rem;width:100%;padding:2rem;border:1px solid #e4e4e7;border-radius:0.5rem;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,0.06);}
			h1{margin:0 0 0.5rem;font-size:1.375rem;}
			p{margin:0;color:#71717a;line-height:1.6;}
		</style>
	</head>
	<body>
		<main class="card">
			<h1><?php echo esc_html( $title ); ?></h1>
			<p><?php echo esc_html( $message ); ?></p>
		</main>
	</body>
	</html>
	<?php
	exit;
}
add_action( 'template_redirect', 'shadcn_blocks_maybe_render_maintenance', 1 );
