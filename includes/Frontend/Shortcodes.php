<?php

namespace TameshkFlow\Frontend;

use TameshkFlow\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Shortcodes {

	public function register(): void {
		add_shortcode( 'flowbridge_form', array( $this, 'render_form' ) );
		add_shortcode( 'tameshkflow_form', array( $this, 'render_form' ) );
		add_shortcode( 'flowbridge_chat', array( $this, 'render_chat' ) );
		add_shortcode( 'tameshkflow_chat', array( $this, 'render_chat' ) );
	}

	public function render_form( array|string $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'url'    => '',
				'height' => 620,
				'title'  => __( 'FlowBridge Form', 'tameshk-flow' ),
			),
			is_array( $atts ) ? $atts : array(),
			'tameshkflow_form'
		);

		return $this->render_iframe(
			(string) $atts['url'],
			max( 250, min( 2000, absint( $atts['height'] ) ) ),
			sanitize_text_field( (string) $atts['title'] ),
			'form'
		);
	}

	public function render_chat( array|string $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'url'    => '',
				'height' => 540,
				'theme'  => 'light',
				'title'  => __( 'FlowBridge Chat', 'tameshk-flow' ),
			),
			is_array( $atts ) ? $atts : array(),
			'tameshkflow_chat'
		);

		$url = trim( (string) $atts['url'] );
		if ( $url === '' ) {
			$url = trim( (string) Options::get( 'chat_webhook_url', '' ) );
		}

		$theme = sanitize_key( (string) $atts['theme'] );
		if ( in_array( $theme, array( 'light', 'dark' ), true ) && Options::is_valid_http_url( $url ) ) {
			$url = add_query_arg( 'theme', $theme, $url );
		}

		return $this->render_iframe(
			$url,
			max( 300, min( 1400, absint( $atts['height'] ) ) ),
			sanitize_text_field( (string) $atts['title'] ),
			'chat'
		);
	}

	private function render_iframe( string $raw_url, int $height, string $title, string $type ): string {
		$url = esc_url_raw( trim( $raw_url ) );

		if ( ! Options::is_valid_http_url( $url ) ) {
			if ( current_user_can( 'manage_options' ) ) {
				return '<div class="tf-embed-notice">' . esc_html__( 'FlowBridge: Please provide a valid public URL in the shortcode.', 'tameshk-flow' ) . '</div>';
			}

			return '';
		}

		wp_enqueue_style(
			'tameshkflow-frontend',
			TAMESHKFLOW_URL . 'assets/css/frontend.css',
			array(),
			TAMESHKFLOW_VERSION
		);

		return sprintf(
			'<div class="tf-embed-wrap tf-embed-%1$s"><iframe src="%2$s" title="%3$s" class="tf-embed-frame" height="%4$d" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="clipboard-write"></iframe></div>',
			esc_attr( $type ),
			esc_url( $url ),
			esc_attr( $title ),
			absint( $height )
		);
	}
}
