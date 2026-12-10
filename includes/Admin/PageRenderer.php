<?php

namespace TameshkFlow\Admin;

use TameshkFlow\Database\ConnectionRepository;
use TameshkFlow\Database\LogRepository;
use TameshkFlow\Database\Schema;
use TameshkFlow\Options;
use TameshkFlow\Webhooks\EventRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class PageRenderer {

	public function render_dashboard(): void {
		$stats = $this->get_dashboard_stats();

		$this->render(
			'dashboard',
			array(
				'current_page' => 'tameshk-flow',
				'stats'        => $stats,
				'settings'     => Options::all(),
				'has_wc'       => class_exists( 'WooCommerce' ),
			)
		);
	}

	public function render_automations(): void {
		$repo    = new ConnectionRepository();
		$editing = null;

		if ( isset( $_GET['edit'], $_GET['_tf_nonce'] ) ) {
			$edit_id = absint( $_GET['edit'] );
			$nonce   = sanitize_text_field( wp_unslash( $_GET['_tf_nonce'] ) );

			if ( $edit_id > 0 && wp_verify_nonce( $nonce, 'tameshkflow_edit_connection_' . $edit_id ) ) {
				$editing = $repo->find( $edit_id );
			}
		}

		$this->render(
			'automations',
			array(
				'current_page'   => 'tameshk-flow-automations',
				'connections'    => $repo->all(),
				'editing'        => $editing,
				'event_groups'   => EventRegistry::grouped(),
				'has_wc'         => class_exists( 'WooCommerce' ),
			)
		);
	}

	public function render_widgets(): void {
		$pages = get_pages(
			array(
				'sort_column' => 'post_title',
				'sort_order'  => 'ASC',
			)
		);

		$this->render(
			'widgets',
			array(
				'current_page' => 'tameshk-flow-widgets',
				'settings'     => Options::all(),
				'pages'        => is_array( $pages ) ? $pages : array(),
			)
		);
	}

	public function render_logs(): void {
		$repo       = new LogRepository();
		$status     = '';
		$paged      = 1;
		$detail_log = null;

		if ( isset( $_GET['_tf_nonce'] ) ) {
			$nonce = sanitize_text_field( wp_unslash( $_GET['_tf_nonce'] ) );

			if ( wp_verify_nonce( $nonce, 'tameshkflow_logs_view' ) ) {
				if ( isset( $_GET['status'] ) ) {
					$status = sanitize_key( wp_unslash( $_GET['status'] ) );
				}
				if ( isset( $_GET['paged'] ) ) {
					$paged = max( 1, absint( $_GET['paged'] ) );
				}
				if ( isset( $_GET['view'] ) ) {
					$view_id = absint( $_GET['view'] );
					if ( $view_id > 0 ) {
						$detail_log = $repo->find( $view_id );
					}
				}
			}
		}

		$result = $repo->list_logs( $paged, 20, $status );

		$this->render(
			'logs',
			array(
				'current_page' => 'tameshk-flow-logs',
				'logs'         => $result['items'],
				'total'        => $result['total'],
				'paged'        => $result['page'],
				'total_pages'  => $result['pages'],
				'status'       => $status,
				'detail_log'   => $detail_log,
				'logs_nonce'   => wp_create_nonce( 'tameshkflow_logs_view' ),
			)
		);
	}

	public function render_settings(): void {
		$this->render(
			'settings',
			array(
				'current_page' => 'tameshk-flow-settings',
				'settings'     => Options::all(),
			)
		);
	}

	private function render( string $template, array $data = array() ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'tameshk-flow' ) );
		}

		$notice_key = 'tameshkflow_notice_' . get_current_user_id();
		$notice     = get_transient( $notice_key );
		if ( $notice !== false ) {
			delete_transient( $notice_key );
		}

		$data['notice']  = is_array( $notice ) ? $notice : null;
		$data['app_url'] = (string) Options::get( 'app_url', 'https://tameshkflow.ir' );
		$data['nav']     = $this->navigation_items();

		$header_file      = TAMESHKFLOW_PATH . 'templates/admin/layout-header.php';
		$template_file    = TAMESHKFLOW_PATH . 'templates/admin/' . $template . '.php';
		$footer_file      = TAMESHKFLOW_PATH . 'templates/admin/layout-footer.php';
		$tameshkflow_view = $data;

		if ( is_file( $header_file ) ) {
			include $header_file;
		}

		if ( is_file( $template_file ) ) {
			include $template_file;
		}

		if ( is_file( $footer_file ) ) {
			include $footer_file;
		}
	}

	private function navigation_items(): array {
		return array(
			array(
				'slug'  => 'tameshk-flow',
				'label' => __( 'Dashboard', 'tameshk-flow' ),
				'icon'  => 'bolt',
			),
			array(
				'slug'  => 'tameshk-flow-automations',
				'label' => __( 'Automations', 'tameshk-flow' ),
				'icon'  => 'webhook',
			),
			array(
				'slug'  => 'tameshk-flow-widgets',
				'label' => __( 'Chat & Forms', 'tameshk-flow' ),
				'icon'  => 'message-circle',
			),
			array(
				'slug'  => 'tameshk-flow-logs',
				'label' => __( 'Logs', 'tameshk-flow' ),
				'icon'  => 'history',
			),
			array(
				'slug'  => 'tameshk-flow-settings',
				'label' => __( 'Settings', 'tameshk-flow' ),
				'icon'  => 'settings',
			),
		);
	}

	private function get_dashboard_stats(): array {
		global $wpdb;

		$cached = wp_cache_get( 'dashboard_stats', 'tameshkflow' );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$connections_table = Schema::connections_table();
		$logs_table        = Schema::logs_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Aggregating active connections count from custom plugin table with object cache.
		$active_connections = (int) $wpdb->get_var(
			$wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE is_active = 1', $connections_table )
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Aggregating total connections count from custom plugin table with object cache.
		$total_connections = (int) $wpdb->get_var(
			$wpdb->prepare( 'SELECT COUNT(*) FROM %i', $connections_table )
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Aggregating total logs count from custom plugin table with object cache.
		$total_runs = (int) $wpdb->get_var(
			$wpdb->prepare( 'SELECT COUNT(*) FROM %i', $logs_table )
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Aggregating successful logs count from custom plugin table with object cache.
		$success_runs = (int) $wpdb->get_var(
			$wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE status = %s', $logs_table, 'success' )
		);

		$stats = array(
			'active_connections' => $active_connections,
			'total_connections'  => $total_connections,
			'total_runs'         => $total_runs,
			'success_runs'       => $success_runs,
		);

		wp_cache_set( 'dashboard_stats', $stats, 'tameshkflow', 300 );

		return $stats;
	}
}
