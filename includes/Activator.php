<?php

namespace TameshkFlow;

use TameshkFlow\Database\Schema;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Activator {

	public static function activate( bool $network_wide = false ): void {
		if ( is_multisite() && $network_wide ) {
			$site_ids = get_sites(
				array(
					'fields' => 'ids',
					'number' => 0,
				)
			);

			foreach ( $site_ids as $site_id ) {
				switch_to_blog( (int) $site_id );
				self::activate_site();
				restore_current_blog();
			}

			return;
		}

		self::activate_site();
	}

	private static function activate_site(): void {
		Schema::create_tables();

		if ( get_option( Options::OPTION_NAME, null ) === null ) {
			add_option( Options::OPTION_NAME, Options::defaults(), '', false );
		}

		if ( ! wp_next_scheduled( 'tameshkflow_cleanup_logs' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tameshkflow_cleanup_logs' );
		}
	}
}
