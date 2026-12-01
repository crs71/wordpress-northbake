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
}
add_action( 'wp_enqueue_scripts', 'northbake_assets' );

/**
 * O categorie proprie de pattern-uri, ca secțiunile Northbake să apară grupate în editor.
 */
function northbake_pattern_category() {
	register_block_pattern_category( 'northbake', array( 'label' => __( 'Northbake', 'northbake' ) ) );
}
add_action( 'init', 'northbake_pattern_category' );
