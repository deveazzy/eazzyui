# EazZy UI Design System — Referensi Wajib Proyek Baru

Sumber kebenaran: **https://ui.eaz-zy.site** (halaman acuan `/dashboard`, `/profile`, `/atoms`).
Nilai di bawah diambil langsung dari `css/ui-theme.css`, `css-dashboard/custom.css`, `config/html-config.php`, dan `pages/content/basic-page/dashboard.php` pada 31 Des 2026. Jangan mengarang token baru bila yang ada sudah cukup.

## 1. Identitas Visual

| Aspek | Nilai |
|---|---|
| Font | **Inter Variable** (100–900), self-hosted: `/assets/fonts/inter-latin-wght-normal.woff2` via `/css/fonts.css` |
| Engine CSS | Tailwind CSS **v4.1.11** (di-compile per halaman, di-scope ke `.ez-<halaman>`) |
| Ikon | **Lucide** via `/assets/vendor/lucide/umd/lucide.min.js`, markup `<i data-lucide="nama" aria-hidden="true"></i>` |
| Warna utama | Blue `#2563eb` (`blue-600`), strong `#1d4ed8`, soft `#eff6ff`, border `#bfdbfe`, ring `rgba(37,99,235,.2)` |
| Gradien teks hero | `linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, #38bdf8 100%)` |
| Tema | Light default + dark via `html[data-theme="dark"]` & `.dark`, persist `localStorage.eaz-theme` |
| Bahasa | `id` (default) + `en`, `?lang=id|en`, persist `localStorage.eaz-lang` |
| Aksen tone | blue, indigo, emerald/green, sky, amber, rose/red, violet/purple, slate |
| Radius | hero `rounded-[2rem]`, panel `rounded-3xl`, card `rounded-2xl`, kontrol `rounded-xl`, chip `rounded-full` |

## 2. Token Warna

### Light (dipakai di `css-dashboard/custom.css`)
```css
--ez-page-accent: #2563eb;
--ez-page-accent-strong: #1d4ed8;
--ez-page-accent-soft: #eff6ff;
--ez-page-accent-border: #bfdbfe;
--ez-page-accent-ring: rgba(37, 99, 235, 0.2);
--ez-page-gradient: linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, #38bdf8 100%);
--ez-page-surface: #ffffff;
--ez-page-surface-soft: #f8fafc;
--ez-page-surface-raised: #f1f5f9;
--ez-page-border: #e2e8f0;
--ez-page-border-strong: #cbd5e1;
--ez-page-text: #0f172a;
--ez-page-text-body: #334155;
--ez-page-text-soft: #475569;
--ez-page-text-muted: #64748b;
```
(Di proyek asli prefix variabel adalah `--ez-db-*` untuk dashboard; untuk halaman baru gunakan prefix halaman, mis. `--ez-<prefix>-*`, agar tetap terisolasi.)

### Dark (`html[data-theme="dark"]`, dari `css/ui-theme.css`)
```css
--ez-theme-bg: #020617;
--ez-theme-surface: #0f172a;
--ez-theme-surface-soft: #0b1220;
--ez-theme-surface-raised: #111c33;
--ez-theme-surface-hover: #172033;
--ez-theme-border: #1e293b;
--ez-theme-border-strong: #334155;
--ez-theme-border-hover: #475569;
--ez-theme-text: #e2e8f0;
--ez-theme-text-strong: #f8fafc;
--ez-theme-text-soft: #cbd5e1;
--ez-theme-text-muted: #94a3b8;
--ez-theme-text-faint: #64748b;
```

`css/ui-theme.css` sudah memetakan kelas Tailwind umum (`bg-white`, `bg-slate-50`, `text-slate-900`, `border-slate-200`, `bg-blue-50`, dst.) ke token dark di atas saat `data-theme="dark"`. Manfaatkan kelas Tailwind tersebut; tambahkan override khusus hanya bila perlu.

### Gaya Kartu & Panel
- Panel: `rounded-3xl border border-slate-200 bg-white shadow-xl`
- Panel head: `border-b border-slate-200 p-5 sm:p-6`
- Kartu: `rounded-2xl border border-slate-200 bg-white shadow-sm` (atau `ez-db-card`/`widget-card` bila memakai CSS dashboard)
- Kartu fitur: `rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all hover:-translate-y-0.5 hover:border-blue-200 hover:bg-white hover:shadow-md`

## 3. Struktur Halaman & Pola Hero (WAJIB)

