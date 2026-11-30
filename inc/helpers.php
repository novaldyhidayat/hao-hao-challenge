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

if ( ! defined( 'NVD_STATS_LIMIT' ) ) {
	define( 'NVD_STATS_LIMIT', 4 );
}
if ( ! defined( 'NVD_CURRENCY_DEFAULT' ) ) {
	define( 'NVD_CURRENCY_DEFAULT', 'USD' );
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
function nvd_url( string $url, string $fallback = '' ): string {
	$url = trim( $url );
	if ( '' === $url ) {
		return $fallback;
	}
	return $url;
}

/**
 * Convert same-origin absolute URLs to root-relative URLs.
 *
 * Stored editor values stay untouched on existing installs; frontend readers
 * and future saves use this normalizer so a domain/SSL change does not leave
 * stale absolute links in content. External URLs are returned unchanged.
 */
function nvd_relative_url( string $url ): string {
	$url = trim( $url );
	if ( '' === $url || 0 !== strpos( $url, 'http' ) || ! function_exists( 'home_url' ) || ! function_exists( 'wp_parse_url' ) ) {
		return $url;
	}

	$home = wp_parse_url( home_url( '/' ) );
	$link = wp_parse_url( $url );
	if ( empty( $home['host'] ) || empty( $link['host'] ) ) {
		return $url;
	}
	if ( strtolower( (string) $home['host'] ) !== strtolower( (string) $link['host'] ) ) {
		return $url;
	}
	if ( (string) ( $home['port'] ?? '' ) !== (string) ( $link['port'] ?? '' ) ) {
		return $url;
	}

	$path = isset( $link['path'] ) && '' !== $link['path'] ? $link['path'] : '/';
	return $path
		. ( isset( $link['query'] ) ? '?' . $link['query'] : '' )
		. ( isset( $link['fragment'] ) ? '#' . $link['fragment'] : '' );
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

/**
 * Which source supplies a footer link group. Menus are authoritative; the
 * Homepage repeater is only an explicit fallback when no menu is assigned.
 */
function nvd_footer_link_source( bool $menu_assigned, array $fallback ): string {
	if ( $menu_assigned ) {
		return 'menu';
	}
	return empty( $fallback ) ? 'none' : 'fallback';
}

/**
 * Resolve a configured WordPress custom logo to a valid image attachment ID.
 */
function nvd_custom_logo_id( $raw, bool $is_image ): int {
	$id = absint( $raw );
	return ( $id > 0 && $is_image ) ? $id : 0;
}

/**
 * Normalize the CMS-editable "featured pricing package" flag.
 */
function nvd_is_featured_package( $value ): bool {
	if ( is_bool( $value ) ) {
		return $value;
	}
	return in_array( strtolower( trim( (string) $value ) ), array( '1', 'true', 'yes', 'on', 'featured' ), true );
}

/**
 * Strict ISO-style currency code: three uppercase ASCII letters.
 * Invalid values fall back to the documented default instead of guessing.
 */
function nvd_normalize_currency( $value ): string {
	$code = strtoupper( trim( (string) $value ) );
	return 1 === preg_match( '/^[A-Z]{3}$/', $code ) ? $code : NVD_CURRENCY_DEFAULT;
}

/**
 * Pure mirror of the admin repeater add-button rule.
 */
function nvd_can_add_repeater_row( int $count, $limit ): bool {
	$max = is_numeric( $limit ) ? (int) $limit : 0;
	return $max <= 0 || $count < $max;
}
