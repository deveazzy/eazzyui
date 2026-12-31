# Katalog Aset & Library EazZy UI

Semua URL di bawah **relatif terhadap `https://ui.eaz-zy.site`** (tinggal tambahkan base URL bila proyek baru tidak menyalin file). Versi tercatat per **31 Des 2026**; selalu cocokkan dengan `manifest.json` / `scripts/pull-assets.sh`.

## 1. Aset Dasar (wajib untuk tampilan & tema)

| Jenis | URL | Keterangan |
|---|---|---|
| Font CSS | `/css/fonts.css?v=20261230` | `@font-face` Inter Variable |
| Font file | `/assets/fonts/inter-latin-wght-normal.woff2` | 49 KB, preload `as="font" crossorigin` |
| Tailwind global | `/css/style.css?v=20261226` | Tailwind v4.1.11 ter-compile |
| Header CSS | `/css/ui-header.css?v=20261230-2` | Header, mega menu, footer |
| Theme CSS | `/css/ui-theme.css?v=20261230-13` | Token dark + override kelas Tailwind |
| Logo SVG | `/assets/images/logo.svg` | Brand + favicon SVG |
| Favicon PNG | `/assets/images/favicon-32x32.png`, `/assets/images/favicon-16x16.png` | |
| Apple touch icon | `/assets/images/apple-touch-icon-180x180.png` | |
| OG image | `/assets/images/og-home.png` | 1200×630 |
| Logo PNG | `/assets/images/logo.png`, `/assets/images/logo-512.png`, `/assets/images/logo-1.png` | |
| Hero images | `/assets/images/hero/hero-1.webp`, `hero-2.webp`, `hero-3.webp` | |
| Modal images | `/assets/images/modal/modal-1.webp` … `modal-3.webp` | |
| Showcase | `/assets/images/showcase/*.webp` | dashboard, alerts, atoms, modal-form, apexcharts, tabulator |

Urutan `<head>` (dari `config/asset-config.php`):
```html
<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/fonts.css?v=20261230">
<link rel="stylesheet" href="/css/style.css?v=20261226">
<link rel="stylesheet" href="/css/ui-<halaman>.css?v=YYYYMMDD-N"> <!-- CSS halaman, setelah style.css -->
<link rel="stylesheet" href="/css/ui-header.css?v=20261230-2">
<link rel="stylesheet" href="/css/ui-theme.css?v=20261230-13">
```

Urutan script (dari `config/asset-config.php` + `config/js-config.php`):
```html
<!-- sebelum </body> -->
<script type="module" src="/js/global.js"></script>
<script type="module" src="/js/header.js?v=<mtime>"></script>
<script type="module" src="/js/basic-js/<halaman>.js?v=<mtime>" defer></script>
<!-- atau /js/advanced-js/<halaman>.js untuk advanced-table, login, form-wizard, gallery, profile -->
<!-- NProgress + Lucide sudah dimuat defer di <head> oleh asset-config.php -->
<script src="/assets/vendor/nprogress/nprogress.js" defer></script>
<script src="/assets/vendor/lucide/umd/lucide.min.js" defer></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  if (window.lucide && window.lucide.createIcons) window.lucide.createIcons();
});
</script>
```

## 2. Modul JS Inti

| File | Isi |
|---|---|
| `/js/global.js` | Memuat NProgress dari `/assets/vendor/nprogress/nprogress.min.js`, mengelola progress bar |
| `/js/header.js` | Navigasi header (desktop, mega menu, mobile), inisialisasi I18n + ThemeManager |
| `/js/modules/i18n.js` | `I18n` class: `data-i18n`, `data-i18n-aria-label`, `data-i18n-title`, `data-nav-label`, `data-lang`, storage `eaz-lang` |
| `/js/modules/content-translator.js` | Menerjemahkan teks konten halaman via kamus (`DICTIONARY_VERSION`, saat ini `"20261231-02"`) |
| `/js/modules/theme.js` | `ThemeManager`: `html[data-theme]`, class `.dark`, storage `eaz-theme`, `eaz:themechange` |
| `/js/modules/nprogress-utils.js` | `showErrorModal` untuk kegagalan muat script |
| `/js/data/navigation-data.js` | Struktur menu header |
| `/js/data/translations.js` | Label UI header/footer (ID/EN) |
| `/js/data/content-translations.js` | Kamus konten ID→EN (4998 entri, ±494 KB) |

