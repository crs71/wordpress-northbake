<?php
/**
 * Magazinul WooCommerce al brutăriei: setări, categorii și cele 6 produse.
 *
 * Fișierul e inclus din content.php, deci rulează la fiecare pornire, după ce blueprint.json
 * a instalat și activat WooCommerce. Tot ce ar face cineva de mână în WooCommerce → Settings
 * e scris aici, ca site-ul să arate la fel pe orice calculator.
 *
 * Magazinul e în MOD DEMO: comenzile se pot plasa ca test, dar nu se încasează nimic
 * și nu pleacă nicio comandă reală.
 *
 * @package Northbake
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	return; // fără WooCommerce (de ex. fără internet la pornire), site-ul merge mai departe fără magazin
}

/* ---------- 1. Setările magazinului (echivalentul WooCommerce → Settings) ---------- */
$options = array(
	// Moneda și formatul prețului: €3.20
	'woocommerce_currency'               => 'EUR',
	'woocommerce_currency_pos'           => 'left',
	'woocommerce_price_thousand_sep'     => ',',
	'woocommerce_price_decimal_sep'      => '.',
	'woocommerce_price_num_decimals'     => 2,
	'woocommerce_default_country'        => 'SE',
	'woocommerce_calc_taxes'             => 'no',
	// Brutăria nu livrează: comenzile se ridică din magazin. Fără livrare, checkout-ul nu mai
	// cere adresa de livrare.
	'woocommerce_ship_to_countries'      => 'disabled',
	// Câmpuri de checkout inutile pentru o comandă ridicată pe loc
	'woocommerce_checkout_company_field' => 'hidden',
	'woocommerce_checkout_address_2_field' => 'hidden',
	'woocommerce_checkout_phone_field'   => 'optional',
	'woocommerce_enable_guest_checkout'  => 'yes',
	'woocommerce_enable_checkout_login_reminder' => 'no',
	// Banda „demo store” pe care o afișează WooCommerce pe toate paginile
	'woocommerce_demo_store'             => 'yes',
	'woocommerce_demo_store_notice'      => 'Demo shop for a concept project: no payment is taken and no real order is made.',
	// Magazinul nou nu mai stă ascuns în modul „Coming soon”
	'woocommerce_coming_soon'            => 'no',
	'woocommerce_store_pages_only'       => 'no',
	// Fără asistentul de configurare, sugestii din marketplace sau trimitere de date
	'woocommerce_onboarding_profile'     => array( 'skipped' => true ),
	'woocommerce_task_list_hidden'       => 'yes',
	'woocommerce_show_marketplace_suggestions' => 'no',
	'woocommerce_allow_tracking'         => 'no',
	// Fără recenzii: un magazin demo nu are clienți reali, iar recenzii inventate n-ar fi corecte
	'woocommerce_enable_reviews'         => 'no',
	// Produsele apar în ordinea din meniu (menu_order), nu de la cel mai nou
	'woocommerce_default_catalog_orderby' => 'menu_order',
	// Imaginile produselor: 4:3, ca ilustrațiile
	'woocommerce_thumbnail_cropping'     => 'custom',
	'woocommerce_thumbnail_cropping_custom_width'  => 4,
	'woocommerce_thumbnail_cropping_custom_height' => 3,
);
foreach ( $options as $key => $value ) {
	update_option( $key, $value );
}

/*
 * Plata: folosim metoda „Cash on delivery” inclusă în WooCommerce, redenumită „Pay at pickup”.
 * Nu se încasează nimic online, deci e potrivită pentru un magazin demo. Fără o cheie de test
 * Stripe, e singura variantă care nu atinge un serviciu de plăți.
 */
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Pay at pickup (demo)',
		'description'        => 'Demo shop: nothing is charged and no real order is made. In a live shop you would pay at the counter.',
		'instructions'       => 'This was a demo order. Nothing was charged and nothing will be baked for you.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'yes', // produsele noastre sunt „virtuale” = fără livrare
	)
);

/* ---------- 2. Paginile WooCommerce: Shop, Cart, Checkout, My account ---------- */
// create_pages() creează doar paginile care lipsesc, deci e sigur s-o apelăm.
WC_Install::create_pages();

