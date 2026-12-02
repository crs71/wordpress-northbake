/*
 * Accesibilitate pentru sertarul mini-coșului WooCommerce.
 *
 * Sertarul există în pagină și când e închis; WooCommerce îl marchează doar cu aria-hidden="true".
 * Linkurile și butoanele din el pot primi totuși focus cu tasta Tab, deci un cititor de ecran
 * ar ajunge în ceva „invizibil”. Atributul `inert` scoate tot sertarul din ordinea Tab.
 * Urmărim aria-hidden și punem/scoatem `inert` odată cu el, ca sertarul deschis să meargă normal.
 */
( function () {
	function sync( drawer ) {
		drawer.inert = drawer.getAttribute( 'aria-hidden' ) === 'true';
	}

	function watch( drawer ) {
		sync( drawer );
		new MutationObserver( function () {
			sync( drawer );
		} ).observe( drawer, { attributes: true, attributeFilter: [ 'aria-hidden' ] } );
	}

	function init() {
		document.querySelectorAll( '.wc-block-mini-cart__drawer' ).forEach( watch );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
