<?php
/**
 * Reusable rendering API. Components receive explicit data, escape output,
 * and never reach into globals. Markup is never duplicated across sections.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a template part with isolated args (WordPress passes $args to part).
 */
function nvd_render( string $slug, array $args = array(), string $name = '' ): void {
	get_template_part( $slug, $name, $args );
}

/**
 * Render a reusable component from template-parts/components.
 */
function nvd_component( string $name, array $args = array() ): void {
	get_template_part( 'template-parts/components/' . $name, null, $args );
}

/**
 * Allowed inline markup for editable headlines. Supports green highlight
 * via <mark> (and em/strong/span). Everything else is stripped.
 */
function nvd_kses_headline( string $html ): string {
	// Defensively drop script/style elements (incl. contents) before kses.
	$html = (string) preg_replace( '#<(script|style)\b[^>]*>.*?</\1>#is', '', $html );
	$html = (string) preg_replace( '#<(script|style)\b[^>]*/?>#is', '', $html );

	return wp_kses(
		$html,
		array(
			'mark'   => array( 'class' => array() ),
			'em'     => array(),
			'strong' => array(),
			'span'   => array( 'class' => array() ),
			'br'     => array(),
		)
	);
}

/**
 * Rich body kses for editable descriptions (light markup only).
 */
function nvd_kses_body( string $html ): string {
	return wp_kses_post( $html );
}

/**
 * Read a scalar meta field with type-safe default.
 */
function nvd_meta_string( int $post_id, string $key, string $default = '' ): string {
	$value = get_post_meta( $post_id, $key, true );
	return is_string( $value ) && '' !== $value ? $value : $default;
}

/**
 * Read an array meta field.
 */
function nvd_meta_array( int $post_id, string $key ): array {
	$value = get_post_meta( $post_id, $key, true );
	return is_array( $value ) ? $value : array();
}

/**
 * Current homepage id (front page) or 0.
 */
function nvd_homepage_id(): int {
	$front = (int) get_option( 'page_on_front' );
	return $front > 0 ? $front : 0;
}

/**
 * Inline SVG icon. Returns markup; caller is responsible for context.
 * Decorative icons are aria-hidden. No external asset, no broken refs.
 */
function nvd_icon( string $name, string $class = '', string $title = '' ): string {
	$paths = nvd_icon_paths();
	$inner = $paths[ $name ] ?? $paths['sparkles'];

	$classes = trim( 'nvd-icon ' . $class );
	$a11y    = '' !== $title
		? 'role="img" aria-label="' . esc_attr( $title ) . '"'
		: 'aria-hidden="true" focusable="false"';

	return sprintf(
		'<svg class="%1$s" viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" %2$s>%3$s</svg>',
		esc_attr( $classes ),
		$a11y,
		$inner
	);
}

/**
 * Output an icon (escaped SVG we constructed ourselves).
 */
