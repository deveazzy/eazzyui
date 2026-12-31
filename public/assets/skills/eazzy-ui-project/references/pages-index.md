# Indeks Halaman EazZy UI (manifest hidup)

Daftar seluruh halaman yang dikenal router (`$allowed_pages` di `app/Core/core.php`) beserta class root, class hero, CSS, JS, dan vendor yang dipakai. Gunakan tabel ini sebagai peta saat ingin meniru/mengambil komponen halaman tertentu; jangan menebak nama file.

| Route | Sumber (`public/pages/content/...`) | Root class | Hero class | CSS | JS | Vendor |
|---|---|---|---|---|---|---|
| `/401` | `error-page/401.php` | `ez-401` | `ez-401-hero` | /css/ui-401.css | 401.js (basic) | - |
| `/403` | `error-page/403.php` | `-` | `-` | /css/ui-403.css | 403.js (basic) | - |
| `/500` | `error-page/500.php` | `-` | `-` | /css/ui-500.css | 500.js (basic) | - |
| `/503` | `error-page/503.php` | `-` | `-` | /css/ui-503.css | 503.js (basic) | - |
| `/404` | `error-page/404.php` | `-` | `-` | /css/ui-404.css | 404.js (basic) | - |
| `/` | `basic-page/home.php` | `ez-home` | `-` | /css/ui-v2.css | home.js (basic), sponsors.js | splide/splide.min.js |
| `/about` | `basic-page/about.php` | `ez-about` | `ez-about-hero` | /css/ui-about.css, /css/ui-header.css, /css/ui-theme.css | about.js (basic) | - |
| `/atoms` | `basic-page/atoms.php` | `ez-atoms` | `ez-atoms-hero` | /css/ui-atoms.css | atoms.js (basic) | flatpickr/flatpickr.min.js |
| `/icons` | `vendor-page/icons.php` | `ez-icons` | `ez-ic-hero` | /css/ui-icons.css | icons.js (basic) | lucide/umd/lucide.min.js |
| `/typography` | `basic-page/typography.php` | `ez-typography` | `ez-typo-hero` | /css/ui-typography.css | typography.js (basic) | - |
| `/tabs` | `basic-page/tabs.php` | `ez-tabs` | `ez-tabs-hero` | /css/ui-tabs.css | tabs.js (basic) | - |
| `/dashboard` | `basic-page/dashboard.php` | `ez-dashboard` | `ez-db-hero` | /css/ui-dashboard.css | dashboard.js (basic) | - |
| `/buttons` | `basic-page/buttons.php` | `ez-buttons` | `ez-btn-hero` | /css/ui-buttons.css | buttons.js (basic) | - |
| `/alerts-and-notifications` | `basic-page/alerts-and-notifications.php` | `ez-alerts-and-notifications` | `ez-alerts-hero` | /css/ui-alerts.css | alerts-and-notifications.js (basic) | pnotify/PNotify.js |
| `/tailwind-css` | `basic-page/tailwind-css.php` | `ez-tailwind` | `ez-tw-hero` | /css/ui-tailwind.css | tailwind-css.js (basic) | - |
| `/flatpickr` | `vendor-page/flatpickr.php` | `ez-flatpickr` | `ez-flatpickr-hero` | /css/ui-flatpickr.css | flatpickr.js (basic) | flatpickr/flatpickr.min.css, flatpickr/flatpickr.min.js |
| `/apexcharts` | `vendor-page/apexcharts.php` | `ez-apexcharts` | `ez-apexcharts-hero` | /css/ui-apexcharts.css | apexcharts.js (basic) | apexcharts/apexcharts.min.js |
| `/animate-style` | `vendor-page/animate-style.php` | `ez-animate` | `ez-an-hero` | /css/ui-animate-style.css | animate-style.js (basic) | animate/animate.min.css |
| `/tabulator` | `vendor-page/tabulator.php` | `ez-tabulator` | `ez-tabulator-hero` | /css/ui-tabulator.css | tabulator.js (basic) | luxon/luxon.min.js, tabulator/tabulator.min.js |
| `/splide` | `vendor-page/splide.php` | `ez-splide` | `ez-splide-hero` | /css/ui-splide.css | splide.js (basic) | splide/splide.min.css, splide/splide.min.js |
| `/redis-test` | `basic-page/redis-test.php` | `ez-redis-test` | `-` | - | redis-test.js (basic) | - |
| `/modal-form` | `basic-page/modal-form.php` | `ez-modal` | `ez-modal-hero` | /css/ui-modal.css | modal-form.js (basic) | splide/splide.min.js |
| `/blank-content` | `-` | `-` | `-` | - | blank-content.js (basic) | - |
| `/nprogress` | `vendor-page/nprogress.php` | `ez-nprogress` | `ez-np-hero` | /css/ui-nprogress.css | nprogress.js (basic) | - |
| `/grid` | `basic-page/grid.php` | `ez-grid` | `ez-grid-hero` | /css/ui-grid.css | grid.js (basic) | - |
| `/example-table` | `basic-page/example-table.php` | `flex-1` | `-` | - | example-table.js (basic) | jspdf/jspdf.plugin.autotable.min.js, jspdf/jspdf.umd.min.js, luxon/luxon.min.js, xlxs/xlsx.min.js |
| `/advanced-table` | `advanced-page/advanced-table.php` | `ez-advanced-table` | `ez-at-hero` | /css/ui-advanced-table.css | advanced-table.js (advanced) | jspdf/jspdf.plugin.autotable.min.js, jspdf/jspdf.umd.min.js, luxon/luxon.min.js, xlxs/xlsx.min.js |
| `/xlsx` | `vendor-page/xlsx.php` | `ez-xlsx` | `ez-xlsx-hero` | /css/ui-xlsx.css | xlsx.js (basic) | xlxs/xlsx.min.js |
| `/luxon` | `vendor-page/luxon.php` | `ez-luxon` | `ez-luxon-hero` | /css/ui-luxon.css | luxon.js (basic) | luxon/luxon.min.js |
| `/jspdf` | `vendor-page/jspdf.php` | `ez-jspdf` | `ez-jspdf-hero` | /css/ui-jspdf.css | jspdf.js (basic) | jspdf/jspdf.umd.min.js |
| `/qr-code-styling` | `vendor-page/qr-code-styling.php` | `ez-qr-code-styling` | `ez-qr-hero` | /css/ui-qr-code-styling.css | qr-code-styling.js (basic) | qrcode/qr-code-styling.js |
| `/pickr` | `vendor-page/pickr.php` | `ez-pickr` | `ez-pk-hero` | /css/ui-pickr.css | pickr.js (basic) | pickr/css/classic.min.css, pickr/pickr.min.js |
| `/login` | `advanced-page/login.php` | `ez-login` | `ez-lg-hero` | /css/ui-login.css | login.js (advanced) | - |
| `/form-wizard` | `advanced-page/form-wizard.php` | `ez-form-wizard` | `ez-fw-hero` | /css/ui-form-wizard.css | form-wizard.js (advanced) | - |
| `/accordions` | `basic-page/accordions.php` | `ez-accordions` | `ez-accordions-hero` | /css/ui-accordions.css | accordions.js (basic) | - |
| `/sponsors` | `sponsors-page/sponsors.php` | `ez-sponsors` | `ez-sponsors-hero` | /css/ui-sponsors.css | sponsors.js (basic), sponsors.js | splide/splide.min.js |
| `/tinymce` | `vendor-page/tinymce.php` | `ez-tinymce` | `ez-tm-hero` | /css/ui-tinymce.css | tinymce.js (basic) | tinymce/langs/id.js, tinymce/tinymce.min.js |
| `/timeline` | `basic-page/timeline.php` | `ez-timeline` | `ez-tl-hero` | /css/ui-timeline.css | timeline.js (basic) | - |
| `/gallery` | `advanced-page/gallery.php` | `ez-gallery` | `ez-gl-hero` | /css/ui-gallery.css | gallery.js (advanced) | imagesloaded/imagesloaded.pkgd.min.js, masonry/masonry.pkgd.min.js, splide/splide.min.js |
| `/masonry` | `vendor-page/masonry.php` | `ez-masonry` | `ez-ms-hero` | /css/ui-masonry.css | masonry.js (basic) | masonry/masonry.pkgd.min.js |
| `/imagesloaded` | `vendor-page/imagesloaded.php` | `ez-imagesloaded` | `ez-il-hero` | /css/ui-imagesloaded.css | imagesloaded.js (basic) | imagesloaded/imagesloaded.pkgd.min.js |
| `/hero-sections` | `basic-page/hero-sections.php` | `ez-hero` | `ez-hero-hero` | /css/ui-hero.css | hero-sections.js (basic) | imagesloaded/imagesloaded.pkgd.min.js, splide/splide.min.js |
| `/tom-select` | `vendor-page/tom-select.php` | `ez-tom-select` | `-` | /css/ui-tom-select.css | tom-select.js (basic) | tom/js/tom-select.complete.min.js |
| `/profile` | `advanced-page/profile.php` | `ez-profile` | `ez-pf-hero` | /css/ui-profile.css | profile.js (advanced) | imagesloaded/imagesloaded.pkgd.min.js, masonry/masonry.pkgd.min.js, splide/splide.min.js, tinymce/tinymce.min.js |

Catatan:
- `home` memakai `/css/ui-v2.css` dan partial `vendor-page/for-home.php` (di situs induk partial ini sengaja tidak diubah).
- Halaman `401/403/404/500/503` memakai layout error-page (`ErrorPageView.php`), tanpa sidebar.
- `redis-test`, `blank-content`, `about`, `sponsors` adalah halaman khusus; `tom-select`, `example-table`, `hero-sections` memakai komponen vendor masing-masing.
- Daftar halaman tanpa sidebar di situs induk: `401, 403, 500, 503, 404, home, about, login`.
- Prefix hero halaman docs/vendor mengikuti pola `ez-<prefix>-hero` / `ez-<prefix>-hero-icon` (fix9), dashboard `ez-db-hero` / `ez-db-hero-icon`, profile `ez-pf-hero`.
