<?php
/**
 * Theme support, image sizes, navigation menus, editor assets.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features.
 */
function nvd_theme_setup(): void {
	load_theme_textdomain( 'novaldy-custom', NVD_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Content width for embeds.
	$GLOBALS['content_width'] = 1200;

	// Navigation menus. Header navigation is managed in Appearance > Menus.
	register_nav_menus( array(
		'primary'       => __( 'Primary Navigation', 'novaldy-custom' ),
		'footer-quick'  => __( 'Footer Quick Links', 'novaldy-custom' ),
		'footer-useful' => __( 'Footer Useful Links', 'novaldy-custom' ),
		'footer-legal'  => __( 'Footer Legal Links', 'novaldy-custom' ),
		'social'        => __( 'Social Media Links', 'novaldy-custom' ),
	) );

	// Image sizes tuned to actual rendered card geometry (performance).
	add_image_size( 'nvd-service', 480, 360, true );
	add_image_size( 'nvd-portfolio', 720, 480, true );
	add_image_size( 'nvd-portfolio-sm', 360, 240, true );
	add_image_size( 'nvd-pricing', 640, 480, true );
	add_image_size( 'nvd-thumb', 160, 160, true );
}
add_action( 'after_setup_theme', 'nvd_theme_setup' );

/**
 * Section navigation owns its active state in JS via aria-current="location".
 * WordPress page classes/attributes must not pre-select Home on the homepage.
 */
function nvd_primary_nav_link_attributes( array $atts, $item, $args ): array {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'nvd_primary_nav_link_attributes', 10, 3 );

function nvd_primary_nav_css_classes( array $classes, $item, $args ): array {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $classes;
	}
	return array_values( array_filter( $classes, static function ( $class ) {
		return 0 !== strpos( (string) $class, 'current_' );
	} ) );
}
add_filter( 'nav_menu_css_class', 'nvd_primary_nav_css_classes', 10, 3 );

/**
 * Enqueue editor styling so the block editor reflects front-end appearance.
 */
function nvd_editor_assets(): void {
	wp_enqueue_style(
		'nvd-editor-style',
		NVD_THEME_URI . '/assets/css/editor-style.css',
		array(),
		NVD_THEME_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'nvd_editor_assets' );

/**
 * Register a reusable Quotes post type for stored form submissions.
 */
function nvd_register_quote_post_type(): void {
	register_post_type( 'nvd_quote', array(
		'labels'              => array(
			'name'          => __( 'Quote Requests', 'novaldy-custom' ),
			'singular_name' => __( 'Quote Request', 'novaldy-custom' ),
			'menu_name'     => __( 'Quote Requests', 'novaldy-custom' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'rewrite'             => false,
		'query_var'           => false,
		'has_archive'         => false,
		'supports'            => array( 'title', 'editor', 'custom-fields' ),
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'menu_icon'           => 'dashicons-email-alt',
	) );
}
add_action( 'init', 'nvd_register_quote_post_type' );
