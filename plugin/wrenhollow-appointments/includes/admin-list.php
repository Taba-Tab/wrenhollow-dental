<?php
/**
 * The list of requests in the admin area.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sets the columns.
 *
 * @param array $columns Default columns.
 * @return array
 */
function wrenhollow_appointments_list_columns( $columns ) {
	return array(
		'cb'                => $columns['cb'],
		'title'             => __( 'Name', 'wrenhollow-appointments' ),
		'wrenhollow_phone'  => __( 'Phone', 'wrenhollow-appointments' ),
		'wrenhollow_day'    => __( 'Preferred day', 'wrenhollow-appointments' ),
		'wrenhollow_status' => __( 'Status', 'wrenhollow-appointments' ),
		'wrenhollow_date'   => __( 'Received', 'wrenhollow-appointments' ),
	);
}
add_filter( 'manage_' . WRENHOLLOW_APPOINTMENTS_POST_TYPE . '_posts_columns', 'wrenhollow_appointments_list_columns' );

/**
 * Prints one cell.
 *
 * @param string $column  Column name.
 * @param int    $post_id Request ID.
 */
function wrenhollow_appointments_list_cell( $column, $post_id ) {
	switch ( $column ) {
		case 'wrenhollow_phone':
			echo esc_html( get_post_meta( $post_id, '_wrenhollow_phone', true ) );
			break;
		case 'wrenhollow_day':
			echo esc_html( wrenhollow_appointments_get_choice_label( $post_id, 'day' ) . ', ' . wrenhollow_appointments_get_choice_label( $post_id, 'time' ) );
			break;
		case 'wrenhollow_status':
			$status = wrenhollow_appointments_get_status( $post_id );
			printf( '<span class="wrenhollow-status is-%s">%s</span>', esc_attr( $status ), esc_html( wrenhollow_appointments_get_statuses()[ $status ] ) );
			break;
		case 'wrenhollow_date':
			echo esc_html( get_the_date( 'M j, Y, g:i a', $post_id ) );
			break;
	}
}
add_action( 'manage_' . WRENHOLLOW_APPOINTMENTS_POST_TYPE . '_posts_custom_column', 'wrenhollow_appointments_list_cell', 10, 2 );

/**
 * Makes the date column sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function wrenhollow_appointments_sortable_columns( $columns ) {
	$columns['wrenhollow_date'] = array( 'date', true );
	return $columns;
}
add_filter( 'manage_edit-' . WRENHOLLOW_APPOINTMENTS_POST_TYPE . '_sortable_columns', 'wrenhollow_appointments_sortable_columns' );

/**
 * Prints the status filter above the list.
 *
 * @param string $post_type Current post type.
 */
function wrenhollow_appointments_status_filter( $post_type ) {
	if ( WRENHOLLOW_APPOINTMENTS_POST_TYPE !== $post_type ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Reading a list filter.
	$current = isset( $_GET['wrenhollow_status'] ) ? sanitize_key( $_GET['wrenhollow_status'] ) : '';
	?>
	<label class="screen-reader-text" for="wrenhollow-status-filter"><?php esc_html_e( 'Filter by status', 'wrenhollow-appointments' ); ?></label>
	<select name="wrenhollow_status" id="wrenhollow-status-filter">
		<option value=""><?php esc_html_e( 'All statuses', 'wrenhollow-appointments' ); ?></option>
		<?php foreach ( wrenhollow_appointments_get_statuses() as $status => $label ) : ?>
			<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $current, $status ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'wrenhollow_appointments_status_filter' );

/**
 * Applies the status filter.
 *
 * @param WP_Query $query Current query.
 */
function wrenhollow_appointments_apply_status_filter( $query ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Reading a list filter.
	$status = isset( $_GET['wrenhollow_status'] ) ? sanitize_key( $_GET['wrenhollow_status'] ) : '';

	if ( $query->is_main_query() && WRENHOLLOW_APPOINTMENTS_POST_TYPE === $query->get( 'post_type' ) && isset( wrenhollow_appointments_get_statuses()[ $status ] ) ) {
		$query->set( 'meta_key', '_wrenhollow_status' );
		$query->set( 'meta_value', $status );
	}
}
add_action( 'pre_get_posts', 'wrenhollow_appointments_apply_status_filter' );

/**
 * Removes "Quick edit", which would only show fields that requests do not have.
 *
 * @param array   $actions Row actions.
 * @param WP_Post $post    Current post.
 * @return array
 */
function wrenhollow_appointments_row_actions( $actions, $post ) {
	if ( WRENHOLLOW_APPOINTMENTS_POST_TYPE === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
	}
	return $actions;
}
add_filter( 'post_row_actions', 'wrenhollow_appointments_row_actions', 10, 2 );

/**
 * Hides "Edit" in the bulk actions for the same reason.
 *
 * @param array $actions Bulk actions.
 * @return array
 */
function wrenhollow_appointments_bulk_actions( $actions ) {
	unset( $actions['edit'] );
	return $actions;
}
add_filter( 'bulk_actions-edit-' . WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'wrenhollow_appointments_bulk_actions' );

/**
 * Removes the word "Private" after each name. Every request is private.
 *
 * @param array   $states Post states.
 * @param WP_Post $post   Current post.
 * @return array
 */
function wrenhollow_appointments_post_states( $states, $post ) {
	return WRENHOLLOW_APPOINTMENTS_POST_TYPE === $post->post_type ? array() : $states;
}
add_filter( 'display_post_states', 'wrenhollow_appointments_post_states', 10, 2 );

/**
 * Loads the small admin style on the request screens.
 */
function wrenhollow_appointments_admin_style() {
	if ( WRENHOLLOW_APPOINTMENTS_POST_TYPE === get_current_screen()->post_type ) {
		wp_enqueue_style( 'wrenhollow-appointments-admin', plugins_url( '../assets/admin.css', __FILE__ ), array(), WRENHOLLOW_APPOINTMENTS_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'wrenhollow_appointments_admin_style' );
