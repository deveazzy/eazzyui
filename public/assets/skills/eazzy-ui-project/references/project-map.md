# Peta Proyek EazZy UI

## Stack & Struktur

- **PHP** halaman berbasis class (`final class XxxPage`, method `render()`, partial `renderHero()`/`renderNavigation()`), routing di `pages/switch.php` + `app/Core/core.php`.
- **CSS global:** `public/css/fonts.css`, `public/css/style.css`, `public/css/ui-header.css`, `public/css/ui-theme.css`.
- **CSS per halaman:** `public/css/ui-<halaman>.css`, dibangun dari `css-<halaman>/input.css` + `css-<halaman>/custom.css` (Tailwind v4.1.11) lalu di-scope ke `.ez-<halaman>`.
- **Pemuatan CSS:** `config/asset-config.php` (link per `$page`, query `?v=YYYYMMDD-N`; bump manual setelah edit CSS untuk bypass cache Cloudflare).
- **Pemuatan JS:** `config/js-config.php` (global `global.js`, `header.js?v=<mtime>`, `sidebar-left.js`, `sponsors.js?v=<mtime>`, lalu JS halaman `?v=<filemtime>`). Daftar `$pages_using_advanced_js` di `app/Core/core.php` memuat `/js/advanced-js/<page>.js`.
- **Layout:** `layout/header.php`, `layout/footer.php`, `layout/sidebar-left.php`, `layout/SiteHeader.php`.
- **Daftar halaman:** `$allowed_pages` di `app/Core/core.php`; `$pages_without_sidebar` berisi `401, 403, 500, 503, 404, home, about, login`.
- **Varian sidebar:** `/sidebar-left` memakai layout yang sama dan halaman yang sama.

## Folder Konten

`public/pages/content/`:
- `basic-page/` — dashboard, home, atoms, typography, buttons, grid, timeline, hero-sections, modal-form, tabs, accordions, alerts-and-notifications, example-table, about, redis-test.
- `advanced-page/` — gallery, advanced-table, form-wizard, login, profile (masing-masing + partial `profile/`).
- `vendor-page/` — animate-style, apexcharts, flatpickr, icons, imagesloaded, jspdf, luxon, masonry, nprogress, pickr, qr-code-styling, splide, tabulator, tailwind-css, tinymce, tom-select, xlsx, `for-home.php`.
- `error-page/` — `401.php`, `403.php`, `404.php`, `500.php`, `503.php`, `ErrorPageView.php`.
- `sponsors-page/` — `sponsors.php`.
- `partials/HeadAssetsGuide.php` — panduan `<head>` yang dipakai banyak halaman docs.

## Halaman Acuan (Sudah Seragam)

- `/dashboard` — acuan utama struktur hero/panel/fitur/footnote.
- `/profile` — acuan token warna & komponen (hero blue/indigo/cyan, panel rounded-3xl, section-head/desc, fitur 6 tone).
- `/gallery`, `/advanced-table`, `/form-wizard`, `/login` — sudah diselaraskan dengan pola yang sama.
- Pola hero seragam: root `main.ez-<halaman>` → shell `max-w-7xl` → `header.ez-<prefix>-hero` (`relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15`) → grid `ez-<prefix>-hero-grid` + glow → badge, ikon `ez-<prefix>-hero-icon`, h1 gradient, chip, CTA, statistik.

## Halaman Docs/Vendor Umum

- Root `main.ez-<halaman> flex-1 bg-slate-50` → wrapper `container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8` → hero → grid 12 kolom dengan `aside` TOC `lg:col-span-3` dan konten `lg:col-span-9`.
- Sebagian besar kini punya class `ez-<prefix>-hero` dan `ez-<prefix>-hero-icon`; warna aksen & glow tiap halaman bisa berbeda dan belum seluruhnya diselaraskan ke biru dashboard (perlu kehati-hatian, terutama halaman dengan pemilih palet: pickr, qr-code-styling, tinymce, luxon, flatpickr, tom-select, jsPDF).

## Vendor & Aset

- Vendor ada di `public/assets/vendor/...` (Lucide UMD, NProgress, PNotify, Flatpickr, Splide, Masonry, ImagesLoaded, TinyMCE, Tabulator, ApexCharts, XLSX/SheetJS, jsPDF, Tom Select, Pickr, QRCodeStyling, Luxon, Animate, dll.).
- Script vendor berat tetap **di luar `<main>`** (khususnya Gallery/Advanced Table/Profile); modal/popup tetap di dalam `<main>`.
- Jangan menambah aset vendor baru tanpa mengikuti aturan proyek; cek dulu ketersediaan di remote.

## i18n (ID/EN)

- Kamus live: `public/js/data/content-translations.js` (terakhir 4998 entri, `DICTIONARY_VERSION = "20261231-02"`; selalu cek kondisi aktual sebelum edit).
- Sumber kamus & builder di `Downloads/helper/ui-*-src/tools/i18n/` dan `Downloads/helper/ui-audit-fix-src/tools/i18n/`; file kunci: `build_dict.py`, `dictionary.json`, `*_additions.json`, `build_*_additions.py`.
- Alur tambah teks: buat `build_<tahap>_additions.py` → jalankan → `fixN_additions.json` → `build_dict.py` → update `content-translations.js` → bump `DICTIONARY_VERSION` → samakan query import di `js/modules/i18n.js` (import `content-translator.js?v=...`) dan `js/header.js` (import `modules/i18n.js?v=...`).
- Teks dinamis JS memakai `data-no-translate`/`translate="no"` + objek teks per halaman (mis. `LOGIN_TEXT`, `PROFILE_TEXT`, `FLATPICKR_TEXT`) dan sinkronisasi event `eaz:languagechange`; state demo harus dipertahankan saat bahasa diganti.

## Aturan Cache & Versi

- CSS halaman: bump query di `config/asset-config.php` (contoh `ui-dashboard.css?v=20261231-1`).
- JS halaman otomatis `?v=filemtime`; modul bersama (content-translator/i18n/header) memakai query versi yang harus disinkronkan manual.
- `content-translations.js` berukuran besar (ratusan KB); perubahan kecil tetap wajib bump versi modul agar cache Cloudflare refresh.

## Catatan Lingkungan

- Tidak ada PHP CLI di lokal; gunakan `php -l` via `eaz-zy run`.
- `node --check` tersedia lokal.
- Request Python `urllib` sering kena 403 Cloudflare; gunakan `curl` dengan User-Agent Firefox atau Selenium.
- Minimum innerWidth headless Firefox 450; tes mobile pakai `set_window_size(390, 844)` (innerWidth efektif 450).
- Route tak dikenal mengembalikan HTTP 200 berisi 404.php (fallback lama).
