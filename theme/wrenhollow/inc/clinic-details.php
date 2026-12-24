<?php
/**
 * Clinic details: phone, email, address and opening hours, stored once.
 *
 * The header, the contact section, the footer and the search engine data all read
 * from here through a "block binding". The owner changes a detail in one place.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

const WRENHOLLOW_CLINIC_OPTION = 'wrenhollow_clinic';

/**
 * Returns the week days as key => translated name.
 *
 * @return array
 */
function wrenhollow_get_week_days() {
	return array(
		'monday'    => __( 'Monday', 'wrenhollow' ),
		'tuesday'   => __( 'Tuesday', 'wrenhollow' ),
		'wednesday' => __( 'Wednesday', 'wrenhollow' ),
		'thursday'  => __( 'Thursday', 'wrenhollow' ),
		'friday'    => __( 'Friday', 'wrenhollow' ),
		'saturday'  => __( 'Saturday', 'wrenhollow' ),
		'sunday'    => __( 'Sunday', 'wrenhollow' ),
	);
}

/**
 * Returns the details used until the owner saves their own.
 *
 * @return array
 */
function wrenhollow_get_clinic_defaults() {
	$full_day = array(
		'opens'  => '08:00',
		'closes' => '17:00',
	);
	$closed   = array(
		'opens'  => '',
		'closes' => '',
	);

	return array(
		'phone'  => '(619) 555-0167',
		'email'  => 'hello@wrenhollowdental.example',
		'street' => '1200 Example Avenue',
		'city'   => 'San Diego',
		'region' => 'CA',
		'postal' => '00000',
		'hours'  => array(
			'monday'    => $full_day,
			'tuesday'   => $full_day,
			'wednesday' => $full_day,
			'thursday'  => $full_day,
			'friday'    => array(
				'opens'  => '08:00',
				'closes' => '14:00',
			),
			'saturday'  => $closed,
			'sunday'    => $closed,
		),
	);
}

/**
 * Returns the saved details, filled up with defaults.
 *
 * @return array
 */
function wrenhollow_get_clinic() {
	return wp_parse_args( get_option( WRENHOLLOW_CLINIC_OPTION, array() ), wrenhollow_get_clinic_defaults() );
}

/**
 * Cleans the details before they are saved.
 *
 * @param mixed $input Raw value from the settings page.
 * @return array
 */
function wrenhollow_sanitize_clinic( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = wrenhollow_get_clinic();

	foreach ( array( 'phone', 'street', 'city', 'region', 'postal' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			$clean[ $key ] = sanitize_text_field( $input[ $key ] );
		}
	}

	if ( isset( $input['email'] ) && is_email( $input['email'] ) ) {
		$clean['email'] = sanitize_email( $input['email'] );
	}

	foreach ( array_keys( wrenhollow_get_week_days() ) as $day ) {
		if ( ! isset( $input['hours'][ $day ] ) ) {
			continue;
		}
		$opens  = $input['hours'][ $day ]['opens'] ?? '';
		$closes = $input['hours'][ $day ]['closes'] ?? '';
		$valid  = wrenhollow_is_time( $opens ) && wrenhollow_is_time( $closes ) && $opens < $closes;

		// A day without two sensible times counts as closed.
		$clean['hours'][ $day ] = array(
			'opens'  => $valid ? $opens : '',
			'closes' => $valid ? $closes : '',
		);
	}

	return $clean;
}

/**
 * Checks for a 24 hour time such as 08:00.
 *
 * @param mixed $value Value to check.
 * @return bool
 */
function wrenhollow_is_time( $value ) {
	return is_string( $value ) && 1 === preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $value );
}

/**
 * Turns the hours into readable lines and joins neighbouring days with equal hours.
 *
 * @return string[] For example "Monday to Thursday: 8:00 AM to 5:00 PM".
 */
function wrenhollow_get_hours_lines() {
	$hours  = wrenhollow_get_clinic()['hours'];
	$groups = array();

	foreach ( wrenhollow_get_week_days() as $key => $name ) {
		$day  = $hours[ $key ];
		$last = count( $groups ) - 1;

		if ( $last >= 0 && $groups[ $last ]['day'] === $day ) {
			$groups[ $last ]['names'][] = $name;
		} else {
			$groups[] = array(
				'day'   => $day,
				'names' => array( $name ),
			);
		}
	}

	$lines = array();
	foreach ( $groups as $group ) {
		$names = $group['names'];
		if ( count( $names ) > 2 ) {
			/* translators: 1: first day, 2: last day. */
			$label = sprintf( __( '%1$s to %2$s', 'wrenhollow' ), $names[0], end( $names ) );
		} else {
			$label = implode( __( ' and ', 'wrenhollow' ), $names );
		}

		if ( '' === $group['day']['opens'] ) {
			$time = __( 'closed', 'wrenhollow' );
		} else {
			/* translators: 1: opening time, 2: closing time. */
			$time = sprintf( __( '%1$s to %2$s', 'wrenhollow' ), wrenhollow_format_time( $group['day']['opens'] ), wrenhollow_format_time( $group['day']['closes'] ) );
		}

		$lines[] = $label . ': ' . $time;
	}

	return $lines;
}

/**
 * Formats 17:00 as 5:00 PM, with a space that does not break across lines.
 *
 * @param string $time 24 hour time.
 * @return string
 */
function wrenhollow_format_time( $time ) {
	return gmdate( "g:i\u{00A0}A", strtotime( "1970-01-01 {$time} UTC" ) );
}

/**
 * Returns every value that a block can show. Values that contain HTML are escaped here.
 *
 * @return array
 */
function wrenhollow_get_clinic_values() {
	$clinic    = wrenhollow_get_clinic();
	$phone_url = 'tel:+1' . preg_replace( '/\D/', '', $clinic['phone'] );

	return array(
		'phone'      => esc_html( $clinic['phone'] ),
		'phone_url'  => $phone_url,
		'phone_link' => sprintf( '<a href="%s">%s</a>', esc_attr( $phone_url ), esc_html( $clinic['phone'] ) ),
		'email_link' => sprintf( '<a href="%s">%s</a>', esc_attr( 'mailto:' . $clinic['email'] ), esc_html( $clinic['email'] ) ),
		'address'    => esc_html( $clinic['street'] ) . '<br>' . esc_html( "{$clinic['city']}, {$clinic['region']} {$clinic['postal']}" ),
		'hours'      => implode( '<br>', array_map( 'esc_html', wrenhollow_get_hours_lines() ) ),
	);
}

/**
 * Returns one value.
 *
 * @param string $key Key from wrenhollow_get_clinic_values().
 * @return string|null
 */
function wrenhollow_get_clinic_value( $key ) {
	return wrenhollow_get_clinic_values()[ $key ] ?? null;
}

/**
 * Registers the option and the binding source.
 */
function wrenhollow_register_clinic_details() {
	register_setting(
		'wrenhollow_clinic_page',
		WRENHOLLOW_CLINIC_OPTION,
		array(
			'type'              => 'object',
			'sanitize_callback' => 'wrenhollow_sanitize_clinic',
			'default'           => array(),
		)
	);

	register_block_bindings_source(
		'wrenhollow/clinic-details',
		array(
			'label'              => __( 'Clinic details', 'wrenhollow' ),
			'get_value_callback' => static function ( $source_args ) {
				return wrenhollow_get_clinic_value( $source_args['key'] ?? '' );
			},
		)
	);
}
add_action( 'init', 'wrenhollow_register_clinic_details' );
