<?php

namespace TameshkFlow\Frontend;

use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ChatProxy {

	private const RATE_LIMIT_MAX = 20;
	private const RATE_LIMIT_WINDOW = 60;

	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes(): void {
		register_rest_route(
			'tameshk-flow/v1',
			'/chat',
			array(
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_message' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'chatInput' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_textarea_field',
					),
					'sessionId' => array(
						'required'          => false,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	public function handle_message( \WP_REST_Request $request ): \WP_REST_Response|\WP_Error {
		if ( empty( Options::get( 'chat_enabled', 0 ) ) ) {
			return new \WP_Error(
				'tameshkflow_chat_disabled',
				__( 'Chat widget is not active.', 'tameshk-flow' ),
				array( 'status' => 403 )
			);
		}

		if ( Options::get( 'chat_widget_mode', 'embed' ) !== 'native' ) {
			return new \WP_Error(
				'tameshkflow_chat_proxy_disabled',
				__( 'Native chat proxy is not enabled.', 'tameshk-flow' ),
				array( 'status' => 403 )
			);
		}

		$chat_url = trim( (string) Options::get( 'chat_webhook_url', '' ) );
		if ( ! Options::is_valid_http_url( $chat_url ) ) {
			return new \WP_Error(
				'tameshkflow_chat_unconfigured',
				__( 'Chat endpoint is not configured.', 'tameshk-flow' ),
				array( 'status' => 503 )
			);
		}

		if ( $this->is_rate_limited() ) {
			return new \WP_Error(
				'tameshkflow_rate_limited',
				__( 'Too many messages. Please wait a moment before trying again.', 'tameshk-flow' ),
				array( 'status' => 429 )
			);
		}

		$message = trim( (string) $request->get_param( 'chatInput' ) );
		if ( $message === '' ) {
			return new \WP_Error(
				'tameshkflow_empty_message',
				__( 'Message cannot be empty.', 'tameshk-flow' ),
				array( 'status' => 400 )
			);
		}

		$message = mb_substr( $message, 0, 4000 );

		$raw_session = trim( (string) $request->get_param( 'sessionId' ) );
		$session_id  = preg_replace( '/[^a-zA-Z0-9_\-]/', '', $raw_session );
		if ( ! is_string( $session_id ) || $session_id === '' ) {
			$session_id = wp_generate_uuid4();
		} else {
			$session_id = substr( $session_id, 0, 100 );
		}

		$timeout = max( 30, min( 60, absint( Options::get( 'request_timeout', 15 ) ) ) );

		$response = wp_remote_post(
			$chat_url,
			array(
				'timeout'     => $timeout,
				'redirection' => 2,
				'headers'     => array(
					'Content-Type' => 'application/json; charset=utf-8',
					'Accept'       => 'application/json',
					'User-Agent'   => 'TameshkFlow-WordPress/' . TAMESHKFLOW_VERSION,
				),
				'body'        => (string) wp_json_encode(
					array(
						'chatInput' => $message,
						'sessionId' => $session_id,
					),
					JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return new \WP_Error(
				'tameshkflow_chat_connection',
				__( 'Could not connect to the AI assistant.', 'tameshk-flow' ),
				array( 'status' => 502 )
			);
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = trim( (string) wp_remote_retrieve_body( $response ) );

		if ( $code < 200 || $code >= 300 ) {
			return new \WP_Error(
				'tameshkflow_chat_remote_error',
				__( 'The AI assistant returned an error. Please try again.', 'tameshk-flow' ),
				array( 'status' => 502 )
			);
		}

		$reply = $this->extract_reply( $body );

		if ( $reply === '' ) {
			$reply = __( 'Your message was received.', 'tameshk-flow' );
		}

		return new \WP_REST_Response(
			array(
				'reply'     => $reply,
				'sessionId' => $session_id,
			),
			200
		);
	}

	private function extract_reply( string $body ): string {
		if ( $body === '' ) {
			return '';
		}

		$decoded = json_decode( $body, true );
		if ( ! is_array( $decoded ) ) {
			return wp_strip_all_tags( $body );
		}

		$keys = array( 'reply', 'response', 'text', 'output', 'message' );

		foreach ( $keys as $key ) {
			if ( isset( $decoded[ $key ] ) && is_string( $decoded[ $key ] ) && trim( $decoded[ $key ] ) !== '' ) {
				return trim( $decoded[ $key ] );
			}
		}

		if ( isset( $decoded['data'] ) && is_array( $decoded['data'] ) ) {
			foreach ( $keys as $key ) {
				if ( isset( $decoded['data'][ $key ] ) && is_string( $decoded['data'][ $key ] ) && trim( $decoded['data'][ $key ] ) !== '' ) {
					return trim( $decoded['data'][ $key ] );
				}
			}
		}

		return '';
	}

	private function is_rate_limited(): bool {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key = 'tameshkflow_chat_rl_' . md5( $ip );

		$now  = time();
		$data = get_transient( $key );

		if ( is_array( $data ) && isset( $data['count'], $data['reset_at'] ) && (int) $data['reset_at'] > $now ) {
			$count    = (int) $data['count'];
			$reset_at = (int) $data['reset_at'];
			if ( $count >= self::RATE_LIMIT_MAX ) {
				return true;
			}

			set_transient(
				$key,
				array(
					'count'    => $count + 1,
					'reset_at' => $reset_at,
				),
				max( 1, $reset_at - $now )
			);

			return false;
		}

		set_transient(
			$key,
			array(
				'count'    => 1,
				'reset_at' => $now + self::RATE_LIMIT_WINDOW,
			),
			self::RATE_LIMIT_WINDOW
		);

		return false;
	}
}
