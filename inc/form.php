<?php
/**
 * Quote form: real submission, nonce, validation, sanitization, storage,
 * admin notification, PRG redirect. No decorative form.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NVD_QUOTE_ACTION = 'nvd_quote';
const NVD_QUOTE_NONCE  = 'nvd_quote_nonce';

/**
 * Allowed project types, sourced from Homepage meta (editable). No hardcoded list.
 *
 * @return array<string,string> value => label
 */
function nvd_project_type_options(): array {
	$home = nvd_homepage_id();
	$hero = $home > 0 ? nvd_section_data( $home, 'nvd_hero' ) : array();
	$rows = isset( $hero['form_project_options'] ) && is_array( $hero['form_project_options'] ) ? $hero['form_project_options'] : array();

	$options = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = nvd_row_string( $row, 'label' );
		$value = nvd_row_string( $row, 'value', $label );
		if ( '' === $label && '' === $value ) {
			continue;
		}
		$options[ $value ] = $label;
	}
	return $options;
}

/**
 * Allowed budget ranges, sourced from Homepage meta (editable). No hardcoded list.
 *
 * @return array<string,string> value => label
 */
function nvd_budget_options(): array {
	$home = nvd_homepage_id();
	$hero = $home > 0 ? nvd_section_data( $home, 'nvd_hero' ) : array();
	$rows = isset( $hero['form_budget_options'] ) && is_array( $hero['form_budget_options'] ) ? $hero['form_budget_options'] : array();

	$options = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) { continue; }
		$label = nvd_row_string( $row, 'label' );
		$value = nvd_row_string( $row, 'value', $label );
		if ( '' === $label && '' === $value ) { continue; }
		$options[ $value ] = $label;
	}
	return $options;
}

/**
 * Whether a budget value is allowed. Empty always allowed; no list -> allow sanitized.
 *
 * @param array<string,string> $allowed Editable allowed list.
 */
function nvd_is_allowed_budget( string $budget, array $allowed ): bool {
	if ( '' === $budget ) { return true; }
	if ( empty( $allowed ) ) { return true; }
	return array_key_exists( $budget, $allowed );
}

/**
 * Single source of truth for every quote-form validation/status message.
 *
 * Values come from the Homepage schema; PHP notices and the JS status region
 * both read this map, and the frontend copy is localized in enqueue.php.
 *
 * @return array<string,string>
 */
function nvd_form_messages(): array {
	$home = nvd_homepage_id();
	$hero = $home > 0 ? nvd_section_data( $home, 'nvd_hero' ) : array();

	$messages = array(
		'name_required'  => __( 'Please enter your name.', 'novaldy-custom' ),
		'email_invalid'  => __( 'Please enter a valid email address.', 'novaldy-custom' ),
		'phone_invalid'  => __( 'Please enter a valid phone number or leave the field empty.', 'novaldy-custom' ),
		'project_invalid' => __( 'Please choose a listed project type.', 'novaldy-custom' ),
		'budget_invalid' => __( 'Please choose a listed budget range.', 'novaldy-custom' ),
		'general_invalid' => __( 'Please check the highlighted fields and try again.', 'novaldy-custom' ),
		'nonce_expired'  => __( 'This form session expired. Please reload the page and try again.', 'novaldy-custom' ),
		'success'        => __( 'Thanks! Your request was submitted. We will be in touch shortly.', 'novaldy-custom' ),
		'pending'        => __( 'Sending your request…', 'novaldy-custom' ),
		'sending'        => __( 'Sending…', 'novaldy-custom' ),
	);

	$field_map = array(
		'name_required'   => 'form_name_required_message',
		'email_invalid'   => 'form_email_invalid_message',
		'phone_invalid'   => 'form_phone_invalid_message',
		'project_invalid' => 'form_project_invalid_message',
		'budget_invalid'  => 'form_budget_invalid_message',
		'general_invalid' => 'form_general_invalid_message',
		'nonce_expired'   => 'form_nonce_expired_message',
		'success'         => 'form_success_message',
		'pending'         => 'form_pending_message',
		'sending'         => 'form_sending_message',
	);

	foreach ( $field_map as $key => $field ) {
		$messages[ $key ] = nvd_row_string( $hero, $field, $messages[ $key ] );
	}

	return $messages;
}

