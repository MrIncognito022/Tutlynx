<?php
/** Secure registration inquiry handling. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tutorconnect_registration_redirect( $redirect, $status ) {
	wp_safe_redirect( add_query_arg( 'registration', sanitize_key( $status ), $redirect ) );
	exit;
}

function tutorconnect_handle_registration() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		tutorconnect_registration_redirect( $redirect, 'invalid' );
	}
	if ( ! isset( $_POST['tutorconnect_register_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tutorconnect_register_nonce'] ) ), 'tutorconnect_register' ) ) {
		tutorconnect_registration_redirect( $redirect, 'invalid' );
	}
	if ( ! empty( $_POST['website'] ) ) { tutorconnect_registration_redirect( $redirect, 'blocked' ); }
	$started = isset( $_POST['form_started'] ) ? absint( $_POST['form_started'] ) : 0;
	$elapsed = time() - $started;
	if ( ! $started || $elapsed < 3 || $elapsed > 7200 ) { tutorconnect_registration_redirect( $redirect, 'blocked' ); }
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'tutlynx_reg_' . md5( $ip . wp_salt( 'nonce' ) );
	$attempts = absint( get_transient( $rate_key ) );
	if ( $attempts >= 4 ) { tutorconnect_registration_redirect( $redirect, 'limited' ); }
	set_transient( $rate_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

	$name       = isset( $_POST['student_name'] ) ? sanitize_text_field( wp_unslash( $_POST['student_name'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$country    = isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : '';
	$age        = isset( $_POST['student_age'] ) ? absint( $_POST['student_age'] ) : 0;
	$curriculum = isset( $_POST['curriculum'] ) ? sanitize_text_field( wp_unslash( $_POST['curriculum'] ) ) : '';
	$level      = isset( $_POST['level'] ) ? sanitize_text_field( wp_unslash( $_POST['level'] ) ) : '';
	$message    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$consent    = isset( $_POST['consent'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['consent'] ) );
	$subjects   = isset( $_POST['subjects'] ) && is_array( $_POST['subjects'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['subjects'] ) ) : array();
	$subjects   = array_values( array_filter( array_unique( $subjects ) ) );
	$allowed_subjects = array( 'Mathematics', 'Physics', 'Chemistry', 'Biology', 'English', 'Computer Science', 'Exam Preparation', 'School Support', 'Other' );
	$allowed_curricula = array( '', 'IGCSE / GCSE', 'Cambridge', 'IB', 'Edexcel', 'AQA / OCR', 'American Curriculum', 'Pakistani Boards', 'Indian Boards', 'Other' );
	if ( array_diff( $subjects, $allowed_subjects ) || ! in_array( $curriculum, $allowed_curricula, true ) ) { tutorconnect_registration_redirect( $redirect, 'invalid' ); }
	if ( ! $name || mb_strlen( $name ) > 100 || ! is_email( $email ) || mb_strlen( $email ) > 190 || ! $country || mb_strlen( $country ) > 100 || ! $subjects || ! $consent ) { tutorconnect_registration_redirect( $redirect, 'missing' ); }
	if ( $age && ( $age < 4 || $age > 99 ) ) { tutorconnect_registration_redirect( $redirect, 'invalid' ); }
	if ( mb_strlen( $phone ) > 35 || mb_strlen( $level ) > 100 || mb_strlen( $message ) > 1500 ) { tutorconnect_registration_redirect( $redirect, 'invalid' ); }
	if ( $phone && ! preg_match( '/^[0-9+()\-\s]{7,35}$/', $phone ) ) { tutorconnect_registration_redirect( $redirect, 'invalid' ); }
	$spam_text = strtolower( $name . ' ' . $country . ' ' . $level . ' ' . $message );
	if ( preg_match( '/(?:https?:\/\/|www\.|\[url|<a\s|viagra|casino|crypto investment)/i', $spam_text ) ) { tutorconnect_registration_redirect( $redirect, 'blocked' ); }

	$email_rate_key = 'tutlynx_email_' . md5( strtolower( $email ) . wp_salt( 'auth' ) );
	if ( get_transient( $email_rate_key ) ) { tutorconnect_registration_redirect( $redirect, 'limited' ); }
	set_transient( $email_rate_key, 1, 10 * MINUTE_IN_SECONDS );
	$subject_list = implode( ', ', $subjects );
	$body = "New Tutlynx student registration\n\nStudent: {$name}\nEmail: {$email}\nPhone / WhatsApp: {$phone}\nCountry: {$country}\nAge: {$age}\nSubjects: {$subject_list}\nCurriculum: {$curriculum}\nCurrent level: {$level}\n\nGoals / message:\n{$message}";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	$sent = wp_mail( 'support@tutlynx.com', 'New Tutlynx registration: ' . $name, $body, $headers );
	tutorconnect_registration_redirect( $redirect, $sent ? 'success' : 'failed' );
}
add_action( 'admin_post_nopriv_tutorconnect_register', 'tutorconnect_handle_registration' );
add_action( 'admin_post_tutorconnect_register', 'tutorconnect_handle_registration' );

