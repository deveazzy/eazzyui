# Struktur Halaman EazZy UI — Blueprint DOM

Referensi susunan halaman (struktur HTML/DOM) yang dipakai di **https://ui.eaz-zy.site**, disusun dari sumber live per **31 Des 2026**. Gunakan file ini bersama `references/components.md` (potongan komponen), `references/pages-index.md` (peta 44 route), dan `templates/pages/` (starter siap pakai).

Semua halaman di situs induk adalah **fragmen konten** (tanpa `<html>/<head>/<body>` dan tanpa header/footer). Kerangka luar dirakit oleh `index.php`.

---

## 1. Shell Global (dipasang di luar halaman)

```text
public/index.php
├─ <head>
│   ├─ config/html-config.php   → meta charset, viewport, title, favicon, theme-color, script anti-FOUC tema/bahasa
│   ├─ config/meta-config.php
│   └─ config/asset-config.php  → urutan CSS:
│        preload font Inter → fonts.css → style.css → ui-<halaman>.css
│        → ui-header.css → ui-theme.css → inline NProgress CSS
│        → nprogress.js + lucide.min.js (defer) + lucide.createIcons()
├─ <body class="text-gray-800 flex flex-col min-h-dynamic-screen">
│   ├─ layout/header.php        → SiteHeader (header.ez-header#site-header)
│   ├─ layout/sidebar-left.php  → opsional (hanya jika $layout === 'sidebar-left' dan halaman tidak dikecualikan)
│   ├─ pages/switch.php         → memuat pages/content/<kategori>/<halaman>.php
│   ├─ layout/footer.php        → footer.ez-footer
│   └─ config/js-config.php     → global.js, header.js (module) + sidebar-left.js /
│                                  sponsors.js / js halaman (module, defer) sesuai $page
```

### Header global (`SiteHeader.php`)
```html
<header class="ez-header" id="site-header">
  <div class="ez-header__inner">
    <a class="ez-header__brand" href="/">…logo.svg + "EazZy UI"…</a>
    <div class="ez-header__right">
      <nav id="desktop-nav-container" class="ez-header__nav" aria-label="Navigasi utama"></nav>
      <div class="ez-header__actions">
        <button id="theme-toggle" type="button" class="ez-header__icon-btn">…moon / sun…</button>
        <div class="ez-header__lang" role="group">
          <button class="ez-header__lang-btn" data-lang="id" aria-pressed="true">ID</button>
          <button class="ez-header__lang-btn" data-lang="en" aria-pressed="false">EN</button>
        </div>
        <button id="menu-btn" type="button" class="ez-header__icon-btn ez-header__menu-btn"
                aria-expanded="false" aria-controls="mobile-menu">…menu / x…</button>
      </div>
    </div>
  </div>
  <div id="mega-menu" class="ez-header__mega" aria-hidden="true">…</div>
  <div id="mobile-menu" class="ez-header__mobile" aria-hidden="true">…</div>
</header>
<div id="header-sentinel"></div>
```
Nav diisi oleh `js/header.js` dari `js/data/navigation-data.js`. Jangan menulis ulang markup header ini; pakai `layout/SiteHeader.php` dari `scripts/pull-assets.sh` atau `templates/layout/`.

### Footer global (`footer.php`)
```html
<footer class="ez-footer">
  <div class="ez-footer__inner">
    <a href="/sitemap.xml" class="ez-footer__link" aria-label="Sitemap">…</a>
    <p class="ez-footer__copyright">&copy; 2025 EazZy Studio.</p>
  </div>
</footer>
```

### Sidebar kiri (opsional, `sidebar-left.php`)
`aside#sidebar-left-desktop` (`md:w-20` ciut / `md:w-64` mekar) + `nav#desktop-sidebar-nav` + `button#desktop-sidebar-toggle-btn`, plus FAB mobile (`#mobile-fab-menu`, `#mobile-fab-toggle-btn`) dan overlay (`#mobile-fab-overlay`). Hanya untuk halaman ber-layout sidebar.

