<?php
/**
 * Machine-readable structured data for the homepage.
 *
 * Uses only values already configured in Homepage meta / WordPress settings.
 * No invented ratings, reviews, clients, certifications, or contact details.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Emit JSON-LD on the front page.
 */
function nvd_output_structured_data(): void {
	if ( ! is_front_page() ) {
		return;
	}

	$home      = nvd_homepage_id();
	$site_url  = home_url( '/' );
	$site_name = wp_strip_all_tags( (string) get_bloginfo( 'name' ) );
	$hero      = $home > 0 ? nvd_section_data( $home, 'nvd_hero' ) : array();
	$services  = $home > 0 ? nvd_section_data( $home, 'nvd_services' ) : array();
	$pricing   = $home > 0 ? nvd_section_data( $home, 'nvd_pricing' ) : array();

	$description = nvd_row_string( $hero, 'description' );
	$currency    = nvd_normalize_currency( nvd_row_string( $pricing, 'currency', NVD_CURRENCY_DEFAULT ) );

	$service_list = array();
	if ( ! empty( $services['items'] ) && is_array( $services['items'] ) ) {
		foreach ( $services['items'] as $index => $item ) {
			if ( ! is_array( $item ) ) { continue; }
			$name = nvd_row_string( $item, 'title' );
			if ( '' === $name ) { continue; }
			$service_list[] = array(
				'@type'       => 'Service',
				'position'    => $index + 1,
				'name'        => $name,
				'description' => nvd_row_string( $item, 'description' ),
			);
		}
	}

	$offers = array();
	if ( ! empty( $pricing['packages'] ) && is_array( $pricing['packages'] ) ) {
		foreach ( $pricing['packages'] as $pkg ) {
			if ( ! is_array( $pkg ) ) { continue; }
			$name  = nvd_row_string( $pkg, 'name' );
			$price = nvd_row_string( $pkg, 'price' );
			$number = '' !== $price ? preg_replace( '/[^0-9.]/', '', $price ) : '';
			if ( '' === $name || '' === $number || ! is_numeric( $number ) ) { continue; }
			$offers[] = array(
				'@type'         => 'Offer',
				'name'          => $name,
				'price'         => (string) (float) $number,
				'priceCurrency' => $currency,
				'description'   => nvd_row_string( $pkg, 'description' ),
				'url'           => $site_url . '#nvd-pricing-heading',
			);
		}
	}

	$graph = array(
		array(
			'@type'    => 'WebSite',
			'@id'      => $site_url . '#website',
			'url'      => $site_url,
			'name'     => $site_name,
			'publisher' => array( '@id' => $site_url . '#organization' ),
		),
		array(
			'@type' => 'Organization',
			'@id'   => $site_url . '#organization',
			'name'  => $site_name,
			'url'   => $site_url,
		),
		array(
			'@type'           => 'WebPage',
			'@id'             => $site_url . '#webpage',
			'url'             => $site_url,
			'name'            => wp_strip_all_tags( (string) get_the_title( $home ) ),
			'description'     => $description,
			'isPartOf'        => array( '@id' => $site_url . '#website' ),
			'about'           => array( '@id' => $site_url . '#services' ),
		),
	);

	if ( ! empty( $service_list ) ) {
		$graph[] = array(
			'@type'      => 'ItemList',
			'@id'        => $site_url . '#services',
			'name'       => nvd_row_string( $services, 'heading', __( 'Services', 'novaldy-custom' ) ),
			'itemListElement' => $service_list,
		);
	}
	if ( ! empty( $offers ) ) {
		$graph[] = array(
			'@type'           => 'ItemList',
			'@id'             => $site_url . '#offers',
			'name'            => __( 'Packages', 'novaldy-custom' ),
			'itemListElement' => $offers,
		);
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	$json = wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
	if ( false === $json ) {
		return;
	}

	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with hex entity flags.
}
add_action( 'wp_head', 'nvd_output_structured_data', 5 );
