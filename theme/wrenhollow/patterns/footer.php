<?php
/**
 * Title: Footer
 * Slug: wrenhollow/footer
 * Description: Contact details, hours, page links and the concept note.
 * Inserter: no
 */

$wrenhollow_home    = home_url( '/' );
$wrenhollow_privacy = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy/' );
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"wh-footer","backgroundColor":"ink","textColor":"paper","layout":{"type":"constrained","contentSize":"76rem"}} -->
<div class="wp-block-group alignfull wh-footer has-paper-color has-ink-background-color has-text-color has-background"><!-- wp:group {"className":"wh-footer__row","layout":{"type":"default"}} -->
<div class="wp-block-group wh-footer__row"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"isLink":false} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"address"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'address' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":2,"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Contact', 'wrenhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"phone_link"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"email_link"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'email_link' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":2,"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Opening hours', 'wrenhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wrenhollow/clinic-details","args":{"key":"hours"}}}}} -->
<p><?php echo wp_kses_post( wrenhollow_get_clinic_value( 'hours' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":2,"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'On this site', 'wrenhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"wh-footer__links"} -->
<ul class="wp-block-list wh-footer__links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wrenhollow_home . '#services' ); ?>"><?php esc_html_e( 'Services', 'wrenhollow' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wrenhollow_home . '#prices' ); ?>"><?php esc_html_e( 'Prices', 'wrenhollow' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wrenhollow_home . '#appointment' ); ?>"><?php esc_html_e( 'Request an appointment', 'wrenhollow' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wrenhollow_privacy ); ?>"><?php esc_html_e( 'Privacy', 'wrenhollow' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"wh-footer__note","fontSize":"small"} -->
<p class="wh-footer__note has-small-font-size"><?php esc_html_e( 'Concept project by TabaTab. The clinic, the people and the prices are invented.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
