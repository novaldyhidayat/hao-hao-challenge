<?php
/**
 * Reusable feature card. Base markup shared by service/process/benefit/security.
 * Args: title, description, icon, number, class, tag, heading_level.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title       = isset( $args['title'] ) ? (string) $args['title'] : '';
$description = isset( $args['description'] ) ? (string) $args['description'] : '';
$icon        = isset( $args['icon'] ) ? (string) $args['icon'] : 'sparkles';
$number      = isset( $args['number'] ) ? (string) $args['number'] : '';
$class       = isset( $args['class'] ) ? (string) $args['class'] : '';
$tag_raw     = isset( $args['tag'] ) ? (string) $args['tag'] : 'div';
$tag         = in_array( $tag_raw, array( 'div', 'li', 'article' ), true ) ? $tag_raw : 'div';
$level_raw   = isset( $args['heading_level'] ) ? (string) $args['heading_level'] : 'h3';
$level       = in_array( $level_raw, array( 'h3', 'h4' ), true ) ? $level_raw : 'h3';

if ( '' === $title && '' === $description ) {
	return;
}
?>
<<?php echo esc_attr( $tag ); ?> class="nvd-card nvd-feature-card <?php echo esc_attr( $class ); ?>">
	<?php if ( '' !== $number ) : ?>
		<span class="nvd-feature-card__number" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
	<?php endif; ?>
	<span class="nvd-feature-card__icon"><?php nvd_icon_out( $icon ); ?></span>
	<div class="nvd-feature-card__body">
		<?php if ( '' !== $title ) : ?>
			<<?php echo esc_attr( $level ); ?> class="nvd-feature-card__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $level ); ?>>
		<?php endif; ?>
		<?php if ( '' !== $description ) : ?>
			<p class="nvd-feature-card__text"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>
</<?php echo esc_attr( $tag ); ?>>
