<?php

namespace TameshkFlow\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Assets {

	public function register(): void {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue( string $hook_suffix ): void {
		wp_add_inline_style(
			'admin-menu',
			'#toplevel_page_tameshk-flow .wp-menu-image img{width:20px;height:20px;padding:7px 0 0;opacity:.92;}'
		);

		if ( ! str_contains( $hook_suffix, 'tameshk-flow' ) ) {
			return;
		}

		wp_enqueue_style(
			'tameshkflow-admin',
			TAMESHKFLOW_URL . 'assets/css/admin.css',
			array(),
			TAMESHKFLOW_VERSION
		);

		wp_enqueue_script(
			'tameshkflow-admin',
			TAMESHKFLOW_URL . 'assets/js/admin.js',
			array(),
			TAMESHKFLOW_VERSION,
			true
		);

		wp_localize_script(
			'tameshkflow-admin',
			'tameshkflowAdmin',
			array(
				'copiedText' => __( 'Copied!', 'tameshk-flow' ),
				'copyText'   => __( 'Copy', 'tameshk-flow' ),
			)
		);
	}
}
