<?php
/**
 * Plugin Name:       Gün Sayaç Geri Sayım
 * Plugin URI:        https://gunsayac.com/wordpress-icin-geri-sayim
 * Description:       YKS, LGS, KPSS, bayram, tatil ve özel günler için canlı geri sayım. Blok düzenleyicide "Gün Sayaç" bloğu (canlı önizleme ve tasarım ayarları), kısa kod ve kenar çubuğu aracı. · Live countdowns for Turkish exams, holidays and special days.
 * Version:           1.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Author:            Gün Sayaç
 * Author URI:        https://gunsayac.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gun-sayac-geri-sayim
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GUNSAYAC_GS_VERSION', '1.2.0' );
define( 'GUNSAYAC_GS_BASE', 'https://gunsayac.com' );
// Kaynak bağlantısı varsayılanı. WordPress.org sürümünde kapalıdır; site yöneticisi ayarlardan açar.
define( 'GUNSAYAC_GS_CREDIT_DEFAULT', false );

/** Kaynak bağlantısı açık mı? */
function gunsayac_gs_credit_enabled() {
	$v = get_option( 'gunsayac_gs_credit', null );
	if ( $v === null || $v === false ) {
		return (bool) GUNSAYAC_GS_CREDIT_DEFAULT;
	}
	return $v === '1';
}

/** Varsayılan ayarlar (kısa kod adlarıyla). */
function gunsayac_gs_defaults() {
	return array(
		'etkinlik'      => 'yks',
		'liste'         => '0',
		'kategori'      => '',
		'adet'          => '5',
		'tema'          => 'koyu',
		'arka'          => '',
		'yazi_rengi'    => '',
		'vurgu'         => '',
		'koseler'       => '12',
		'yazi'          => 'sistem',
		'boyut'         => 'normal',
		'genislik'      => '420',
		'saniye'        => '1',
		'tarih'         => '1',
		'baslik_goster' => '1',
		'baslik'        => '',
		'hizala'        => '',
	);
}

/** "#AbC123" / "abc" → "abc123" ya da "" (geçersizse). */
function gunsayac_gs_hex( $v ) {
	$v = ltrim( trim( (string) $v ), '#' );
	if ( preg_match( '/^[0-9a-fA-F]{3}$/', $v ) ) {
		$v = $v[0] . $v[0] . $v[1] . $v[1] . $v[2] . $v[2];
	}
	return preg_match( '/^[0-9a-fA-F]{6}$/', $v ) ? strtolower( $v ) : '';
}

/**
 * Kısa kod, araç ve blok ayarlarını tek biçime getirir (Türkçe ve İngilizce adlar desteklenir).
 *
 * @param mixed $atts Ham ayarlar.
 * @return array
 */
function gunsayac_gs_normalize( $atts ) {
	$atts    = is_array( $atts ) ? $atts : array();
	$aliases = array(
		'event'      => 'etkinlik',
		'list'       => 'liste',
		'category'   => 'kategori',
		'count'      => 'adet',
		'theme'      => 'tema',
		'background' => 'arka',
		'bg'         => 'arka',
		'color'      => 'yazi_rengi',
		'text_color' => 'yazi_rengi',
		'accent'     => 'vurgu',
		'radius'     => 'koseler',
		'font'       => 'yazi',
		'size'       => 'boyut',
		'width'      => 'genislik',
		'seconds'    => 'saniye',
		'date'       => 'tarih',
		'show_title' => 'baslik_goster',
		'title'      => 'baslik',
		'align'      => 'hizala',
	);
	foreach ( $aliases as $en => $tr ) {
		if ( isset( $atts[ $en ] ) && ! isset( $atts[ $tr ] ) ) {
			$atts[ $tr ] = $atts[ $en ];
		}
	}
	$a = shortcode_atts( gunsayac_gs_defaults(), $atts, 'gunsayac' );
	foreach ( $a as $k => $v ) {
		$a[ $k ] = sanitize_text_field( (string) $v );
	}
	$bool = function ( $v ) {
		return in_array( strtolower( $v ), array( '0', 'false', 'hayir', 'hayır', 'no', 'off' ), true ) ? '0' : '1';
	};

	$a['etkinlik']      = preg_replace( '/[^a-z0-9-]/', '', strtolower( $a['etkinlik'] ) );
	$a['liste']         = in_array( strtolower( $a['liste'] ), array( '1', 'true', 'evet', 'yes', 'on' ), true ) ? '1' : '0';
	$a['kategori']      = trim( preg_replace( '/[^a-z0-9,-]/', '', strtolower( $a['kategori'] ) ), ',' );
	$a['adet']          = (string) max( 1, min( 12, (int) $a['adet'] ) );
	$a['tema']          = in_array( $a['tema'], array( 'acik', 'light', 'açık' ), true ) ? 'acik' : 'koyu';
	$a['arka']          = gunsayac_gs_hex( $a['arka'] );
	$a['yazi_rengi']    = gunsayac_gs_hex( $a['yazi_rengi'] );
	$a['vurgu']         = gunsayac_gs_hex( $a['vurgu'] );
	$a['koseler']       = (string) max( 0, min( 32, (int) $a['koseler'] ) );
	$a['yazi']          = in_array( $a['yazi'], array( 'serif', 'mono' ), true ) ? $a['yazi'] : 'sistem';
	$a['boyut']         = in_array( $a['boyut'], array( 'kucuk', 'k', 'small' ), true ) ? 'kucuk' : ( in_array( $a['boyut'], array( 'buyuk', 'b', 'large' ), true ) ? 'buyuk' : 'normal' );
	$a['genislik']      = (string) max( 200, min( 1200, (int) $a['genislik'] ) );
	$a['saniye']        = $bool( $a['saniye'] );
	$a['tarih']         = $bool( $a['tarih'] );
	$a['baslik_goster'] = $bool( $a['baslik_goster'] );
	$a['baslik']        = function_exists( 'mb_substr' ) ? mb_substr( $a['baslik'], 0, 60 ) : substr( $a['baslik'], 0, 60 );
	$a['hizala']        = in_array( $a['hizala'], array( 'left', 'center', 'right', 'sol', 'orta', 'sag' ), true ) ? $a['hizala'] : '';
	return $a;
}

