# Starter Halaman EazZy UI

Kerangka halaman PHP murni (fragmen konten, tanpa `<html>/<head>/<body>`) yang mengikuti pola DOM halaman live di `https://ui.eaz-zy.site`. Blueprint lengkap tiap pola ada di `references/page-structures.md`.

| File | Acuan live | Root / Prefix | Isi |
|---|---|---|---|
| `dashboard.php` | `/dashboard` | `ez-dashboard` / `ez-db-` | Hero standar, section fitur, panel statistik, aksi cepat, footnote. |
| `profile.php` | `/profile` | `ez-profile` / `ez-pf-` | Hero, fitur, header profil, tab Postingan/Galeri/Produk, modal edit profil. |
| `table.php` | `/advanced-table` | `ez-advanced-table` / `ez-at-` | Hero, fitur, toolbar cari/ekspor CSV, tabel responsif, paginasi. |
| `form-login.php` | `/login` | `ez-login` / `ez-lg-` | Hero, fitur, panel form login 2 kolom + validasi + toggle sandi. |

## Cara pakai
1. Salin file ke `pages/content/<kategori>/<halaman>.php` di proyek Anda.
2. Ganti nama class/root/prefix `ez-<prefix>-` sesuai halaman (lihat aturan di `references/page-structures.md` §12).
3. Pastikan halaman di-include oleh router/switch proyek dan dimuat di dalam shell `templates/index-skeleton.php`.
4. Build CSS dari `templates/input.css` + `templates/custom.css`, scope ke `.ez-<halaman>` dengan `scripts/scope-css.py`.
5. Tandai semua ikon dekoratif dengan `aria-hidden="true"` dan panggil `lucide.createIcons()` setelah DOM siap.
6. Cocokkan hasil akhir dengan DOM nyata via `bash scripts/pull-page.sh <route>`.

Semua data di starter bersifat statis/contoh; ganti dengan data backend Anda.
