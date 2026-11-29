<?php
/**
 * Reusable large horizontal pricing card.
 * Args: name, price, billing, note, image_id, features(array of strings),
 *       cta_label, cta_url, featured(bool).
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name    = isset( $args['name'] ) ? (string) $args['name'] : '';
$price   = isset( $args['price'] ) ? (string) $args['price'] : '';
$billing = isset( $args['billing'] ) ? (string) $args['billing'] : '';
$note    = isset( $args['note'] ) ? (string) $args['note'] : '';
$description = isset( $args['description'] ) ? (string) $args['description'] : '';
$illustration = isset( $args['illustration'] ) ? (string) $args['illustration'] : '';
$image   = absint( $args['image_id'] ?? 0 );
$features = is_array( $args['features'] ?? null ) ? $args['features'] : array();
$cta_label = isset( $args['cta_label'] ) ? (string) $args['cta_label'] : '';
$cta_url   = isset( $args['cta_url'] ) ? (string) $args['cta_url'] : '';
$featured  = ! empty( $args['featured'] );
?>
<article class="nvd-card nvd-pricing-card <?php echo $featured ? 'nvd-pricing-card--featured' : ''; ?>">

	<div class="nvd-pricing-card__main">
		<?php if ( '' !== $note ) : ?><span class="nvd-pricing-card__note"><?php echo esc_html( $note ); ?></span><?php endif; ?>
		<?php if ( '' !== $name ) : ?><h3 class="nvd-pricing-card__name"><?php echo esc_html( $name ); ?></h3><?php endif; ?>

		<?php if ( '' !== $price || '' !== $billing ) : ?>
			<p class="nvd-pricing-card__price">
				<?php if ( '' !== $price ) : ?><span class="nvd-pricing-card__amount"><?php echo esc_html( $price ); ?></span><?php endif; ?>
				<?php if ( '' !== $billing ) : ?><span class="nvd-pricing-card__billing"><?php echo esc_html( $billing ); ?></span><?php endif; ?>
			</p>
		<?php endif; ?>

		<?php if ( '' !== $description ) : ?><p class="nvd-pricing-card__description"><?php echo esc_html( $description ); ?></p><?php endif; ?>

		<?php if ( ! empty( $features ) ) : ?>
			<ul class="nvd-pricing-card__features">
				<?php foreach ( $features as $feature ) : ?>
					<?php $feature_text = is_array( $feature ) ? (string) ( $feature['text'] ?? '' ) : (string) $feature; ?>
					<?php if ( '' === $feature_text ) { continue; } ?>
					<li class="nvd-pricing-card__feature"><span class="nvd-pricing-card__check"><?php nvd_icon_out( 'check' ); ?></span><span><?php echo esc_html( $feature_text ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( '' !== $cta_label ) : ?>
			<?php nvd_component( 'button', array( 'label' => $cta_label, 'url' => $cta_url, 'variant' => 'primary', 'size' => 'md', 'class' => 'nvd-pricing-card__cta' ) ); ?>
		<?php endif; ?>
	</div>

	<div class="nvd-pricing-card__media" aria-hidden="true">
		<?php
		if ( in_array( $illustration, array( 'layers', 'growth' ), true ) ) {
			nvd_component( 'pricing-illustration', array( 'variant' => $illustration ) );
		} elseif ( $image > 0 ) {
			// Decorative fallback illustration; alt empty since aria-hidden.
			echo nvd_image( $image, 'nvd-pricing', '', array( 'alt' => '', 'loading' => 'lazy' ) );
		}
		?>
	</div>

</article>
