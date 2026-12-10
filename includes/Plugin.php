<?php

namespace TameshkFlow;

use TameshkFlow\Admin\Assets;
use TameshkFlow\Admin\AutomationsController;
use TameshkFlow\Admin\LogsController;
use TameshkFlow\Admin\Menu;
use TameshkFlow\Admin\PageRenderer;
use TameshkFlow\Admin\SettingsController;
use TameshkFlow\Database\Schema;
use TameshkFlow\Frontend\ChatProxy;
use TameshkFlow\Frontend\ChatWidget;
use TameshkFlow\Frontend\Shortcodes;
use TameshkFlow\Integrations\WooCommerceEvents;
use TameshkFlow\Integrations\WordPressEvents;
use TameshkFlow\Webhooks\Dispatcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?self $instance = null;
	private bool $initialized = false;

	private function __construct() {}

	public static function instance(): self {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function init(): void {
		if ( $this->initialized ) {
			return;
		}

		$this->initialized = true;

		add_action( 'admin_init', array( Schema::class, 'maybe_upgrade' ) );
		add_action( 'tameshkflow_cleanup_logs', array( $this, 'cleanup_old_logs' ) );

		$dispatcher = new Dispatcher();
		( new WordPressEvents( $dispatcher ) )->register();
		( new WooCommerceEvents( $dispatcher ) )->register();

		( new ChatProxy() )->register();
		( new ChatWidget() )->register();
		( new Shortcodes() )->register();

		if ( is_admin() ) {
			( new Assets() )->register();
			( new Menu( new PageRenderer() ) )->register();
			( new SettingsController() )->register();
			( new AutomationsController( null, $dispatcher ) )->register();
			( new LogsController( null, $dispatcher ) )->register();
		}
	}

	public function cleanup_old_logs(): void {
		global $wpdb;

		$days   = max( 1, absint( Options::get( 'log_retention_days', 14 ) ) );
		$cutoff = gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );
		$table  = Schema::logs_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Scheduled pruning of expired rows in custom log table.
		$wpdb->query(
			$wpdb->prepare(
				'DELETE FROM %i WHERE created_at < %s',
				$table,
				$cutoff
			)
		);

		wp_cache_delete( 'dashboard_stats', 'tameshkflow' );
	}
}
