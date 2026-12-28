<?php
/**
 * Dynamic Content Binding Engine (WP Core, Archive, Options, Post Meta, ACF, Meta Box, Pods, Taxonomy, WooCommerce).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve dynamic field value for heading, badges, text blocks, and conditional display.
 *
 * @param string               $source  Data source (wp, post_meta, acf, acf_option, metabox, mb_option, pods, pod_option, taxonomy, woocommerce).
 * @param string               $key     Field key or built-in token.
 * @param int|null             $post_id Optional post ID (defaults to current loop post).
 * @param array<string, mixed> $args    Optional formatting args: fallback, before, after, date_format.
 * @return string
 */
function shadcn_blocks_resolve_dynamic_field( string $source, string $key, ?int $post_id = null, array $args = array() ): string {
	if ( function_exists( 'shadcn_blocks_is_module_enabled' ) && ! shadcn_blocks_is_module_enabled( 'dynamic-data' ) ) {
		return '';
	}
	if ( '' === $source || '' === $key || 'none' === $source ) {
		return '';
	}

	$pid         = $post_id ?? get_the_ID();
	$date_format = isset( $args['date_format'] ) ? sanitize_text_field( (string) $args['date_format'] ) : '';
	$val         = '';

	if ( 'wp' === $source ) {
		switch ( sanitize_key( $key ) ) {
			case 'post_title':
				$val = $pid ? (string) get_the_title( $pid ) : '';
				break;
			case 'post_excerpt':
				$val = $pid ? (string) get_the_excerpt( $pid ) : '';
				break;
			case 'post_date':
				$val = $pid ? (string) get_the_date( $date_format, $pid ) : '';
				break;
			case 'post_date_modified':
				$val = $pid ? (string) get_the_modified_date( $date_format, $pid ) : '';
				break;
			case 'post_url':
				$val = $pid ? (string) get_permalink( $pid ) : '';
				break;
			case 'post_type':
				$val = $pid ? (string) get_post_type( $pid ) : '';
				break;
			case 'post_status':
				$val = $pid ? (string) get_post_status( $pid ) : '';
				break;
			case 'post_id':
				$val = $pid ? (string) $pid : '';
				break;
			case 'post_featured_image_url':
				$val = $pid ? (string) get_the_post_thumbnail_url( $pid, 'large' ) : '';
				break;
			case 'author_name':
				$val = $pid ? (string) get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $pid ) ) : '';
				break;
			case 'author_first_name':
				$val = $pid ? (string) get_the_author_meta( 'first_name', (int) get_post_field( 'post_author', $pid ) ) : '';
				break;
			case 'author_last_name':
				$val = $pid ? (string) get_the_author_meta( 'last_name', (int) get_post_field( 'post_author', $pid ) ) : '';
				break;
			case 'author_url':
				$val = $pid ? (string) get_author_posts_url( (int) get_post_field( 'post_author', $pid ) ) : '';
				break;
			case 'archive_title':
				$val = is_archive() ? wp_strip_all_tags( (string) get_the_archive_title() ) : '';
				break;
			case 'archive_description':
				$val = is_archive() ? wp_strip_all_tags( (string) get_the_archive_description() ) : '';
				break;
			case 'archive_url':
				$term = get_queried_object();
				if ( $term instanceof WP_Term ) {
					$link = get_term_link( $term );
					$val  = is_string( $link ) ? $link : '';
				}
				break;
			case 'site_title':
				$val = (string) get_bloginfo( 'name' );
				break;
			case 'site_tagline':
				$val = (string) get_bloginfo( 'description' );
				break;
			case 'site_url':
				$val = (string) home_url( '/' );
				break;
			case 'current_user':
				$u   = wp_get_current_user();
				$val = $u->exists() ? (string) $u->display_name : '';
				break;
			case 'current_user_email':
				$u   = wp_get_current_user();
				$val = $u->exists() ? (string) $u->user_email : '';
				break;
		}
	} elseif ( 'acf_option' === $source ) {
		if ( function_exists( 'get_field' ) ) {
			$raw = get_field( $key, 'option' );
			$val = is_scalar( $raw ) ? (string) $raw : '';
		}
	} elseif ( 'mb_option' === $source ) {
		if ( function_exists( 'rwmb_meta' ) ) {
			$parts = explode( ':', $key, 2 );
			$opt   = 2 === count( $parts ) ? sanitize_key( $parts[0] ) : 'theme_options';
			$fkey  = 2 === count( $parts ) ? $parts[1] : $key;
			$raw   = rwmb_meta( $fkey, array( 'object_type' => 'setting' ), $opt );
			$val   = is_scalar( $raw ) ? (string) $raw : '';
		}
	} elseif ( 'pod_option' === $source ) {
		if ( function_exists( 'pods' ) ) {
			$parts = explode( ':', $key, 2 );
			if ( 2 === count( $parts ) ) {
				$pod = pods( sanitize_key( $parts[0] ) );
				if ( $pod && $pod->exists() ) {
					$raw = $pod->field( $parts[1] );
					$val = is_scalar( $raw ) ? (string) $raw : '';
				}
			}
		}
	} elseif ( $pid ) {
		switch ( $source ) {
			case 'acf':
				if ( function_exists( 'get_field' ) ) {
					$raw = get_field( $key, $pid );
					if ( is_array( $raw ) && isset( $raw['url'] ) && is_string( $raw['url'] ) ) {
						$val = $raw['url'];
					} elseif ( is_scalar( $raw ) ) {
						$val = (string) $raw;
					}
				}
				break;
			case 'metabox':
				if ( function_exists( 'rwmb_meta' ) ) {
					$raw = rwmb_meta( $key, array(), $pid );
					$val = is_scalar( $raw ) ? (string) $raw : '';
				}
				break;
			case 'pods':
				if ( function_exists( 'pods' ) ) {
					$pod = pods( get_post_type( $pid ), $pid );
					if ( $pod && $pod->exists() ) {
						$raw = $pod->field( $key );
						$val = is_scalar( $raw ) ? (string) $raw : '';
					}
				}
				break;
			case 'taxonomy':
				$terms = get_the_terms( $pid, sanitize_key( $key ) );
				if ( is_array( $terms ) && ! is_wp_error( $terms ) ) {
					$val = implode( ', ', wp_list_pluck( $terms, 'name' ) );
				}
				break;
			case 'woocommerce':
				if ( function_exists( 'wc_get_product' ) ) {
					$product = wc_get_product( $pid );
					if ( $product instanceof WC_Product ) {
						switch ( sanitize_key( $key ) ) {
							case 'wc_price':
								$val = wp_strip_all_tags( (string) $product->get_price_html() );
								break;
							case 'wc_regular_price':
								$val = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( (float) $product->get_regular_price() ) ) : (string) $product->get_regular_price();
								break;
							case 'wc_sale_price':
								$val = $product->is_on_sale() && function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( (float) $product->get_sale_price() ) ) : '';
								break;
							case 'wc_discount_pct':
								$reg  = (float) $product->get_regular_price();
								$sale = (float) $product->get_sale_price();
								$val  = ( $reg > 0 && $sale > 0 && $sale < $reg ) ? '-' . (int) round( ( ( $reg - $sale ) / $reg ) * 100 ) . '%' : '';
								break;
							case 'wc_sku':
								$val = (string) $product->get_sku();
								break;
							case 'wc_stock':
								$val = (string) $product->get_stock_status();
								break;
							case 'wc_stock_qty':
								$qty = $product->get_stock_quantity();
								$val = null !== $qty ? (string) $qty : '';
								break;
							case 'wc_rating':
								$val = (string) $product->get_average_rating();
								break;
							case 'wc_review_count':
								$val = (string) $product->get_review_count();
								break;
							case 'wc_categories':
								$val = function_exists( 'wc_get_product_category_list' ) ? wp_strip_all_tags( wc_get_product_category_list( $pid ) ) : '';
								break;
						}
					}
				}
				break;
			default:
				$meta = get_post_meta( $pid, sanitize_key( $key ), true );
				$val  = is_scalar( $meta ) ? (string) $meta : '';
				break;
		}
	}

	if ( '' === trim( $val ) ) {
		return isset( $args['fallback'] ) ? (string) $args['fallback'] : '';
	}

	$before = isset( $args['before'] ) ? (string) $args['before'] : '';
	$after  = isset( $args['after'] ) ? (string) $args['after'] : '';

	return $before . $val . $after;
}

