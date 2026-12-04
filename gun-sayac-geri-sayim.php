<?php
/**
 * Plugin Name:       Gün Sayaç Geri Sayım
 * Plugin URI:        https://gunsayac.com/wordpress-icin-geri-sayim
 * Description:       Live countdowns for Turkish exams (YKS, LGS, KPSS), holidays and special days. Shortcode: [gunsayac etkinlik="yks"] · Canlı geri sayım: YKS, LGS, bayram, tatil ve özel günler.
 * Version:           1.1.0
 * Requires at least: 5.0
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

define( 'GUNSAYAC_GS_VERSION', '1.1.0' );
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

/**
 * Sayaç HTML'i üretir. Kısa kod, araç (widget) ve blok aynı işlevi kullanır.
 *
 * @param array $a Normalleştirilmiş ayarlar.
 * @return string
 */
function gunsayac_gs_render( array $a ) {
	$query = array();
	if ( $a['tema'] === 'acik' ) {
		$query['tema'] = 'acik';
	}
	if ( $a['saniye'] === '0' ) {
		$query['sn'] = '0';
	}
	if ( $a['baslik'] !== '' ) {
		$query['baslik'] = $a['baslik'];
	}
	$width = max( 200, min( 900, (int) $a['genislik'] ) );

	if ( $a['liste'] === '1' ) {
		$kat = preg_replace( '/[^a-z0-9,-]/', '', strtolower( $a['kategori'] ) );
		if ( $kat !== '' ) {
			$query['kategori'] = $kat;
		}
		$query['adet'] = max( 1, min( 12, (int) $a['adet'] ) );
		$src           = GUNSAYAC_GS_BASE . '/widget-liste?' . http_build_query( $query );
		$height        = 80 + 60 * (int) $query['adet'];
		$href          = GUNSAYAC_GS_BASE . '/takvim';
		$text          = __( 'Özel günler takvimi', 'gun-sayac-geri-sayim' );
	} else {
		$slug = preg_replace( '/[^a-z0-9-]/', '', strtolower( $a['etkinlik'] ) );
		if ( $slug === '' ) {
			return '';
		}
		$src    = GUNSAYAC_GS_BASE . '/widget/' . $slug . ( $query ? '?' . http_build_query( $query ) : '' );
		$height = 190;
		$href   = GUNSAYAC_GS_BASE . '/' . $slug . '-kac-gun-kaldi';
		$text   = __( 'Kaç gün kaldı? Canlı geri sayım', 'gun-sayac-geri-sayim' );
	}

	$html = '<div class="gunsayac-gs"><iframe src="' . esc_url( $src ) . '" width="100%" height="' . (int) $height
		. '" style="border:0;max-width:' . (int) $width . 'px;border-radius:12px" loading="lazy" title="' . esc_attr( $text ) . '"></iframe>';
	if ( gunsayac_gs_credit_enabled() ) {
		$html .= '<p style="font-size:12px"><a href="' . esc_url( $href ) . '">' . esc_html( $text ) . '</a> – <a href="' . esc_url( GUNSAYAC_GS_BASE . '/' ) . '">Gün Sayaç</a></p>';
	}
	return $html . '</div>';
}

