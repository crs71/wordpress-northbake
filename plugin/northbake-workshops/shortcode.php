<?php
/**
 * Shortcode-ul [northbake_workshops]: afișează atelierele viitoare, ca niște carduri.
 *
 * Folosire în orice pagină sau pattern:
 *   [northbake_workshops]               → următoarele 3 ateliere
 *   [northbake_workshops limit="6"]     → următoarele 6
 *
 * @package NorthbakeWorkshops
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stilul cardurilor se încarcă doar pe paginile care chiar folosesc shortcode-ul.
 * wp_register_style îl face cunoscut; wp_enqueue_style (mai jos, în shortcode) îl adaugă efectiv.
 */
function nbw_register_assets() {
	wp_register_style( 'nbw-workshops', plugins_url( 'workshops.css', __FILE__ ), array(), NBW_VERSION );
}
add_action( 'wp_enqueue_scripts', 'nbw_register_assets' );

/**
 * Funcția shortcode-ului. Întoarce HTML (nu îl afișează cu echo): WordPress îl pune în locul
 * textului [northbake_workshops] din pagină.
 *
 * @param array $atts Atributele scrise în shortcode, de ex. limit="6".
 */
function nbw_shortcode( $atts ) {
	// shortcode_atts completează ce lipsește cu valorile implicite și ignoră atributele necunoscute.
	// heading = nivelul titlului fiecărui card: 3 sub o secțiune cu H2 (prima pagină),
	// 2 direct sub titlul paginii (/workshops/), ca titlurile să nu sară niveluri.
	$atts    = shortcode_atts( array( 'limit' => 3, 'heading' => 3 ), $atts, 'northbake_workshops' );
	$limit   = min( 12, max( 1, (int) $atts['limit'] ) );
	$heading = 'h' . min( 4, max( 2, (int) $atts['heading'] ) );

	wp_enqueue_style( 'nbw-workshops' );

	// WP_Query: doar atelierele publicate, cu data de azi încolo, ordonate după data atelierului.
	// meta_type DATETIME face comparația corect pe dată, nu alfabetic.
	$query = new WP_Query(
		array(
			'post_type'      => NBW_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => 'nb_date', // phpcs:ignore WordPress.DB.SlowDBQuery -- puține rânduri, interogare simplă
			'meta_type'      => 'DATETIME',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'nb_date',
					'value'   => current_time( 'Y-m-d H:i' ),
					'compare' => '>=',
					'type'    => 'DATETIME',
				),
			),
			'no_found_rows'  => true, // nu ne trebuie paginare, deci WordPress nu mai numără tot
		)
	);

	if ( ! $query->have_posts() ) {
		return '<p class="nbw-empty">' . esc_html__( 'New workshop dates are coming soon.', 'northbake-workshops' ) . '</p>';
	}

	$html = '<ul class="nbw-list">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$id    = get_the_ID();
		$left  = nbw_seats_left( $id );
		$price = (float) get_post_meta( $id, 'nb_price', true );
		$hours = (float) get_post_meta( $id, 'nb_duration', true );
		$level = (string) get_post_meta( $id, 'nb_level', true );

		// Eticheta de locuri: „Sold out”, „Only 2 seats left” sau „6 seats left”.
		if ( 0 === $left ) {
			$badge = '<span class="nbw-badge is-full">' . esc_html__( 'Sold out', 'northbake-workshops' ) . '</span>';
		} elseif ( $left <= 2 ) {
			/* translators: %d: număr de locuri */
			$badge = '<span class="nbw-badge is-low">' . esc_html( sprintf( _n( 'Only %d seat left', 'Only %d seats left', $left, 'northbake-workshops' ), $left ) ) . '</span>';
		} else {
			/* translators: %d: număr de locuri */
			$badge = '<span class="nbw-badge">' . esc_html( sprintf( _n( '%d seat left', '%d seats left', $left, 'northbake-workshops' ), $left ) ) . '</span>';
		}

		// Tot ce vine din baza de date trece prin esc_html / esc_url înainte să ajungă în pagină.
		$html .= '<li class="nbw-card">';
		$html .= '<p class="nbw-when">' . esc_html( nbw_format_date( get_post_meta( $id, 'nb_date', true ) ) ) . '</p>';
		$html .= '<' . $heading . ' class="nbw-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></' . $heading . '>';
		$html .= '<p class="nbw-meta">' . esc_html( $level ) . ' · ' . esc_html( rtrim( rtrim( number_format( $hours, 1 ), '0' ), '.' ) ) . ' h · €' . esc_html( rtrim( rtrim( number_format( $price, 2 ), '0' ), '.' ) ) . '</p>';
		$html .= '<p class="nbw-foot">' . $badge . '<a class="nbw-more" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Details', 'northbake-workshops' ) . ' <span aria-hidden="true">→</span></a></p>';
		$html .= '</li>';
	}
	$html .= '</ul>';

	// După o interogare proprie, readucem „articolul curent” al paginii la cel original.
	wp_reset_postdata();

	return $html;
}
add_shortcode( 'northbake_workshops', 'nbw_shortcode' );

/**
 * Într-o temă bloc, WordPress rulează shortcode-urile din șablon ÎNAINTE să deschidă pattern-urile.
 * Un shortcode aflat într-un pattern (cum e secțiunea „Workshops” de pe prima pagină) ar rămâne
 * afișat ca text. Filtrul de mai jos îl rulează și în momentul în care blocul „Shortcode” e randat.
 * Pe paginile unde fusese deja rulat, al doilea apel nu mai găsește nimic de înlocuit.
 */
add_filter(
	'render_block_core/shortcode',
	function ( $html ) {
		return do_shortcode( $html );
	}
);
