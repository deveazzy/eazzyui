# Membuat Proyek Baru dengan EazZy UI (Tanpa Menebak)

Tujuan: proyek baru langsung memakai bahasa visual, komponen, ikon, tema, dan library yang sama dengan **https://ui.eaz-zy.site** — bukan mencari-cari ulang atau menebak kelas/warna/aset.

## Langkah 0 — Tentukan mode proyek

| Mode | Cara memakai EazZy UI |
|---|---|
| **PHP (seperti situs induk)** | Pakai skeleton `templates/index-skeleton.php`, salin `layout/` + `config/`, satu file halaman per route di `pages/content/<kategori>/<page>.php`. |
| **Static/HTML (Vite, Astro, Laravel, React, dsb.)** | Pakai token & komponen dari `references/components.md`, salin CSS/JS dasar via `scripts/pull-assets.sh`, lalu ganti komponen/script sesuai framework. Jangan bawa seluruh CSS `ui-*.css` halaman lain; cukup `fonts.css`, `style.css`, `ui-header.css`, `ui-theme.css`, dan CSS halaman yang relevan. |

## Langkah 1 — Tarik aset resmi

```bash
cd <skill-dir>
bash scripts/pull-assets.sh /path/ke/proyek-baru/public
```

Script mengunduh dari `https://ui.eaz-zy.site` ke `public/` dengan path identik:
font Inter, `css/fonts.css`, `css/style.css`, `css/ui-header.css`, `css/ui-theme.css`, `css/ui-dashboard.css`, logo/favicon/OG, Lucide UMD, NProgress, modul JS inti (`global.js`, `header.js`, `modules/*`, `data/navigation-data.js`, `data/translations.js`, `data/content-translations.js`), serta `layout/{SiteHeader,header,footer,sidebar-left}.php`.

Untuk library tambahan (Splide, Flatpickr, XLSX, dll.) salin URL dari tabel `references/assets-manifest.md` bagian 3 ke folder `public/assets/vendor/...` (atau import dari `https://ui.eaz-zy.site/assets/vendor/...` untuk prototipe — produksi sebaiknya self-host).

> Jangan mengandalkan menebak versi CDN. Semua library sudah tersedia di `/assets/vendor/...` situs induk; `manifest.json` mencatat path & global yang tepat (termasuk folder `xlxs` untuk SheetJS dan `qrcode` untuk QRCodeStyling).

## Langkah 2 — Siapkan fondasi head

Gunakan isi `templates/index-skeleton.php` sebagai kerangka. Wajib ada, berurutan:
1. `<meta charset>`, viewport, favicon, `theme-color`.
2. Inline script tema/bahasa anti-FOUC (ada di `references/design-system.md` §5).
3. `<link rel="preload">` font + `fonts.css` → `style.css` → `ui-<halaman>.css` → `ui-header.css` → `ui-theme.css`.
4. Sebelum `</body>`: `global.js`, `header.js`, JS halaman (`type="module"` + `defer`), dan `nprogress` + `lucide` UMD + `lucide.createIcons()`.

## Langkah 3 — Bangun halaman pertama

Pilih blueprint sesuai jenis halaman di `references/page-structures.md` (pola A dashboard-style, B dokumentasi/TOC, C landing, D login, E tabel, F form wizard, G galeri, H profil, I error). Starter siap pakai ada di `templates/pages/` (`dashboard.php`, `profile.php`, `table.php`, `form-login.php`); kerangka layout offline ada di `templates/layout/`.

Atau mulai dari `templates/page-starter.php` (PHP) / salin markup-nya ke komponen framework pilihan. Isi yang sudah tersedia:
- `main` root `.ez-<halaman>` + wrapper `container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8`.
- Hero dashboard lengkap: breadcrumb, badge, ikon `ez-<prefix>-hero-icon`, h1 gradient, deskripsi, chip, 2 CTA, 3 hero-stat.
- Panel + section-head/line/desc, grid fitur 6 tone, form, footnote.

Yang harus disesuaikan:
- Ganti semua `ez-starter` → `ez-<halaman>` dan `ez-st-` → `ez-<prefix>`.
- Ganti teks placeholder; jika proyek mendukung ID/EN, siapkan kamus & wiring i18n (`references/workflows.md` §4).
- Buat CSS halaman dari `templates/input.css` (Tailwind v4 CLI) lalu scope ke `.ez-<halaman>` via `scripts/scope-css.py`.
- Tambah JS halaman dari `templates/app.js` (OOP controller) hanya bila ada interaksi.

## Langkah 4 — Tema, Bahasa, & Ikon

- **Dark mode**: pastikan `html[data-theme="dark"]` + `.dark` di-set sebelum paint (inline script), `ThemeManager` mengurus toggle & persist `eaz-theme`. Gunakan kelas Tailwind standar agar langsung dipetakan oleh `css/ui-theme.css`.
- **Ikon**: hanya Lucide (`<i data-lucide="..." aria-hidden="true"></i>`); panggil `lucide.createIcons()` setelah DOM siap. Jangan menambah library ikon lain.
- **Bahasa**: event `eaz:languagechange`; untuk teks dinamis gunakan objek teks per bahasa + `translate="no"` pada angka/istilah tetap. Simpan preferensi di `eaz-lang`.

## Langkah 5 — Checklist Sebelum Dianggap Selesai

- [ ] Aset diambil dari daftar resmi (`manifest.json` / `assets-manifest.md`), bukan CDN tebakan.
- [ ] Font Inter termuat; tidak ada font default fallback yang terlihat.
- [ ] Satu `<h1>`; heading & landmark semantik; semua ikon dekoratif `aria-hidden="true"`.
- [ ] Hero memakai class `ez-<prefix>-hero` dan `ez-<prefix>-hero-icon` sesuai pola dashboard.
- [ ] Root halaman `.ez-<halaman>`; CSS ter-scope; tidak ada style global bocor.
- [ ] Light & dark mode terbaca; toggle tersimpan; tanpa FOUC.
- [ ] Bahasa default benar; jika ada EN, tidak ada teks ID tersisa & state demo (tab/accordion/modal) bertahan saat ganti bahasa.
- [ ] Mobile 390–450 px tanpa horizontal overflow; desktop rapi di ≥ 1280 px.
- [ ] Console browser bersih (abaikan noise bawaan Firefox seperti `services.settings`, `RSLoader`, `webgl`).
- [ ] Semua aset mengembalikan HTTP 200 (font, CSS, JS, vendor, gambar).
- [ ] Bila PHP: `php -l` bersih; tidak ada warning PHP di output.

## Langkah 6 — Referensi Lanjutan

- Desain & token: `references/design-system.md`
- Komponen copy-paste: `references/components.md`
- Aset & vendor: `references/assets-manifest.md`
- Peta halaman live: `references/pages-index.md`
- Blueprint DOM per jenis halaman: `references/page-structures.md`
- Starter halaman & snapshot layout: `templates/pages/`, `templates/layout/`
- Tarik HTML halaman referensi untuk membandingkan DOM: `bash scripts/pull-page.sh <route>`
- Workflow proyek induk (backup/deploy/i18n/verifikasi): `references/workflows.md`, `references/verification.md`, `references/project-map.md`
- Data mesin: `manifest.json`
