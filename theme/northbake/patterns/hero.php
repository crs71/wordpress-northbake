<?php
/**
 * Title: Hero
 * Slug: northbake/hero
 * Categories: northbake, banner
 * Description: Prima secțiune a paginii principale: promisiunea brutăriei, două butoane și ilustrația.
 */
$img = esc_url( get_theme_file_uri( 'assets/img/hero.svg' ) );
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0"}}},"backgroundColor":"oat","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-oat-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:paragraph {"className":"nb-eyebrow","textColor":"lingon","fontSize":"small"} -->
<p class="nb-eyebrow has-lingon-color has-text-color has-small-font-size">Nordic bakery &amp; coffee</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Rye, cardamom and <em>slow</em> mornings.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Sourdough that rests for two days, cardamom buns twisted by hand and coffee roasted down the street. Order ahead for pickup, or join a Saturday baking workshop.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/menu/">Order for pickup</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"var:preset|color|fjord"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-color wp-element-button" href="/#workshops" style="color:var(--wp--preset--color--fjord)">Book a workshop</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"textColor":"rye","fontSize":"small"} -->
<p class="has-rye-color has-text-color has-small-font-size">★ Fresh at 7:00 · Pickup in 15 minutes · Flour milled an hour away</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-art"} -->
<figure class="wp-block-image size-full nb-art"><img src="<?php echo $img; ?>" alt="Illustration: a rye loaf, a cardamom bun and a cup of coffee on a wooden board, with a window and a pine tree behind"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
