<?php
/**
 * Plugin Name:       Wrenhollow Appointments
 * Description:       An appointment request form as a block, with private storage, a status for every request and an email notification. Concept project for a fictional clinic.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      8.2
 * Author:            TabaTab
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wrenhollow-appointments
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

define( 'WRENHOLLOW_APPOINTMENTS_VERSION', '1.0.0' );
define( 'WRENHOLLOW_APPOINTMENTS_DIR', plugin_dir_path( __FILE__ ) );

require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/capabilities.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/settings.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/fields.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/requests.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/rate-limit.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/notification.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/form-handler.php';
require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/block.php';

if ( is_admin() ) {
	require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/admin-list.php';
	require WRENHOLLOW_APPOINTMENTS_DIR . 'includes/admin-edit.php';
}

register_activation_hook( __FILE__, 'wrenhollow_appointments_add_capabilities' );
