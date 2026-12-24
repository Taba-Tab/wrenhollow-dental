<?php
/**
 * Adds invented appointment requests, so the admin list is not empty. For demos only.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'wrenhollow_appointments_save_request' ) && ! get_option( 'wrenhollow_demo_requests' ) ) {
	$wrenhollow_people = array(
		// name, phone, day, time, reason, status, hours ago.
		array( 'Marisol Vega', '(619) 555-0112', 'tuesday', 'morning', 'first-visit', 'new', 3 ),
		array( 'Owen Hartley', '(619) 555-0138', 'any', 'afternoon', 'talk', 'new', 20 ),
		array( 'Priya Raman', '(619) 555-0154', 'friday', 'morning', 'child', 'contacted', 29 ),
		array( 'Caleb Winslow', '(619) 555-0121', 'thursday', 'midday', 'checkup', 'scheduled', 51 ),
		array( 'Hana Lindqvist', '(619) 555-0189', 'monday', 'any', 'treatment', 'closed', 98 ),
	);

	foreach ( array_reverse( $wrenhollow_people ) as $wrenhollow_person ) {
		list( $wrenhollow_name, $wrenhollow_phone, $wrenhollow_day, $wrenhollow_time, $wrenhollow_reason, $wrenhollow_status, $wrenhollow_hours ) = $wrenhollow_person;

		$wrenhollow_id = wrenhollow_appointments_save_request(
			array(
				'name'   => $wrenhollow_name,
				'phone'  => $wrenhollow_phone,
				'email'  => strtolower( str_replace( ' ', '.', $wrenhollow_name ) ) . '@example.com',
				'day'    => $wrenhollow_day,
				'time'   => $wrenhollow_time,
				'reason' => $wrenhollow_reason,
			)
		);

		$wrenhollow_time_stamp = time() - $wrenhollow_hours * HOUR_IN_SECONDS;
		wp_update_post(
			array(
				'ID'            => $wrenhollow_id,
				'post_date'     => wp_date( 'Y-m-d H:i:s', $wrenhollow_time_stamp ),
				'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $wrenhollow_time_stamp ),
			)
		);
		update_post_meta( $wrenhollow_id, '_wrenhollow_status', $wrenhollow_status );
	}

	update_option( 'wrenhollow_demo_requests', '1', false );
}
