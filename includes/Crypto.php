<?php

namespace TameshkFlow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Crypto {

	private const CIPHER = 'aes-256-cbc';
	private const PREFIX = 'enc:v1:';

	public static function encrypt( string $plaintext ): string {
		if ( $plaintext === '' ) {
			return '';
		}

		if ( ! function_exists( 'openssl_encrypt' ) ) {
			return base64_encode( $plaintext );
		}

		$iv_length = openssl_cipher_iv_length( self::CIPHER );
		if ( ! is_int( $iv_length ) || $iv_length <= 0 ) {
			return base64_encode( $plaintext );
		}

		try {
			$iv = random_bytes( $iv_length );
		} catch ( \Throwable ) {
			return base64_encode( $plaintext );
		}

		$encrypted = openssl_encrypt( $plaintext, self::CIPHER, self::enc_key(), OPENSSL_RAW_DATA, $iv );
		if ( $encrypted === false ) {
			return base64_encode( $plaintext );
		}

		$mac = hash_hmac( 'sha256', $iv . $encrypted, self::mac_key(), true );

		return self::PREFIX . base64_encode( $iv . $mac . $encrypted );
	}

	public static function decrypt( string $payload ): string {
		if ( $payload === '' ) {
			return '';
		}

		if ( ! str_starts_with( $payload, self::PREFIX ) ) {
			$decoded = base64_decode( $payload, true );

			return is_string( $decoded ) ? $decoded : '';
		}

		if ( ! function_exists( 'openssl_decrypt' ) ) {
			return '';
		}

		$raw = base64_decode( substr( $payload, strlen( self::PREFIX ) ), true );
		if ( ! is_string( $raw ) ) {
			return '';
		}

		$iv_length = openssl_cipher_iv_length( self::CIPHER );
		if ( ! is_int( $iv_length ) || strlen( $raw ) <= $iv_length + 32 ) {
			return '';
		}

		$iv         = substr( $raw, 0, $iv_length );
		$mac        = substr( $raw, $iv_length, 32 );
		$ciphertext = substr( $raw, $iv_length + 32 );

		$expected_mac = hash_hmac( 'sha256', $iv . $ciphertext, self::mac_key(), true );
		if ( ! hash_equals( $expected_mac, $mac ) ) {
			return '';
		}

		$decrypted = openssl_decrypt( $ciphertext, self::CIPHER, self::enc_key(), OPENSSL_RAW_DATA, $iv );

		return is_string( $decrypted ) ? $decrypted : '';
	}

	private static function enc_key(): string {
		return hash( 'sha256', wp_salt( 'auth' ) . '|tameshkflow_enc', true );
	}

	private static function mac_key(): string {
		return hash( 'sha256', wp_salt( 'secure_auth' ) . '|tameshkflow_mac', true );
	}
}