/** Sayaç çıktısında izin verilen HTML (wp_kses için). */
function gunsayac_gs_allowed_html() {
	return array(
		'div'    => array( 'class' => true ),
		'iframe' => array(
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

/** Kısa kod ve araç ayarlarını tek biçime getirir (Türkçe ve İngilizce adlar desteklenir). */
function gunsayac_gs_normalize( $atts ) {
	$atts    = is_array( $atts ) ? $atts : array();
	$aliases = array(
		'event'    => 'etkinlik',
		'list'     => 'liste',
		'category' => 'kategori',
		'count'    => 'adet',
		'theme'    => 'tema',
		'width'    => 'genislik',
		'seconds'  => 'saniye',
		'title'    => 'baslik',
	);
	foreach ( $aliases as $en => $tr ) {
		if ( isset( $atts[ $en ] ) && ! isset( $atts[ $tr ] ) ) {
			$atts[ $tr ] = $atts[ $en ];
		}
	}
	$a = shortcode_atts(
		array(
			'etkinlik' => 'yks',
			'liste'    => '0',
			'kategori' => '',
			'adet'     => '5',
			'tema'     => 'koyu',
			'genislik' => '420',
			'saniye'   => '1',
			'baslik'   => '',
		),
		$atts,
		'gunsayac'
	);
	if ( $a['tema'] === 'light' ) {
		$a['tema'] = 'acik';
	}
	foreach ( $a as $k => $v ) {
		$a[ $k ] = sanitize_text_field( (string) $v );
	}
	return $a;
}

function gunsayac_gs_shortcode( $atts ) {
	return gunsayac_gs_render( gunsayac_gs_normalize( $atts ) );
}
add_shortcode( 'gunsayac', 'gunsayac_gs_shortcode' );

/** Kenar çubuğu aracı (Görünüm → Araçlar). */
class Gunsayac_GS_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'gunsayac_gs_widget',
			__( 'Gün Sayaç: Geri Sayım', 'gun-sayac-geri-sayim' ),
			array( 'description' => __( 'YKS, LGS, bayram ve özel günler için canlı geri sayım.', 'gun-sayac-geri-sayim' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		$out   = gunsayac_gs_render(
			gunsayac_gs_normalize(
				array(
					'etkinlik' => isset( $instance['etkinlik'] ) ? $instance['etkinlik'] : 'yks',
					'liste'    => ! empty( $instance['liste'] ) ? '1' : '0',
					'kategori' => isset( $instance['kategori'] ) ? $instance['kategori'] : '',
					'adet'     => isset( $instance['adet'] ) ? $instance['adet'] : '5',
					'tema'     => isset( $instance['tema'] ) ? $instance['tema'] : 'koyu',
				)
			)
		);
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tema tarafından sağlanır
		if ( $title !== '' ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo wp_kses( $out, gunsayac_gs_allowed_html() );
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$f      = wp_parse_args(
			(array) $instance,
			array(
				'title'    => '',
				'etkinlik' => 'yks',
				'liste'    => '',
				'kategori' => '',
				'adet'     => '5',
				'tema'     => 'koyu',
			)
		);
		$fields = array(
			'title'    => __( 'Başlık', 'gun-sayac-geri-sayim' ),
			'etkinlik' => __( 'Etkinlik (ör. yks, lgs, yilbasi, ramazan-bayrami)', 'gun-sayac-geri-sayim' ),
			'kategori' => __( 'Liste kategorileri (ör. sinavlar,tatiller)', 'gun-sayac-geri-sayim' ),
			'adet'     => __( 'Listede kaç gün', 'gun-sayac-geri-sayim' ),
		);
		foreach ( $fields as $k => $label ) {
			printf(
				'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="text" value="%4$s"></p>',
				esc_attr( $this->get_field_id( $k ) ),
				esc_html( $label ),
				esc_attr( $this->get_field_name( $k ) ),
				esc_attr( $f[ $k ] )
			);
		}
		printf(
			'<p><input id="%1$s" name="%2$s" type="checkbox" value="1" %3$s> <label for="%1$s">%4$s</label></p>',
			esc_attr( $this->get_field_id( 'liste' ) ),
			esc_attr( $this->get_field_name( 'liste' ) ),
			checked( ! empty( $f['liste'] ), true, false ),
			esc_html__( 'Tek sayaç yerine yaklaşan günler listesi göster', 'gun-sayac-geri-sayim' )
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
		return '';
	}

	public function update( $new, $old ) {
		$o = array();
		foreach ( array( 'title', 'etkinlik', 'kategori', 'adet', 'tema' ) as $k ) {
			$o[ $k ] = isset( $new[ $k ] ) ? sanitize_text_field( $new[ $k ] ) : '';
		}
		$o['liste'] = ! empty( $new['liste'] ) ? '1' : '';
		return $o;
	}
}
add_action(
	'widgets_init',
	function () {
		register_widget( 'Gunsayac_GS_Widget' );
	}
);

/** Ayarlar → Gün Sayaç: kaynak bağlantısı tercihi ve kullanım bilgisi. */
add_action(
	'admin_init',
	function () {
		register_setting(
			'gunsayac_gs',
			'gunsayac_gs_credit',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					return $v === '1' ? '1' : '0'; },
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

function gunsayac_gs_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Gün Sayaç Geri Sayım', 'gun-sayac-geri-sayim' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'gunsayac_gs' ); ?>
			<input type="hidden" name="gunsayac_gs_credit" value="0">
			<p><label><input type="checkbox" name="gunsayac_gs_credit" value="1" <?php checked( gunsayac_gs_credit_enabled() ); ?>>
				<?php esc_html_e( 'Sayacın altında küçük bir “Gün Sayaç” kaynak bağlantısı göster (isteğe bağlı; projeye destek olur).', 'gun-sayac-geri-sayim' ); ?></label></p>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Kullanım', 'gun-sayac-geri-sayim' ); ?></h2>
		<p><code>[gunsayac etkinlik="yks"]</code> · <code>[gunsayac etkinlik="yilbasi" tema="acik" genislik="320"]</code> · <code>[gunsayac liste="1" kategori="sinavlar,tatiller" adet="5"]</code></p>
		<p>
		<?php
			/* translators: %s: link to the list of events */
			printf( esc_html__( 'Etkinlik adları için: %s', 'gun-sayac-geri-sayim' ), '<a href="' . esc_url( GUNSAYAC_GS_BASE . '/sayaci-sitene-ekle' ) . '" target="_blank" rel="noopener">gunsayac.com/sayaci-sitene-ekle</a>' );
		?>
		</p>
		<p><?php esc_html_e( 'Kenar çubuğu için Görünüm → Araçlar bölümünden “Gün Sayaç: Geri Sayım” aracını ekleyebilirsiniz.', 'gun-sayac-geri-sayim' ); ?></p>
	</div>
	<?php
}

/** Eklentiler listesinde "Ayarlar" bağlantısı. */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=gunsayac-gs' ) ) . '">' . esc_html__( 'Ayarlar', 'gun-sayac-geri-sayim' ) . '</a>' );
		return $links;
	}
);
