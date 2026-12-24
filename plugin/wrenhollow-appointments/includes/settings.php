<?php
/**
 * Plugin settings and the screen "Appointments > Settings".
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

const WRENHOLLOW_APPOINTMENTS_OPTION = 'wrenhollow_appointments_settings';

/**
 * Returns the settings, filled up with defaults.
 *
 * @return array{email: string, days: string[], delete_on_uninstall: bool}
 */
function wrenhollow_appointments_get_settings() {
	return wp_parse_args(
		get_option( WRENHOLLOW_APPOINTMENTS_OPTION, array() ),
		array(
			'email'               => get_option( 'admin_email' ),
			'days'                => array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday' ),
			'delete_on_uninstall' => false,
		)
	);
}

/**
 * Cleans the settings before they are saved.
 *
 * @param mixed $input Raw value.
 * @return array
 */
function wrenhollow_appointments_sanitize_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$settings = wrenhollow_appointments_get_settings();
	$email    = sanitize_email( $input['email'] ?? '' );
	$days     = array_values( array_intersect( array_keys( wrenhollow_appointments_get_week_days() ), (array) ( $input['days'] ?? array() ) ) );

	if ( is_email( $email ) ) {
		$settings['email'] = $email;
	} else {
		add_settings_error( WRENHOLLOW_APPOINTMENTS_OPTION, 'email', __( 'Please enter a valid email address. The old address was kept.', 'wrenhollow-appointments' ) );
	}

	if ( $days ) {
		$settings['days'] = $days;
	} else {
		add_settings_error( WRENHOLLOW_APPOINTMENTS_OPTION, 'days', __( 'Please offer at least one day. The old days were kept.', 'wrenhollow-appointments' ) );
	}

	$settings['delete_on_uninstall'] = ! empty( $input['delete_on_uninstall'] );

	return $settings;
}

/**
 * Registers the option. It is not available in the REST API.
 */
function wrenhollow_appointments_register_settings() {
	register_setting(
		'wrenhollow_appointments',
		WRENHOLLOW_APPOINTMENTS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'wrenhollow_appointments_sanitize_settings',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'wrenhollow_appointments_register_settings' );

/**
 * Adds the settings screen below the request list.
 */
function wrenhollow_appointments_add_settings_page() {
	add_submenu_page(
		'edit.php?post_type=' . WRENHOLLOW_APPOINTMENTS_POST_TYPE,
		__( 'Appointment settings', 'wrenhollow-appointments' ),
		__( 'Settings', 'wrenhollow-appointments' ),
		'manage_options',
		'wrenhollow-appointments-settings',
		'wrenhollow_appointments_render_settings_page'
	);
}
add_action( 'admin_menu', 'wrenhollow_appointments_add_settings_page' );

/**
 * Prints the settings screen.
 */
function wrenhollow_appointments_render_settings_page() {
	$settings = wrenhollow_appointments_get_settings();
	$option   = WRENHOLLOW_APPOINTMENTS_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Appointment settings', 'wrenhollow-appointments' ); ?></h1>
		<?php settings_errors(); ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'wrenhollow_appointments' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="wrenhollow-email"><?php esc_html_e( 'Send notifications to', 'wrenhollow-appointments' ); ?></label></th>
					<td>
						<input class="regular-text" type="email" id="wrenhollow-email" name="<?php echo esc_attr( $option ); ?>[email]" value="<?php echo esc_attr( $settings['email'] ); ?>" aria-describedby="wrenhollow-email-help" required>
						<p class="description" id="wrenhollow-email-help"><?php esc_html_e( 'The email only says that a new request has arrived. Names and phone numbers stay on this website.', 'wrenhollow-appointments' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Days offered in the form', 'wrenhollow-appointments' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Days offered in the form', 'wrenhollow-appointments' ); ?></legend>
							<?php foreach ( wrenhollow_appointments_get_week_days() as $day => $label ) : ?>
								<label><input type="checkbox" name="<?php echo esc_attr( $option ); ?>[days][]" value="<?php echo esc_attr( $day ); ?>" <?php checked( in_array( $day, $settings['days'], true ) ); ?>> <?php echo esc_html( $label ); ?></label><br>
							<?php endforeach; ?>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'When the plugin is deleted', 'wrenhollow-appointments' ); ?></th>
					<td>
						<label><input type="checkbox" name="<?php echo esc_attr( $option ); ?>[delete_on_uninstall]" value="1" <?php checked( $settings['delete_on_uninstall'] ); ?>> <?php esc_html_e( 'Also delete all requests and settings. This cannot be undone.', 'wrenhollow-appointments' ); ?></label>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
