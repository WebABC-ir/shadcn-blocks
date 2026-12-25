<?php
/**
 * Shop Kit Pro Extensions:
 * - WooCommerce Checkout Blocks Additional Fields + Delivery Slots
 * - Variation Gallery Video URL & Image Zoom
 * - Linked Variations (Separate Simple Products Grouped as Swatches)
 * - Product Bundles with Automatic Bundle Discount
 * - Product Configurator (Add-on Options with Cart Price Modifiers)
 * - Flux-Style Multi-Step Checkout
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * 1. Register Checkout Blocks additional fields (Delivery Date, Delivery Slot, and custom checkout fields).
 */
function shadcn_blocks_register_wc_blocks_checkout_fields(): void {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	$s = function_exists( 'shadcn_blocks_get_settings' ) ? shadcn_blocks_get_settings() : array();

	if ( ! empty( $s['wc_delivery_slots'] ) ) {
		woocommerce_register_additional_checkout_field(
			array(
				'id'       => 'shadcn-blocks/delivery-date',
				'label'    => __( 'Preferred Delivery Date', 'shadcn-blocks' ),
				'location' => 'order',
				'type'     => 'text',
				'required' => false,
				'attributes' => array(
					'placeholder' => 'YYYY-MM-DD',
				),
			)
		);
		$slots = apply_filters(
			'shadcn_blocks_delivery_slots',
			array(
				array( 'value' => '09:00-12:00', 'label' => __( 'Morning (09:00 – 12:00)', 'shadcn-blocks' ) ),
				array( 'value' => '12:00-16:00', 'label' => __( 'Afternoon (12:00 – 16:00)', 'shadcn-blocks' ) ),
				array( 'value' => '16:00-20:00', 'label' => __( 'Evening (16:00 – 20:00)', 'shadcn-blocks' ) ),
			)
		);
		woocommerce_register_additional_checkout_field(
			array(
				'id'       => 'shadcn-blocks/delivery-slot',
				'label'    => __( 'Preferred Delivery Time Slot', 'shadcn-blocks' ),
				'location' => 'order',
				'type'     => 'select',
				'required' => false,
				'options'  => $slots,
			)
		);
	}

	if ( ! empty( $s['wc_checkout_custom_fields'] ) && is_array( $s['wc_checkout_custom_fields'] ) ) {
		foreach ( $s['wc_checkout_custom_fields'] as $field ) {
			$fid   = sanitize_key( (string) ( $field['id'] ?? '' ) );
			$label = sanitize_text_field( (string) ( $field['label'] ?? '' ) );
			if ( '' === $fid || '' === $label ) {
				continue;
			}
			$loc  = in_array( $field['location'] ?? '', array( 'contact', 'address', 'order' ), true ) ? $field['location'] : 'order';
			$type = in_array( $field['type'] ?? '', array( 'text', 'checkbox', 'select' ), true ) ? $field['type'] : 'text';
			$args = array(
				'id'       => 'shadcn-blocks/' . $fid,
				'label'    => $label,
				'location' => $loc,
				'type'     => $type,
				'required' => ! empty( $field['required'] ),
			);
			if ( 'select' === $type && ! empty( $field['options'] ) && is_array( $field['options'] ) ) {
				$args['options'] = $field['options'];
			}
			woocommerce_register_additional_checkout_field( $args );
		}
	}
}
add_action( 'woocommerce_init', 'shadcn_blocks_register_wc_blocks_checkout_fields', 20 );

/**
 * Classic Checkout fallback for Delivery Date & Time Slot.
 *
 * @param WC_Checkout $checkout WooCommerce checkout instance.
 */
