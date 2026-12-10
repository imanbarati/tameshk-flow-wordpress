<?php

namespace TameshkFlow\Admin;

use TameshkFlow\Database\ConnectionRepository;
use TameshkFlow\Options;
use TameshkFlow\Webhooks\Dispatcher;
use TameshkFlow\Webhooks\EventRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class AutomationsController {

	private ConnectionRepository $connections;
	private Dispatcher $dispatcher;

	public function __construct( ?ConnectionRepository $connections = null, ?Dispatcher $dispatcher = null ) {
		$this->connections = $connections ?? new ConnectionRepository();
		$this->dispatcher  = $dispatcher ?? new Dispatcher( $this->connections );
	}

	public function register(): void {
		add_action( 'admin_post_tameshkflow_save_connection', array( $this, 'save' ) );
		add_action( 'admin_post_tameshkflow_toggle_connection', array( $this, 'toggle' ) );
		add_action( 'admin_post_tameshkflow_delete_connection', array( $this, 'delete' ) );
		add_action( 'admin_post_tameshkflow_test_connection', array( $this, 'test' ) );
	}

	public function save(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_save_connection', 'tameshkflow_nonce' );

		$id             = isset( $_POST['connection_id'] ) ? absint( $_POST['connection_id'] ) : 0;
		$name           = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$event_key      = isset( $_POST['event_key'] ) ? sanitize_text_field( wp_unslash( $_POST['event_key'] ) ) : '';
		$webhook_url    = isset( $_POST['webhook_url'] ) ? esc_url_raw( trim( (string) wp_unslash( $_POST['webhook_url'] ) ) ) : '';
		$http_method    = isset( $_POST['http_method'] ) ? sanitize_key( wp_unslash( $_POST['http_method'] ) ) : 'post';
		$auth_type      = isset( $_POST['auth_type'] ) ? sanitize_key( wp_unslash( $_POST['auth_type'] ) ) : 'none';
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Bearer token secret must preserve special characters such as < and >; control characters are stripped below.
		$bearer_token   = isset( $_POST['bearer_token'] ) ? trim( str_replace( array( "\r", "\n", "\0" ), '', wp_check_invalid_utf8( (string) wp_unslash( $_POST['bearer_token'] ) ) ) ) : '';
		$basic_username = isset( $_POST['basic_username'] ) ? sanitize_text_field( wp_unslash( $_POST['basic_username'] ) ) : '';
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Basic Auth password must preserve special characters such as <, >, and spaces; control characters are stripped below.
		$basic_password = isset( $_POST['basic_password'] ) ? str_replace( array( "\r", "\n", "\0" ), '', wp_check_invalid_utf8( (string) wp_unslash( $_POST['basic_password'] ) ) ) : '';
		$custom_headers = isset( $_POST['custom_headers'] ) ? sanitize_textarea_field( wp_unslash( $_POST['custom_headers'] ) ) : '';
		$is_active      = ! empty( $_POST['is_active'] ) ? 1 : 0;

		if ( $name === '' || ! EventRegistry::exists( $event_key ) || ! Options::is_valid_http_url( $webhook_url ) ) {
			$this->flash_notice( 'error', __( 'Please provide a valid name, trigger event, and webhook URL.', 'tameshk-flow' ) );
			$this->redirect_list();
		}

		$payload = array(
			'name'           => $name,
			'event_key'      => $event_key,
			'webhook_url'    => $webhook_url,
			'http_method'    => strtoupper( $http_method ),
			'auth_type'      => $auth_type,
			'bearer_token'   => $bearer_token,
			'basic_username' => $basic_username,
			'basic_password' => $basic_password,
			'custom_headers' => $custom_headers,
			'is_active'      => $is_active,
		);

		if ( $id > 0 ) {
			if ( $this->connections->update( $id, $payload ) ) {
				$this->flash_notice( 'success', __( 'Automation updated successfully.', 'tameshk-flow' ) );
			} else {
				$this->flash_notice( 'error', __( 'Automation not found or could not be updated.', 'tameshk-flow' ) );
			}
		} else {
			if ( $this->connections->create( $payload ) > 0 ) {
				$this->flash_notice( 'success', __( 'Automation created successfully.', 'tameshk-flow' ) );
			} else {
				$this->flash_notice( 'error', __( 'Failed to create automation.', 'tameshk-flow' ) );
			}
		}

		$this->redirect_list();
	}

	public function toggle(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_toggle_connection', 'tameshkflow_nonce' );

		$id     = isset( $_POST['connection_id'] ) ? absint( $_POST['connection_id'] ) : 0;
		$active = ! empty( $_POST['target_state'] );

		if ( $id > 0 && $this->connections->set_active( $id, $active ) ) {
			$message = $active
				? __( 'Automation enabled.', 'tameshk-flow' )
				: __( 'Automation paused.', 'tameshk-flow' );
			$this->flash_notice( 'success', $message );
		}

		$this->redirect_list();
	}

	public function delete(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_delete_connection', 'tameshkflow_nonce' );

		$id = isset( $_POST['connection_id'] ) ? absint( $_POST['connection_id'] ) : 0;

		if ( $id > 0 && $this->connections->delete( $id ) ) {
			$this->flash_notice( 'success', __( 'Automation deleted.', 'tameshk-flow' ) );
		}

		$this->redirect_list();
	}

	public function test(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_test_connection', 'tameshkflow_nonce' );

		$id     = isset( $_POST['connection_id'] ) ? absint( $_POST['connection_id'] ) : 0;
		$result = $this->dispatcher->send_test( $id );

		if ( ! empty( $result['success'] ) ) {
			$this->flash_notice(
				'success',
				sprintf(
					/* translators: 1: HTTP response status code, 2: Request duration in milliseconds. */
					__( 'Test payload delivered successfully (HTTP %1$d in %2$d ms).', 'tameshk-flow' ),
					absint( $result['response_code'] ?? 200 ),
					absint( $result['duration_ms'] ?? 0 )
				)
			);
		} else {
			$this->flash_notice(
				'error',
				sprintf(
					/* translators: %s: Error message returned from test webhook delivery. */
					__( 'Test delivery failed: %s', 'tameshk-flow' ),
					(string) ( $result['error'] ?? __( 'Unknown error.', 'tameshk-flow' ) )
				)
			);
		}

		$this->redirect_list();
	}

	private function assert_admin(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized action.', 'tameshk-flow' ) );
		}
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

	private function redirect_list(): void {
		wp_safe_redirect( admin_url( 'admin.php?page=tameshk-flow-automations' ) );
		exit;
	}
}