/**
 * Handle quote submission for logged-in and guests.
 */
function nvd_handle_quote_submission(): void {
	// Nonce.
	if ( ! isset( $_POST[ NVD_QUOTE_NONCE ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ NVD_QUOTE_NONCE ] ) ), NVD_QUOTE_ACTION ) ) {
		nvd_quote_redirect( 'error', 'nonce' );
	}

	// Honeypot: bots fill hidden field. Silently "succeed" without storing.
	if ( ! empty( $_POST['nvd_hp'] ) ) {
		nvd_quote_redirect( 'success' );
	}

	// Sanitize inputs.
	$name    = isset( $_POST['nvd_name'] ) ? sanitize_text_field( wp_unslash( $_POST['nvd_name'] ) ) : '';
	$email   = isset( $_POST['nvd_email'] ) ? sanitize_email( wp_unslash( $_POST['nvd_email'] ) ) : '';
	$project = isset( $_POST['nvd_project'] ) ? sanitize_text_field( wp_unslash( $_POST['nvd_project'] ) ) : '';
	$phone   = isset( $_POST['nvd_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['nvd_phone'] ) ) : '';
	$budget  = isset( $_POST['nvd_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['nvd_budget'] ) ) : '';
	$message = isset( $_POST['nvd_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nvd_message'] ) ) : '';

	// Validate (pure, testable).
	$allowed = nvd_project_type_options();
	$errors  = nvd_validate_quote( $name, $email, $project, $allowed, $phone );
	// Budget range validated against editable list (optional).
	$allowed_budget = nvd_budget_options();
	if ( ! nvd_is_allowed_budget( $budget, $allowed_budget ) ) { $errors[] = 'budget'; }
	if ( ! empty( $errors ) ) {
		$reason = 'invalid';
		foreach ( array( 'name', 'email', 'phone', 'project', 'budget' ) as $candidate ) {
			if ( in_array( $candidate, $errors, true ) ) {
				$reason = $candidate;
				break;
			}
		}
		nvd_quote_redirect( 'error', $reason );
	}

	// Store as a Quote Request.
	$project_label = ( '' !== $project && isset( $allowed[ $project ] ) ) ? $allowed[ $project ] : $project;
	$title         = sprintf( '%s — %s', $name, '' !== $project_label ? $project_label : __( 'No project type', 'novaldy-custom' ) );

	$post_id = wp_insert_post( array(
		'post_type'    => 'nvd_quote',
		'post_status'  => 'private',
		'post_title'   => $title,
		'post_content' => $message,
		'post_author'  => 0,
	), true );

	if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
		update_post_meta( $post_id, 'nvd_quote_name', $name );
		update_post_meta( $post_id, 'nvd_quote_email', $email );
		update_post_meta( $post_id, 'nvd_quote_project', $project_label );
		update_post_meta( $post_id, 'nvd_quote_phone', $phone );
		update_post_meta( $post_id, 'nvd_quote_budget', $budget );
		update_post_meta( $post_id, 'nvd_quote_message', $message );
		update_post_meta( $post_id, 'nvd_quote_submitted_at', current_time( 'mysql' ) );
		update_post_meta( $post_id, 'nvd_quote_source_url', nvd_quote_redirect_target() );
	}

	nvd_quote_notify_admin( $name, $email, $project_label, $message, $phone, $budget );

	nvd_quote_redirect( 'success' );
}
add_action( 'admin_post_' . NVD_QUOTE_ACTION, 'nvd_handle_quote_submission' );
add_action( 'admin_post_nopriv_' . NVD_QUOTE_ACTION, 'nvd_handle_quote_submission' );

/**
 * Pure quote validation. Returns list of invalid field keys.
 *
 * @param string                $name    Submitted name.
 * @param string                $email   Submitted email.
 * @param string                $project Submitted project type value.
 * @param array<string,string>  $allowed Allowed project values (editable).
 * @param string                $phone   Optional phone / WhatsApp number.
 * @return string[] Invalid field keys (subset of name|email|project|phone).
 */
function nvd_validate_quote( string $name, string $email, string $project, array $allowed, string $phone = '' ): array {
	$errors = array();
	if ( '' === trim( $name ) ) {
		$errors[] = 'name';
	}
	if ( '' === trim( $email ) || ! is_email( $email ) ) {
		$errors[] = 'email';
	}
	if ( ! nvd_is_allowed_project( $project, $allowed ) ) {
		$errors[] = 'project';
	}
	if ( '' !== $phone && ! nvd_is_valid_phone( $phone ) ) {
		$errors[] = 'phone';
	}
	return $errors;
}

/**
 * Lightweight phone validation: digits with common separators, 7–20 digits.
 */
function nvd_is_valid_phone( string $phone ): bool {
	if ( 1 !== preg_match( '/^[0-9+()\s.-]+$/', $phone ) ) {
		return false;
	}
	$digits = preg_replace( '/[^0-9]/', '', $phone );
	return null !== $digits && strlen( $digits ) >= 7 && strlen( $digits ) <= 20;
}

/**
 * Whether a project value is allowed. Empty value always allowed (optional).
 *
 * @param array<string,string> $allowed Editable allowed list.
 */
function nvd_is_allowed_project( string $project, array $allowed ): bool {
	if ( '' === $project ) {
		return true;
	}
	// If no list configured, accept anything sanitized (nothing invented).
	if ( empty( $allowed ) ) {
		return true;
	}
	return array_key_exists( $project, $allowed );
}

/**
 * Send admin notification. Never invents a sender address.
 */
function nvd_quote_notify_admin( string $name, string $email, string $project, string $message, string $phone = '', string $budget = '' ): void {
	$to = (string) get_option( 'admin_email' );
	if ( '' === $to || ! is_email( $to ) ) {
		return;
	}

	$site    = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = sprintf( '[%s] %s', $site, __( 'New free quote request', 'novaldy-custom' ) );

	$body  = __( 'A new free quote request was submitted.', 'novaldy-custom' ) . "\n\n";
	$body .= __( 'Name:', 'novaldy-custom' ) . ' ' . $name . "\n";
	$body .= __( 'Email:', 'novaldy-custom' ) . ' ' . $email . "\n";
	if ( '' !== $phone ) {
		$body .= __( 'Phone / WhatsApp:', 'novaldy-custom' ) . ' ' . $phone . "\n";
	}
	$body .= __( 'Budget:', 'novaldy-custom' ) . ' ' . ( '' !== $budget ? $budget : '-' ) . "\n";
	$body .= __( 'Project type:', 'novaldy-custom' ) . ' ' . $project . "\n\n";
	$body .= __( 'Message:', 'novaldy-custom' ) . "\n" . $message . "\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	// Reply-To visitor so admin can respond; From remains WordPress default.
	$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';

	wp_mail( $to, $subject, $body, $headers );
}

/**
 * Resolve safe redirect target (referer or home).
 */
function nvd_quote_redirect_target(): string {
	$referer = wp_get_referer();
	if ( is_string( $referer ) && '' !== $referer ) {
		return $referer;
	}
	return home_url( '/' );
}

/**
 * PRG redirect with status flag.
 */
function nvd_quote_redirect( string $status, string $reason = '' ): void {
	$target = nvd_quote_redirect_target();
	$args   = array( 'nvd_quote' => $status );
	if ( '' !== $reason ) {
		$args['nvd_reason'] = $reason;
	}
	$redirect = add_query_arg( $args, $target );
	// Anchor back to the form.
	$redirect .= '#quote-form';

	wp_safe_redirect( $redirect );
	exit;
}

/**
 * Current submission state for rendering notices.
 *
 * @return array{status:string,reason:string}
 */
function nvd_quote_notice_state(): array {
	$status = '';
	$reason = '';
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only display flag from our own PRG redirect.
	if ( isset( $_GET['nvd_quote'] ) ) {
		$status = sanitize_key( wp_unslash( $_GET['nvd_quote'] ) );
	}
	if ( isset( $_GET['nvd_reason'] ) ) {
		$reason = sanitize_key( wp_unslash( $_GET['nvd_reason'] ) );
	}
	// phpcs:enable
	return array( 'status' => $status, 'reason' => $reason );
}
