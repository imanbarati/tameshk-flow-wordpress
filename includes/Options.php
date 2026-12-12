<?php

namespace TameshkFlow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Options {

	public const OPTION_NAME = 'tameshkflow_settings';
	public const DB_VERSION_OPTION = 'tameshkflow_db_version';

	public static function defaults(): array {
		return array(
			'app_url'                  => '',
			'request_timeout'          => 15,
			'log_retention_days'       => 14,
			'enable_logs'              => 1,
			'chat_enabled'             => 0,
			'chat_widget_mode'         => 'native',
			'chat_theme'               => 'auto',
			'chat_webhook_url'         => '',
			'chat_provider'            => 'local_openai',
			'chat_base_url'            => 'http://127.0.0.1:11434/v1',
			'chat_model'               => 'llama3.2',
			'chat_api_key'             => '',
			'chat_title'               => '',
			'chat_subtitle'            => '',
			'chat_welcome_message'     => '',
			'chat_placeholder'         => '',
			'chat_primary_color'       => '#334155',
			'chat_position'            => 'right',
			'chat_display_mode'        => 'all',
			'chat_page_ids'            => array(),
			'delete_data_on_uninstall' => 0,
		);
	}

	public static function is_valid_http_url( string $url ): bool {
		$trimmed = trim( $url );
		if ( $trimmed === '' || filter_var( $trimmed, FILTER_VALIDATE_URL ) === false ) {
			return false;
		}

		$scheme = strtolower( (string) wp_parse_url( $trimmed, PHP_URL_SCHEME ) );

		return in_array( $scheme, array( 'http', 'https' ), true );
	}

	public static function all(): array {
		$stored = get_option( self::OPTION_NAME, array() );

		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		$defaults = self::defaults();
		if ( ! array_key_exists( 'chat_provider', $stored ) && ! empty( $stored['chat_webhook_url'] ) ) {
			$defaults['chat_provider'] = 'webhook';
		}
		if ( ! array_key_exists( 'chat_widget_mode', $stored ) && ! empty( $stored['chat_webhook_url'] ) ) {
			$defaults['chat_widget_mode'] = 'embed';
		}
		return wp_parse_args( $stored, $defaults );
	}

	public static function get( string $key, mixed $default = null ): mixed {
		$all = self::all();

		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}

