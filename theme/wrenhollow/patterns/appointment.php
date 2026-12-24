<?php
/**
 * Title: Appointment request
 * Slug: wrenhollow/appointment
 * Categories: wrenhollow
 * Description: The appointment form with phone, opening hours and address beside it.
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Appointment request"},"align":"full","className":"wh-appointment","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"clay","layout":{"type":"constrained","contentSize":"76rem"}} -->
<section id="appointment" class="wp-block-group alignfull wh-appointment has-clay-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"className":"wh-appointment__row","layout":{"type":"default"}} -->
<div class="wp-block-group wh-appointment__row"><!-- wp:group {"className":"wh-appointment__details","layout":{"type":"default"}} -->
<div class="wp-block-group wh-appointment__details"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Request an appointment', 'wrenhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Tell us when suits you. We call you back the next working day to agree on a time.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Rather talk to someone?', 'wrenhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"phone_link"}}}},"className":"wh-phone"} -->
<p class="wh-phone"><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Opening hours', 'wrenhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"hours"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Where to find us', 'wrenhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"address"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'address' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"wh-appointment__form","backgroundColor":"paper","layout":{"type":"default"}} -->
<div class="wp-block-group wh-appointment__form has-paper-background-color has-background"><!-- wp:wrenhollow/appointment-form {"lock":{"move":false,"remove":true}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