---

## 2. Pola A — Halaman Standar / Dashboard-Style (paling umum)

Dipakai oleh: `/dashboard`, `/profile`, `/login`, `/advanced-table`, `/form-wizard`, `/gallery`, dan sebagian besar halaman vendor (`/flatpickr`, `/splide`, `/tabulator`, `/apexcharts`, `/xlsx`, `/luxon`, `/jspdf`, `/pickr`, `/qr-code-styling`, `/animate-style`, `/nprogress`, dll.).

```html
<main class="ez-<halaman> flex-1 container mx-auto p-4 md:p-8 lg:p-10">
  <div class="ez-<prefix>-shell mx-auto max-w-7xl">

    <!-- HERO -->
    <header class="ez-<prefix>-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
      <div class="ez-<prefix>-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
      <div class="ez-<prefix>-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
      <div class="ez-<prefix>-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
      <div class="ez-<prefix>-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

      <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
          <a href="/" class="transition-colors hover:text-white">Beranda</a>
          <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
          <span>Halaman</span>
          <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
          <span class="text-slate-200">Nama Halaman</span>
        </nav>

        <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
          <div class="max-w-3xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
              <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
              EazZy UI &bull; Nama Halaman
            </p>
            <div class="mt-5 flex items-start gap-4">
              <span class="ez-<prefix>-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                <i data-lucide="layout-grid" class="h-7 w-7" aria-hidden="true"></i>
              </span>
              <div class="min-w-0">
                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                  <span class="ez-<prefix>-gradient-text">Judul Halaman</span>
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">Deskripsi utama.</p>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">Deskripsi tambahan (opsional).</p>
              </div>
            </div>
            <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
              <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                <i data-lucide="zap" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Chip Fitur
              </li>
            </ul>
            <div class="mt-7 flex flex-wrap gap-3"> …CTA… </div>
          </div>

          <!-- Kanan: pilih salah satu -->
          <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
            <div class="ez-<prefix>-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
              <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Label</dt>
              <dd class="mt-1.5 text-xl font-extrabold text-white">Nilai</dd>
            </div>
          </dl>
          <!-- atau kolom tombol: <div class="flex flex-wrap gap-3 lg:flex-col"> …CTA… </div> -->
        </div>
      </div>
    </header>

    <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
      <!-- SECTION FITUR (opsional di tiap halaman) -->
      <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
        <div class="ez-<prefix>-section-head">
          <h2 id="heading-fitur" class="ez-<prefix>-section-title">Fitur</h2>
          <span class="ez-<prefix>-section-line" aria-hidden="true"></span>
        </div>
        <p class="ez-<prefix>-section-desc mt-3">Ringkasan fitur.</p>
        <ul class="ez-<prefix>-features mt-5">
          <li class="ez-<prefix>-feature">
            <span class="ez-<prefix>-feature-icon ez-<prefix>-feature-icon--blue">
              <i data-lucide="layout-dashboard" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <h3 class="ez-<prefix>-feature-title">Judul</h3>
            <p class="ez-<prefix>-feature-text">Teks.</p>
          </li>
        </ul>
      </section>

      <!-- SECTION PANEL (konten utama) -->
      <section id="konten" aria-labelledby="heading-konten" class="scroll-mt-28">
        <div class="ez-<prefix>-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
          <div class="ez-<prefix>-panel-head border-b border-slate-200 p-5 sm:p-6">
            <div class="ez-<prefix>-section-head">
              <h2 id="heading-konten" class="ez-<prefix>-section-title">Konten Utama</h2>
              <span class="ez-<prefix>-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-<prefix>-section-desc mt-3">Deskripsi panel.</p>
          </div>
          <div class="ez-<prefix>-panel-body p-5 sm:p-6"> …isi… </div>
        </div>
      </section>

      <p class="ez-<prefix>-footnote flex items-start justify-center gap-2 text-center text-xs leading-relaxed">
        <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
        <span>Semua data pada halaman ini adalah contoh statis untuk demonstrasi antarmuka.</span>
      </p>
    </div>
  </div>
</main>
```

