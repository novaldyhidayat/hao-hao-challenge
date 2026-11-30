<?php
/**
 * Reusable portfolio / project card.
 * Args: image_id, alt, title, description, metric_label, metric_value, url, class.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image   = absint( $args['image_id'] ?? 0 );
$alt     = isset( $args['alt'] ) ? (string) $args['alt'] : '';
$title   = isset( $args['title'] ) ? (string) $args['title'] : '';
$desc    = isset( $args['description'] ) ? (string) $args['description'] : '';
$category = isset( $args['category'] ) ? (string) $args['category'] : '';
$mlabel  = isset( $args['metric_label'] ) ? (string) $args['metric_label'] : '';
$mvalue  = isset( $args['metric_value'] ) ? (string) $args['metric_value'] : '';
$url     = isset( $args['url'] ) ? (string) $args['url'] : '';
$class   = isset( $args['class'] ) ? (string) $args['class'] : '';

if ( '' === $title && '' === $desc && 0 === $image ) {
	return;
}

$has_link = '' !== $url;
$tag      = $has_link ? 'a' : 'article';
?>
<<?php echo esc_attr( $tag ); ?> class="nvd-card nvd-portfolio-card <?php echo esc_attr( $class ); ?>"<?php echo $has_link ? ' href="' . esc_url( $url ) . '"' . nvd_link_attrs( $url ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="nvd-portfolio-card__media">
		<?php
		if ( $image > 0 ) {
			echo nvd_image( $image, 'nvd-portfolio', $alt, array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="nvd-portfolio-card__media-empty" aria-hidden="true"></span>';
		}
		?>
	</div>
	<div class="nvd-portfolio-card__body">
		<?php if ( '' !== $category ) : ?><p class="nvd-portfolio-card__category"><?php echo esc_html( $category ); ?></p><?php endif; ?>
		<?php if ( '' !== $title ) : ?><h3 class="nvd-portfolio-card__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
		<?php if ( '' !== $desc ) : ?><p class="nvd-portfolio-card__text"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
		<?php if ( '' !== $mvalue || '' !== $mlabel ) : ?>
			<p class="nvd-portfolio-card__metric">
				<?php if ( '' !== $mvalue ) : ?><span class="nvd-portfolio-card__metric-value"><?php echo esc_html( $mvalue ); ?></span><?php endif; ?>
				<?php if ( '' !== $mlabel ) : ?><span class="nvd-portfolio-card__metric-label"><?php echo esc_html( $mlabel ); ?></span><?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</<?php echo esc_attr( $tag ); ?>>