/**
 * Register native WordPress Block Bindings source: shadcn/seo-data (WP 6.5–7.2).
 *
 */
function shadcn_blocks_register_seo_block_bindings(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'shadcn/seo-data',
		array(
			'label'              => __( 'Shadcn SEO & Post Data', 'shadcn-blocks' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( array $source_args, $block_instance ): ?string {
				$field   = sanitize_key( (string) ( $source_args['field'] ?? '' ) );
				$post_id = (int) ( $block_instance->context['postId'] ?? get_the_ID() );
				if ( '' === $field || $post_id < 1 ) {
					return null;
				}
				$post = get_post( $post_id );
				if ( ! $post instanceof WP_Post ) {
					return null;
				}
				switch ( $field ) {
					case 'reading_time':
						$text  = trim( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
						$words = '' === $text ? 0 : count( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() );
						$mins  = max( 1, (int) ceil( $words / 220 ) );
						return sprintf( _n( '%d min read', '%d min read', $mins, 'shadcn-blocks' ), $mins );
					case 'word_count':
						$text = trim( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
						return (string) ( '' === $text ? 0 : count( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() ) );
					case 'primary_category':
						if ( function_exists( 'shadcn_get_primary_category' ) ) {
							$t = shadcn_get_primary_category( $post_id );
							return $t ? $t->name : null;
						}
						$cats = get_the_category( $post_id );
						return ( ! empty( $cats ) && $cats[0] instanceof WP_Term ) ? $cats[0]->name : null;
					case 'primary_category_url':
						$t = function_exists( 'shadcn_get_primary_category' ) ? shadcn_get_primary_category( $post_id ) : ( ( $c = get_the_category( $post_id ) ) && ! empty( $c ) ? $c[0] : null );
						return $t instanceof WP_Term ? (string) get_category_link( $t->term_id ) : null;
					case 'author_name':
						return (string) get_the_author_meta( 'display_name', (int) $post->post_author );
					case 'author_bio':
						return wp_strip_all_tags( (string) get_the_author_meta( 'description', (int) $post->post_author ) );
					case 'excerpt':
						return wp_strip_all_tags( get_the_excerpt( $post ) );
				}
				return null;
			},
		)
	);
}
add_action( 'init', 'shadcn_blocks_register_seo_block_bindings' );

/**
 * Resolve inline {{tag}} placeholders inside Query Grid inner blocks and dynamic templates.
 *
 * Supported tags:
 * {{post_date}}, {{post_modified}}, {{author_name}}, {{author_avatar}}, {{reading_time}},
 * {{term_list}}, {{term_list:taxonomy}}, {{comment_count}},
 * {{wc_price}}, {{wc_sale_badge}}, {{wc_rating}}, {{wc_stock}},
 * {{meta:field_key}}, {{acf:field_key}}.
 *
 * @param string   $content Rendered block HTML.
 * @param int|null $post_id Optional post ID (defaults to current loop post).
 * @return string
 */
function shadcn_blocks_replace_dynamic_tags( string $content, ?int $post_id = null ): string {
	if ( false === strpos( $content, '{{' ) ) {
		return $content;
	}
	$pid = $post_id ?? (int) get_the_ID();
	if ( $pid < 1 ) {
		return $content;
	}

	return (string) preg_replace_callback(
		'/\{\{\s*([a-zA-Z0-9_]+)(?::([a-zA-Z0-9_\-]+))?\s*\}\}/',
		static function ( array $m ) use ( $pid ): string {
			$tag = sanitize_key( $m[1] );
			$arg = isset( $m[2] ) ? sanitize_text_field( $m[2] ) : '';

			switch ( $tag ) {
				case 'post_date':
					return esc_html( (string) get_the_date( '', $pid ) );
				case 'post_modified':
					return esc_html( (string) get_the_modified_date( '', $pid ) );
				case 'author_name':
					return esc_html( (string) get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $pid ) ) );
				case 'author_avatar':
					$size = '' !== $arg ? max( 16, min( 128, absint( $arg ) ) ) : 32;
					return (string) get_avatar( (int) get_post_field( 'post_author', $pid ), $size, '', '', array( 'class' => 'bc-dyn-avatar' ) );
				case 'reading_time':
					$raw   = (string) get_post_field( 'post_content', $pid );
					$text  = trim( wp_strip_all_tags( strip_shortcodes( $raw ) ) );
					$words = '' === $text ? 0 : count( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() );
					$mins  = max( 1, (int) ceil( $words / 220 ) );
					return esc_html( sprintf( _n( '%d min read', '%d min read', $mins, 'shadcn-blocks' ), $mins ) );
				case 'term_list':
					$tax   = '' !== $arg ? sanitize_key( $arg ) : 'category';
					$terms = get_the_terms( $pid, $tax );
					if ( ! is_array( $terms ) || is_wp_error( $terms ) ) {
						return '';
					}
					return esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) );
				case 'comment_count':
					return esc_html( (string) get_comments_number( $pid ) );
				case 'wc_price':
					if ( function_exists( 'wc_get_product' ) ) {
						$p = wc_get_product( $pid );
						return $p instanceof WC_Product ? wp_kses_post( $p->get_price_html() ) : '';
					}
					return '';
				case 'wc_sale_badge':
					if ( function_exists( 'wc_get_product' ) ) {
						$p = wc_get_product( $pid );
						if ( $p instanceof WC_Product && $p->is_on_sale() ) {
							$reg  = (float) $p->get_regular_price();
							$sale = (float) $p->get_sale_price();
							$pct  = ( $reg > 0 && $sale > 0 && $sale < $reg ) ? '-' . (int) round( ( ( $reg - $sale ) / $reg ) * 100 ) . '%' : __( 'Sale', 'shadcn-blocks' );
							return '<span class="bc-badge bc-badge--destructive">' . esc_html( $pct ) . '</span>';
						}
					}
					return '';
				case 'wc_rating':
					if ( function_exists( 'wc_get_product' ) ) {
						$p = wc_get_product( $pid );
						return ( $p instanceof WC_Product && (float) $p->get_average_rating() > 0 )
							? esc_html( number_format_i18n( (float) $p->get_average_rating(), 1 ) . ' ★' )
							: '';
					}
					return '';
				case 'wc_stock':
					if ( function_exists( 'wc_get_product' ) ) {
						$p = wc_get_product( $pid );
						return $p instanceof WC_Product ? esc_html( $p->is_in_stock() ? __( 'In Stock', 'shadcn-blocks' ) : __( 'Out of Stock', 'shadcn-blocks' ) ) : '';
					}
					return '';
				case 'meta':
					return '' !== $arg ? esc_html( shadcn_blocks_resolve_dynamic_field( 'post_meta', $arg, $pid ) ) : '';
				case 'acf':
					return '' !== $arg ? esc_html( shadcn_blocks_resolve_dynamic_field( 'acf', $arg, $pid ) ) : '';
			}

			return $m[0];
		},
		$content
	);
}

/**
 * Expand inline dynamic tags in rendered blocks (Query Grid inner blocks & dynamic text).
 *
 * @param string               $block_content Rendered block HTML.
 * @param array<string, mixed> $block         Parsed block array.
 * @param WP_Block|null        $instance      Block instance (provides postId context).
 * @return string
 */
function shadcn_blocks_filter_render_dynamic_tags( string $block_content, array $block, $instance = null ): string {
	if ( is_admin() || false === strpos( $block_content, '{{' ) ) {
		return $block_content;
	}
	$pid = ( $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) )
		? (int) $instance->context['postId']
		: (int) get_the_ID();
	return shadcn_blocks_replace_dynamic_tags( $block_content, $pid > 0 ? $pid : null );
}
add_filter( 'render_block', 'shadcn_blocks_filter_render_dynamic_tags', 15, 3 );

