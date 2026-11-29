<?php
/**
 * Reusable button. Renders <a> for URLs, <button> for type=submit.
 * Args: label, url, variant(primary|secondary|ghost), size(sm|md|lg),
 *       class, type, name, value, attrs(string), icon, icon_position, new_tab.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$label    = isset( $args['label'] ) ? (string) $args['label'] : '';
$url      = isset( $args['url'] ) ? (string) $args['url'] : '';
$variant_raw = isset( $args['variant'] ) ? (string) $args['variant'] : 'primary';
$variant  = in_array( $variant_raw, array( 'primary', 'secondary', 'ghost' ), true ) ? $variant_raw : 'primary';
$size_raw = isset( $args['size'] ) ? (string) $args['size'] : 'md';
$size     = in_array( $size_raw, array( 'sm', 'md', 'lg' ), true ) ? $size_raw : 'md';
$class    = isset( $args['class'] ) ? (string) $args['class'] : '';
$icon     = isset( $args['icon'] ) ? (string) $args['icon'] : '';
$icon_pos = ( $args['icon_position'] ?? 'right' ) === 'left' ? 'left' : 'right';
$new_tab  = ! empty( $args['new_tab'] );

$classes = trim( sprintf( 'nvd-button nvd-button--%s nvd-button--%s %s', $variant, $size, $class ) );

if ( '' === $label && '' === $icon ) {
	return;
}

$icon_html = '' !== $icon ? nvd_icon( $icon, 'nvd-button__icon' ) : '';

// Submit button mode.
if ( ( $args['type'] ?? '' ) === 'submit' ) {
	printf(
		'<button type="submit" class="%s"%s>%s%s%s</button>',
		esc_attr( $classes ),
		! empty( $args['name'] ) ? ' name="' . esc_attr( $args['name'] ) . '" value="' . esc_attr( (string) ( $args['value'] ?? '' ) ) . '"' : '',
		$icon_pos === 'left' ? $icon_html : '',
		'<span class="nvd-button__label">' . esc_html( $label ) . '</span>',
		$icon_pos === 'right' ? $icon_html : ''
	);
	return;
}

// Link mode: never emit a dead '#' link.
if ( '' === $url ) {
	return;
}
printf(
	'<a class="%s" href="%s"%s>%s%s%s</a>',
	esc_attr( $classes ),
	esc_url( $url ),
	nvd_link_attrs( $url, $new_tab ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- safe attr string.
	$icon_pos === 'left' ? $icon_html : '',
	esc_html( $label ),
	$icon_pos === 'right' ? $icon_html : ''
);
