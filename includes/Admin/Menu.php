<?php

namespace TameshkFlow\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Menu {

	private PageRenderer $renderer;

	public function __construct( PageRenderer $renderer ) {
		$this->renderer = $renderer;
	}

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'register_pages' ) );
		add_filter( 'plugin_action_links_' . TAMESHKFLOW_BASENAME, array( $this, 'action_links' ) );
	}

	public function register_pages(): void {
		$icon_url = TAMESHKFLOW_URL . 'assets/images/logo/svg/logo-mark.svg';

		add_menu_page(
			__( 'Tameshk Flow', 'tameshk-flow' ),
			__( 'Tameshk Flow', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow',
			array( $this->renderer, 'render_dashboard' ),
			$icon_url,
			58
		);

		add_submenu_page(
			'tameshk-flow',
			__( 'Dashboard', 'tameshk-flow' ),
			__( 'Dashboard', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow',
			array( $this->renderer, 'render_dashboard' )
		);

		add_submenu_page(
			'tameshk-flow',
			__( 'Automations', 'tameshk-flow' ),
			__( 'Automations', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow-automations',
			array( $this->renderer, 'render_automations' )
		);

		add_submenu_page(
			'tameshk-flow',
			__( 'Chat & Forms', 'tameshk-flow' ),
			__( 'Chat & Forms', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow-widgets',
			array( $this->renderer, 'render_widgets' )
		);

		add_submenu_page(
			'tameshk-flow',
			__( 'Execution Logs', 'tameshk-flow' ),
			__( 'Execution Logs', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow-logs',
			array( $this->renderer, 'render_logs' )
		);

		add_submenu_page(
			'tameshk-flow',
			__( 'Settings', 'tameshk-flow' ),
			__( 'Settings', 'tameshk-flow' ),
			'manage_options',
			'tameshk-flow-settings',
			array( $this->renderer, 'render_settings' )
		);
	}

	public function action_links( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=tameshk-flow-settings' ) ),
			esc_html__( 'Settings', 'tameshk-flow' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}
}
