/**
 * Calculateur CPAM : confort sur téléphone (thème Ipsum CPAM).
 * - Cache la barre « Total » quand la facture est déjà à l'écran (ou dépassée).
 * - Cache la barre pendant la saisie au clavier, pour ne pas masquer le champ.
 * Ne touche ni aux données ni aux calculs du calculateur.
 */
( function () {
	'use strict';

	function init() {
		var root = document.getElementById( 'cpam2-root' );
		if ( ! root ) {
			return;
		}
		var bill = document.getElementById( 'cpam2-bill' );
		var narrow = window.matchMedia( '(max-width: 980px)' );

		/* Facture visible ou au-dessus de l'écran : barre inutile. */
		var ticking = false;
		function updateBar() {
			ticking = false;
			if ( ! bill ) {
				return;
			}
			var top = bill.getBoundingClientRect().top;
			var vh = window.visualViewport ? window.visualViewport.height : window.innerHeight;
			root.classList.toggle( 'is-bill-visible', top < vh - 80 );
		}
		function onScroll() {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( updateBar );
			}
		}
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll, { passive: true } );
		/* Le contenu change de hauteur à chaque saisie : on réévalue. */
		if ( 'ResizeObserver' in window ) {
			new ResizeObserver( onScroll ).observe( root );
		}
		updateBar();

		/* Clavier ouvert sur téléphone : on cache la barre pendant la saisie. */
		var typingFields = 'input:not([type=checkbox]):not([type=radio]), select, textarea';
		var blurTimer = null;
		root.addEventListener( 'focusin', function ( e ) {
			if ( narrow.matches && e.target.matches && e.target.matches( typingFields ) ) {
				window.clearTimeout( blurTimer );
				root.classList.add( 'is-typing' );
			}
		} );
		root.addEventListener( 'focusout', function () {
			blurTimer = window.setTimeout( function () {
				var a = document.activeElement;
				if ( ! a || ! root.contains( a ) || ! a.matches( typingFields ) ) {
					root.classList.remove( 'is-typing' );
				}
			}, 120 );
		} );

	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
