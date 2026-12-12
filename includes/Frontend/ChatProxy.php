<?php

namespace TameshkFlow\Frontend;

use TameshkFlow\Crypto;
use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class ChatProxy {
	private const RATE_LIMIT_MAX = 20;
	private const RATE_LIMIT_WINDOW = 60;

	public function register(): void { add_action( 'rest_api_init', array( $this, 'register_routes' ) ); }

	public function register_routes(): void {
		$route_args = array(
			'methods' => \WP_REST_Server::CREATABLE,
			'callback' => array( $this, 'handle_message' ),
			'permission_callback' => '__return_true',
			'args' => array(
				'chatInput' => array( 'required' => true, 'type' => 'string', 'sanitize_callback' => 'sanitize_textarea_field' ),
				'sessionId' => array( 'required' => false, 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ),
				'messages' => array( 'required' => false, 'type' => 'array' ),
			),
		) );
		register_rest_route( 'flowbridge/v1', '/chat', $route_args );
		register_rest_route( 'tameshk-flow/v1', '/chat', $route_args );
	}

	public function handle_message( \WP_REST_Request $request ): \WP_REST_Response|\WP_Error {
		if ( empty( Options::get( 'chat_enabled', 0 ) ) || Options::get( 'chat_widget_mode', 'embed' ) !== 'native' ) {
			return new \WP_Error( 'flowbridge_chat_disabled', __( 'The AI chat widget is not active.', 'tameshk-flow' ), array( 'status' => 403 ) );
		}
		if ( $this->is_rate_limited() ) { return new \WP_Error( 'flowbridge_rate_limited', __( 'Too many messages. Please wait before trying again.', 'tameshk-flow' ), array( 'status' => 429 ) ); }
		$message = mb_substr( trim( (string) $request->get_param( 'chatInput' ) ), 0, 4000 );
		if ( $message === '' ) { return new \WP_Error( 'flowbridge_empty_message', __( 'Message cannot be empty.', 'tameshk-flow' ), array( 'status' => 400 ) ); }
		$session = preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $request->get_param( 'sessionId' ) );
		$session = is_string( $session ) && $session !== '' ? substr( $session, 0, 100 ) : wp_generate_uuid4();
		$history = $request->get_param( 'messages' );
		$history = is_array( $history ) ? array_slice( $history, -20 ) : array();
		return Options::get( 'chat_provider', 'webhook' ) === 'local_openai'
			? $this->local_chat( $message, $session, $history )
			: $this->webhook_chat( $message, $session );
	}

	private function local_chat( string $message, string $session, array $history = array() ): \WP_REST_Response|\WP_Error {
		$base = untrailingslashit( trim( (string) Options::get( 'chat_base_url', 'http://127.0.0.1:11434/v1' ) ) );
		$model = trim( (string) Options::get( 'chat_model', 'llama3.2' ) );
		if ( ! Options::is_valid_http_url( $base ) || $model === '' ) {
			return new \WP_Error( 'flowbridge_ai_unconfigured', __( 'Set a valid AI server URL and model in widget settings.', 'tameshk-flow' ), array( 'status' => 503 ) );
		}
		$url = preg_match( '#/chat/completions$#i', $base ) ? $base : $base . '/chat/completions';
		$key = Crypto::decrypt( (string) Options::get( 'chat_api_key', '' ) );
		$headers = array( 'Content-Type' => 'application/json', 'Accept' => 'application/json', 'User-Agent' => 'FlowBridge-WordPress/' . TAMESHKFLOW_VERSION );
		if ( $key !== '' ) { $headers['Authorization'] = 'Bearer ' . $key; }
		$response = wp_remote_post( $url, array(
			'timeout' => max( 60, min( 180, absint( Options::get( 'request_timeout', 60 ) ) ) ),
			'redirection' => 0,
			'headers' => $headers,
			'body' => wp_json_encode( array( 'model' => $model, 'messages' => $this->sanitize_history( $history, $message ), 'stream' => false ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
		) );
		if ( is_wp_error( $response ) ) {
			return new \WP_Error( 'flowbridge_ai_connection', __( 'Cannot reach the AI server from WordPress. Check the server address and that the model server is running.', 'tameshk-flow' ), array( 'status' => 502 ) );
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( $code < 200 || $code >= 300 || ! is_array( $data ) ) {
			return new \WP_Error( 'flowbridge_ai_error', __( 'The AI server returned an error. Verify the model ID, API key and endpoint.', 'tameshk-flow' ), array( 'status' => 502 ) );
		}
		$reply = $data['choices'][0]['message']['content'] ?? '';
		if ( is_array( $reply ) ) { $reply = implode( "\n", array_map( static fn( $p ) => is_array( $p ) ? (string) ( $p['text'] ?? '' ) : '', $reply ) ); }
		if ( ! is_string( $reply ) || trim( $reply ) === '' ) { return new \WP_Error( 'flowbridge_ai_empty', __( 'The AI server returned an empty response.', 'tameshk-flow' ), array( 'status' => 502 ) ); }
		return new \WP_REST_Response( array( 'reply' => trim( $reply ), 'sessionId' => $session ), 200 );
	}

	private function sanitize_history( array $history, string $current_message ): array {
		$messages = array();
		foreach ( $history as $item ) {
			if ( ! is_array( $item ) ) { continue; }
			$role = isset( $item['role'] ) ? sanitize_key( (string) $item['role'] ) : '';
			$content = isset( $item['content'] ) ? mb_substr( sanitize_textarea_field( (string) $item['content'] ), 0, 4000 ) : '';
			if ( in_array( $role, array( 'user', 'assistant' ), true ) && $content !== '' ) {
				$messages[] = array( 'role' => $role, 'content' => $content );
			}
		}
		if ( empty( $messages ) || $messages[ count( $messages ) - 1 ]['role'] !== 'user' || $messages[ count( $messages ) - 1 ]['content'] !== $current_message ) {
			$messages[] = array( 'role' => 'user', 'content' => $current_message );
		}
		return array_slice( $messages, -20 );
	}

	private function webhook_chat( string $message, string $session ): \WP_REST_Response|\WP_Error {
		$url = trim( (string) Options::get( 'chat_webhook_url', '' ) );
		if ( ! Options::is_valid_http_url( $url ) ) { return new \WP_Error( 'flowbridge_webhook_unconfigured', __( 'Set a valid chat webhook URL.', 'tameshk-flow' ), array( 'status' => 503 ) ); }
		$response = wp_remote_post( $url, array(
			'timeout' => max( 30, min( 120, absint( Options::get( 'request_timeout', 60 ) ) ) ),
			'redirection' => 2,
			'headers' => array( 'Content-Type' => 'application/json', 'Accept' => 'application/json', 'User-Agent' => 'FlowBridge-WordPress/' . TAMESHKFLOW_VERSION ),
			'body' => wp_json_encode( array( 'chatInput' => $message, 'sessionId' => $session ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
		) );
		if ( is_wp_error( $response ) ) { return new \WP_Error( 'flowbridge_webhook_connection', __( 'Could not connect to the configured chat webhook.', 'tameshk-flow' ), array( 'status' => 502 ) ); }
		$code = (int) wp_remote_retrieve_response_code( $response );
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( $code < 200 || $code >= 300 ) { return new \WP_Error( 'flowbridge_webhook_error', __( 'The chat webhook returned an error.', 'tameshk-flow' ), array( 'status' => 502 ) ); }
		$reply = '';
		if ( is_array( $data ) ) {
			foreach ( array( 'reply', 'response', 'text', 'output', 'message' ) as $field ) {
				if ( isset( $data[ $field ] ) && is_string( $data[ $field ] ) ) { $reply = trim( $data[ $field ] ); break; }
			}
			if ( $reply === '' && isset( $data['data'] ) && is_array( $data['data'] ) ) {
				foreach ( array( 'reply', 'response', 'text', 'output', 'message' ) as $field ) { if ( isset( $data['data'][ $field ] ) && is_string( $data['data'][ $field ] ) ) { $reply = trim( $data['data'][ $field ] ); break; } }
			}
		} else { $reply = wp_strip_all_tags( (string) wp_remote_retrieve_body( $response ) ); }
		return new \WP_REST_Response( array( 'reply' => $reply !== '' ? $reply : __( 'Your message was received.', 'tameshk-flow' ), 'sessionId' => $session ), 200 );
	}

	private function is_rate_limited(): bool {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key = 'flowbridge_chat_rl_' . md5( $ip ); $now = time(); $data = get_transient( $key );
		if ( is_array( $data ) && isset( $data['count'], $data['reset_at'] ) && (int) $data['reset_at'] > $now ) {
			if ( (int) $data['count'] >= self::RATE_LIMIT_MAX ) { return true; }
			set_transient( $key, array( 'count' => (int) $data['count'] + 1, 'reset_at' => (int) $data['reset_at'] ), max( 1, (int) $data['reset_at'] - $now ) ); return false;
		}
		set_transient( $key, array( 'count' => 1, 'reset_at' => $now + self::RATE_LIMIT_WINDOW ), self::RATE_LIMIT_WINDOW ); return false;
	}
}
