<?php
/**
 * Dynamic Content Binding Engine (WP Core, Post Meta, ACF, Meta Box, Pods, Taxonomy, WooCommerce).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve dynamic field value for heading, badges, and text blocks.
 */
function shadcn_blocks_resolve_dynamic_field( string $source, string $key, ?int $post_id = null ): string {
	if ( function_exists( 'shadcn_blocks_is_module_enabled' ) && ! shadcn_blocks_is_module_enabled( 'dynamic-data' ) ) {
		return '';
	}
	if ( '' === $source || '' === $key || 'none' === $source ) {
		return '';
	}

	$pid = $post_id ?? get_the_ID();

	if ( 'wp' === $source ) {
		switch ( sanitize_key( $key ) ) {
			case 'post_title':
				return $pid ? (string) get_the_title( $pid ) : '';
			case 'post_excerpt':
				return $pid ? (string) get_the_excerpt( $pid ) : '';
			case 'post_date':
				return $pid ? (string) get_the_date( '', $pid ) : '';
			case 'author_name':
				return $pid ? (string) get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $pid ) ) : '';
			case 'site_title':
				return (string) get_bloginfo( 'name' );
			case 'current_user':
				$u = wp_get_current_user();
				return $u->exists() ? (string) $u->display_name : '';
		}
	}

	if ( ! $pid ) {
		return '';
	}

	switch ( $source ) {
		case 'acf':
			if ( function_exists( 'get_field' ) ) {
				$val = get_field( $key, $pid );
				return is_scalar( $val ) ? (string) $val : '';
			}
			break;
		case 'metabox':
			if ( function_exists( 'rwmb_meta' ) ) {
				$val = rwmb_meta( $key, array(), $pid );
				return is_scalar( $val ) ? (string) $val : '';
			}
			break;
		case 'pods':
			if ( function_exists( 'pods' ) ) {
				$pod = pods( get_post_type( $pid ), $pid );
				if ( $pod && $pod->exists() ) {
					$val = $pod->field( $key );
					return is_scalar( $val ) ? (string) $val : '';
				}
			}
			break;
		case 'taxonomy':
			$terms = get_the_terms( $pid, sanitize_key( $key ) );
			if ( is_array( $terms ) && ! is_wp_error( $terms ) ) {
				return implode( ', ', wp_list_pluck( $terms, 'name' ) );
			}
			return '';
		case 'woocommerce':
			if ( function_exists( 'wc_get_product' ) ) {
				$product = wc_get_product( $pid );
				if ( $product instanceof WC_Product ) {
					switch ( sanitize_key( $key ) ) {
						case 'wc_price':
							return wp_strip_all_tags( (string) $product->get_price_html() );
						case 'wc_regular_price':
							return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( (float) $product->get_regular_price() ) ) : (string) $product->get_regular_price();
						case 'wc_sale_price':
							return $product->is_on_sale() && function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( (float) $product->get_sale_price() ) ) : '';
						case 'wc_discount_pct':
							$reg  = (float) $product->get_regular_price();
							$sale = (float) $product->get_sale_price();
							return ( $reg > 0 && $sale > 0 && $sale < $reg ) ? '-' . (int) round( ( ( $reg - $sale ) / $reg ) * 100 ) . '%' : '';
						case 'wc_sku':
							return (string) $product->get_sku();
						case 'wc_stock':
							return (string) $product->get_stock_status();
						case 'wc_stock_qty':
							$qty = $product->get_stock_quantity();
							return null !== $qty ? (string) $qty : '';
						case 'wc_rating':
							return (string) $product->get_average_rating();
						case 'wc_review_count':
							return (string) $product->get_review_count();
						case 'wc_categories':
							return function_exists( 'wc_get_product_category_list' ) ? wp_strip_all_tags( wc_get_product_category_list( $pid ) ) : '';
					}
				}
			}
			return '';
	}

	$meta = get_post_meta( $pid, sanitize_key( $key ), true );
	return is_scalar( $meta ) ? (string) $meta : '';
}
