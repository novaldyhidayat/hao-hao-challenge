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
$p_url      = nvd_row_string( $h, 'primary_cta_url', '#nvd-quote-form' );
$s_label    = nvd_row_string( $h, 'secondary_cta_label' );
$s_url      = nvd_row_string( $h, 'secondary_cta_url', '#nvd-portfolio-heading' );

// Quote form fields.
$form_heading   = nvd_row_string( $h, 'form_heading' );
$form_desc      = nvd_row_string( $h, 'form_description' );
$name_label     = nvd_row_string( $h, 'form_name_label', __( 'Name', 'novaldy-custom' ) );
$name_ph        = nvd_row_string( $h, 'form_name_placeholder' );
$email_label    = nvd_row_string( $h, 'form_email_label', __( 'Email', 'novaldy-custom' ) );
$email_ph       = nvd_row_string( $h, 'form_email_placeholder' );
$project_label  = nvd_row_string( $h, 'form_project_label', __( 'Project type', 'novaldy-custom' ) );
$phone_label    = nvd_row_string( $h, 'form_phone_label', __( 'Phone or WhatsApp', 'novaldy-custom' ) );
$phone_ph       = nvd_row_string( $h, 'form_phone_placeholder', __( 'Your preferred contact number', 'novaldy-custom' ) );
$budget_label   = nvd_row_string( $h, 'form_budget_label', __( 'Budget range', 'novaldy-custom' ) );
$budget_ph      = nvd_row_string( $h, 'form_budget_placeholder', __( 'Select…', 'novaldy-custom' ) );
$message_label  = nvd_row_string( $h, 'form_message_label', __( 'Project details', 'novaldy-custom' ) );
$message_ph     = nvd_row_string( $h, 'form_message_placeholder' );
$submit_label   = nvd_row_string( $h, 'form_submit_label', __( 'Send Project Request', 'novaldy-custom' ) );
$name_required_msg = nvd_row_string( $h, 'form_name_required_message', __( 'Please enter your name.', 'novaldy-custom' ) );
$email_invalid_msg = nvd_row_string( $h, 'form_email_invalid_message', __( 'Please enter a valid email address.', 'novaldy-custom' ) );
$privacy        = nvd_row_string( $h, 'form_privacy' );

$project_options = nvd_project_type_options();
$budget_options  = nvd_budget_options();
$notice          = nvd_quote_notice_state();
?>
<section id="home" class="nvd-section nvd-hero" aria-labelledby="nvd-hero-heading" tabindex="-1">
	<?php nvd_component( 'background-effects', array( 'variant' => 'hero' ) ); ?>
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
						$icon = nvd_row_string( $benefit, 'icon', 'check' );
						?>
						<li class="nvd-hero__benefit"><span class="nvd-check"><?php nvd_icon_out( $icon ); ?></span><span><?php echo esc_html( $text ); ?></span></li>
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

		<aside id="contact" class="nvd-hero__form-panel" aria-labelledby="nvd-quote-heading" tabindex="-1">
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

				<?php
				// Server-side feedback keyed to the PRG reason; reserved space avoids CLS.
				$notice_text = '';
				if ( 'success' === $notice['status'] ) {
					$notice_text = __( 'Thanks! Your request was submitted. We will be in touch shortly.', 'novaldy-custom' );
				} elseif ( 'error' === $notice['status'] ) {
					$notice_text = match ( $notice['reason'] ) {
						'nonce' => __( 'This form session expired. Please reload the page and try again.', 'novaldy-custom' ),
						'phone' => __( 'Please enter a valid phone number or leave the field empty.', 'novaldy-custom' ),
						default => __( 'Please enter your name and a valid email address, then try again.', 'novaldy-custom' ),
					};
				}
				?>
				<p class="nvd-form__status" role="status" aria-live="polite">
					<?php if ( '' !== $notice_text ) : ?>
						<span class="nvd-form__notice nvd-form__notice--<?php echo 'success' === $notice['status'] ? 'success' : 'error'; ?>"><?php echo esc_html( $notice_text ); ?></span>
					<?php endif; ?>
				</p>

				<div class="nvd-quote-form__fields">
					<?php
					nvd_component( 'form-field', array( 'id' => 'nvd_name', 'name' => 'nvd_name', 'label' => $name_label, 'type' => 'text', 'required' => true, 'placeholder' => $name_ph, 'autocomplete' => 'name', 'hint' => $name_required_msg ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_email', 'name' => 'nvd_email', 'label' => $email_label, 'type' => 'email', 'required' => true, 'placeholder' => $email_ph, 'autocomplete' => 'email', 'hint' => $email_invalid_msg ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_phone', 'name' => 'nvd_phone', 'label' => $phone_label, 'type' => 'tel', 'placeholder' => $phone_ph, 'autocomplete' => 'tel' ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_project', 'name' => 'nvd_project', 'label' => $project_label, 'type' => 'select', 'options' => $project_options, 'placeholder' => __( 'Select…', 'novaldy-custom' ) ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_budget', 'name' => 'nvd_budget', 'label' => $budget_label, 'type' => 'select', 'options' => $budget_options, 'placeholder' => $budget_ph ) );
					nvd_component( 'form-field', array( 'id' => 'nvd_message', 'name' => 'nvd_message', 'label' => $message_label, 'type' => 'textarea', 'placeholder' => $message_ph, 'rows' => 4 ) );
					?>
				</div>

				<?php nvd_component( 'button', array( 'type' => 'submit', 'label' => $submit_label, 'variant' => 'primary', 'size' => 'lg', 'class' => 'nvd-quote-form__submit', 'icon' => 'arrow-right' ) ); ?>

				<?php if ( '' !== $privacy ) : ?><p class="nvd-quote-form__privacy"><span class="nvd-check"><?php nvd_icon_out( 'shield-check' ); ?></span><span><?php echo esc_html( $privacy ); ?></span></p><?php endif; ?>
			</form>
		</aside>

	</div>
</section>
