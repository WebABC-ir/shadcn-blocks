<?php
/**
 * Shared Load-Once Module: Social Links, Social Share, Persian & Commerce Trust Badges,
 * and Google Preferred Sources.
 *
 * Shipped identically in both `shadcn-blocks` (plugin) and `shadcn-wp-theme` (theme).
 * Guarded by `SHADCN_SHARED_SOCIAL_BADGES_LOADED` so when both are active simultaneously,
 * functions, Customizer panels, hooks, shortcodes, and lazy inline CSS load strictly ONCE.
 *
 * @package ShadcnShared
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'SHADCN_SHARED_SOCIAL_BADGES_LOADED' ) ) {
	return;
}
define( 'SHADCN_SHARED_SOCIAL_BADGES_LOADED', '1.0.0' );

/**
 * Return the unified social network catalog (Global + Persian networks).
 *
 * @return array<string, array{label:string, fa:string, color:string, group:string, shareable:bool}>
 */
function shadcn_get_social_networks(): array {
	static $networks = null;
	if ( null !== $networks ) {
		return $networks;
	}

	$networks = array(
		// Global networks.
		'x'         => array(
			'label'     => 'X (Twitter)',
			'fa'        => 'ایکس (توییتر)',
			'color'     => '#0f172a',
			'group'     => 'global',
			'shareable' => true,
		),
		'telegram'  => array(
			'label'     => 'Telegram',
			'fa'        => 'تلگرام',
			'color'     => '#229ED9',
			'group'     => 'global',
			'shareable' => true,
		),
		'whatsapp'  => array(
			'label'     => 'WhatsApp',
			'fa'        => 'واتساپ',
			'color'     => '#25D366',
			'group'     => 'global',
			'shareable' => true,
		),
		'instagram' => array(
			'label'     => 'Instagram',
			'fa'        => 'اینستاگرام',
			'color'     => '#E4405F',
			'group'     => 'global',
			'shareable' => false,
		),
		'linkedin'  => array(
			'label'     => 'LinkedIn',
			'fa'        => 'لینکدین',
			'color'     => '#0A66C2',
			'group'     => 'global',
			'shareable' => true,
		),
		'youtube'   => array(
			'label'     => 'YouTube',
			'fa'        => 'یوتیوب',
			'color'     => '#FF0000',
			'group'     => 'global',
			'shareable' => false,
		),
		'github'    => array(
			'label'     => 'GitHub',
			'fa'        => 'گیت‌هاب',
			'color'     => '#181717',
			'group'     => 'global',
			'shareable' => false,
		),
		'facebook'  => array(
			'label'     => 'Facebook',
			'fa'        => 'فیسبوک',
			'color'     => '#1877F2',
			'group'     => 'global',
			'shareable' => true,
		),
		'tiktok'    => array(
			'label'     => 'TikTok',
			'fa'        => 'تیک‌تاک',
			'color'     => '#010101',
			'group'     => 'global',
			'shareable' => false,
		),
		'discord'   => array(
			'label'     => 'Discord',
			'fa'        => 'دیسکورد',
			'color'     => '#5865F2',
			'group'     => 'global',
			'shareable' => false,
		),
		'pinterest' => array(
			'label'     => 'Pinterest',
			'fa'        => 'پینترست',
			'color'     => '#BD081C',
			'group'     => 'global',
			'shareable' => false,
		),
		'reddit'    => array(
			'label'     => 'Reddit',
			'fa'        => 'ردیت',
			'color'     => '#FF4500',
			'group'     => 'global',
			'shareable' => true,
		),
		'threads'   => array(
			'label'     => 'Threads',
			'fa'        => 'تردز',
			'color'     => '#101010',
			'group'     => 'global',
			'shareable' => false,
		),
		'mastodon'  => array(
			'label'     => 'Mastodon',
			'fa'        => 'ماستودون',
			'color'     => '#6364FF',
			'group'     => 'global',
			'shareable' => false,
		),
		'rss'       => array(
			'label'     => 'RSS Feed',
			'fa'        => 'خوراک RSS',
			'color'     => '#EE802F',
			'group'     => 'global',
			'shareable' => false,
		),
		'website'   => array(
			'label'     => 'Website',
			'fa'        => 'وب‌سایت',
			'color'     => '#2563EB',
			'group'     => 'global',
			'shareable' => false,
		),
		'email'     => array(
			'label'     => 'Email',
			'fa'        => 'ایمیل',
			'color'     => '#475569',
			'group'     => 'global',
			'shareable' => true,
		),
		'phone'     => array(
			'label'     => 'Phone',
			'fa'        => 'تلفن',
			'color'     => '#059669',
			'group'     => 'global',
			'shareable' => false,
		),

		// Persian networks (messengers, video, blogging, podcasts).
		'bale'      => array(
			'label'     => 'Bale',
			'fa'        => 'بله',
			'color'     => '#21B573',
			'group'     => 'persian',
			'shareable' => true,
		),
		'eitaa'     => array(
			'label'     => 'Eitaa',
			'fa'        => 'ایتا',
			'color'     => '#EE7F22',
			'group'     => 'persian',
			'shareable' => true,
		),
		'aparat'    => array(
			'label'     => 'Aparat',
			'fa'        => 'آپارات',
			'color'     => '#ED145B',
			'group'     => 'persian',
			'shareable' => false,
		),
		'rubika'    => array(
			'label'     => 'Rubika',
			'fa'        => 'روبیکا',
			'color'     => '#6B46C1',
			'group'     => 'persian',
			'shareable' => true,
		),
		'soroush'   => array(
			'label'     => 'Soroush+',
			'fa'        => 'سروش‌پلاس',
			'color'     => '#0088CC',
			'group'     => 'persian',
			'shareable' => true,
		),
		'gap'       => array(
			'label'     => 'Gap',
			'fa'        => 'گپ',
			'color'     => '#2D9CDB',
			'group'     => 'persian',
			'shareable' => true,
		),
		'igap'      => array(
			'label'     => 'iGap',
			'fa'        => 'آی‌گپ',
			'color'     => '#7CB342',
			'group'     => 'persian',
			'shareable' => true,
		),
		'virgool'   => array(
			'label'     => 'Virgool',
			'fa'        => 'ویرگول',
			'color'     => '#107ABE',
			'group'     => 'persian',
			'shareable' => false,
		),
		'namasha'   => array(
			'label'     => 'Namasha',
			'fa'        => 'نماشا',
			'color'     => '#E53935',
			'group'     => 'persian',
			'shareable' => false,
		),
		'tamasha'   => array(
			'label'     => 'Tamasha',
			'fa'        => 'تماشا',
			'color'     => '#00ACC1',
			'group'     => 'persian',
			'shareable' => false,
		),
		'castbox'   => array(
			'label'     => 'Castbox',
			'fa'        => 'کست‌باکس',
			'color'     => '#F55B23',
			'group'     => 'persian',
			'shareable' => false,
		),
		'shenoto'   => array(
			'label'     => 'Shenoto',
			'fa'        => 'شنوتو',
			'color'     => '#16A34A',
			'group'     => 'persian',
			'shareable' => false,
		),
	);

	/**
	 * Allow plugins/themes to extend or override social networks.
	 *
	 * @param array $networks Social network catalog.
	 */
	$networks = apply_filters( 'shadcn_social_networks', $networks );
	return $networks;
}

/**
 * Return Persian & Commerce Trust Badges catalog.
 *
 * @return array<string, array{label:string, fa:string, color:string, sub:string}>
 */
