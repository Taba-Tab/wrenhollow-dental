<?php
/**
 * The email that tells the clinic about a new request.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sends the notification. It contains no personal details, because email is not a private channel.
 *
 * @param int $post_id Request ID.
 */
function wrenhollow_appointments_notify( $post_id ) {
	$settings  = wrenhollow_appointments_get_settings();
	$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	/* translators: %s: clinic name. */
	$subject = sprintf( __( 'New appointment request for %s', 'wrenhollow-appointments' ), $site_name );
	$message = implode(
		"\n\n",
		array(
			__( 'Somebody asked for an appointment on your website.', 'wrenhollow-appointments' ),
			/* translators: %s: reason for the visit. */
			sprintf( __( 'Reason: %s', 'wrenhollow-appointments' ), wrenhollow_appointments_get_choice_label( $post_id, 'reason' ) ),
			__( 'Sign in to see the name and phone number:', 'wrenhollow-appointments' ),
			admin_url( "post.php?post={$post_id}&action=edit" ),
		)
	);

	// The request is already saved. If the email fails, the request screen says so.
	if ( ! wp_mail( $settings['email'], $subject, $message ) ) {
		update_post_meta( $post_id, '_wrenhollow_mail_failed', '1' );
	}
}