function nvd_icon_out( string $name, string $class = '', string $title = '' ): void {
	echo nvd_icon( $name, $class, $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG built from a fixed allowlist.
}

/**
 * Icon library: inner SVG geometry only. Keys are stable identifiers.
 *
 * @return array<string,string>
 */
function nvd_icon_paths(): array {
	return array(
		'check'        => '<polyline points="20 6 9 17 4 12"/>',
		'check-circle' => '<circle cx="12" cy="12" r="9"/><polyline points="8 12 11 15 16 9"/>',
		'sparkles'     => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2 2M16 16l2 2M18 6l-2 2M8 16l-2 2"/>',
		'layers'       => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'code'         => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
		'globe'        => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'rocket'       => '<path d="M5 15c-1 1-1 3 0 4 1 1 3 1 4 0l9-9a3 3 0 0 0-4-4l-9 9z"/><path d="M9 15l-3 3M14 9l3-3"/><path d="M2 22l4-1 1-4"/>',
		'zap'          => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
		'cpu'          => '<rect x="6" y="6" width="12" height="12" rx="1"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M1 9h3M1 15h3M20 9h3M20 15h3"/>',
		'smartphone'   => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
		'message'      => '<path d="M21 15a2 2 0 0 1-2 2H8l-4 4V5a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2z"/>',
		'palette'      => '<circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="9.5" r="1"/><circle cx="15.5" cy="9.5" r="1"/><circle cx="9" cy="15" r="1"/>',
		'search'       => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'users'        => '<circle cx="9" cy="8" r="3"/><path d="M2 20a7 7 0 0 1 14 0"/><path d="M16 5a3 3 0 0 1 0 6M22 20a7 7 0 0 0-5-6.7"/>',
		'target'       => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
		'shield'       => '<path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5l8-3z"/>',
		'shield-check' => '<path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5l8-3z"/><polyline points="9 12 11 14 15 10"/>',
		'lock'         => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
		'key'          => '<circle cx="8" cy="14" r="4"/><path d="M11 11l9-9M16 6l3 3M14 8l3 3"/>',
		'database'     => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
		'server'       => '<rect x="3" y="3" width="18" height="7" rx="1"/><rect x="3" y="14" width="18" height="7" rx="1"/><path d="M7 7h.01M7 18h.01"/>',
		'cloud'        => '<path d="M7 18a4 4 0 0 1 .5-8 5 5 0 0 1 9.5 1 3.5 3.5 0 0 1-1 7H7z"/>',
		'payment'      => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
		'refresh'      => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.5 9a9 9 0 0 1 14.8-3.3L23 10M1 14l4.7 4.3A9 9 0 0 0 20.5 15"/>',
		'bar-chart'    => '<path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7"/><rect x="12" y="6" width="3" height="11"/><rect x="17" y="13" width="3" height="4"/>',
		'trending-up'  => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
		'gauge'        => '<path d="M12 14l4-4"/><path d="M3.5 18a9 9 0 1 1 17 0"/>',
		'star'         => '<polygon points="12 2 15 9 22 9 16.5 14 18.5 22 12 17.5 5.5 22 7.5 14 2 9 9 9 12 2"/>',
		'headphones'   => '<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><path d="M21 14a2 2 0 0 1-2 2h-1v-5h1a2 2 0 0 1 2 2zM3 14a2 2 0 0 0 2 2h1v-5H5a2 2 0 0 0-2 2z"/>',
		'box'          => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/>',
		'arrow-left'   => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
		'arrow-right'  => '<path d="M5 12h14M12 5l7 7-7 7"/>',
		'phone'        => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.4-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/>',
		'map-pin'      => '<path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'whatsapp'     => '<path d="M3 21l1.3-4.4A8.5 8.5 0 1 1 8.4 19.7L3 21z"/><path d="M9 9c.3 1.5 1.4 2.6 3 3l1-1 2 .5c-.2 1-1 1.5-1.5 1.5-2.5-.5-4.5-2.5-5-5 .1-.6.5-1.3 1.5-1.5l.5 2-1.5 1z" fill="currentColor" stroke="none"/>',
		'facebook'     => '<path d="M15 3h-2a4 4 0 0 0-4 4v3H6v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h3z" fill="currentColor" stroke="none"/>',
		'twitter'      => '<path d="M4 4l16 16M20 4L4 20" stroke="currentColor"/>',
		'instagram'    => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
		'linkedin'     => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 10v7M7 7v.01M11 17v-4a2 2 0 0 1 4 0v4M11 17v-7" />',
		'youtube'      => '<rect x="2" y="5" width="20" height="14" rx="4"/><polygon points="10 9 15 12 10 15 10 9" fill="currentColor" stroke="none"/>',
		'x'            => '<path d="M4 4l16 16M20 4L4 20"/>',
		'close'        => '<path d="M18 6L6 18M6 6l12 12"/>',
		'menu'         => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'package'      => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/>',
		// Consistent monoline system for the landing page card/UI set.
		'browser'      => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/><path d="M7 13h4M7 16h8"/>',
		'app-window'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 13h3v3H8zM14 13h3M14 16h3"/>',
		'store'        => '<path d="M4 10v10h16V10"/><path d="M3 10l2-6h14l2 6a3 3 0 0 1-5 2 3 3 0 0 1-4 0 3 3 0 0 1-4 0 3 3 0 0 1-5-2z"/><path d="M10 20v-5h4v5"/>',
		'workflow'     => '<rect x="2" y="4" width="6" height="5" rx="1"/><rect x="16" y="4" width="6" height="5" rx="1"/><rect x="9" y="16" width="6" height="5" rx="1"/><path d="M8 6.5h8M5 9v4h7v3M19 9v7h-4"/>',
		'devices'      => '<rect x="2" y="5" width="14" height="10" rx="1"/><path d="M6 19h6M9 15v4"/><rect x="16" y="9" width="6" height="12" rx="1"/><path d="M18 18h2"/>',
		'files'        => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h4M9 12h6M9 16h6"/>',
		'tools'        => '<path d="M14 6a4 4 0 0 0 5 5l-8 8-5-5 8-8z"/><path d="M4 20l3-3M17 3l4 4"/>',
		'compass'      => '<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5 5-2z"/>',
		'fingerprint'  => '<path d="M12 11a3 3 0 0 1 3 3c0 3-.5 5-1.5 7"/><path d="M9 14a3 3 0 0 1 6 0"/><path d="M6.5 9a7 7 0 0 1 11 0"/><path d="M4 6.5A10 10 0 0 1 20 6.5"/><path d="M12 4v4"/>',
		'activity'     => '<path d="M3 12h4l3-7 4 14 3-7h4"/>',
		'shield-link'  => '<path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5l8-3z"/><path d="M10 11a2.5 2.5 0 0 1 4 2M14 13a2.5 2.5 0 0 1-4 2"/>',
		'card-shield'  => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h3"/><path d="M15 12l3 1.5v2c0 1.5-1.2 2.7-3 3.5-1.8-.8-3-2-3-3.5v-2l3-1.5z"/>',
	);
}

/**
 * Render a simple <ul> link list from repeater rows (label/url). Escaped.
 *
 * @param array  $rows  Repeater rows.
 * @param string $class List class.
 */
function nvd_render_link_list( array $rows, string $class ): void {
	if ( empty( $rows ) ) {
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = nvd_row_string( $row, 'label' );
		$url   = nvd_row_string( $row, 'url' );
		if ( '' === $label || '' === $url ) {
			continue;
		}
		printf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( $url ),
			nvd_link_attrs( $url ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- safe attr string.
			esc_html( $label )
		);
	}
	echo '</ul>';
}
