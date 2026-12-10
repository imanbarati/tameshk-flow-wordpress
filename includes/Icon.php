<?php

namespace TameshkFlow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Icon {

	private static array $cache = array();
	private static ?\WP_Filesystem_Direct $fs = null;

	public static function get( string $name, int $size = 18, string $class = '' ): string {
		$safe_name = preg_replace( '/[^a-z0-9\-]/', '', strtolower( $name ) );
		if ( ! is_string( $safe_name ) || $safe_name === '' ) {
			return '';
		}

		if ( ! array_key_exists( $safe_name, self::$cache ) ) {
			$path = TAMESHKFLOW_PATH . 'assets/icons/' . $safe_name . '.svg';
			$fs   = self::filesystem();

			self::$cache[ $safe_name ] = ( $fs && $fs->exists( $path ) )
				? (string) $fs->get_contents( $path )
				: '';
		}

		$svg = self::$cache[ $safe_name ];
		if ( $svg === '' ) {
			return '';
		}

		$classes = trim( 'tf-icon ' . $class );
		$attrs   = sprintf(
			'width="%d" height="%d" class="%s" aria-hidden="true" focusable="false"',
			absint( $size ),
			absint( $size ),
			esc_attr( $classes )
		);

		$svg = preg_replace( '/\s+(width|height|class)=["\'][^"\']*["\']/i', '', $svg );
		$svg = preg_replace( '/<svg\b/i', '<svg ' . $attrs, (string) $svg, 1 );

		return wp_kses( (string) $svg, self::allowed_svg_tags() );
	}

	public static function render( string $name, int $size = 18, string $class = '' ): void {
		echo wp_kses( self::get( $name, $size, $class ), self::allowed_svg_tags() );
	}

	public static function allowed_svg_tags(): array {
		return array(
			'svg'      => array(
				'xmlns'           => true,
				'viewbox'         => true,
				'width'           => true,
				'height'          => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'class'           => true,
				'aria-hidden'     => true,
				'focusable'       => true,
			),
			'path'     => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
			),
			'circle'   => array(
				'cx'   => true,
				'cy'   => true,
				'r'    => true,
				'fill' => true,
			),
			'rect'     => array(
				'x'      => true,
				'y'      => true,
				'width'  => true,
				'height' => true,
				'rx'     => true,
				'ry'     => true,
				'fill'   => true,
			),
			'line'     => array(
				'x1' => true,
				'y1' => true,
				'x2' => true,
				'y2' => true,
			),
			'polyline' => array(
				'points' => true,
			),
			'polygon'  => array(
				'points' => true,
			),
			'g'        => array(
				'fill'      => true,
				'stroke'    => true,
				'transform' => true,
			),
		);
	}

	private static function filesystem(): ?\WP_Filesystem_Direct {
		if ( self::$fs !== null ) {
			return self::$fs;
		}

		if ( ! class_exists( '\WP_Filesystem_Base' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-base.php';
		}

		if ( ! class_exists( '\WP_Filesystem_Direct' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-direct.php';
		}

		if ( class_exists( '\WP_Filesystem_Direct' ) ) {
			self::$fs = new \WP_Filesystem_Direct( null );
		}

		return self::$fs;
	}
}
