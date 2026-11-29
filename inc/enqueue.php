<?php
/**
 * Asset loading. Critical base first; deferred JS; no blocking.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ordered CSS modules. Each is a logical, small file.
 */
function nvd_css_modules(): array {
	return array(
		'tokens'      => '/assets/css/tokens.css',
		'base'        => '/assets/css/base.css',
		'layout'      => '/assets/css/layout.css',
		'components'  => '/assets/css/components.css',
		'header'      => '/assets/css/header.css',
		'hero'        => '/assets/css/hero.css',
		'form'        => '/assets/css/form.css',
		'sections'    => '/assets/css/sections.css',
		'pricing'     => '/assets/css/pricing.css',
		'portfolio'   => '/assets/css/portfolio.css',
		'statistics'  => '/assets/css/statistics.css',
		'footer'      => '/assets/css/footer.css',
		'responsive'  => '/assets/css/responsive.css',
		'print'       => '/assets/css/print.css',
	);
}

/**
 * Enqueue front-end assets.
 */
function nvd_enqueue_assets(): void {
	$version = NVD_THEME_VERSION;

	// Single font family, self-served via Google Fonts CDN with system fallback.
	// "Oxanium": geometric, futuristic, technology-oriented. No second family.
	wp_enqueue_style(
		'nvd-font',
		'https://fonts.googleapis.com/css2?family=Oxanium:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	foreach ( nvd_css_modules() as $handle => $rel ) {
		$path = NVD_THEME_DIR . $rel;
		$ver  = is_readable( $path ) ? (string) filemtime( $path ) : $version;
		wp_enqueue_style( 'nvd-' . $handle, NVD_THEME_URI . $rel, array( 'nvd-font' ), $ver );
	}

	// Deferred, non-blocking vanilla JS. No dependencies.
	$js_deps = array();
	wp_enqueue_script( 'nvd-navigation', NVD_THEME_URI . '/assets/js/navigation.js', $js_deps, nvd_asset_version( '/assets/js/navigation.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'nvd-carousel', NVD_THEME_URI . '/assets/js/carousel.js', $js_deps, nvd_asset_version( '/assets/js/carousel.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'nvd-form', NVD_THEME_URI . '/assets/js/form.js', $js_deps, nvd_asset_version( '/assets/js/form.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'nvd_enqueue_assets' );

/**
 * Asset version helper (cache busting) without a global.
 */
function nvd_asset_version( string $rel ): string {
	$path = NVD_THEME_DIR . $rel;
	return is_readable( $path ) ? (string) filemtime( $path ) : NVD_THEME_VERSION;
}
