<?php

namespace TameshkFlow\Database;

use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Schema {

	public static function connections_table(): string {
		global $wpdb;

		return $wpdb->prefix . 'tameshkflow_connections';
	}

	public static function logs_table(): string {
		global $wpdb;

		return $wpdb->prefix . 'tameshkflow_logs';
	}

	public static function create_tables(): void {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate   = $wpdb->get_charset_collate();
		$connections_table = self::connections_table();
		$logs_table        = self::logs_table();

		$sql_connections = "CREATE TABLE {$connections_table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(190) NOT NULL,
			event_key varchar(100) NOT NULL,
			webhook_url text NOT NULL,
			test_webhook_url text NULL,
			http_method varchar(10) NOT NULL DEFAULT 'POST',
			auth_type varchar(20) NOT NULL DEFAULT 'none',
			auth_credentials text NULL,
			custom_headers text NULL,
			is_active tinyint(1) NOT NULL DEFAULT 1,
			trigger_count bigint(20) unsigned NOT NULL DEFAULT 0,
			last_triggered_at datetime NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY event_key (event_key),
			KEY is_active (is_active)
		) {$charset_collate};";

		$sql_logs = "CREATE TABLE {$logs_table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			connection_id bigint(20) unsigned NOT NULL DEFAULT 0,
			connection_name varchar(190) NOT NULL DEFAULT '',
			event_key varchar(100) NOT NULL DEFAULT '',
			request_url text NOT NULL,
			http_method varchar(10) NOT NULL DEFAULT 'POST',
			status varchar(20) NOT NULL DEFAULT 'pending',
			response_code smallint(5) unsigned NOT NULL DEFAULT 0,
			duration_ms int(10) unsigned NOT NULL DEFAULT 0,
			request_payload longtext NULL,
			response_body longtext NULL,
			error_message text NULL,
			is_test tinyint(1) NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY connection_id (connection_id),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset_collate};";

		dbDelta( $sql_connections );
		dbDelta( $sql_logs );

		update_option( Options::DB_VERSION_OPTION, TAMESHKFLOW_DB_VERSION, false );
	}

	public static function maybe_upgrade(): void {
		$installed = (string) get_option( Options::DB_VERSION_OPTION, '' );

		if ( $installed !== TAMESHKFLOW_DB_VERSION ) {
			self::create_tables();
		}
	}

	public static function drop_tables(): void {
		global $wpdb;

		$connections = self::connections_table();
		$logs        = self::logs_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Explicit schema cleanup helper for custom plugin tables.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $logs ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Explicit schema cleanup helper for custom plugin tables.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $connections ) );
	}
}
