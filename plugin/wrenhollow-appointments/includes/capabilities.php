<?php
/**
 * Who may read and change appointment requests.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the capabilities of the request post type.
 *
 * They are separate from the normal post capabilities, so an editor or author
 * of the website cannot read requests unless the owner allows it.
 *
 * @return string[]
 */
function wrenhollow_appointments_get_capabilities() {
	return array(
		'edit_wrenhollow_requests',
		'edit_others_wrenhollow_requests',
		'edit_private_wrenhollow_requests',
		'edit_published_wrenhollow_requests',
		'publish_wrenhollow_requests',
		'read_private_wrenhollow_requests',
		'delete_wrenhollow_requests',
		'delete_others_wrenhollow_requests',
		'delete_private_wrenhollow_requests',
		'delete_published_wrenhollow_requests',
	);
}

/**
 * Gives the capabilities to administrators. Runs when the plugin is activated.
 */
function wrenhollow_appointments_add_capabilities() {
	$role = get_role( 'administrator' );
	if ( $role ) {
		foreach ( wrenhollow_appointments_get_capabilities() as $capability ) {
			$role->add_cap( $capability );
		}
	}
}
