<?php
/**
 * Conținutul demo al site-ului Northbake, creat la fiecare pornire de blueprint.json.
 *
 * Playground pornește de fiecare dată de la un WordPress gol, așa că paginile, articolele și
 * setările stau aici, în cod: site-ul arată identic la fiecare pornire și pe orice calculator.
 *
 * @package Northbake
 */

require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// Conținutul e creat ca administratorul site-ului. Fără un utilizator, WordPress filtrează HTML-ul
// „nesigur” (de ex. <form> și <input> din formularul demo), exact cum ar face pentru un autor obișnuit.
wp_set_current_user( 1 );

/* ---------- curățenie: conținutul de exemplu al WordPress ---------- */
foreach ( array( 'hello-world', 'sample-page', 'privacy-policy' ) as $slug ) {
	$old = get_page_by_path( $slug, OBJECT, array( 'post', 'page' ) );
	if ( $old ) {
		wp_delete_post( $old->ID, true );
	}
}

/**
 * Adaugă o imagine din setup/media în biblioteca media și întoarce ID-ul ei.
 * O imagine folosită de mai multe ori (de ex. și la un articol, și la un produs) e importată o singură dată.
 */
function nb_media( $file, $title ) {
	static $done = array();
	if ( isset( $done[ $file ] ) ) {
		return $done[ $file ];
	}
	$src     = __DIR__ . '/media/' . $file;
	$uploads = wp_upload_dir();
	$dest    = trailingslashit( $uploads['path'] ) . $file;
	copy( $src, $dest );
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$dest
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	$done[ $file ] = $id;
	return $id;
}

/** Creează o pagină sau un articol și întoarce ID-ul. */
function nb_post( $type, $slug, $title, $content, $extra = array() ) {
	return wp_insert_post(
		array_merge(
			array(
				'post_type'    => $type,
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
				'post_status'  => 'publish',
			),
			$extra
		)
	);
}

/* ---------- paginile ---------- */
$home = nb_post( 'page', 'home', 'Home', '<!-- wp:paragraph --><p>The home page layout comes from the theme (templates/front-page.html).</p><!-- /wp:paragraph -->' );

nb_post(
	'page',
	'about',
	'About Northbake',
	'<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">A small bakery with a Nordic accent: rye that ferments for two days, buns with cardamom ground every morning, and a counter that is empty by closing time.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">What we believe</h2><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><strong>Slow dough.</strong> Time does what additives pretend to do.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Small batches.</strong> We would rather sell out than throw away.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Local flour.</strong> Milled an hour away, delivered on Mondays.</li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:paragraph {"textColor":"moss","fontSize":"small"} --><p class="has-moss-color has-text-color has-small-font-size">Northbake, its people and its story are invented for this concept project by Cristian Costea.</p><!-- /wp:paragraph -->'
);

/*
 * Meniul: cu WooCommerce, pagina /menu/ e chiar magazinul (vezi shop.php).
 * Pagina statică de mai jos, cu rânduri „produs ····· preț”, rămâne doar ca rezervă,
 * dacă WooCommerce n-a putut fi instalat (de ex. pornire fără internet).
 */
if ( ! class_exists( 'WooCommerce' ) ) :
$menu = array(
	'Buns & pastries' => array( array( 'Cinnamon bun', '€3.20' ), array( 'Cardamom knot', '€3.40' ), array( 'Blueberry custard bun', '€3.80' ), array( 'Almond croissant', '€3.60' ) ),
	'Bread'           => array( array( 'Rye sourdough, 800 g', '€6.90' ), array( 'Seeded spelt, 700 g', '€6.40' ), array( 'Crispbread, 10 pieces', '€4.50' ) ),
	'Coffee & more'   => array( array( 'Filter coffee', '€2.80' ), array( 'Flat white', '€3.60' ), array( 'Lingonberry lemonade', '€3.20' ) ),
);
$menu_html = '<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">Everything is baked here in the morning.</p><!-- /wp:paragraph -->';
foreach ( $menu as $section => $rows ) {
	$menu_html .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $section ) . '</h2><!-- /wp:heading -->';
	foreach ( $rows as $r ) {
		$menu_html .= '<!-- wp:paragraph {"className":"nb-menu-row"} --><p class="nb-menu-row"><span>' . esc_html( $r[0] ) . '</span><span class="nb-dots" aria-hidden="true"></span><span class="nb-price">' . esc_html( $r[1] ) . '</span></p><!-- /wp:paragraph -->';
	}
}
$menu_html .= '<!-- wp:paragraph {"textColor":"moss","fontSize":"small"} --><p class="has-moss-color has-text-color has-small-font-size">Sample menu and prices for a concept project.</p><!-- /wp:paragraph -->';
nb_post( 'page', 'menu', 'Menu', $menu_html );
endif;

$journal = nb_post( 'page', 'journal', 'Journal', '' );