/**
 * Normalleştirilmiş ayarlardan iframe adresini ve yaklaşık yüksekliği üretir.
 * Aynı mantık js/gunsayac-common.js içinde de vardır (düzenleyici önizlemesi için).
 *
 * @param array $a Normalleştirilmiş ayarlar.
 * @return array|null array( src, height, href, text ) ya da etkinlik yoksa null.
 */
function gunsayac_gs_widget_url( array $a ) {
	$q = array();
	if ( $a['tema'] === 'acik' ) {
		$q['tema'] = 'acik';
	}
	foreach ( array(
		'arka'       => 'bg',
		'yazi_rengi' => 'fg',
		'vurgu'      => 'ac',
	) as $k => $p ) {
		if ( $a[ $k ] !== '' ) {
			$q[ $p ] = $a[ $k ];
		}
	}
	if ( $a['koseler'] !== '12' ) {
		$q['koseler'] = $a['koseler'];
	}
	if ( $a['yazi'] !== 'sistem' ) {
		$q['yazi'] = $a['yazi'];
	}
	if ( $a['boyut'] !== 'normal' ) {
		$q['boyut'] = $a['boyut'] === 'kucuk' ? 'k' : 'b';
	}
	if ( $a['tarih'] === '0' ) {
		$q['tarih'] = '0';
	}
	if ( $a['baslik_goster'] === '0' ) {
		$q['bt'] = '0';
	}
	if ( $a['baslik'] !== '' ) {
		$q['baslik'] = $a['baslik'];
	}

	if ( $a['liste'] === '1' ) {
		if ( $a['kategori'] !== '' ) {
			$q['kategori'] = $a['kategori'];
		}
		$q['adet'] = $a['adet'];
		return array(
			'src'    => GUNSAYAC_GS_BASE . '/widget-liste?' . http_build_query( $q ),
			'height' => 90 + 58 * (int) $a['adet'],
			'href'   => GUNSAYAC_GS_BASE . '/takvim',
			'text'   => __( 'Özel günler takvimi', 'gun-sayac-geri-sayim' ),
		);
	}
	if ( $a['etkinlik'] === '' ) {
		return null;
	}
	if ( $a['saniye'] === '0' ) {
		$q['sn'] = '0';
	}
	return array(
		'src'    => GUNSAYAC_GS_BASE . '/widget/' . $a['etkinlik'] . ( $q ? '?' . http_build_query( $q ) : '' ),
		'height' => 190,
		'href'   => GUNSAYAC_GS_BASE . '/' . $a['etkinlik'] . '-kac-gun-kaldi',
		'text'   => __( 'Kaç gün kaldı? Canlı geri sayım', 'gun-sayac-geri-sayim' ),
	);
}

/**
 * Sayaç HTML'i üretir. Kısa kod, araç ve blok aynı işlevi kullanır.
 *
 * @param array  $a          Normalleştirilmiş ayarlar.
 * @param string $wrapper    Sarmalayıcı öznitelikleri (blokta get_block_wrapper_attributes çıktısı).
 * @return string
 */
