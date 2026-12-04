/**
 * Gün Sayaç: blok düzenleyici ve kod oluşturucunun ortak yardımcıları.
 * PHP tarafındaki gunsayac_gs_widget_url() ile aynı adresi üretir.
 */
( function () {
	'use strict';

	var BASE = 'https://gunsayac.com';

	var DEFAULTS = {
		etkinlik: 'yks',
		liste: '0',
		kategori: '',
		adet: '5',
		tema: 'koyu',
		arka: '',
		yazi_rengi: '',
		vurgu: '',
		koseler: '12',
		yazi: 'sistem',
		boyut: 'normal',
		genislik: '420',
		saniye: '1',
		tarih: '1',
		baslik_goster: '1',
		baslik: '',
		hizala: ''
	};

	/** Hazır görünümler: zemin, yazı, vurgu (rakam) renkleri. */
	var PRESETS = [
		{ id: 'koyu', name: 'Koyu', tema: 'koyu', arka: '', yazi_rengi: '', vurgu: '', swatch: [ '#14161d', '#f6d05c' ] },
		{ id: 'acik', name: 'Açık', tema: 'acik', arka: '', yazi_rengi: '', vurgu: '', swatch: [ '#ffffff', '#9a5a10' ] },
		{ id: 'gece', name: 'Gece mavisi', tema: 'koyu', arka: '0f1b33', yazi_rengi: 'ffffff', vurgu: '5cc8ff', swatch: [ '#0f1b33', '#5cc8ff' ] },
		{ id: 'okul', name: 'Okul', tema: 'acik', arka: 'eef5ff', yazi_rengi: '0f2a4a', vurgu: '1d5fd1', swatch: [ '#eef5ff', '#1d5fd1' ] },
		{ id: 'orman', name: 'Orman', tema: 'koyu', arka: '12372a', yazi_rengi: 'ffffff', vurgu: 'b7f37a', swatch: [ '#12372a', '#b7f37a' ] },
		{ id: 'bayrak', name: 'Kırmızı', tema: 'koyu', arka: 'b3121c', yazi_rengi: 'ffffff', vurgu: 'ffffff', swatch: [ '#b3121c', '#ffffff' ] },
		{ id: 'pembe', name: 'Pembe', tema: 'acik', arka: 'fff0f5', yazi_rengi: '4a1030', vurgu: 'd6336c', swatch: [ '#fff0f5', '#d6336c' ] },
		{ id: 'mor', name: 'Mor', tema: 'koyu', arka: '2a1450', yazi_rengi: 'ffffff', vurgu: 'f0b6ff', swatch: [ '#2a1450', '#f0b6ff' ] }
	];

	function hex( v ) {
		v = String( v || '' ).trim().replace( /^#/, '' );
		if ( /^[0-9a-f]{3}$/i.test( v ) ) {
			v = v[ 0 ] + v[ 0 ] + v[ 1 ] + v[ 1 ] + v[ 2 ] + v[ 2 ];
		}
		return /^[0-9a-f]{6}$/i.test( v ) ? v.toLowerCase() : '';
	}

	function clamp( v, min, max, d ) {
		v = parseInt( v, 10 );
		if ( isNaN( v ) ) {
			v = d;
		}
		return Math.max( min, Math.min( max, v ) );
	}

	/** Ayarları tek biçime getirir (kısa kod adlarıyla). */
	function normalize( a ) {
		var o = {};
		Object.keys( DEFAULTS ).forEach( function ( k ) {
			o[ k ] = a && a[ k ] !== undefined && a[ k ] !== null ? String( a[ k ] ) : DEFAULTS[ k ];
		} );
		o.etkinlik = o.etkinlik.toLowerCase().replace( /[^a-z0-9-]/g, '' );
		o.liste = o.liste === '1' ? '1' : '0';
		o.kategori = o.kategori.toLowerCase().replace( /[^a-z0-9,-]/g, '' ).replace( /^,+|,+$/g, '' );
		o.adet = String( clamp( o.adet, 1, 12, 5 ) );
		o.tema = o.tema === 'acik' ? 'acik' : 'koyu';
		o.arka = hex( o.arka );
		o.yazi_rengi = hex( o.yazi_rengi );
		o.vurgu = hex( o.vurgu );
		o.koseler = String( clamp( o.koseler, 0, 32, 12 ) );
		o.yazi = [ 'serif', 'mono' ].indexOf( o.yazi ) >= 0 ? o.yazi : 'sistem';
		o.boyut = [ 'kucuk', 'buyuk' ].indexOf( o.boyut ) >= 0 ? o.boyut : 'normal';
		o.genislik = String( clamp( o.genislik, 200, 1200, 420 ) );
		[ 'saniye', 'tarih', 'baslik_goster' ].forEach( function ( k ) {
			o[ k ] = o[ k ] === '0' ? '0' : '1';
		} );
		o.baslik = o.baslik.slice( 0, 60 );
		return o;
	}

	function query( q ) {
		return Object.keys( q )
			.map( function ( k ) {
				return encodeURIComponent( k ) + '=' + encodeURIComponent( q[ k ] );
			} )
			.join( '&' );
	}

	/** iframe adresi ve yaklaşık yükseklik. */
	function widgetUrl( a ) {
		a = normalize( a );
		var q = {};
		if ( a.tema === 'acik' ) {
			q.tema = 'acik';
		}
		if ( a.arka ) {
			q.bg = a.arka;
		}
		if ( a.yazi_rengi ) {
			q.fg = a.yazi_rengi;
		}
		if ( a.vurgu ) {
			q.ac = a.vurgu;
		}
		if ( a.koseler !== '12' ) {
			q.koseler = a.koseler;
		}
		if ( a.yazi !== 'sistem' ) {
			q.yazi = a.yazi;
		}
		if ( a.boyut !== 'normal' ) {
			q.boyut = a.boyut === 'kucuk' ? 'k' : 'b';
		}
		if ( a.tarih === '0' ) {
			q.tarih = '0';
		}
		if ( a.baslik_goster === '0' ) {
			q.bt = '0';
		}
		if ( a.baslik ) {
			q.baslik = a.baslik;
		}
		if ( a.liste === '1' ) {
			if ( a.kategori ) {
				q.kategori = a.kategori;
			}
			q.adet = a.adet;
			return { src: BASE + '/widget-liste?' + query( q ), height: 90 + 58 * parseInt( a.adet, 10 ) };
		}
		if ( ! a.etkinlik ) {
			return null;
		}
		if ( a.saniye === '0' ) {
			q.sn = '0';
		}
		var qs = query( q );
		return { src: BASE + '/widget/' + a.etkinlik + ( qs ? '?' + qs : '' ), height: 190 };
	}

	/** Yalnız varsayılandan farklı ayarları içeren kısa kod. */
	function shortcode( a ) {
		a = normalize( a );
		var parts = [];
		var skip = a.liste === '1' ? [ 'etkinlik', 'saniye' ] : [ 'kategori', 'adet' ];
		Object.keys( DEFAULTS ).forEach( function ( k ) {
			if ( skip.indexOf( k ) >= 0 || a[ k ] === DEFAULTS[ k ] ) {
				return;
			}
			if ( k === 'etkinlik' ) {
				return;
			}
			parts.push( k + '="' + a[ k ].replace( /"/g, '' ) + '"' );
		} );
		if ( a.liste !== '1' ) {
			parts.unshift( 'etkinlik="' + a.etkinlik + '"' );
		}
		return '[gunsayac' + ( parts.length ? ' ' + parts.join( ' ' ) : '' ) + ']';
	}

	/**
	 * gunsayac.com iframe'inin bildirdiği yüksekliği uygular.
	 * @param {Window} win Dinlenecek pencere.
	 * @param {Function} find (sourceWindow) => iframe | null
	 * @return {Function} dinlemeyi bırakan işlev
	 */
	function listenHeight( win, find ) {
		function onMsg( e ) {
			if ( e.origin !== BASE || ! e.data || typeof e.data.gsHeight !== 'number' ) {
				return;
			}
			var f = find( e.source );
			if ( f ) {
				var h = Math.max( 60, Math.min( 2000, Math.ceil( e.data.gsHeight ) ) );
				f.style.height = h + 'px';
				f.setAttribute( 'height', String( h ) );
			}
		}
		win.addEventListener( 'message', onMsg );
		return function () {
			win.removeEventListener( 'message', onMsg );
		};
	}

	window.gunsayacGS = {
		BASE: BASE,
		DEFAULTS: DEFAULTS,
		PRESETS: PRESETS,
		hex: hex,
		normalize: normalize,
		widgetUrl: widgetUrl,
		shortcode: shortcode,
		listenHeight: listenHeight
	};
} )();
