<?php
/**
 * Title: Our story
 * Slug: northbake/story
 * Categories: northbake, about
 * Description: Povestea brutăriei, cu trei cifre și o ilustrație.
 */
$img = esc_url( get_theme_file_uri( 'assets/img/loaf.svg' ) );
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-art"} -->
<figure class="wp-block-image size-full nb-art"><img src="<?php echo $img; ?>" alt="Illustration of a rye sourdough loaf"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"nb-eyebrow","textColor":"lingon","fontSize":"small"} -->
<p class="nb-eyebrow has-lingon-color has-text-color has-small-font-size">Our story</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Baked like they do it up north</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Northbake started with one question: why is good rye bread so hard to find? We ferment every loaf for two days, roll every bun by hand and bake in small batches, so the counter is full at seven and empty by closing time.</p>
<!-- /wp:paragraph -->
<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"textColor":"lingon","fontFamily":"display","fontSize":"x-large"} -->
<p class="has-lingon-color has-text-color has-display-font-family has-x-large-font-size">48 h</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">of fermentation for every rye loaf</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"textColor":"lingon","fontFamily":"display","fontSize":"x-large"} -->
<p class="has-lingon-color has-text-color has-display-font-family has-x-large-font-size">7:00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">first buns on the counter</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"textColor":"lingon","fontFamily":"display","fontSize":"x-large"} -->
<p class="has-lingon-color has-text-color has-display-font-family has-x-large-font-size">0</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">shortcuts, additives or frozen dough</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"textColor":"moss","fontSize":"small"} -->
<p class="has-moss-color has-text-color has-small-font-size">The bakery, its people and its story are invented for this concept project.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
