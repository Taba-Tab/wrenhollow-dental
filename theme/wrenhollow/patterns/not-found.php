<?php
/**
 * Title: Page not found
 * Slug: wrenhollow/not-found
 * Inserter: no
 */

?>
<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'This page is not here', 'wrenhollow' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The address may be old or mistyped. The home page has our services, prices and the appointment form.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'wrenhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
