<?php
/**
 * A simple limit: a few requests per hour from one network address.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the storage key of the current visitor.
 *
 * The address is hashed, so the database never contains a readable IP address.
 * Behind a proxy or CDN the host has to pass the real address in REMOTE_ADDR.
 *
 * @return string
 */
function wrenhollow_appointments_get_rate_key() {
	$address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return 'wrenhollow_rate_' . substr( wp_hash( $address ), 0, 20 );
}

/**
 * Checks whether the visitor has used up the allowed number of requests.
 *
 * @return bool
 */
function wrenhollow_appointments_is_rate_limited() {
	/**
	 * Filters how many requests one address may send per hour.
	 *
	 * @param int $limit Default 5.
	 */
	$limit = (int) apply_filters( 'wrenhollow_appointments_rate_limit', 5 );

	return (int) get_transient( wrenhollow_appointments_get_rate_key() ) >= $limit;
}

/**
 * Counts one saved request.
 */
function wrenhollow_appointments_count_request() {
	$key = wrenhollow_appointments_get_rate_key();
	set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );
}