**Tone ikon fitur** (`ez-<prefix>-feature-icon--<tone>`): `blue`, `indigo`, `emerald`, `sky`, `amber`, `rose`.

**Grid widget dashboard** (di dalam panel-body, acuan `/dashboard`):
```html
<div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
  <article class="widget-card ez-db-card lg:col-span-3">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 class="ez-db-card-label">Pendapatan</h3>
        <p class="ez-db-card-value mt-2">Rp 1.2 M</p>
      </div>
      <span class="ez-db-icon-badge ez-db-icon-badge--blue">…icon…</span>
    </div>
    <div class="ez-db-card-foot mt-5 flex items-center gap-2 text-xs">…trend…</div>
  </article>
</div>
```
- Kartu statistik: `article.widget-card.ez-db-card` + `ez-db-icon-badge--<warna>` (`blue`, `green`, `indigo`, `red`, `slate`).
- Ring performa: `div.ez-db-performance-meter[role="progressbar"][aria-valuenow]` + `svg.performance-ring` + `circle.performance-progress-bar`.
- Form: `form.ez-db-form` + `input/textarea.ez-db-input` + `button.ez-db-submit` + `p[role="status"][aria-live="polite"]`.
- Aksi cepat: `a.ez-db-quick-link.ez-db-quick-link--<tone>` + `span.ez-db-quick-icon`.

**Halaman `/dashboard`** memiliki 5 section panel berurutan: `#fitur` (Fitur Dasbor), `#ringkasan` (Ringkasan Utama), `#profil-media` (Profil & Media), `#konten` (Konten & Aksi), `#interaksi` (Interaksi & Dukungan), lalu footnote. Root: `ez-dashboard`, prefix `ez-db-`, CSS `/css/ui-dashboard.css`, JS `js/basic-js/dashboard.js`.

---

## 3. Pola B — Halaman Dokumentasi / Referensi dengan Daftar Isi

Dipakai oleh: `/atoms`, `/buttons`, `/alerts-and-notifications`, `/icons`, `/typography`, `/tabs`, `/accordions`, `/grid`, `/timeline`, `/hero-sections`, `/tailwind-css`, dan halaman vendor yang berorientasi dokumentasi.

```html
<main class="ez-<halaman> flex-1 bg-slate-50">
  <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
    <header class="ez-<prefix>-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
      <div class="ez-<prefix>-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
      <div class="ez-<prefix>-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
      <div class="ez-<prefix>-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
      <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">…</nav>
        <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
          <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
              <span class="flex h-2 w-2 rounded-full bg-blue-400"></span> EazZy UI Docs &bull; Topik
            </span>
            <div class="mt-5 flex items-start gap-4">
              <span class="ez-<prefix>-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                <i data-lucide="mouse-pointer-click" class="h-7 w-7" aria-hidden="true"></i>
              </span>
              <div>
                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                  Judul <span class="ez-<prefix>-gradient-text">(Topik)</span>
                </h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">Deskripsi.</p>
              </div>
            </div>
            <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">…chip…</ul>
          </div>
          <div class="flex flex-wrap gap-3 lg:flex-col">…CTA #anchor…</div>
        </div>
      </div>
    </header>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:mt-10 lg:grid-cols-12">
      <aside class="lg:col-span-3">
        <nav class="ez-<prefix>-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24"
             aria-label="Daftar isi …">
          <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
          <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
            <li class="shrink-0 lg:shrink">
              <a href="#bagian-1" class="ez-<prefix>-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Bagian 1
              </a>
            </li>
          </ul>
        </nav>
      </aside>

      <div class="space-y-8 lg:col-span-9">
        <section id="bagian-1" class="scroll-mt-28" aria-labelledby="heading-bagian-1">
          <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <header class="max-w-3xl">
              <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Eyebrow</p>
              <h2 id="heading-bagian-1" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Judul Bagian</h2>
              <p class="mt-2 text-sm leading-relaxed text-slate-600">Penjelasan.</p>
            </header>
            <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">…contoh + kode…</div>
          </article>
        </section>
      </div>
    </div>
  </div>
</main>
```