function shadcn_blocks_render_classic_delivery_slots( $checkout ): void {
	$s = function_exists( 'shadcn_blocks_get_settings' ) ? shadcn_blocks_get_settings() : array();
	if ( empty( $s['wc_delivery_slots'] ) ) {
		return;
	}
	$min_days = max( 0, (int) ( $s['wc_delivery_lead_days'] ?? 1 ) );
	$min_date = wp_date( 'Y-m-d', time() + $min_days * DAY_IN_SECONDS );
	echo '<div class="bcx-delivery-slots">';
	echo '<h3>' . esc_html__( 'Delivery Schedule', 'shadcn-blocks' ) . '</h3>';
	woocommerce_form_field(
		'shadcn_delivery_date',
		array(
			'type'              => 'date',
			'class'             => array( 'form-row-first' ),
			'label'             => __( 'Preferred Delivery Date', 'shadcn-blocks' ),
			'custom_attributes' => array( 'min' => $min_date ),
		),
		$checkout->get_value( 'shadcn_delivery_date' )
	);
	woocommerce_form_field(
		'shadcn_delivery_slot',
		array(
			'type'    => 'select',
			'class'   => array( 'form-row-last' ),
			'label'   => __( 'Delivery Time Slot', 'shadcn-blocks' ),
			'options' => array(
				''            => __( 'Any time', 'shadcn-blocks' ),
				'09:00-12:00' => __( 'Morning (09:00 – 12:00)', 'shadcn-blocks' ),
				'12:00-16:00' => __( 'Afternoon (12:00 – 16:00)', 'shadcn-blocks' ),
				'16:00-20:00' => __( 'Evening (16:00 – 20:00)', 'shadcn-blocks' ),
			),
		),
		$checkout->get_value( 'shadcn_delivery_slot' )
	);
	echo '</div>';
}
add_action( 'woocommerce_after_order_notes', 'shadcn_blocks_render_classic_delivery_slots' );

/**
 * Persist classic checkout delivery date & slot on order creation (HPOS-compatible).
 *
 * @param WC_Order $order Order instance.
 */
