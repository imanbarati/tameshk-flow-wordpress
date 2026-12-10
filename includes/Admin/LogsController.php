<?php

namespace TameshkFlow\Admin;

use TameshkFlow\Database\LogRepository;
use TameshkFlow\Webhooks\Dispatcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LogsController {

	private LogRepository $logs;
	private Dispatcher $dispatcher;

	public function __construct( ?LogRepository $logs = null, ?Dispatcher $dispatcher = null ) {
		$this->logs       = $logs ?? new LogRepository();
		$this->dispatcher = $dispatcher ?? new Dispatcher( null, $this->logs );
	}

	public function register(): void {
		add_action( 'admin_post_tameshkflow_retry_log', array( $this, 'retry' ) );
		add_action( 'admin_post_tameshkflow_delete_log', array( $this, 'delete' ) );
		add_action( 'admin_post_tameshkflow_clear_logs', array( $this, 'clear_all' ) );
	}

	public function retry(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_retry_log', 'tameshkflow_nonce' );

		$log_id = isset( $_POST['log_id'] ) ? absint( $_POST['log_id'] ) : 0;
		$result = $this->dispatcher->retry_log( $log_id );

		if ( ! empty( $result['success'] ) ) {
			$this->flash_notice(
				'success',
				sprintf(
					/* translators: 1: HTTP response status code, 2: Request duration in milliseconds. */
					__( 'Webhook retried successfully (HTTP %1$d in %2$d ms).', 'tameshk-flow' ),
					absint( $result['response_code'] ?? 200 ),
					absint( $result['duration_ms'] ?? 0 )
				)
			);
		} else {
			$this->flash_notice(
				'error',
				sprintf(
					/* translators: %s: Error message returned from webhook retry. */
					__( 'Retry failed: %s', 'tameshk-flow' ),
					(string) ( $result['error'] ?? __( 'Unknown error.', 'tameshk-flow' ) )
				)
			);
		}

		$this->redirect_logs();
	}

	public function delete(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_delete_log', 'tameshkflow_nonce' );

		$log_id = isset( $_POST['log_id'] ) ? absint( $_POST['log_id'] ) : 0;

		if ( $log_id > 0 && $this->logs->delete( $log_id ) ) {
			$this->flash_notice( 'success', __( 'Log entry deleted.', 'tameshk-flow' ) );
		}

		$this->redirect_logs();
	}

	public function clear_all(): void {
		$this->assert_admin();
		check_admin_referer( 'tameshkflow_clear_logs', 'tameshkflow_nonce' );

		$this->logs->clear_all();
		$this->flash_notice( 'success', __( 'All execution logs cleared.', 'tameshk-flow' ) );

		$this->redirect_logs();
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

	private function redirect_logs(): void {
		wp_safe_redirect( admin_url( 'admin.php?page=tameshk-flow-logs' ) );
		exit;
	}
}
