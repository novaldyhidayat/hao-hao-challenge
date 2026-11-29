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
		'nvd_color_background' => array( 'label' => __( 'Main Background', 'novaldy-custom' ), 'default' => '#000000' ),
		'nvd_color_surface'    => array( 'label' => __( 'Dark Surface', 'novaldy-custom' ), 'default' => '#0C1512' ),
		'nvd_color_deep'       => array( 'label' => __( 'Deep Green', 'novaldy-custom' ), 'default' => '#1D3427' ),
		'nvd_color_muted'      => array( 'label' => __( 'Muted Green', 'novaldy-custom' ), 'default' => '#4D9344' ),
		'nvd_color_primary'    => array( 'label' => __( 'Primary Neon Green', 'novaldy-custom' ), 'default' => '#5BC952' ),
		'nvd_color_soft'       => array( 'label' => __( 'Soft Green Text', 'novaldy-custom' ), 'default' => '#8EBB8E' ),
		'nvd_color_border'     => array( 'label' => __( 'Green Border', 'novaldy-custom' ), 'default' => '#183B31' ),
		'nvd_color_text'       => array( 'label' => __( 'Primary Text', 'novaldy-custom' ), 'default' => '#FFFFFF' ),
		'nvd_color_cyan'       => array( 'label' => __( 'Cyan Accent', 'novaldy-custom' ), 'default' => '#59AFC0' ),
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
		'default'           => 1440,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'nvd_container_width', array(
		'label'       => __( 'Container Width (px)', 'novaldy-custom' ),
		'section'     => 'nvd_layout',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 768, 'max' => 1920, 'step' => 1 ),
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
		'--color-background' => 'nvd_color_background',
		'--color-surface'    => 'nvd_color_surface',
		'--color-deep'       => 'nvd_color_deep',
		'--color-muted'      => 'nvd_color_muted',
		'--color-primary'    => 'nvd_color_primary',
		'--color-soft'       => 'nvd_color_soft',
		'--color-border'     => 'nvd_color_border',
		'--color-text'       => 'nvd_color_text',
		'--color-cyan'       => 'nvd_color_cyan',
	);

	$rules = array();
	foreach ( $map as $css_var => $setting ) {
		$value = get_theme_mod( $setting, '' );
		if ( is_string( $value ) && '' !== $value ) {
			$rules[] = $css_var . ':' . esc_attr( $value );
		}
	}

	$container = get_theme_mod( 'nvd_container_width', 1440 );
	$rules[]   = '--container-width:' . absint( $container ) . 'px';

	$base = get_theme_mod( 'nvd_base_font_size', 16 );
	$rules[] = '--font-size-base:' . absint( $base ) . 'px';

	if ( empty( $rules ) ) {
		return;
	}

	// Inline global tokens only; no page content.
	printf(
		'<style id="nvd-customizer-tokens">:root{%s}</style>',
		esc_html( implode( ';', $rules ) )
	);
}
add_action( 'wp_head', 'nvd_customizer_css', 5 );
