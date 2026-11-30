<?php
/**
 * Front-page SEO head output.
 *
 * Editorial values live on the assigned Homepage in the Header / Navigation
 * meta box. Core WordPress title/Site Icon remain the fallback.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Header meta for the front page, with schema defaults applied.
 *
 * @return array<string,mixed>
 */
function nvd_front_page_header_data(): array {
	$home = nvd_homepage_id();
	return $home > 0 ? nvd_section_data( $home, 'nvd_header' ) : array();
}

/**
 * Exact document title override. Empty field leaves WordPress title-tag alone.
 *
 * @param string $title Core-generated title.
 * @return string
 */
function nvd_front_page_document_title( $title ): string {
	if ( ! is_front_page() ) {
		return (string) $title;
	}

	$custom = nvd_row_string( nvd_front_page_header_data(), 'seo_title' );
	return '' !== $custom ? wp_strip_all_tags( $custom ) : (string) $title;
}
add_filter( 'pre_get_document_title', 'nvd_front_page_document_title' );

/**
 * Emit editable meta description + favicon on the front page.
 */
function nvd_output_front_page_head_meta(): void {
	if ( ! is_front_page() ) {
		return;
	}

	$header = nvd_front_page_header_data();
	$home   = nvd_homepage_id();

	$description = nvd_row_string( $header, 'meta_description' );
	if ( '' === $description && $home > 0 ) {
		$description = nvd_row_string( nvd_section_data( $home, 'nvd_hero' ), 'description' );
	}
	$description = trim( wp_strip_all_tags( $description ) );
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	// Media-picker values sanitize to integers, so read the raw field here.
	$favicon_id = absint( $header['favicon'] ?? 0 );
	if ( $favicon_id > 0 ) {
		$src = wp_get_attachment_image_url( $favicon_id, 'full' );
		if ( ! $src ) {
			$src = wp_get_attachment_url( $favicon_id );
		}
		if ( $src ) {
			echo '<link rel="icon" href="' . esc_url( $src ) . '" sizes="32x32">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $src ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'nvd_output_front_page_head_meta', 3 );