Catatan:
- `/buttons` & `/atoms` memakai `nav.ez-btn-toc` / `div.ez-doc-nav` + link `.ez-btn-toc-link` / `.ez-doc-link`.
- `/alerts-and-notifications` memakai prefix `ez-alerts-` dan root `ez-alerts-and-notifications`.
- Blok contoh kode di situs induk memakai partial `pages/content/basic-page/partials/HeadAssetsGuide.php` (jangan diubah di situs induk; untuk proyek baru cukup tulis blok `<pre><code>` sendiri).

---

## 4. Pola C — Landing Page (`/`)

```html
<main class="ez-home flex-1">
  <div class="container mx-auto max-w-7xl …">
    <section id="hero" class="relative overflow-hidden rounded-[2rem] bg-slate-950 text-white border border-slate-800/80 shadow-2xl shadow-slate-900/20">…h1 besar + CTA…</section>
    <section id="benefits" class="scroll-mt-28 space-y-10">…</section>
    <section id="ui-showcase" class="scroll-mt-28 space-y-10">…</section>
    <section id="how-it-works" class="scroll-mt-28">…</section>
    <section id="contact" class="scroll-mt-28">…</section>
  </div>
</main>
```
CSS `/css/ui-v2.css`, JS `js/basic-js/home.js` + `js/sponsors.js`, vendor Splide. Section hero/promo memakai rounded `[2rem]` dan latar gelap seperti hero halaman lain.

---

## 5. Pola D — Login / Auth (`/login`)

```html
<main class="ez-login flex-1 container mx-auto p-4 md:p-8 lg:p-10">
  <div class="ez-lg-shell mx-auto max-w-7xl">
    <header class="ez-lg-hero …">…hero standar (ikon `log-in`, judul gradient)…</header>
    <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
      <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">…fitur…</section>
      <section id="login" aria-labelledby="heading-login" class="scroll-mt-28">
        <div class="ez-lg-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
          <div class="ez-lg-panel-head border-b border-slate-200 p-5 sm:p-6">…section-head + desc…</div>
          <div class="ez-lg-panel-body p-5 sm:p-6">
            <section class="ez-lg-auth flex flex-col md:flex-row border border-gray-200 rounded-lg overflow-hidden shadow-sm">
              <div class="ez-lg-form-col w-full md:w-1/2 flex items-center justify-center bg-white p-6 sm:p-8 lg:p-10">
                <div class="max-w-md w-full">
                  <form id="login-form" class="ez-lg-form space-y-6">
                    <div class="ez-lg-field">
                      <label for="email" class="ez-lg-label block text-sm font-medium text-gray-700 mb-1">Email</label>
                      <div class="ez-lg-input-row flex items-center space-x-2">
                        <input id="email" name="email" type="email" required autocomplete="email" aria-describedby="emailFeedback" class="ez-lg-input w-11/12 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div id="emailIcon" class="ez-lg-icon …" aria-hidden="true"></div>
                      </div>
                      <p id="emailFeedback" class="ez-lg-feedback text-xs italic mt-1 leading-tight" aria-live="polite" data-no-translate></p>
                    </div>
                    <div class="ez-lg-field">
                      <label for="password" class="ez-lg-label …">Password</label>
                      <div class="ez-lg-input-row flex items-center space-x-2">
                        <div class="relative w-11/12">
                          <input id="password" name="password" type="password" required autocomplete="current-password" aria-describedby="passwordFeedback" class="ez-lg-input ez-lg-input--password w-full px-4 py-2 pr-10 rounded-lg border border-gray-300 …">
                          <button type="button" id="password-toggle-btn" class="ez-lg-toggle-btn absolute top-1/2 right-0 -translate-y-1/2 p-2 text-gray-500 hover:text-blue-600" aria-label="Tampilkan sandi" aria-pressed="false">…eye…</button>
                        </div>
                        <div id="passwordIcon" class="ez-lg-icon …" aria-hidden="true"></div>
                      </div>
                      <p id="passwordFeedback" class="ez-lg-feedback …" aria-live="polite" data-no-translate></p>
                    </div>
                    <div class="ez-lg-row flex items-center justify-between text-sm">
                      <label class="flex items-center"><input id="remember-me" type="checkbox" class="ez-lg-checkbox …"><span class="ez-lg-check-label ml-2">Ingat Saya</span></label>
                      <a href="#" class="ez-lg-link font-medium text-blue-600 hover:text-blue-500">Lupa Password?</a>
                    </div>
                    <button type="submit" class="ez-lg-btn ez-lg-btn-primary w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg text-lg hover:bg-blue-700 …">Login</button>
                  </form>
                  <p class="ez-lg-register mt-8 text-center text-sm text-gray-600">Belum punya akun? <a href="#" class="ez-lg-link …">Daftar Sekarang</a></p>
                </div>
              </div>
              <div class="ez-lg-promo w-full md:w-1/2 hidden md:flex items-center justify-center bg-blue-600 text-white p-8 lg:p-10 text-center">
                <div class="max-w-md">
                  <h2 class="ez-lg-promo-title text-3xl md:text-4xl font-bold mb-4 leading-tight">EazZy UI</h2>
                  <p class="ez-lg-promo-text text-base md:text-lg opacity-90 mb-6">…</p>
                </div>
              </div>
            </section>
          </div>
        </div>
      </section>
    </div>
  </div>
</main>
```
Root `ez-login`, prefix `ez-lg-`, CSS `/css/ui-login.css`, JS `js/advanced-js/login.js`. Elemen validasi: `#emailFeedback`, `#passwordFeedback` (`aria-live="polite"`), tombol toggle sandi `aria-pressed`.

