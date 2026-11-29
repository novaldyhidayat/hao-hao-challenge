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
	$hero = $home > 0 ? nvd_meta_array( $home, 'nvd_hero' ) : array();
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
	$message = isset( $_POST['nvd_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nvd_message'] ) ) : '';

	// Validate.
	$errors = array();
	if ( '' === $name ) {
		$errors[] = 'name';
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = 'email';
	}

	// Validate project type against editable allowed list (empty allowed).
	$allowed = nvd_project_type_options();
	if ( '' !== $project && ! empty( $allowed ) && ! array_key_exists( $project, $allowed ) ) {
		$errors[] = 'project';
	}

	if ( ! empty( $errors ) ) {
		nvd_quote_redirect( 'error', 'invalid' );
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
		update_post_meta( $post_id, 'nvd_quote_message', $message );
		update_post_meta( $post_id, 'nvd_quote_submitted_at', current_time( 'mysql' ) );
		update_post_meta( $post_id, 'nvd_quote_source_url', nvd_quote_redirect_target() );
	}

	nvd_quote_notify_admin( $name, $email, $project_label, $message );

	nvd_quote_redirect( 'success' );
}
add_action( 'admin_post_' . NVD_QUOTE_ACTION, 'nvd_handle_quote_submission' );
add_action( 'admin_post_nopriv_' . NVD_QUOTE_ACTION, 'nvd_handle_quote_submission' );

/**
 * Send admin notification. Never invents a sender address.
 */
function nvd_quote_notify_admin( string $name, string $email, string $project, string $message ): void {
	$to = (string) get_option( 'admin_email' );
	if ( '' === $to || ! is_email( $to ) ) {
		return;
	}

	$site    = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = sprintf( '[%s] %s', $site, __( 'New free quote request', 'novaldy-custom' ) );

	$body  = __( 'A new free quote request was submitted.', 'novaldy-custom' ) . "\n\n";
	$body .= __( 'Name:', 'novaldy-custom' ) . ' ' . $name . "\n";
	$body .= __( 'Email:', 'novaldy-custom' ) . ' ' . $email . "\n";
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
	$redirect .= '#nvd-quote-form';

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
