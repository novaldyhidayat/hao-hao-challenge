<?php
/**
 * Small, pure helpers.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a WordPress responsive image from an attachment ID.
 * Uses srcset/sizes + lazy loading; never outputs a broken image.
 */
function nvd_image( int $attachment_id, string $size, string $alt = '', array $attr = array() ): string {
	if ( $attachment_id <= 0 || ! wp_attachment_is_image( $attachment_id ) ) {
		return '';
	}

	$defaults = array(
		'loading'  => 'lazy',
		'decoding' => 'async',
	);
	if ( '' !== $alt ) {
		$defaults['alt'] = $alt;
	} else {
		// Use attachment alt text if present; otherwise empty (decorative).
		$defaults['alt'] = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	}

	return wp_get_attachment_image( $attachment_id, $size, false, array_merge( $defaults, $attr ) );
}

/**
 * Safe URL output for links.
 */
function nvd_url( string $url, string $fallback = '#' ): string {
	$url = trim( $url );
	if ( '' === $url ) {
		return $fallback;
	}
	return $url;
}

/**
 * Whether a URL points to an external origin.
 */
function nvd_is_external( string $url ): bool {
	if ( '' === $url || '#' === $url ) {
		return false;
	}
	$home = wp_parse_url( home_url( '/' ) );
	$link = wp_parse_url( $url );
	if ( empty( $link['host'] ) ) {
		return false;
	}
	return ! empty( $home['host'] ) && strtolower( $link['host'] ) !== strtolower( $home['host'] );
}

/**
 * Link target/rel attributes for a URL.
 */
function nvd_link_attrs( string $url, bool $new_tab = false ): string {
	$attrs = '';
	if ( $new_tab || nvd_is_external( $url ) ) {
		$attrs .= ' target="_blank" rel="noopener noreferrer"';
	}
	return $attrs;
}

/**
 * Sanitize a non-negative integer.
 */
function nvd_sanitize_int( $value ): int {
	return is_numeric( $value ) ? max( 0, (int) $value ) : 0;
}

/**
 * Get a repeatable row field as string.
 */
function nvd_row_string( array $row, string $key, string $default = '' ): string {
	return isset( $row[ $key ] ) && is_string( $row[ $key ] ) && '' !== $row[ $key ] ? $row[ $key ] : $default;
}