function shadcn_blocks_save_classic_delivery_slots( $order ): void {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! empty( $_POST['shadcn_delivery_date'] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_shadcn_delivery_date', sanitize_text_field( wp_unslash( (string) $_POST['shadcn_delivery_date'] ) ) );
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! empty( $_POST['shadcn_delivery_slot'] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_shadcn_delivery_slot', sanitize_text_field( wp_unslash( (string) $_POST['shadcn_delivery_slot'] ) ) );
	}
}
add_action( 'woocommerce_checkout_create_order', 'shadcn_blocks_save_classic_delivery_slots', 20 );

/**
 * Display saved delivery slot in WP Admin Order details.
 *
 * @param WC_Order $order Order instance.
 */
function shadcn_blocks_admin_display_delivery_slots( $order ): void {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$date = (string) $order->get_meta( '_shadcn_delivery_date' );
	$slot = (string) $order->get_meta( '_shadcn_delivery_slot' );
	if ( '' !== $date || '' !== $slot ) {
		echo '<p><strong>' . esc_html__( 'Requested Delivery:', 'shadcn-blocks' ) . '</strong> ' . esc_html( trim( $date . ' ' . $slot ) ) . '</p>';
	}
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'shadcn_blocks_admin_display_delivery_slots' );

/**
 * 2. Variation Gallery Video URL (Admin field + Frontend JSON exposure + Zoom attribute).
 *
 * @param int     $loop           Variation loop index.
 * @param array   $variation_data Variation metadata.
 * @param WP_Post $variation      Variation post object.
 */
function shadcn_blocks_variation_video_admin_field( int $loop, array $variation_data, WP_Post $variation ): void {
	$url = (string) get_post_meta( $variation->ID, '_shadcn_variation_video_url', true );
	woocommerce_wp_text_input(
		array(
			'id'            => 'shadcn_variation_video_' . $loop,
			'name'          => 'shadcn_variation_video[' . $loop . ']',
			'label'         => __( 'Variation Video URL (MP4 / YouTube / Vimeo)', 'shadcn-blocks' ),
			'value'         => $url,
			'placeholder'   => 'https://...',
			'wrapper_class' => 'form-row form-row-full',
		)
	);
}
add_action( 'woocommerce_variation_options_pricing', 'shadcn_blocks_variation_video_admin_field', 26, 3 );

/**
 * Save Variation Video URL.
 */
function shadcn_blocks_save_variation_video_url( int $variation_id, int $loop ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! isset( $_POST['shadcn_variation_video'][ $loop ] ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$url = esc_url_raw( wp_unslash( (string) $_POST['shadcn_variation_video'][ $loop ] ) );
	if ( '' !== $url ) {
		update_post_meta( $variation_id, '_shadcn_variation_video_url', $url );
	} else {
		delete_post_meta( $variation_id, '_shadcn_variation_video_url' );
	}
}
add_action( 'woocommerce_save_product_variation', 'shadcn_blocks_save_variation_video_url', 26, 2 );

/**
 * Expose variation video URL and zoom flag in WooCommerce variation payload.
 *
 * @param array $data      Variation payload.
 * @param mixed $product   Parent variable product.
 * @param mixed $variation Variation object.
 * @return array
 */
function shadcn_blocks_expose_variation_video_and_zoom( array $data, $product, $variation ): array {
	if ( $variation instanceof WC_Product ) {
		$video = (string) get_post_meta( $variation->get_id(), '_shadcn_variation_video_url', true );
		if ( '' !== $video ) {
			$data['shadcn_video_url'] = esc_url( $video );
		}
	}
	$data['shadcn_gallery_zoom'] = true;
	return $data;
}
add_filter( 'woocommerce_available_variation', 'shadcn_blocks_expose_variation_video_and_zoom', 25, 3 );

/**
 * 3. Linked Variations (Group separate simple products as swatch siblings via `_shadcn_linked_group`).
 */
function shadcn_blocks_render_linked_variations(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$group = sanitize_key( (string) get_post_meta( $product->get_id(), '_shadcn_linked_group', true ) );
	if ( '' === $group ) {
		return;
	}
	$siblings = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 24,
			'meta_key'       => '_shadcn_linked_group',
			'meta_value'     => $group,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	if ( count( $siblings ) < 2 ) {
		return;
	}
	echo '<div class="bcx-linked-variations" aria-label="' . esc_attr__( 'Related options', 'shadcn-blocks' ) . '">';
	echo '<span class="bcx-linked-variations__label">' . esc_html__( 'Options:', 'shadcn-blocks' ) . '</span>';
	echo '<div class="bcx-linked-variations__list">';
	foreach ( $siblings as $sib ) {
		$is_cur = ( (int) $sib->ID === $product->get_id() );
		$label  = (string) get_post_meta( $sib->ID, '_shadcn_linked_label', true );
		if ( '' === $label ) {
			$label = get_the_title( $sib );
		}
		$swatch = sanitize_hex_color( (string) get_post_meta( $sib->ID, '_shadcn_linked_color', true ) );
		$cls    = 'bcx-linked-variations__item' . ( $is_cur ? ' is-active' : '' );
		echo '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( get_permalink( $sib ) ) . '"' . ( $is_cur ? ' aria-current="page"' : '' ) . '>';
		if ( is_string( $swatch ) && '' !== $swatch ) {
			echo '<span class="bcx-linked-variations__dot" style="background:' . esc_attr( $swatch ) . ';"></span>';
		}
		echo '<span>' . esc_html( $label ) . '</span></a>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_single_product_summary', 'shadcn_blocks_render_linked_variations', 25 );

/**
 * 4. Product Bundles (`_shadcn_bundle_ids` CSV + `_shadcn_bundle_discount_pct` percentage discount).
 */
function shadcn_blocks_render_product_bundle(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$raw_ids = trim( (string) get_post_meta( $product->get_id(), '_shadcn_bundle_ids', true ) );
	if ( '' === $raw_ids ) {
		return;
	}
	$ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) ) ) );
	if ( empty( $ids ) ) {
		return;
	}
	$all_ids  = array_values( array_unique( array_merge( array( $product->get_id() ), $ids ) ) );
	$discount = max( 0.0, min( 90.0, (float) get_post_meta( $product->get_id(), '_shadcn_bundle_discount_pct', true ) ) );
	$total    = 0.0;
	$items    = array();
	foreach ( $all_ids as $pid ) {
		$p = wc_get_product( $pid );
		if ( $p instanceof WC_Product && $p->is_purchasable() && $p->is_in_stock() ) {
			$items[] = $p;
			$total  += (float) $p->get_price();
		}
	}
	if ( count( $items ) < 2 ) {
		return;
	}
	$bundle_total = $discount > 0 ? round( $total * ( 1 - ( $discount / 100 ) ), 2 ) : $total;
	echo '<section class="bcx-bundle" data-bcx-bundle-ids="' . esc_attr( implode( ',', array_map( static fn( $p ) => $p->get_id(), $items ) ) ) . '">';
	echo '<div class="bcx-bundle__head"><h3>' . esc_html__( 'Complete the Bundle', 'shadcn-blocks' ) . '</h3>';
	if ( $discount > 0 ) {
		echo '<span class="bcx-bundle__badge">' . esc_html( sprintf( __( 'Save %s%%', 'shadcn-blocks' ), (string) $discount ) ) . '</span>';
	}
	echo '</div><ul class="bcx-bundle__list">';
	foreach ( $items as $bp ) {
		echo '<li class="bcx-bundle__item"><a href="' . esc_url( $bp->get_permalink() ) . '">' . esc_html( $bp->get_name() ) . '</a><span>' . wp_kses_post( $bp->get_price_html() ) . '</span></li>';
	}
	echo '</ul><div class="bcx-bundle__footer">';
	echo '<div class="bcx-bundle__total">' . esc_html__( 'Bundle Price:', 'shadcn-blocks' ) . ' <strong>' . wp_kses_post( wc_price( $bundle_total ) ) . '</strong></div>';
	echo '<button type="button" class="button alt bcx-bundle__add" data-bcx-bundle-add>' . esc_html__( 'Add Bundle to Cart', 'shadcn-blocks' ) . '</button>';
	echo '</div></section>';
}
add_action( 'woocommerce_after_single_product_summary', 'shadcn_blocks_render_product_bundle', 12 );

