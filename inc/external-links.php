<?php
/**
 * Optional External Link Attributes Processor (WP_HTML_Tag_Processor).
 *
 * Cherry-picked from Rank Math Free (frontend/class-link-attributes.php).
 * Opt-in via option `shadcn_blocks_external_links_enabled` (default false).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add target="_blank", rel="noopener noreferrer", and/or rel="nofollow" to external links in content.
 *
 * @param string $content Post HTML content.
 * @return string
 */
function shadcn_blocks_process_external_links( string $content ): string {
	if ( is_admin() || is_feed() || '' === $content || false === stripos( $content, '<a ' ) ) {
		return $content;
	}
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}
	$opts = get_option( 'shadcn_blocks_external_links', array() );
	$opts = wp_parse_args(
		is_array( $opts ) ? $opts : array(),
		array(
			'new_tab'   => true,
			'nofollow'  => false,
			'allowlist' => array(),
		)
	);
	$site_host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
	$allowlist = array_map( 'strtolower', array_filter( array_map( 'trim', (array) $opts['allowlist'] ) ) );

	$p = new WP_HTML_Tag_Processor( $content );
	while ( $p->next_tag( 'A' ) ) {
		$href = (string) ( $p->get_attribute( 'href' ) ?? '' );
		if ( '' === $href || str_starts_with( $href, '#' ) || str_starts_with( $href, '/' ) || str_starts_with( $href, 'mailto:' ) || str_starts_with( $href, 'tel:' ) ) {
			continue;
		}
		$host = strtolower( (string) wp_parse_url( $href, PHP_URL_HOST ) );
		if ( '' === $host || $host === $site_host || str_ends_with( $host, '.' . $site_host ) ) {
			continue;
		}
		$rel_parts = array_filter( preg_split( '/\s+/', strtolower( (string) ( $p->get_attribute( 'rel' ) ?? '' ) ) ) ?: array() );
		if ( ! empty( $opts['new_tab'] ) ) {
			$p->set_attribute( 'target', '_blank' );
			$rel_parts[] = 'noopener';
			$rel_parts[] = 'noreferrer';
		}
		$is_allowed = false;
		foreach ( $allowlist as $dom ) {
			if ( $host === $dom || str_ends_with( $host, '.' . $dom ) ) {
				$is_allowed = true;
				break;
			}
		}
		if ( ! empty( $opts['nofollow'] ) && ! $is_allowed ) {
			$rel_parts[] = 'nofollow';
		}
		if ( ! empty( $rel_parts ) ) {
			$p->set_attribute( 'rel', implode( ' ', array_unique( $rel_parts ) ) );
		}
	}
	return $p->get_updated_html();
}
add_filter( 'the_content', 'shadcn_blocks_process_external_links', 25 );