---

## 6. Pola E — Tabel Data (`/advanced-table`)

```html
<main class="ez-advanced-table flex-1 container mx-auto p-4 md:p-8 lg:p-10">
  <div class="ez-at-shell mx-auto max-w-7xl">
    <header class="ez-at-hero …">…</header>
    <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
      <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">…ez-at-features…</section>
      <section id="tabel" aria-labelledby="heading-tabel" class="scroll-mt-28">
        <div class="ez-at-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
          <div class="ez-at-panel-head border-b border-slate-200 p-5 sm:p-6">…ez-at-section-head…</div>
          <div class="ez-at-panel-body p-5 sm:p-6">
            <div class="ez-at-toolbar flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
              <p class="ez-at-toolbar-label"><span class="ez-at-toolbar-icon">…</span><span>Ekspor Data</span></p>
              <div class="ez-at-exports" role="group" aria-label="Aksi ekspor data">
                <button id="exportCsvBtn" type="button" class="ez-at-export-btn ez-at-export-btn--blue" aria-label="Ekspor CSV">…</button>
              </div>
            </div>
            <div class="ez-at-table-wrap mt-4">
              <div id="my-example-table" class="ez-at-table" aria-label="Tabel Data"></div>
              <div id="my-example-table-pagination" class="ez-at-pagination" aria-label="Paginasi tabel"></div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</main>
```
Vendor terkait: `luxon`, `xlxs/xlsx.min.js`, `jspdf.umd.min.js`, `jspdf.plugin.autotable.min.js`; JS `js/advanced-js/advanced-table.js`. Root `ez-advanced-table`, prefix `ez-at-`, CSS `/css/ui-advanced-table.css`. Halaman `/example-table` memakai root `flex-1` + vendor sama (`js/basic-js/example-table.js`).

---

## 7. Pola F — Form Wizard (`/form-wizard`)

