=== Gün Sayaç Geri Sayım ===
Contributors: gunsayac
Tags: geri sayım, countdown, sayaç, yks, bayram
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

YKS, LGS, bayram, tatil ve özel günler için canlı geri sayım bloğu. Etkinliği seçin, rengini ayarlayın; tarih değişirse sayaç kendi güncellenir.

== Description ==

**Gün Sayaç Geri Sayım**, sitenize sınavlara, bayramlara, okul tatillerine ve özel günlere kalan süreyi gösteren canlı bir sayaç ekler. Tarihler [gunsayac.com](https://gunsayac.com) üzerinde resmî kaynaklardan (ÖSYM, MEB, Diyanet) takip edilir; ÖSYM bir sınavın tarihini değiştirdiğinde sitenizdeki sayaç da kendiliğinden yeni tarihi gösterir. Sizin hiçbir şeyi güncellemeniz gerekmez.

Okul siteleri, eğitim blogları, dershaneler, öğrenci toplulukları ve haber siteleri için hazırlandı.

= Blok düzenleyicide gerçek önizleme =

“+” düğmesine basın, **Gün Sayaç** yazın ve bloğu ekleyin. Sayaç, yazının içinde sitede göründüğü hâliyle canlı olarak görünür. Bütün ayarlar sağ paneldedir:

* **Etkinlik seçici:** 140'tan fazla etkinlik arasında yazarak arayın (YKS, LGS, KPSS, ALES, Ramazan Bayramı, Kurban Bayramı, yarıyıl tatili, yılbaşı, Anneler Günü…).
* **İki tür:** tek etkinlik sayacı ya da seçtiğiniz kategorilerden (sınavlar, tatiller, bayramlar…) **yaklaşan günler listesi**.
* **8 hazır görünüm:** Koyu, Açık, Gece mavisi, Okul, Orman, Kırmızı, Pembe, Mor.
* **Kendi renkleriniz:** zemin, yazı ve rakam rengi.
* Köşe yuvarlaklığı, yazı tipi (modern, klasik, dijital), yazı boyutu, en fazla genişlik, sola, ortaya ya da sağa hizalama.
* Başlığı, tarihi ve saniyeyi gösterme ya da gizleme; isterseniz özel başlık.

= Kod oluşturucu (klasik düzenleyici, Elementor ve diğerleri için) =

**Ayarlar → Gün Sayaç** sayfasında aynı seçeneklerle sayacınızı tasarlayın, canlı önizlemeye bakın ve tek tıkla kısa kodu kopyalayın. Kısa kodu yazıya, sayfaya, “Kısa kod” bloğuna ya da sayfa oluşturucunun kısa kod alanına yapıştırabilirsiniz.

= Kenar çubuğu aracı =

**Görünüm → Araçlar** bölümünden “Gün Sayaç: Geri Sayım” aracını ekleyin (blok tabanlı araç alanlarında Gün Sayaç bloğu da kullanılabilir).

= Hafif ve güvenli =

* Veritabanına tablo eklemez.
* Sayaç, tembel yüklenen (lazy-loaded) küçük bir iframe'dir. Yalnız sayaç bulunan sayfalara, yüksekliği içeriğe göre ayarlayan 1 KB'lık bir betik eklenir.
* Çerez kullanmaz.

= Kısa kod örnekleri =

* `[gunsayac etkinlik="yks"]`
* `[gunsayac etkinlik="ramazan-bayrami" arka="0f1b33" yazi_rengi="ffffff" vurgu="5cc8ff"]`
* `[gunsayac etkinlik="yilbasi" tema="acik" saniye="0" genislik="320"]`
* `[gunsayac liste="1" kategori="sinavlar,tatiller" adet="5"]`

= Kısa kod seçenekleri =

* `etkinlik`: etkinlik adı (gunsayac.com adresindeki ad), ör. `yks`, `lgs`, `kpss`, `yilbasi`, `ramazan-bayrami`, `yariyil-tatili`
* `liste="1"`: tek sayaç yerine yaklaşan günler listesi; `kategori` (virgülle ayrılmış, ör. `sinavlar,tatiller`) ve `adet` (1–12) ile
* `tema`: `koyu` (varsayılan) ya da `acik`
* `arka`, `yazi_rengi`, `vurgu`: renkler, onaltılık biçimde (ör. `0f1b33`)
* `koseler`: köşe yuvarlaklığı, 0–32
* `yazi`: `sistem`, `serif` ya da `mono`
* `boyut`: `kucuk`, `normal` ya da `buyuk`
* `genislik`: en fazla genişlik (px)
* `hizala`: `left`, `center` ya da `right`
* `saniye="0"`, `tarih="0"`, `baslik_goster="0"`: saniyeyi, tarihi ya da başlığı gizler
* `baslik`: özel başlık

İngilizce adlar da çalışır: `event`, `list`, `category`, `count`, `theme`, `background`, `color`, `accent`, `radius`, `font`, `size`, `width`, `align`, `seconds`, `date`, `show_title`, `title`.

= English =

Live countdowns for Turkish exams (YKS, LGS, KPSS), public and religious holidays, school breaks and special days. Add the **Gün Sayaç** block and see the countdown live in the editor; pick an event from a searchable list, choose one of 8 styles or your own colors, corners, font, size and width. A shortcode generator with live preview is under Settings → Gün Sayaç. Dates are maintained on gunsayac.com and update automatically.

== External services ==

This plugin relies on Gün Sayaç (https://gunsayac.com), which provides the countdown widgets and the list of events. The plugin cannot work without it.

* **Countdown widget:** when a visitor views a page that contains the block, shortcode or widget, the visitor's browser loads `https://gunsayac.com/widget/...` or `https://gunsayac.com/widget-liste?...` in an iframe. The URL contains the chosen event and display options. Like any web request, this sends the visitor's IP address, user agent and the referring page URL. Only the referring site's domain name is stored, to count which sites use the widget. The widget sets no cookies.
* **Event list:** when an administrator or editor opens the block settings, the widget form or the Settings → Gün Sayaç page, your server requests `https://gunsayac.com/api/etkinlikler` and `https://gunsayac.com/api/kategoriler` to show the event and category names. Your site URL is sent in the user agent. The result is cached for 12 hours. Nothing about your visitors is sent.
* Terms of use: https://gunsayac.com/kullanim-kosullari
* Privacy policy: https://gunsayac.com/gizlilik-politikasi

The optional “Gün Sayaç” credit link below the countdown is disabled by default. You can enable it under Settings → Gün Sayaç.

== Installation ==

1. Eklentiler → Yeni Ekle bölümünde “Gün Sayaç” diye arayın, kurun ve etkinleştirin.
2. Bir yazı ya da sayfada “+” → **Gün Sayaç** bloğunu ekleyin; etkinliği ve görünümü sağ panelden seçin.
3. Klasik düzenleyici ya da sayfa oluşturucu kullanıyorsanız **Ayarlar → Gün Sayaç** sayfasından kısa kodu kopyalayın.

== Frequently Asked Questions ==

= Sınav tarihi değişirse ne yapmalıyım? =

Hiçbir şey. Tarih gunsayac.com'da güncellenir, sitenizdeki sayaç yeni tarihi kendiliğinden gösterir.

= İstediğim etkinlik listede yok. =

Listede gunsayac.com'daki yaklaşan etkinlikler bulunur. Aradığınız etkinliği gunsayac.com üzerinden önerebilirsiniz.

= Eski [gunsayac] kısa kodlarım çalışmaya devam eder mi? =

Evet. Hepsi aynen çalışır. Blok düzenleyicide kısa kod bloğunu seçip “Dönüştür → Gün Sayaç” derseniz görsel ayarlarla düzenleyebilirsiniz.

= Sitemi yavaşlatır mı? =

Hayır. Sayaç tembel yüklenen küçük bir iframe'dir; yalnız sayaç bulunan sayfalara 1 KB'lık bir betik eklenir.

= Do I need to update the dates? =

No. Dates are maintained on gunsayac.com and the countdown updates automatically.

== Screenshots ==

1. Gün Sayaç bloğu: yazının içinde canlı önizleme, ayarlar sağ panelde.
2. Etkinlik seçici: 140'tan fazla etkinlik arasında yazarak arama.
3. Yaklaşan günler listesi: kategori seçimi ve hazır “Okul” görünümü.
4. Ayarlar → Gün Sayaç: klasik düzenleyici ve sayfa oluşturucular için kod oluşturucu.
5. Sitede görünüm.

== Changelog ==

= 1.2.0 =
* Yeni: “Gün Sayaç” bloğu: düzenleyicide canlı önizleme, aranabilir etkinlik seçici, yaklaşan günler listesi, 8 hazır görünüm, özel renkler, köşe, yazı tipi, boyut, genişlik ve hizalama.
* Yeni: Ayarlar → Gün Sayaç sayfasında canlı önizlemeli kısa kod oluşturucu.
* Yeni: sayaç yüksekliği içeriğe göre kendiliğinden ayarlanır.
* Yeni: kısa kodda renk, köşe, yazı tipi, boyut, tarih, başlık ve hizalama seçenekleri.
* Yeni: eski kısa kod blokları tek tıkla Gün Sayaç bloğuna dönüştürülebilir.
* Kenar çubuğu aracında etkinlik listesi, vurgu rengi, saniye ve tarih seçenekleri.

= 1.1.0 =
* Kenar çubuğu aracı, ayarlar sayfası, İngilizce öznitelik adları, isteğe bağlı kaynak bağlantısı (varsayılan kapalı).

= 1.0.0 =
* İlk sürüm: `[gunsayac]` kısa kodu.

== Upgrade Notice ==

= 1.2.0 =
Canlı önizlemeli “Gün Sayaç” bloğu, hazır görünümler, renk ayarları ve kısa kod oluşturucu eklendi. Eski kısa kodlar aynen çalışır.
