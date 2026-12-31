# Snapshot Layout Global EazZy UI (31 Des 2026)

Salinan apa adanya dari `https://ui.eaz-zy.site/layout/` (sumber: `public/layout/` di server). Dipakai sebagai **cadangan/kerangka offline** saat membuat proyek baru; source of truth tetap situs live dan `scripts/pull-assets.sh` (yang mengunduh file yang sama ke proyek baru).

| File | Isi |
|---|---|
| `SiteHeader.php` | Renderer header global: brand, nav desktop (`#desktop-nav-container`), toggle tema (`#theme-toggle`), switch bahasa (`data-lang="id/en"`), tombol menu mobile (`#menu-btn`), mega menu (`#mega-menu`), menu mobile (`#mobile-menu`), `#header-sentinel`. |
| `header.php` | `require_once SiteHeader.php` lalu `echo (new SiteHeader())->render();` |
| `footer.php` | `<footer class="ez-footer">` dengan tautan sitemap dan copyright. |
| `sidebar-left.php` | Sidebar kiri desktop + FAB menu mobile + avatar tetap (dipakai hanya jika layout halaman `sidebar-left`). |

## Cara pakai di proyek baru
1. Salin folder ini ke `public/layout/` di proyek baru (atau biarkan `scripts/pull-assets.sh` mengambilnya dari live).
2. Pastikan `templates/index-skeleton.php` di-include dari root agar memanggil:
   - `layout/header.php` → header
   - `pages/content/.../<halaman>.php` → konten halaman
   - `layout/footer.php` → footer
3. `sidebar-left.php` bersifat opsional; hanya disertakan bila halaman memakai layout sidebar.
4. Struktur detail tiap halaman ada di `references/page-structures.md`.
