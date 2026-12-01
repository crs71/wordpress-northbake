<?php
/**
 * Title: Today's bakes
 * Slug: northbake/todays-bakes
 * Categories: northbake, featured
 * Description: Patru produse ale zilei, în carduri cu ilustrație, descriere și preț.
 */
$items = array(
	array( 'bun.svg', 'Cinnamon bun', 'Swedish kanelbulle, rolled with brown butter.', '€3.20' ),
	array( 'knot.svg', 'Cardamom knot', 'Twisted by hand, freshly ground cardamom.', '€3.40' ),
	array( 'loaf.svg', 'Rye sourdough', '800 g, two-day ferment, seeds on top.', '€6.90' ),
	array( 'cup.svg', 'Filter coffee', 'Light roast from the roastery next door.', '€2.80' ),
);
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"nb-eyebrow","textColor":"lingon","fontSize":"small"} -->
<p class="nb-eyebrow has-lingon-color has-text-color has-small-font-size">Today at the counter</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Out of the oven this morning</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><a href="/menu/">See the full menu →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $items as $it ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"nb-card","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"},"blockGap":"0.6rem"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group nb-card has-white-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $it[0] ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><?php echo esc_html( $it[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><?php echo esc_html( $it[2] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"typography":{"fontSize":"1.3rem"}},"textColor":"lingon","fontFamily":"display"} -->
<p class="has-lingon-color has-text-color has-display-font-family" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);font-size:1.3rem"><?php echo esc_html( $it[3] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"align":"center","textColor":"moss","fontSize":"small"} -->
<p class="has-text-align-center has-moss-color has-text-color has-small-font-size">Sample menu and prices for a concept project.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
