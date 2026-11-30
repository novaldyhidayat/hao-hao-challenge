<?php
/**
 * Asset loading. Critical base first; deferred JS; no blocking.
 *
 * Conditional, maintainable registry. Global assets always; homepage-specific
 * assets only on the homepage; carousel/form/navigation JS only when the
 * matching markup exists; admin assets isolated in meta-boxes.php. Preserves
 * dependency order, cache busting (filemtime), defer. Nothing required by the
 * active template is unloaded.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset registry.
 *
 * Each CSS module: rel path, scope. Scope: 'global' (always) | 'homepage' | 'last'.
 * Order matters (tokens -> base -> ... -> responsive -> print).
 *
 * @return array<string,array{rel:string,scope:string}>
 */
function nvd_css_registry(): array {
	return array(
		// Global chrome + system.
		'nvd-tokens'      => array( 'rel' => '/assets/css/tokens.css', 'scope' => 'global' ),
		'nvd-base'        => array( 'rel' => '/assets/css/base.css', 'scope' => 'global' ),
		'nvd-layout'      => array( 'rel' => '/assets/css/layout.css', 'scope' => 'global' ),
		'nvd-components'  => array( 'rel' => '/assets/css/components.css', 'scope' => 'global' ),
		'nvd-header'      => array( 'rel' => '/assets/css/header.css', 'scope' => 'global' ),
		'nvd-footer'      => array( 'rel' => '/assets/css/footer.css', 'scope' => 'global' ),
		// Homepage-only sections.
		'nvd-atmosphere'  => array( 'rel' => '/assets/css/atmosphere.css', 'scope' => 'homepage' ),
		'nvd-hero'        => array( 'rel' => '/assets/css/hero.css', 'scope' => 'homepage' ),
		'nvd-form'        => array( 'rel' => '/assets/css/form.css', 'scope' => 'homepage' ),
		'nvd-sections'    => array( 'rel' => '/assets/css/sections.css', 'scope' => 'homepage' ),
		'nvd-pricing'     => array( 'rel' => '/assets/css/pricing.css', 'scope' => 'homepage' ),
		'nvd-portfolio'   => array( 'rel' => '/assets/css/portfolio.css', 'scope' => 'homepage' ),
		'nvd-statistics'  => array( 'rel' => '/assets/css/statistics.css', 'scope' => 'homepage' ),
		'nvd-contact'     => array( 'rel' => '/assets/css/contact.css', 'scope' => 'homepage' ),
		// Animation layer (subtle; reduced-motion safe). Before responsive overrides.
		'nvd-animations'  => array( 'rel' => '/assets/css/animations.css', 'scope' => 'last' ),
		// Responsive + print LAST (enqueued after global + homepage).
		'nvd-responsive'  => array( 'rel' => '/assets/css/responsive.css', 'scope' => 'last' ),
		'nvd-print'       => array( 'rel' => '/assets/css/print.css', 'scope' => 'last' ),
	);
}

/**
 * Cache-busting version from filemtime (no global).
 */
function nvd_asset_version( string $rel ): string {
	$path = NVD_THEME_DIR . $rel;
	return is_readable( $path ) ? (string) filemtime( $path ) : NVD_THEME_VERSION;
}

/**
 * Enqueue a single style with proper deps + cache busting.
 */
function nvd_enqueue_style( string $handle, string $rel, array $deps = array( 'nvd-font' ) ): void {
	wp_enqueue_style( $handle, NVD_THEME_URI . $rel, $deps, nvd_asset_version( $rel ) );
}

/**
 * Register + enqueue the shared webfont once. Single family. System fallback.
 */
