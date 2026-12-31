# Kontribusi ke EazZy UI

Terima kasih telah tertarik berkontribusi. Panduan ini membantu menjaga proyek tetap rapi, konsisten, dan mudah dirawat.

## Alur kerja

1. **Fork** repositori dan clone hasil fork Anda.
2. Buat branch baru dari `main`:
   ```bash
   git switch -c fitur/nama-singkat
   ```
3. Lakukan perubahan yang fokus pada satu topik.
4. Jalankan verifikasi lokal:
   ```bash
   npm run lint:php
   npm run check:js
   ```
   Atau minimal `php -l` untuk file PHP yang berubah dan `node --check` untuk file JS.
5. Commit dengan pesan yang jelas, lalu push ke fork Anda dan buka Pull Request ke branch `main`.

## Standar perubahan

- **Pertahankan** ID, class, tautan, dan fungsi yang sudah ada kecuali memang menjadi bagian dari perbaikan.
- Jangan mengubah `public/assets/file/` atau menambahkan arsip zip besar ke repositori.
- Utility Tailwind global ada di `public/css/style.css`; gaya khusus halaman ditulis di `public/css-<halaman>/custom.css` dan di-scope ke `.ez-<halaman>` agar tidak memengaruhi halaman lain.
- Sertakan teks dwibahasa (ID/EN) melalui kamus terpusat bila menambah teks baru.
- Pastikan komponen mendukung tema terang/gelap dan tidak menyebabkan overflow horizontal di mobile.
- Hindari `console.log` debug dan placeholder eksternal (`placehold.co`) untuk aset utama.
- Jangan menyertakan `.env`, kredensial, atau berkas rahasia lain.

## Melaporkan bug

Gunakan template issue **Bug report** dan sertakan:

- Langkah reproduksi.
- URL atau route halaman.
- Browser/perangkat.
- Screenshot atau pesan error konsol bila ada.

## Usulan fitur

Gunakan template issue **Feature request** dan jelaskan masalah yang ingin diselesaikan, bukan hanya solusi teknisnya.

## Lisensi kontribusi

Dengan mengirimkan pull request, Anda menyetujui kontribusi Anda dirilis di bawah lisensi MIT proyek ini.
