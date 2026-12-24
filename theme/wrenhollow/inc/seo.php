<?php
/**
 * Meta description, Open Graph tags, structured data and the browser tab icon.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the description of the current page: its excerpt, or the site tagline.
 *
 * @return string
 */
function wrenhollow_get_description() {
	$description = is_singular() && has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' );

	return wp_strip_all_tags( $description );
}

/**
 * Prints the meta description and the tags used when somebody shares the page.
 */
function wrenhollow_print_meta_tags() {
	$description = wrenhollow_get_description();
	$url         = is_singular() ? get_permalink() : home_url( '/' );
	$tags        = array(
		'og:type'         => 'website',
		'og:site_name'    => get_bloginfo( 'name' ),
		'og:title'        => wp_get_document_title(),
		'og:description'  => $description,
		'og:url'          => $url,
		'og:locale'       => get_locale(),
		'og:image'        => get_theme_file_uri( 'assets/images/share.png' ),
		'og:image:width'  => '1200',
		'og:image:height' => '630',
		'og:image:alt'    => __( 'An armchair beside a window with morning light', 'wrenhollow' ),
	);

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	foreach ( $tags as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'wrenhollow_print_meta_tags', 5 );

/**
 * Prints Dentist structured data on the front page. It contains no ratings or reviews.
 */
function wrenhollow_print_structured_data() {
	if ( ! is_front_page() ) {
		return;
	}

	$clinic = wrenhollow_get_clinic();
	$hours  = array();
	foreach ( $clinic['hours'] as $day => $times ) {
		if ( '' !== $times['opens'] ) {
			$hours[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'https://schema.org/' . ucfirst( $day ),
				'opens'     => $times['opens'],
				'closes'    => $times['closes'],
			);
		}
	}

	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Dentist',
		'name'                      => get_bloginfo( 'name' ),
		'description'               => wrenhollow_get_description(),
		'url'                       => home_url( '/' ),
		'image'                     => get_theme_file_uri( 'assets/images/share.png' ),
		'telephone'                 => str_replace( 'tel:', '', wrenhollow_get_clinic_value( 'phone_url' ) ),
		'email'                     => $clinic['email'],
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $clinic['street'],
			'addressLocality' => $clinic['city'],
			'addressRegion'   => $clinic['region'],
			'postalCode'      => $clinic['postal'],
			'addressCountry'  => 'US',
		),
		'openingHoursSpecification' => $hours,
	);

	wp_print_inline_script_tag(
		wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES ),
		array( 'type' => 'application/ld+json' )
	);
}
add_action( 'wp_head', 'wrenhollow_print_structured_data' );

/**
 * Uses the theme icon in the browser tab until the owner uploads a site icon.
 */
function wrenhollow_print_icon() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/images/mark.svg' ) ) );
	}
}
add_action( 'wp_head', 'wrenhollow_print_icon' );