nb_post(
	'page',
	'visit',
	'Visit us',
	'<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size">Hours</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Tue – Fri 7:00 – 18:00<br>Sat – Sun 8:00 – 15:00<br>Monday closed</p><!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size">Address</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>12 Example Lane, Old Town<br><em>Sample address for a concept project</em></p><!-- /wp:paragraph -->
</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size">Ask about a workshop or a large order</h2><!-- /wp:heading -->
<!-- wp:html --><form class="nb-form" action="#" onsubmit="return false"><p class="nb-demo-note">Demo form — submissions are disabled and nothing is sent.</p><label for="nb-name">Name</label><input id="nb-name" name="name" autocomplete="name"><label for="nb-email">Email</label><input id="nb-email" name="email" type="email" autocomplete="email"><label for="nb-msg">Message</label><textarea id="nb-msg" name="message" rows="4"></textarea><button class="wp-element-button" type="submit">Send (demo)</button></form><!-- /wp:html -->
</div><!-- /wp:column --></div><!-- /wp:columns -->'
);

/* ---------- articolele din Journal, cu imagine reprezentativă ---------- */
$posts = array(
	array( 'why-our-rye-takes-two-days', 'Why our rye takes two days', 'loaf.png', 'A rye sourdough loaf', '-6 days', 'Rye has almost no gluten, so it needs acidity and time instead of kneading. Here is what happens to the dough between Monday night and Wednesday morning.' ),
	array( 'the-perfect-cardamom-knot', 'Five steps to a proper cardamom knot', 'knot.png', 'A cardamom knot', '-3 days', 'Grind the cardamom fresh, keep the butter cold and twist with confidence. A short guide from our Saturday workshop.' ),
	array( 'coffee-from-next-door', 'Coffee from next door', 'cup.png', 'A cup of filter coffee', '-1 day', 'Our beans travel exactly forty metres. Meet the small roastery that picks a new filter coffee for us every week.' ),
);
foreach ( $posts as $p ) {
	$img = nb_media( $p[2], $p[3] );
	$id  = nb_post(
		'post',
		$p[0],
		$p[1],
		'<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">' . esc_html( $p[5] ) . '</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>This is sample content for a concept project, written to show how the Journal looks with real-length articles: a featured image, a lead paragraph and body text.</p><!-- /wp:paragraph -->
<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Good bread is mostly patience.</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->',
		array(
			'post_excerpt' => $p[5],
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( $p[4] ) ),
		)
	);
	set_post_thumbnail( $id, $img );
}

/* ---------- atelierele (tipul nb_workshop din pluginul Northbake Workshops) ---------- */
// Datele se calculează față de ziua de azi, ca lista să arate mereu ateliere „viitoare”.
// Al cincilea e în trecut: shortcode-ul trebuie să-l ascundă.
if ( post_type_exists( 'nb_workshop' ) ) {
	$sat       = strtotime( 'next saturday 10:00' );
	$workshop  = nb_media( 'workshop.png', 'A workshop table with dough, a rolling pin and flour' );
	$workshops = array(
		array( 'cardamom-buns', 'Cardamom buns from scratch', 0, 3, 45, 8, 6, 'Beginner', 'Grind the cardamom, laminate the dough, twist the knots and take a box of twelve home.' ),
		array( 'rye-sourdough', 'Rye sourdough, start to loaf', 1, 4, 55, 8, 8, 'All levels', 'Feed a starter, mix a rye dough and learn why it needs acidity instead of kneading. You leave with a jar of our starter.' ),
		array( 'kids-cinnamon-rolls', 'Cinnamon roll morning for kids', 2, 2, 25, 10, 3, 'Kids', 'Ages 7–12. Rolling, sprinkling and a lot of flour. Parents can stay for coffee.' ),
		array( 'nordic-christmas', 'Nordic Christmas baking', 3, 3.5, 50, 8, 2, 'All levels', 'Saffron buns, pepparkakor and a small gingerbread house. Seasonal, and it fills up fast.' ),
		array( 'crispbread-past', 'Crispbread and seeds', -2, 2, 35, 8, 5, 'Beginner', 'Thin, seedy and endlessly snackable. This date has passed, so it should not appear in the list.' ),
	);
	foreach ( $workshops as $w ) {
		$id = nb_post(
			'nb_workshop',
			$w[0],
			$w[1],
			// Descrierea scurtă ($w[8]) e rezumatul (post_excerpt); șablonul o afișează sub titlu.
			'<!-- wp:heading {"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size">What is included</h2><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>All ingredients, aprons and recipes to take home</li><!-- /wp:list-item --><!-- wp:list-item --><li>Coffee and a warm bun during the break</li><!-- /wp:list-item --><!-- wp:list-item --><li>A box of what you baked</li><!-- /wp:list-item --></ul><!-- /wp:list -->',
			array( 'post_excerpt' => $w[8] )
		);
		update_post_meta( $id, 'nb_date', gmdate( 'Y-m-d H:i', $sat + $w[2] * WEEK_IN_SECONDS ) );
		update_post_meta( $id, 'nb_duration', $w[3] );
		update_post_meta( $id, 'nb_price', $w[4] );
		update_post_meta( $id, 'nb_seats', $w[5] );
		update_post_meta( $id, 'nb_booked', $w[6] );
		update_post_meta( $id, 'nb_level', $w[7] );
		set_post_thumbnail( $id, $workshop );
	}
}

/* ---------- magazinul WooCommerce (setări, categorii, produse) ---------- */
require __DIR__ . '/shop.php';

/* ---------- SEO: favicon, Open Graph, descrieri (Yoast) ---------- */
require __DIR__ . '/seo.php';

/* ---------- setările de citire: prima pagină statică, Journal pentru articole ---------- */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $journal );
flush_rewrite_rules();
