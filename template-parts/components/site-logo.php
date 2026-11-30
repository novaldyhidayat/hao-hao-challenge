<?php
/**
 * One reusable logo renderer for header and footer.
 *
 * Order of precedence:
 * 1. WordPress custom logo (Appearance > Site Identity), when configured.
 * 2. Original inline SVG mark + site name as the HTML wordmark.
 * 3. Same fallback with "Home" when the site name is empty.
 *
 * The SVG/image is decorative; the link itself carries the accessible name and
 * always returns home. No raster/base64/plugin logo is hardcoded.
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

$raw_logo  = function_exists( 'get_theme_mod' ) ? (int) get_theme_mod( 'custom_logo' ) : 0;
$is_image  = $raw_logo > 0 && function_exists( 'wp_attachment_is_image' ) && wp_attachment_is_image( $raw_logo );
$logo_id   = nvd_custom_logo_id( $raw_logo, $is_image );
$hide_text = 'compact' === $variant || $logo_id > 0;
?>
<a class="nvd-logo nvd-logo--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $label ); ?>">
	<?php if ( $logo_id > 0 ) : ?>
		<?php
		echo wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'       => 'nvd-logo__image',
				'alt'         => '',
				'aria-hidden' => 'true',
			)
		);
		?>
	<?php else : ?>
		<svg class="nvd-logo__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
			<rect class="nvd-logo__frame" x="1" y="1" width="38" height="38" rx="9" />
			<path class="nvd-logo__path" d="M11 29V11l18 18V11" />
			<path class="nvd-logo__accent" d="M13 13l14 14" />
			<circle class="nvd-logo__dot" cx="29" cy="11" r="2.1" />
		</svg>
	<?php endif; ?>
	<span class="nvd-logo__wordmark<?php echo $hide_text ? ' nvd-visually-hidden' : ''; ?>"><?php echo esc_html( $site_name ); ?></span>
</a>