/**
 * Apply automatic bundle discount fee in cart when all items of a product's bundle are present.
 *
 * @param WC_Cart $cart WooCommerce cart.
 */
function shadcn_blocks_apply_bundle_cart_discount( $cart ): void {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}
	if ( ! $cart instanceof WC_Cart ) {
		return;
	}
	$cart_pids = array();
	foreach ( $cart->get_cart() as $item ) {
		$cart_pids[ (int) ( $item['product_id'] ?? 0 ) ] = (float) ( $item['line_subtotal'] ?? 0 );
	}
	foreach ( array_keys( $cart_pids ) as $pid ) {
		$raw_ids  = trim( (string) get_post_meta( $pid, '_shadcn_bundle_ids', true ) );
		$discount = max( 0.0, min( 90.0, (float) get_post_meta( $pid, '_shadcn_bundle_discount_pct', true ) ) );
		if ( '' === $raw_ids || $discount <= 0 ) {
			continue;
		}
		$req_ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) ) ) );
		$all_in  = ! empty( $req_ids );
		$sum     = $cart_pids[ $pid ];
		foreach ( $req_ids as $rid ) {
			if ( ! isset( $cart_pids[ $rid ] ) ) {
				$all_in = false;
				break;
			}
			$sum += $cart_pids[ $rid ];
		}
		if ( $all_in && $sum > 0 ) {
			$amount = round( $sum * ( $discount / 100 ), 2 );
			$cart->add_fee( sprintf( __( 'Bundle Discount (%s%%)', 'shadcn-blocks' ), (string) $discount ), -$amount );
			break;
		}
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'shadcn_blocks_apply_bundle_cart_discount', 20 );

/**
 * 5. Product Configurator (`_shadcn_configurator_fields` JSON add-ons with price modifiers).
 */
function shadcn_blocks_get_product_configurator_fields( int $product_id ): array {
	$raw = get_post_meta( $product_id, '_shadcn_configurator_fields', true );
	if ( is_string( $raw ) && '' !== trim( $raw ) ) {
		$decoded = json_decode( $raw, true );
		$raw     = is_array( $decoded ) ? $decoded : array();
	}
	return is_array( $raw ) ? $raw : array();
}

/**
 * Render Product Configurator add-on inputs above Add to Cart.
 */
