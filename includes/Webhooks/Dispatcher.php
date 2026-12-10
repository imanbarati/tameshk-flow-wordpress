<?php

namespace TameshkFlow\Webhooks;

use TameshkFlow\Database\ConnectionRepository;
use TameshkFlow\Database\LogRepository;
use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Dispatcher {

	private ConnectionRepository $connections;
	private LogRepository $logs;

	public function __construct( ?ConnectionRepository $connections = null, ?LogRepository $logs = null ) {
		$this->connections = $connections ?? new ConnectionRepository();
		$this->logs        = $logs ?? new LogRepository();
	}

	public function dispatch_event( string $event_key, array $data ): void {
		$matches = $this->connections->find_active_by_event( $event_key );

		if ( $matches === array() ) {
			return;
		}

		$payload = array_merge(
			array(
				'event'        => $event_key,
				'is_test'      => false,
				'triggered_at' => gmdate( 'c' ),
				'site'         => array(
					'name' => get_bloginfo( 'name' ),
					'url'  => home_url(),
				),
			),
			$data
		);

		foreach ( $matches as $connection ) {
			$this->send( $connection, $payload, false );
		}
	}

	public function send_test( int $connection_id ): array {
		$connection = $this->connections->find( $connection_id );

		if ( $connection === null ) {
			return array(
				'success' => false,
				'error'   => __( 'Automation connection not found.', 'tameshk-flow' ),
			);
		}

		$payload = EventRegistry::sample_payload( (string) $connection['event_key'] );

		return $this->send( $connection, $payload, true );
	}

	public function retry_log( int $log_id ): array {
		$log = $this->logs->find( $log_id );

		if ( $log === null ) {
			return array(
				'success' => false,
				'error'   => __( 'Log record not found.', 'tameshk-flow' ),
			);
		}

		$connection = $this->connections->find( (int) $log['connection_id'] );

		if ( $connection === null ) {
			return array(
				'success' => false,
				'error'   => __( 'Original automation no longer exists.', 'tameshk-flow' ),
			);
		}

		$raw_payload = (string) $log['request_payload'];
		$decoded     = json_decode( $raw_payload, true );
		if ( ! is_array( $decoded ) ) {
			if ( $raw_payload !== '' ) {
				return array(
					'success' => false,
					'error'   => __( 'Original request payload could not be decoded for retry.', 'tameshk-flow' ),
				);
			}
			$decoded = EventRegistry::sample_payload( (string) $log['event_key'] );
		}

		return $this->send( $connection, $decoded, ! empty( $log['is_test'] ) );
	}

	public function send( array $connection, array $payload, bool $is_test = false ): array {
		$url = $is_test && ! empty( $connection['test_webhook_url'] )
			? (string) $connection['test_webhook_url']
			: (string) $connection['webhook_url'];

		if ( $url === '' || ! Options::is_valid_http_url( $url ) ) {
			return array(
				'success' => false,
				'error'   => __( 'Webhook URL is empty or invalid.', 'tameshk-flow' ),
			);
		}

		$method  = strtoupper( (string) ( $connection['http_method'] ?? 'POST' ) );
		$timeout = max( 5, min( 60, absint( Options::get( 'request_timeout', 15 ) ) ) );

		$headers = array(
			'Accept'              => 'application/json',
			'User-Agent'          => 'TameshkFlow-WordPress/' . TAMESHKFLOW_VERSION,
			'X-TameshkFlow-Event' => (string) ( $connection['event_key'] ?? '' ),
			'X-TameshkFlow-Site'  => home_url(),
		);
		if ( $method !== 'GET' ) {
			$headers['Content-Type'] = 'application/json; charset=utf-8';
		}

		$custom_headers = is_array( $connection['headers_parsed'] ?? null ) ? $connection['headers_parsed'] : array();
		foreach ( $custom_headers as $h_key => $h_val ) {
			$headers[ $h_key ] = $h_val;
		}

		$auth_type = (string) ( $connection['auth_type'] ?? 'none' );
		$auth_data = is_array( $connection['auth_data'] ?? null ) ? $connection['auth_data'] : array();

		if ( $auth_type === 'bearer' && ! empty( $auth_data['token'] ) ) {
			$headers['Authorization'] = 'Bearer ' . (string) $auth_data['token'];
		} elseif ( $auth_type === 'basic' && ! empty( $auth_data['username'] ) ) {
			$encoded_creds            = base64_encode( (string) $auth_data['username'] . ':' . (string) ( $auth_data['password'] ?? '' ) );
			$headers['Authorization'] = 'Basic ' . $encoded_creds;
		}

		$json_body    = (string) wp_json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		$request_url  = $url;
		$request_args = array(
			'method'      => $method,
			'timeout'     => $timeout,
			'redirection' => 2,
			'blocking'    => true,
			'headers'     => $headers,
		);

		if ( $method === 'GET' ) {
			$request_url = add_query_arg(
				array(
					'event'   => rawurlencode( (string) ( $payload['event'] ?? '' ) ),
					'is_test' => $is_test ? '1' : '0',
				),
				$url
			);
		} else {
			$request_args['body'] = $json_body;
		}

		$start    = microtime( true );
		$response = wp_remote_request( $request_url, $request_args );
		$duration = max( 1, (int) round( ( microtime( true ) - $start ) * 1000 ) );

		$success       = false;
		$response_code = 0;
		$response_body = '';
		$error_message = '';

		if ( is_wp_error( $response ) ) {
			$error_message = $response->get_error_message();
		} else {
			$response_code = (int) wp_remote_retrieve_response_code( $response );
			$response_body = mb_substr( (string) wp_remote_retrieve_body( $response ), 0, 65000 );
			$success       = $response_code >= 200 && $response_code < 300;

			if ( ! $success ) {
				$error_message = sprintf(
					/* translators: %d: HTTP status code returned by the remote webhook endpoint. */
					__( 'Remote endpoint responded with HTTP %d.', 'tameshk-flow' ),
					$response_code
				);
			}
		}

		if ( ! $is_test && ! empty( $connection['id'] ) ) {
			$this->connections->record_trigger( (int) $connection['id'] );
		}

		if ( $is_test || ! empty( Options::get( 'enable_logs', 1 ) ) ) {
			$this->logs->create(
				array(
					'connection_id'   => (int) ( $connection['id'] ?? 0 ),
					'connection_name' => (string) ( $connection['name'] ?? '' ),
					'event_key'       => (string) ( $connection['event_key'] ?? '' ),
					'request_url'     => $request_url,
					'http_method'     => $method,
					'status'          => $success ? 'success' : 'failed',
					'response_code'   => $response_code,
					'duration_ms'     => $duration,
					'request_payload' => $json_body,
					'response_body'   => $response_body,
					'error_message'   => $error_message,
					'is_test'         => $is_test ? 1 : 0,
				)
			);
		}

		return array(
			'success'       => $success,
			'response_code' => $response_code,
			'duration_ms'   => $duration,
			'error'         => $error_message,
		);
	}
}
