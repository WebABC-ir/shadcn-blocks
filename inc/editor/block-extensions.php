<?php
/**
 * Server-Side Global Block Extensions:
 * Per-Block Shadcn Style Override, Surface Variants, Positioning, Hover Motion, Custom CSS, Responsive Visibility & Conditional Display.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Evaluate conditional display rules for a block's attributes.
 *
 * @param array<string, mixed> $attrs Block attributes.
 */
function shadcn_blocks_evaluate_conditions( array $attrs ): bool {
	if ( ! shadcn_blocks_is_module_enabled( 'conditional-display' ) ) {
		return true;
	}

	$type = sanitize_key( (string) ( $attrs['bcxConditionType'] ?? 'none' ) );
	if ( '' === $type || 'none' === $type ) {
		return true;
	}

	switch ( $type ) {
		case 'logged_in':
			return is_user_logged_in();

		case 'logged_out':
			return ! is_user_logged_in();

		case 'user_role':
			if ( ! is_user_logged_in() ) {
				return false;
			}
			$role = sanitize_key( (string) ( $attrs['bcxConditionRole'] ?? '' ) );
			if ( '' === $role ) {
				return true;
			}
			$user = wp_get_current_user();
			return in_array( $role, (array) $user->roles, true );

		case 'date_range':
			$now   = current_time( 'timestamp' );
			$start = trim( (string) ( $attrs['bcxConditionStart'] ?? '' ) );
			$end   = trim( (string) ( $attrs['bcxConditionEnd'] ?? '' ) );
			if ( '' !== $start ) {
				$ts = strtotime( $start );
				if ( false !== $ts && $now < $ts ) {
					return false;
				}
			}
			if ( '' !== $end ) {
				$ts = strtotime( $end );
				if ( false !== $ts && $now > $ts ) {
					return false;
				}
			}
			return true;

		case 'query_param':
			$param = sanitize_key( (string) ( $attrs['bcxConditionQueryParam'] ?? '' ) );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return '' !== $param && isset( $_GET[ $param ] ) && '' !== $_GET[ $param ];

		case 'post_type':
			$pt = sanitize_key( (string) ( $attrs['bcxConditionPostType'] ?? '' ) );
			return '' !== $pt && is_singular( $pt );

		case 'cookie_exists':
			$cname = preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) ( $attrs['bcxConditionCookie'] ?? '' ) );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return is_string( $cname ) && '' !== $cname && isset( $_COOKIE[ $cname ] );

		case 'dynamic_field':
			if ( ! function_exists( 'shadcn_blocks_resolve_dynamic_field' ) ) {
				return true;
			}
			$src  = sanitize_key( (string) ( $attrs['bcxConditionSource'] ?? 'post_meta' ) );
			$key  = sanitize_text_field( (string) ( $attrs['bcxConditionKey'] ?? '' ) );
			$op   = sanitize_key( (string) ( $attrs['bcxConditionOperator'] ?? 'not_empty' ) );
			$want = (string) ( $attrs['bcxConditionValue'] ?? '' );
			if ( '' === $key ) {
				return true;
			}
			$val = trim( shadcn_blocks_resolve_dynamic_field( $src, $key ) );
			switch ( $op ) {
				case 'is_empty':
					return '' === $val;
				case 'not_empty':
					return '' !== $val;
				case 'equals':
					return $val === $want;
				case 'not_equals':
					return $val !== $want;
				case 'contains':
					return '' !== $want && false !== stripos( $val, $want );
				case 'not_contains':
					return '' === $want || false === stripos( $val, $want );
				case 'gt':
					return is_numeric( $val ) && is_numeric( $want ) && (float) $val > (float) $want;
				case 'gte':
					return is_numeric( $val ) && is_numeric( $want ) && (float) $val >= (float) $want;
				case 'lt':
					return is_numeric( $val ) && is_numeric( $want ) && (float) $val < (float) $want;
				case 'lte':
					return is_numeric( $val ) && is_numeric( $want ) && (float) $val <= (float) $want;
			}
			return true;
	}

	return true;
}

/**
 * Filter rendered blocks to apply Conditional Display, Per-Block Style, Surface Variant, Positioning, Hover Motion, Visibility & Scoped CSS.
 *
 * @param string               $block_content Rendered block HTML.
 * @param array<string, mixed> $block         Parsed block data.
 */