Panel `#wizard` → `div#formWizard.ez-fw-wizard` → langkah berulang:
```html
<div class="accordion-item ez-fw-step bg-white rounded-2xl border border-slate-200 overflow-hidden active" data-step="1">
  <button type="button" class="accordion-header ez-fw-step-header flex justify-between items-center w-full text-left"
          aria-expanded="true" aria-controls="step1-content">
    <span class="ez-fw-step-heading"><span class="ez-fw-step-number">1</span><span>1. Informasi Pribadi</span></span>
    <i data-lucide="chevron-down" class="ez-fw-chevron h-5 w-5 shrink-0" aria-hidden="true"></i>
  </button>
  <div id="step1-content" class="accordion-content ez-fw-step-content">
    <div class="ez-fw-step-body flex flex-col md:flex-row">
      <nav class="ez-fw-tabs flex flex-row md:flex-col" aria-label="Tabs" data-tab-group="step1">
        <button type="button" class="tab-button ez-fw-tab active …" data-tab-target="#step1-tab1">…</button>
      </nav>
      <div class="ez-fw-step-main flex-1 flex flex-col">
        <div class="ez-fw-tab-panels grow" data-tab-group="step1">
          <div id="step1-tab1" class="tab-panel ez-fw-tab-panel active">
            <h3 class="ez-fw-panel-title">Detail Data Dasar</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="ez-fw-field">
                <label for="nama-depan" class="ez-fw-label">Nama Depan <span class="ez-fw-required">*</span></label>
                <input type="text" id="nama-depan" name="nama-depan" class="ez-fw-input" required>
                <p class="ez-fw-feedback hidden" data-validation-feedback="nama-depan" data-no-translate></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
```
Root `ez-form-wizard`, prefix `ez-fw-`, CSS `/css/ui-form-wizard.css`, JS `js/advanced-js/form-wizard.js`.

---

## 8. Pola G — Galeri (`/gallery`)

Panel `#koleksi` berisi `.ez-gl-toolbar` (filter `#gallery-filters.ez-gl-filters` + jumlah `#gallery-count`), `div#gallery-grid.gallery-container.ez-gl-grid`, lalu modal Splide `#splide-modal.ez-gl-modal` berisi `#splide-main.splide.ez-gl-splide`. Root `ez-gallery`, prefix `ez-gl-`, CSS `/css/ui-gallery.css`, vendor `masonry`, `imagesloaded`, `splide`, JS `js/advanced-js/gallery.js`.

---

## 9. Pola H — Profil (`/profile`)

Hero `ez-pf-hero` + features `ez-pf-features` + panel `#profil` (`ez-pf-panel`) yang memuat partial:
1. **Header profil** (`profile/header-profile.php`): `section#profile-header.ez-pf-header` → `.ez-pf-banner` (gradient) → `.ez-pf-info` (avatar `.ez-pf-avatar`, nama `.ez-pf-name`, handle `.ez-pf-handle`, statistik `.ez-pf-stats` berisi tombol `#followers-btn` & `#following-btn`) → tombol edit `#edit-profile-btn.ez-pf-edit-btn`.
2. **Tabs** (`profile/tabs-profile.php`): `section.ez-pf-body` → `nav#profile-tabs.ez-pf-tabs[data-tab-group="profile-group"][role="tablist"]` berisi tombol `.tab-button.ez-pf-tab[data-tab-target]` (`#posts-panel`, `#gallery-panel`, `#products-panel`) + `div.ez-pf-content` berisi `.ez-pf-tab-panel`:
   - Postingan: composer `#tinymce-editor` + `#create-post-btn` + timeline `#post-timeline-container`.
   - Galeri: `#gallery-filters` + `#gallery-grid.masonry-grid.ez-pf-grid[data-filters]`.
   - Produk: `#product-filters` + `#product-grid.masonry-grid.ez-pf-grid`.
   - Modal penampil `#splide-modal` + `#splide-main`.