function shadcn_get_trust_badges_catalog(): array {
	static $badges = null;
	if ( null !== $badges ) {
		return $badges;
	}

	$badges = array(
		'enamad'    => array(
			'label' => 'eNamad',
			'fa'    => 'اینماد (نماد اعتماد الکترونیکی)',
			'color' => '#1E3A8A',
			'sub'   => 'E-Trust Seal',
		),
		'samandehi' => array(
			'label' => 'Samandehi',
			'fa'    => 'نشان ملی ثبت (ساماندهی)',
			'color' => '#0F766E',
			'sub'   => 'Digital Media Seal',
		),
		'zarinpal'  => array(
			'label' => 'ZarinPal',
			'fa'    => 'زرین‌پال',
			'color' => '#F59E0B',
			'sub'   => 'Verified Payment',
		),
		'torob'     => array(
			'label' => 'Torob',
			'fa'    => 'ترب',
			'color' => '#D73948',
			'sub'   => 'Torob Store',
		),
		'emalls'    => array(
			'label' => 'Emalls',
			'fa'    => 'ایمالز',
			'color' => '#2563EB',
			'sub'   => 'Emalls Shop',
		),
		'digikala'  => array(
			'label' => 'Digikala',
			'fa'    => 'دیجی‌کالا',
			'color' => '#EF394E',
			'sub'   => 'Official Seller',
		),
		'snapppay'  => array(
			'label' => 'Snapp! Pay',
			'fa'    => 'اسنپ‌پی',
			'color' => '#008EFF',
			'sub'   => 'BNPL Credit',
		),
		'shaparak'  => array(
			'label' => 'Shaparak',
			'fa'    => 'شاپرک',
			'color' => '#0284C7',
			'sub'   => 'Banking Network',
		),
		'zibal'     => array(
			'label' => 'Zibal',
			'fa'    => 'زیبال',
			'color' => '#4F46E5',
			'sub'   => 'Payment Gateway',
		),
		'idpay'     => array(
			'label' => 'IDPay',
			'fa'    => 'آیدی‌پی',
			'color' => '#E11D48',
			'sub'   => 'Verified Merchant',
		),
		'ecunion'   => array(
			'label' => 'E-Commerce Union',
			'fa'    => 'اتحادیه کشوری کسب‌وکارهای مجازی',
			'color' => '#047857',
			'sub'   => 'Union Member',
		),
	);

	return apply_filters( 'shadcn_trust_badges_catalog', $badges );
}

/**
 * Helper to detect Persian/RTL locale for default labels.
 *
 * @return bool
 */
function shadcn_social_is_fa_locale(): bool {
	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	return 0 === strpos( (string) $locale, 'fa' );
}

/**
 * Normalize legacy network aliases (e.g. twitter -> x, mail -> email, globe -> website, send -> telegram).
 *
 * @param string $network Network slug.
 * @return string
 */
function shadcn_normalize_social_network( string $network ): string {
	$key = sanitize_key( $network );
	$map = array(
		'twitter' => 'x',
		'mail'    => 'email',
		'globe'   => 'website',
		'send'    => 'telegram',
	);
	return $map[ $key ] ?? $key;
}

/**
 * Render an inline SVG icon for any supported Global or Persian social network.
 * Zero external icon fonts or third-party requests.
 *
 * @param string $network Network slug.
 * @param int    $size    Width & height in pixels.
 * @return string
 */
