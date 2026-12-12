<?php

namespace TameshkFlow\Admin;

use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class SettingsController {

	public function register(): void {
		add_action( 'admin_post_tameshkflow_save_settings', array( $this, 'save_general' ) );
		add_action( 'admin_post_tameshkflow_save_widgets', array( $this, 'save_widgets' ) );
	}

	public function save_general(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized action.', 'tameshk-flow' ) );
		}

		check_admin_referer( 'tameshkflow_save_settings', 'tameshkflow_nonce' );

		$payload = array(
			'app_url'                  => isset( $_POST['app_url'] ) ? sanitize_text_field( wp_unslash( $_POST['app_url'] ) ) : '',
			'request_timeout'          => isset( $_POST['request_timeout'] ) ? absint( $_POST['request_timeout'] ) : 15,
			'log_retention_days'       => isset( $_POST['log_retention_days'] ) ? absint( $_POST['log_retention_days'] ) : 14,
			'enable_logs'              => ! empty( $_POST['enable_logs'] ) ? 1 : 0,
			'delete_data_on_uninstall' => ! empty( $_POST['delete_data_on_uninstall'] ) ? 1 : 0,
		);

		Options::update( $payload );

		$this->flash_notice( 'success', __( 'Settings saved successfully.', 'tameshk-flow' ) );

		wp_safe_redirect( admin_url( 'admin.php?page=tameshk-flow-settings' ) );
		exit;
	}

	public function save_widgets(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized action.', 'tameshk-flow' ) );
		}

		check_admin_referer( 'tameshkflow_save_widgets', 'tameshkflow_nonce' );

		$chat_enabled = ! empty( $_POST['chat_enabled'] ) ? 1 : 0;
		$chat_url     = isset( $_POST['chat_webhook_url'] ) ? esc_url_raw( wp_unslash( $_POST['chat_webhook_url'] ) ) : '';
		$chat_url     = trim( $chat_url );

		$raw_pages = isset( $_POST['chat_page_ids'] ) && is_array( $_POST['chat_page_ids'] )
			? array_map( 'absint', wp_unslash( $_POST['chat_page_ids'] ) )
			: array();

		$payload = array(
			'chat_enabled'         => $chat_enabled,
			'chat_widget_mode'     => isset( $_POST['chat_widget_mode'] ) ? sanitize_key( wp_unslash( $_POST['chat_widget_mode'] ) ) : 'native',
			'chat_provider'        => isset( $_POST['chat_provider'] ) ? sanitize_key( wp_unslash( $_POST['chat_provider'] ) ) : 'local_openai',
			'chat_base_url'        => isset( $_POST['chat_base_url'] ) ? esc_url_raw( wp_unslash( $_POST['chat_base_url'] ) ) : 'http://127.0.0.1:11434/v1',
			'chat_model'           => isset( $_POST['chat_model'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_model'] ) ) : 'llama3.2',
			'chat_api_key'         => isset( $_POST['chat_api_key'] ) && trim( (string) wp_unslash( $_POST['chat_api_key'] ) ) !== '' ? sanitize_text_field( wp_unslash( $_POST['chat_api_key'] ) ) : (string) Options::get( 'chat_api_key', '' ),
			'chat_theme'           => isset( $_POST['chat_theme'] ) ? sanitize_key( wp_unslash( $_POST['chat_theme'] ) ) : 'auto',
			'chat_webhook_url'     => $chat_url,
			'chat_title'           => isset( $_POST['chat_title'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_title'] ) ) : '',
			'chat_subtitle'        => isset( $_POST['chat_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_subtitle'] ) ) : '',
			'chat_welcome_message' => isset( $_POST['chat_welcome_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['chat_welcome_message'] ) ) : '',
			'chat_placeholder'     => isset( $_POST['chat_placeholder'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_placeholder'] ) ) : '',
			'chat_primary_color'   => isset( $_POST['chat_primary_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['chat_primary_color'] ) ) : '#334155',
			'chat_position'        => isset( $_POST['chat_position'] ) ? sanitize_key( wp_unslash( $_POST['chat_position'] ) ) : 'right',
			'chat_display_mode'    => isset( $_POST['chat_display_mode'] ) ? sanitize_key( wp_unslash( $_POST['chat_display_mode'] ) ) : 'all',
			'chat_page_ids'        => $raw_pages,
		);

		$provider = $payload['chat_provider'];
		if ( $provider === 'local_openai' ) {
			$payload['chat_widget_mode'] = 'native';
		}
		$valid_chat = $provider === 'local_openai' ? Options::is_valid_http_url( $payload['chat_base_url'] ) && $payload['chat_model'] !== '' : Options::is_valid_http_url( $chat_url );
		if ( $chat_enabled === 1 && ! $valid_chat ) {
			$payload['chat_enabled'] = 0;
			Options::update( $payload );
			$this->flash_notice( 'error', __( 'Please configure a valid AI endpoint and model before enabling the chat widget.', 'tameshk-flow' ) );
			wp_safe_redirect( admin_url( 'admin.php?page=tameshk-flow-widgets' ) );
			exit;
		}

		Options::update( $payload );

		$this->flash_notice( 'success', __( 'Chat widget settings saved successfully.', 'tameshk-flow' ) );

		wp_safe_redirect( admin_url( 'admin.php?page=tameshk-flow-widgets' ) );
		exit;
	}

	private function flash_notice( string $type, string $message ): void {
		set_transient(
			'tameshkflow_notice_' . get_current_user_id(),
			array(
				'type'    => $type,
				'message' => $message,
			),
			30
		);
	}
}
