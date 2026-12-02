<?php
/**
 * Plugin Name: Northbake Workshops
 * Description: Atelierele de copt ale brutăriei Northbake: un tip de conținut propriu („Workshops”), cu dată, durată, preț și locuri, plus shortcode-ul [northbake_workshops]. Proiect concept.
 * Version: 0.1.0
 * Author: Cristian Costea
 * License: GPL-2.0-or-later
 * Text Domain: northbake-workshops
 * Requires at least: 6.6
 * Requires PHP: 8.1
 *
 * De ce plugin și nu în temă: conținutul (atelierele) trebuie să rămână în site și dacă se schimbă tema.
 * Tema decide cum arată lucrurile; pluginul decide ce date există.
 *
 * @package NorthbakeWorkshops
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Fișierul se încarcă doar prin WordPress, nu direct din browser.
}

const NBW_POST_TYPE = 'nb_workshop';
const NBW_VERSION   = '0.1.0';

/**
 * Câmpurile proprii ale unui atelier. O singură listă, folosită peste tot (înregistrare, casetă, salvare),
 * ca să nu se desincronizeze între ele.
 * „type” e tipul din baza de date; „label” e eticheta din admin.
 */
function nbw_fields() {
	return array(
		'nb_date'     => array( 'type' => 'string',  'label' => __( 'Date and time', 'northbake-workshops' ) ),
		'nb_duration' => array( 'type' => 'number',  'label' => __( 'Duration (hours)', 'northbake-workshops' ) ),
		'nb_price'    => array( 'type' => 'number',  'label' => __( 'Price (€)', 'northbake-workshops' ) ),
		'nb_seats'    => array( 'type' => 'integer', 'label' => __( 'Seats in total', 'northbake-workshops' ) ),
		'nb_booked'   => array( 'type' => 'integer', 'label' => __( 'Seats already booked', 'northbake-workshops' ) ),
		'nb_level'    => array( 'type' => 'string',  'label' => __( 'Level', 'northbake-workshops' ) ),
	);
}

/* ======================================================================
 * 1. Tipul de conținut și câmpurile lui
 * ====================================================================== */

/**
 * register_post_type creează „Workshops” ca tip nou, lângă Posts și Pages.
 * - show_in_rest: îl face disponibil în editorul de blocuri și în API-ul REST;
 * - has_archive + rewrite: lista tuturor atelierelor stă la /workshops/;
 * - supports: ce casete apar în editor (titlu, text, rezumat, imagine, câmpuri proprii).
 */
