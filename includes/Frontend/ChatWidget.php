<?php

namespace TameshkFlow\Frontend;

use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ChatWidget {

	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_widget' ), 99 );
	}

	public function enqueue_assets(): void {
		if ( ! $this->should_render() ) {
			return;
		}

		$settings = Options::all();
		$color    = sanitize_hex_color( (string) ( $settings['chat_primary_color'] ?? '#334155' ) );
		if ( ! $color ) {
			$color = '#334155';
		}

		wp_enqueue_style(
			'tameshkflow-frontend',
			TAMESHKFLOW_URL . 'assets/css/frontend.css',
			array(),
			TAMESHKFLOW_VERSION
		);

		wp_add_inline_style(
			'tameshkflow-frontend',
			'.tf-chat-root{--tf-chat-brand:' . $color . ';}'
		);

		wp_enqueue_script(
			'tameshkflow-chat-widget',
			TAMESHKFLOW_URL . 'assets/js/chat-widget.js',
			array(),
			TAMESHKFLOW_VERSION,
			true
		);

		$welcome = trim( (string) ( $settings['chat_welcome_message'] ?? '' ) );
		if ( $welcome === '' ) {
			$welcome = __( 'Hello! How can I help you today?', 'tameshk-flow' );
		}

		wp_localize_script(
			'tameshkflow-chat-widget',
			'tameshkflowChat',
			array(
				'mode'           => (string) ( $settings['chat_widget_mode'] ?? 'native' ),
				'theme'          => (string) ( $settings['chat_theme'] ?? 'auto' ),
				'embedUrl'       => esc_url_raw( (string) ( $settings['chat_webhook_url'] ?? '' ) ),
				'endpoint'       => esc_url_raw( rest_url( 'tameshk-flow/v1/chat' ) ),
				'welcomeMessage' => $welcome,
				'errorMessage'   => __( 'Unable to reach the assistant right now. Please try again.', 'tameshk-flow' ),
				'storageKey'     => 'flowbridge_chat_' . md5( home_url() ),
			)
		);
	}

	public function render_widget(): void {
		if ( ! $this->should_render() ) {
			return;
		}

		$settings = Options::all();
		$title    = trim( (string) ( $settings['chat_title'] ?? '' ) );
		$subtitle = trim( (string) ( $settings['chat_subtitle'] ?? '' ) );
		$holder   = trim( (string) ( $settings['chat_placeholder'] ?? '' ) );
		$position = (string) ( $settings['chat_position'] ?? 'right' );
		$mode     = (string) ( $settings['chat_widget_mode'] ?? 'embed' );

		$tameshkflow_widget = array(
			'mode'        => in_array( $mode, array( 'embed', 'native' ), true ) ? $mode : 'embed',
			'embed_url'   => esc_url_raw( (string) ( $settings['chat_webhook_url'] ?? '' ) ),
			'title'       => $title !== '' ? $title : __( 'AI Assistant', 'tameshk-flow' ),
			'subtitle'    => $subtitle !== '' ? $subtitle : __( 'Online and ready to help', 'tameshk-flow' ),
			'placeholder' => $holder !== '' ? $holder : __( 'Type your message...', 'tameshk-flow' ),
			'position'    => in_array( $position, array( 'left', 'right' ), true ) ? $position : 'right',
		);

		$template = TAMESHKFLOW_PATH . 'templates/frontend/chat-widget.php';
		if ( is_file( $template ) ) {
			include $template;
		}
	}

	private function should_render(): bool {
		if ( is_admin() ) {
			return false;
		}

		$settings = Options::all();

		if ( empty( $settings['chat_enabled'] ) ) {
			return false;
		}

		$provider = (string) ( $settings['chat_provider'] ?? 'webhook' );
		$url = $provider === 'local_openai' ? (string) ( $settings['chat_base_url'] ?? '' ) : (string) ( $settings['chat_webhook_url'] ?? '' );
		if ( ! Options::is_valid_http_url( $url ) || ( $provider === 'local_openai' && trim( (string) ( $settings['chat_model'] ?? '' ) ) === '' ) ) { return false; }

		$mode        = (string) ( $settings['chat_display_mode'] ?? 'all' );
		$page_ids    = is_array( $settings['chat_page_ids'] ?? null ) ? array_map( 'absint', $settings['chat_page_ids'] ) : array();
		$queried_id  = absint( get_queried_object_id() );
		$is_page_ctx = is_singular() || ( is_home() && $queried_id > 0 );

		if ( $mode === 'selected' ) {
			return $is_page_ctx && in_array( $queried_id, $page_ids, true );
		}

		if ( $mode === 'exclude' ) {
			return ! ( $is_page_ctx && in_array( $queried_id, $page_ids, true ) );
		}

		return true;
	}
}