function shadcn_render_social_svg( string $network, int $size = 18 ): string {
	$key  = shadcn_normalize_social_network( $network );
	$size = max( 12, min( 48, $size ) );

	$paths = array(
		'x'         => '<path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>',
		'telegram'  => '<path fill="currentColor" d="M21.9 4.6c.2-.9-.6-1.6-1.5-1.3L2.7 10.1c-1 .4-.9 1.8.1 2.1l4.6 1.5 1.8 5.6c.2.7 1.1.9 1.6.4l2.6-2.5 4.9 3.6c.8.6 1.9.1 2.1-.8zM9.6 13.7l8.2-5.4-6.4 6.6-.4 3.1-1.4-4.3z"/>',
		'whatsapp'  => '<path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2m5.8 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-2-.1-.5-.2-1.1-.4-1.9-.7-3.3-1.4-5.4-4.7-5.6-4.9-.2-.2-1.3-1.8-1.3-3.4s.8-2.4 1.1-2.7c.3-.3.7-.4.9-.4h.7c.2 0 .5 0 .7.6.3.7.9 2.3 1 2.5.1.2.1.4 0 .6-.1.2-.2.4-.4.6l-.5.6c-.2.2-.4.4-.2.8.2.4 1 1.7 2.2 2.7 1.5 1.3 2.8 1.7 3.2 1.9.4.2.6.1.8-.1l1-1.1c.2-.3.5-.3.8-.2l2.4 1.1c.3.2.5.3.6.4.1.2.1.8-.1 1.4"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>',
		'linkedin'  => '<path fill="currentColor" d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002M7 8.48H3V21h4zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91z"/>',
		'youtube'   => '<path fill="currentColor" d="M22.5 6.9a2.8 2.8 0 0 0-2-2C18.8 4.4 12 4.4 12 4.4s-6.8 0-8.5.5a2.8 2.8 0 0 0-2 2C1 8.6 1 12 1 12s0 3.4.5 5.1a2.8 2.8 0 0 0 2 2c1.7.5 8.5.5 8.5.5s6.8 0 8.5-.5a2.8 2.8 0 0 0 2-2c.5-1.7.5-5.1.5-5.1s0-3.4-.5-5.1M9.8 15.3V8.7l5.8 3.3z"/>',
		'github'    => '<path fill="currentColor" d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.45-1.15-1.11-1.46-1.11-1.46-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02a9.56 9.56 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85v2.75c0 .27.18.58.69.48A10 10 0 0 0 12 2"/>',
		'facebook'  => '<path fill="currentColor" d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.33-.04-1.56-.14-2.86-.14-2.72 0-4.64 1.66-4.64 4.7v2.8H7v4h3V22h4z"/>',
		'tiktok'    => '<path fill="currentColor" d="M16.6 5.8A4.8 4.8 0 0 1 15 2.5h-3v12.8a2.6 2.6 0 1 1-1.8-2.5V9.7a5.7 5.7 0 1 0 4.8 5.6V9a7.7 7.7 0 0 0 4.5 1.4V7.4a4.7 4.7 0 0 1-2.9-1.6"/>',
		'discord'   => '<path fill="currentColor" d="M19.5 5.3a16.5 16.5 0 0 0-4.1-1.3l-.5 1a15 15 0 0 0-5.8 0l-.5-1a16.5 16.5 0 0 0-4.1 1.3C1.9 9.2 1.2 13 1.5 16.7a16.7 16.7 0 0 0 5 2.5l1.1-1.7a10.6 10.6 0 0 1-1.7-.8l.4-.3a11.8 11.8 0 0 0 11.4 0l.4.3c-.5.3-1.1.6-1.7.8l1.1 1.7a16.7 16.7 0 0 0 5-2.5c.4-4.3-.7-8.1-3-11.4M8.7 14.4c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2m6.6 0c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2"/>',
		'pinterest' => '<path fill="currentColor" d="M12 2a10 10 0 0 0-3.64 19.31c-.05-.8-.1-2 .02-2.88l.9-3.82s-.23-.46-.23-1.14c0-1.07.62-1.87 1.39-1.87.66 0 .97.49.97 1.08 0 .66-.42 1.65-.64 2.56-.18.77.38 1.39 1.14 1.39 1.37 0 2.42-1.45 2.42-3.54 0-1.85-1.33-3.14-3.23-3.14-2.2 0-3.49 1.65-3.49 3.35 0 .66.25 1.38.57 1.77.06.08.07.14.05.22l-.21.86c-.03.14-.11.17-.26.1-.98-.46-1.59-1.89-1.59-3.04 0-2.48 1.8-4.75 5.19-4.75 2.72 0 4.84 1.94 4.84 4.54 0 2.71-1.71 4.88-4.08 4.88-.8 0-1.55-.41-1.8-.9l-.49 1.87c-.18.69-.66 1.55-.98 2.08A10 10 0 1 0 12 2"/>',
		'reddit'    => '<circle cx="12" cy="13.5" r="7" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="9.5" cy="13" r="1.2" fill="currentColor"/><circle cx="14.5" cy="13" r="1.2" fill="currentColor"/><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M9.5 16.3c1.3 1 3.7 1 5 0M12 6.5l1.5-3.5 3.5.8"/><circle cx="18.2" cy="4.2" r="1.3" fill="currentColor"/>',
		'threads'   => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M16.5 11.5c0-3.2-2-5.2-4.6-5.2-2.7 0-4.9 2.2-4.9 5.7s2.2 5.7 5.2 5.7c2.4 0 4.2-1.2 4.8-3.2M16.5 11.5c0 2.5-1.1 3.8-2.7 3.8-1.3 0-2.1-.8-2.1-2.1 0-1.5 1.1-2.5 2.7-2.5 1 0 1.7.3 2.1.8"/>',
		'mastodon'  => '<path fill="currentColor" d="M21 11.3c0-5-3.3-6.5-3.3-6.5C16.1 4 13.2 3.7 12 3.7h-.1c-1.2 0-4.1.3-5.7 1.1 0 0-3.3 1.5-3.3 6.5 0 5.3.7 9 6 9.8 2.2.3 4.1.4 5.6.3v-2.1c-1.7.3-3.7.3-5.3-.2-2-.6-2.2-2.6-2.2-3.2 1.4.4 3 .6 4.7.5 3.6 0 9.3-.3 9.3-5.1m-3.6 2.2h-2.1V9.7c0-1.1-.5-1.7-1.4-1.7-1 0-1.5.7-1.5 2v2.2h-2.1V10c0-1.3-.5-2-1.5-2-.9 0-1.4.6-1.4 1.7v3.8H5.3V9.6c0-2.2 1.2-3.5 3.2-3.5 1.3 0 2.3.5 2.9 1.5l.6 1 .6-1c.6-1 1.6-1.5 2.9-1.5 2 0 3.2 1.3 3.2 3.5z"/>',
		'rss'       => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1.6" fill="currentColor"/>',
		'website'   => '<circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.6" d="M2.5 12h19M12 2.5a14 14 0 0 1 0 19 14 14 0 0 1 0-19"/>',
		'email'     => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m3.5 6 8.5 6.5L20.5 6"/>',
		'phone'     => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 16.5v2.8a1.8 1.8 0 0 1-2 1.8 17.5 17.5 0 0 1-7.6-2.7 17.2 17.2 0 0 1-5.3-5.3A17.5 17.5 0 0 1 3.4 5.5a1.8 1.8 0 0 1 1.8-2h2.8a1.8 1.8 0 0 1 1.8 1.5c.1.9.3 1.7.7 2.5a1.8 1.8 0 0 1-.4 1.9l-1.2 1.2a14.2 14.2 0 0 0 5.3 5.3l1.2-1.2a1.8 1.8 0 0 1 1.9-.4c.8.3 1.6.5 2.5.7a1.8 1.8 0 0 1 1.2 1.5"/>',

		// Persian network custom crisp inline SVGs.
		'bale'      => '<path fill="currentColor" d="M12 2.5c-5.2 0-9.5 4-9.5 9 0 2.3.9 4.4 2.4 6l-.9 3.7 3.8-1.1c1.3.6 2.7.9 4.2.9 5.2 0 9.5-4 9.5-9.5S17.2 2.5 12 2.5m4.2 7.2-4.8 5.2a1.1 1.1 0 0 1-1.6 0l-2.3-2.4a1.1 1.1 0 1 1 1.6-1.5l1.5 1.6 4-4.4a1.1 1.1 0 1 1 1.6 1.5"/>',
		'eitaa'     => '<path fill="currentColor" d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.6 21.4l4.8-1.2A9.5 9.5 0 1 0 12 2.5m4.6 7.4c-.3 1.5-2.7 5.5-5.7 5.5-1.9 0-3.2-1.3-3.2-3.2 0-2.5 2.1-4.8 4.8-4.8 2.4 0 4.5 1 4.1 2.5m-4.2-.8c-1.4 0-2.5 1.3-2.5 2.7 0 .9.5 1.5 1.3 1.5 1.5 0 3.1-2 3.3-3.2.1-.6-.8-1-2.1-1"/>',
		'aparat'    => '<circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="9.2" cy="8.8" r="2.1" fill="currentColor"/><circle cx="15.2" cy="9.2" r="2.1" fill="currentColor"/><circle cx="8.8" cy="14.8" r="2.1" fill="currentColor"/><circle cx="14.8" cy="15.2" r="2.1" fill="currentColor"/><circle cx="12" cy="12" r="1.2" fill="currentColor"/>',
		'rubika'    => '<path fill="currentColor" d="M12 2.5 3.5 7.4v9.2L12 21.5l8.5-4.9V7.4zm0 2.6 5.9 3.4-5.9 3.4-5.9-3.4zm-6.3 5.2 5.4 3.1v6l-5.4-3.1zm12.6 0v6l-5.4 3.1v-6z"/>',
		'soroush'   => '<path fill="currentColor" d="M12 2.5c-5.3 0-9.5 4-9.5 9 0 2.5 1 4.7 2.7 6.3L4.4 21.5l4-1.2c1.1.4 2.3.7 3.6.7 5.3 0 9.5-4 9.5-9.5S17.3 2.5 12 2.5m-1.2 13.7-2.6-2.7 1.4-1.4 1.3 1.3 3.9-4 1.4 1.4z"/>',
		'gap'       => '<path fill="currentColor" d="M12 3C6.8 3 2.5 6.8 2.5 11.5c0 2.4 1.1 4.5 2.9 6.1L4.5 21l3.9-1.2c1.1.4 2.3.7 3.6.7 5.2 0 9.5-3.8 9.5-8.5S17.2 3 12 3m-3.2 9.8a1.4 1.4 0 1 1 0-2.8 1.4 1.4 0 0 1 0 2.8m3.2 0a1.4 1.4 0 1 1 0-2.8 1.4 1.4 0 0 1 0 2.8m3.2 0a1.4 1.4 0 1 1 0-2.8 1.4 1.4 0 0 1 0 2.8"/>',
		'igap'      => '<path fill="currentColor" d="M12 2.5A9.5 9.5 0 0 0 4.5 17.8L3 21.5l4-1.1A9.5 9.5 0 1 0 12 2.5m-1.4 13.3V10h2.4v5.8zm1.2-7a1.4 1.4 0 1 1 0-2.8 1.4 1.4 0 0 1 0 2.8"/>',
		'virgool'   => '<path fill="currentColor" d="M12 2.5a9.5 9.5 0 1 0 9.5 9.5A9.5 9.5 0 0 0 12 2.5m-.4 14.3-4-8.8h2.5l2 4.9 2-4.9h2.4l-4 8.8z"/>',
		'namasha'   => '<rect x="2.5" y="4.5" width="19" height="15" rx="3.5" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="currentColor" d="M10 8.5v7l6-3.5z"/>',
		'tamasha'   => '<circle cx="12" cy="12" r="9.2" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="currentColor" d="M9.8 8.3v7.4l6.2-3.7z"/>',
		'castbox'   => '<rect x="3" y="3" width="18" height="18" rx="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="currentColor" d="M7.5 10.5h1.8v3H7.5zm2.7-2.5H12v8h-1.8zm2.7 1.5h1.8v5h-1.8zm2.7 1.5h1.8v2h-1.8z"/>',
		'shenoto'   => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M4.5 14v-2a7.5 7.5 0 0 1 15 0v2"/><rect x="3.5" y="13.5" width="3.5" height="6" rx="1.5" fill="currentColor"/><rect x="17" y="13.5" width="3.5" height="6" rx="1.5" fill="currentColor"/>',
	);

	$inner = $paths[ $key ] ?? $paths['website'];

	return sprintf(
		'<svg class="shadcn-soc-svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		$inner
	);
}

/**
 * Render an inline SVG emblem for a Persian/Commerce trust badge (zero-request fallback
 * when an official verification seal image URL is not configured).
 *
 * @param string $badge Badge slug.
 * @param int    $size  Pixel size.
 * @return string
 */