// Pagina „Shop” devine „Menu”, la adresa /menu/: meniul brutăriei e chiar magazinul.
$shop_id = wc_get_page_id( 'shop' );
if ( $shop_id > 0 ) {
	wp_update_post(
		array(
			'ID'         => $shop_id,
			'post_title' => 'Menu',
			'post_name'  => 'menu',
		)
	);
}

/* ---------- 3. Categoriile ---------- */
/** Creează o categorie de produse (sau o refolosește) și întoarce ID-ul ei. */
function nb_product_cat( $name, $slug, $description ) {
	$term = term_exists( $slug, 'product_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'description' => $description ) );
	}
	return (int) $term['term_id'];
}
$buns  = nb_product_cat( 'Buns & pastries', 'buns', 'Rolled, twisted and filled every morning.' );
$bread = nb_product_cat( 'Bread', 'bread', 'Slow sourdough and seeded loaves, baked before sunrise.' );

/* ---------- 4. Produsele ---------- */
// slug, nume, preț, preț redus (sau ''), categorie, imagine, alt, descriere scurtă, descriere
$products = array(
	array( 'cinnamon-bun', 'Cinnamon bun', '3.20', '', $buns, 'bun.png', 'A cinnamon bun', 'Swedish kanelbulle, rolled with brown butter and pearl sugar.', 'Our bestseller since day one. The dough rests overnight, the filling is brown butter, cinnamon and a pinch of salt, and the top gets pearl sugar instead of icing.' ),
	array( 'cardamom-knot', 'Cardamom knot', '3.40', '', $buns, 'knot.png', 'A cardamom knot', 'Twisted by hand, with cardamom ground fresh every morning.', 'Cardamom loses its perfume within hours of grinding, so we grind it at 5:30 and twist every knot by hand. Lightly sweet, very fragrant.' ),
	array( 'blueberry-custard-bun', 'Blueberry custard bun', '3.80', '', $buns, 'custard.png', 'A blueberry custard bun', 'Vanilla custard and wild blueberries on a soft bun.', 'A soft bun with a well of vanilla custard and wild blueberries. Best eaten the same day, preferably still a little warm.' ),
	array( 'rye-sourdough', 'Rye sourdough, 800 g', '6.90', '', $bread, 'loaf.png', 'A rye sourdough loaf', 'Two-day ferment, dense crumb, seeds on top.', 'Rye has almost no gluten, so it relies on acidity and time instead of kneading. Slice thin, keep it wrapped in linen, and it stays good for a week.' ),
	array( 'seeded-spelt', 'Seeded spelt, 700 g', '6.40', '', $bread, 'spelt.png', 'A seeded spelt loaf', 'Spelt flour, sunflower and pumpkin seeds, baked in a tin.', 'A gentle, nutty loaf for sandwiches and toast. Baked in a tin, so it slices neatly to the last piece.' ),
	array( 'crispbread', 'Crispbread, 10 pieces', '4.50', '3.90', $bread, 'crisp.png', 'Round rye crispbreads', 'Thin rye rounds with a hole in the middle, the Nordic way.', 'Rolled thin, docked, and dried slowly in the oven. Traditionally hung on a pole through the hole; we just put them in a paper bag.' ),
);

foreach ( $products as $i => $p ) {
	if ( get_page_by_path( $p[0], OBJECT, 'product' ) ) {
		continue; // produsul există deja
	}
	// WC_Product_Simple e modul „oficial” de a crea un produs: WooCommerce completează singur
	// toate câmpurile interne (prețul afișat, stocul, căutarea etc.).
	$product = new WC_Product_Simple();
	$product->set_name( $p[1] );
	$product->set_slug( $p[0] );
	$product->set_status( 'publish' );
	$product->set_regular_price( $p[2] );
	if ( '' !== $p[3] ) {
		$product->set_sale_price( $p[3] );
	}
	$product->set_category_ids( array( $p[4] ) );
	$product->set_short_description( $p[7] );
	$product->set_description( $p[8] );
	$product->set_virtual( true ); // ridicare din magazin, fără livrare
	$product->set_menu_order( $i );
	$product->set_image_id( nb_media( $p[5], $p[6] ) );
	$product->save();
}
