<?php
/**
 * Uninstall handler.
 *
 * @package KBInteractiveLocationMap
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$settings = get_option( 'kbilm_settings', array() );
$delete_options = is_array( $settings ) && isset( $settings['delete_data_on_uninstall'] ) && 'yes' === $settings['delete_data_on_uninstall'];

if ( $delete_options ) {
	delete_option( 'kbilm_version' );
	delete_option( 'kbilm_settings' );
	delete_option( 'kbilm_location_fields' );
}

// Location posts and categories are intentionally preserved. They remain in the database if the plugin is reinstalled.
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_kbilm_%' OR option_name LIKE '_transient_timeout_kbilm_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
