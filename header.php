<?php
/**
 * Site header. Compact, dark. Logo left, nav centered, CTA + contact right.
 * Navigation items come from WordPress menu management (Appearance > Menus).
 * Header CTA content is editable on the Homepage. Logo via Customizer.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nvd_home   = nvd_homepage_id();
$nvd_header = $nvd_home > 0 ? nvd_meta_array( $nvd_home, 'nvd_header' ) : array();
$nvd_cta_label   = nvd_row_string( $nvd_header, 'cta_label' );
$nvd_cta_url     = nvd_row_string( $nvd_header, 'cta_url', '#nvd-quote-form' );
$nvd_contact_label = nvd_row_string( $nvd_header, 'contact_label', __( 'Contact', 'novaldy-custom' ) );
$nvd_contact_url   = nvd_row_string( $nvd_header, 'contact_url' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="nvd-skip-link" href="#nvd-main"><?php esc_html_e( 'Skip to content', 'novaldy-custom' ); ?></a>

<header class="nvd-header" role="banner">
	<div class="nvd-container nvd-header__inner">

		<div class="nvd-header__brand">
			<a class="nvd-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( sprintf( __( '%s home', 'novaldy-custom' ), wp_strip_all_tags( (string) get_bloginfo( 'name' ) ) ) ); ?>">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					// Fall back to site name (WordPress setting), never a hardcoded company name.
					echo '<span class="nvd-header__wordmark">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
			</a>
		</div>

		<nav id="nvd-header-nav" class="nvd-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'novaldy-custom' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nvd-nav',
				'fallback_cb'    => '__return_empty_string',
				'depth'          => 1,
				'link_before'    => '',
				'link_after'     => '',
			) );
			?>
		</nav>

		<div class="nvd-header__actions">
			<?php if ( '' !== $nvd_contact_url ) : ?>
				<a class="nvd-header__contact" href="<?php echo esc_url( $nvd_contact_url ); ?>"
					aria-label="<?php echo esc_attr( $nvd_contact_label ); ?>"
					<?php echo nvd_link_attrs( $nvd_contact_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built safe. ?>>
					<?php nvd_icon_out( 'message' ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $nvd_cta_label ) : ?>
				<?php
				nvd_component( 'button', array(
					'label'   => $nvd_cta_label,
					'url'     => $nvd_cta_url,
					'variant' => 'primary',
					'size'    => 'sm',
					'class'   => 'nvd-header__cta',
				) );
				?>
			<?php endif; ?>

			<button type="button" class="nvd-nav-toggle" aria-label="<?php esc_attr_e( 'Toggle navigation', 'novaldy-custom' ); ?>" aria-expanded="false" aria-controls="nvd-header-nav">
				<?php nvd_icon_out( 'menu', 'nvd-nav-toggle__icon' ); ?>
			</button>
		</div>

	</div>
</header>

<main id="nvd-main" class="nvd-main" tabindex="-1">