function nbw_register() {
	register_post_type(
		NBW_POST_TYPE,
		array(
			'labels'       => array(
				'name'          => __( 'Workshops', 'northbake-workshops' ),
				'singular_name' => __( 'Workshop', 'northbake-workshops' ),
				'add_new_item'  => __( 'Add new workshop', 'northbake-workshops' ),
				'edit_item'     => __( 'Edit workshop', 'northbake-workshops' ),
				'all_items'     => __( 'All workshops', 'northbake-workshops' ),
				'menu_name'     => __( 'Workshops', 'northbake-workshops' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'workshops' ),
			'menu_icon'    => 'dashicons-food',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	/*
	 * register_post_meta spune WordPress ce câmpuri are un atelier, de ce tip sunt și cine le poate schimba.
	 * - show_in_rest: câmpul se vede în editor și poate fi legat direct într-un bloc (Block Bindings);
	 * - sanitize_callback: orice valoare trece prin curățare înainte să ajungă în baza de date;
	 * - auth_callback: doar cine poate edita atelierul îi poate schimba câmpurile.
	 */
	foreach ( nbw_fields() as $key => $field ) {
		register_post_meta(
			NBW_POST_TYPE,
			$key,
			array(
				'type'              => $field['type'],
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => function ( $value ) use ( $key ) {
					return nbw_sanitize( $key, $value );
				},
				'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'nbw_register' );

/**
 * Curăță valoarea unui câmp după tipul lui. Nimic nu ajunge în baza de date „cum a venit”.
 */
function nbw_sanitize( $key, $value ) {
	switch ( $key ) {
		case 'nb_date':
			// Acceptăm doar formatul „AAAA-LL-ZZ HH:MM”; orice altceva devine gol.
			$value = trim( (string) $value );
			return preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $value ) ? $value : '';
		case 'nb_duration':
		case 'nb_price':
			return max( 0, round( (float) $value, 2 ) );
		case 'nb_seats':
		case 'nb_booked':
			return max( 0, (int) $value );
		case 'nb_level':
			return in_array( $value, array( 'Beginner', 'All levels', 'Kids' ), true ) ? $value : 'All levels';
	}
	return sanitize_text_field( (string) $value );
}

/**
 * La activarea pluginului, WordPress își reface regulile de adrese, ca /workshops/ să meargă imediat.
 */
function nbw_activate() {
	nbw_register();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'nbw_activate' );

/* ======================================================================
 * 2. Caseta „Workshop details” din editor
 * ====================================================================== */

/**
 * add_meta_box adaugă o casetă în ecranul de editare al unui atelier.
 * Merge și în editorul de blocuri (apare sub conținut).
 */
function nbw_meta_box() {
	add_meta_box( 'nbw_details', __( 'Workshop details', 'northbake-workshops' ), 'nbw_meta_box_html', NBW_POST_TYPE, 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'nbw_meta_box' );

/**
 * HTML-ul casetei. Fiecare valoare e trecută prin esc_attr: orice text afișat într-un atribut
 * HTML se escapează, ca să nu poată „ieși” din atribut și să ruleze cod (XSS).
 */
function nbw_meta_box_html( $post ) {
	// Nonce = un jeton de unică folosință care dovedește că formularul a pornit din admin-ul nostru,
	// nu dintr-o pagină străină care trimite cereri în numele administratorului (CSRF).
	wp_nonce_field( 'nbw_save', 'nbw_nonce' );
	$v = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$date = $v( 'nb_date' );
	?>
	<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px">
		<p><label for="nb_date"><strong><?php esc_html_e( 'Date and time', 'northbake-workshops' ); ?></strong></label><br>
			<input type="datetime-local" id="nb_date" name="nb_date" value="<?php echo esc_attr( $date ? str_replace( ' ', 'T', $date ) : '' ); ?>"></p>
		<p><label for="nb_duration"><strong><?php esc_html_e( 'Duration (hours)', 'northbake-workshops' ); ?></strong></label><br>
			<input type="number" id="nb_duration" name="nb_duration" min="0" step="0.5" value="<?php echo esc_attr( $v( 'nb_duration' ) ); ?>"></p>
		<p><label for="nb_price"><strong><?php esc_html_e( 'Price (€)', 'northbake-workshops' ); ?></strong></label><br>
			<input type="number" id="nb_price" name="nb_price" min="0" step="0.5" value="<?php echo esc_attr( $v( 'nb_price' ) ); ?>"></p>
		<p><label for="nb_seats"><strong><?php esc_html_e( 'Seats in total', 'northbake-workshops' ); ?></strong></label><br>
			<input type="number" id="nb_seats" name="nb_seats" min="0" value="<?php echo esc_attr( $v( 'nb_seats' ) ); ?>"></p>
		<p><label for="nb_booked"><strong><?php esc_html_e( 'Seats already booked', 'northbake-workshops' ); ?></strong></label><br>
			<input type="number" id="nb_booked" name="nb_booked" min="0" value="<?php echo esc_attr( $v( 'nb_booked' ) ); ?>"></p>
		<p><label for="nb_level"><strong><?php esc_html_e( 'Level', 'northbake-workshops' ); ?></strong></label><br>
			<select id="nb_level" name="nb_level">
				<?php foreach ( array( 'Beginner', 'All levels', 'Kids' ) as $level ) : ?>
					<option value="<?php echo esc_attr( $level ); ?>" <?php selected( $v( 'nb_level' ), $level ); ?>><?php echo esc_html( $level ); ?></option>
				<?php endforeach; ?>
			</select></p>
	</div>
	<?php
}

/**
 * Salvarea casetei. Patru verificări înainte de a scrie ceva:
 * 1. nonce-ul e valid (cererea vine din formularul nostru);
 * 2. nu e o salvare automată (WordPress salvează ciorne singur, fără câmpurile casetei);
 * 3. utilizatorul are voie să editeze atelierul;
 * 4. fiecare valoare trece prin nbw_sanitize (apelat automat de update_post_meta, prin register_post_meta).
 */
function nbw_save( $post_id ) {
	if ( ! isset( $_POST['nbw_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nbw_nonce'] ) ), 'nbw_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( nbw_fields() ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- curățat în nbw_sanitize
		if ( 'nb_date' === $key ) {
			$raw = str_replace( 'T', ' ', (string) $raw ); // câmpul datetime-local trimite „2026-12-05T10:00”
		}
		update_post_meta( $post_id, $key, $raw );
	}
}
add_action( 'save_post_' . NBW_POST_TYPE, 'nbw_save' );

/* ======================================================================
 * 3. Coloane în lista din admin
 * ====================================================================== */

/** Lista „All workshops” arată și data și locurile libere, nu doar titlul. */
function nbw_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['nb_when']  = __( 'When', 'northbake-workshops' );
			$new['nb_seats'] = __( 'Seats left', 'northbake-workshops' );
		}
	}
	unset( $new['date'] ); // data publicării nu interesează aici; contează data atelierului
	return $new;
}
add_filter( 'manage_' . NBW_POST_TYPE . '_posts_columns', 'nbw_columns' );

function nbw_column_value( $column, $post_id ) {
	if ( 'nb_when' === $column ) {
		echo esc_html( nbw_format_date( get_post_meta( $post_id, 'nb_date', true ) ) );
	}
	if ( 'nb_seats' === $column ) {
		echo esc_html( nbw_seats_left( $post_id ) . ' / ' . (int) get_post_meta( $post_id, 'nb_seats', true ) );
	}
}
add_action( 'manage_' . NBW_POST_TYPE . '_posts_custom_column', 'nbw_column_value', 10, 2 );

/** Coloana „When” poate fi sortată cu un clic pe titlul ei. */
function nbw_sortable_columns( $columns ) {
	$columns['nb_when'] = 'nb_date';
	return $columns;
}
add_filter( 'manage_edit-' . NBW_POST_TYPE . '_sortable_columns', 'nbw_sortable_columns' );

/**
 * În lista din admin, atelierele apar implicit în ordinea datei lor (cel mai apropiat primul),
 * nu în ordinea în care au fost publicate.
 */
function nbw_admin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || NBW_POST_TYPE !== $query->get( 'post_type' ) ) {
		return;
	}
	$orderby = $query->get( 'orderby' );
	if ( ! $orderby || 'nb_date' === $orderby ) {
		$query->set( 'meta_key', 'nb_date' );
		$query->set( 'meta_type', 'DATETIME' );
		$query->set( 'orderby', 'meta_value' );
		if ( ! isset( $_GET['order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- doar citim ordinea de sortare
			$query->set( 'order', 'ASC' );
		}
	}
}
add_action( 'pre_get_posts', 'nbw_admin_order' );

/* ======================================================================
 * 4. Funcții ajutătoare
 * ====================================================================== */

/** „2026-12-05 10:00” → „Sat 5 Dec, 10:00”, în formatul setat în WordPress. */
function nbw_format_date( $value ) {
	$ts = $value ? strtotime( $value ) : false;
	return $ts ? wp_date( 'D j M, H:i', $ts, new DateTimeZone( 'UTC' ) ) : '—';
}

function nbw_seats_left( $post_id ) {
	return max( 0, (int) get_post_meta( $post_id, 'nb_seats', true ) - (int) get_post_meta( $post_id, 'nb_booked', true ) );
}

/* ======================================================================
 * 5. Block Bindings: câmpurile atelierului, direct în blocuri
 * ====================================================================== */

/**
 * O „sursă de legături” proprie (WordPress 6.5+). În șablonul temei, un paragraf poate spune
 * „conținutul meu vine din northbake/workshop, cheia when” și WordPress cere valoarea de aici,
 * deja formatată. Tema nu are nevoie de PHP: doar de blocuri obișnuite, legate de aceste chei.
 */
function nbw_register_binding_source() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return; // WordPress mai vechi de 6.5: șablonul arată doar textul de rezervă
	}
	register_block_bindings_source(
		'northbake/workshop',
		array(
			'label'              => __( 'Workshop details', 'northbake-workshops' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => 'nbw_binding_value',
		)
	);
}
add_action( 'init', 'nbw_register_binding_source' );

/**
 * Întoarce valoarea cerută de un bloc legat. $source_args['key'] spune ce câmp vrea blocul.
 */
function nbw_binding_value( array $source_args, $block_instance ) {
	$post_id = $block_instance->context['postId'] ?? get_the_ID();
	if ( ! $post_id || NBW_POST_TYPE !== get_post_type( $post_id ) ) {
		return null;
	}
	$num = function ( $n ) {
		return rtrim( rtrim( number_format( (float) $n, 2 ), '0' ), '.' );
	};
	switch ( $source_args['key'] ?? '' ) {
		case 'when':
			return esc_html( nbw_format_date( get_post_meta( $post_id, 'nb_date', true ) ) );
		case 'duration':
			return esc_html( $num( get_post_meta( $post_id, 'nb_duration', true ) ) . ' hours' );
		case 'price':
			return esc_html( '€' . $num( get_post_meta( $post_id, 'nb_price', true ) ) . ' per person' );
		case 'level':
			return esc_html( (string) get_post_meta( $post_id, 'nb_level', true ) );
		case 'seats':
			$left = nbw_seats_left( $post_id );
			return esc_html( $left ? sprintf( '%d of %d seats left', $left, (int) get_post_meta( $post_id, 'nb_seats', true ) ) : 'Sold out — join the waiting list' );
	}
	return null;
}

require_once __DIR__ . '/shortcode.php';
