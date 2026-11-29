<?php
/**
 * Global theme settings only. NO page-specific content here.
 *
 * Page content lives on the Homepage (Pages > Homepage). This panel exposes
 * global design tokens + chrome that apply site-wide.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep the shared container inside the approved range.
 */
function nvd_sanitize_container_width( $value ): int {
	return max( 1180, min( 1240, absint( $value ) ) );
}

/**
 * Register global customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function nvd_customize_register( WP_Customize_Manager $wp_customize ): void {

	$wp_customize->add_panel( 'nvd_global', array(
		'title'       => __( 'Global Theme Settings', 'novaldy-custom' ),
		'description' => __( 'Site-wide design tokens and chrome. Page content is edited on Pages > Homepage.', 'novaldy-custom' ),
		'priority'    => 30,
	) );

	// --- Global colors -----------------------------------------------------
	$wp_customize->add_section( 'nvd_colors', array(
		'title' => __( 'Global Colors', 'novaldy-custom' ),
		'panel' => 'nvd_global',
	) );

	$color_defaults = array(
		'nvd_color_background' => array( 'label' => __( 'Main Background', 'novaldy-custom' ), 'default' => '#020705' ),
		'nvd_color_surface'    => array( 'label' => __( 'Dark Surface', 'novaldy-custom' ), 'default' => '#071811' ),
		'nvd_color_deep'       => array( 'label' => __( 'Deep Green', 'novaldy-custom' ), 'default' => '#123324' ),
		'nvd_color_muted'      => array( 'label' => __( 'Muted Green', 'novaldy-custom' ), 'default' => '#4d9344' ),
		'nvd_color_primary'    => array( 'label' => __( 'Primary Neon Green', 'novaldy-custom' ), 'default' => '#61e85b' ),
		'nvd_color_soft'       => array( 'label' => __( 'Soft Green Text', 'novaldy-custom' ), 'default' => '#9aaea4' ),
		'nvd_color_border'     => array( 'label' => __( 'Green Border', 'novaldy-custom' ), 'default' => 'rgba(99, 238, 111, 0.18)' ),
		'nvd_color_text'       => array( 'label' => __( 'Primary Text', 'novaldy-custom' ), 'default' => '#f3f8f5' ),
		'nvd_color_cyan'       => array( 'label' => __( 'Cyan Accent', 'novaldy-custom' ), 'default' => '#47d9e8' ),
	);

	foreach ( $color_defaults as $setting => $args ) {
		$wp_customize->add_setting( $setting, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'nvd_sanitize_hex_color',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, array(
			'label'   => $args['label'],
			'section' => 'nvd_colors',
		) ) );
	}

	// --- Global layout -----------------------------------------------------
	$wp_customize->add_section( 'nvd_layout', array(
		'title' => __( 'Global Layout', 'novaldy-custom' ),
		'panel' => 'nvd_global',
	) );

	$wp_customize->add_setting( 'nvd_container_width', array(
		'default'           => 1200,
		'sanitize_callback' => 'nvd_sanitize_container_width',
	) );
	$wp_customize->add_control( 'nvd_container_width', array(
		'label'       => __( 'Container Width (px)', 'novaldy-custom' ),
		'section'     => 'nvd_layout',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 1180, 'max' => 1240, 'step' => 1 ),
	) );

	$wp_customize->add_setting( 'nvd_base_font_size', array(
		'default'           => 16,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'nvd_base_font_size', array(
		'label'       => __( 'Base Font Size (px)', 'novaldy-custom' ),
		'section'     => 'nvd_layout',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 13, 'max' => 22, 'step' => 1 ),
	) );

	// Logo is WordPress core custom logo control (Appearance > Customize > Site Identity),
	// exposed here as a note only. We rely on theme support 'custom-logo'.
}
add_action( 'customize_register', 'nvd_customize_register' );

/**
 * Sanitize a hex color, falling back to empty string.
 */
function nvd_sanitize_hex_color( $value ): string {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( '' === $value ) {
		return '';
	}
	$sanitized = sanitize_hex_color( $value );
	return is_string( $sanitized ) ? $sanitized : '';
}

/**
 * Emit global CSS variables from customizer settings (global tokens only).
 */
function nvd_customizer_css(): void {
	$map = array(
		'--color-background'   => 'nvd_color_background',
		'--color-bg'           => 'nvd_color_background',
		'--color-surface'      => 'nvd_color_surface',
		'--color-deep'         => 'nvd_color_deep',
		'--color-muted'        => 'nvd_color_muted',
		'--color-primary'      => 'nvd_color_primary',
		'--color-primary-hover' => 'nvd_color_primary',
		'--color-soft'         => 'nvd_color_soft',
		'--color-text-muted'   => 'nvd_color_soft',
		'--color-border'       => 'nvd_color_border',
		'--color-text'         => 'nvd_color_text',
		'--color-cyan'         => 'nvd_color_cyan',
		'--color-secondary'    => 'nvd_color_cyan',
	);

	$rules = array();
	foreach ( $map as $css_var => $setting ) {
		$value = get_theme_mod( $setting, '' );
		if ( is_string( $value ) && '' !== $value ) {
			$rules[] = $css_var . ':' . esc_attr( $value );
		}
	}

	// Keep the shared container inside the approved 1180–1240px range.
	$container = max( 1180, min( 1240, absint( get_theme_mod( 'nvd_container_width', 1200 ) ) ) );
	$rules[]   = '--container-max:' . $container . 'px';
	$rules[]   = '--container-width:' . $container . 'px';

	$base = get_theme_mod( 'nvd_base_font_size', 16 );
	$rules[] = '--font-size-base:' . absint( $base ) . 'px';

	if ( empty( $rules ) ) {
		return;
	}

	// Global tokens only (no page content), attached to our token stylesheet
	// via the WordPress API rather than hand-printed inline CSS in a template.
	$css = ':root{' . implode( ';', $rules ) . '}';
	wp_add_inline_style( 'nvd-tokens', $css );
}
add_action( 'wp_enqueue_scripts', 'nvd_customizer_css', 20 );