Semua halaman yang diselaraskan mengikuti pola dashboard:

```html
<main class="ez-<halaman> flex-1 bg-slate-50">
  <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
    <header class="ez-<prefix>-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
      <div class="ez-<prefix>-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
      <div class="ez-<prefix>-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
      <div class="ez-<prefix>-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
      <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
        <!-- breadcrumb, badge, ikon hero + h1 gradient, deskripsi, chip, CTA -->
      </div>
    </header>
    <!-- konten: section dengan aria-labelledby + class scroll-mt-28 -->
  </div>
</main>
```

Aturan penamaan:
- Root halaman: `.ez-<halaman>` (contoh `.ez-dashboard`, `.ez-gallery`, `.ez-atoms`).
- Hero: `ez-<prefix>-hero`; grid latar `ez-<prefix>-hero-grid`; glow `ez-<prefix>-glow-*`; wrapper ikon hero `ez-<prefix>-hero-icon`; teks gradient `ez-<prefix>-gradient-text`.
- Prefix diambil singkat dan konsisten (dashboard `ez-db`, buttons `ez-btn`, timeline `ez-tl`, alerts `ez-alerts`, dll. — lihat `references/pages-index.md`).
- Semua CSS halaman di-scope ke `.ez-<halaman>` supaya tidak saling menimpa.

## 4. Ikonografi & Aksesibilitas

- Ikon dekoratif: `<i data-lucide="nama-ikon" class="h-4 w-4" aria-hidden="true"></i>` — **wajib** `aria-hidden="true"` pada semua ikon dekoratif.
- Ikon bermakna (tombol ikon tanpa teks): beri `aria-label` pada tombol, ikon tetap `aria-hidden="true"`.
- Heading: tepat satu `<h1>` per halaman (di hero); section memakai `<section aria-labelledby="heading-...">` + `<h2 id="heading-...">`.
- `scroll-mt-28` pada section target anchor; breadcrumb pakai `<nav aria-label="Breadcrumb">`.
- Status dinamis: `role="status"` + `aria-live="polite"`.
- Halaman baru harus lolos cek tanpa overflow horizontal di lebar 390–450 px.

## 5. Tema Gelap & Bahasa (Wajib Disiapkan di `<head>`)

Inline script anti-FOUC (dari `config/html-config.php`) — set `data-theme`, `.dark`, `lang`, dan `meta[name=theme-color]` sebelum render:

```html
<script>
(function () {
  var root = document.documentElement, theme = "light", lang = "id";
  try {
    var q = new URLSearchParams(location.search).get("lang");
    var st = localStorage.getItem("eaz-theme"), sl = localStorage.getItem("eaz-lang");
    if (st === "dark" || st === "light") theme = st;
    else if (matchMedia && matchMedia("(prefers-color-scheme: dark)").matches) theme = "dark";
    if (q === "en" || q === "id") lang = q;
    else if (sl === "en" || sl === "id") lang = sl;
  } catch (e) {}
  root.setAttribute("data-theme", theme);
  root.classList.toggle("dark", theme === "dark");
  root.setAttribute("lang", lang);
  var m = document.querySelector('meta[name="theme-color"]');
  if (m) m.setAttribute("content", theme === "dark" ? "#020617" : "#ffffff");
})();
</script>
```

Wiring atribut i18n statis: `data-i18n="key"`, `data-i18n-aria-label="key"`, `data-i18n-title="key"`, `data-nav-label="Label"`. Event global: `eaz:languagechange` (`detail.lang`) dan `eaz:themechange` (`detail.theme`).

## 6. Prinsip Kode

- PHP: `declare(strict_types=1)`, `final class <Page>Page`, method `render()`, data sebagai `private const` array, escape via `htmlspecialchars($v, ENT_QUOTES | ENT_HTML5, 'UTF-8')` (`self::e()`).
- JS: ES module, OOP (`class XxxController`, `init()`, `bind...()`), tanpa global liar; inisialisasi di `DOMContentLoaded` atau langsung karena `type="module" defer`.
- HTML semantik (`header`, `nav`, `main`, `section`, `article`, `aside`, `footer`), hindari `div` berlebihan.
- Kode contoh di halaman dokumentasi tidak boleh ikut di-initialize sebagai komponen nyata; bungkus di `<pre><code>` atau `translate="no"`.
- Teks UI Bahasa Indonesia; tambahkan padanan EN di kamus sebelum rilis (lihat `references/workflows.md` bagian i18n).
