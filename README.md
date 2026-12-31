# EazZy UI

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![GitHub stars](https://img.shields.io/github/stars/deveazzy/eazzyui?style=social)](https://github.com/deveazzy/eazzyui/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/deveazzy/eazzyui?style=social)](https://github.com/deveazzy/eazzyui/network/members)
[![GitHub issues](https://img.shields.io/github/issues/deveazzy/eazzyui)](https://github.com/deveazzy/eazzyui/issues)

**EazZy UI v2** adalah design system dan UI kit open source di atas **Tailwind CSS** untuk membangun halaman web PHP yang modern, ringan, konsisten, dan siap pakai. Proyek ini bukan framework baru dari nol — ia adalah lapisan desain dan kumpulan komponen di atas HTML, CSS, JavaScript, dan library vendor yang sudah mapan.

- **Live demo:** https://ui.eaz-zy.site
- **Repositori:** https://github.com/deveazzy/eazzyui
- **Lisensi:** MIT

![EazZy UI v2](public/assets/images/og-home.png)

## Sorotan v2

- **Redesign menyeluruh** untuk 40+ halaman showcase: atoms, typography, buttons, grid, timeline, hero sections, modal & form, tabs, accordions, error pages, sponsors, about, dashboard, gallery, profile, login, form wizard, dan halaman demo library vendor.
- **Tema terang & gelap** dengan token warna konsisten dan preferensi tersimpan di browser.
- **Dua bahasa Indonesia / Inggris** dengan kamus terpusat dan penerjemahan konten halaman.
- **CSS per halaman yang ter-scope** (`ui-*.css`) sehingga gaya halaman tidak saling merusak.
- **Halaman Manajemen Data** (`/data-management`): tabel pohon 3 level (perusahaan → cabang → produk), CRUD dengan modal dan validasi, grafik interaktif, filter/pencarian, pagination yang persisten, scroll horizontal, serta impor/ekspor CSV, XLSX, dan PDF.
- **Header modular** (`SiteHeader`), sidebar kiri desktop/mobile, pencarian, mega menu, dan FAB mobile.
- **Aksesibilitas dasar**: atribut `aria-*`, `data-i18n-aria-label`, fokus terlihat, dan dukungan `prefers-reduced-motion` pada komponen utama.
- **Aset lokal**: logo, favicon, gambar showcase, font Inter, dan library vendor sudah tersedia di dalam repositori.

## Pratinjau

| Dashboard | Manajemen Data |
| --- | --- |
| ![Dashboard](public/assets/images/showcase/dashboard.webp) | ![Tabel](public/assets/images/showcase/advanced-table.webp) |

| ApexCharts | Tabulator |
| --- | --- |
| ![ApexCharts](public/assets/images/showcase/apexcharts.webp) | ![Tabulator](public/assets/images/showcase/tabulator.webp) |

| Galeri | Form Wizard |
| --- | --- |
| ![Galeri](public/assets/images/showcase/gallery.webp) | ![Form Wizard](public/assets/images/showcase/form-wizard.webp) |

| Login | Profile |
| --- | --- |
| ![Login](public/assets/images/showcase/login.webp) | ![Profile](public/assets/images/showcase/profile.webp) |

## Halaman utama

| Kategori | Route |
| --- | --- |
| Beranda & info | `/`, `/about`, `/sponsors` |
| Dasar | `/atoms`, `/typography`, `/buttons`, `/grid`, `/timeline`, `/icons` |
| Komponen | `/hero-sections`, `/modal-form`, `/tabs`, `/accordions`, `/alerts-and-notifications` |
| Aplikasi | `/dashboard`, `/dashboard/sidebar-left`, `/data-management`, `/gallery`, `/profile`, `/login`, `/form-wizard` |
| Vendor demo | `/tabulator`, `/apexcharts`, `/xlsx`, `/jspdf`, `/flatpickr`, `/pickr`, `/tom-select`, `/splide`, `/masonry`, `/imagesloaded`, `/nprogress`, `/animate-style`, `/tinymce`, `/luxon`, `/qr-code-styling`, `/tailwind-css` |
| Error | `/401`, `/403`, `/404`, `/500`, `/503` |

## Tumpukan teknologi

- **PHP 8.1+** untuk routing halaman, config, dan komponen server-side sederhana.
- **Tailwind CSS 4** untuk utilitas dan build CSS.
- **JavaScript ES Modules** tanpa framework berat.
- **Vendor terkurasi:** Tabulator, ApexCharts, SheetJS (XLSX), jsPDF, Lucide, Splide, Flatpickr, Pickr, Tom Select, TinyMCE, PNotify, NProgress, Masonry, ImagesLoaded, Luxon, QR Code Styling, Animate.css.
- **Composer** untuk autoload dan `vlucas/phpdotenv`.

## Struktur proyek

```text
.
├── app/
│   └── Core/core.php          # Router halaman, daftar route, layout
├── public/                    # Document root web server
│   ├── index.php              # Entry point
│   ├── router.php             # Router untuk PHP built-in server
│   ├── api/                   # Endpoint demo (accordions, modal, tabs)
│   ├── assets/
│   │   ├── images/            # Logo, favicon, showcase, hero, modal
│   │   ├── fonts/             # Font Inter lokal
│   │   ├── skills/            # Skill/panduan agent EazZy UI
│   │   └── vendor/            # Library vendor (sudah termasuk)
│   ├── config/                # asset-config, html-config, js-config, meta-config
│   ├── css/                   # style.css + ui-<halaman>.css
│   ├── css-<halaman>/         # Sumber build CSS per halaman (input.css + custom.css)
│   ├── js/
│   │   ├── advanced-js/       # Interaksi halaman kompleks
│   │   ├── basic-js/          # Interaksi halaman dasar/vendor
│   │   ├── data/              # Data demo, navigasi, terjemahan
│   │   └── modules/           # i18n, tema, penerjemah konten, NProgress, TinyMCE
│   ├── layout/                # Header modular, footer, sidebar
│   └── pages/                 # Konten halaman per kategori
├── tools/                     # Utilitas build (scope-css.py)
├── CHANGELOG.md
├── CONTRIBUTING.md
├── LICENSE
└── package.json
```

## Menjalankan secara lokal

### Prasyarat

- PHP **8.1+** dengan ekstensi standar (`mbstring`, `json`, `openssl` bila memakai `.env`).
- Composer.
- Browser modern (Chrome/Firefox/Edge/Safari).
- Node.js **20+** hanya diperlukan bila ingin membangun ulang CSS Tailwind.

### Langkah cepat

```bash
git clone https://github.com/deveazzy/eazzyui.git
cd eazzyui
composer install
php -S 127.0.0.1:8080 -t public public/router.php
```

Buka `http://127.0.0.1:8080`.

Untuk web server produksi (Apache/Nginx), arahkan document root ke folder `public/` dan teruskan semua request yang bukan file/direktori statis ke `public/index.php`.

### Build CSS (opsional)

```bash
npm install
npm run build:css
```

CSS global berada di `public/css/style.css`. Setiap halaman memiliki CSS ter-scope di `public/css/ui-<halaman>.css` dengan sumber di `public/css-<halaman>/`. Contoh build satu halaman:

```bash
npx @tailwindcss/cli@4.1.11 -i public/css-data-management/input.css -o /tmp/dm-raw.css --minify
python3 tools/scope-css.py /tmp/dm-raw.css public/css/ui-data-management.css .ez-data-management
```

### Konfigurasi opsional

Salin `.env.example` menjadi `.env` bila membutuhkan variabel lingkungan. Tanpa `.env` situs tetap berjalan karena `Dotenv::safeLoad()` bersifat opsional.

## Verifikasi

```bash
npm run lint:php
npm run check:js
```

Atau manual:

```bash
find app public -name '*.php' -not -path '*/vendor/*' -print0 | xargs -0 -n1 php -l
find public/js -name '*.js' -not -path '*/vendor/*' -print0 | xargs -0 -I{} sh -c 'node --input-type=module --check < "$1"' _ {}
```

## Panduan agent

Proyek ini menyertakan panduan dan skill agent di `public/assets/skills/eazzy-ui-project/`:

- `SKILL.md` — ringkasan workflow pengembangan halaman.
- `PANDUAN-PEMULA.md` — panduan langkah demi langkah untuk pemula.
- `references/` — design system, komponen, struktur halaman, peta proyek, dan verifikasi.

## Kontribusi

Kontribusi sangat diterima. Baca [CONTRIBUTING.md](CONTRIBUTING.md) sebelum membuka issue atau pull request.

## Sponsor

Jika proyek ini bermanfaat, Anda dapat mendukung pengembangan berkelanjutan melalui [GitHub Sponsors](https://github.com/sponsors/deveazzy).

## Lisensi

Dirilis di bawah [MIT License](LICENSE). Anda bebas menggunakan, memodifikasi, dan mendistribusikan kode ini dengan tetap menyertakan lisensi asli.

---

**EazZy Studio** — *EazZy Apps, Smart Apps Free For Everyone*  
https://eaz-zy.site
