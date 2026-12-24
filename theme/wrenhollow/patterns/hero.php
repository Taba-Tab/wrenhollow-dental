<?php
/**
 * Title: Hero
 * Slug: wrenhollow/hero
 * Categories: wrenhollow
 * Description: First screen: one reassuring headline, the appointment button and an illustration.
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Hero"},"align":"full","className":"wh-hero","backgroundColor":"clay","layout":{"type":"constrained","contentSize":"76rem"}} -->
<section class="wp-block-group alignfull wh-hero has-clay-background-color has-background"><!-- wp:columns {"verticalAlignment":"bottom","className":"wh-hero__columns","templateLock":"all"} -->
<div class="wp-block-columns are-vertically-aligned-bottom wh-hero__columns"><!-- wp:column {"verticalAlignment":"bottom","className":"wh-hero__text","templateLock":false} -->
<div class="wp-block-column is-vertically-aligned-bottom wh-hero__text"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Nervous about the dentist?', 'wrenhollow' ); ?><br><?php esc_html_e( 'You set the pace.', 'wrenhollow' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We explain every step before we start, stop the moment you ask, and tell you the price before any treatment begins.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#appointment"><?php esc_html_e( 'Request an appointment', 'wrenhollow' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-wrenhollow-text-link"} -->
<div class="wp-block-button is-style-wrenhollow-text-link"><a class="wp-block-button__link wp-element-button" href="#prices"><?php esc_html_e( 'See prices', 'wrenhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","className":"wh-hero__image","templateLock":false} -->
<div class="wp-block-column is-vertically-aligned-bottom wh-hero__image"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-window-chair.svg' ) ); ?>" alt="<?php esc_attr_e( 'A soft green armchair beside a tall window, with morning light on the wall', 'wrenhollow' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
