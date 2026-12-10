<?php

namespace TameshkFlow\Database;

use TameshkFlow\Crypto;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ConnectionRepository {

	private const CACHE_GROUP = 'tameshkflow';

	public function all(): array {
		global $wpdb;

		$cache_key = 'connections_all_' . $this->cache_version();
		$rows      = wp_cache_get( $cache_key, self::CACHE_GROUP );

		if ( ! is_array( $rows ) ) {
			$table = Schema::connections_table();
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Querying custom plugin connections table with object caching.
			$rows = $wpdb->get_results(
				$wpdb->prepare( 'SELECT * FROM %i ORDER BY id DESC', $table ),
				ARRAY_A
			);

			if ( ! is_array( $rows ) ) {
				$rows = array();
			}

			wp_cache_set( $cache_key, $rows, self::CACHE_GROUP, 300 );
		}

		return array_map( array( $this, 'hydrate' ), $rows );
	}

	public function find( int $id ): ?array {
		global $wpdb;

		$cache_key = 'connection_' . $id . '_' . $this->cache_version();
		$row       = wp_cache_get( $cache_key, self::CACHE_GROUP );

		if ( $row === false ) {
			$table = Schema::connections_table();
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Querying custom plugin connections table with object caching.
			$row = $wpdb->get_row(
				$wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', $table, $id ),
				ARRAY_A
			);

			wp_cache_set( $cache_key, is_array( $row ) ? $row : null, self::CACHE_GROUP, 300 );
		}

		return is_array( $row ) ? $this->hydrate( $row ) : null;
	}

	public function find_active_by_event( string $event_key ): array {
		global $wpdb;

		$cache_key = 'connections_active_' . md5( $event_key ) . '_' . $this->cache_version();
		$rows      = wp_cache_get( $cache_key, self::CACHE_GROUP );

		if ( ! is_array( $rows ) ) {
			$table = Schema::connections_table();
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Querying active connections from custom plugin table with object caching.
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i WHERE event_key = %s AND is_active = 1 ORDER BY id ASC',
					$table,
					$event_key
				),
				ARRAY_A
			);

			if ( ! is_array( $rows ) ) {
				$rows = array();
			}

			wp_cache_set( $cache_key, $rows, self::CACHE_GROUP, 300 );
		}

		return array_map( array( $this, 'hydrate' ), $rows );
	}

	public function create( array $data ): int {
		global $wpdb;

		$now     = current_time( 'mysql', true );
		$encoded = $this->encode_payload( $data );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Inserting into custom plugin connections table.
		$inserted = $wpdb->insert(
			Schema::connections_table(),
			array(
				'name'             => $encoded['name'],
				'event_key'        => $encoded['event_key'],
				'webhook_url'      => $encoded['webhook_url'],
				'test_webhook_url' => $encoded['test_webhook_url'],
				'http_method'      => $encoded['http_method'],
				'auth_type'        => $encoded['auth_type'],
				'auth_credentials' => $encoded['auth_credentials'],
				'custom_headers'   => $encoded['custom_headers'],
				'is_active'        => $encoded['is_active'],
				'trigger_count'    => 0,
				'created_at'       => $now,
				'updated_at'       => $now,
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s' )
		);

		if ( $inserted === false ) {
			return 0;
		}

		$this->invalidate_cache();

		return (int) $wpdb->insert_id;
	}

	public function update( int $id, array $data ): bool {
		global $wpdb;

		$existing = $this->find( $id );
		if ( $existing === null ) {
			return false;
		}

		$encoded = $this->encode_payload( $data, $existing );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Updating custom plugin connections table and invalidating cache immediately after.
		$updated = $wpdb->update(
			Schema::connections_table(),
			array(
				'name'             => $encoded['name'],
				'event_key'        => $encoded['event_key'],
				'webhook_url'      => $encoded['webhook_url'],
				'test_webhook_url' => $encoded['test_webhook_url'],
				'http_method'      => $encoded['http_method'],
				'auth_type'        => $encoded['auth_type'],
				'auth_credentials' => $encoded['auth_credentials'],
				'custom_headers'   => $encoded['custom_headers'],
				'is_active'        => $encoded['is_active'],
				'updated_at'       => current_time( 'mysql', true ),
			),
			array( 'id' => $id ),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s' ),
			array( '%d' )
		);

		$this->invalidate_cache();

		return $updated !== false;
	}

	public function set_active( int $id, bool $active ): bool {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Updating connection active status in custom plugin table and invalidating cache.
		$updated = $wpdb->update(
			Schema::connections_table(),
			array(
				'is_active'  => $active ? 1 : 0,
				'updated_at' => current_time( 'mysql', true ),
			),
			array( 'id' => $id ),
			array( '%d', '%s' ),
			array( '%d' )
		);

		$this->invalidate_cache();

		return $updated !== false;
	}

	public function delete( int $id ): bool {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Deleting row from custom plugin connections table and invalidating cache.
		$deleted = $wpdb->delete(
			Schema::connections_table(),
			array( 'id' => $id ),
			array( '%d' )
		);

		$this->invalidate_cache();

		return $deleted !== false;
	}

	public function record_trigger( int $id ): void {
		global $wpdb;

		$table = Schema::connections_table();
		$now   = current_time( 'mysql', true );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Atomic counter increment in custom plugin connections table with cache invalidation.
		$wpdb->query(
			$wpdb->prepare(
				'UPDATE %i SET trigger_count = trigger_count + 1, last_triggered_at = %s WHERE id = %d',
				$table,
				$now,
				$id
			)
		);

		$this->invalidate_cache();
	}

	private function cache_version(): int {
		$ver = wp_cache_get( 'connections_ver', self::CACHE_GROUP );

		return is_numeric( $ver ) ? (int) $ver : 1;
	}

	private function invalidate_cache(): void {
		wp_cache_set( 'connections_ver', $this->cache_version() + 1, self::CACHE_GROUP, 3600 );
		wp_cache_delete( 'dashboard_stats', self::CACHE_GROUP );
	}

	public static function derive_urls( string $raw_url ): array {
		$clean = esc_url_raw( trim( $raw_url ) );

		if ( $clean === '' ) {
			return array(
				'production' => '',
				'test'       => '',
			);
		}

		if ( preg_match( '#/webhook(?:-test)?/#i', $clean ) ) {
			return array(
				'production' => (string) preg_replace( '#/webhook(?:-test)?/#i', '/webhook/', $clean, 1 ),
				'test'       => (string) preg_replace( '#/webhook(?:-test)?/#i', '/webhook-test/', $clean, 1 ),
			);
		}

		return array(
			'production' => $clean,
			'test'       => $clean,
		);
	}

	private function encode_payload( array $data, ?array $existing = null ): array {
		$methods = array( 'POST', 'GET', 'PUT', 'PATCH', 'DELETE' );
		$method  = strtoupper( sanitize_key( (string) ( $data['http_method'] ?? 'POST' ) ) );
		if ( ! in_array( $method, $methods, true ) ) {
			$method = 'POST';
		}

		$auth_types = array( 'none', 'bearer', 'basic' );
		$auth_type  = sanitize_key( (string) ( $data['auth_type'] ?? 'none' ) );
		if ( ! in_array( $auth_type, $auth_types, true ) ) {
			$auth_type = 'none';
		}

		$existing_auth = is_array( $existing['auth_data'] ?? null ) ? $existing['auth_data'] : array();
		$auth_data     = array();

		if ( $auth_type === 'bearer' ) {
			$token              = trim( (string) ( $data['bearer_token'] ?? '' ) );
			$auth_data['token'] = $token !== '' ? $token : (string) ( $existing_auth['token'] ?? '' );
		} elseif ( $auth_type === 'basic' ) {
			$user                  = trim( (string) ( $data['basic_username'] ?? '' ) );
			$pass                  = (string) ( $data['basic_password'] ?? '' );
			$auth_data['username'] = $user;
			$auth_data['password'] = $pass !== '' ? $pass : (string) ( $existing_auth['password'] ?? '' );
		}

		$encrypted_auth = $auth_data !== array()
			? Crypto::encrypt( (string) wp_json_encode( $auth_data ) )
			: '';

		$headers = $this->sanitize_headers( $data['custom_headers'] ?? array() );
		$urls    = self::derive_urls( (string) ( $data['webhook_url'] ?? '' ) );

		return array(
			'name'             => sanitize_text_field( (string) ( $data['name'] ?? '' ) ),
			'event_key'        => sanitize_text_field( (string) ( $data['event_key'] ?? '' ) ),
			'webhook_url'      => $urls['production'],
			'test_webhook_url' => $urls['test'],
			'http_method'      => $method,
			'auth_type'        => $auth_type,
			'auth_credentials' => $encrypted_auth,
			'custom_headers'   => $headers !== array() ? (string) wp_json_encode( $headers ) : '',
			'is_active'        => ! empty( $data['is_active'] ) ? 1 : 0,
		);
	}

	private function sanitize_headers( mixed $raw ): array {
		$clean = array();

		if ( is_string( $raw ) ) {
			$lines = preg_split( '/\r\n|\r|\n/', trim( $raw ) );
			if ( is_array( $lines ) ) {
				foreach ( $lines as $line ) {
					if ( ! str_contains( $line, ':' ) ) {
						continue;
					}
					list( $k, $v ) = explode( ':', $line, 2 );
					$key           = preg_replace( '/[^A-Za-z0-9\-_]/', '', trim( $k ) );
					$val           = trim( str_replace( array( "\r", "\n" ), '', $v ) );
					if ( is_string( $key ) && $key !== '' ) {
						$clean[ $key ] = $val;
					}
				}
			}

			return $clean;
		}

		if ( is_array( $raw ) ) {
			foreach ( $raw as $k => $v ) {
				$key = preg_replace( '/[^A-Za-z0-9\-_]/', '', trim( (string) $k ) );
				$val = trim( str_replace( array( "\r", "\n" ), '', (string) $v ) );
				if ( is_string( $key ) && $key !== '' ) {
					$clean[ $key ] = $val;
				}
			}
		}

		return $clean;
	}

	private function hydrate( array $row ): array {
		$row['id']            = (int) ( $row['id'] ?? 0 );
		$row['is_active']     = (int) ( $row['is_active'] ?? 0 );
		$row['trigger_count'] = (int) ( $row['trigger_count'] ?? 0 );

		$decrypted = ! empty( $row['auth_credentials'] ) ? Crypto::decrypt( (string) $row['auth_credentials'] ) : '';
		$auth      = $decrypted !== '' ? json_decode( $decrypted, true ) : array();

		$row['auth_data'] = is_array( $auth ) ? $auth : array();

		$headers               = ! empty( $row['custom_headers'] ) ? json_decode( (string) $row['custom_headers'], true ) : array();
		$row['headers_parsed'] = is_array( $headers ) ? $headers : array();

		return $row;
	}
}
