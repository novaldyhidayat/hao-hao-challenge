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
$nvd_footer = $nvd_home > 0 ? nvd_section_data( $nvd_home, 'nvd_footer' ) : array();

$nvd_description        = nvd_row_string( $nvd_footer, 'description' );
$nvd_quick_heading      = nvd_row_string( $nvd_footer, 'quick_links_heading', __( 'Quick Links', 'novaldy-custom' ) );
$nvd_useful_heading     = nvd_row_string( $nvd_footer, 'useful_links_heading', __( 'Useful Links', 'novaldy-custom' ) );
$nvd_contact_heading    = nvd_row_string( $nvd_footer, 'contact_heading', __( 'Contact', 'novaldy-custom' ) );
$nvd_copyright          = nvd_row_string( $nvd_footer, 'copyright' );
$nvd_contact            = isset( $nvd_footer['contact'] ) && is_array( $nvd_footer['contact'] ) ? $nvd_footer['contact'] : array();

// Only render details explicitly configured on the Homepage. Never expose the
// WordPress admin address as a placeholder business contact.
$nvd_social             = isset( $nvd_footer['social'] ) && is_array( $nvd_footer['social'] ) ? $nvd_footer['social'] : array();
$nvd_legal_links        = isset( $nvd_footer['legal_links'] ) && is_array( $nvd_footer['legal_links'] ) ? $nvd_footer['legal_links'] : array();
$nvd_footer_quick_meta  = isset( $nvd_footer['quick_links'] ) && is_array( $nvd_footer['quick_links'] ) ? $nvd_footer['quick_links'] : array();
$nvd_footer_useful_meta = isset( $nvd_footer['useful_links'] ) && is_array( $nvd_footer['useful_links'] ) ? $nvd_footer['useful_links'] : array();

// Assigned WordPress menus are authoritative. Homepage repeaters are used only
// as an explicit fallback when the corresponding menu location has no menu.
$nvd_quick_source  = nvd_footer_link_source( has_nav_menu( 'footer-quick' ), $nvd_footer_quick_meta );
$nvd_useful_source = nvd_footer_link_source( has_nav_menu( 'footer-useful' ), $nvd_footer_useful_meta );
$nvd_legal_source  = nvd_footer_link_source( has_nav_menu( 'footer-legal' ), $nvd_legal_links );
?>
</main>

<footer class="nvd-footer" role="contentinfo">
	<div class="nvd-container">

		<div class="nvd-footer__grid">

			<div class="nvd-footer__col nvd-footer__col--brand">
				<div class="nvd-footer__logo">
					<?php nvd_component( 'site-logo', array( 'variant' => 'compact' ) ); ?>
				</div>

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
				if ( 'menu' === $nvd_quick_source ) {
					wp_nav_menu( array( 'theme_location' => 'footer-quick', 'container' => false, 'menu_class' => 'nvd-footer__links', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
				} elseif ( 'fallback' === $nvd_quick_source ) {
					nvd_render_link_list( $nvd_footer_quick_meta, 'nvd-footer__links' );
				}
				?>
			</nav>

			<nav class="nvd-footer__col" aria-label="<?php echo esc_attr( $nvd_useful_heading ); ?>">
				<h2 class="nvd-footer__heading"><?php echo esc_html( $nvd_useful_heading ); ?></h2>
				<?php
				if ( 'menu' === $nvd_useful_source ) {
					wp_nav_menu( array( 'theme_location' => 'footer-useful', 'container' => false, 'menu_class' => 'nvd-footer__links', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
				} elseif ( 'fallback' === $nvd_useful_source ) {
					nvd_render_link_list( $nvd_footer_useful_meta, 'nvd-footer__links' );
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

			<?php if ( 'none' !== $nvd_legal_source ) : ?>
				<nav class="nvd-footer__legal" aria-label="<?php esc_attr_e( 'Legal', 'novaldy-custom' ); ?>">
					<?php
					if ( 'menu' === $nvd_legal_source ) {
						wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => false, 'menu_class' => 'nvd-footer__legal-list', 'fallback_cb' => '__return_empty_string', 'depth' => 1 ) );
					} else {
						nvd_render_link_list( $nvd_legal_links, 'nvd-footer__legal-list' );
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