function gunsayac_gs_render( array $a, $wrapper = '' ) {
	$w = gunsayac_gs_widget_url( $a );
	if ( ! $w ) {
		return '';
	}
	gunsayac_gs_enqueue_front();

	$width = (int) $a['genislik'];
	$style = 'max-width:' . $width . 'px;';
	if ( in_array( $a['hizala'], array( 'center', 'orta' ), true ) ) {
		$style .= 'margin-left:auto;margin-right:auto;';
	} elseif ( in_array( $a['hizala'], array( 'right', 'sag' ), true ) ) {
		$style .= 'margin-left:auto;';
	}
	if ( $wrapper === '' ) {
		$wrapper = 'class="gunsayac-gs"';
	}

	$html = '<div ' . $wrapper . ' style="' . esc_attr( $style ) . '"><iframe class="gunsayac-gs-frame" src="' . esc_url( $w['src'] ) . '" width="100%" height="' . (int) $w['height']
		. '" style="border:0;display:block;width:100%;border-radius:' . (int) $a['koseler'] . 'px" loading="lazy" title="' . esc_attr( $w['text'] ) . '"></iframe>';
	if ( gunsayac_gs_credit_enabled() ) {
		$html .= '<p style="font-size:12px;margin:4px 0 0"><a href="' . esc_url( $w['href'] ) . '">' . esc_html( $w['text'] ) . '</a> – <a href="' . esc_url( GUNSAYAC_GS_BASE . '/' ) . '">Gün Sayaç</a></p>';
	}
	return $html . '</div>';
}

/** Sayaç çıktısında izin verilen HTML (wp_kses için). */
function gunsayac_gs_allowed_html() {
	return array(
		'div'    => array(
			'class' => true,
			'style' => true,
			'id'    => true,
		),
		'iframe' => array(
			'class'   => true,
			'src'     => true,
			'width'   => true,
			'height'  => true,
			'style'   => true,
			'loading' => true,
			'title'   => true,
		),
		'p'      => array( 'style' => true ),
		'a'      => array( 'href' => true ),
	);
}

/** Sayaç yüksekliğini içeriğe göre ayarlayan küçük betik (yalnız sayaç olan sayfalarda). */
function gunsayac_gs_enqueue_front() {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_script( 'gunsayac-gs-front', plugins_url( 'js/gunsayac-front.js', __FILE__ ), array(), GUNSAYAC_GS_VERSION, true );
}

/* ------------------------------------------------------------------ Kısa kod */

function gunsayac_gs_shortcode( $atts ) {
	return gunsayac_gs_render( gunsayac_gs_normalize( $atts ) );
}
add_shortcode( 'gunsayac', 'gunsayac_gs_shortcode' );

/* ------------------------------------------------------------------ Etkinlik listesi (gunsayac.com API, önbellekli) */

/**
 * gunsayac.com'daki etkinlik ve kategori listesi. 12 saat önbellekte tutulur.
 *
 * @return array array( 'events' => [ {slug,name,category,categoryName} ], 'categories' => [ {slug,name} ] )
 */