3. **Modal edit** (`profile/modal-profile.php`): `#edit-profile-modal.ez-pf-edit-modal[role="dialog"][aria-modal="true"]` → `.ez-pf-modal-content` → header/form (upload avatar `#avatar-upload`, sampul `#banner-upload`, nama `#full-name`, bio `#bio`, lokasi `#location`) → footer tombol simpan/batal.

Root `ez-profile`, prefix `ez-pf-`, CSS `/css/ui-profile.css`, JS `js/advanced-js/profile.js`, vendor `masonry`, `imagesloaded`, `splide`, `tinymce`.

---

## 10. Pola I — Halaman Error (`/401`, `/403`, `/404`, `/500`, `/503`)

Dirender oleh `ErrorPageView` dari konfigurasi `Error<N>Page::CONFIG` (kode, judul, ikon Lucide, deskripsi, badge, aksen warna, pencarian cepat, langkah bantuan, CTA). CSS `/css/ui-<kode>.css`, JS halaman `error-page.js` / `<kode>.js`.

---

## 11. Pemetaan Cepat Halaman Acuan → Pola

| Route | Pola | Root / Prefix | Catatan |
|---|---|---|---|
| `/dashboard` | A | `ez-dashboard` / `ez-db-` | 5 panel + statistik + form + tim support |
| `/profile` | H (varian A) | `ez-profile` / `ez-pf-` | tabs + masonry + modal + TinyMCE |
| `/login` | D | `ez-login` / `ez-lg-` | form 2 kolom + validasi + toggle sandi |
| `/advanced-table` | E | `ez-advanced-table` / `ez-at-` | tabel + ekspor xlsx/pdf/csv |
| `/form-wizard` | F | `ez-form-wizard` / `ez-fw-` | langkah accordion + tabs + validasi |
| `/gallery` | G | `ez-gallery` / `ez-gl-` | filter + masonry + modal Splide |
| `/atoms`, `/buttons`, `/alerts-and-notifications` | B | `ez-atoms` / `ez-btn-` / `ez-alerts-` | TOC sticky + blok kode |
| `/` | C | `ez-home` | landing: hero, benefits, showcase, how-it-works, contact |
| `/401`–`/503` | I | `ez-<kode>` | via `ErrorPageView` |

Sisanya (vendor pages) umumnya Pola A dengan hero standar + panel demo vendor. Lihat `references/pages-index.md` untuk CSS/JS/vendor tiap route.

---

## 12. Aturan Penamaan & Perakitan Halaman Baru

1. Satu halaman = satu file fragmen di `pages/content/<kategori>/<page>.php`; **jangan** menaruh `<html>/<head>/<body>` di file halaman.
2. Root `<main class="ez-<halaman> …">`; semua CSS halaman di-scope ke `.ez-<halaman>`.
3. Prefix komponen konsisten: hero `ez-<prefix>-hero`, ikon `ez-<prefix>-hero-icon`, grid `ez-<prefix>-hero-grid`, glow `ez-<prefix>-glow-*`, gradient text `ez-<prefix>-gradient-text`, hero-stat `ez-<prefix>-hero-stat`, section `ez-<prefix>-section-head/title/line/desc`, feature `ez-<prefix>-features/feature/feature-icon/feature-title/feature-text`, panel `ez-<prefix>-panel/panel-head/panel-body`, footnote `ez-<prefix>-footnote`.
4. Setiap `<section>` diberi `id`, `aria-labelledby="heading-…"`, dan `class="scroll-mt-28"`; heading `h2` di dalamnya punya `id="heading-…"`.
5. Ikon Lucide: `<i data-lucide="nama" aria-hidden="true"></i>`; panggil `lucide.createIcons()` setelah DOM ready.
6. Urutan script halaman: vendor (jika ada) → JS halaman `type="module"` + `defer`; ikuti pola `config/js-config.php`.
7. Untuk pengguna pemula/awam, tunjukkan struktur hidup dengan `scripts/pull-page.sh <route>` agar bisa membandingkan DOM nyata.
8. Checklist akhir ada di `references/new-project.md` §5.
