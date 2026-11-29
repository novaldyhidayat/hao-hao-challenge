<?php
/**
 * Reusable form field. Accessible label + input/textarea/select.
 * Args: id, name, label, type, required, placeholder, value, options,
 *       rows, class, hint, autocomplete.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id       = sanitize_html_class( (string) ( $args['id'] ?? $args['name'] ?? 'field' ) );
$name     = (string) ( $args['name'] ?? $id );
$label    = (string) ( $args['label'] ?? '' );
$type     = (string) ( $args['type'] ?? 'text' );
$required = ! empty( $args['required'] );
$ph       = (string) ( $args['placeholder'] ?? '' );
$value    = (string) ( $args['value'] ?? '' );
$options  = is_array( $args['options'] ?? null ) ? $args['options'] : array();
$rows     = (int) ( $args['rows'] ?? 4 );
$class    = (string) ( $args['class'] ?? '' );
$hint     = (string) ( $args['hint'] ?? '' );
$autocomplete = (string) ( $args['autocomplete'] ?? '' );

$req_attr = $required ? ' required' : '';
$req_star = $required ? ' <span class="nvd-form__required" aria-hidden="true">*</span>' : '';
$desc_id  = $hint ? $id . '-hint' : '';
$described_by = $desc_id ? ' aria-describedby="' . esc_attr( $desc_id ) . '"' : '';
$ac = $autocomplete ? ' autocomplete="' . esc_attr( $autocomplete ) . '"' : '';
?>
<div class="nvd-form__field <?php echo esc_attr( $class ); ?>">
	<label class="nvd-form__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?><?php echo $req_star; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?></label>

	<?php if ( 'textarea' === $type ) : ?>
		<textarea class="nvd-form__input nvd-form__textarea" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo esc_attr( (string) $rows ); ?>"<?php echo $req_attr; // phpcs:ignore ?><?php echo $described_by; // phpcs:ignore ?><?php echo $ac; // phpcs:ignore ?><?php echo '' !== $ph ? ' placeholder="' . esc_attr( $ph ) . '"' : ''; ?>><?php echo esc_textarea( $value ); ?></textarea>
	<?php elseif ( 'select' === $type ) : ?>
		<select class="nvd-form__input nvd-form__select" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $req_attr; // phpcs:ignore ?><?php echo $described_by; // phpcs:ignore ?><?php echo $ac; // phpcs:ignore ?>>
			<?php if ( '' !== $ph ) : ?><option value=""><?php echo esc_html( $ph ); ?></option><?php endif; ?>
			<?php foreach ( $options as $opt_value => $opt_label ) : ?>
				<option value="<?php echo esc_attr( (string) $opt_value ); ?>"<?php selected( $value, (string) $opt_value ); ?>><?php echo esc_html( (string) $opt_label ); ?></option>
			<?php endforeach; ?>
		</select>
	<?php else : ?>
		<input class="nvd-form__input" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"<?php echo $req_attr; // phpcs:ignore ?><?php echo $described_by; // phpcs:ignore ?><?php echo $ac; // phpcs:ignore ?><?php echo '' !== $ph ? ' placeholder="' . esc_attr( $ph ) . '"' : ''; ?> />
	<?php endif; ?>

	<?php if ( $hint ) : ?><p class="nvd-form__hint" id="<?php echo esc_attr( $desc_id ); ?>"><?php echo esc_html( $hint ); ?></p><?php endif; ?>
</div>
