=== Gün Sayaç Geri Sayım ===
Contributors: gunsayac
Tags: countdown, geri sayım, timer, yks, holidays
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Live countdowns for Turkish exams (YKS, LGS, KPSS), public holidays, religious holidays and special days. Dates update automatically.

== Description ==

Add a live countdown to any post, page or sidebar with one shortcode. Exam and holiday dates are maintained on [gunsayac.com](https://gunsayac.com) from official sources (ÖSYM, MEB, Diyanet), so your countdown always shows the correct date without any manual update.

**Türkçe:** YKS, LGS, KPSS, bayramlar, okul tatilleri, yılbaşı ve özel günler için canlı geri sayım. Yazıya `[gunsayac etkinlik="yks"]` yazmanız yeterli; sınav veya tatil tarihi değişirse sayaç kendiliğinden güncellenir. Okul siteleri, eğitim blogları ve dershane siteleri için idealdir.

= Features =

* Single countdown: `[gunsayac etkinlik="yks"]`
* Upcoming days list: `[gunsayac liste="1" kategori="sinavlar,tatiller" adet="5"]`
* Dark and light themes, custom width, optional seconds
* Sidebar widget (Appearance → Widgets → "Gün Sayaç: Geri Sayım")
* No database tables, no scripts or styles added to your pages; the countdown is a lazy-loaded iframe
* English attribute aliases: `event`, `list`, `category`, `count`, `theme`, `width`, `seconds`, `title`

= Shortcode options =

* `etkinlik` (event): event name from the gunsayac.com URL, e.g. `yks`, `lgs`, `yilbasi`, `ramazan-bayrami`, `yariyil-tatili`
* `tema` (theme): `koyu` (dark, default) or `acik` (light)
* `genislik` (width): max width in pixels (200–900)
* `saniye` (seconds): `0` hides seconds
* `baslik` (title): custom title
* `liste="1"` with `kategori` and `adet` (1–12) shows a list of upcoming days

The full list of event names: https://gunsayac.com/sayaci-sitene-ekle

== External services ==

This plugin embeds countdown widgets served by Gün Sayaç (https://gunsayac.com). It is required for the plugin to work: the countdown and the event dates are rendered by that service.

* What is sent: when a visitor views a page containing the shortcode or widget, the visitor's browser loads `https://gunsayac.com/widget/...` or `https://gunsayac.com/widget-liste?...` in an iframe. Like any web request this includes the visitor's IP address, user agent and the referring page URL. Only the referring site's domain name is stored, to count which sites use the widget; no cookies are set by the widget.
* When: only on pages where you place the shortcode or widget.
* Terms of use: https://gunsayac.com/kullanim-kosullari
* Privacy policy: https://gunsayac.com/gizlilik-politikasi

The optional "Gün Sayaç" credit link below the countdown is disabled by default and can be enabled under Settings → Gün Sayaç.

== Installation ==

1. Install from Plugins → Add New (search "Gün Sayaç") or upload the zip file.
2. Activate the plugin.
3. Add `[gunsayac etkinlik="yks"]` to a post or page, or add the "Gün Sayaç: Geri Sayım" widget to your sidebar.

== Frequently Asked Questions ==

= Do I need to update the dates? =

No. Dates are maintained on gunsayac.com and the countdown updates automatically, e.g. when ÖSYM announces a new exam date.

= Will it slow down my site? =

No. The countdown is a small lazy-loaded iframe; the plugin adds no scripts or stylesheets to your pages.

= Sınav tarihi değişirse ne yapmalıyım? =

Hiçbir şey. Tarih gunsayac.com'da güncellenir, sitenizdeki sayaç yeni tarihi kendiliğinden gösterir.

== Screenshots ==

1. Single countdown (dark theme)
2. Upcoming days list
3. Settings page

== Changelog ==

= 1.1.0 =
* Sidebar widget, settings page, English attribute aliases, optional credit link (off by default).

= 1.0.0 =
* First release: `[gunsayac]` shortcode.

== Upgrade Notice ==

= 1.1.0 =
Adds a sidebar widget and a settings page.