function nvd_enqueue_font(): void {
	wp_enqueue_style(
		'nvd-font',
		'https://fonts.googleapis.com/css2?family=Oxanium:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
}

/**
 * Enqueue all global CSS (every frontend page).
 */
function nvd_enqueue_global_css(): void {
	foreach ( nvd_css_registry() as $handle => $cfg ) {
		if ( 'global' === $cfg['scope'] ) {
			// responsive/print depend on everything before them; WP preserves order.
			nvd_enqueue_style( $handle, $cfg['rel'] );
		}
	}
}

/**
 * Enqueue homepage-only CSS. Only on the front page.
 */
function nvd_enqueue_homepage_css(): void {
	if ( ! is_front_page() ) {
		return;
	}
	foreach ( nvd_css_registry() as $handle => $cfg ) {
		if ( 'homepage' === $cfg['scope'] ) {
			nvd_enqueue_style( $handle, $cfg['rel'] );
		}
	}
}

/**
 * Enqueue styles that must load LAST (responsive overrides + print).
 */
function nvd_enqueue_last_css(): void {
	foreach ( nvd_css_registry() as $handle => $cfg ) {
		if ( 'last' === $cfg['scope'] ) {
			nvd_enqueue_style( $handle, $cfg['rel'] );
		}
	}
}

/**
 * Enqueue a deferred vanilla script. No deps. in_footer.
 */
function nvd_enqueue_script_deferred( string $handle, string $rel ): void {
	wp_enqueue_script( $handle, NVD_THEME_URI . $rel, array(), nvd_asset_version( $rel ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}

/**
 * Navigation header exists on every frontend page (header.php). Its target +
 * toggle are always rendered, so navigation JS is required whenever the header
 * nav element is present. Not loaded in admin.
 */
function nvd_has_navigation(): bool {
	if ( is_admin() ) {
		return false;
	}
	// header.php always renders #nvd-header-nav + toggle; menu optional.
	return true;
}

/**
 * A carousel exists only where a carousel is rendered: front page + portfolio
 * has at least one project. (Avoids loading carousel JS needlessly.)
 */
function nvd_has_carousel(): bool {
	if ( ! is_front_page() ) {
		return false;
	}
	$home = nvd_homepage_id();
	if ( $home <= 0 ) {
		return false;
	}
	$portfolio = nvd_section_data( $home, 'nvd_portfolio' );
	$items     = isset( $portfolio['items'] ) && is_array( $portfolio['items'] ) ? $portfolio['items'] : array();
	return ! empty( $items );
}

/**
 * The quote form exists only on the front page (hero). Load form JS only then.
 */
function nvd_has_quote_form(): bool {
	if ( ! is_front_page() ) {
		return false;
	}
	return true; // hero always renders #quote-form on the homepage.
}

/**
 * Frontend entry. Small; delegates. Not one giant enqueue.
 */
function nvd_enqueue_assets(): void {
	nvd_enqueue_font();
	nvd_enqueue_global_css();
	nvd_enqueue_homepage_css();
	nvd_enqueue_last_css();

	if ( nvd_has_navigation() ) {
		nvd_enqueue_script_deferred( 'nvd-navigation', '/assets/js/navigation.js' );
	}
	if ( nvd_has_carousel() ) {
		nvd_enqueue_script_deferred( 'nvd-carousel', '/assets/js/carousel.js' );
	}
	if ( nvd_has_quote_form() ) {
		nvd_enqueue_script_deferred( 'nvd-form', '/assets/js/form.js' );
		// Same schema-backed map used by PHP notices; no duplicated JS copy.
		wp_localize_script(
			'nvd-form',
			'nvdFormMessages',
			function_exists( 'nvd_form_messages' ) ? nvd_form_messages() : array()
		);
	}
	// Subtle animations: homepage only; graceful without JS + reduced-motion safe.
	if ( nvd_has_animations() ) {
		nvd_enqueue_script_deferred( 'nvd-animations', '/assets/js/animations.js' );
	}
}

/**
 * Animations enhance the homepage only; never required for content. Not admin.
 */
function nvd_has_animations(): bool {
	if ( is_admin() ) { return false; }
	return is_front_page();
}
add_action( 'wp_enqueue_scripts', 'nvd_enqueue_assets' );

/**
 * Customizer global tokens run after enqueue (see inc/customizer.php).
 * Admin assets are registered separately in inc/meta-boxes.php (isolated).
 */
