<?php
/**
 * Styles, scripts and font preloading.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the public styles.
 *
 * The "path" data lets WordPress print small files inline, which saves requests.
 */
function wrenhollow_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'wrenhollow-base', get_theme_file_uri( 'assets/css/base.css' ), array(), $version );
	wp_style_add_data( 'wrenhollow-base', 'path', get_theme_file_path( 'assets/css/base.css' ) );

	// The section styles are only needed on pages that use one of our sections.
	if ( is_singular() && str_contains( get_post()->post_content, 'wh-' ) ) {
		wp_enqueue_style( 'wrenhollow-sections', get_theme_file_uri( 'assets/css/sections.css' ), array( 'wrenhollow-base' ), $version );
		wp_style_add_data( 'wrenhollow-sections', 'path', get_theme_file_path( 'assets/css/sections.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'wrenhollow_enqueue_styles' );

// The site uses no emoji, so visitors do not need the script that replaces them with images.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );

/**
 * Preloads the two fonts that the first screen needs.
 */
function wrenhollow_preload_fonts() {
	foreach ( array( 'literata-variable', 'atkinson-hyperlegible-next-variable' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( "assets/fonts/{$font}.woff2" ) )
		);
	}
}
add_action( 'wp_head', 'wrenhollow_preload_fonts', 1 );

/**
 * Loads the hero drawing first and the other drawings when they are about to be seen.
 *
 * WordPress does this for uploaded photos, but not for SVG files, because it cannot read their size.
 *
 * @param string $image Image tag in the content.
 * @return string
 */
function wrenhollow_set_image_priority( $image ) {
	if ( ! str_contains( $image, '/themes/wrenhollow/assets/images/' ) || preg_match( '/ (loading|fetchpriority)=|mark\.svg/', $image ) ) {
		return $image;
	}

	$attribute = str_contains( $image, 'hero-' ) ? 'fetchpriority="high"' : 'loading="lazy"';

	return str_replace( '<img ', "<img {$attribute} ", $image );
}
add_filter( 'wp_content_img_tag', 'wrenhollow_set_image_priority' );

/**
 * Loads the small script that shows clinic details inside the editor.
 */
function wrenhollow_enqueue_editor_script() {
	wp_enqueue_script(
		'wrenhollow-clinic-details',
		get_theme_file_uri( 'assets/js/clinic-details-editor.js' ),
		array( 'wp-blocks' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_add_inline_script(
		'wrenhollow-clinic-details',
		'window.wrenhollowClinicDetails = ' . wp_json_encode( wrenhollow_get_clinic_values(), JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'wrenhollow_enqueue_editor_script' );