function shadcn_blocks_filter_render_block( string $block_content, array $block ): string {
	if ( is_admin() || '' === trim( $block_content ) ) {
		return $block_content;
	}

	$attrs = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
	if ( empty( $attrs ) ) {
		return $block_content;
	}

	// Fast O(k) bailout for core/third-party blocks with zero bcx* extension attributes.
	$has_bcx = false;
	foreach ( $attrs as $attr_key => $unused_val ) {
		if ( 0 === strpos( (string) $attr_key, 'bcx' ) ) {
			$has_bcx = true;
			break;
		}
	}
	if ( ! $has_bcx ) {
		return $block_content;
	}

	if ( ! shadcn_blocks_evaluate_conditions( $attrs ) ) {
		return '';
	}

	$extra_classes = array();
	$extra_attrs   = array();
	$jit_decls     = array();
	$jit_custom    = '';
	$needs_css     = false;

	if ( shadcn_blocks_is_module_enabled( 'shadcn-styles' ) ) {
		$style_preset = sanitize_key( (string) ( $attrs['bcxStylePreset'] ?? 'inherit' ) );
		$valid_styles = array_keys( shadcn_blocks_get_style_presets() );
		if ( '' !== $style_preset && 'inherit' !== $style_preset && in_array( $style_preset, $valid_styles, true ) ) {
			$extra_attrs['data-shadcn-style'] = $style_preset;
			$needs_css                        = true;
		}

		$surface = sanitize_key( (string) ( $attrs['bcxSurface'] ?? 'none' ) );
		if ( in_array( $surface, array( 'card', 'muted', 'bordered', 'glass' ), true ) ) {
			$extra_classes[] = 'bcx-surface-' . $surface;
			$needs_css       = true;
		}
	}

	// Per-Block Text Direction (RTL / LTR override — shadcn Direction parity, 0 KB JS).
	$direction = sanitize_key( (string) ( $attrs['bcxDirection'] ?? 'inherit' ) );
	if ( in_array( $direction, array( 'ltr', 'rtl' ), true ) ) {
		$extra_attrs['dir'] = $direction;
		$extra_classes[]    = 'bcx-dir-' . $direction;
	}

	if ( shadcn_blocks_is_module_enabled( 'responsive-visibility' ) ) {
		if ( ! empty( $attrs['bcxHideDesktop'] ) ) {
			$extra_classes[] = 'bcx-hide-desktop';
			$needs_css       = true;
		}
		if ( ! empty( $attrs['bcxHideTablet'] ) ) {
			$extra_classes[] = 'bcx-hide-tablet';
			$needs_css       = true;
		}
		if ( ! empty( $attrs['bcxHideMobile'] ) ) {
			$extra_classes[] = 'bcx-hide-mobile';
			$needs_css       = true;
		}
	}

	if ( shadcn_blocks_is_module_enabled( 'scroll-animations' ) ) {
		$anim = sanitize_key( (string) ( $attrs['bcxAnimation'] ?? 'none' ) );
		if ( '' !== $anim && 'none' !== $anim ) {
			shadcn_blocks_enqueue_web_component( 'reveal' );
			$extra_classes[]               = 'bcx-animate';
			$extra_attrs['data-bcx-anim']  = $anim;
			$extra_attrs['data-sc-reveal'] = $anim;
			$delay                         = absint( $attrs['bcxAnimDelay'] ?? 0 );
			if ( $delay > 0 ) {
				$jit_decls[] = '--bcx-anim-delay:' . $delay . 'ms';
			}
		}

		$hover = sanitize_key( (string) ( $attrs['bcxHoverEffect'] ?? 'none' ) );
		if ( in_array( $hover, array( 'lift', 'scale', 'glow' ), true ) ) {
			$extra_classes[] = 'bcx-hover-' . $hover;
			$needs_css       = true;
		} elseif ( 'tilt-3d' === $hover ) {
			shadcn_blocks_enqueue_web_component( 'tilt' );
			$extra_attrs['data-bcx-hover'] = 'tilt-3d';
			$extra_attrs['data-sc-tilt']   = '';
		}
	}

	// Ensure plugin stylesheet is enqueued when core/third-party blocks use CSS-based extensions.
	if ( $needs_css ) {
		shadcn_blocks_enqueue_block_assets();
	}

	// Custom Positioning (CST-LAY-04).
	$pos = sanitize_key( (string) ( $attrs['bcxPosition'] ?? 'default' ) );
	if ( in_array( $pos, array( 'relative', 'sticky', 'absolute' ), true ) ) {
		$jit_decls[] = 'position:' . $pos;
	}
	if ( ! empty( $attrs['bcxTop'] ) ) {
		$top = preg_replace( '/[^a-zA-Z0-9.%()\- ]/', '', (string) $attrs['bcxTop'] );
		if ( is_string( $top ) && '' !== trim( $top ) ) {
			$jit_decls[] = 'inset-block-start:' . trim( $top );
		}
	}
	if ( ! empty( $attrs['bcxInlineStart'] ) ) {
		$ist = preg_replace( '/[^a-zA-Z0-9.%()\- ]/', '', (string) $attrs['bcxInlineStart'] );
		if ( is_string( $ist ) && '' !== trim( $ist ) ) {
			$jit_decls[] = 'inset-inline-start:' . trim( $ist );
		}
	}
	$ov = sanitize_key( (string) ( $attrs['bcxOverflow'] ?? 'default' ) );
	if ( in_array( $ov, array( 'hidden', 'auto', 'visible' ), true ) ) {
		$jit_decls[] = 'overflow:' . $ov;
	}

	if ( ! empty( $attrs['bcxZIndex'] ) && is_numeric( $attrs['bcxZIndex'] ) ) {
		$jit_decls[] = 'z-index:' . (int) $attrs['bcxZIndex'];
	}
	if ( ! empty( $attrs['bcxMaxWidth'] ) ) {
		$mw = preg_replace( '/[^a-zA-Z0-9.%()\- ]/', '', (string) $attrs['bcxMaxWidth'] );
		if ( is_string( $mw ) && '' !== trim( $mw ) ) {
			$jit_decls[] = 'max-inline-size:' . trim( $mw );
		}
	}
	if ( ! empty( $attrs['bcxAspectRatio'] ) ) {
		$ar = preg_replace( '/[^0-9\/\. ]/', '', (string) $attrs['bcxAspectRatio'] );
		if ( is_string( $ar ) && '' !== trim( $ar ) ) {
			$jit_decls[] = 'aspect-ratio:' . trim( $ar );
			$jit_decls[] = 'overflow:hidden';
		}
	}

	if ( ! empty( $attrs['bcxCustomCss'] ) && is_string( $attrs['bcxCustomCss'] ) ) {
		$jit_custom = function_exists( 'shadcn_blocks_sanitize_custom_css' )
			? shadcn_blocks_sanitize_custom_css( $attrs['bcxCustomCss'] )
			: wp_strip_all_tags( $attrs['bcxCustomCss'] );
	}

	if ( ! empty( $jit_decls ) || '' !== trim( $jit_custom ) ) {
		$uid             = wp_unique_id( 'bcx-jit-' );
		$extra_classes[] = $uid;
		$css_block       = '';
		if ( ! empty( $jit_decls ) ) {
			$css_block .= '.' . $uid . '{' . implode( ';', $jit_decls ) . ';}';
		}
		if ( '' !== trim( $jit_custom ) ) {
			$css_block .= str_replace( 'selector', '.' . $uid, $jit_custom );
		}
		Shadcn_Blocks_JIT_CSS::add( $uid, $css_block );
	}

	if ( empty( $extra_classes ) && empty( $extra_attrs ) ) {
		return $block_content;
	}

	if ( class_exists( 'WP_HTML_Tag_Processor' ) ) {
		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag() ) {
			foreach ( $extra_classes as $cls ) {
				$processor->add_class( $cls );
			}
			foreach ( $extra_attrs as $k => $v ) {
				$processor->set_attribute( $k, (string) $v );
			}
			return $processor->get_updated_html();
		}
	}

	return $block_content;
}
add_filter( 'render_block', 'shadcn_blocks_filter_render_block', 20, 2 );
