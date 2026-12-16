<?php
/**
 * Server-Side Global Block Extensions:
 * Per-Block Shadcn Style Override, Responsive Visibility, Conditional Display, Scroll Animations & JIT CSS.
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
	}

	return true;
}

/**
 * Filter rendered blocks to apply Conditional Display, Per-Block Shadcn Style, Visibility, Motion & JIT CSS.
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

	if ( ! shadcn_blocks_evaluate_conditions( $attrs ) ) {
		return '';
	}

	$extra_classes = array();
	$extra_attrs   = array();
	$jit_decls     = array();

	if ( shadcn_blocks_is_module_enabled( 'shadcn-styles' ) ) {
		$style_preset = sanitize_key( (string) ( $attrs['bcxStylePreset'] ?? 'inherit' ) );
		$valid_styles = array_keys( shadcn_blocks_get_style_presets() );
		if ( '' !== $style_preset && 'inherit' !== $style_preset && in_array( $style_preset, $valid_styles, true ) ) {
			$extra_attrs['data-shadcn-style'] = $style_preset;
		}
	}

	if ( shadcn_blocks_is_module_enabled( 'responsive-visibility' ) ) {
		if ( ! empty( $attrs['bcxHideDesktop'] ) ) {
			$extra_classes[] = 'bcx-hide-desktop';
		}
		if ( ! empty( $attrs['bcxHideTablet'] ) ) {
			$extra_classes[] = 'bcx-hide-tablet';
		}
		if ( ! empty( $attrs['bcxHideMobile'] ) ) {
			$extra_classes[] = 'bcx-hide-mobile';
		}
	}

	if ( shadcn_blocks_is_module_enabled( 'scroll-animations' ) ) {
		$anim = sanitize_key( (string) ( $attrs['bcxAnimation'] ?? 'none' ) );
		if ( '' !== $anim && 'none' !== $anim ) {
			shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-animate' );
			$extra_classes[]               = 'bcx-animate';
			$extra_attrs['data-bcx-anim']  = $anim;
			$delay                         = absint( $attrs['bcxAnimDelay'] ?? 0 );
			if ( $delay > 0 ) {
				$jit_decls[] = '--bcx-anim-delay:' . $delay . 'ms';
			}
		}
	}

	if ( ! empty( $attrs['bcxZIndex'] ) && is_numeric( $attrs['bcxZIndex'] ) ) {
		$jit_decls[] = 'z-index:' . (int) $attrs['bcxZIndex'];
	}
	if ( ! empty( $attrs['bcxMaxWidth'] ) ) {
		$mw          = preg_replace( '/[^a-zA-Z0-9.%()\- ]/', '', (string) $attrs['bcxMaxWidth'] );
		if ( is_string( $mw ) && '' !== trim( $mw ) ) {
			$jit_decls[] = 'max-inline-size:' . trim( $mw );
		}
	}

	if ( ! empty( $jit_decls ) ) {
		$uid             = wp_unique_id( 'bcx-jit-' );
		$extra_classes[] = $uid;
		Shadcn_Blocks_JIT_CSS::add( $uid, '.' . $uid . '{' . implode( ';', $jit_decls ) . ';}' );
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
