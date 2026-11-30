<?php
/**
 * Minimal WordPress stubs so pure functions can be unit-tested WITHOUT a full
 * WordPress install / database. These are TEST DOUBLES only; production uses
 * real WordPress APIs. Not loaded by the theme at runtime.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}
if ( ! defined( 'NVD_THEME_DIR' ) ) { define( 'NVD_THEME_DIR', dirname( __DIR__ ) ); }
if ( ! defined( 'NVD_THEME_URI' ) ) { define( 'NVD_THEME_URI', '' ); }
if ( ! defined( 'NVD_THEME_VERSION' ) ) { define( 'NVD_THEME_VERSION', 'test' ); }

// i18n no-op.
if ( ! function_exists( '__' ) ) {
	function __( string $text, string $domain = 'default' ): string { return $text; }
}
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( string $text, string $domain = 'default' ): string { return htmlspecialchars( $text, ENT_QUOTES ); }
}
if ( ! function_exists( 'esc_attr__' ) ) {
	function esc_attr__( string $text, string $domain = 'default' ): string { return htmlspecialchars( $text, ENT_QUOTES ); }
}

// Hook no-ops.
if ( ! function_exists( 'add_action' ) ) { function add_action( ...$a ): void {} }
if ( ! function_exists( 'add_filter' ) ) { function add_filter( ...$a ): void {} }

// Slashes.
if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) { return is_array( $value ) ? array_map( 'wp_unslash', $value ) : stripslashes( (string) $value ); }
}

// Sanitization (simplified but behavior-compatible for tested inputs).
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $s ): string { $s = strip_tags( (string) $s ); return trim( preg_replace( '/[\r\n\t\0\x0B]+/', ' ', $s ) ); }
}
if ( ! function_exists( 'sanitize_textarea_field' ) ) {
	function sanitize_textarea_field( $s ): string { $s = preg_replace( '#<(script|style)\b[^>]*>.*?</\1>#is', '', (string) $s ); return trim( strip_tags( $s ) ); }
}
if ( ! function_exists( 'sanitize_email' ) ) {
	function sanitize_email( $s ): string { return preg_replace( '/[^a-zA-Z0-9!#$%&\'*+\/=?^_`{|}~.@-]/', '', (string) $s ); }
}
if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url, $protocols = null ): string { return trim( (string) $url ); }
}
if ( ! function_exists( 'absint' ) ) { function absint( $n ): int { return max( 0, (int) $n ); } }
if ( ! function_exists( 'home_url' ) ) {
	function home_url( string $path = '' ): string { return 'https://wordpress.test' . ( '' !== $path ? '/' . ltrim( $path, '/' ) : '' ); }
}
if ( ! function_exists( 'wp_parse_url' ) ) {
	function wp_parse_url( $url, $component = -1 ) { return -1 === $component ? parse_url( (string) $url ) : parse_url( (string) $url, (int) $component ); }
}
if ( ! function_exists( 'get_post_meta' ) ) {
	function get_post_meta( $post_id, $key = '', $single = false ) {
		$value = $GLOBALS['nvd_test_meta'][ (int) $post_id ][ $key ] ?? '';
		return $single ? $value : ( '' === $value ? array() : array( $value ) );
	}
}
if ( ! function_exists( 'is_email' ) ) {
	function is_email( $email ): bool { return (bool) filter_var( (string) $email, FILTER_VALIDATE_EMAIL ); }
}
if ( ! function_exists( 'sanitize_html_class' ) ) {
	function sanitize_html_class( $c ): string { return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $c ); }
}
if ( ! function_exists( 'wp_kses_post' ) ) { function wp_kses_post( $s ): string { return strip_tags( (string) $s, '<p><br><em><strong><a><ul><ol><li>' ); } }
if ( ! function_exists( 'get_option' ) ) {
	function get_option( string $key, $default = false ) { return $GLOBALS['nvd_test_options'][ $key ] ?? $default; }
}
if ( ! function_exists( 'get_theme_mod' ) ) {
	function get_theme_mod( string $key, $default = false ) { return $GLOBALS['nvd_test_theme_mods'][ $key ] ?? $default; }
}

/**
 * Minimal kses honoring an allowlist (for testing nvd_kses_headline contract).
 */
if ( ! function_exists( 'wp_kses' ) ) {
	function wp_kses( $html, $allowed_html ): string {
		$html = (string) $html;
		// Strip dangerous elements entirely.
		$html = preg_replace( '#<(script|iframe|object|embed|style)\b[^>]*>.*?</\1>#is', '', $html );
		$html = preg_replace( '#<(script|iframe|object|embed|style)\b[^>]*/?>#is', '', $html );
		// Strip HTML comments.
		$html = preg_replace( '#<!--.*?-->#s', '', $html );
		// Remove any tag not in allowlist.
		$allowed_tags = array_keys( is_array( $allowed_html ) ? $allowed_html : array() );
		$html = preg_replace_callback( '#</?([a-zA-Z0-9]+)\b[^>]*>#', static function ( $m ) use ( $allowed_tags ) {
			$tag = strtolower( $m[1] );
			if ( ! in_array( $tag, $allowed_tags, true ) ) { return ''; }
			// Keep only whitelisted attributes (class for span/mark); drop on* + style + href etc.
			return '<' . ( strpos( $m[0], '/' ) === 1 ? '/' : '' ) . $tag . '>';
		}, $html );
		return $html;
	}
}

// Load theme pure modules (order mirrors functions.php subset).
require_once NVD_THEME_DIR . '/inc/render.php';
require_once NVD_THEME_DIR . '/inc/helpers.php';
require_once NVD_THEME_DIR . '/inc/form.php';
require_once NVD_THEME_DIR . '/inc/meta-boxes.php';
