<?php
/**
 * Shadcn Card Styling for WordPress Native wp-login.php (Login, Register, Lost Password).
 *
 * Loaded exclusively on login_init / login_enqueue_scripts — 0 KB frontend overhead.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue Shadcn Card tokens & login stylesheet on wp-login.php.
 */
function shadcn_blocks_login_card_styles(): void {
	$palette = 'zinc';
	$radius  = '0.5rem';
	if ( function_exists( 'shadcn_get_theme_settings' ) ) {
		$ts      = shadcn_get_theme_settings();
		$palette = sanitize_key( (string) ( $ts['palette'] ?? 'zinc' ) );
		$radius  = (string) ( $ts['radius'] ?? '0.5rem' );
	}

	$logo_url = '';
	$logo_id  = (int) get_theme_mod( 'custom_logo', 0 );
	if ( $logo_id > 0 ) {
		$src = wp_get_attachment_image_url( $logo_id, 'medium' );
		if ( is_string( $src ) && '' !== $src ) {
			$logo_url = $src;
		}
	}

	$css = '
:root{
	--login-bg:var(--muted,#f4f4f5);
	--login-card:var(--card,#ffffff);
	--login-fg:var(--foreground,#09090b);
	--login-muted:var(--muted-foreground,#71717a);
	--login-border:var(--border,#e4e4e7);
	--login-primary:var(--primary,#18181b);
	--login-primary-fg:var(--primary-foreground,#fafafa);
	--login-ring:var(--ring,#18181b);
	--login-destructive:var(--destructive,#dc2626);
	--login-radius:' . esc_attr( $radius ) . ';
}
@media(prefers-color-scheme:dark){
	:root{
		--login-bg:#09090b;
		--login-card:#18181b;
		--login-fg:#fafafa;
		--login-muted:#a1a1aa;
		--login-border:#27272a;
		--login-primary:#fafafa;
		--login-primary-fg:#18181b;
		--login-ring:#d4d4d8;
	}
}
body.login{
	background:var(--login-bg);
	color:var(--login-fg);
	font-family:ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;
	display:flex;
	flex-direction:column;
	align-items:center;
	justify-content:center;
	min-block-size:100vh;
	padding-inline:1rem;
	box-sizing:border-box;
}
#login{
	inline-size:min(100%,24rem);
	padding:0;
	margin:2rem auto;
}
.login h1{
	margin-block:0 1.25rem;
	text-align:center;
}
.login h1 a{
	background-image:' . ( '' !== $logo_url ? 'url("' . esc_url( $logo_url ) . '")' : 'none' ) . ';
	background-size:contain;
	background-position:center;
	background-repeat:no-repeat;
	inline-size:auto;
	block-size:' . ( '' !== $logo_url ? '3rem' : 'auto' ) . ';
	text-indent:' . ( '' !== $logo_url ? '-9999px' : '0' ) . ';
	font-size:1.25rem;
	font-weight:700;
	letter-spacing:-0.02em;
	color:var(--login-fg);
	margin:0 auto;
	display:inline-flex;
	align-items:center;
	justify-content:center;
	text-decoration:none;
}
.login form{
	background:var(--login-card);
	color:var(--login-fg);
	border:1px solid var(--login-border);
	border-radius:calc(var(--login-radius) + 0.125rem);
	box-shadow:0 10px 30px -12px rgb(0 0 0 / 0.12);
	padding:1.75rem;
	margin-block-start:0;
}
.login label{
	font-size:0.875rem;
	font-weight:500;
	color:var(--login-fg);
	margin-block-end:0.375rem;
	display:inline-block;
}
.login form .input,
.login input[type="text"],
.login input[type="password"],
.login input[type="email"]{
	background:transparent;
	color:var(--login-fg);
	border:1px solid var(--login-border);
	border-radius:var(--login-radius);
	font-size:0.875rem;
	padding-block:0.55rem;
	padding-inline:0.75rem;
	margin-block:0 1rem;
	box-shadow:none;
	transition:border-color 0.15s ease,box-shadow 0.15s ease;
}
.login form .input:focus,
.login input[type="text"]:focus,
.login input[type="password"]:focus,
.login input[type="email"]:focus{
	border-color:var(--login-ring);
	box-shadow:0 0 0 3px color-mix(in oklab,var(--login-ring) 22%,transparent);
	outline:none;
}
.login .button-primary{
	background:var(--login-primary);
	color:var(--login-primary-fg);
	border:1px solid var(--login-primary);
	border-radius:var(--login-radius);
	font-size:0.875rem;
	font-weight:500;
	padding-block:0.55rem;
	padding-inline:1.125rem;
	min-block-size:2.375rem;
	inline-size:100%;
	text-shadow:none;
	box-shadow:none;
	cursor:pointer;
	transition:opacity 0.15s ease;
}
.login .button-primary:hover,
.login .button-primary:focus{
	background:var(--login-primary);
	color:var(--login-primary-fg);
	border-color:var(--login-primary);
	opacity:0.9;
}
.login form .forgetmenot{
	float:none;
	margin-block-end:1rem;
}
.login p.submit{
	float:none;
	margin:0;
}
.login .message,
.login .notice,
.login .success,
.login #login_error{
	background:var(--login-card);
	color:var(--login-fg);
	border:1px solid var(--login-border);
	border-inline-start:3px solid var(--login-primary);
	border-radius:var(--login-radius);
	box-shadow:none;
	padding:0.75rem 1rem;
	margin-block-end:1rem;
	font-size:0.8125rem;
}
.login #login_error{
	border-inline-start-color:var(--login-destructive);
}
.login #nav,
.login #backtoblog{
	text-align:center;
	padding:0;
	margin-block:0.875rem 0;
	font-size:0.8125rem;
}
.login #nav a,
.login #backtoblog a{
	color:var(--login-muted);
	text-decoration:none;
}
.login #nav a:hover,
.login #backtoblog a:hover{
	color:var(--login-fg);
	text-decoration:underline;
}
.login .wp-pwd .button.wp-hide-pw{
	color:var(--login-muted);
	inset-block-start:0.15rem;
}
';
	wp_register_style( 'shadcn-blocks-login-card', false, array(), SHADCN_BLOCKS_VERSION );
	wp_enqueue_style( 'shadcn-blocks-login-card' );
	wp_add_inline_style( 'shadcn-blocks-login-card', $css );
}
add_action( 'login_enqueue_scripts', 'shadcn_blocks_login_card_styles' );

/**
 * Point the login card brand header to the site homepage instead of wordpress.org.
 */
add_filter(
	'login_headerurl',
	static function (): string {
		return home_url( '/' );
	}
);

/**
 * Use the site name as the login card brand header text.
 */
add_filter(
	'login_headertext',
	static function (): string {
		return get_bloginfo( 'name' );
	}
);
