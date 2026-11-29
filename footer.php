<?php
/**
 * Site footer. Four-column. Content editable on Homepage (Section 10).
 * Logo via Customizer. Links via WordPress menus OR Homepage repeaters.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nvd_home   = nvd_homepage_id();
$nvd_footer = $nvd_home > 0 ? nvd_meta_array( $nvd_home, 'nvd_footer' ) : array();

$nvd_description        = nvd_row_string( $nvd_footer, 'description' );
$nvd_quick_heading      = nvd_row_string( $nvd_footer, 'quick_links_heading', __( 'Quick Links', 'novaldy-custom' ) );
$nvd_useful_heading     = nvd_row_string( $nvd_footer, 'useful_links_heading', __( 'Useful Links', 'novaldy-custom' ) );
$nvd_contact_heading    = nvd_row_string( $nvd_footer, 'contact_heading', __( 'Contact', 'novaldy-custom' ) );
$nvd_copyright          = nvd_row_string( $nvd_footer, 'copyright' );
$nvd_contact            = isset( $nvd_footer['contact'] ) && is_array( $nvd_footer['contact'] ) ? $nvd_footer['contact'] : array();

// Fall back to the site's configured admin email — never invent contact data.
if ( empty( $nvd_contact ) ) {
	$nvd_admin_email = (string) get_option( 'admin_email' );
	if ( is_email( $nvd_admin_email ) ) {
		$nvd_contact = array( array(
			'type'  => 'mail',
			'value' => $nvd_admin_email,
			'url'   => 'mailto:' . $nvd_admin_email,
		) );
	}
}
$nvd_social             = isset( $nvd_footer['social'] ) && is_array( $nvd_footer['social'] ) ? $nvd_footer['social'] : array();
$nvd_legal_links        = isset( $nvd_footer['legal_links'] ) && is_array( $nvd_footer['legal_links'] ) ? $nvd_footer['legal_links'] : array();
$nvd_footer_quick_meta  = isset( $nvd_footer['quick_links'] ) && is_array( $nvd_footer['quick_links'] ) ? $nvd_footer['quick_links'] : array();
$nvd_footer_useful_meta = isset( $nvd_footer['useful_links'] ) && is_array( $nvd_footer['useful_links'] ) ? $nvd_footer['useful_links'] : array();
?>
</main>

<footer class="nvd-footer" role="contentinfo">
	<div class="nvd-container">

		<div class="nvd-footer__grid">

			<div class="nvd-footer__col nvd-footer__col--brand">
				<a class="nvd-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( sprintf( __( '%s home', 'novaldy-custom' ), wp_strip_all_tags( (string) get_bloginfo( 'name' ) ) ) ); ?>">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						echo '<span class="nvd-header__wordmark">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
					}
					?>
				</a>

				<?php if ( '' !== $nvd_description ) : ?>
					<p class="nvd-footer__description"><?php echo esc_html( $nvd_description ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $nvd_social ) ) : ?>
					<ul class="nvd-footer__social" aria-label="<?php esc_attr_e( 'Social media', 'novaldy-custom' ); ?>">
						<?php foreach ( $nvd_social as $item ) :
							if ( ! is_array( $item ) ) { continue; }
							$label = nvd_row_string( $item, 'label' );
							$url   = nvd_row_string( $item, 'url' );
							$icon  = nvd_row_string( $item, 'icon', 'x' );
							if ( '' === $url ) { continue; }
							?>
							<li>
								<a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"<?php echo nvd_link_attrs( $url, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<?php nvd_icon_out( $icon ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<nav class="nvd-footer__col" aria-label="<?php echo esc_attr( $nvd_quick_heading ); ?>">
				<h2 class="nvd-footer__heading"><?php echo esc_html( $nvd_quick_heading ); ?></h2>
				<?php
				if ( ! empty( $nvd_footer_quick_meta ) ) {
					nvd_render_link_list( $nvd_footer_quick_meta, 'nvd-footer__links' );
				} elseif ( has_nav_menu( 'footer-quick' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer-quick', 'container' => false, 'menu_class' => 'nvd-footer__links', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
				}
				?>
			</nav>

			<nav class="nvd-footer__col" aria-label="<?php echo esc_attr( $nvd_useful_heading ); ?>">
				<h2 class="nvd-footer__heading"><?php echo esc_html( $nvd_useful_heading ); ?></h2>
				<?php
				if ( ! empty( $nvd_footer_useful_meta ) ) {
					nvd_render_link_list( $nvd_footer_useful_meta, 'nvd-footer__links' );
				} elseif ( has_nav_menu( 'footer-useful' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer-useful', 'container' => false, 'menu_class' => 'nvd-footer__links', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
				}
				?>
			</nav>

			<div class="nvd-footer__col nvd-footer__col--contact">
				<h2 class="nvd-footer__heading"><?php echo esc_html( $nvd_contact_heading ); ?></h2>
				<?php if ( ! empty( $nvd_contact ) ) : ?>
					<ul class="nvd-footer__contact">
						<?php foreach ( $nvd_contact as $item ) :
							if ( ! is_array( $item ) ) { continue; }
							$type  = nvd_row_string( $item, 'type', 'mail' );
							$value = nvd_row_string( $item, 'value' );
							$url   = nvd_row_string( $item, 'url' );
							if ( '' === $value ) { continue; }
							// Build safe href for known types when no explicit URL.
							if ( '' === $url ) {
								if ( 'mail' === $type ) { $url = 'mailto:' . $value; }
								elseif ( 'phone' === $type ) { $url = 'tel:' . preg_replace( '/[^0-9+]/', '', $value ); }
							}
							?>
							<li class="nvd-footer__contact-item nvd-footer__contact-item--<?php echo esc_attr( $type ); ?>">
								<span class="nvd-footer__contact-icon"><?php nvd_icon_out( $type ); ?></span>
								<?php if ( '' !== $url ) : ?>
									<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $value ); ?></a>
								<?php else : ?>
									<span><?php echo esc_html( $value ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

		</div>

		<div class="nvd-footer__bottom">
			<?php if ( '' !== $nvd_copyright ) : ?>
				<p class="nvd-footer__copyright"><?php echo esc_html( $nvd_copyright ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $nvd_legal_links ) || has_nav_menu( 'footer-legal' ) ) : ?>
				<nav class="nvd-footer__legal" aria-label="<?php esc_attr_e( 'Legal', 'novaldy-custom' ); ?>">
					<?php
					if ( ! empty( $nvd_legal_links ) ) {
						nvd_render_link_list( $nvd_legal_links, 'nvd-footer__legal-list' );
					} elseif ( has_nav_menu( 'footer-legal' ) ) {
						wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => false, 'menu_class' => 'nvd-footer__legal-list', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
					}
					?>
				</nav>
			<?php endif; ?>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
