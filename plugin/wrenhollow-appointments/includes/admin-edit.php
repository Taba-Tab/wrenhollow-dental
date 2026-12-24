<?php
/**
 * The screen of a single request: details on the left, status on the right.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replaces the standard publish box with a status box.
 */
function wrenhollow_appointments_add_boxes() {
	remove_meta_box( 'submitdiv', WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'side' );
	remove_meta_box( 'slugdiv', WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'normal' );

	add_meta_box( 'wrenhollow-details', __( 'Request', 'wrenhollow-appointments' ), 'wrenhollow_appointments_render_details', WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'normal', 'high' );
	add_meta_box( 'wrenhollow-status', __( 'Status', 'wrenhollow-appointments' ), 'wrenhollow_appointments_render_status', WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'side', 'high' );
}
add_action( 'add_meta_boxes_' . WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'wrenhollow_appointments_add_boxes' );

/**
 * Prints what the visitor sent.
 *
 * @param WP_Post $post Request.
 */
function wrenhollow_appointments_render_details( $post ) {
	$phone = get_post_meta( $post->ID, '_wrenhollow_phone', true );
	$email = get_post_meta( $post->ID, '_wrenhollow_email', true );

	if ( get_post_meta( $post->ID, '_wrenhollow_mail_failed', true ) ) {
		printf( '<div class="notice notice-warning inline"><p>%s</p></div>', esc_html__( 'The notification email for this request could not be sent. Please check the email setup of this website.', 'wrenhollow-appointments' ) );
	}
	?>
	<table class="wrenhollow-details">
		<tr><th scope="row"><?php esc_html_e( 'Name', 'wrenhollow-appointments' ); ?></th><td><?php echo esc_html( $post->post_title ); ?></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Phone', 'wrenhollow-appointments' ); ?></th><td><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ), array( 'tel' ) ); ?>"><?php echo esc_html( $phone ); ?></a></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Email', 'wrenhollow-appointments' ); ?></th><td><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Preferred day', 'wrenhollow-appointments' ); ?></th><td><?php echo esc_html( wrenhollow_appointments_get_choice_label( $post->ID, 'day' ) ); ?></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Preferred time', 'wrenhollow-appointments' ); ?></th><td><?php echo esc_html( wrenhollow_appointments_get_choice_label( $post->ID, 'time' ) ); ?></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Reason', 'wrenhollow-appointments' ); ?></th><td><?php echo esc_html( wrenhollow_appointments_get_choice_label( $post->ID, 'reason' ) ); ?></td></tr>
		<tr><th scope="row"><?php esc_html_e( 'Received', 'wrenhollow-appointments' ); ?></th><td><?php echo esc_html( get_the_date( 'l, F j, Y, g:i a', $post ) ); ?></td></tr>
	</table>
	<?php
}

/**
 * Prints the status choice.
 *
 * @param WP_Post $post Request.
 */
function wrenhollow_appointments_render_status( $post ) {
	wp_nonce_field( 'wrenhollow_save_status', 'wrenhollow_status_nonce' );
	?>
	<p>
		<label for="wrenhollow-status-select"><?php esc_html_e( 'Where does this request stand?', 'wrenhollow-appointments' ); ?></label>
		<select id="wrenhollow-status-select" name="wrenhollow_status" class="widefat">
			<?php foreach ( wrenhollow_appointments_get_statuses() as $status => $label ) : ?>
				<option value="<?php echo esc_attr( $status ); ?>" <?php selected( wrenhollow_appointments_get_status( $post->ID ), $status ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p class="wrenhollow-status-actions">
		<?php submit_button( __( 'Save status', 'wrenhollow-appointments' ), 'primary', 'save', false ); ?>
		<?php if ( current_user_can( 'delete_post', $post->ID ) ) : ?>
			<a class="submitdelete" href="<?php echo esc_url( get_delete_post_link( $post->ID ) ); ?>"><?php esc_html_e( 'Move to trash', 'wrenhollow-appointments' ); ?></a>
		<?php endif; ?>
	</p>
	<?php
}

/**
 * Saves the status.
 *
 * @param int $post_id Request ID.
 */
function wrenhollow_appointments_save_status( $post_id ) {
	$nonce = isset( $_POST['wrenhollow_status_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wrenhollow_status_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'wrenhollow_save_status' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$status = isset( $_POST['wrenhollow_status'] ) ? sanitize_key( $_POST['wrenhollow_status'] ) : '';
	if ( isset( wrenhollow_appointments_get_statuses()[ $status ] ) ) {
		update_post_meta( $post_id, '_wrenhollow_status', $status );
	}
}
add_action( 'save_post_' . WRENHOLLOW_APPOINTMENTS_POST_TYPE, 'wrenhollow_appointments_save_status' );

/**
 * Uses a fitting message after saving.
 *
 * @param array $messages Messages by post type.
 * @return array
 */
function wrenhollow_appointments_updated_messages( $messages ) {
	$messages[ WRENHOLLOW_APPOINTMENTS_POST_TYPE ] = array_fill( 1, 10, __( 'Status saved.', 'wrenhollow-appointments' ) );
	return $messages;
}
add_filter( 'post_updated_messages', 'wrenhollow_appointments_updated_messages' );
