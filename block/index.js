/**
 * Gün Sayaç bloğu (düzenleyici). Derleme aracı kullanılmadan, okunur düz JavaScript ile yazılmıştır.
 * Ön yüz çıktısı PHP tarafında (gunsayac_gs_render_block) üretilir.
 */
( function ( wp, GS ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var useRef = wp.element.useRef;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	/* ---------------------------------------------------------------- yardımcılar */

	/** Blok öznitelikleri → ortak (kısa kod) ayarlar. */
	function toOpts( a ) {
		return {
			etkinlik: a.event,
			liste: a.mode === 'list' ? '1' : '0',
			kategori: ( a.categories || [] ).join( ',' ),
			adet: a.count,
			tema: a.theme,
			arka: a.bg,
			yazi_rengi: a.fg,
			vurgu: a.accent,
			koseler: a.radius,
			yazi: a.font,
			boyut: a.size,
			genislik: a.width,
			saniye: a.seconds ? '1' : '0',
			tarih: a.showDate ? '1' : '0',
			baslik_goster: a.showTitle ? '1' : '0',
			baslik: a.title
		};
	}

	var ALIASES = {
		event: 'etkinlik', list: 'liste', category: 'kategori', count: 'adet', theme: 'tema',
		background: 'arka', bg: 'arka', color: 'yazi_rengi', text_color: 'yazi_rengi', accent: 'vurgu',
		radius: 'koseler', font: 'yazi', size: 'boyut', width: 'genislik', seconds: 'saniye',
		date: 'tarih', show_title: 'baslik_goster', title: 'baslik', align: 'hizala'
	};

	/** Kısa kod öznitelikleri → blok öznitelikleri. */
	function fromShortcode( named ) {
		var raw = {};
		Object.keys( named || {} ).forEach( function ( k ) {
			var key = ALIASES[ k ] || k;
			if ( raw[ key ] === undefined ) {
				raw[ key ] = named[ k ];
			}
		} );
		if ( raw.tema === 'light' ) {
			raw.tema = 'acik';
		}
		if ( raw.boyut === 'k' || raw.boyut === 'small' ) {
			raw.boyut = 'kucuk';
		}
		if ( raw.boyut === 'b' || raw.boyut === 'large' ) {
			raw.boyut = 'buyuk';
		}
		[ 'liste', 'saniye', 'tarih', 'baslik_goster' ].forEach( function ( k ) {
			if ( raw[ k ] !== undefined ) {
				var v = String( raw[ k ] ).toLowerCase();
				raw[ k ] = [ '0', 'false', 'hayir', 'hayır', 'no', 'off' ].indexOf( v ) >= 0 ? '0' : '1';
			}
		} );
		var o = GS.normalize( raw );
		var attrs = {
			mode: o.liste === '1' ? 'list' : 'single',
			event: o.etkinlik || 'yks',
			categories: o.kategori ? o.kategori.split( ',' ) : [],
			count: parseInt( o.adet, 10 ),
			theme: o.tema,
			bg: o.arka,
			fg: o.yazi_rengi,
			accent: o.vurgu,
			radius: parseInt( o.koseler, 10 ),
			font: o.yazi,
			size: o.boyut,
			width: parseInt( o.genislik, 10 ),
			seconds: o.saniye === '1',
			showDate: o.tarih === '1',
			showTitle: o.baslik_goster === '1',
			title: o.baslik
		};
		var al = { left: 'left', sol: 'left', center: 'center', orta: 'center', right: 'right', sag: 'right' }[ o.hizala ];
		if ( al ) {
			attrs.align = al;
		}
		return attrs;
	}

	/** gunsayac.com etkinlik/kategori listesi (eklentinin REST ucu, sunucuda önbellekli). */
	var catalogPromise = null;
	function loadCatalog() {
		if ( ! catalogPromise ) {
			catalogPromise = wp.apiFetch( { path: '/gunsayac/v1/katalog' } ).catch( function () {
				catalogPromise = null;
				return { events: [], categories: [] };
			} );
		}
		return catalogPromise;
	}

	function useCatalog() {
		var st = useState( null );
		useEffect( function () {
			var live = true;
			loadCatalog().then( function ( d ) {
				if ( live ) {
					st[ 1 ]( d || { events: [], categories: [] } );
				}
			} );
			return function () {
				live = false;
			};
		}, [] );
		return st[ 0 ];
	}

	/** Değeri gecikmeli döndürür (başlık yazarken önizleme her harfte yenilenmesin). */
	function useDebounced( value, ms ) {
		var st = useState( value );
		useEffect(
			function () {
				var t = setTimeout( function () {
					st[ 1 ]( value );
				}, ms );
				return function () {
					clearTimeout( t );
				};
			},
			[ value ]
		);
		return st[ 0 ];
	}

	var ICON = el(
		'svg',
		{ viewBox: '0 0 100 100', xmlns: 'http://www.w3.org/2000/svg' },
		el( 'rect', { x: 8, y: 14, width: 64, height: 66, rx: 13, fill: '#c3c9da' } ),
		el( 'rect', { x: 26, y: 6, width: 7, height: 17, rx: 3.5, fill: '#e29a30' } ),
		el( 'rect', { x: 50, y: 6, width: 7, height: 17, rx: 3.5, fill: '#e29a30' } ),
		el( 'circle', { cx: 68, cy: 68, r: 25, fill: '#0f1115' } ),
		el( 'circle', { cx: 68, cy: 68, r: 21, fill: '#fff' } ),
		el( 'circle', { cx: 68, cy: 68, r: 18.5, fill: 'none', stroke: '#e29a30', strokeWidth: 6.5 } ),
		el( 'path', { d: 'M68 68V55.5M68 68L77.5 73.5', fill: 'none', stroke: '#0f1115', strokeWidth: 3.8, strokeLinecap: 'round' } )
	);

	var COLORS = [
		{ name: 'Altın', color: '#f6d05c' },
		{ name: 'Koyu altın', color: '#9a5a10' },
		{ name: 'Siyah', color: '#14161d' },
		{ name: 'Beyaz', color: '#ffffff' },
		{ name: 'Lacivert', color: '#0f1b33' },
		{ name: 'Mavi', color: '#1d5fd1' },
		{ name: 'Açık mavi', color: '#5cc8ff' },
		{ name: 'Yeşil', color: '#12372a' },
		{ name: 'Açık yeşil', color: '#b7f37a' },
		{ name: 'Kırmızı', color: '#b3121c' },
		{ name: 'Pembe', color: '#d6336c' },
		{ name: 'Mor', color: '#2a1450' }
	];

	/* ---------------------------------------------------------------- önizleme */

	function Preview( props ) {
		var w = props.widget;
		var ref = useRef( null );
		var hs = useState( w ? w.height : 190 );
		var height = hs[ 0 ];
		var setHeight = hs[ 1 ];

		useEffect(
			function () {
				var frame = ref.current;
				if ( ! frame ) {
					return undefined;
				}
				// Düzenleyici kendi iframe'inde çalışabilir; mesajı önizlemenin bulunduğu pencerede dinle.
				var win = frame.ownerDocument.defaultView;
				function onMsg( e ) {
					if ( e.origin === GS.BASE && e.source === frame.contentWindow && e.data && typeof e.data.gsHeight === 'number' ) {
						setHeight( Math.max( 60, Math.min( 2000, Math.ceil( e.data.gsHeight ) ) ) );
					}
				}
				win.addEventListener( 'message', onMsg );
				return function () {
					win.removeEventListener( 'message', onMsg );
				};
			},
			[ w && w.src ]
		);

		if ( ! w ) {
			return el( 'div', { className: 'gsb-empty' }, __( 'Sağdaki panelden bir etkinlik seçin.', 'gun-sayac-geri-sayim' ) );
		}
		return el(
			'div',
			{ className: 'gsb-wrap' },
			el( 'iframe', {
				ref: ref,
				src: w.src,
				height: height,
				style: { height: height + 'px', borderRadius: props.radius + 'px' },
				title: __( 'Gün Sayaç önizlemesi', 'gun-sayac-geri-sayim' ),
				tabIndex: -1
			} ),
			el( 'div', { className: 'gsb-overlay', 'aria-hidden': 'true' } )
		);
	}

	/* ---------------------------------------------------------------- ayar panelleri */

	function ColorField( props ) {
		return el(
			'div',
			null,
			el( 'span', { className: 'gsb-color-label' }, props.label ),
			el( c.ColorPalette, {
				colors: COLORS,
				value: props.value ? '#' + props.value : undefined,
				onChange: function ( v ) {
					props.onChange( GS.hex( v ) );
				},
				clearable: true
			} )
		);
	}

	function Presets( props ) {
		var a = props.attributes;
		return el(
			'div',
			{ className: 'gsb-presets' },
			GS.PRESETS.map( function ( p ) {
				var active = a.theme === p.tema && a.bg === p.arka && a.fg === p.yazi_rengi && a.accent === p.vurgu;
				return el(
					'button',
					{
						type: 'button',
						key: p.id,
						className: 'gsb-preset' + ( active ? ' is-active' : '' ),
						'aria-pressed': active,
						onClick: function () {
							props.setAttributes( { theme: p.tema, bg: p.arka, fg: p.yazi_rengi, accent: p.vurgu } );
						}
					},
					el( 'span', { className: 'gsb-swatch', style: { background: p.swatch[ 0 ] } }, el( 'i', { style: { background: p.swatch[ 1 ] } } ) ),
					p.name
				);
			} )
		);
	}

	function EventPicker( props ) {
		var cat = props.catalog;
		var a = props.attributes;
		if ( ! cat ) {
			return el( 'p', null, el( c.Spinner ), ' ', __( 'Etkinlikler yükleniyor…', 'gun-sayac-geri-sayim' ) );
		}
		if ( ! cat.events.length ) {
			return el( c.TextControl, {
				label: __( 'Etkinlik adı', 'gun-sayac-geri-sayim' ),
				help: __( 'gunsayac.com adresindeki ad, ör. yks, lgs, yilbasi, ramazan-bayrami', 'gun-sayac-geri-sayim' ),
				value: a.event,
				onChange: function ( v ) {
					props.setAttributes( { event: v.toLowerCase().replace( /[^a-z0-9-]/g, '' ) } );
				}
			} );
		}
		var options = cat.events.map( function ( e ) {
			return { value: e.slug, label: e.name + ( e.categoryName ? ' — ' + e.categoryName : '' ) };
		} );
		if ( a.event && ! cat.events.some( function ( e ) {
			return e.slug === a.event;
		} ) ) {
			options.unshift( { value: a.event, label: a.event } );
		}
		return el( c.ComboboxControl, {
			label: __( 'Etkinlik', 'gun-sayac-geri-sayim' ),
			help: __( 'Yazarak arayın: YKS, LGS, bayram, yılbaşı…', 'gun-sayac-geri-sayim' ),
			value: a.event,
			options: options,
			allowReset: false,
			onChange: function ( v ) {
				if ( v ) {
					props.setAttributes( { event: v } );
				}
			}
		} );
	}

	function CategoryPicker( props ) {
		var cat = props.catalog;
		var a = props.attributes;
		if ( ! cat ) {
			return el( c.Spinner );
		}
		if ( ! cat.categories.length ) {
			return el( c.TextControl, {
				label: __( 'Kategoriler', 'gun-sayac-geri-sayim' ),
				help: __( 'Virgülle ayırın, ör. sinavlar,tatiller. Boşsa hepsi.', 'gun-sayac-geri-sayim' ),
				value: a.categories.join( ',' ),
				onChange: function ( v ) {
					props.setAttributes( { categories: v.toLowerCase().replace( /[^a-z0-9,-]/g, '' ).split( ',' ).filter( Boolean ) } );
				}
			} );
		}
		return el(
			c.BaseControl,
			{ label: __( 'Kategoriler', 'gun-sayac-geri-sayim' ), help: __( 'Hiçbiri seçilmezse tüm kategoriler gösterilir.', 'gun-sayac-geri-sayim' ) },
			el(
				'div',
				{ className: 'gsb-cats' },
				cat.categories.map( function ( k ) {
					var on = a.categories.indexOf( k.slug ) >= 0;
					return el( c.CheckboxControl, {
						key: k.slug,
						label: k.name,
						checked: on,
						onChange: function ( v ) {
							var list = a.categories.filter( function ( s ) {
								return s !== k.slug;
							} );
							if ( v ) {
								list.push( k.slug );
							}
							props.setAttributes( { categories: list } );
						}
					} );
				} )
			)
		);
	}

	/* ---------------------------------------------------------------- blok */

	function Edit( props ) {
		var a = props.attributes;
		var set = props.setAttributes;
		var catalog = useCatalog();
		var title = useDebounced( a.title, 500 );
		var widget = GS.widgetUrl( toOpts( Object.assign( {}, a, { title: title } ) ) );
		var wrapStyle = { maxWidth: a.width + 'px' };
		if ( a.align === 'center' ) {
			wrapStyle.marginLeft = 'auto';
			wrapStyle.marginRight = 'auto';
		}
		var blockProps = be.useBlockProps( { className: 'gunsayac-gs', style: wrapStyle } );
		var isList = a.mode === 'list';

		var inspector = el(
			be.InspectorControls,
			null,
			el(
				c.PanelBody,
				{ title: __( 'Sayaç', 'gun-sayac-geri-sayim' ), initialOpen: true },
				el( c.RadioControl, {
					label: __( 'Tür', 'gun-sayac-geri-sayim' ),
					selected: a.mode,
					options: [
						{ label: __( 'Tek etkinlik sayacı', 'gun-sayac-geri-sayim' ), value: 'single' },
						{ label: __( 'Yaklaşan günler listesi', 'gun-sayac-geri-sayim' ), value: 'list' }
					],
					onChange: function ( v ) {
						set( { mode: v } );
					}
				} ),
				isList
					? el(
							Fragment,
							null,
							el( CategoryPicker, { catalog: catalog, attributes: a, setAttributes: set } ),
							el( c.RangeControl, {
								label: __( 'Kaç gün gösterilsin', 'gun-sayac-geri-sayim' ),
								value: a.count,
								min: 1,
								max: 12,
								onChange: function ( v ) {
									set( { count: v || 5 } );
								}
							} )
					  )
					: el( EventPicker, { catalog: catalog, attributes: a, setAttributes: set } )
			),
			el(
				c.PanelBody,
				{ title: __( 'Görünüm', 'gun-sayac-geri-sayim' ), initialOpen: true },
				el( 'p', { className: 'gsb-help' }, __( 'Hazır görünüm seçin ya da renkleri aşağıdan ayarlayın.', 'gun-sayac-geri-sayim' ) ),
				el( Presets, { attributes: a, setAttributes: set } ),
				el( c.RangeControl, {
					label: __( 'En fazla genişlik (px)', 'gun-sayac-geri-sayim' ),
					value: a.width,
					min: 200,
					max: 900,
					step: 10,
					onChange: function ( v ) {
						set( { width: v || 420 } );
					}
				} ),
				el( c.RangeControl, {
					label: __( 'Köşe yuvarlaklığı', 'gun-sayac-geri-sayim' ),
					value: a.radius,
					min: 0,
					max: 32,
					onChange: function ( v ) {
						set( { radius: v === undefined ? 12 : v } );
					}
				} ),
				el( c.SelectControl, {
					label: __( 'Yazı tipi', 'gun-sayac-geri-sayim' ),
					value: a.font,
					options: [
						{ label: __( 'Modern (sistem)', 'gun-sayac-geri-sayim' ), value: 'sistem' },
						{ label: __( 'Klasik (serif)', 'gun-sayac-geri-sayim' ), value: 'serif' },
						{ label: __( 'Dijital (mono)', 'gun-sayac-geri-sayim' ), value: 'mono' }
					],
					onChange: function ( v ) {
						set( { font: v } );
					}
				} ),
				el( c.SelectControl, {
					label: __( 'Yazı boyutu', 'gun-sayac-geri-sayim' ),
					value: a.size,
					options: [
						{ label: __( 'Küçük', 'gun-sayac-geri-sayim' ), value: 'kucuk' },
						{ label: __( 'Normal', 'gun-sayac-geri-sayim' ), value: 'normal' },
						{ label: __( 'Büyük', 'gun-sayac-geri-sayim' ), value: 'buyuk' }
					],
					onChange: function ( v ) {
						set( { size: v } );
					}
				} )
			),
			el(
				c.PanelBody,
				{ title: __( 'Renkler', 'gun-sayac-geri-sayim' ), initialOpen: false },
				el( c.SelectControl, {
					label: __( 'Temel tema', 'gun-sayac-geri-sayim' ),
					value: a.theme,
					options: [
						{ label: __( 'Koyu', 'gun-sayac-geri-sayim' ), value: 'koyu' },
						{ label: __( 'Açık', 'gun-sayac-geri-sayim' ), value: 'acik' }
					],
					onChange: function ( v ) {
						set( { theme: v } );
					}
				} ),
				el( ColorField, {
					label: __( 'Zemin', 'gun-sayac-geri-sayim' ),
					value: a.bg,
					onChange: function ( v ) {
						set( { bg: v } );
					}
				} ),
				el( ColorField, {
					label: __( 'Yazı', 'gun-sayac-geri-sayim' ),
					value: a.fg,
					onChange: function ( v ) {
						set( { fg: v } );
					}
				} ),
				el( ColorField, {
					label: __( 'Rakamlar ve vurgu', 'gun-sayac-geri-sayim' ),
					value: a.accent,
					onChange: function ( v ) {
						set( { accent: v } );
					}
				} )
			),
			el(
				c.PanelBody,
				{ title: __( 'İçerik', 'gun-sayac-geri-sayim' ), initialOpen: false },
				el( c.ToggleControl, {
					label: __( 'Başlığı göster', 'gun-sayac-geri-sayim' ),
					checked: a.showTitle,
					onChange: function ( v ) {
						set( { showTitle: v } );
					}
				} ),
				a.showTitle &&
					el( c.TextControl, {
						label: __( 'Özel başlık', 'gun-sayac-geri-sayim' ),
						help: __( 'Boş bırakılırsa etkinlik adı yazılır.', 'gun-sayac-geri-sayim' ),
						value: a.title,
						maxLength: 60,
						onChange: function ( v ) {
							set( { title: v } );
						}
					} ),
				el( c.ToggleControl, {
					label: __( 'Tarihi göster', 'gun-sayac-geri-sayim' ),
					checked: a.showDate,
					onChange: function ( v ) {
						set( { showDate: v } );
					}
				} ),
				! isList &&
					el( c.ToggleControl, {
						label: __( 'Saniyeyi göster', 'gun-sayac-geri-sayim' ),
						checked: a.seconds,
						onChange: function ( v ) {
							set( { seconds: v } );
						}
					} )
			)
		);

		return el(
			Fragment,
			null,
			inspector,
			el(
				'div',
				blockProps,
				el( Preview, { key: widget ? widget.src : 'yok', widget: widget, radius: a.radius } )
			)
		);
	}

	wp.blocks.registerBlockType( 'gunsayac/geri-sayim', {
		icon: ICON,
		edit: Edit,
		save: function () {
			return null;
		},
		transforms: {
			from: [
				{
					type: 'block',
					blocks: [ 'core/shortcode' ],
					isMatch: function ( attrs ) {
						return /\[gunsayac[\s\]]/.test( attrs.text || '' );
					},
					transform: function ( attrs ) {
						var m = wp.shortcode.next( 'gunsayac', attrs.text || '' );
						return wp.blocks.createBlock( 'gunsayac/geri-sayim', fromShortcode( m ? m.shortcode.attrs.named : {} ) );
					}
				},
				{
					type: 'shortcode',
					tag: 'gunsayac',
					transform: function ( attrs ) {
						return wp.blocks.createBlock( 'gunsayac/geri-sayim', fromShortcode( ( attrs && attrs.named ) || {} ) );
					}
				}
			],
			to: [
				{
					type: 'block',
					blocks: [ 'core/shortcode' ],
					transform: function ( attrs ) {
						var o = toOpts( attrs );
						if ( attrs.align ) {
							o.hizala = attrs.align;
						}
						return wp.blocks.createBlock( 'core/shortcode', { text: GS.shortcode( o ) } );
					}
				}
			]
		}
	} );
} )( window.wp, window.gunsayacGS );
