<?php
/**
 * Uninstall routine for Shadcn WP Blocks.
 *
 * @package ShadcnBlocks
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'shadcn_blocks_settings' );
delete_option( 'shadcn_blocks_enabled_blocks' );
delete_option( 'shadcn_blocks_modules' );
delete_option( 'shadcn_blocks_jit_salt' );
delete_option( 'shadcn_blocks_form_configs' );
delete_option( 'shadcn_blocks_external_links_enabled' );

$shadcn_shop_kit_options = array(
	'shadcn_shop_kit_cart_notice',
	'shadcn_shop_kit_order_bump',
	'shadcn_shop_kit_atc_text',
	'shadcn_shop_kit_variation_price',
	'shadcn_shop_kit_swatches_enabled',
	'shadcn_shop_kit_snackbar_enabled',
	'shadcn_shop_kit_catalog_mode',
	'shadcn_shop_kit_show_variations',
	'shadcn_shop_kit_checkout_fields',
);
foreach ( $shadcn_shop_kit_options as $shadcn_opt ) {
	delete_option( $shadcn_opt );
}

global $wpdb;
if ( isset( $wpdb ) && $wpdb instanceof wpdb ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_shadcn_blocks_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_shadcn_blocks_' ) . '%',
			$wpdb->esc_like( '_transient_bcx_qcard_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_bcx_qcard_' ) . '%'
		)
	);
}