Jangan memuat ulang `i18n.js`/`theme.js` manual bila sudah memakai `header.js`; `header.js` sudah menginisialisasi keduanya.

## 3. Katalog Vendor (`/assets/vendor/...`)

| Library | File | Global / Cara Pakai | Dipakai halaman |
|---|---|---|---|
| Lucide | `/assets/vendor/lucide/umd/lucide.min.js` | `lucide.createIcons()` | semua halaman (global) |
| NProgress | `/assets/vendor/nprogress/nprogress.js` (atau `.min.js` + `nprogress.css`) | `NProgress.start()/inc()/done()` | global via `global.js` + halaman nprogress |
| Animate.css | `/assets/vendor/animate/animate.min.css` | class `animate__animated animate__<effect>` | animate-style, buttons |
| ApexCharts | `/assets/vendor/apexcharts/apexcharts.min.js` | `new ApexCharts(el, opts).render()` | apexcharts |
| Flatpickr | `/assets/vendor/flatpickr/flatpickr.min.css` + `flatpickr.min.js` | `flatpickr(el, opts)` | flatpickr, atoms |
| ImagesLoaded | `/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js` | `imagesLoaded(el, cb)` | imagesloaded, gallery, profile, hero-sections |
| jsPDF | `/assets/vendor/jspdf/jspdf.umd.min.js` (+ `/assets/vendor/jspdf/jspdf.plugin.autotable.min.js`) | `window.jspdf.jsPDF` | jspdf, example-table, advanced-table |
| Luxon | `/assets/vendor/luxon/luxon.min.js` | `luxon.DateTime` | luxon, example-table, advanced-table, tabulator |
| Masonry | `/assets/vendor/masonry/masonry.pkgd.min.js` | `new Masonry(el, opts)` | masonry, gallery, profile |
| Pickr | `/assets/vendor/pickr/pickr.min.js` (juga `/assets/vendor/pickr/js/pickr.min.js`) + `/assets/vendor/pickr/css/classic.min.css` | `Pickr.create(opts)` | pickr |
| PNotify | `/assets/vendor/pnotify/PNotify.js` + `PNotifyButtons.js` + `PNotifyBrightTheme.css` | `PNotify.success/info/error/notice` (di alerts diimpor ESM) | alerts-and-notifications |
| QR Code Styling | `/assets/vendor/qrcode/qr-code-styling.js` | `new QRCodeStyling(opts)` | qr-code-styling |
| Splide | `/assets/vendor/splide/splide.min.css` + `splide.min.js` | `new Splide(el, opts).mount()` | splide, hero-sections, gallery, profile, home, modal-form, sponsors |
| Tabulator | `/assets/vendor/tabulator/tabulator.min.css` + `tabulator.min.js` (tersedia juga `_esm`) | `new Tabulator(el, opts)` | tabulator |
| TinyMCE | `/assets/vendor/tinymce/tinymce.min.js` (folder pendamping `plugins/`, `themes/`, `models/`, `icons/`, `skins/`, `langs/id.js`) | `tinymce.init(opts)` | tinymce, profile |
| Tom Select | `/assets/vendor/tom/js/tom-select.complete.min.js` (juga `dist/js/...`) | `new TomSelect(el, opts)` | tom-select |
| XLSX (SheetJS) | `/assets/vendor/xlxs/xlsx.min.js` — **folder bernama `xlxs`** | `XLSX.utils.*` | xlsx, example-table, advanced-table |

Aturan pemuatan vendor:
- Library berat (vendor) dimuat dengan `defer` setelah konten, dan untuk halaman Gallery/Advanced Table/Profile script vendor tetap **di luar `<main>`**.
- Pilih **satu** jalur file per library; jangan menyalin seluruh isi folder vendor ke proyek baru bila hanya butuh sebagian — ambil file yang tercantum di manifest.
- Jangan bergantung pada CDN publik untuk produksi; situs induk sudah self-host semua library di atas.
- Versi tidak dicantumkan di nama file; bila butuh upgrade, unduh ulang dari sumber resmi dan uji ulang perilakunya.

## 4. Unduh Cepat untuk Proyek Baru

```bash
bash scripts/pull-assets.sh /path/ke/proyek-baru
```
Script menyalin aset dasar (font, CSS global, logo/favicon, JS inti, Lucide, NProgress, theme) dari `https://ui.eaz-zy.site` ke `public/` proyek tujuan dengan struktur path yang sama. Untuk vendor tambahan, tambahkan URL dari tabel di atas ke array `EXTRA` di script atau unduh manual.