		return $default;
	}

	public static function update( array $values ): array {
		$merged    = array_merge( self::all(), $values );
		$sanitized = self::sanitize( $merged );

		update_option( self::OPTION_NAME, $sanitized, false );

		return $sanitized;
	}

	public static function sanitize( mixed $input ): array {
		$defaults = self::defaults();
		$data     = is_array( $input ) ? $input : array();
		$clean    = array();

		$app_url          = isset( $data['app_url'] ) ? esc_url_raw( trim( (string) $data['app_url'] ) ) : $defaults['app_url'];
		$clean['app_url'] = $app_url !== '' ? untrailingslashit( $app_url ) : $defaults['app_url'];

		$timeout                  = isset( $data['request_timeout'] ) ? absint( $data['request_timeout'] ) : $defaults['request_timeout'];
		$clean['request_timeout'] = max( 5, min( 60, $timeout ) );

		$retention                   = isset( $data['log_retention_days'] ) ? absint( $data['log_retention_days'] ) : $defaults['log_retention_days'];
		$clean['log_retention_days'] = max( 1, min( 90, $retention ) );

		$clean['enable_logs']              = ! empty( $data['enable_logs'] ) ? 1 : 0;
		$clean['chat_enabled']             = ! empty( $data['chat_enabled'] ) ? 1 : 0;
		$clean['delete_data_on_uninstall'] = ! empty( $data['delete_data_on_uninstall'] ) ? 1 : 0;

		$widget_mode               = isset( $data['chat_widget_mode'] ) ? sanitize_key( (string) $data['chat_widget_mode'] ) : $defaults['chat_widget_mode'];
		$clean['chat_widget_mode'] = in_array( $widget_mode, array( 'embed', 'native' ), true ) ? $widget_mode : $defaults['chat_widget_mode'];
		$chat_theme          = isset( $data['chat_theme'] ) ? sanitize_key( (string) $data['chat_theme'] ) : $defaults['chat_theme'];
		$clean['chat_theme'] = in_array( $chat_theme, array( 'auto', 'light', 'dark' ), true ) ? $chat_theme : $defaults['chat_theme'];

		$chat_url                  = isset( $data['chat_webhook_url'] ) ? esc_url_raw( trim( (string) $data['chat_webhook_url'] ) ) : '';
		$clean['chat_webhook_url'] = $chat_url;
		$provider = isset( $data['chat_provider'] ) ? sanitize_key( (string) $data['chat_provider'] ) : $defaults['chat_provider'];
		$clean['chat_provider'] = in_array( $provider, array( 'local_openai', 'webhook' ), true ) ? $provider : 'local_openai';
		$base_url = isset( $data['chat_base_url'] ) ? esc_url_raw( trim( (string) $data['chat_base_url'] ) ) : $defaults['chat_base_url'];
		$clean['chat_base_url'] = $base_url !== '' ? untrailingslashit( $base_url ) : $defaults['chat_base_url'];
		$clean['chat_model'] = isset( $data['chat_model'] ) ? sanitize_text_field( (string) $data['chat_model'] ) : $defaults['chat_model'];
		$api_key = trim( (string) ( $data['chat_api_key'] ?? '' ) );
		$clean['chat_api_key'] = $api_key === '' ? '' : ( str_starts_with( $api_key, 'enc:v1:' ) ? $api_key : Crypto::encrypt( sanitize_text_field( $api_key ) ) );
		if ( $clean['chat_enabled'] === 1 ) {
			$valid = $clean['chat_provider'] === 'local_openai' ? self::is_valid_http_url( $clean['chat_base_url'] ) && $clean['chat_model'] !== '' : self::is_valid_http_url( $chat_url );
			if ( ! $valid ) { $clean['chat_enabled'] = 0; }
		}

		$clean['chat_title']           = isset( $data['chat_title'] ) ? sanitize_text_field( (string) $data['chat_title'] ) : '';
		$clean['chat_subtitle']        = isset( $data['chat_subtitle'] ) ? sanitize_text_field( (string) $data['chat_subtitle'] ) : '';
		$clean['chat_welcome_message'] = isset( $data['chat_welcome_message'] ) ? sanitize_textarea_field( (string) $data['chat_welcome_message'] ) : '';
		$clean['chat_placeholder']     = isset( $data['chat_placeholder'] ) ? sanitize_text_field( (string) $data['chat_placeholder'] ) : '';

		$color                       = isset( $data['chat_primary_color'] ) ? sanitize_hex_color( (string) $data['chat_primary_color'] ) : '';
		$clean['chat_primary_color'] = $color ? $color : $defaults['chat_primary_color'];

		$position               = isset( $data['chat_position'] ) ? sanitize_key( (string) $data['chat_position'] ) : $defaults['chat_position'];
		$clean['chat_position'] = in_array( $position, array( 'left', 'right' ), true ) ? $position : $defaults['chat_position'];

		$display_mode               = isset( $data['chat_display_mode'] ) ? sanitize_key( (string) $data['chat_display_mode'] ) : $defaults['chat_display_mode'];
		$clean['chat_display_mode'] = in_array( $display_mode, array( 'all', 'selected', 'exclude' ), true ) ? $display_mode : $defaults['chat_display_mode'];

		$raw_ids = $data['chat_page_ids'] ?? array();
		if ( is_string( $raw_ids ) ) {
			$raw_ids = explode( ',', $raw_ids );
		}
		$clean['chat_page_ids'] = is_array( $raw_ids )
			? array_values( array_unique( array_filter( array_map( 'absint', $raw_ids ) ) ) )
			: array();

		return $clean;
	}
}
