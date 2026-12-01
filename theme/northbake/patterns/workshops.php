<?php
/**
 * Title: Workshops
 * Slug: northbake/workshops
 * Categories: northbake, call-to-action
 * Description: Secțiunea atelierelor de copt (în etapa 3 lista vine dintr-un custom post type).
 */
$img = esc_url( get_theme_file_uri( 'assets/img/workshop.svg' ) );
?>
<!-- wp:group {"anchor":"workshops","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"heading":{"color":{"text":"var:preset|color|cream"}},"link":{"color":{"text":"var:preset|color|oat"}}}},"backgroundColor":"fjord","textColor":"oat","layout":{"type":"constrained"}} -->
<div id="workshops" class="wp-block-group has-oat-color has-fjord-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"nb-eyebrow","textColor":"crust","fontSize":"small"} -->
<p class="nb-eyebrow has-crust-color has-text-color has-small-font-size">Saturday workshops</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Bake with us on Saturday mornings</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Small groups of eight, flour on your sleeves and a box of your own buns to take home. No experience needed, aprons provided.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Cardamom buns</strong> · 3 hours · €45</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Rye sourdough from scratch</strong> · 4 hours · €55</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Cinnamon roll morning for kids</strong> · 2 hours · €25</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"cream","textColor":"fjord"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-fjord-color has-cream-background-color has-text-color has-background wp-element-button" href="/visit/">Ask about a workshop</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-art"} -->
<figure class="wp-block-image size-full nb-art"><img src="<?php echo $img; ?>" alt="Illustration of a workshop table with dough, a rolling pin and flour"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
