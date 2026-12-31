# Workflow & Perintah Praktis

Semua perintah dijalankan dari salinan kerja lokal `/tmp/opencode/site` (kecuali perintah remote via `eaz-zy`).

## 1. Backup Sebelum Edit

Tentukan manifest file yang akan diubah, misalnya `/tmp/opencode/tools/fixN_files.txt`:

```bash
cd /tmp/opencode/site
FILES=$(cat /tmp/opencode/tools/fixN_files.txt)
# salin lokal
while read rel; do
  mkdir -p "/home/eazzy/backup/ui-audit-fixN-$(date +%Y%m%d)/local/$(dirname "$rel")"
  cp "$rel" "/home/eazzy/backup/ui-audit-fixN-$(date +%Y%m%d)/local/$rel"
  mkdir -p "/home/eazzy/Downloads/helper/ui-audit-fix-src/orig-fixN/$(dirname "$rel")"
  cp "$rel" "/home/eazzy/Downloads/helper/ui-audit-fix-src/orig-fixN/$rel"
done < /tmp/opencode/tools/fixN_files.txt
```

Backup remote + tar:

```bash
cd /tmp/opencode/site
REMOTE_FILES=$(sed 's#^#public/#' /tmp/opencode/tools/fixN_files.txt | tr '\n' ' ')
/home/eazzy/bin/eaz-zy run "tar czf /tmp/ui-fixN-current.tgz $REMOTE_FILES"
/home/eazzy/bin/eaz-zy get /tmp/ui-fixN-current.tgz \
  /home/eazzy/backup/ui-audit-fixN-YYYYMMDD/current-remote.tgz
tar xzf /home/eazzy/backup/ui-audit-fixN-YYYYMMDD/current-remote.tgz \
  -C /home/eazzy/backup/ui-audit-fixN-YYYYMMDD/remote
/home/eazzy/bin/eaz-zy run 'rm -f /tmp/ui-fixN-current.tgz'
```

Buat tgz gabungan setelah selesai:

```bash
tar czf /home/eazzy/backup/ui-audit-fixN-bar.tgz \
  -C /home/eazzy/backup ui-audit-fixN-YYYYMMDD
mv /home/eazzy/backup/ui-audit-fixN-bar.tgz \
  /home/eazzy/backup/ui-audit-fixN-YYYYMMDD/ui-audit-fixN-backup.tgz
```

## 2. Build CSS Per Halaman (Hanya Jika Perlu)

```bash
cd /tmp/opencode/site
./node_modules/.bin/tailwindcss -i css-<halaman>/input.css \
  -o /tmp/opencode/<halaman>-raw.css --minify
python3 /tmp/opencode/scope-css.py /tmp/opencode/<halaman>-raw.css \
  css/ui-<halaman>.css .ez-<halaman>
```

- Cek `input.css` memuat `@import "./custom.css"` dan `@source` ke halaman/JS terkait (plus `partials/HeadAssetsGuide.php` bila dipakai).
- **Sebelum deploy**, bandingkan/verifikasi bahwa build dari source lokal tidak menghilangkan style yang ada di remote. Jika source lokal tertinggal, ambil CSS remote dulu:

```bash
/home/eazzy/bin/eaz-zy run 'cat /www/wwwroot/ui.eaz-zy.site/public/css/ui-<halaman>.css' \
  > /tmp/opencode/<halaman>-remote.css
```

- Bump query di `config/asset-config.php`, contoh:
  `ui-<halaman>.css?v=20261231-1` → `ui-<halaman>.css?v=20261231-2`.

## 3. Deploy Aman

Stage file ke folder lokal dengan struktur sama, tar, upload, cek sintaks, install:

