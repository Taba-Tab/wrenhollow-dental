<?php
/**
 * Runs when the plugin is deleted. Data is only removed if the owner asked for it.
 *
 * @package WrenhollowAppointments
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$wrenhollow_settings = get_option( 'wrenhollow_appointments_settings', array() );
if ( empty( $wrenhollow_settings['delete_on_uninstall'] ) ) {
	return;
}

$wrenhollow_requests = get_posts(
	array(
		'post_type'   => 'wrenhollow_request',
		'post_status' => array( 'any', 'trash', 'auto-draft' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	)
);
foreach ( $wrenhollow_requests as $wrenhollow_request ) {
	wp_delete_post( $wrenhollow_request, true );
}

delete_option( 'wrenhollow_appointments_settings' );

require_once __DIR__ . '/includes/capabilities.php';
$wrenhollow_role = get_role( 'administrator' );
if ( $wrenhollow_role ) {
	foreach ( wrenhollow_appointments_get_capabilities() as $wrenhollow_capability ) {
		$wrenhollow_role->remove_cap( $wrenhollow_capability );
	}
}
