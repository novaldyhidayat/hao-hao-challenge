<?php
/**
 * SECTION 2 — Hero + free quote form. Two-column.
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = (int) ( $args['post_id'] ?? 0 );
$h       = $post_id > 0 ? nvd_meta_array( $post_id, 'nvd_hero' ) : array();

$eyebrow    = nvd_row_string( $h, 'eyebrow' );
$headline   = nvd_row_string( $h, 'headline' );
$desc       = nvd_row_string( $h, 'description' );
$benefits   = isset( $h['benefits'] ) && is_array( $h['benefits'] ) ? $h['benefits'] : array();
$p_label    = nvd_row_string( $h, 'primary_cta_label' );
$p_url      = nvd_row_string( $h, 'primary_cta_url', '#' );
$s_label    = nvd_row_string( $h, 'secondary_cta_label' );
$s_url      = nvd_row_string( $h, 'secondary_cta_url', '#' );

// Quote form fields.
$form_heading   = nvd_row_string( $h, 'form_heading' );
$form_desc      = nvd_row_string( $h, 'form_description' );
$name_label     = nvd_row_string( $h, 'form_name_label', __( 'Name', 'novaldy-custom' ) );
$name_ph        = nvd_row_string( $h, 'form_name_placeholder' );
$email_label    = nvd_row_string( $h, 'form_email_label', __( 'Email', 'novaldy-custom' ) );
$email_ph       = nvd_row_string( $h, 'form_email_placeholder' );
$project_label  = nvd_row_string( $h, 'form_project_label', __( 'Project type', 'novaldy-custom' ) );
$message_label  = nvd_row_string( $h, 'form_message_label', __( 'Message', 'novaldy-custom' ) );
$message_ph     = nvd_row_string( $h, 'form_message_placeholder' );
$submit_label   = nvd_row_string( $h, 'form_submit_label', __( 'Get My Free Quote', 'novaldy-custom' ) );
$privacy        = nvd_row_string( $h, 'form_privacy' );

$project_options = nvd_project_type_options();
$notice          = nvd_quote_notice_state();
?>
<section class="nvd-section nvd-hero" aria-labelledby="nvd-hero-heading">
	<div class="nvd-container nvd-hero__inner">

		<div class="nvd-hero__copy">
			<?php if ( '' !== $eyebrow ) : ?><p class="nvd-eyebrow nvd-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>

			<h1 id="nvd-hero-heading" class="nvd-hero__headline"><?php echo nvd_kses_headline( $headline ); ?></h1>

			<?php if ( '' !== $desc ) : ?><p class="nvd-hero__description"><?php echo nvd_kses_body( $desc ); ?></p><?php endif; ?>

			<?php if ( ! empty( $benefits ) ) : ?>
				<ul class="nvd-hero__benefits">
					<?php foreach ( $benefits as $benefit ) :
						if ( ! is_array( $benefit ) ) { continue; }
						$text = nvd_row_string( $benefit, 'text' );
						if ( '' === $text ) { continue; }
						?>
						<li class="nvd-hero__benefit"><span class="nvd-check"><?php nvd_icon_out( 'check' ); ?></span><span><?php echo esc_html( $text ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $p_label || '' !== $s_label ) : ?>
				<div class="nvd-hero__actions">
					<?php if ( '' !== $p_label ) : ?><?php nvd_component( 'button', array( 'label' => $p_label, 'url' => $p_url, 'variant' => 'primary', 'size' => 'lg' ) ); ?><?php endif; ?>
					<?php if ( '' !== $s_label ) : ?><?php nvd_component( 'button', array( 'label' => $s_label, 'url' => $s_url, 'variant' => 'secondary', 'size' => 'lg' ) ); ?><?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<aside class="nvd-hero__form-panel" aria-labelledby="nvd-quote-heading">
			<form class="nvd-quote-form" id="nvd-quote-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<?php wp_nonce_field( NVD_QUOTE_ACTION, NVD_QUOTE_NONCE ); ?>
				<input type="hidden" name="action" value="<?php echo esc_attr( NVD_QUOTE_ACTION ); ?>" />
				<?php // Honeypot (anti-spam); hidden from users & screen readers. ?>
				<div class="nvd-form__hp" aria-hidden="true">
					<label for="nvd-hp"><?php esc_html_e( 'Leave this field empty', 'novaldy-custom' ); ?></label>
					<input type="text" id="nvd-hp" name="nvd_hp" value="" tabindex="-1" autocomplete="off" />
				</div>

				<header class="nvd-quote-form__header">
					<?php if ( '' !== $form_heading ) : ?><h2 id="nvd-quote-heading" class="nvd-quote-form__heading"><?php echo esc_html( $form_heading ); ?></h2><?php endif; ?>
					<?php if ( '' !== $form_desc ) : ?><p class="nvd-quote-form__desc"><?php echo esc_html( $form_desc ); ?></p><?php endif; ?>
				</header>

				<?php if ( 'success' === $notice['status'] ) : ?>
					<p class="nvd-form__notice nvd-form__notice--success" role="status"><?php esc_html_e( 'Thanks! Your request was submitted.', 'novaldy-custom' ); ?></p>
				<?php elseif ( 'error' === $notice['status'] ) : ?>
					<p class="nvd-form__notice nvd-form__notice--error" role="alert"><?php esc_html_e( 'Please check your name and email and try again.', 'novaldy-custom' ); ?></p>
				<?php endif; ?>

				<div class="nvd-quote-form__fields">
					<?php
					nvd_component( 'form-field', array( 'id' => 'nvd_name', 'name' => 'nvd_name', 'label' => $name_label, 'type' => 'text', 'required' => true, 'placeholder' => $name_ph, 'autocomplete' => 'name' ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_email', 'name' => 'nvd_email', 'label' => $email_label, 'type' => 'email', 'required' => true, 'placeholder' => $email_ph, 'autocomplete' => 'email' ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_project', 'name' => 'nvd_project', 'label' => $project_label, 'type' => 'select', 'options' => $project_options, 'placeholder' => __( 'Select…', 'novaldy-custom' ) ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_message', 'name' => 'nvd_message', 'label' => $message_label, 'type' => 'textarea', 'placeholder' => $message_ph, 'rows' => 4 ) );
					?>
				</div>

				<?php nvd_component( 'button', array( 'type' => 'submit', 'label' => $submit_label, 'variant' => 'primary', 'size' => 'lg', 'class' => 'nvd-quote-form__submit', 'icon' => 'arrow-right' ) ); ?>

				<?php if ( '' !== $privacy ) : ?><p class="nvd-quote-form__privacy"><span class="nvd-check"><?php nvd_icon_out( 'shield-check' ); ?></span><span><?php echo esc_html( $privacy ); ?></span></p><?php endif; ?>
			</form>
		</aside>

	</div>
</section>
