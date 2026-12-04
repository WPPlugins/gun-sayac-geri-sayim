/**
 * Gün Sayaç: sayaç iframe'lerinin yüksekliğini içeriğe göre ayarlar (boşluk ya da kırpılma olmasın).
 * Yalnız gunsayac.com'dan gelen { gsHeight } mesajlarını dinler.
 */
( function () {
	'use strict';
	window.addEventListener( 'message', function ( e ) {
		if ( e.origin !== 'https://gunsayac.com' || ! e.data || typeof e.data.gsHeight !== 'number' ) {
			return;
		}
		var frames = document.querySelectorAll( 'iframe.gunsayac-gs-frame' );
		for ( var i = 0; i < frames.length; i++ ) {
			if ( frames[ i ].contentWindow === e.source ) {
				var h = Math.max( 60, Math.min( 2000, Math.ceil( e.data.gsHeight ) ) );
				frames[ i ].style.height = h + 'px';
				frames[ i ].setAttribute( 'height', String( h ) );
				return;
			}
		}
	} );
} )();