```bash
cd /tmp/opencode/site
rm -rf /tmp/opencode/fixN-stage
while read rel; do
  mkdir -p "/tmp/opencode/fixN-stage/public/$(dirname "$rel")"
  cp "$rel" "/tmp/opencode/fixN-stage/public/$rel"
done < /tmp/opencode/tools/fixN_files.txt
tar czf /tmp/opencode/fixN-stage.tar.gz -C /tmp/opencode/fixN-stage public

/home/eazzy/bin/eaz-zy run 'rm -rf /tmp/ui-fixN && mkdir -p /tmp/ui-fixN'
/home/eazzy/bin/eaz-zy put /tmp/opencode/fixN-stage.tar.gz /tmp/ui-fixN/fixN.tar.gz
/home/eazzy/bin/eaz-zy run 'tar xzf /tmp/ui-fixN/fixN.tar.gz -C /tmp/ui-fixN && \
  find /tmp/ui-fixN/public -name "*.php" -print0 | xargs -0 -n1 php -l'
/home/eazzy/bin/eaz-zy root 'cd /tmp/ui-fixN/public && \
  find . -name "*.php" -print0 | xargs -0 -I{} install -o www -g www -m 644 "{}" \
  "/www/wwwroot/ui.eaz-zy.site/public/{}"'
/home/eazzy/bin/eaz-zy run 'rm -rf /tmp/ui-fixN'
```

- Untuk file non-PHP (CSS/JS/static): install juga dengan `install -o www -g www -m 644` ke path `public/...` yang sesuai; untuk direktori baru buat `install -d -o www -g www -m 755`.
- Verifikasi MD5:

```bash
cd /tmp/opencode/site
FILES=$(sed 's#^#public/#' /tmp/opencode/tools/fixN_files.txt | tr '\n' ' ')
/home/eazzy/bin/eaz-zy run "md5sum $FILES" | awk '{print $1}' > /tmp/opencode/tools/fixN_remote_md5.txt
xargs md5sum < /tmp/opencode/tools/fixN_files.txt | awk '{print $1}' > /tmp/opencode/tools/fixN_local_md5.txt
diff /tmp/opencode/tools/fixN_remote_md5.txt /tmp/opencode/tools/fixN_local_md5.txt
```

## 4. i18n ID/EN

1. Edit/tambah teks ID di halaman PHP/JS.
2. Buat `i18n/build_<tahap>_additions.py` yang menghasilkan `<tahap>_additions.json` (struktur sama dengan builder sebelumnya; lihat `Downloads/helper/ui-*-src/tools/i18n/`).
3. Jalankan `python3 build_<tahap>_additions.py`, lalu `python3 build_dict.py` untuk membangun ulang `dictionary.json` dan `content-translations.js`.
4. Bump `DICTIONARY_VERSION` di `js/data/content-translations.js` dan samakan query import:
   - `js/modules/i18n.js`: import `content-translator.js?v=<VERSI>`
   - `js/header.js`: import `modules/i18n.js?v=<VERSI>`
5. Copy hasil ke `/tmp/opencode/site`, deploy bersama file halaman, verifikasi EN/restore ID.

> Jangan menambah teks ID baru tanpa entri EN. Teks dinamis/`aria-label`/placeholder/option/pesan JS juga harus tercakup; pertahankan state demo saat ganti bahasa.

## 5. Verifikasi Pola Lama

- Lihat `references/verification.md`.
- Script verifikasi disimpan di `tools/verify_fixN.py` + log; sumber & tools diarsipkan ke `helper/ui-audit-fix-src/tools/`.

## 6. Dokumentasi & Arsip

- Tambahkan bagian ringkas ke dua file:
  - `/home/eazzy/Downloads/helper/README.md`
  - `/home/eazzy/Downloads/context/README.md`
- Isi: apa yang berubah, file yang di-skip/tidak disentuh, hasil verifikasi (`N/N PASS`), `php -l`, MD5/ringkasan, backup/arsip, catatan temp/headless.
- Salin file sumber yang diubah ke `/home/eazzy/Downloads/helper/ui-audit-fix-src/` dengan struktur `pages/content/...`, `css/...`, `config/...`, `js/...`; tools ke `tools/`.
- Bersihkan temp remote (`/tmp/ui-fixN`) dan pastikan tidak ada proses headless tersisa.
