<?php
/**
 * Northbake — funcțiile temei.
 *
 * O temă bloc (Full Site Editing) are nevoie de foarte puțin PHP: aspectul stă în theme.json,
 * structura în templates/ și parts/, iar secțiunile refolosibile în patterns/.
 * Aici doar adăugăm ce nu se poate exprima în theme.json.
 *
 * @package Northbake
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Fișierul nu se rulează direct, doar prin WordPress.
}

/**
 * Setările temei: stilurile din editor seamănă cu cele de pe site.
 * „after_setup_theme” e hook-ul (o „acțiune”) în care WordPress așteaptă astfel de declarații.
 */
function northbake_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/extra.css' );
}
add_action( 'after_setup_theme', 'northbake_setup' );

/**
 * Câteva detalii de stil care nu au loc în theme.json (umbre, hover, header lipit sus).
 * wp_enqueue_style e modul corect de a adăuga un CSS: WordPress îl pune o singură dată,
 * cu versiunea temei în adresă, ca să nu rămână cineva cu un fișier vechi în cache.
 */
function northbake_assets() {
	$theme = wp_get_theme();
	wp_enqueue_style( 'northbake-extra', get_theme_file_uri( 'assets/css/extra.css' ), array(), $theme->get( 'Version' ) );

	// Stilul magazinului doar dacă WooCommerce e activ. Ultimul parametru („dependențe”) cere
	// ca fișierul nostru să vină DUPĂ stilurile WooCommerce, ca să le poată suprascrie.
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'northbake-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'northbake-extra' ), $theme->get( 'Version' ) );
		// Scriptul se încarcă „defer”, în subsol: nu blochează afișarea paginii.
		wp_enqueue_script( 'northbake-mini-cart-a11y', get_theme_file_uri( 'assets/js/mini-cart-a11y.js' ), array(), $theme->get( 'Version' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'northbake_assets' );

/**
 * Imagini mai ușoare: când cineva urcă un PNG sau un JPEG, WordPress salvează variantele
 * micșorate (thumbnail, medium, large…) în format WebP, de obicei cu 25–50% mai mici.
 * Originalul rămâne neschimbat. Filtrul primește lista „format sursă → format salvat”.
 */
function northbake_webp_sizes( $formats ) {
	$formats['image/png']  = 'image/webp';
	$formats['image/jpeg'] = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'northbake_webp_sizes' );

/**
 * WooCommerce adaugă singur în header o iconiță „Contul meu” („hooked block”).
 * Comenzile brutăriei se fac fără cont, deci o scoatem; coșul îl punem noi în parts/header.html.
 */
function northbake_hooked_blocks( $hooked_blocks ) {
	return array_values( array_diff( $hooked_blocks, array( 'woocommerce/customer-account' ) ) );
}
add_filter( 'hooked_block_types', 'northbake_hooked_blocks' );

/**
 * O categorie proprie de pattern-uri, ca secțiunile Northbake să apară grupate în editor.
 */
function northbake_pattern_category() {
	register_block_pattern_category( 'northbake', array( 'label' => __( 'Northbake', 'northbake' ) ) );
}
add_action( 'init', 'northbake_pattern_category' );
