<?php
/**
 * The form fields: choices, cleaning and validation. No output and no storage here.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns all week days as key => translated name.
 *
 * @return array
 */
function wrenhollow_appointments_get_week_days() {
	return array(
		'monday'    => __( 'Monday', 'wrenhollow-appointments' ),
		'tuesday'   => __( 'Tuesday', 'wrenhollow-appointments' ),
		'wednesday' => __( 'Wednesday', 'wrenhollow-appointments' ),
		'thursday'  => __( 'Thursday', 'wrenhollow-appointments' ),
		'friday'    => __( 'Friday', 'wrenhollow-appointments' ),
		'saturday'  => __( 'Saturday', 'wrenhollow-appointments' ),
		'sunday'    => __( 'Sunday', 'wrenhollow-appointments' ),
	);
}

/**
 * Returns the choices of the select fields.
 *
 * @return array
 */
function wrenhollow_appointments_get_choices() {
	$offered = array_flip( wrenhollow_appointments_get_settings()['days'] );

	return array(
		'day'    => array_merge(
			array( 'any' => __( 'Any day', 'wrenhollow-appointments' ) ),
			array_intersect_key( wrenhollow_appointments_get_week_days(), $offered )
		),
		'time'   => array(
			'any'       => __( 'Any time', 'wrenhollow-appointments' ),
			'morning'   => __( 'Morning', 'wrenhollow-appointments' ),
			'midday'    => __( 'Around midday', 'wrenhollow-appointments' ),
			'afternoon' => __( 'Afternoon', 'wrenhollow-appointments' ),
		),
		// General reasons only, so that nobody has to share medical details.
		'reason' => array(
			'first-visit' => __( 'First visit', 'wrenhollow-appointments' ),
			'checkup'     => __( 'Checkup or cleaning', 'wrenhollow-appointments' ),
			'treatment'   => __( 'Treatment we already discussed', 'wrenhollow-appointments' ),
			'child'       => __( 'Visit for a child', 'wrenhollow-appointments' ),
			'urgent'      => __( 'Something urgent', 'wrenhollow-appointments' ),
			'talk'        => __( 'I would like to talk first', 'wrenhollow-appointments' ),
			'other'       => __( 'Something else', 'wrenhollow-appointments' ),
		),
	);
}

/**
 * Returns the message for each field. The browser script and the server use the same texts.
 *
 * @return array
 */
function wrenhollow_appointments_get_messages() {
	return array(
		'name'    => __( 'Please enter your name.', 'wrenhollow-appointments' ),
		'phone'   => __( 'Please enter a phone number with at least 10 digits, for example (619) 555-0123.', 'wrenhollow-appointments' ),
		'email'   => __( 'Please enter an email address like name@example.com.', 'wrenhollow-appointments' ),
		'day'     => __( 'Please choose a day.', 'wrenhollow-appointments' ),
		'time'    => __( 'Please choose a time of day.', 'wrenhollow-appointments' ),
		'reason'  => __( 'Please choose a reason.', 'wrenhollow-appointments' ),
		'consent' => __( 'Please tick this box so that we may contact you.', 'wrenhollow-appointments' ),
	);
}

/**
 * Reads the known fields from raw input and cleans them. Unknown fields are ignored.
 *
 * @param array $raw Unslashed input.
 * @return array
 */
function wrenhollow_appointments_clean_input( $raw ) {
	$text = static function ( $key ) use ( $raw ) {
		return isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ? sanitize_text_field( $raw[ $key ] ) : '';
	};

	return array(
		'name'    => $text( 'wrenhollow_name' ),
		'phone'   => $text( 'wrenhollow_phone' ),
		'email'   => $text( 'wrenhollow_email' ),
		'day'     => sanitize_key( $text( 'wrenhollow_day' ) ),
		'time'    => sanitize_key( $text( 'wrenhollow_time' ) ),
		'reason'  => sanitize_key( $text( 'wrenhollow_reason' ) ),
		'consent' => '1' === $text( 'wrenhollow_consent' ) ? '1' : '',
	);
}

/**
 * Checks cleaned values.
 *
 * @param array $values Result of wrenhollow_appointments_clean_input().
 * @return array Messages by field name. Empty when everything is fine.
 */
function wrenhollow_appointments_validate( $values ) {
	$choices = wrenhollow_appointments_get_choices();
	$digits  = strlen( preg_replace( '/\D/', '', $values['phone'] ) );
	$length  = mb_strlen( $values['name'] );

	$valid = array(
		'name'    => $length >= 2 && $length <= 100,
		'phone'   => 1 === preg_match( '/^[0-9+().\-\s]+$/', $values['phone'] ) && $digits >= 10 && $digits <= 15,
		'email'   => strlen( $values['email'] ) <= 200 && false !== is_email( $values['email'] ),
		'day'     => isset( $choices['day'][ $values['day'] ] ),
		'time'    => isset( $choices['time'][ $values['time'] ] ),
		'reason'  => isset( $choices['reason'][ $values['reason'] ] ),
		'consent' => '1' === $values['consent'],
	);

	return array_diff_key( wrenhollow_appointments_get_messages(), array_filter( $valid ) );
}
