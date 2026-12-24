<?php
/**
 * Uninstall routine for Shadcn Basecoat Blocks.
 *
 * @package ShadcnBlocks
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'shadcn_blocks_settings' );
delete_option( 'shadcn_blocks_enabled_blocks' );
delete_option( 'shadcn_blocks_modules' );
delete_option( 'shadcn_blocks_jit_salt' );
delete_option( 'shadcn_blocks_form_configs' );

global $wpdb;
if ( isset( $wpdb ) && $wpdb instanceof wpdb ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_shadcn_blocks_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_shadcn_blocks_' ) . '%'
		)
	);
}
