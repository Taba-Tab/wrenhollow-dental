<?php
/**
 * Receives the form.
 *
 * The form is sent to the page it is on, with or without JavaScript. When something is
 * wrong the same page is shown again with the visitor's input and the messages. When
 * everything is fine we redirect, so reloading the page does not send the request twice.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

const WRENHOLLOW_APPOINTMENTS_ACTION = 'wrenhollow_send_request';

/**
 * Keeps the result of a failed attempt until the block is printed.
 *
 * @param array|null $result Result to remember, or null to read it.
 * @return array{values: array, errors: array, notice: string}
 */
function wrenhollow_appointments_form_state( $result = null ) {
	static $state = array(
		'values' => array(),
		'errors' => array(),
		'notice' => '',
	);

	if ( null !== $result ) {
		$state = array_merge( $state, $result );
	}

	return $state;
}

/**
 * Handles a sent form.
 */
function wrenhollow_appointments_handle_form() {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_key( $_SERVER['REQUEST_METHOD'] ) : '';
	if ( 'post' !== $method || ! isset( $_POST['wrenhollow_name'] ) || ! is_singular() ) {
		return;
	}

	nocache_headers();

	$nonce    = isset( $_POST['wrenhollow_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wrenhollow_nonce'] ) ) : '';
	$values   = wrenhollow_appointments_clean_input( wp_unslash( $_POST ) );
	$errors   = wrenhollow_appointments_validate( $values );
	$is_spam  = ! empty( $_POST['wrenhollow_website'] );
	$notice   = '';
	$response = 400;

	if ( ! wp_verify_nonce( $nonce, WRENHOLLOW_APPOINTMENTS_ACTION ) ) {
		$notice   = __( 'This form was open for a long time, so we could not send it. Your details are still here. Please send it again.', 'wrenhollow-appointments' );
		$response = 403;
	} elseif ( $is_spam ) {
		$notice = __( 'We could not send your request. Please call us instead.', 'wrenhollow-appointments' );
	} elseif ( $errors ) {
		$notice = __( 'Almost there. Please check the marked fields.', 'wrenhollow-appointments' );
	} elseif ( wrenhollow_appointments_is_rate_limited() ) {
		$notice   = __( 'We have already received several requests from you. Please call us, or try again in an hour.', 'wrenhollow-appointments' );
		$response = 429;
	} else {
		$post_id = wrenhollow_appointments_save_request( $values );
		if ( ! is_wp_error( $post_id ) ) {
			wrenhollow_appointments_count_request();
			wrenhollow_appointments_notify( $post_id );
			wp_safe_redirect( add_query_arg( 'appointment', 'sent', get_permalink() ) . '#wrenhollow-result', 303 );
			exit;
		}
		$notice   = __( 'Something went wrong on our side. Your details are still here. Please try again or call us.', 'wrenhollow-appointments' );
		$response = 500;
	}

	status_header( $response );
	wrenhollow_appointments_form_state(
		array(
			'values' => $values,
			'errors' => $errors,
			'notice' => $notice,
		)
	);
}
add_action( 'template_redirect', 'wrenhollow_appointments_handle_form' );
