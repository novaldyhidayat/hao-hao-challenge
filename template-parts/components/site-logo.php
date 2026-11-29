<?php
/**
 * Reusable inline SVG logo.
 *
 * Two variants share one template:
 * - full: geometric mark + WordPress site name as an HTML wordmark.
 * - compact: same mark + visually hidden wordmark for tight spaces.
 *
 * The SVG is decorative (aria-hidden, non-focusable). The link itself carries
 * the accessible name and always returns home. No raster/base64/plugin logo.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant   = isset( $args['variant'] ) && 'compact' === $args['variant'] ? 'compact' : 'full';
$site_name = wp_strip_all_tags( (string) get_bloginfo( 'name' ) );
if ( '' === $site_name ) {
	$site_name = __( 'Home', 'novaldy-custom' );
}
$label = sprintf( __( '%s home', 'novaldy-custom' ), $site_name );
?>
<a class="nvd-logo nvd-logo--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $label ); ?>">
	<svg class="nvd-logo__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
		<rect class="nvd-logo__frame" x="1" y="1" width="38" height="38" rx="9" />
		<path class="nvd-logo__path" d="M11 29V11l18 18V11" />
		<path class="nvd-logo__accent" d="M13 13l14 14" />
		<circle class="nvd-logo__dot" cx="29" cy="11" r="2.1" />
	</svg>
	<span class="nvd-logo__wordmark<?php echo 'compact' === $variant ? ' nvd-visually-hidden' : ''; ?>"><?php echo esc_html( $site_name ); ?></span>
</a>
