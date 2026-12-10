<?php

namespace TameshkFlow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Deactivator {

	public static function deactivate(): void {
		wp_clear_scheduled_hook( 'tameshkflow_cleanup_logs' );
	}
}
