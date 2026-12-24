<?php
/**
 * Title: Header
 * Slug: wrenhollow/header
 * Description: Clinic name, menu, phone number and appointment button.
 * Inserter: no
 */

$wrenhollow_home = home_url( '/' );
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"wh-header","backgroundColor":"paper","layout":{"type":"constrained","contentSize":"76rem"}} -->
<div class="wp-block-group alignfull wh-header has-paper-background-color has-background"><!-- wp:group {"className":"wh-header__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group wh-header__row"><!-- wp:group {"className":"wh-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group wh-brand"><!-- wp:image {"width":"40px","height":"40px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mark.svg' ) ); ?>" alt="" style="width:40px;height:40px"/></figure>
<!-- /wp:image -->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","className":"wh-nav","overlayBackgroundColor":"ink","overlayTextColor":"paper","fontSize":"small","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'wrenhollow' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Services', 'wrenhollow' ); ?>","url":"<?php echo esc_url( $wrenhollow_home . '#services' ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Nervous patients', 'wrenhollow' ); ?>","url":"<?php echo esc_url( $wrenhollow_home . '#nervous-patients' ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Prices', 'wrenhollow' ); ?>","url":"<?php echo esc_url( $wrenhollow_home . '#prices' ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Team', 'wrenhollow' ); ?>","url":"<?php echo esc_url( $wrenhollow_home . '#team' ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Questions', 'wrenhollow' ); ?>","url":"<?php echo esc_url( $wrenhollow_home . '#questions' ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons {"className":"wh-header__actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-buttons wh-header__actions"><!-- wp:button {"metadata":{"bindings":{"text":{"source":"wrenhollow/clinic-details","args":{"key":"phone"}},"url":{"source":"wrenhollow/clinic-details","args":{"key":"phone_url"}}}},"className":"is-style-wrenhollow-text-link wh-call"} -->
<div class="wp-block-button is-style-wrenhollow-text-link wh-call"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_attr( wrenhollow_get_clinic_value( 'phone_url' ) ); ?>"><?php echo esc_html( wrenhollow_get_clinic()['phone'] ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"wh-header__cta"} -->
<div class="wp-block-button wh-header__cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $wrenhollow_home . '#appointment' ); ?>"><?php esc_html_e( 'Request an appointment', 'wrenhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
