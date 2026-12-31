# Panduan Pemula — Cara Menggunakan EazZy UI

Panduan ini untuk Anda yang **baru pertama kali** memakai EazZy UI (https://ui.eaz-zy.site). Tidak perlu pengalaman Tailwind, PHP, atau JavaScript. Ikuti langkahnya dari atas.

> **Inti cara kerjanya:** EazZy UI adalah kumpulan **CSS, font, ikon, komponen HTML, dan library JavaScript** yang sudah seragam. Anda tinggal memakai file CSS-nya lalu menyalin potongan HTML (komponen) ke halaman Anda. Tidak ada framework wajib — HTML biasa pun bisa.

Panduan ini punya file contoh yang bisa langsung dibuka: [`examples/index.html`](examples/index.html) (CSS halaman pendampingnya: [`examples/starter.css`](examples/starter.css)).

---

## 1. Pilih Cara Menggunakan

| Cara | Cocok untuk | Perlu unduh? |
|---|---|---|
| **A. Coba langsung file contoh** | Ingin lihat hasilnya dulu dalam 1 menit | Tidak (pakai link ke ui.eaz-zy.site) |
| **B. Ambil komponen untuk proyek sendiri** | HTML/CSS/JS biasa, Laravel, React, dll. | Disarankan ya (aset disalin ke proyek) |
| **C. Minta agent AI membuatkan** | Malas menulis kode, ingin cepat | Agent yang mengurus |

Ikuti bagian **2 (Coba Langsung)** dulu, lalu lanjut ke bagian yang Anda butuhkan.

---

## 2. Coba Langsung (1 Menit, Tanpa Install)

1. Buat folder baru di komputer Anda, misalnya `belajar-eazzy`.
2. Salin file `examples/index.html` ke folder tersebut. (File ini sudah menautkan CSS halaman `starter.css` dari `ui.eaz-zy.site`, jadi cukup satu file untuk mencoba. Jika ingin mengedit CSS-nya secara lokal, salin juga `examples/starter.css` lalu ganti URL-nya menjadi `starter.css`.)
3. Buka terminal di folder itu, lalu jalankan salah satu:

```bash
# Jika ada Python 3
python3 -m http.server 8080

# atau jika ada PHP
php -S localhost:8080

# atau jika pakai VS Code: klik kanan index.html > Open with Live Server
```

4. Buka browser ke `http://localhost:8080`.
5. Coba klik tombol **bulan/matahari** di kanan atas untuk ganti mode terang/gelap.

> Kenapa tidak langsung klik dua kali `index.html`? Sebenarnya bisa, tapi menjalankan lewat server lokal lebih mendekati kondisi website sungguhan dan menghindari masalah path/JS/CORS.

File contoh itu sudah memuat:
- Font Inter + Tailwind EazZy UI + tema gelap/terang (`ui-theme.css`) — diambil dari `https://ui.eaz-zy.site`.
- Ikon Lucide.
- Hero ala dashboard, kartu fitur, panel, tombol, dan form.
- Toggle mode terang/gelap yang tersimpan di browser.

---

## 3. Cara Mengunduh Skill / Aset

### Opsi 1 — Unduh zip skill (paling mudah)

- Unduh: `https://ui.eaz-zy.site/assets/file/eazzy-ui-project-skill-20261231-5.zip`
- Ekstrak zip → Anda akan mendapat folder `eazzy-ui-project/`.

Ekstrak zip di Windows: klik kanan → **Extract All**.
Di Linux/macOS:

```bash
unzip eazzy-ui-project-skill-20261231-5.zip
```

> Ingin kode sumber lengkap situs EazZy UI (seperti arsip GitHub)? Unduh `https://ui.eaz-zy.site/assets/file/eazzy-ui-v2.zip`.

### Opsi 2 — Unduh aset UI ke proyek Anda

Semua aset EazZy UI ada di `https://ui.eaz-zy.site`. Untuk proyek baru, aset minimum yang disarankan:

```text
proyek-saya/
├── index.html
└── assets/
    ├── fonts/inter-latin-wght-normal.woff2
    ├── images/logo.svg (+ favicon)
    ├── css/fonts.css
    ├── css/style.css
    ├── css/ui-theme.css
    └── vendor/lucide/umd/lucide.min.js
```

Cara cepat otomatis (jika skill ada di komputer dan ada `bash` + `curl`):

```bash
cd eazzy-ui-project
bash scripts/pull-assets.sh /path/ke/proyek-saya/public
```

Cara manual tanpa terminal: buka alamat berikut di browser lalu **Ctrl+S** (Simpan sebagai) dengan path yang sama seperti di atas:

- `https://ui.eaz-zy.site/css/fonts.css`
- `https://ui.eaz-zy.site/css/style.css`
- `https://ui.eaz-zy.site/css/ui-theme.css`
- `https://ui.eaz-zy.site/assets/fonts/inter-latin-wght-normal.woff2`
- `https://ui.eaz-zy.site/assets/images/logo.svg`
- `https://ui.eaz-zy.site/assets/vendor/lucide/umd/lucide.min.js`

Untuk library tambahan (Splide, Flatpickr, XLSX, dll.) lihat tabel lengkap di `references/assets-manifest.md`.

### Opsi 3 — Pakai dengan Agent AI

Jika memakai agent yang bisa membaca skill (misalnya OpenCode/Claude dengan skill `eazzy-ui-project`), cukup tulis prompt seperti:

> "Buat halaman katalog produk dengan EazZy UI. Gunakan hero dashboard, grid kartu fitur, dan form kontak. Ikuti `manifest.json` dan `references/components.md`."

Agent akan memakai token, kelas, ikon, dan aset yang sudah tercatat tanpa menebak.

---

## 4. Mengenal Anatomi Halaman EazZy UI

Semua halaman EazZy UI memakai pola yang sama seperti dashboard:

```html
<main class="ez-starter">
  <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
    <header class="ez-st-hero ..."> ... hero ... </header>   <!-- judul besar + chip + CTA -->
    <section class="scroll-mt-28"> ... fitur ... </section>
    <section class="scroll-mt-28"> ... panel/form ... </section>
  </div>
</main>
```

Hal penting yang perlu diingat:

1. **Root class `.ez-<halaman>`** (contoh `.ez-starter`) — semua CSS halaman dibungkus di class ini agar tidak saling bertabrakan.
2. **Hero** memakai class `ez-<prefix>-hero` dan ikonnya `ez-<prefix>-hero-icon`.
3. **Ikon** selalu `<i data-lucide="nama-ikon" ... aria-hidden="true"></i>` dan setelah halaman dimuat jalankan `lucide.createIcons()`.
4. **Warna & tema** diatur oleh variabel CSS dan `ui-theme.css`; mode gelap aktif dengan atribut `<html data-theme="dark">`.
5. **`style.css` vs `starter.css`:** `css/style.css` berisi utilitas global (layout/header). Kelas halaman seperti `bg-slate-950`, `rounded-[2rem]`, `grid-cols-3`, dan style hero ada di **CSS halaman yang sudah di-scope** (`examples/starter.css`, atau `css/ui-<halaman>.css` di situs induk). Jadi saat menyalin komponen ke halaman baru, buat CSS halaman ter-scope seperti `starter.css` (lihat `templates/custom.css` + `templates/input.css`, atau minta agent membangunnya).

---

## 5. Menyalin Komponen

Buka `references/components.md`, pilih komponen, lalu salin ke HTML Anda.

Contoh mengganti judul hero:

```html
<h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
  <span class="ez-st-gradient-text">Judul Baru Anda</span>
</h1>
```

Contoh tombol:

```html
<button type="button"
  class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition-colors hover:bg-blue-500">
  <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah Data
</button>
```

Aturan mengubah komponen:
- Ganti teks saja → aman.
- Ganti nama ikon → cari di https://lucide.dev/icons/ lalu ganti isi `data-lucide="..."`.
- Untuk komponen baru, ikuti pola class yang sama agar warna, radius, dan bayangan konsisten.

---

## 6. Mengganti Warna (Tanpa Jadi Ahli CSS)

Warna utama ada di blok variabel CSS pada halaman. Di file contoh:

```css
.ez-starter {
  --ez-st-accent: #2563eb;        /* biru utama */
  --ez-st-gradient: linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, #38bdf8 100%);
  --ez-st-surface-soft: #f8fafc;  /* latar halaman */
}
```

Ganti nilai hex dengan warna pilihan Anda. Jika memakai `css/ui-dashboard.css`, variabelnya ada di `css-dashboard/custom.css` dengan prefix `--ez-db-*`.

**Jangan** menaruh CSS halaman tanpa scope root (`.ez-<halaman>`) karena bisa merusak halaman lain.

---

## 7. Mode Gelap / Terang

Di `examples/index.html` sudah ada contoh lengkap. Kuncinya:

```js
const KEY = "eaz-theme";
const saved = localStorage.getItem(KEY);
const dark = saved ? saved === "dark" : matchMedia("(prefers-color-scheme: dark)").matches;
document.documentElement.setAttribute("data-theme", dark ? "dark" : "light");
document.documentElement.classList.toggle("dark", dark);
```

Saat tombol diklik, simpan pilihan ke `localStorage` dengan key `eaz-theme` dan ubah atribut `data-theme` + class `dark`. CSS `ui-theme.css` otomatis menyesuaikan warna latar, teks, kartu, dan border.

---

## 8. Menambah Library (Contoh: Splide dan Flatpickr)

1. Unduh file library dari daftar di `references/assets-manifest.md` (atau pakai `pull-assets.sh splide flatpickr`). Contoh simpan di `assets/vendor/`.
2. Muat CSS di `<head>` dan JS sebelum `</body>`:

```html
<head>
  <link rel="stylesheet" href="/assets/vendor/flatpickr/flatpickr.min.css">
</head>
<body>
  <input id="tanggal" type="text" placeholder="Pilih tanggal">

  <script src="/assets/vendor/flatpickr/flatpickr.min.js" defer></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      if (window.flatpickr) flatpickr("#tanggal", { dateFormat: "Y-m-d" });
    });
  </script>
</body>
```

Daftar lengkap library + nama global + halaman contoh: `references/assets-manifest.md`.

---

## 9. Publikasi ke Hosting

1. Proyek sudah jalan di lokal dan tidak ada error di Console browser (F12 → Console).
2. Upload seluruh folder proyek ke hosting (cPanel/FTP, Netlify, Vercel, dsb.).
3. **Perhatikan path:** contoh memakai `/css/...` (path dari root domain). Jika proyek diletakkan di subfolder seperti `https://situs.com/proyek/`, ubah link menjadi `proyek/css/...` atau pindahkan folder `css/`, `js/`, `assets/` ke root domain.
4. Pastikan folder `assets/` ikut ter-upload — kesalahan paling umum adalah lupa meng-upload font atau library JS.

---

## 10. Jika Ada Masalah (Troubleshooting)

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Tampilan berantakan / tanpa warna | `style.css` tidak termuat | Buka Network tab (F12), pastikan path `/css/style.css` → HTTP 200 |
| Ikon muncul sebagai tanda tanya/kosong | Lucide belum dimuat atau `createIcons()` belum jalan | Cek script `/assets/vendor/lucide/umd/lucide.min.js`, panggil `lucide.createIcons()` setelah DOM siap |
| Font tidak sesuai | File woff2 belum diunduh atau path salah | Pastikan `assets/fonts/inter-latin-wght-normal.woff2` ada dan `fonts.css` termuat |
| Mode gelap tidak mengubah warna | `ui-theme.css` belum dimuat / atribut `data-theme` tidak diset | Muat `/css/ui-theme.css` dan set `html data-theme="dark"` |
| Perubahan kode tidak muncul | Cache browser | Tekan `Ctrl+Shift+R` (hard refresh) atau tambahkan `?v=2` di URL CSS/JS |
| Tema berkedip saat halaman dibuka | Script tema dipasang setelah render | Pasang script anti-FOUC di `<head>` (ada di `references/design-system.md`) |
| `python3: command not found` | Python belum ada | Pakai `php -S localhost:8080` atau ekstensi Live Server VS Code |
| Halaman error saat ganti bahasa/komponen | ID elemen dobel atau class root hilang | Pastikan ID unik dan root `.ez-<halaman>` tetap ada |

Cek Console browser dengan **F12 → Console**; pesan merah adalah petunjuk pertama.

---

## 11. Daftar File Penting dalam Skill

| File | Untuk apa |
|---|---|
| `PANDUAN-PEMULA.md` | Panduan ini |
| `examples/index.html` | Contoh halaman jadi — langsung buka dan edit |
| `examples/starter.css` | CSS halaman ter-scope untuk contoh (utilitas Tailwind + style hero) |
| `manifest.json` | Data lengkap token, aset, vendor, halaman |
| `references/design-system.md` | Aturan desain: warna, font, hero, aksesibilitas |
| `references/components.md` | Potongan HTML siap salin |
| `references/assets-manifest.md` | Daftar URL aset & library |
| `references/pages-index.md` | Contoh halaman live di ui.eaz-zy.site |
| `references/page-structures.md` | Blueprint susunan HTML/DOM tiap jenis halaman (dashboard, login, tabel, profil, dll.) |
| `references/new-project.md` | Panduan proyek baru + checklist |
| `references/workflows.md` | Workflow lanjutan proyek induk (deploy, backup, i18n) |
| `templates/` | Starter PHP/CSS/JS untuk proyek yang lebih besar |
| `templates/pages/` | Starter halaman siap pakai: `dashboard.php`, `profile.php`, `table.php`, `form-login.php` |
| `templates/layout/` | Salinan kerangka layout (`SiteHeader.php`, `header.php`, `footer.php`, `sidebar-left.php`) |
| `scripts/pull-assets.sh` | Menarik aset dasar dari situs ke proyek Anda |
| `scripts/pull-page.sh` | Menarik HTML halaman live untuk melihat struktur aslinya |

---

## 12. Langkah Berikutnya

- Ubah `examples/index.html` sesuai kebutuhan (ganti judul, warna, kartu, form).
- Lihat halaman live untuk inspirasi komponen: `/dashboard`, `/profile`, `/atoms`, `/buttons`, `/accordions`, `/tabs`.
- Jika ingin struktur PHP seperti situs induk, ikuti `references/new-project.md`, `references/page-structures.md`, dan `templates/index-skeleton.php`.
- Ingin melihat HTML asli suatu halaman? Jalankan `bash scripts/pull-page.sh dashboard` lalu buka `reference-pages/dashboard.html`.
- Jika memakai agent AI, sebutkan skill `eazzy-ui-project` dalam permintaan Anda.
