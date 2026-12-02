<?php
/**
 * SEO: favicon, imaginea de distribuire (Open Graph) și descrierile paginilor, prin Yoast SEO.
 *
 * Inclus la sfârșitul content.php, după ce paginile, produsele și atelierele există.
 * Fără Yoast, setează doar favicon-ul; titlurile rămân cele implicite ale WordPress.
 *
 * @package Northbake
 */

/*
 * Favicon-ul și imaginea de distribuire rămân PNG: tema transformă imaginile în WebP
 * (functions.php), dar unele rețele (de ex. LinkedIn) nu afișează WebP ca imagine de distribuire.
 * Scoatem filtrul doar cât importăm aceste două imagini.
 */
remove_filter( 'image_editor_output_format', 'northbake_webp_sizes' );

/* ---------- 1. Favicon-ul („Site Icon” din Settings → General) ---------- */
// WordPress generează singur variantele 32×32, 180×180 (Apple) și 192×192 (Android) din imaginea de 512×512.
update_option( 'site_icon', nb_media( 'icon.png', 'Northbake Bakery icon' ) );
$og_id = nb_media( 'og.png', 'Northbake Bakery: a rye loaf, a cinnamon bun and coffee on a board' );

if ( function_exists( 'northbake_webp_sizes' ) ) {
	add_filter( 'image_editor_output_format', 'northbake_webp_sizes' );
}

if ( ! defined( 'WPSEO_VERSION' ) ) {
	return;
}

/* ---------- 2. Setările generale Yoast ---------- */

// Fără asistentul de configurare care pornește după instalare
$wpseo = get_option( 'wpseo', array() );
$wpseo['should_redirect_after_install_free'] = false;
$wpseo['show_new_content_type_notification'] = false;
update_option( 'wpseo', $wpseo );

// Cine e „autorul” site-ului pentru Google (schema.org) și cum se scrie un titlu
$titles = get_option( 'wpseo_titles', array() );
$titles = array_merge(
	$titles,
	array(
		'website_name'      => 'Northbake Bakery',
		'company_or_person' => 'company',
		'company_name'      => 'Northbake Bakery (concept)',
		'separator'         => 'sc-ndash',
		// Descrierea unui articol, produs sau atelier = rezumatul lui. %%excerpt%% e o variabilă Yoast.
		'metadesc-post'        => '%%excerpt%%',
		'metadesc-product'     => '%%excerpt%%',
		'metadesc-nb_workshop' => '%%excerpt%%',
		// Pagina /workshops/ (arhiva tipului de conținut) nu e o pagină obișnuită, deci are setarea ei
		'title-ptarchive-nb_workshop'    => 'Saturday baking workshops %%sep%% %%sitename%%',
		'metadesc-ptarchive-nb_workshop' => 'Small-group Saturday baking workshops: cardamom buns, rye sourdough, kids’ cinnamon rolls. Upcoming dates and seats left.',
		// Etichetele de produse nu sunt folosite: paginile lor (goale) nu se indexează
		'noindex-tax-product_tag' => true,
	)
);
update_option( 'wpseo_titles', $titles );

// Imaginea afișată când cineva distribuie un link (Facebook, LinkedIn, Slack, WhatsApp)
$social = get_option( 'wpseo_social', array() );
$social['opengraph']           = true;
$social['og_default_image']    = wp_get_attachment_url( $og_id );
$social['og_default_image_id'] = $og_id;
$social['og_frontpage_image']    = wp_get_attachment_url( $og_id );
$social['og_frontpage_image_id'] = $og_id;
update_option( 'wpseo_social', $social );

/* ---------- 3. Descrierile paginilor (meta description) ---------- */
// Yoast le ține ca „post meta”, cu cheia _yoast_wpseo_metadesc. Max ~155 de caractere, ca să nu fie tăiate în Google.
$descriptions = array(
	'home'    => 'Northbake is a small Nordic-style bakery: two-day rye sourdough, hand-twisted cardamom buns and coffee from the roastery next door. Order ahead for pickup.',
	'about'   => 'Slow dough, small batches and local flour. The story and beliefs behind Northbake, a concept Nordic bakery.',
	'journal' => 'Notes from the bakery: why rye takes two days, how to twist a cardamom knot and where our coffee comes from.',
	'visit'   => 'Opening hours, address and a contact form for workshops and large orders at Northbake Bakery.',
	'menu'    => 'Order cinnamon buns, cardamom knots, rye sourdough and seeded spelt online, then pick them up warm from the counter.',
);
foreach ( $descriptions as $slug => $text ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $text );
	}
}

// Titlul paginii principale în Google (altfel ar fi „Home – Northbake Bakery”)
// (variabila are alt nume decât $home din content.php: fișierele incluse împart aceleași variabile)
$front_page = get_page_by_path( 'home' );
if ( $front_page ) {
	update_post_meta( $front_page->ID, '_yoast_wpseo_title', 'Northbake Bakery %%sep%% Rye, cardamom buns and coffee to order ahead' );
}

// Coșul, checkout-ul și contul nu au ce căuta în Google
foreach ( array( 'cart', 'checkout', 'myaccount' ) as $wc_page ) {
	$id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $wc_page ) : 0;
	if ( $id > 0 ) {
		update_post_meta( $id, '_yoast_wpseo_meta-robots-noindex', '1' );
	}
}
