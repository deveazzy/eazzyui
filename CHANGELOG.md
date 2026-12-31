# Changelog

Semua perubahan penting proyek EazZy UI dicatat di file ini. Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan penomoran versi mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [2.0.0] - 2026-12-31

Rilis besar v2 dengan redesign menyeluruh dan penambahan halaman aplikasi.

### Ditambahkan

- Redesign 40+ halaman showcase dengan CSS ter-scope per halaman.
- Halaman Manajemen Data (`/data-management`): tabel pohon 3 level (perusahaan, cabang, produk), CRUD modal dengan validasi, grafik status dan nilai, filter/pencarian, pagination persisten, scroll horizontal, serta ekspor/impor CSV, XLSX, dan PDF.
- Header modular (`SiteHeader`) dengan mega menu, menu mobile, pencarian, dan pengaturan tema/bahasa.
- Tema gelap/terang dengan token warna dan preferensi tersimpan.
- Dukungan bahasa Indonesia/Inggris dengan kamus terpusat.
- Halaman dashboard, gallery, profile, login, form wizard, dan halaman demo vendor baru.
- Aset gambar showcase, hero, modal, logo mini (`logo-40` s.d. `logo-112`), serta skill agent di `public/assets/skills/eazzy-ui-project/`.
- Dokumentasi publik: `README.md`, `CHANGELOG.md`, `CONTRIBUTING.md`, `SECURITY.md`, template issue/PR, dan workflow CI.
- Router `public/router.php` untuk menjalankan situs dengan PHP built-in server.
- Utilitas `tools/scope-css.py` untuk membangun CSS halaman ter-scope.

### Diubah

- Struktur layout header/sidebar/footer dirapikan dan dipisahkan menjadi komponen yang lebih modular.
- Metadata project diselaraskan: nama paket `eazzy-ui`, versi `2.0.0`, lisensi MIT, dan tautan repositori `deveazzy/eazzyui`.
- Domain dan tautan lama diperbarui ke `https://ui.eaz-zy.site`.
- Aset vendor disertakan di repositori (tanpa source map) agar clone dapat langsung dijalankan.
- Konfigurasi webpack diperbaiki (`isProduction`, path relatif) dan skrip lint ditambahkan.

### Diperbaiki

- Ikon pohon Tabulator pada halaman Manajemen Data dibersihkan (hanya chevron, node leaf tanpa toggle).
- Ekspor data Manajemen Data menyertakan seluruh turunan pohon, termasuk saat filter aktif.
- Impor CSV/XLSX dibuat permisif terhadap data kosong dan header.
- Duplikasi kontrol pagination dihilangkan dan ukuran halaman dipertahankan lintas rebuild/bahasa.
- Kolom Aksi Tabulator autofit tanpa terpotong dan tabel memiliki scroll horizontal bertema.
- Placeholder logo eksternal di sidebar diganti logo lokal hasil downscale dari aset 512px.
- Include relatif pada homepage dan template `blank-page.php` diperbaiki agar berjalan bersih di PHP built-in server tanpa warning.
- Entri sitemap basi (`/widgets`) dihapus dan `/advanced-table` diarahkan ke `/data-management`.

### Catatan rilis

- Folder `public/assets/file/` (arsip zip) dan `public/assets/vendor/**/*.map` tidak disertakan dalam repositori.
- Packaging npm/Composer sebagai library mandiri direncanakan untuk rilis berikutnya.

## [1.0.0] - 2025-08-02

- Rilis awal EazZy UI: boilerplate halaman PHP, CSS global, JS dasar, dan aset visual.

[2.0.0]: https://github.com/deveazzy/eazzyui/releases/tag/v2.0.0
