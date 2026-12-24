<?php
/**
 * Creates the demo content: site name, home page, privacy page and settings.
 *
 * Runs inside WordPress with the Wrenhollow theme active. It is safe to run again:
 * pages that already exist are left alone, so edits are never overwritten.
 *
 * Local site:   npm run reset
 * Other sites:  wp eval-file content/import.php   (as an administrator, with WP-CLI)
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Creates a page unless one with this address exists.
 *
 * @param string $slug    Address.
 * @param string $title   Title.
 * @param string $content Block markup.
 * @param string $excerpt Meta description.
 * @return int Page ID.
 */
function wrenhollow_demo_create_page( $slug, $title, $content, $excerpt ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return $page->ID;
	}

	return wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
				'post_excerpt' => $excerpt,
			)
		)
	);
}

/**
 * Joins the section patterns into one page, so that every section is normal, editable content.
 *
 * @return string
 */
function wrenhollow_demo_get_landing_page() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$sections = array( 'hero', 'practical-facts', 'services', 'nervous-patients', 'prices', 'team', 'questions', 'appointment' );
	$content  = array();

	foreach ( $sections as $section ) {
		$content[] = trim( $registry->get_registered( "wrenhollow/{$section}" )['content'] );
	}

	return implode( "\n\n", $content );
}

if ( ! get_option( 'wrenhollow_demo_imported' ) ) {
	// The import adds trusted markup from our own files. Without a signed-in user WordPress would strip parts of it.
	kses_remove_filters();

	update_option( 'blogname', 'Wrenhollow Dental Studio' );
	update_option( 'blogdescription', 'Calm dental care in San Diego' );
	update_option( 'timezone_string', 'America/Los_Angeles' );
	update_option( 'date_format', 'F j, Y' );
	update_option( 'default_comment_status', 'closed' );

	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page', 'privacy-policy' => 'page' ) as $wrenhollow_slug => $wrenhollow_type ) {
		$wrenhollow_default = get_page_by_path( $wrenhollow_slug, OBJECT, $wrenhollow_type );
		if ( $wrenhollow_default && $wrenhollow_default->post_date === $wrenhollow_default->post_modified ) {
			wp_delete_post( $wrenhollow_default->ID, true );
		}
	}

	$wrenhollow_home = wrenhollow_demo_create_page(
		'home',
		'Home',
		wrenhollow_demo_get_landing_page(),
		'A small family dental practice in San Diego for people who feel nervous. Clear prices, agreed stop signals and time for your questions.'
	);

	$wrenhollow_privacy = wrenhollow_demo_create_page(
		'privacy',
		'Privacy',
		file_get_contents( __DIR__ . '/privacy.html' ), // phpcs:ignore WordPress.WP.AlternativeFunctions -- Local file.
		'What happens to the details you send with the appointment form.'
	);

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $wrenhollow_home );
	update_option( 'wp_page_for_privacy_policy', $wrenhollow_privacy );

	// Readable addresses such as /privacy/.
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules();

	update_option( 'wrenhollow_demo_imported', '1', false );
}