function shadcn_blocks_render_product_configurator(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$fields = shadcn_blocks_get_product_configurator_fields( $product->get_id() );
	if ( empty( $fields ) ) {
		return;
	}
	echo '<div class="bcx-configurator" data-bcx-configurator>';
	foreach ( $fields as $idx => $field ) {
		$key   = sanitize_key( (string) ( $field['key'] ?? 'opt_' . $idx ) );
		$label = sanitize_text_field( (string) ( $field['label'] ?? '' ) );
		$type  = in_array( $field['type'] ?? '', array( 'select', 'checkbox', 'text' ), true ) ? $field['type'] : 'select';
		$price = (float) ( $field['price'] ?? 0 );
		if ( '' === $label ) {
			continue;
		}
		$input_name = 'shadcn_cfg[' . $key . ']';
		echo '<div class="bcx-configurator__field">';
		if ( 'checkbox' === $type ) {
			$suffix = $price > 0 ? ' (+' . wp_strip_all_tags( wc_price( $price ) ) . ')' : '';
			echo '<label class="bcx-configurator__check"><input type="checkbox" name="' . esc_attr( $input_name ) . '" value="1" data-price="' . esc_attr( (string) $price ) . '" /> ' . esc_html( $label . $suffix ) . '</label>';
		} elseif ( 'text' === $type ) {
			$suffix = $price > 0 ? ' (+' . wp_strip_all_tags( wc_price( $price ) ) . ')' : '';
			echo '<label for="bcx-cfg-' . esc_attr( $key ) . '">' . esc_html( $label . $suffix ) . '</label>';
			echo '<input type="text" id="bcx-cfg-' . esc_attr( $key ) . '" name="' . esc_attr( $input_name ) . '" data-price="' . esc_attr( (string) $price ) . '" />';
		} else {
			echo '<label for="bcx-cfg-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
			echo '<select id="bcx-cfg-' . esc_attr( $key ) . '" name="' . esc_attr( $input_name ) . '">';
			echo '<option value="" data-price="0">' . esc_html__( 'None', 'shadcn-blocks' ) . '</option>';
			foreach ( (array) ( $field['options'] ?? array() ) as $opt ) {
				$oval   = sanitize_text_field( (string) ( $opt['value'] ?? $opt['label'] ?? '' ) );
				$olabel = sanitize_text_field( (string) ( $opt['label'] ?? $oval ) );
				$oprice = (float) ( $opt['price'] ?? 0 );
				$suffix = $oprice > 0 ? ' (+' . wp_strip_all_tags( wc_price( $oprice ) ) . ')' : '';
				echo '<option value="' . esc_attr( $oval ) . '" data-price="' . esc_attr( (string) $oprice ) . '">' . esc_html( $olabel . $suffix ) . '</option>';
			}
			echo '</select>';
		}
		echo '</div>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'shadcn_blocks_render_product_configurator', 15 );

/**
 * Attach validated configurator choices and price delta to cart item data.
 */
function shadcn_blocks_add_configurator_cart_item_data( array $cart_item_data, int $product_id ): array {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( empty( $_POST['shadcn_cfg'] ) || ! is_array( $_POST['shadcn_cfg'] ) ) {
		return $cart_item_data;
	}
	$fields = shadcn_blocks_get_product_configurator_fields( $product_id );
	if ( empty( $fields ) ) {
		return $cart_item_data;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$submitted = wp_unslash( $_POST['shadcn_cfg'] );
	$chosen    = array();
	$extra     = 0.0;

	foreach ( $fields as $idx => $field ) {
		$key   = sanitize_key( (string) ( $field['key'] ?? 'opt_' . $idx ) );
		$label = sanitize_text_field( (string) ( $field['label'] ?? '' ) );
		$type  = (string) ( $field['type'] ?? 'select' );
		if ( '' === $label || ! isset( $submitted[ $key ] ) ) {
			continue;
		}
		$val = sanitize_text_field( (string) $submitted[ $key ] );
		if ( '' === $val ) {
			continue;
		}
		if ( 'checkbox' === $type ) {
			$price    = max( 0.0, (float) ( $field['price'] ?? 0 ) );
			$extra   += $price;
			$chosen[] = array( 'label' => $label, 'value' => __( 'Yes', 'shadcn-blocks' ), 'price' => $price );
		} elseif ( 'text' === $type ) {
			$price    = max( 0.0, (float) ( $field['price'] ?? 0 ) );
			$extra   += $price;
			$chosen[] = array( 'label' => $label, 'value' => $val, 'price' => $price );
		} else {
			foreach ( (array) ( $field['options'] ?? array() ) as $opt ) {
				$oval = sanitize_text_field( (string) ( $opt['value'] ?? $opt['label'] ?? '' ) );
				if ( $oval === $val ) {
					$oprice   = max( 0.0, (float) ( $opt['price'] ?? 0 ) );
					$extra   += $oprice;
					$chosen[] = array( 'label' => $label, 'value' => sanitize_text_field( (string) ( $opt['label'] ?? $oval ) ), 'price' => $oprice );
					break;
				}
			}
		}
	}

	if ( ! empty( $chosen ) ) {
		$cart_item_data['shadcn_configurator']       = $chosen;
		$cart_item_data['shadcn_configurator_extra'] = $extra;
	}
	return $cart_item_data;
}
add_filter( 'woocommerce_add_cart_item_data', 'shadcn_blocks_add_configurator_cart_item_data', 20, 2 );

/**
 * Display configurator selections in Cart & Checkout.
 */
function shadcn_blocks_display_configurator_cart_data( array $item_data, array $cart_item ): array {
	if ( empty( $cart_item['shadcn_configurator'] ) || ! is_array( $cart_item['shadcn_configurator'] ) ) {
		return $item_data;
	}
	foreach ( $cart_item['shadcn_configurator'] as $row ) {
		$val = (string) ( $row['value'] ?? '' );
		if ( ! empty( $row['price'] ) && (float) $row['price'] > 0 ) {
			$val .= ' (+' . wp_strip_all_tags( wc_price( (float) $row['price'] ) ) . ')';
		}
		$item_data[] = array(
			'key'   => (string) ( $row['label'] ?? '' ),
			'value' => $val,
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'shadcn_blocks_display_configurator_cart_data', 20, 2 );

/**
 * Apply configurator price modifier to cart line items.
 *
 * @param WC_Cart $cart WooCommerce cart.
 */
function shadcn_blocks_apply_configurator_cart_prices( $cart ): void {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}
	if ( ! $cart instanceof WC_Cart ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		$extra = (float) ( $item['shadcn_configurator_extra'] ?? 0 );
		if ( $extra > 0 && isset( $item['data'] ) && $item['data'] instanceof WC_Product ) {
			$base = (float) $item['data']->get_price();
			$item['data']->set_price( $base + $extra );
		}
	}
}
add_action( 'woocommerce_before_calculate_totals', 'shadcn_blocks_apply_configurator_cart_prices', 25 );

/**
 * 6. Flux-Style Multi-Step Checkout body class & step indicator hook.
 */
function shadcn_blocks_multistep_checkout_body_class( array $classes ): array {
	$s = function_exists( 'shadcn_blocks_get_settings' ) ? shadcn_blocks_get_settings() : array();
	if ( ! empty( $s['wc_multistep_checkout'] ) && function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
		$classes[] = 'bcx-multistep-checkout';
	}
	return $classes;
}
add_filter( 'body_class', 'shadcn_blocks_multistep_checkout_body_class' );

/**
 * Render Flux-style 3-step checkout progress header above classic checkout form.
 */
function shadcn_blocks_render_multistep_checkout_nav(): void {
	$s = function_exists( 'shadcn_blocks_get_settings' ) ? shadcn_blocks_get_settings() : array();
	if ( empty( $s['wc_multistep_checkout'] ) ) {
		return;
	}
	echo '<nav class="bcx-checkout-steps" data-bcx-checkout-steps aria-label="' . esc_attr__( 'Checkout steps', 'shadcn-blocks' ) . '">';
	echo '<button type="button" class="bcx-checkout-steps__item is-active" data-step="1"><span>1</span> ' . esc_html__( 'Details', 'shadcn-blocks' ) . '</button>';
	echo '<button type="button" class="bcx-checkout-steps__item" data-step="2"><span>2</span> ' . esc_html__( 'Shipping &amp; Delivery', 'shadcn-blocks' ) . '</button>';
	echo '<button type="button" class="bcx-checkout-steps__item" data-step="3"><span>3</span> ' . esc_html__( 'Payment', 'shadcn-blocks' ) . '</button>';
	echo '</nav>';
}
add_action( 'woocommerce_before_checkout_form', 'shadcn_blocks_render_multistep_checkout_nav', 5 );