function shadcn_render_trust_badge_svg( string $badge, int $size = 36 ): string {
	$key  = sanitize_key( $badge );
	$size = max( 20, min( 96, $size ) );

	$catalog = shadcn_get_trust_badges_catalog();
	$color   = $catalog[ $key ]['color'] ?? '#2563EB';

	$emblems = array(
		'enamad'    => '<path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2" d="M12 2.5 4.5 6v5.8c0 4.8 3.2 8.9 7.5 9.9 4.3-1 7.5-5.1 7.5-9.9V6z"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m8.8 12.2 2.2 2.2 4.5-4.8"/>',
		'samandehi' => '<circle cx="12" cy="12" r="9.2" fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="1.9"/><path fill="' . esc_attr( $color ) . '" d="M12 6.5 13.7 10l3.8.5-2.8 2.6.7 3.8L12 15.1l-3.4 1.8.7-3.8-2.8-2.6 3.8-.5z"/>',
		'zarinpal'  => '<rect x="3" y="3" width="18" height="18" rx="4.5" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" d="M8 8.5h8l-8 7h8"/>',
		'torob'     => '<circle cx="12" cy="13" r="7.2" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.9"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="1.9" stroke-linecap="round" d="M12 5.8V3m0 2.8c-1.8-2.2-4-2.2-4.6-1.5M12 5.8c1.8-2.2 4-2.2 4.6-1.5"/>',
		'emalls'    => '<rect x="3.5" y="5" width="17" height="14" rx="3" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="1.9" stroke-linecap="round" d="M7.5 10h9M7.5 14h6"/>',
		'digikala'  => '<rect x="3" y="4.5" width="18" height="15" rx="4" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2.1" stroke-linecap="round" d="M7.5 11.5c1.5 2.5 7.5 2.5 9 0"/>',
		'snapppay'  => '<rect x="3" y="5.5" width="18" height="13" rx="3" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="1.8" stroke-linecap="round" d="M3.5 10h17M7.5 14.5h4"/>',
		'shaparak'  => '<path fill="' . esc_attr( $color ) . '" fill-opacity="0.16" stroke="' . esc_attr( $color ) . '" stroke-width="1.8" d="M12 12C9 6.5 4 7 4 11c0 3.2 3.5 4 8 1zm0 0c3-5.5 8-5 8-1 0 3.2-3.5 4-8 1zm0 0c-2.5 4.5-6 4.5-6 1.5m6-1.5c2.5 4.5 6 4.5 6 1.5"/>',
		'zibal'     => '<polygon points="12,3 20.5,8 20.5,16 12,21 3.5,16 3.5,8" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2" stroke-linecap="round" d="M8.5 9.5h7l-7 5h7"/>',
		'idpay'     => '<rect x="3.5" y="3.5" width="17" height="17" rx="4" fill="' . esc_attr( $color ) . '" fill-opacity="0.14" stroke="' . esc_attr( $color ) . '" stroke-width="1.8"/><path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2" stroke-linecap="round" d="M9 8v8m3-8h2.2a2.8 2.8 0 0 1 0 5.6H12V8z"/>',
		'ecunion'   => '<path fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="1.8" stroke-linejoin="round" d="M3.5 9.5 12 4l8.5 5.5v1.5h-17zM5.5 11v7M9.8 11v7M14.2 11v7M18.5 11v7M3.5 18.5h17"/>',
	);

	$inner = $emblems[ $key ] ?? $emblems['enamad'];

	return sprintf(
		'<svg class="shadcn-tbadge-svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		$inner
	);
}

/**
 * Render the 4-color Google "G" inline SVG icon (zero external requests).
 *
 * @param int $size Pixel size.
 * @return string
 */
function shadcn_render_google_g_svg( int $size = 18 ): string {
	$size = max( 12, min( 40, $size ) );
	return sprintf(
		'<svg class="shadcn-gp-svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
		. '<path fill="#4285F4" d="M21.8 12.2c0-.7-.1-1.4-.2-2H12v3.9h5.5c-.2 1.2-1 2.3-2 3v2.5h3.2c1.9-1.8 3.1-4.4 3.1-7.4z"/>'
		. '<path fill="#34A853" d="M12 22c2.8 0 5.1-.9 6.8-2.5l-3.2-2.5c-.9.6-2.1 1-3.6 1-2.8 0-5.1-1.9-5.9-4.4H2.8v2.6C4.5 19.7 8 22 12 22z"/>'
		. '<path fill="#FBBC05" d="M6.1 13.6c-.2-.6-.3-1.1-.3-1.6s.1-1 .3-1.6V7.8H2.8C2.3 9.1 2 10.5 2 12s.3 2.9.8 4.2z"/>'
		. '<path fill="#EA4335" d="M12 6c1.5 0 2.9.5 3.9 1.5l2.9-2.9C17.1 3 14.8 2 12 2 8 2 4.5 4.3 2.8 7.8l3.3 2.6C6.9 7.9 9.2 6 12 6z"/>'
		. '</svg>',
		$size
	);
}

/**
 * Retrieve saved unified Customizer settings (stored in `shadcn_social_badges` option).
 *
 * @return array<string, mixed>
 */
function shadcn_get_social_badges_settings(): array {
	$defaults = array(
		'social_profiles'             => array(),
		'social_variant'              => 'outline',
		'social_size'                 => 18,
		'social_show_labels'          => false,
		'social_show_in_footer'       => false,
		'trust_badges'                => array(),
		'trust_layout'                => 'cards',
		'trust_grayscale'             => false,
		'trust_show_in_footer'        => false,
		'google_preferred_enabled'    => false,
		'google_preferred_url'        => '',
		'google_preferred_label'      => '',
		'google_preferred_style'      => 'outline',
		'google_preferred_after_post' => false,
		'google_preferred_in_footer'  => false,
		'share_after_post'            => false,
		'share_networks'              => 'x,whatsapp,linkedin,facebook,bale,eitaa,email',
		'share_label'                 => '',
		'share_show_labels'           => false,
	);

	$saved = get_option( 'shadcn_social_badges', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Enqueue lazy, zero-blocking inline CSS strictly ONCE per request — only when a social/badge
 * component actually renders on the page.
 */
function shadcn_social_badges_enqueue_style(): void {
	static $queued = false;
	if ( $queued ) {
		return;
	}
	$queued = true;

	$print_css = static function (): void {
		static $printed = false;
		if ( $printed ) {
			return;
		}
		$printed = true;
		echo '<style id="shadcn-social-badges-css">'
			. '.shadcn-slinks,.shadcn-sshare,.shadcn-tbadges{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;margin:0;padding:0;list-style:none}'
			. '.shadcn-slinks--center,.shadcn-sshare--center,.shadcn-tbadges--center{justify-content:center}'
			. '.shadcn-slinks--end,.shadcn-sshare--end,.shadcn-tbadges--end{justify-content:flex-end}'
			. '.shadcn-soc-btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:2.25rem;min-width:2.25rem;padding-block:.4rem;padding-inline:.65rem;border-radius:var(--radius,.5rem);border:1px solid var(--border,rgba(15,23,42,.15));background:var(--background,transparent);color:var(--foreground,inherit);text-decoration:none;font-size:.875rem;font-weight:500;line-height:1;transition:background-color .15s ease,border-color .15s ease,color .15s ease,transform .15s ease;cursor:pointer}'
			. '.shadcn-soc-btn:hover,.shadcn-soc-btn:focus-visible{background:var(--accent,rgba(15,23,42,.06));transform:translateY(-1px)}'
			. '.shadcn-slinks--solid .shadcn-soc-btn,.shadcn-sshare--solid .shadcn-soc-btn{background:var(--primary,#0f172a);color:var(--primary-foreground,#fff);border-color:transparent}'
			. '.shadcn-slinks--ghost .shadcn-soc-btn,.shadcn-sshare--ghost .shadcn-soc-btn{border-color:transparent;background:transparent}'
			. '.shadcn-slinks--pill .shadcn-soc-btn,.shadcn-sshare--pill .shadcn-soc-btn{border-radius:9999px}'
			. '.shadcn-slinks--brand .shadcn-soc-btn,.shadcn-sshare--brand .shadcn-soc-btn{background:var(--shadcn-brand,#0f172a);color:#fff;border-color:transparent}'
			. '.shadcn-slinks--brand .shadcn-soc-btn:hover,.shadcn-sshare--brand .shadcn-soc-btn:hover{filter:brightness(1.08)}'
			. '.shadcn-soc-svg,.shadcn-gp-svg{display:block;flex-shrink:0}'
			. '.shadcn-sshare__label{font-size:.875rem;font-weight:600;margin-inline-end:.25rem}'
			. '.shadcn-gp-btn{display:inline-flex;align-items:center;gap:.5rem;padding-block:.48rem;padding-inline:.85rem;border-radius:var(--radius,.5rem);border:1px solid var(--border,rgba(15,23,42,.18));background:var(--card,#fff);color:var(--foreground,#0f172a);text-decoration:none;font-size:.875rem;font-weight:600;line-height:1.2;transition:background-color .15s ease,box-shadow .15s ease,transform .15s ease}'
			. '.shadcn-gp-btn:hover,.shadcn-gp-btn:focus-visible{box-shadow:0 2px 8px rgba(15,23,42,.08);transform:translateY(-1px)}'
			. '.shadcn-gp-btn--solid{background:#1a73e8;color:#fff;border-color:#1a73e8}'
			. '.shadcn-gp-btn--solid:hover{background:#1557b0;color:#fff}'
			. '.shadcn-gp-btn--subtle{background:var(--muted,rgba(15,23,42,.05));border-color:transparent}'
			. '.shadcn-tbadges{gap:.75rem}'
			. '.shadcn-tbadge{display:inline-flex;flex-direction:column;align-items:center;justify-content:center;gap:.35rem;padding-block:.65rem;padding-inline:.85rem;border-radius:var(--radius,.625rem);border:1px solid var(--border,rgba(15,23,42,.14));background:var(--card,transparent);color:var(--foreground,inherit);text-decoration:none;min-width:5.5rem;text-align:center;transition:border-color .15s ease,box-shadow .15s ease,filter .2s ease,transform .15s ease}'
			. '.shadcn-tbadge:hover,.shadcn-tbadge:focus-visible{border-color:var(--ring,#94a3b8);box-shadow:0 2px 10px rgba(15,23,42,.06);transform:translateY(-1px)}'
			. '.shadcn-tbadges--compact .shadcn-tbadge{flex-direction:row;min-width:auto;padding-block:.4rem;padding-inline:.7rem;gap:.45rem}'
			. '.shadcn-tbadges--inline .shadcn-tbadge{flex-direction:row;min-width:auto;border:0;background:transparent;padding-block:.25rem;padding-inline:.4rem}'
			. '.shadcn-tbadges--grayscale .shadcn-tbadge{filter:grayscale(100%);opacity:.82}'
			. '.shadcn-tbadges--grayscale .shadcn-tbadge:hover,.shadcn-tbadges--grayscale .shadcn-tbadge:focus-visible{filter:none;opacity:1}'
			. '.shadcn-tbadge__img{display:block;width:auto;max-height:48px;object-fit:contain}'
			. '.shadcn-tbadges--compact .shadcn-tbadge__img,.shadcn-tbadges--inline .shadcn-tbadge__img{max-height:26px}'
			. '.shadcn-tbadge__name{font-size:.8rem;font-weight:600;line-height:1.25}'
			. '.shadcn-tbadge__sub{font-size:.7rem;opacity:.7;line-height:1.2}'
			. '.shadcn-auto-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-block:1.5rem;padding-block:1rem;border-block-start:1px solid var(--border,rgba(15,23,42,.12))}'
			. '.shadcn-footer-strip{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:1rem;padding-block:1rem;padding-inline:1.25rem;border-block-start:1px solid var(--border,rgba(15,23,42,.12))}'
			. '</style>';
	};

	if ( did_action( 'wp_head' ) && ! did_action( 'wp_footer' ) ) {
		add_action( 'wp_footer', $print_css, 5 );
	} else {
		add_action( 'wp_head', $print_css, 25 );
		add_action( 'wp_footer', $print_css, 5 );
	}
}

/**
 * Resolve a share URL for a network and post URL/title.
 *
 * @param string $network Network slug.
 * @param string $url     Page URL.
 * @param string $title   Page title.
 * @return string
 */
function shadcn_build_social_share_url( string $network, string $url, string $title ): string {
	$key = shadcn_normalize_social_network( $network );

	$built = '';
	if ( 'x' === $key ) {
		$built = 'https://twitter.com/intent/tweet?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title );
	} elseif ( 'linkedin' === $key ) {
		$built = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url );
	} elseif ( 'facebook' === $key ) {
		$built = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url );
	} elseif ( 'whatsapp' === $key ) {
		$built = 'https://wa.me/?text=' . rawurlencode( trim( $title . ' ' . $url ) );
	} elseif ( 'email' === $key ) {
		$built = 'mailto:?subject=' . rawurlencode( $title ) . '&body=' . rawurlencode( $url );
	}

	/**
	 * Filter resolved share URL per network (allows registering custom regional share endpoints
	 * such as Telegram, Bale, Eitaa, Rubika, Soroush+, Gap, iGap, Reddit).
	 *
	 * @param string $built Resolved share URL.
	 * @param string $key   Normalized network slug.
	 * @param string $url   Target page URL.
	 * @param string $title Target page title.
	 */
	$built = (string) apply_filters( 'shadcn_social_share_url', $built, $key, $url, $title );

	if ( '' === $built ) {
		$settings = shadcn_get_social_badges_settings();
		$built    = trim( (string) ( $settings['social_profiles'][ $key ] ?? '' ) );
	}

	return $built;
}

