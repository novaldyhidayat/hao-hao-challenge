<?php
/**
 * Reusable section heading.
 * Args: eyebrow, heading, subheading, level (h2|h3), class, id, align, heading_kses.
 * Heading may contain <mark> for green-highlighted words.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow   = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : '';
$heading   = isset( $args['heading'] ) ? (string) $args['heading'] : '';
$subheading = isset( $args['subheading'] ) ? (string) $args['subheading'] : '';
$level_raw = isset( $args['level'] ) ? (string) $args['level'] : 'h2';
$level     = in_array( $level_raw, array( 'h2', 'h3' ), true ) ? $level_raw : 'h2';
$class     = isset( $args['class'] ) ? (string) $args['class'] : '';
$id        = isset( $args['id'] ) ? (string) $args['id'] : '';
$align     = isset( $args['align'] ) ? (string) $args['align'] : '';

if ( '' === $heading && '' === $subheading && '' === $eyebrow ) {
	return;
}
?>
<header class="nvd-section-heading <?php echo esc_attr( $class ); ?> <?php echo esc_attr( $align ? 'nvd-section-heading--' . $align : '' ); ?>" <?php echo '' !== $id ? 'id="' . esc_attr( $id ) . '"' : ''; ?>>
	<?php if ( '' !== $eyebrow ) : ?>
		<p class="nvd-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $heading ) : ?>
		<<?php echo esc_attr( $level ); ?> class="nvd-section-heading__title"><?php echo nvd_kses_headline( $heading ); ?></<?php echo esc_attr( $level ); ?>>
	<?php endif; ?>
	<?php if ( '' !== $subheading ) : ?>
		<p class="nvd-section-heading__sub"><?php echo nvd_kses_body( $subheading ); ?></p>
	<?php endif; ?>
</header>
