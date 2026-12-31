---
name: EazZy UI Project
description: EazZy UI design system + project workflow (ui.eaz-zy.site). ALWAYS use this skill whenever the user asks to create or build ANY new website, landing page, dashboard, admin panel, web app, or new page (PHP/HTML/JS), even if they do not mention EazZy UI, so the result matches the user's existing EazZy UI look: exact tokens, hero, components, fonts, icons, vendor assets (manifest.json), scoped Tailwind CSS. Also use when working on the EazZy UI site itself: audit/fix UI consistency, update ID/EN dictionary, deploy safely with eaz-zy, back up, and verify with Selenium.
---

# EazZy UI Project

Gunakan skill ini untuk dua hal:

1. **Proyek baru / halaman baru dengan EazZy UI** — langsung pakai referensi visual & aset di skill ini (`manifest.json`, `references/design-system.md`, `references/components.md`, `references/assets-manifest.md`, `references/new-project.md`, `templates/`, `scripts/pull-assets.sh`). Jangan mencari-cari atau menebak warna, font, kelas, ikon, path vendor, atau versi library: semuanya sudah tercatat di manifest dan referensi. Base URL aset: `https://ui.eaz-zy.site`.
2. **Mengerjakan situs EazZy UI sendiri** (`https://ui.eaz-zy.site`) — audit/redesign halaman, penyelarasan komponen dengan halaman acuan, CSS ter-scoped, i18n ID/EN, deploy, backup, dan verifikasi.

## Mode Proyek Baru (jalankan berurutan)

1. Baca `manifest.json` (data mesin: token warna light/dark, font, Tailwind v4.1.11, peta halaman, katalog vendor + global, daftar aset).
2. Baca `references/new-project.md` untuk langkah membuat proyek/halaman dari nol.
3. Tarik aset resmi: `bash scripts/pull-assets.sh <dest>/public [vendor ...]` (menyalin font Inter, CSS global, logo/favicon, JS inti, Lucide, NProgress, layout header/footer dari ui.eaz-zy.site).
4. Pilih blueprint & starter sesuai jenis halaman: baca `references/page-structures.md`, lalu salin `templates/pages/<jenis>.php` (`dashboard.php`, `profile.php`, `table.php`, `form-login.php`) atau `templates/page-starter.php`; kerangka layout offline ada di `templates/layout/` (snapshot bertanggal, source of truth tetap live).
5. Salin komponen dari `references/components.md` dan pakai `templates/custom.css` + `templates/input.css` + `templates/app.js` + `templates/index-skeleton.php`.
6. Butuh membandingkan DOM nyata? Jalankan `bash scripts/pull-page.sh dashboard profile atoms login` untuk menarik HTML hasil render halaman referensi ke `./reference-pages/`.
7. Jika pengguna pemula, arahkan ke `PANDUAN-PEMULA.md` dan `examples/index.html` (+ `examples/starter.css`) yang bisa langsung dibuka tanpa build.
8. Ikuti checklist `references/new-project.md` §5 sebelum selesai.

Aturan singkat proyek baru: root `.ez-<halaman>`, hero `ez-<prefix>-hero` + ikon `ez-<prefix>-hero-icon`, font Inter, Lucide (`aria-hidden="true"` pada ikon dekoratif), Tailwind v4.1.11 ter-scope, tema `html[data-theme="dark"]` + storage `eaz-theme`, bahasa `eaz-lang`, event `eaz:themechange` / `eaz:languagechange`. Halaman acuan live: `/dashboard`, `/profile`, `/atoms`.

## Prinsip Wajib

