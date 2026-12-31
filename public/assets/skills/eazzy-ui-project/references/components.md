# Komponen Siap Pakai (Copy-Paste)

Semua potongan di bawah memakai kelas nyata dari halaman live `https://ui.eaz-zy.site` (terutama `dashboard.php`, `buttons.php`, `atoms.php`, `SiteHeader.php`). Ganti `ez-<prefix>` dengan prefix halaman baru.

## 1. Hero Dashboard (acuan utama)

```html
<header class="ez-<prefix>-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
  <div class="ez-<prefix>-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
  <div class="ez-<prefix>-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
  <div class="ez-<prefix>-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

  <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
      <a href="/" class="transition-colors hover:text-white">Beranda</a>
      <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
      <span class="text-slate-200">Nama Halaman</span>
    </nav>

    <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
      <div class="max-w-3xl">
        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
          <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
          EazZy UI &bull; Subjudul
        </p>

        <div class="mt-5 flex items-start gap-4">
          <span class="ez-<prefix>-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
            <i data-lucide="layout-grid" class="h-7 w-7" aria-hidden="true"></i>
          </span>
          <div class="min-w-0">
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
              <span class="ez-<prefix>-gradient-text">Judul Halaman</span>
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">Deskripsi singkat halaman.</p>
          </div>
        </div>

        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
          <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
            <i data-lucide="sparkles" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Fitur A
          </li>
          <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
            <i data-lucide="monitor-smartphone" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Responsif
          </li>
        </ul>

        <div class="mt-7 flex flex-wrap gap-3">
          <a href="#konten" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
            <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Mulai
          </a>
          <a href="#dokumentasi" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
            <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Dokumentasi
          </a>
        </div>
      </div>

      <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
        <div class="ez-<prefix>-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
          <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Label</dt>
          <dd class="mt-1.5 text-xl font-extrabold text-white">123</dd>
        </div>
      </dl>
    </div>
  </div>
</header>
```

Catatan CSS hero: grid latar, glow, gradient-text, hero-stat, section-head/line memakai pola dari `css-dashboard/custom.css`. Salin blok tersebut lalu ganti prefix `ez-db-` → `ez-<prefix>-` dan scope `.ez-dashboard` → `.ez-<halaman>`.

## 2. Section Head & Panel

```html
<section id="konten" aria-labelledby="heading-konten" class="scroll-mt-28">
  <div class="ez-<prefix>-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
    <div class="ez-<prefix>-panel-head border-b border-slate-200 p-5 sm:p-6">
      <div class="ez-<prefix>-section-head">
        <h2 id="heading-konten" class="ez-<prefix>-section-title">Judul Bagian</h2>
        <span class="ez-<prefix>-section-line" aria-hidden="true"></span>
      </div>
      <p class="ez-<prefix>-section-desc mt-3">Deskripsi bagian.</p>
    </div>
    <div class="ez-<prefix>-panel-body p-5 sm:p-6">
      <!-- isi -->
    </div>
  </div>
</section>
```
CSS `.section-title`: `font-size:.76rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--ez-...-text-muted)`. `.section-line`: `height:1px;flex:1;background:var(--ez-...-border)`.

## 3. Grid Fitur (6 tone)

```html
<ul class="ez-<prefix>-features mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
  <li class="ez-<prefix>-feature">
    <span class="ez-<prefix>-feature-icon ez-<prefix>-feature-icon--blue">
      <i data-lucide="layout-dashboard" class="h-5 w-5" aria-hidden="true"></i>
    </span>
    <h3 class="ez-<prefix>-feature-title">Judul Fitur</h3>
    <p class="ez-<prefix>-feature-text">Deskripsi fitur.</p>
  </li>
</ul>
```
Tone tersedia di dashboard: `blue`, `indigo`, `emerald`, `sky`, `amber`, `rose`. Lihat `css-dashboard/custom.css` untuk warna tiap tone.

## 4. Tombol