/**
 * Render Google "Add to Preferred Sources" button.
 *
 * @param array<string, mixed> $args Optional overrides (url, label, style, size).
 * @return string
 */
function shadcn_render_google_preferred_button( array $args = array() ): string {
	$settings = shadcn_get_social_badges_settings();
	$url      = (string) ( $args['url'] ?? $settings['google_preferred_url'] ?? '' );
	$url      = (string) apply_filters( 'shadcn_google_preferred_url', $url );

	if ( '' === $url ) {
		$url = get_bloginfo( 'rss2_url' );
	}

	$default_label = shadcn_social_is_fa_locale()
		? 'افزودن به منابع برگزیده گوگل'
		: __( 'Add to Google Preferred Sources', 'shadcn-blocks' );

	$label = trim( (string) ( $args['label'] ?? $settings['google_preferred_label'] ?? '' ) );
	if ( '' === $label ) {
		$label = $default_label;
	}

	$style = in_array( $args['style'] ?? $settings['google_preferred_style'] ?? 'outline', array( 'outline', 'solid', 'subtle' ), true )
		? (string) ( $args['style'] ?? $settings['google_preferred_style'] )
		: 'outline';
	$size  = (int) ( $args['size'] ?? 18 );

	shadcn_social_badges_enqueue_style();

	return sprintf(
		'<a class="shadcn-gp-btn shadcn-gp-btn--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" aria-label="%3$s">%4$s<span>%5$s</span></a>',
		esc_attr( $style ),
		esc_url( $url ),
		esc_attr( $label ),
		shadcn_render_google_g_svg( $size ),
		esc_html( $label )
	);
}

/**
 * Render social profile links list.
 *
 * @param array<string, mixed> $args Configuration arguments.
 * @return string
 */
