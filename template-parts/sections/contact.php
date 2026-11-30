<?php
/**
 * SECTION 10 — Standalone contact destination.
 * All copy is Homepage post meta and is editable in Pages > Homepage.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = (int) ( $args['post_id'] ?? 0 );
$c       = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_contact' ) : array();

$eyebrow      = nvd_row_string( $c, 'eyebrow' );
$heading      = nvd_row_string( $c, 'heading' );
$description  = nvd_row_string( $c, 'description' );
$availability_label = nvd_row_string( $c, 'availability_label' );
$availability = nvd_row_string( $c, 'availability' );
$details      = isset( $c['details'] ) && is_array( $c['details'] ) ? $c['details'] : array();
$cta_label    = nvd_row_string( $c, 'cta_label' );
$cta_url      = nvd_row_string( $c, 'cta_url', '#quote-form' );
?>
<section id="contact" class="nvd-section nvd-section--contact page-section" aria-labelledby="nvd-contact-heading" tabindex="-1">
	<div class="nvd-container nvd-contact__inner">

		<div class="nvd-contact__copy">
			<?php nvd_component( 'section-heading', array(
				'id'         => 'nvd-contact-heading',
				'eyebrow'    => $eyebrow,
				'heading'    => $heading,
				'subheading' => $description,
				'align'      => 'left',
			) ); ?>

			<?php if ( '' !== $availability || '' !== $availability_label ) : ?>
				<div class="nvd-contact__availability">
					<?php if ( '' !== $availability_label ) : ?>
						<span class="nvd-contact__availability-label"><?php echo esc_html( $availability_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $availability ) : ?>
						<span class="nvd-contact__availability-value"><span class="nvd-check"><?php nvd_icon_out( 'check' ); ?></span><?php echo esc_html( $availability ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="nvd-contact__panel">
			<?php if ( ! empty( $details ) ) : ?>
				<ul class="nvd-contact__details">
					<?php foreach ( $details as $item ) :
						if ( ! is_array( $item ) ) { continue; }
						$type  = nvd_row_string( $item, 'type', 'mail' );
						$value = nvd_row_string( $item, 'value' );
						$url   = nvd_row_string( $item, 'url' );
						if ( '' === $value ) { continue; }
						if ( '' === $url ) {
							if ( 'mail' === $type ) { $url = 'mailto:' . $value; }
							elseif ( 'phone' === $type ) { $url = 'tel:' . preg_replace( '/[^0-9+]/', '', $value ); }
						}
						?>
						<li class="nvd-contact__detail">
							<span class="nvd-contact__detail-icon"><?php nvd_icon_out( $type ); ?></span>
							<span>
								<?php if ( '' !== $url ) : ?>
									<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $value ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $value ); ?>
								<?php endif; ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $cta_label ) : ?>
				<?php nvd_component( 'button', array(
					'label'   => $cta_label,
					'url'     => $cta_url,
					'variant' => 'primary',
					'size'    => 'lg',
					'class'   => 'nvd-contact__cta',
					'icon'    => 'arrow-right',
				) ); ?>
			<?php endif; ?>
		</div>

	</div>
</section>
