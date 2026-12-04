/**
 * Gün Sayaç: Ayarlar → Gün Sayaç sayfasındaki kod oluşturucu (canlı önizleme + kısa kod).
 */
( function ( GS ) {
	'use strict';

	var root = document.getElementById( 'gsa-builder' );
	if ( ! root || ! GS ) {
		return;
	}
	var $ = function ( id ) {
		return document.getElementById( id );
	};
	var frame = $( 'gsa-frame' );
	var code = $( 'gsa-code' );
	var colors = { arka: '', yazi_rengi: '', vurgu: '' };
	var theme = 'koyu';
	var timer = null;
	var lastSrc = '';

	/* Hazır görünümler */
	var presetBox = $( 'gsa-presets' );
	GS.PRESETS.forEach( function ( p ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'gsa-preset';
		b.setAttribute( 'data-id', p.id );
		b.innerHTML = '<span class="gsa-swatch"><i></i></span>';
		b.querySelector( '.gsa-swatch' ).style.background = p.swatch[ 0 ];
		b.querySelector( 'i' ).style.background = p.swatch[ 1 ];
		b.appendChild( document.createTextNode( p.name ) );
		b.addEventListener( 'click', function () {
			theme = p.tema;
			colors = { arka: p.arka, yazi_rengi: p.yazi_rengi, vurgu: p.vurgu };
			syncColorInputs();
			update();
		} );
		presetBox.appendChild( b );
	} );

	/** Renk kutularını seçili görünümün gerçek renkleriyle doldurur. */
	function syncColorInputs() {
		var base = theme === 'acik' ? { arka: 'ffffff', yazi_rengi: '15171d', vurgu: '9a5a10' } : { arka: '14161d', yazi_rengi: 'ffffff', vurgu: 'f6d05c' };
		[ 'arka', 'yazi_rengi', 'vurgu' ].forEach( function ( k ) {
			$( 'gsa-' + k ).value = '#' + ( colors[ k ] || base[ k ] );
		} );
	}

	[ 'arka', 'yazi_rengi', 'vurgu' ].forEach( function ( k ) {
		$( 'gsa-' + k ).addEventListener( 'input', function ( e ) {
			colors[ k ] = GS.hex( e.target.value );
			update();
		} );
	} );

	function mode() {
		var r = root.querySelector( 'input[name="gsa-mode"]:checked' );
		return r ? r.value : 'single';
	}

	function categories() {
		var t = $( 'gsa-kategori-text' );
		if ( t ) {
			return t.value;
		}
		return Array.prototype.map
			.call( root.querySelectorAll( 'input[name="gsa-kategori"]:checked' ), function ( i ) {
				return i.value;
			} )
			.join( ',' );
	}

	function opts() {
		return {
			etkinlik: $( 'gsa-etkinlik' ).value,
			liste: mode() === 'list' ? '1' : '0',
			kategori: categories(),
			adet: $( 'gsa-adet' ).value,
			tema: theme,
			arka: colors.arka,
			yazi_rengi: colors.yazi_rengi,
			vurgu: colors.vurgu,
			koseler: $( 'gsa-koseler' ).value,
			yazi: $( 'gsa-yazi' ).value,
			boyut: $( 'gsa-boyut' ).value,
			genislik: $( 'gsa-genislik' ).value,
			saniye: $( 'gsa-saniye' ).checked ? '1' : '0',
			tarih: $( 'gsa-tarih' ).checked ? '1' : '0',
			baslik_goster: $( 'gsa-baslik_goster' ).checked ? '1' : '0',
			baslik: $( 'gsa-baslik' ).value
		};
	}

	function update() {
		var o = opts();
		var isList = o.liste === '1';
		root.querySelectorAll( '[data-show]' ).forEach( function ( n ) {
			n.hidden = n.getAttribute( 'data-show' ) !== ( isList ? 'list' : 'single' );
		} );
		root.querySelectorAll( 'output' ).forEach( function ( out ) {
			out.textContent = $( out.getAttribute( 'for' ) ).value;
		} );
		var n = GS.normalize( o );
		presetBox.querySelectorAll( '.gsa-preset' ).forEach( function ( b ) {
			var p = GS.PRESETS.filter( function ( x ) {
				return x.id === b.getAttribute( 'data-id' );
			} )[ 0 ];
			var on = p.tema === n.tema && p.arka === n.arka && p.yazi_rengi === n.yazi_rengi && p.vurgu === n.vurgu;
			b.classList.toggle( 'is-active', on );
		} );

		code.value = GS.shortcode( o );
		var w = GS.widgetUrl( o );
		frame.parentNode.style.maxWidth = n.genislik + 'px';
		frame.style.borderRadius = n.koseler + 'px';
		if ( w && w.src !== lastSrc ) {
			lastSrc = w.src;
			clearTimeout( timer );
			timer = setTimeout( function () {
				frame.style.height = w.height + 'px';
				frame.src = w.src;
			}, 250 );
		}
	}

	root.addEventListener( 'input', function ( e ) {
		if ( ! /^gsa-(arka|yazi_rengi|vurgu)$/.test( e.target.id ) ) {
			update();
		}
	} );
	root.addEventListener( 'change', update );

	GS.listenHeight( window, function ( src ) {
		return frame.contentWindow === src ? frame : null;
	} );

	$( 'gsa-copy' ).addEventListener( 'click', function () {
		var ok = $( 'gsa-copied' );
		function done() {
			ok.hidden = false;
			setTimeout( function () {
				ok.hidden = true;
			}, 2000 );
		}
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( code.value ).then( done );
		} else {
			code.select();
			document.execCommand( 'copy' );
			done();
		}
	} );

	syncColorInputs();
	update();
} )( window.gunsayacGS );