```html
<!-- Primer -->
<button type="button" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition-colors hover:bg-blue-500">
  <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Aksi Utama
</button>
<!-- Sekunder -->
<button type="button" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
  Sekunder
</button>
<!-- Bahaya -->
<button type="button" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors hover:bg-red-700">Hapus</button>
<!-- Icon-only (wajib aria-label) -->
<button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200" aria-label="Pengaturan" title="Pengaturan">
  <i data-lucide="settings" class="h-5 w-5" aria-hidden="true"></i>
</button>
```

## 5. Chip, Badge, & Stat

```html
<span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-slate-300">
  <i data-lucide="layers" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Chip
</span>
<span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Badge</span>
<span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm">
  <i data-lucide="users" class="h-5 w-5" aria-hidden="true"></i>
</span>
```

## 6. Form

```html
<form class="space-y-4" novalidate>
  <div>
    <label for="field-nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
    <input id="field-nama" name="nama" type="text" autocomplete="name" placeholder="Nama lengkap"
      class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
  </div>
  <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Kirim
  </button>
  <p role="status" aria-live="polite" class="text-xs text-slate-500"></p>
</form>
```

## 7. Alert / Notifikasi Statis

```html
<div class="flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4" role="status">
  <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
  <div>
    <p class="font-semibold text-blue-800">Informasi</p>
    <p class="mt-0.5 text-sm text-blue-700">Pesan informasi.</p>
  </div>
</div>
```
Varian: `green` (`border-green-200 bg-green-50 text-green-800`), `amber` (`border-amber-200 bg-amber-50 text-amber-800`), `red` (`border-red-200 bg-red-50 text-red-800`). Untuk toast interaktif gunakan PNotify (`/assets/vendor/pnotify/`).

## 8. Modal, Tabs, Accordion, Tabel

- Acuan markup lengkap ada di halaman live: `/modal-form` (`ui-modal.css`), `/tabs` (`ui-tabs.css`), `/accordions` (`ui-accordions.css`), `/advanced-table` (`ui-advanced-table.css`), `/atoms`.
- Prinsip: modal memakai `<div role="dialog" aria-modal="true" aria-labelledby="...">` + fokus trap + tombol tutup `aria-label`; tabs memakai `role="tablist"`, `role="tab"`, `aria-selected`, `role="tabpanel"`; accordion memakai `<button aria-expanded aria-controls>`; tabel memakai `<caption>`, `<thead>`, `<th scope="col">`.
- Script vendor berat dimuat di luar `<main>` (defer), modal/popup tetap di dalam `<main>`.

## 9. Header & Footer Global

Ambil langsung dari sumber live:
- Markup: `layout/SiteHeader.php`, `layout/header.php`, `layout/footer.php` di ui.eaz-zy.site.
- CSS: `/css/ui-header.css`, `/css/ui-theme.css`, `/css/fonts.css`, `/css/style.css`.
- JS: `/js/header.js`, `/js/data/navigation-data.js`, `/js/data/translations.js`, `/js/modules/i18n.js`, `/js/modules/content-translator.js`, `/js/modules/theme.js`.
- Footer minimal:
```html
<footer class="ez-footer">
  <div class="ez-footer__inner">
    <a href="/sitemap.xml" target="_blank" rel="noopener" class="ez-footer__link" aria-label="Sitemap">
      <i data-lucide="map" class="ez-footer__icon" aria-hidden="true"></i>
    </a>
    <p class="ez-footer__copyright">&copy; 2025 EazZy Studio.</p>
  </div>
</footer>
```
Untuk proyek baru dengan navigasi sendiri, pakai kelas `.ez-header*` dan skema `id` yang sama (`site-header`, `theme-toggle`, `menu-btn`, `mega-menu`, `mobile-menu`) atau tulis navigasi baru dengan gaya tombol/brand yang sama (`ez-header__brand`, `ez-header__icon-btn`, `ez-header__lang-btn`).

## 10. Catatan Struktur Dashboard

Urutan bagian dashboard (acuan): hero → fitur (6 kartu tone) → ringkasan (stat + performa) → profil & media → konten & aksi → interaksi (form + tim support) → footnote `ez-<prefix>-footnote` berikon `info`. Sidebar/TOC sticky memakai `lg:sticky lg:top-24`.