function gunsayac_gs_catalog() {
	$cached = get_transient( 'gunsayac_gs_catalog' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$out  = array(
		'events'     => array(),
		'categories' => array(),
	);
	$args = array(
		'timeout'    => 8,
		'user-agent' => 'GunSayacWP/' . GUNSAYAC_GS_VERSION . '; ' . home_url( '/' ),
	);
	$cats = wp_remote_get( GUNSAYAC_GS_BASE . '/api/kategoriler', $args );
	$evs  = wp_remote_get( GUNSAYAC_GS_BASE . '/api/etkinlikler?limit=200', $args );
	if ( ! is_wp_error( $cats ) && 200 === (int) wp_remote_retrieve_response_code( $cats ) ) {
		$d = json_decode( wp_remote_retrieve_body( $cats ), true );
		foreach ( ( isset( $d['items'] ) && is_array( $d['items'] ) ) ? $d['items'] : array() as $c ) {
			if ( isset( $c['slug'], $c['name'] ) && ! empty( $c['count'] ) ) {
				$out['categories'][] = array(
					'slug' => sanitize_title( $c['slug'] ),
					'name' => sanitize_text_field( $c['name'] ),
				);
			}
		}
	}
	if ( ! is_wp_error( $evs ) && 200 === (int) wp_remote_retrieve_response_code( $evs ) ) {
		$d = json_decode( wp_remote_retrieve_body( $evs ), true );
		foreach ( ( isset( $d['items'] ) && is_array( $d['items'] ) ) ? $d['items'] : array() as $e ) {
			if ( ! isset( $e['slug'], $e['name'] ) ) {
				continue;
			}
			$out['events'][] = array(
				'slug'         => sanitize_title( $e['slug'] ),
				'name'         => sanitize_text_field( $e['name'] ),
				'category'     => isset( $e['category']['slug'] ) ? sanitize_title( $e['category']['slug'] ) : '',
				'categoryName' => isset( $e['category']['name'] ) ? sanitize_text_field( $e['category']['name'] ) : '',
			);
		}
	}
	// Başarısızsa 10 dakika sonra yeniden dene.
	set_transient( 'gunsayac_gs_catalog', $out, $out['events'] ? 12 * HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	return $out;
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'gunsayac/v1',
			'/katalog',
			array(
				'methods'             => 'GET',
				'callback'            => function () {
					return rest_ensure_response( gunsayac_gs_catalog() );
				},
				'permission_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
);

/* ------------------------------------------------------------------ Blok */

add_action(
	'init',
	function () {
		wp_register_script( 'gunsayac-gs-common', plugins_url( 'js/gunsayac-common.js', __FILE__ ), array(), GUNSAYAC_GS_VERSION, true );
		if ( function_exists( 'register_block_type' ) ) {
			register_block_type(
				__DIR__ . '/block',
				array( 'render_callback' => 'gunsayac_gs_render_block' )
			);
		}
	}
);

/**
 * Blok ayarlarını (camelCase) kısa kod ayarlarına çevirip çizer.
 *
 * @param array $b Blok öznitelikleri.
 * @return string
 */
function gunsayac_gs_render_block( $b ) {
	$b    = is_array( $b ) ? $b : array();
	$get  = function ( $k, $d ) use ( $b ) {
		return isset( $b[ $k ] ) ? $b[ $k ] : $d;
	};
	$cats = $get( 'categories', array() );
	$a    = gunsayac_gs_normalize(
		array(
			'etkinlik'      => $get( 'event', 'yks' ),
			'liste'         => $get( 'mode', 'single' ) === 'list' ? '1' : '0',
			'kategori'      => is_array( $cats ) ? implode( ',', $cats ) : '',
			'adet'          => $get( 'count', 5 ),
			'tema'          => $get( 'theme', 'koyu' ),
			'arka'          => $get( 'bg', '' ),
			'yazi_rengi'    => $get( 'fg', '' ),
			'vurgu'         => $get( 'accent', '' ),
			'koseler'       => $get( 'radius', 12 ),
			'yazi'          => $get( 'font', 'sistem' ),
			'boyut'         => $get( 'size', 'normal' ),
			'genislik'      => $get( 'width', 420 ),
			'saniye'        => $get( 'seconds', true ) ? '1' : '0',
			'tarih'         => $get( 'showDate', true ) ? '1' : '0',
			'baslik_goster' => $get( 'showTitle', true ) ? '1' : '0',
			'baslik'        => $get( 'title', '' ),
			'hizala'        => $get( 'align', '' ),
		)
	);
	$wrapper = function_exists( 'get_block_wrapper_attributes' ) ? get_block_wrapper_attributes( array( 'class' => 'gunsayac-gs' ) ) : 'class="gunsayac-gs"';
	return gunsayac_gs_render( $a, $wrapper );
}

/* ------------------------------------------------------------------ Kenar çubuğu aracı (klasik) */

class Gunsayac_GS_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'gunsayac_gs_widget',
			__( 'Gün Sayaç: Geri Sayım', 'gun-sayac-geri-sayim' ),
			array( 'description' => __( 'YKS, LGS, bayram ve özel günler için canlı geri sayım.', 'gun-sayac-geri-sayim' ) )
		);
	}

	private function fields() {
		return array(
			'title'    => '',
			'etkinlik' => 'yks',
			'liste'    => '',
			'kategori' => '',
			'adet'     => '5',
			'tema'     => 'koyu',
			'vurgu'    => '',
			'saniye'   => '1',
			'tarih'    => '1',
		);
	}

	public function widget( $args, $instance ) {
		$f   = wp_parse_args( (array) $instance, $this->fields() );
		$out = gunsayac_gs_render(
			gunsayac_gs_normalize(
				array(
					'etkinlik' => $f['etkinlik'],
					'liste'    => ! empty( $f['liste'] ) ? '1' : '0',
					'kategori' => $f['kategori'],
					'adet'     => $f['adet'],
					'tema'     => $f['tema'],
					'vurgu'    => $f['vurgu'],
					'saniye'   => $f['saniye'] ? '1' : '0',
					'tarih'    => $f['tarih'] ? '1' : '0',
					'genislik' => '900',
				)
			)
		);
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tema tarafından sağlanır
		if ( $f['title'] !== '' ) {
			echo $args['before_title'] . esc_html( $f['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo wp_kses( $out, gunsayac_gs_allowed_html() );
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$f   = wp_parse_args( (array) $instance, $this->fields() );
		$cat = gunsayac_gs_catalog();

		printf(
			'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="text" value="%4$s"></p>',
			esc_attr( $this->get_field_id( 'title' ) ),
			esc_html__( 'Başlık (isteğe bağlı)', 'gun-sayac-geri-sayim' ),
			esc_attr( $this->get_field_name( 'title' ) ),
			esc_attr( $f['title'] )
		);
		echo '<p><label for="' . esc_attr( $this->get_field_id( 'etkinlik' ) ) . '">' . esc_html__( 'Etkinlik', 'gun-sayac-geri-sayim' ) . '</label>';
		gunsayac_gs_event_select( $this->get_field_id( 'etkinlik' ), $this->get_field_name( 'etkinlik' ), $f['etkinlik'], $cat, 'widefat' );
		echo '</p>';
		printf(
			'<p><input id="%1$s" name="%2$s" type="checkbox" value="1" %3$s> <label for="%1$s">%4$s</label></p>',
			esc_attr( $this->get_field_id( 'liste' ) ),
			esc_attr( $this->get_field_name( 'liste' ) ),
			checked( ! empty( $f['liste'] ), true, false ),
			esc_html__( 'Tek sayaç yerine yaklaşan günler listesi göster', 'gun-sayac-geri-sayim' )
		);
		printf(
			'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="text" value="%4$s" placeholder="sinavlar,tatiller"></p>',
			esc_attr( $this->get_field_id( 'kategori' ) ),
			esc_html__( 'Liste kategorileri (boşsa hepsi)', 'gun-sayac-geri-sayim' ),
			esc_attr( $this->get_field_name( 'kategori' ) ),
			esc_attr( $f['kategori'] )
		);
		printf(
			'<p><label for="%1$s">%2$s</label> <input id="%1$s" name="%3$s" type="number" min="1" max="12" value="%4$s" style="width:64px"></p>',
			esc_attr( $this->get_field_id( 'adet' ) ),
			esc_html__( 'Listede kaç gün', 'gun-sayac-geri-sayim' ),
			esc_attr( $this->get_field_name( 'adet' ) ),
			esc_attr( $f['adet'] )
		);
		printf(
			'<p><label for="%1$s">%2$s</label> <select id="%1$s" name="%3$s"><option value="koyu" %4$s>%5$s</option><option value="acik" %6$s>%7$s</option></select></p>',
			esc_attr( $this->get_field_id( 'tema' ) ),
			esc_html__( 'Tema', 'gun-sayac-geri-sayim' ),
			esc_attr( $this->get_field_name( 'tema' ) ),
			selected( $f['tema'], 'koyu', false ),
			esc_html__( 'Koyu', 'gun-sayac-geri-sayim' ),
			selected( $f['tema'], 'acik', false ),
			esc_html__( 'Açık', 'gun-sayac-geri-sayim' )
		);
		printf(
			'<p><label for="%1$s">%2$s</label> <input id="%1$s" name="%3$s" type="color" value="%4$s"> <small>%5$s</small></p>',
			esc_attr( $this->get_field_id( 'vurgu' ) ),
			esc_html__( 'Vurgu rengi', 'gun-sayac-geri-sayim' ),
			esc_attr( $this->get_field_name( 'vurgu' ) ),
			esc_attr( $f['vurgu'] !== '' ? '#' . gunsayac_gs_hex( $f['vurgu'] ) : ( $f['tema'] === 'acik' ? '#9a5a10' : '#f6d05c' ) ),
			esc_html__( '(rakamların rengi)', 'gun-sayac-geri-sayim' )
		);
		foreach ( array(
			'saniye' => __( 'Saniyeyi göster', 'gun-sayac-geri-sayim' ),
			'tarih'  => __( 'Tarihi göster', 'gun-sayac-geri-sayim' ),
		) as $k => $label ) {
			printf(
				'<p><input type="hidden" name="%2$s" value="0"><input id="%1$s" name="%2$s" type="checkbox" value="1" %3$s> <label for="%1$s">%4$s</label></p>',
				esc_attr( $this->get_field_id( $k ) ),
				esc_attr( $this->get_field_name( $k ) ),
				checked( ! empty( $f[ $k ] ), true, false ),
				esc_html( $label )
			);
		}
		echo '<p class="description">' . wp_kses(
			sprintf(
				/* translators: %s: settings page link */
				__( 'Renk, köşe ve yazı tipi gibi tüm seçenekler için blok düzenleyicide “Gün Sayaç” bloğunu ya da %s sayfasını kullanın.', 'gun-sayac-geri-sayim' ),
				'<a href="' . esc_url( admin_url( 'options-general.php?page=gunsayac-gs' ) ) . '">' . esc_html__( 'Ayarlar → Gün Sayaç', 'gun-sayac-geri-sayim' ) . '</a>'
			),
			array( 'a' => array( 'href' => true ) )
		) . '</p>';
		return '';
	}

	public function update( $new, $old ) {
		$o = array();
		foreach ( array( 'title', 'etkinlik', 'kategori', 'adet', 'tema' ) as $k ) {
			$o[ $k ] = isset( $new[ $k ] ) ? sanitize_text_field( $new[ $k ] ) : '';
		}
		$o['vurgu']  = isset( $new['vurgu'] ) ? gunsayac_gs_hex( $new['vurgu'] ) : '';
		$o['liste']  = ! empty( $new['liste'] ) ? '1' : '';
		$o['saniye'] = ! empty( $new['saniye'] ) ? '1' : '';
		$o['tarih']  = ! empty( $new['tarih'] ) ? '1' : '';
		return $o;
	}
}
add_action(
	'widgets_init',
	function () {
		register_widget( 'Gunsayac_GS_Widget' );
	}
);

/**
 * Kategorilere göre gruplanmış etkinlik seçim kutusu. Liste alınamazsa metin kutusu gösterir.
 *
 * @param string $id       Alan kimliği.
 * @param string $name     Alan adı.
 * @param string $value    Seçili slug.
 * @param array  $cat      gunsayac_gs_catalog() çıktısı.
 * @param string $class    CSS sınıfı.
 */
function gunsayac_gs_event_select( $id, $name, $value, $cat, $class = '' ) {
	if ( empty( $cat['events'] ) ) {
		printf( '<input class="%1$s" id="%2$s" name="%3$s" type="text" value="%4$s" placeholder="yks">', esc_attr( $class ), esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
		return;
	}
	$groups = array();
	$found  = false;
	foreach ( $cat['events'] as $e ) {
		$groups[ $e['categoryName'] !== '' ? $e['categoryName'] : __( 'Diğer', 'gun-sayac-geri-sayim' ) ][] = $e;
		$found = $found || $e['slug'] === $value;
	}
	printf( '<select class="%1$s" id="%2$s" name="%3$s">', esc_attr( $class ), esc_attr( $id ), esc_attr( $name ) );
	if ( ! $found && $value !== '' ) {
		printf( '<option value="%1$s" selected>%1$s</option>', esc_attr( $value ) );
	}
	foreach ( $groups as $g => $list ) {
		echo '<optgroup label="' . esc_attr( $g ) . '">';
		foreach ( $list as $e ) {
			printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $e['slug'] ), selected( $value, $e['slug'], false ), esc_html( $e['name'] ) );
		}
		echo '</optgroup>';
	}
	echo '</select>';
}

/* ------------------------------------------------------------------ Ayarlar → Gün Sayaç (kod oluşturucu) */

add_action(
	'admin_init',
	function () {
		register_setting(
			'gunsayac_gs',
			'gunsayac_gs_credit',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					return $v === '1' ? '1' : '0';
				},
				'default'           => GUNSAYAC_GS_CREDIT_DEFAULT ? '1' : '0',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Gün Sayaç', 'gun-sayac-geri-sayim' ), __( 'Gün Sayaç', 'gun-sayac-geri-sayim' ), 'manage_options', 'gunsayac-gs', 'gunsayac_gs_settings_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( $hook !== 'settings_page_gunsayac-gs' ) {
			return;
		}
		wp_enqueue_style( 'gunsayac-gs-admin', plugins_url( 'js/gunsayac-admin.css', __FILE__ ), array(), GUNSAYAC_GS_VERSION );
		wp_enqueue_script( 'gunsayac-gs-admin', plugins_url( 'js/gunsayac-admin.js', __FILE__ ), array( 'gunsayac-gs-common' ), GUNSAYAC_GS_VERSION, true );
	}
);

function gunsayac_gs_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$cat = gunsayac_gs_catalog();
	$d   = gunsayac_gs_defaults();
	?>
	<div class="wrap gsa">
		<h1><?php esc_html_e( 'Gün Sayaç Geri Sayım', 'gun-sayac-geri-sayim' ); ?></h1>
		<p class="gsa-lead"><?php esc_html_e( 'Blok düzenleyicide “+” → “Gün Sayaç” bloğunu ekleyin; tüm ayarlar sağ panelde, önizleme sayfanın içinde. Klasik düzenleyici, sayfa oluşturucu (Elementor vb.) ya da başka bir yer için aşağıdan sayacınızı tasarlayıp kısa kodu kopyalayın.', 'gun-sayac-geri-sayim' ); ?></p>

		<div class="gsa-grid" id="gsa-builder" data-base="<?php echo esc_attr( GUNSAYAC_GS_BASE ); ?>">
			<div class="gsa-card gsa-form">
				<h2><?php esc_html_e( 'Sayacı tasarla', 'gun-sayac-geri-sayim' ); ?></h2>

				<div class="gsa-row">
					<span class="gsa-label"><?php esc_html_e( 'Tür', 'gun-sayac-geri-sayim' ); ?></span>
					<label><input type="radio" name="gsa-mode" value="single" checked> <?php esc_html_e( 'Tek sayaç', 'gun-sayac-geri-sayim' ); ?></label>
					<label><input type="radio" name="gsa-mode" value="list"> <?php esc_html_e( 'Yaklaşan günler listesi', 'gun-sayac-geri-sayim' ); ?></label>
				</div>

				<div class="gsa-row" data-show="single">
					<label class="gsa-label" for="gsa-etkinlik"><?php esc_html_e( 'Etkinlik', 'gun-sayac-geri-sayim' ); ?></label>
					<?php gunsayac_gs_event_select( 'gsa-etkinlik', 'gsa-etkinlik', $d['etkinlik'], $cat ); ?>
				</div>

				<div class="gsa-row" data-show="list">
					<span class="gsa-label"><?php esc_html_e( 'Kategoriler', 'gun-sayac-geri-sayim' ); ?></span>
					<span class="gsa-checks">
					<?php foreach ( $cat['categories'] as $c ) : ?>
						<label><input type="checkbox" name="gsa-kategori" value="<?php echo esc_attr( $c['slug'] ); ?>"> <?php echo esc_html( $c['name'] ); ?></label>
					<?php endforeach; ?>
					<?php if ( ! $cat['categories'] ) : ?>
						<input type="text" id="gsa-kategori-text" placeholder="sinavlar,tatiller">
					<?php endif; ?>
					</span>
				</div>
				<div class="gsa-row" data-show="list">
					<label class="gsa-label" for="gsa-adet"><?php esc_html_e( 'Kaç gün', 'gun-sayac-geri-sayim' ); ?></label>
					<input type="range" id="gsa-adet" min="1" max="12" value="5"> <output for="gsa-adet">5</output>
				</div>

				<div class="gsa-row">
					<span class="gsa-label"><?php esc_html_e( 'Hazır görünüm', 'gun-sayac-geri-sayim' ); ?></span>
					<span class="gsa-presets" id="gsa-presets"></span>
				</div>
				<div class="gsa-row">
					<span class="gsa-label"><?php esc_html_e( 'Renkler', 'gun-sayac-geri-sayim' ); ?></span>
					<label class="gsa-color"><input type="color" id="gsa-arka"> <?php esc_html_e( 'Zemin', 'gun-sayac-geri-sayim' ); ?></label>
					<label class="gsa-color"><input type="color" id="gsa-yazi_rengi"> <?php esc_html_e( 'Yazı', 'gun-sayac-geri-sayim' ); ?></label>
					<label class="gsa-color"><input type="color" id="gsa-vurgu"> <?php esc_html_e( 'Rakamlar', 'gun-sayac-geri-sayim' ); ?></label>
				</div>
				<div class="gsa-row">
					<label class="gsa-label" for="gsa-koseler"><?php esc_html_e( 'Köşeler', 'gun-sayac-geri-sayim' ); ?></label>
					<input type="range" id="gsa-koseler" min="0" max="32" value="12"> <output for="gsa-koseler">12</output>
				</div>
				<div class="gsa-row">
					<label class="gsa-label" for="gsa-yazi"><?php esc_html_e( 'Yazı tipi', 'gun-sayac-geri-sayim' ); ?></label>
					<select id="gsa-yazi">
						<option value="sistem"><?php esc_html_e( 'Modern (sistem)', 'gun-sayac-geri-sayim' ); ?></option>
						<option value="serif"><?php esc_html_e( 'Klasik (serif)', 'gun-sayac-geri-sayim' ); ?></option>
						<option value="mono"><?php esc_html_e( 'Dijital (mono)', 'gun-sayac-geri-sayim' ); ?></option>
					</select>
				</div>
				<div class="gsa-row">
					<label class="gsa-label" for="gsa-boyut"><?php esc_html_e( 'Yazı boyutu', 'gun-sayac-geri-sayim' ); ?></label>
					<select id="gsa-boyut">
						<option value="kucuk"><?php esc_html_e( 'Küçük', 'gun-sayac-geri-sayim' ); ?></option>
						<option value="normal" selected><?php esc_html_e( 'Normal', 'gun-sayac-geri-sayim' ); ?></option>
						<option value="buyuk"><?php esc_html_e( 'Büyük', 'gun-sayac-geri-sayim' ); ?></option>
					</select>
				</div>
				<div class="gsa-row">
					<label class="gsa-label" for="gsa-genislik"><?php esc_html_e( 'En fazla genişlik', 'gun-sayac-geri-sayim' ); ?></label>
					<input type="range" id="gsa-genislik" min="200" max="900" step="10" value="420"> <output for="gsa-genislik">420</output> px
				</div>
				<div class="gsa-row">
					<span class="gsa-label"><?php esc_html_e( 'Göster', 'gun-sayac-geri-sayim' ); ?></span>
					<label><input type="checkbox" id="gsa-baslik_goster" checked> <?php esc_html_e( 'Başlık', 'gun-sayac-geri-sayim' ); ?></label>
					<label><input type="checkbox" id="gsa-tarih" checked> <?php esc_html_e( 'Tarih', 'gun-sayac-geri-sayim' ); ?></label>
					<label data-show="single"><input type="checkbox" id="gsa-saniye" checked> <?php esc_html_e( 'Saniye', 'gun-sayac-geri-sayim' ); ?></label>
				</div>
				<div class="gsa-row">
					<label class="gsa-label" for="gsa-baslik"><?php esc_html_e( 'Özel başlık', 'gun-sayac-geri-sayim' ); ?></label>
					<input type="text" id="gsa-baslik" maxlength="60" placeholder="<?php esc_attr_e( 'Boşsa etkinlik adı', 'gun-sayac-geri-sayim' ); ?>">
				</div>
			</div>

			<div class="gsa-side">
				<div class="gsa-card">
					<h2><?php esc_html_e( 'Önizleme', 'gun-sayac-geri-sayim' ); ?></h2>
					<div class="gsa-preview"><div class="gsa-frame-wrap"><iframe id="gsa-frame" title="<?php esc_attr_e( 'Sayaç önizlemesi', 'gun-sayac-geri-sayim' ); ?>" src="about:blank" width="100%" height="190"></iframe></div></div>
				</div>
				<div class="gsa-card">
					<h2><?php esc_html_e( 'Kısa kod', 'gun-sayac-geri-sayim' ); ?></h2>
					<textarea id="gsa-code" readonly rows="3"></textarea>
					<p><button type="button" class="button button-primary" id="gsa-copy"><?php esc_html_e( 'Kısa kodu kopyala', 'gun-sayac-geri-sayim' ); ?></button> <span id="gsa-copied" class="gsa-ok" hidden><?php esc_html_e( 'Kopyalandı', 'gun-sayac-geri-sayim' ); ?></span></p>
					<p class="description"><?php esc_html_e( 'Yazıya, sayfaya, “Kısa kod” bloğuna ya da sayfa oluşturucunun kısa kod alanına yapıştırın.', 'gun-sayac-geri-sayim' ); ?></p>
				</div>
			</div>
		</div>

		<div class="gsa-card gsa-settings">
			<h2><?php esc_html_e( 'Ayarlar', 'gun-sayac-geri-sayim' ); ?></h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'gunsayac_gs' ); ?>
				<input type="hidden" name="gunsayac_gs_credit" value="0">
				<p><label><input type="checkbox" name="gunsayac_gs_credit" value="1" <?php checked( gunsayac_gs_credit_enabled() ); ?>>
					<?php esc_html_e( 'Sayacın altında küçük bir “Gün Sayaç” kaynak bağlantısı göster (isteğe bağlı; projeye destek olur).', 'gun-sayac-geri-sayim' ); ?></label></p>
				<?php submit_button( null, 'secondary', 'submit', false ); ?>
			</form>
			<p class="description">
			<?php
			/* translators: %s: link */
			printf( esc_html__( 'Tarihler %s üzerinde resmî kaynaklardan (ÖSYM, MEB, Diyanet) güncellenir; sayacınız kendiliğinden yeni tarihi gösterir.', 'gun-sayac-geri-sayim' ), '<a href="' . esc_url( GUNSAYAC_GS_BASE . '/' ) . '" target="_blank" rel="noopener">gunsayac.com</a>' );
			?>
			</p>
		</div>
	</div>
	<?php
}

/** Eklentiler listesinde "Sayaç oluştur" bağlantısı. */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=gunsayac-gs' ) ) . '">' . esc_html__( 'Sayaç oluştur', 'gun-sayac-geri-sayim' ) . '</a>' );
		return $links;
	}
);
