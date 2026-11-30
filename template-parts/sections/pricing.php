<?php
/**
 * SECTION 6 — Pricing. Supporting text + small CTA panel + two horizontal cards.
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = (int) ( $args['post_id'] ?? 0 );
$d       = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_pricing' ) : array();

$heading   = nvd_row_string( $d, 'heading' );
$supporting = nvd_row_string( $d, 'supporting' );
$packages  = isset( $d['packages'] ) && is_array( $d['packages'] ) ? $d['packages'] : array();

$cta_title = nvd_row_string( $d, 'cta_title' );
$cta_text  = nvd_row_string( $d, 'cta_text' );
$cta_btn   = nvd_row_string( $d, 'cta_button_label' );
$cta_url   = nvd_row_string( $d, 'cta_button_url', '#quote-form' );
?>
<section id="pricing" class="nvd-section nvd-section--pricing page-section" aria-labelledby="nvd-pricing-heading" tabindex="-1">
	<div class="nvd-container">

		<div class="nvd-pricing__top">
			<div class="nvd-pricing__intro">
				<?php nvd_component( 'section-heading', array( 'id' => 'nvd-pricing-heading', 'heading' => $heading, 'subheading' => $supporting, 'align' => 'left' ) ); ?>
			</div>

			<?php if ( '' !== $cta_title || '' !== $cta_text || '' !== $cta_btn ) : ?>
				<aside class="nvd-pricing__cta-panel">
					<?php if ( '' !== $cta_title ) : ?><h3 class="nvd-pricing__cta-title"><?php echo esc_html( $cta_title ); ?></h3><?php endif; ?>
					<?php if ( '' !== $cta_text ) : ?><p class="nvd-pricing__cta-text"><?php echo esc_html( $cta_text ); ?></p><?php endif; ?>
					<?php if ( '' !== $cta_btn ) : ?><?php nvd_component( 'button', array( 'label' => $cta_btn, 'url' => $cta_url, 'variant' => 'secondary', 'size' => 'sm' ) ); ?><?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $packages ) ) : ?>
			<div class="nvd-pricing__cards">
				<?php foreach ( $packages as $pkg ) :
					if ( ! is_array( $pkg ) ) { continue; }
					$features = array();
					if ( isset( $pkg['features'] ) && is_array( $pkg['features'] ) ) {
						$features = $pkg['features'];
					}
					nvd_component( 'pricing-card', array(
						'name'       => nvd_row_string( $pkg, 'name' ),
						'price'      => nvd_row_string( $pkg, 'price' ),
						'billing'    => nvd_row_string( $pkg, 'billing' ),
						'note'       => nvd_row_string( $pkg, 'note' ),
						'description' => nvd_row_string( $pkg, 'description' ),
						'illustration' => nvd_row_string( $pkg, 'illustration' ),
						'image_id'   => absint( $pkg['image'] ?? 0 ),
						'features'   => $features,
						'cta_label'  => nvd_row_string( $pkg, 'cta_label' ),
						'cta_url'    => nvd_row_string( $pkg, 'cta_url', '#quote-form' ),
						'featured'   => nvd_is_featured_package( $pkg['featured'] ?? '' ),
					) );
				endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
