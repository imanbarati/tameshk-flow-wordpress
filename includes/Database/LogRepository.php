<?php

namespace TameshkFlow\Database;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LogRepository {

	public function list_logs( int $page = 1, int $per_page = 20, string $status = '', int $connection_id = 0 ): array {
		global $wpdb;

		$table    = Schema::logs_table();
		$page     = max( 1, $page );
		$per_page = max( 1, min( 100, $per_page ) );
		$offset   = ( $page - 1 ) * $per_page;

		$allowed_statuses = array( 'success', 'failed' );
		$clean_status     = in_array( $status, $allowed_statuses, true ) ? $status : '';

		if ( $clean_status !== '' && $connection_id > 0 ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log count from custom plugin logs table.
			$total = (int) $wpdb->get_var(
				$wpdb->prepare(
					'SELECT COUNT(*) FROM %i WHERE status = %s AND connection_id = %d',
					$table,
					$clean_status,
					$connection_id
				)
			);
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log rows from custom plugin logs table.
			$items = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i WHERE status = %s AND connection_id = %d ORDER BY id DESC LIMIT %d OFFSET %d',
					$table,
					$clean_status,
					$connection_id,
					$per_page,
					$offset
				),
				ARRAY_A
			);
		} elseif ( $clean_status !== '' ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log count from custom plugin logs table.
			$total = (int) $wpdb->get_var(
				$wpdb->prepare(
					'SELECT COUNT(*) FROM %i WHERE status = %s',
					$table,
					$clean_status
				)
			);
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log rows from custom plugin logs table.
			$items = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i WHERE status = %s ORDER BY id DESC LIMIT %d OFFSET %d',
					$table,
					$clean_status,
					$per_page,
					$offset
				),
				ARRAY_A
			);
		} elseif ( $connection_id > 0 ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log count from custom plugin logs table.
			$total = (int) $wpdb->get_var(
				$wpdb->prepare(
					'SELECT COUNT(*) FROM %i WHERE connection_id = %d',
					$table,
					$connection_id
				)
			);
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log rows from custom plugin logs table.
			$items = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i WHERE connection_id = %d ORDER BY id DESC LIMIT %d OFFSET %d',
					$table,
					$connection_id,
					$per_page,
					$offset
				),
				ARRAY_A
			);
		} else {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log count from custom plugin logs table.
			$total = (int) $wpdb->get_var(
				$wpdb->prepare( 'SELECT COUNT(*) FROM %i', $table )
			);
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Paginated log rows from custom plugin logs table.
			$items = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i ORDER BY id DESC LIMIT %d OFFSET %d',
					$table,
					$per_page,
					$offset
				),
				ARRAY_A
			);
		}

		return array(
			'items' => is_array( $items ) ? $items : array(),
			'total' => $total,
			'page'  => $page,
			'pages' => max( 1, (int) ceil( $total / $per_page ) ),
		);
	}

	public function find( int $id ): ?array {
		global $wpdb;

		$table = Schema::logs_table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Single log inspection query from custom plugin logs table.
		$row = $wpdb->get_row(
			$wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', $table, $id ),
			ARRAY_A
		);

		return is_array( $row ) ? $row : null;
	}

	public function create( array $data ): int {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Inserting execution log row into custom plugin table.
		$inserted = $wpdb->insert(
			Schema::logs_table(),
			array(
				'connection_id'   => absint( $data['connection_id'] ?? 0 ),
				'connection_name' => sanitize_text_field( (string) ( $data['connection_name'] ?? '' ) ),
				'event_key'       => sanitize_text_field( (string) ( $data['event_key'] ?? '' ) ),
				'request_url'     => esc_url_raw( (string) ( $data['request_url'] ?? '' ) ),
				'http_method'     => strtoupper( sanitize_key( (string) ( $data['http_method'] ?? 'POST' ) ) ),
				'status'          => sanitize_key( (string) ( $data['status'] ?? 'failed' ) ),
				'response_code'   => absint( $data['response_code'] ?? 0 ),
				'duration_ms'     => absint( $data['duration_ms'] ?? 0 ),
				'request_payload' => (string) ( $data['request_payload'] ?? '' ),
				'response_body'   => (string) ( $data['response_body'] ?? '' ),
				'error_message'   => sanitize_text_field( (string) ( $data['error_message'] ?? '' ) ),
				'is_test'         => ! empty( $data['is_test'] ) ? 1 : 0,
				'created_at'      => current_time( 'mysql', true ),
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%d', '%s' )
		);

		if ( $inserted === false ) {
			return 0;
		}

		wp_cache_delete( 'dashboard_stats', 'tameshkflow' );

		return (int) $wpdb->insert_id;
	}

	public function delete( int $id ): bool {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Deleting single log entry from custom plugin table.
		$deleted = $wpdb->delete(
			Schema::logs_table(),
			array( 'id' => $id ),
			array( '%d' )
		);

		wp_cache_delete( 'dashboard_stats', 'tameshkflow' );

		return $deleted !== false;
	}

	public function clear_all(): void {
		global $wpdb;

		$table = Schema::logs_table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Clearing all rows from custom plugin logs table.
		$wpdb->query( $wpdb->prepare( 'DELETE FROM %i', $table ) );

		wp_cache_delete( 'dashboard_stats', 'tameshkflow' );
	}
}
