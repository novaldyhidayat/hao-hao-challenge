<?php
/**
 * Reusable statistic panel. Args: icon, value, label, class.
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$icon  = isset( $args['icon'] ) ? (string) $args['icon'] : 'trending-up';
$value = isset( $args['value'] ) ? (string) $args['value'] : '';
$label = isset( $args['label'] ) ? (string) $args['label'] : '';
$class = isset( $args['class'] ) ? (string) $args['class'] : '';

if ( '' === $value && '' === $label ) {
	return;
}
?>
<div class="nvd-card nvd-stat <?php echo esc_attr( $class ); ?>">
	<span class="nvd-stat__icon"><?php nvd_icon_out( $icon ); ?></span>
	<div class="nvd-stat__body">
		<?php if ( '' !== $value ) : ?><p class="nvd-stat__value" data-nvd-count="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $value ); ?></p><?php endif; ?>
		<?php if ( '' !== $label ) : ?><p class="nvd-stat__label"><?php echo esc_html( $label ); ?></p><?php endif; ?>
	</div>
</div>