function shadcn_render_social_links( array $args = array() ): string {
	$settings = shadcn_get_social_badges_settings();
	$catalog  = shadcn_get_social_networks();
	$is_fa    = shadcn_social_is_fa_locale();

	$use_customizer = ! empty( $args['use_customizer'] );
	$links          = is_array( $args['links'] ?? null ) ? $args['links'] : array();

	if ( $use_customizer || empty( $links ) ) {
		$links    = array();
		$profiles = is_array( $settings['social_profiles'] ?? null ) ? $settings['social_profiles'] : array();
		foreach ( $profiles as $net => $url ) {
			$url = trim( (string) $url );
			if ( '' === $url ) {
				continue;
			}
			$key     = shadcn_normalize_social_network( (string) $net );
			$meta    = $catalog[ $key ] ?? array( 'label' => ucfirst( $key ), 'fa' => ucfirst( $key ) );
			$links[] = array(
				'network' => $key,
				'label'   => $is_fa ? ( $meta['fa'] ?? $meta['label'] ) : $meta['label'],
				'url'     => $url,
			);
		}
	}

	$show_gp = ! empty( $args['show_google_preferred'] );
	if ( empty( $links ) && ! $show_gp ) {
		return '';
	}

	$variant     = in_array( $args['variant'] ?? $settings['social_variant'], array( 'outline', 'solid', 'ghost', 'pill', 'brand' ), true )
		? (string) ( $args['variant'] ?? $settings['social_variant'] )
		: 'outline';
	$align       = in_array( $args['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $args['align'] : 'start';
	$show_labels = isset( $args['show_labels'] ) ? (bool) $args['show_labels'] : (bool) $settings['social_show_labels'];
	$size        = max( 14, min( 32, (int) ( $args['icon_size'] ?? $settings['social_size'] ?? 18 ) ) );

	shadcn_social_badges_enqueue_style();

	$out = '<ul class="shadcn-slinks shadcn-slinks--' . esc_attr( $variant ) . ' shadcn-slinks--' . esc_attr( $align ) . '" aria-label="' . esc_attr__( 'Social profile links', 'shadcn-blocks' ) . '">';
	foreach ( $links as $item ) {
		$key = shadcn_normalize_social_network( (string) ( $item['network'] ?? 'website' ) );
		$url = trim( (string) ( $item['url'] ?? '' ) );
		if ( '' === $url ) {
			continue;
		}
		$meta  = $catalog[ $key ] ?? array( 'label' => ucfirst( $key ), 'fa' => ucfirst( $key ), 'color' => '#0f172a' );
		$label = trim( (string) ( $item['label'] ?? '' ) );
		if ( '' === $label ) {
			$label = $is_fa ? ( $meta['fa'] ?? $meta['label'] ) : $meta['label'];
		}
		$is_ext = 0 === strpos( $url, 'http' );
		$style  = 'brand' === $variant ? ' style="--shadcn-brand:' . esc_attr( (string) ( $meta['color'] ?? '#0f172a' ) ) . '"' : '';

		$out .= '<li><a class="shadcn-soc-btn"' . $style . ' href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '"' . ( $is_ext ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>';
		$out .= shadcn_render_social_svg( $key, $size );
		if ( $show_labels ) {
			$out .= '<span>' . esc_html( $label ) . '</span>';
		}
		$out .= '</a></li>';
	}

	if ( $show_gp ) {
		$out .= '<li>' . shadcn_render_google_preferred_button(
			array(
				'url'   => $args['google_preferred_url'] ?? null,
				'label' => $args['google_preferred_label'] ?? null,
				'size'  => $size,
			)
		) . '</li>';
	}

	$out .= '</ul>';
	return $out;
}

/**
 * Render social share bar with inline SVG icons (Global + Persian networks) and optional Google Preferred Sources.
 *
 * @param array<string, mixed> $args Configuration arguments.
 * @return string
 */
function shadcn_render_social_share( array $args = array() ): string {
	$settings = shadcn_get_social_badges_settings();
	$catalog  = shadcn_get_social_networks();
	$is_fa    = shadcn_social_is_fa_locale();

	$url   = (string) ( $args['url'] ?? ( get_permalink() ?: home_url( '/' ) ) );
	$title = (string) ( $args['title'] ?? ( get_the_title() ?: get_bloginfo( 'name' ) ) );

	$raw_networks = $args['networks'] ?? $settings['share_networks'];
	if ( is_string( $raw_networks ) ) {
		$network_list = array_filter( array_map( 'trim', explode( ',', $raw_networks ) ) );
	} elseif ( is_array( $raw_networks ) ) {
		$network_list = $raw_networks;
	} else {
		$network_list = array( 'x', 'whatsapp', 'linkedin', 'facebook', 'email' );
	}

	$variant     = in_array( $args['variant'] ?? 'outline', array( 'outline', 'solid', 'ghost', 'pill', 'brand' ), true ) ? (string) $args['variant'] : 'outline';
	$align       = in_array( $args['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $args['align'] : 'start';
	$show_labels = isset( $args['show_labels'] ) ? (bool) $args['show_labels'] : (bool) $settings['share_show_labels'];
	$size        = max( 14, min( 28, (int) ( $args['icon_size'] ?? 16 ) ) );
	$label       = isset( $args['label'] ) ? (string) $args['label'] : (string) $settings['share_label'];
	$show_gp     = ! empty( $args['show_google_preferred'] );

	shadcn_social_badges_enqueue_style();

	$out = '<div class="shadcn-sshare shadcn-sshare--' . esc_attr( $variant ) . ' shadcn-sshare--' . esc_attr( $align ) . '">';
	if ( '' !== trim( $label ) ) {
		$out .= '<span class="shadcn-sshare__label">' . esc_html( $label ) . '</span>';
	}

	foreach ( $network_list as $net ) {
		$key  = shadcn_normalize_social_network( (string) $net );
		$href = shadcn_build_social_share_url( $key, $url, $title );
		if ( '' === $href ) {
			continue;
		}
		$meta     = $catalog[ $key ] ?? array( 'label' => ucfirst( $key ), 'fa' => ucfirst( $key ), 'color' => '#0f172a' );
		$net_name = $is_fa ? ( $meta['fa'] ?? $meta['label'] ) : $meta['label'];
		$style    = 'brand' === $variant ? ' style="--shadcn-brand:' . esc_attr( (string) ( $meta['color'] ?? '#0f172a' ) ) . '"' : '';
		$is_ext   = 0 === strpos( $href, 'http' );

		$out .= '<a class="shadcn-soc-btn"' . $style . ' href="' . esc_url( $href ) . '" aria-label="' . esc_attr( $net_name ) . '"' . ( $is_ext ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>';
		$out .= shadcn_render_social_svg( $key, $size );
		if ( $show_labels ) {
			$out .= '<span>' . esc_html( $net_name ) . '</span>';
		}
		$out .= '</a>';
	}

	if ( $show_gp ) {
		$out .= shadcn_render_google_preferred_button(
			array(
				'url'   => $args['google_preferred_url'] ?? null,
				'label' => $args['google_preferred_label'] ?? null,
				'size'  => $size,
			)
		);
	}

	$out .= '</div>';
	return $out;
}

/**
 * Render Persian & Commerce Trust Badges (lazy-loaded official seal images with inline SVG fallbacks)
 * plus optional Google Preferred Sources button.
 *
 * @param array<string, mixed> $args Configuration arguments.
 * @return string
 */
function shadcn_render_trust_badges( array $args = array() ): string {
	$settings = shadcn_get_social_badges_settings();
	$catalog  = shadcn_get_trust_badges_catalog();
	$is_fa    = shadcn_social_is_fa_locale();

	$use_customizer = ! empty( $args['use_customizer'] );
	$items          = is_array( $args['badges'] ?? null ) ? $args['badges'] : array();

	if ( $use_customizer || empty( $items ) ) {
		$items = array();
		$saved = is_array( $settings['trust_badges'] ?? null ) ? $settings['trust_badges'] : array();
		foreach ( $catalog as $slug => $meta ) {
			$entry = is_array( $saved[ $slug ] ?? null ) ? $saved[ $slug ] : array();
			$url   = trim( (string) ( $entry['url'] ?? '' ) );
			$image = trim( (string) ( $entry['image'] ?? '' ) );
			if ( '' === $url && '' === $image ) {
				continue;
			}
			$items[] = array(
				'type'  => $slug,
				'label' => $is_fa ? $meta['fa'] : $meta['label'],
				'url'   => $url,
				'image' => $image,
			);
		}
	}

	$show_gp = ! empty( $args['show_google_preferred'] );
	if ( empty( $items ) && ! $show_gp ) {
		return '';
	}

	$layout    = in_array( $args['layout'] ?? $settings['trust_layout'], array( 'cards', 'compact', 'inline' ), true )
		? (string) ( $args['layout'] ?? $settings['trust_layout'] )
		: 'cards';
	$align     = in_array( $args['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $args['align'] : 'start';
	$grayscale = isset( $args['grayscale'] ) ? (bool) $args['grayscale'] : (bool) $settings['trust_grayscale'];
	$show_sub  = isset( $args['show_sub'] ) ? (bool) $args['show_sub'] : ( 'cards' === $layout );

	shadcn_social_badges_enqueue_style();

	$classes = 'shadcn-tbadges shadcn-tbadges--' . $layout . ' shadcn-tbadges--' . $align . ( $grayscale ? ' shadcn-tbadges--grayscale' : '' );
	$out     = '<div class="' . esc_attr( $classes ) . '" role="list" aria-label="' . esc_attr__( 'Trust & verification badges', 'shadcn-blocks' ) . '">';

	foreach ( $items as $item ) {
		$slug  = sanitize_key( (string) ( $item['type'] ?? 'enamad' ) );
		$meta  = $catalog[ $slug ] ?? array( 'label' => ucfirst( $slug ), 'fa' => ucfirst( $slug ), 'sub' => '' );
		$label = trim( (string) ( $item['label'] ?? '' ) );
		if ( '' === $label ) {
			$label = $is_fa ? $meta['fa'] : $meta['label'];
		}
		$url   = trim( (string) ( $item['url'] ?? '' ) );
		$image = trim( (string) ( $item['image'] ?? '' ) );

		$tag       = '' !== $url ? 'a' : 'div';
		$link_attr = '' !== $url
			? ' href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer nofollow"'
			: '';

		$out .= '<' . $tag . ' class="shadcn-tbadge" role="listitem"' . $link_attr . ' aria-label="' . esc_attr( $label ) . '">';
		if ( '' !== $image ) {
			$out .= sprintf(
				'<img class="shadcn-tbadge__img" src="%1$s" alt="%2$s" width="48" height="48" loading="lazy" decoding="async" fetchpriority="low" referrerpolicy="origin" />',
				esc_url( $image ),
				esc_attr( $label )
			);
		} else {
			$out .= shadcn_render_trust_badge_svg( $slug, 'cards' === $layout ? 36 : 24 );
		}
		$out .= '<span class="shadcn-tbadge__name">' . esc_html( $label ) . '</span>';
		if ( $show_sub && '' !== (string) ( $meta['sub'] ?? '' ) ) {
			$out .= '<span class="shadcn-tbadge__sub">' . esc_html( (string) $meta['sub'] ) . '</span>';
		}
		$out .= '</' . $tag . '>';
	}

	if ( $show_gp ) {
		$out .= '<div role="listitem">' . shadcn_render_google_preferred_button(
			array(
				'url'   => $args['google_preferred_url'] ?? null,
				'label' => $args['google_preferred_label'] ?? null,
			)
		) . '</div>';
	}

	$out .= '</div>';
	return $out;
}

/**
 * Register Shortcodes (loaded strictly once across theme + plugin).
 */
add_shortcode(
	'shadcn_social_links',
	static function ( $atts ): string {
		$atts = shortcode_atts(
			array(
				'variant'               => '',
				'align'                 => 'start',
				'show_labels'           => '',
				'size'                  => '',
				'show_google_preferred' => 'false',
			),
			is_array( $atts ) ? $atts : array(),
			'shadcn_social_links'
		);
		$args = array(
			'use_customizer'        => true,
			'align'                 => $atts['align'],
			'show_google_preferred' => filter_var( $atts['show_google_preferred'], FILTER_VALIDATE_BOOLEAN ),
		);
		if ( '' !== $atts['variant'] ) {
			$args['variant'] = $atts['variant'];
		}
		if ( '' !== $atts['show_labels'] ) {
			$args['show_labels'] = filter_var( $atts['show_labels'], FILTER_VALIDATE_BOOLEAN );
		}
		if ( '' !== $atts['size'] ) {
			$args['icon_size'] = (int) $atts['size'];
		}
		return shadcn_render_social_links( $args );
	}
);

add_shortcode(
	'shadcn_social_share',
	static function ( $atts ): string {
		$atts = shortcode_atts(
			array(
				'networks'              => '',
				'label'                 => '',
				'variant'               => 'outline',
				'align'                 => 'start',
				'show_labels'           => 'false',
				'show_google_preferred' => 'false',
			),
			is_array( $atts ) ? $atts : array(),
			'shadcn_social_share'
		);
		$args = array(
			'variant'               => $atts['variant'],
			'align'                 => $atts['align'],
			'show_labels'           => filter_var( $atts['show_labels'], FILTER_VALIDATE_BOOLEAN ),
			'show_google_preferred' => filter_var( $atts['show_google_preferred'], FILTER_VALIDATE_BOOLEAN ),
		);
		if ( '' !== $atts['networks'] ) {
			$args['networks'] = $atts['networks'];
		}
		if ( '' !== $atts['label'] ) {
			$args['label'] = $atts['label'];
		}
		return shadcn_render_social_share( $args );
	}
);

add_shortcode(
	'shadcn_trust_badges',
	static function ( $atts ): string {
		$atts = shortcode_atts(
			array(
				'layout'                => '',
				'align'                 => 'start',
				'grayscale'             => '',
				'show_google_preferred' => 'false',
			),
			is_array( $atts ) ? $atts : array(),
			'shadcn_trust_badges'
		);
		$args = array(
			'use_customizer'        => true,
			'align'                 => $atts['align'],
			'show_google_preferred' => filter_var( $atts['show_google_preferred'], FILTER_VALIDATE_BOOLEAN ),
		);
		if ( '' !== $atts['layout'] ) {
			$args['layout'] = $atts['layout'];
		}
		if ( '' !== $atts['grayscale'] ) {
			$args['grayscale'] = filter_var( $atts['grayscale'], FILTER_VALIDATE_BOOLEAN );
		}
		return shadcn_render_trust_badges( $args );
	}
);

add_shortcode(
	'shadcn_google_preferred',
	static function ( $atts ): string {
		$atts = shortcode_atts(
			array(
				'url'   => '',
				'label' => '',
				'style' => '',
			),
			is_array( $atts ) ? $atts : array(),
			'shadcn_google_preferred'
		);
		$args = array();
		if ( '' !== $atts['url'] ) {
			$args['url'] = $atts['url'];
		}
		if ( '' !== $atts['label'] ) {
			$args['label'] = $atts['label'];
		}
		if ( '' !== $atts['style'] ) {
			$args['style'] = $atts['style'];
		}
		return shadcn_render_google_preferred_button( $args );
	}
);

/**
 * Optional Customizer auto-injection after single posts (Share Bar & Google Preferred Sources).
 */
add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$settings = shadcn_get_social_badges_settings();
		$do_share = ! empty( $settings['share_after_post'] );
		$do_gp    = ! empty( $settings['google_preferred_enabled'] ) && ! empty( $settings['google_preferred_after_post'] );

		if ( ! $do_share && ! $do_gp ) {
			return $content;
		}

		$bar = '<div class="shadcn-auto-bar">';
		if ( $do_share ) {
			$bar .= shadcn_render_social_share(
				array(
					'show_google_preferred' => false,
				)
			);
		}
		if ( $do_gp ) {
			$bar .= shadcn_render_google_preferred_button();
		}
		$bar .= '</div>';

		return $content . $bar;
	},
	35
);

/**
 * Optional Customizer auto-injection in footer (Social Links, Trust Badges, Google Preferred Sources).
 */
add_action(
	'wp_footer',
	static function (): void {
		$settings  = shadcn_get_social_badges_settings();
		$do_social = ! empty( $settings['social_show_in_footer'] );
		$do_trust  = ! empty( $settings['trust_show_in_footer'] );
		$do_gp     = ! empty( $settings['google_preferred_enabled'] ) && ! empty( $settings['google_preferred_in_footer'] );

		if ( ! $do_social && ! $do_trust && ! $do_gp ) {
			return;
		}

		$parts = array();
		if ( $do_social ) {
			$html = shadcn_render_social_links( array( 'use_customizer' => true, 'align' => 'center' ) );
			if ( '' !== $html ) {
				$parts[] = $html;
			}
		}
		if ( $do_trust ) {
			$html = shadcn_render_trust_badges( array( 'use_customizer' => true, 'align' => 'center' ) );
			if ( '' !== $html ) {
				$parts[] = $html;
			}
		}
		if ( $do_gp ) {
			$parts[] = shadcn_render_google_preferred_button();
		}

		if ( ! empty( $parts ) ) {
			echo '<div class="shadcn-footer-strip">' . implode( '', $parts ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	},
	15
);

/**
 * Unified WordPress Customizer Panel (registered strictly once across theme + plugin).
 * Stores values in `option` `shadcn_social_badges` so settings persist across theme switches.
 */
add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ): void {
		$panel_id = 'shadcn_social_badges_panel';
		if ( $wp_customize->get_panel( $panel_id ) ) {
			return;
		}

		$is_fa = shadcn_social_is_fa_locale();

		$wp_customize->add_panel(
			$panel_id,
			array(
				'title'       => __( 'Social, Trust Badges & Google Sources', 'shadcn-blocks' ),
				'description' => __( 'Unified Global & Persian social profiles, lazy-loaded trust badges (eNamad, Samandehi, ZarinPal, Torob, etc.), and Google Preferred Sources. Shared once across theme and blocks.', 'shadcn-blocks' ),
				'priority'    => 135,
			)
		);

		// Section 1: Social Profiles.
		$wp_customize->add_section(
			'shadcn_social_profiles_section',
			array(
				'title' => __( 'Social Profiles (Global & Persian)', 'shadcn-blocks' ),
				'panel' => $panel_id,
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[social_variant]',
			array(
				'type'              => 'option',
				'default'           => 'outline',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'outline', 'solid', 'ghost', 'pill', 'brand' ), true ) ? $v : 'outline',
			)
		);
		$wp_customize->add_control(
			'shadcn_social_variant',
			array(
				'label'    => __( 'Default Icon Style', 'shadcn-blocks' ),
				'section'  => 'shadcn_social_profiles_section',
				'settings' => 'shadcn_social_badges[social_variant]',
				'type'     => 'select',
				'choices'  => array(
					'outline' => __( 'Outline', 'shadcn-blocks' ),
					'solid'   => __( 'Solid', 'shadcn-blocks' ),
					'ghost'   => __( 'Ghost', 'shadcn-blocks' ),
					'pill'    => __( 'Pill', 'shadcn-blocks' ),
					'brand'   => __( 'Brand Colors', 'shadcn-blocks' ),
				),
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[social_size]',
			array(
				'type'              => 'option',
				'default'           => 18,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			'shadcn_social_size',
			array(
				'label'       => __( 'Icon Size (px)', 'shadcn-blocks' ),
				'section'     => 'shadcn_social_profiles_section',
				'settings'    => 'shadcn_social_badges[social_size]',
				'type'        => 'number',
				'input_attrs' => array( 'min' => 14, 'max' => 32, 'step' => 2 ),
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[social_show_labels]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_social_show_labels',
			array(
				'label'    => __( 'Show network text labels', 'shadcn-blocks' ),
				'section'  => 'shadcn_social_profiles_section',
				'settings' => 'shadcn_social_badges[social_show_labels]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[social_show_in_footer]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_social_show_in_footer',
			array(
				'label'    => __( 'Auto-display Social Profiles in Footer', 'shadcn-blocks' ),
				'section'  => 'shadcn_social_profiles_section',
				'settings' => 'shadcn_social_badges[social_show_in_footer]',
				'type'     => 'checkbox',
			)
		);

		foreach ( shadcn_get_social_networks() as $slug => $meta ) {
			$setting_key = "shadcn_social_badges[social_profiles][{$slug}]";
			$wp_customize->add_setting(
				$setting_key,
				array(
					'type'              => 'option',
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				'shadcn_social_profile_' . $slug,
				array(
					'label'    => $is_fa ? ( $meta['fa'] . ' (' . $meta['label'] . ')' ) : ( $meta['label'] . ' URL' ),
					'section'  => 'shadcn_social_profiles_section',
					'settings' => $setting_key,
					'type'     => 'url',
				)
			);
		}

		// Section 2: Trust & Commerce Badges.
		$wp_customize->add_section(
			'shadcn_trust_badges_section',
			array(
				'title' => __( 'Trust & Commerce Badges', 'shadcn-blocks' ),
				'panel' => $panel_id,
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[trust_layout]',
			array(
				'type'              => 'option',
				'default'           => 'cards',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'cards', 'compact', 'inline' ), true ) ? $v : 'cards',
			)
		);
		$wp_customize->add_control(
			'shadcn_trust_layout',
			array(
				'label'    => __( 'Badge Layout', 'shadcn-blocks' ),
				'section'  => 'shadcn_trust_badges_section',
				'settings' => 'shadcn_social_badges[trust_layout]',
				'type'     => 'select',
				'choices'  => array(
					'cards'   => __( 'Cards', 'shadcn-blocks' ),
					'compact' => __( 'Compact Pills', 'shadcn-blocks' ),
					'inline'  => __( 'Inline Minimal', 'shadcn-blocks' ),
				),
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[trust_grayscale]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_trust_grayscale',
			array(
				'label'    => __( 'Grayscale until hover', 'shadcn-blocks' ),
				'section'  => 'shadcn_trust_badges_section',
				'settings' => 'shadcn_social_badges[trust_grayscale]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[trust_show_in_footer]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_trust_show_in_footer',
			array(
				'label'    => __( 'Auto-display Trust Badges in Footer', 'shadcn-blocks' ),
				'section'  => 'shadcn_trust_badges_section',
				'settings' => 'shadcn_social_badges[trust_show_in_footer]',
				'type'     => 'checkbox',
			)
		);

		foreach ( shadcn_get_trust_badges_catalog() as $slug => $meta ) {
			$title = $is_fa ? $meta['fa'] : $meta['label'];

			$url_key = "shadcn_social_badges[trust_badges][{$slug}][url]";
			$wp_customize->add_setting(
				$url_key,
				array(
					'type'              => 'option',
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				'shadcn_trust_url_' . $slug,
				array(
					'label'    => sprintf( '%s — %s', $title, __( 'Verification URL', 'shadcn-blocks' ) ),
					'section'  => 'shadcn_trust_badges_section',
					'settings' => $url_key,
					'type'     => 'url',
				)
			);

			$img_key = "shadcn_social_badges[trust_badges][{$slug}][image]";
			$wp_customize->add_setting(
				$img_key,
				array(
					'type'              => 'option',
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				'shadcn_trust_img_' . $slug,
				array(
					'label'       => sprintf( '%s — %s', $title, __( 'Official Seal Image URL (optional, lazy-loaded)', 'shadcn-blocks' ) ),
					'section'     => 'shadcn_trust_badges_section',
					'settings'    => $img_key,
					'type'        => 'url',
					'description' => __( 'Leave blank to use the built-in crisp inline SVG emblem.', 'shadcn-blocks' ),
				)
			);
		}

		// Section 3: Google Preferred Sources & Post Share Bar.
		$wp_customize->add_section(
			'shadcn_google_preferred_section',
			array(
				'title' => __( 'Google Preferred Sources & Share Bar', 'shadcn-blocks' ),
				'panel' => $panel_id,
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_enabled]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_enabled',
			array(
				'label'    => __( 'Enable Google "Add to Preferred Sources" button', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[google_preferred_enabled]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_url]',
			array(
				'type'              => 'option',
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_url',
			array(
				'label'       => __( 'Google Preferred Sources URL', 'shadcn-blocks' ),
				'description' => __( 'Paste your Google Preferred Sources / News follow URL. Falls back to site RSS feed if empty.', 'shadcn-blocks' ),
				'section'     => 'shadcn_google_preferred_section',
				'settings'    => 'shadcn_social_badges[google_preferred_url]',
				'type'        => 'url',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_label]',
			array(
				'type'              => 'option',
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_label',
			array(
				'label'       => __( 'Button Label (optional)', 'shadcn-blocks' ),
				'description' => __( 'Auto-localized EN/FA if left empty.', 'shadcn-blocks' ),
				'section'     => 'shadcn_google_preferred_section',
				'settings'    => 'shadcn_social_badges[google_preferred_label]',
				'type'        => 'text',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_style]',
			array(
				'type'              => 'option',
				'default'           => 'outline',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'outline', 'solid', 'subtle' ), true ) ? $v : 'outline',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_style',
			array(
				'label'    => __( 'Button Style', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[google_preferred_style]',
				'type'     => 'select',
				'choices'  => array(
					'outline' => __( 'Outline', 'shadcn-blocks' ),
					'solid'   => __( 'Google Blue Solid', 'shadcn-blocks' ),
					'subtle'  => __( 'Subtle Muted', 'shadcn-blocks' ),
				),
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_after_post]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_after_post',
			array(
				'label'    => __( 'Auto-show after single posts', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[google_preferred_after_post]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[google_preferred_in_footer]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_gp_in_footer',
			array(
				'label'    => __( 'Auto-show in Footer', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[google_preferred_in_footer]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[share_after_post]',
			array(
				'type'              => 'option',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'shadcn_share_after_post',
			array(
				'label'    => __( 'Auto-show Social Share Bar after single posts', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[share_after_post]',
				'type'     => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[share_networks]',
			array(
				'type'              => 'option',
				'default'           => 'x,whatsapp,linkedin,facebook,bale,eitaa,email',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'shadcn_share_networks',
			array(
				'label'       => __( 'Share Bar Networks (comma-separated slugs)', 'shadcn-blocks' ),
				'description' => __( 'e.g. x,telegram,whatsapp,linkedin,facebook,reddit,bale,eitaa,rubika,soroush,gap,igap,email', 'shadcn-blocks' ),
				'section'     => 'shadcn_google_preferred_section',
				'settings'    => 'shadcn_social_badges[share_networks]',
				'type'        => 'text',
			)
		);

		$wp_customize->add_setting(
			'shadcn_social_badges[share_label]',
			array(
				'type'              => 'option',
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'shadcn_share_label',
			array(
				'label'    => __( 'Share Bar Heading Label', 'shadcn-blocks' ),
				'section'  => 'shadcn_google_preferred_section',
				'settings' => 'shadcn_social_badges[share_label]',
				'type'     => 'text',
			)
		);
	}
);