1. **Jangan mengubah fungsi, routing, link, ikon, include vendor, ID/kelas/data lama, atau perilaku yang sudah benar.**
2. **Dashboard dan halaman yang sudah seragam** (dashboard, gallery, advanced-table, form-wizard, login, profile) adalah acuan struktur; jangan ubah halaman yang sudah seragam kecuali diminta eksplisit.
3. Semua perubahan harus **bertahap dan terverifikasi**: backup → edit lokal → cek sintaks → build/scope CSS bila perlu → deploy → verifikasi lokal/remote → dokumentasi → cleanup.
4. **Jangan menyentuh** `uiux.zip`, `pages/content/basic-page/partials/HeadAssetsGuide.php`, `pages/content/vendor-page/for-home.php`, file NProgress/Masonry/ImagesLoaded/sidebar-left, atau file di luar temuan, kecuali diminta eksplisit.
5. Gunakan **`eaz-zy`** untuk akses server; jangan pakai `scp`/`ssh` manual.
6. Jangan pernah membunuh Firefox user PID 1575. Hanya matikan headless Firefox/geckodriver yang dibuat sendiri; jangan hapus `/tmp/opencode/geckodriver` dan `geckodriver.tar.gz`.
7. Semua kode baru mengikuti standar proyek: **Semantic HTML, Clean Code, OOP (PHP `final class` + JS class/controller), CSS terisolasi `.ez-<halaman>`**, hindari komentar berlebihan, dan pertahankan state demo saat ganti bahasa.

## Lokasi Penting

- **Situs live:** `https://ui.eaz-zy.site`
- **Server:** `eazzy@192.168.100.3:2222`
- **Webroot remote:** `/www/wwwroot/ui.eaz-zy.site/public`
- **Helper deploy:** `/home/eazzy/bin/eaz-zy` (konfigurasi `/home/eazzy/Downloads/helper/config.json`)
- **Salinan kerja lokal:** `/tmp/opencode/site` (hanya sebagian file; CSS hasil build lengkap ada di remote)
- **Tool CSS:** `/tmp/opencode/twbuild/node_modules/.bin/tailwindcss` (atau symlink `./node_modules/.bin/tailwindcss`), `/tmp/opencode/scope-css.py`
- **Backup:** `/home/eazzy/backup/ui-<tahap>-<tanggal>/` (`local/`, `remote/`, `current-remote.tgz`, `ui-<tahap>-backup.tgz`)
- **Arsip sumber & tools:** `/home/eazzy/Downloads/helper/ui-audit-fix-src/` (`orig-fixN/`, `pages/`, `css/`, `config/`, `js/`, `tools/`)
- **Dokumentasi wajib:** `/home/eazzy/Downloads/helper/README.md` dan `/home/eazzy/Downloads/context/README.md`
- **Python Selenium libs:** `/tmp/opencode/pylibs`; geckodriver `/tmp/opencode/geckodriver`

Detail arsitektur ada di `references/project-map.md`; perintah lengkap ada di `references/workflows.md`; pola verifikasi ada di `references/verification.md`.

## Alur Kerja Standar

1. **Audit dulu, jangan asal edit.**
   - Identifikasi temuan dan batasi cakupan.
   - Bandingkan halaman dengan acuan dashboard/profile (struktur hero, class `ez-<prefix>-hero`/`ez-<prefix>-hero-icon`, `aria-hidden`, wrapper/main, pemuatan aset, token warna).
   - Ingat: sebagian `i[data-lucide]` di source bisa berupa contoh kode/nowdoc, bukan markup nyata; bedakan dengan HTML live.

2. **Tentukan file yang disentuh & backup.**
   - Buat backup lokal (`local/`), tarik salinan remote (`remote/` + `current-remote.tgz`), lalu buat `ui-<tahap>-backup.tgz`.
   - Salin file asli sebelum diedit ke `helper/ui-audit-fix-src/orig-fixN/`.

3. **Edit lokal di `/tmp/opencode/site`.**
   - PHP halaman: jangan rusak logika/ID/data; ikuti pola OOP & semantic HTML.
   - Jangan menambah teks ID baru tanpa memperbarui kamus EN.

4. **CSS (bila menyentuh tampilan/token):**
   - Edit `css-<halaman>/custom.css` (dan `input.css` bila perlu).
   - Build Tailwind terpisah, lalu scope dengan `scope-css.py` ke `.ez-<halaman>`.
   - **Penting:** cek dulu apakah hasil build dari source lokal sama dengan CSS remote; source lokal bisa tertinggal dari build remote. Jangan rebuild buta jika ada perbedaan tak terduga.
   - Upload hasil ke `public/css/ui-<halaman>.css`, lalu bump query `?v=YYYYMMDD-N` di `config/asset-config.php`.

