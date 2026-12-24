<?php
/**
 * Stores requests as a private post type.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

const WRENHOLLOW_APPOINTMENTS_POST_TYPE = 'wrenhollow_request';

/**
 * Returns the statuses in the order in which a request moves through them.
 *
 * @return array
 */
function wrenhollow_appointments_get_statuses() {
	return array(
		'new'       => __( 'New', 'wrenhollow-appointments' ),
		'contacted' => __( 'Contacted', 'wrenhollow-appointments' ),
		'scheduled' => __( 'Scheduled', 'wrenhollow-appointments' ),
		'closed'    => __( 'Closed', 'wrenhollow-appointments' ),
	);
}

/**
 * Registers the post type. It has no public address, no search results and no REST route.
 */
function wrenhollow_appointments_register_post_type() {
	register_post_type(
		WRENHOLLOW_APPOINTMENTS_POST_TYPE,
		array(
			'labels'              => array(
				'name'               => __( 'Appointment requests', 'wrenhollow-appointments' ),
				'singular_name'      => __( 'Appointment request', 'wrenhollow-appointments' ),
				'menu_name'          => __( 'Appointments', 'wrenhollow-appointments' ),
				'all_items'          => __( 'All requests', 'wrenhollow-appointments' ),
				'edit_item'          => __( 'Appointment request', 'wrenhollow-appointments' ),
				'search_items'       => __( 'Search by name', 'wrenhollow-appointments' ),
				'not_found'          => __( 'No requests yet.', 'wrenhollow-appointments' ),
				'not_found_in_trash' => __( 'No requests in the trash.', 'wrenhollow-appointments' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_rest'        => false,
			'show_ui'             => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'supports'            => false,
			'menu_icon'           => 'dashicons-calendar-alt',
			'menu_position'       => 25,
			'map_meta_cap'        => true,
			'capability_type'     => array( 'wrenhollow_request', 'wrenhollow_requests' ),
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
		)
	);
}
add_action( 'init', 'wrenhollow_appointments_register_post_type' );

/**
 * Saves a validated request with the status "new".
 *
 * @param array $values Cleaned and validated values.
 * @return int|WP_Error Post ID or error.
 */
function wrenhollow_appointments_save_request( $values ) {
	return wp_insert_post(
		wp_slash(
			array(
				'post_type'   => WRENHOLLOW_APPOINTMENTS_POST_TYPE,
				'post_status' => 'private',
				'post_title'  => $values['name'],
				'meta_input'  => array(
					'_wrenhollow_status'  => 'new',
					'_wrenhollow_phone'   => $values['phone'],
					'_wrenhollow_email'   => $values['email'],
					'_wrenhollow_day'     => $values['day'],
					'_wrenhollow_time'    => $values['time'],
					'_wrenhollow_reason'  => $values['reason'],
					'_wrenhollow_consent' => current_time( 'mysql', true ),
				),
			)
		),
		true
	);
}

/**
 * Returns the status key of a request.
 *
 * @param int $post_id Request ID.
 * @return string
 */
function wrenhollow_appointments_get_status( $post_id ) {
	$status = get_post_meta( $post_id, '_wrenhollow_status', true );

	return isset( wrenhollow_appointments_get_statuses()[ $status ] ) ? $status : 'new';
}

/**
 * Returns the readable label of a stored choice, also for a day that is no longer offered.
 *
 * @param int    $post_id Request ID.
 * @param string $field   day, time or reason.
 * @return string
 */
function wrenhollow_appointments_get_choice_label( $post_id, $field ) {
	$value   = get_post_meta( $post_id, "_wrenhollow_{$field}", true );
	$choices = wrenhollow_appointments_get_choices()[ $field ];
	if ( 'day' === $field ) {
		$choices += wrenhollow_appointments_get_week_days();
	}

	return $choices[ $value ] ?? $value;
}
