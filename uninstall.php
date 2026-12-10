<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! function_exists( 'tameshkflow_uninstall_site' ) ) {
	function tameshkflow_uninstall_site(): void {
		wp_clear_scheduled_hook( 'tameshkflow_cleanup_logs' );

		$settings = get_option( 'tameshkflow_settings', array() );

		if ( ! is_array( $settings ) || empty( $settings['delete_data_on_uninstall'] ) ) {
			return;
		}

		global $wpdb;

		$logs_table        = $wpdb->prefix . 'tameshkflow_logs';
		$connections_table = $wpdb->prefix . 'tameshkflow_connections';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Removing custom plugin table on uninstall when explicitly opted in.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $logs_table ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Removing custom plugin table on uninstall when explicitly opted in.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $connections_table ) );

		delete_option( 'tameshkflow_settings' );
		delete_option( 'tameshkflow_db_version' );
	}
}

if ( is_multisite() ) {
	$tameshkflow_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $tameshkflow_site_ids as $tameshkflow_site_id ) {
		switch_to_blog( (int) $tameshkflow_site_id );
		tameshkflow_uninstall_site();
		restore_current_blog();
	}
} else {
	tameshkflow_uninstall_site();
}