5. **Deploy aman.**
   - Stage file ke `/tmp/ui-<tahap>/` di remote.
   - Jalankan `php -l` via `eaz-zy run` untuk semua file PHP (tidak ada PHP CLI lokal).
   - Install dengan `install -o www -g www -m 644 ...`.
   - Hapus `/tmp/ui-<tahap>` remote setelah selesai.

6. **Verifikasi.**
   - Cek HTTP 200 + tidak ada warning PHP.
   - Verifikasi MD5 lokal vs remote untuk semua file yang diubah.
   - Jalankan verifikasi browser (Selenium) untuk route yang diubah: desktop & mobile 390/450 tanpa overflow, console bersih, ID/EN/restore ID untuk halaman/teks terdampak, state demo dipertahankan.
   - Jika ada error JS/CSS: perbaiki di lokal → build/deploy ulang → ulangi sampai bersih.

7. **Dokumentasi & cleanup.**
   - Perbarui `helper/README.md` dan `context/README.md` dengan ringkasan perubahan, verifikasi, MD5/backup/arsip.
   - Salin sumber & tools baru ke `helper/ui-audit-fix-src/`.
   - Bersihkan temp lokal/remote dan pastikan tidak ada headless Firefox/geckodriver tersisa.

## Jawaban & Komunikasi

- Utamakan bahasa Indonesia, ringkas, dengan path file yang jelas.
- Laporkan apa yang berubah, apa yang sengaja di-skip, hasil verifikasi (`PASS/FAIL`), lokasi backup/arsip, dan catatan penting.
- Jangan mengklaim verifikasi yang tidak dijalankan.

## Referensi

**Design system & proyek baru:**
- `PANDUAN-PEMULA.md` — panduan berbahasa Indonesia untuk pemula (coba langsung, unduh aset, salin komponen, tema, vendor, hosting, troubleshooting).
- `examples/index.html` — contoh halaman jadi yang bisa langsung dibuka/diedit; `examples/starter.css` — CSS halaman ter-scope untuk contoh tersebut.
- `manifest.json` — data mesin token, aset, vendor, peta 44 halaman live.
- `references/design-system.md` — token warna light/dark, tipografi, struktur hero, tema/bahasa, prinsip kode.
- `references/components.md` — komponen copy-paste (hero, panel, fitur, tombol, chip, form, alert, header/footer).
- `references/assets-manifest.md` — katalog URL aset & library vendor + global, urutan `<head>`/script.
- `references/pages-index.md` — indeks route live: sumber, root class, hero class, CSS, JS, vendor.
- `references/page-structures.md` — blueprint DOM per pola halaman (shell global, dashboard, dokumentasi/TOC, landing, login, tabel, form wizard, galeri, profil, error) + aturan penamaan.
- `references/new-project.md` — langkah membuat proyek baru + checklist.
- `templates/` — `page-starter.php`, `index-skeleton.php`, `input.css`, `custom.css`, `app.js`.
- `templates/pages/` — starter halaman siap pakai: `dashboard.php`, `profile.php`, `table.php`, `form-login.php` (+ `README.md`).
- `templates/layout/` — snapshot bertanggal 31 Des 2026 `SiteHeader.php`, `header.php`, `footer.php`, `sidebar-left.php` (+ `README.md`) sebagai kerangka offline; source of truth tetap live.
- `scripts/pull-assets.sh` — unduh aset dasar/vendor dari ui.eaz-zy.site ke proyek baru.
- `scripts/pull-page.sh` — tarik HTML hasil render halaman referensi live (`https://ui.eaz-zy.site/<route>`) ke folder lokal untuk membandingkan DOM.

**Workflow situs induk:**
- `references/project-map.md` — peta struktur proyek, konfigurasi, halaman.
- `references/workflows.md` — perintah backup, build CSS, deploy, i18n, dan dokumentasi.
- `references/verification.md` — pola pengecekan raw HTML, Selenium, console noise, dan MD5.
- `scripts/scope-css.py` — scoper CSS Tailwind (salinan dari tool proyek).
