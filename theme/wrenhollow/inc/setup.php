<?php
/**
 * Theme supports, the pattern category and the button style.
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function wrenhollow_setup() {
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );

	// The editor loads the same files as the public page, so both look alike.
	add_editor_style( array( 'assets/css/base.css', 'assets/css/sections.css' ) );

	// Page excerpts are used as the meta description.
	add_post_type_support( 'page', 'excerpt' );

	// Only our own patterns are offered, so the design stays consistent.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'wrenhollow_setup' );

/**
 * Registers the pattern category and block styles.
 */
function wrenhollow_register_editor_options() {
	register_block_pattern_category(
		'wrenhollow',
		array( 'label' => __( 'Dental clinic sections', 'wrenhollow' ) )
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'wrenhollow-text-link',
			'label' => __( 'Text link', 'wrenhollow' ),
		)
	);
}
add_action( 'init', 'wrenhollow_register_editor_options' );

/**
 * Shows a phone fallback where the appointment form would be if the plugin is switched off.
 *
 * WordPress prints nothing for a block it does not know, which would leave an empty space.
 *
 * @param string $content Rendered block.
 * @return string
 */
function wrenhollow_appointment_form_fallback( $content ) {
	if ( WP_Block_Type_Registry::get_instance()->is_registered( 'wrenhollow/appointment-form' ) ) {
		return $content;
	}

	return sprintf(
		'<div class="wh-form-fallback"><p>%s</p><p><a href="%s">%s</a></p></div>',
		esc_html__( 'Online requests are paused at the moment. Please call us and we will find a time together.', 'wrenhollow' ),
		esc_url( wrenhollow_get_clinic_value( 'phone_url' ), array( 'tel' ) ),
		esc_html( wrenhollow_get_clinic_value( 'phone' ) )
	);
}
add_filter( 'render_block_wrenhollow/appointment-form', 'wrenhollow_appointment_form_fallback' );
