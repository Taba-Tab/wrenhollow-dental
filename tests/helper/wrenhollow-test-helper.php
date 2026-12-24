<?php
/**
 * Plugin Name: Wrenhollow test helper
 * Description: Lets the automated tests look inside WordPress. Only mounted on throwaway test sites, never part of a release.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

// Playground fills PHP_SELF with the requested address. Apache and nginx use the script name,
// and WordPress needs that to answer unknown addresses with 404.
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];

// Every test pretends to be another visitor, so the rate limit of one test does not affect the others.
if ( isset( $_SERVER['HTTP_X_TEST_VISITOR'] ) ) {
	$_SERVER['REMOTE_ADDR'] = 'test-' . $_SERVER['HTTP_X_TEST_VISITOR'];
}

// Catch emails instead of sending them, so the tests can read them.
add_filter(
	'pre_wp_mail',
	static function ( $result, $mail ) {
		$sent   = get_option( 'wrenhollow_test_mails', array() );
		$sent[] = array(
			'to'      => $mail['to'],
			'subject' => $mail['subject'],
			'message' => $mail['message'],
		);
		update_option( 'wrenhollow_test_mails', $sent, false );
		return ! isset( $_SERVER['HTTP_X_TEST_MAIL_FAILS'] );
	},
	10,
	2
);

add_action(
	'init',
	static function () {
		global $wpdb;
		// phpcs:disable WordPress.Security, WordPress.DB, WordPress.PHP, WordPress.WP
		$command = $_GET['wrenhollow_test'] ?? '';
		if ( '' === $command ) {
			return;
		}

		// Tell the test runner to wait until the demo content is complete.
		if ( ! get_option( 'wrenhollow_demo_requests' ) ) {
			wp_send_json( array( 'ready' => false ), 503 );
		}

		if ( 'plugin' === $command ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
			$plugin = 'wrenhollow-appointments/wrenhollow-appointments.php';
			$_GET['value'] ? activate_plugin( $plugin ) : deactivate_plugins( $plugin );
		} elseif ( 'uninstall' === $command ) {
			// Runs uninstall.php the way WordPress does, without deleting the mounted source files.
			$settings                        = get_option( 'wrenhollow_appointments_settings', array() );
			$settings['delete_on_uninstall'] = (bool) $_GET['value'];
			update_option( 'wrenhollow_appointments_settings', $settings );
			define( 'WP_UNINSTALL_PLUGIN', 'wrenhollow-appointments/wrenhollow-appointments.php' );
			include WP_PLUGIN_DIR . '/wrenhollow-appointments/uninstall.php';
		}

		if ( 'editor-user' === $command && ! username_exists( 'test-editor' ) ) {
			wp_insert_user(
				array(
					'user_login' => 'test-editor',
					'user_pass'  => 'test-editor-pass',
					'user_email' => 'test-editor@example.com',
					'role'       => 'editor',
				)
			);
		}

		// With a name, only the requests of that visitor are counted.
		$name = wp_unslash( $_GET['name'] ?? '' );
		$ids  = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'wrenhollow_request' AND ( '' = %s OR post_title = %s ) ORDER BY ID DESC", $name, $name ) );
		$log  = WP_CONTENT_DIR . '/debug.log';
		wp_send_json(
			array(
				'count'    => count( $ids ),
				'latest'   => $ids ? array(
					'id'          => (int) $ids[0],
					'name'        => get_post( $ids[0] )->post_title,
					'post_status' => get_post_status( $ids[0] ),
					'meta'        => array_map( 'current', get_post_meta( $ids[0] ) ),
				) : null,
				'mails'    => get_option( 'wrenhollow_test_mails', array() ),
				'settings' => get_option( 'wrenhollow_appointments_settings' ),
				'can'      => get_role( 'administrator' )->has_cap( 'edit_wrenhollow_requests' ),
				'log'      => file_exists( $log ) ? file_get_contents( $log ) : '',
				'wp'       => get_bloginfo( 'version' ),
				'php'      => PHP_VERSION,
			)
		);
		// phpcs:enable
	},
	99
);
