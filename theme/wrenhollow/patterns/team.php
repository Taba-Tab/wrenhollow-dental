<?php
/**
 * Title: Team
 * Slug: wrenhollow/team
 * Categories: wrenhollow
 * Description: Three team members with an illustration, a role and one personal sentence.
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Team"},"align":"full","className":"wh-team","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"76rem"}} -->
<section id="team" class="wp-block-group alignfull wh-team" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The people you will meet', 'wrenhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"wh-people","layout":{"type":"default"}} -->
<div class="wp-block-group wh-people">
<!-- wp:group {"metadata":{"name":"Team member"},"className":"wh-person","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-maren.svg' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of Maren, with shoulder-length brown hair and a green tunic', 'wrenhollow' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"wh-person__text","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person__text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dr. Maren Ashby</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-soft","fontSize":"small"} -->
<p class="has-ink-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Dentist and founder', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'She would rather spend ten minutes talking than have you spend them worrying.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Team member"},"className":"wh-person","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-tomas.svg' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of Tomás, with short dark hair, a beard and glasses', 'wrenhollow' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"wh-person__text","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person__text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tomás Arroyo</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-soft","fontSize":"small"} -->
<p class="has-ink-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Dental hygienist', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'He shows you each tool and says what it does before it comes near you.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Team member"},"className":"wh-person","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-june.svg' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of June, with her hair in a bun and small dark earrings', 'wrenhollow' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"wh-person__text","layout":{"type":"default"}} -->
<div class="wp-block-group wh-person__text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">June Okafor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-soft","fontSize":"small"} -->
<p class="has-ink-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Front desk', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'She knows which chair gets the morning sun, and will gladly keep it for you.', 'wrenhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
