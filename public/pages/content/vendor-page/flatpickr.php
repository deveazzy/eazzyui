<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class FlatpickrPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'calendar-days', 'label' => 'Dasar'],
        ['href' => '#rentang', 'icon' => 'calendar-range', 'label' => 'Rentang'],
        ['href' => '#waktu', 'icon' => 'clock', 'label' => 'Tanggal & Waktu'],
        ['href' => '#multiple', 'icon' => 'calendar-plus', 'label' => 'Multi-Tanggal'],
        ['href' => '#batas', 'icon' => 'calendar-x', 'label' => 'Batas Tanggal'],
        ['href' => '#inline', 'icon' => 'calendar', 'label' => 'Kalender Inline'],
        ['href' => '#lokal', 'icon' => 'languages', 'label' => 'Lokalisasi'],
        ['href' => '#konfigurasi', 'icon' => 'sliders-horizontal', 'label' => 'Konfigurasi'],
        ['href' => '#formulir', 'icon' => 'clipboard-check', 'label' => 'Formulir'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'zap',
            'title' => 'Super Ringan',
            'text' => 'Ukuran file kecil dan tanpa dependensi eksternal, sehingga halaman tetap cepat dimuat.',
        ],
        [
            'icon' => 'calendar-range',
            'title' => 'Banyak Mode',
            'text' => 'Mendukung tanggal tunggal, rentang, multi-tanggal, tanggal & waktu, hingga kalender inline.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Kaya Opsi',
            'text' => 'Atur format tanggal, lokalisasi, batas tanggal, nomor minggu, dan tema lewat opsi yang jelas.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'feather',
            'color' => 'text-green-500',
            'title' => 'Ringan & Cepat',
            'text' => 'Tidak ada dependensi (seperti jQuery) dan memiliki ukuran yang sangat kecil, memastikan performa yang cepat.',
        ],
        [
            'icon' => 'palette',
            'color' => 'text-purple-500',
            'title' => 'Dapat Disesuaikan',
            'text' => 'Mendukung berbagai tema dan opsi konfigurasi yang luas untuk menyesuaikan tampilan dan perilaku.',
        ],
        [
            'icon' => 'smartphone',
            'color' => 'text-red-500',
            'title' => 'Mobile Friendly',
            'text' => 'Desainnya responsif dan bekerja dengan baik di perangkat mobile, memberikan pengalaman yang konsisten.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali dengan defer',
            'text' => 'Sertakan flatpickr.min.js satu kali dengan atribut defer, lalu periksa window.flatpickr sebelum inisialisasi.',
        ],
        [
            'icon' => 'languages',
            'title' => 'Selaraskan locale dengan bahasa',
            'text' => 'Gunakan objek locale Indonesia dan Inggris agar nama bulan, hari, serta format tanggal mengikuti bahasa aktif.',
        ],
        [
            'icon' => 'calendar-x',
            'title' => 'Batasi tanggal yang tidak valid',
            'text' => 'Manfaatkan minDate, maxDate, dan disable untuk mencegah pengguna memilih tanggal di luar ketentuan.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Jaga aksesibilitas & tampilan mobile',
            'text' => 'Pertahankan label, atribut name, dan kontras warna; uji kalender pada layar sempit serta mode gelap.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Flatpickr — Situs Resmi',
            'url' => 'https://flatpickr.js.org/',
            'domain' => 'flatpickr.js.org',
            'description' => 'Halaman utama Flatpickr dengan ringkasan fitur, contoh cepat, dan tautan dokumentasi.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Flatpickr — Panduan Memulai',
            'url' => 'https://flatpickr.js.org/getting-started/',
            'domain' => 'flatpickr.js.org/getting-started',
            'description' => 'Panduan instalasi, pemuatan aset, dan inisialisasi Flatpickr pertama Anda.',
            'icon' => 'rocket',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Flatpickr — Referensi Opsi',
            'url' => 'https://flatpickr.js.org/options/',
            'domain' => 'flatpickr.js.org/options',
            'description' => 'Daftar lengkap opsi konfigurasi seperti format tanggal, mode, waktu, batas tanggal, dan lokalisasi.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Flatpickr — Event & Callback',
            'url' => 'https://flatpickr.js.org/events/',
            'domain' => 'flatpickr.js.org/events',
            'description' => 'Dokumentasi event seperti onChange, onOpen, onClose, dan onReady beserta contoh penggunaannya.',
            'icon' => 'bell-ring',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'Flatpickr — Contoh Penggunaan',
            'url' => 'https://flatpickr.js.org/examples/',
            'domain' => 'flatpickr.js.org/examples',
            'description' => 'Kumpulan contoh resmi mulai dari tanggal dasar, rentang, waktu, hingga kalender inline.',
            'icon' => 'app-window',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'Flatpickr — Lokalisasi',
            'url' => 'https://flatpickr.js.org/localization/',
            'domain' => 'flatpickr.js.org/localization',
            'description' => 'Panduan menerjemahkan nama bulan, hari, dan teks antarmuka kalender ke berbagai bahasa.',
            'icon' => 'languages',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'Flatpickr — Repositori GitHub',
            'url' => 'https://github.com/flatpickr/flatpickr',
            'domain' => 'github.com/flatpickr/flatpickr',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi untuk proyek Flatpickr.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Flatpickr — README',
            'url' => 'https://github.com/flatpickr/flatpickr/blob/master/README.md',
            'domain' => 'github.com/flatpickr/flatpickr',
            'description' => 'Ringkasan pemasangan, contoh dasar, dan tautan penting di repositori Flatpickr.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-blue-700',
            'accent' => 'group-hover:text-blue-700',
        ],
        [
            'title' => 'Flatpickr — Rilis Versi',
            'url' => 'https://github.com/flatpickr/flatpickr/releases',
            'domain' => 'github.com/flatpickr/flatpickr/releases',
            'description' => 'Daftar rilis versi, perbaikan bug, dan perubahan terbaru pustaka Flatpickr.',
            'icon' => 'tag',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'Flatpickr — Paket npm',
            'url' => 'https://www.npmjs.com/package/flatpickr',
            'domain' => 'npmjs.com/package/flatpickr',
            'description' => 'Informasi paket npm Flatpickr beserta versi terbaru dan tautan instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-flatpickr flex-1 bg-slate-50">
            <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
                <?php $this->renderHero(); ?>

                <div class="mt-8 grid grid-cols-1 gap-8 lg:mt-10 lg:grid-cols-12">
                    <aside class="lg:col-span-3">
                        <?php $this->renderNavigation(); ?>
                    </aside>

                    <div class="space-y-8 lg:col-span-9">
                        <?php
                        $this->renderIntroduction();
                        HeadAssetsGuide::render([
                            'root_class' => 'ez-flatpickr',
                            'css_file' => '/css/ui-flatpickr.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/flatpickr.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/flatpickr/flatpickr.min.js'],
                            'code_wrap_class' => 'ez-flatpickr-code-wrap',
                            'code_class' => 'ez-flatpickr-code',
                            'copy_class' => 'ez-flatpickr-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderBasicSection();
                        $this->renderRangeSection();
                        $this->renderDateTimeSection();
                        $this->renderMultipleSection();
                        $this->renderBoundsSection();
                        $this->renderInlineSection();
                        $this->renderLocaleSection();
                        $this->renderConfigSection();
                        $this->renderFormSection();
                        $this->renderApiSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/flatpickr/flatpickr.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-flatpickr-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-flatpickr-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-flatpickr-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-flatpickr-glow-sky pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Flatpickr</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; Flatpickr
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-flatpickr-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="calendar-days" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://flatpickr.js.org/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">Flatpickr</a>
                                    <span class="ez-flatpickr-gradient-text">Datepicker Ringan</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Datepicker JavaScript yang Ringan dan Kuat. Pelajari mulai dari tanggal dasar, rentang,
                                    waktu, multi-tanggal, hingga playground konfigurasi, lokalisasi, dan tema gelap.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 10+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-400">
                            Mulai Belajar <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="#dokumentasi" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/70 px-5 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white">
                            Dokumentasi Resmi <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderNavigation(): void
    {
        ?>
        <nav class="ez-flatpickr-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Flatpickr">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-flatpickr-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Buka kalender, pilih tanggal,
                    lalu coba berbagai mode, lokalisasi, tema, dan playground konfigurasi yang tersedia.
                </p>
            </div>
        </nav>
        <?php
    }

    private function renderIntroduction(): void
    {
        ?>
        <section id="pengantar" class="scroll-mt-28" aria-labelledby="heading-pengantar">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Flatpickr?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Flatpickr adalah library datepicker yang ringan, kuat, dan tidak memiliki dependensi. Ia menawarkan pengalaman pengguna yang luar biasa dengan desain yang bersih dan modern. Library ini sangat bisa dikustomisasi, mendukung tema, dan memiliki banyak plugin untuk fungsionalitas tambahan seperti pemilihan rentang tanggal.
                    </p>
                    <p>
                        Dalam proyek ini, flatpickr digunakan pada halaman <a href="./atoms#inputs" class="font-semibold text-blue-600 hover:underline">Elemen Dasar (Atoms)</a> untuk mendemonstrasikan input tanggal yang interaktif.
                    </p>
                    <p>
                        Halaman ini memakai Flatpickr versi 4.6.13 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/flatpickr/flatpickr.min.js</code>
                        dan CSS-nya sudah dimuat melalui
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">style.css</code>.
                    </p>
                    <p>
                        Kunjungi situs resmi Flatpickr untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://flatpickr.js.org/" class="font-semibold text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">Flatpickr</a>.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($feature['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($feature['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-flatpickr-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            flatpickr dapat diinstal dengan mudah melalui npm dan sudah termasuk dalam
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">package.json</code>
                            proyek ini.
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-flatpickr-snippet"><code class="language-bash">npm install flatpickr</code></pre>
                            <pre class="ez-flatpickr-snippet"><code class="language-javascript">import flatpickr from "flatpickr";</code></pre>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Pastikan Anda mengimpor file CSS flatpickr ke dalam file CSS utama Anda. Dalam proyek ini, impor dilakukan di
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[11px] text-slate-800">style.css</code>.
                            Untuk proyek lain, gunakan:
                        </p>
                        <pre class="ez-flatpickr-snippet mt-2"><code class="language-css">@import url('/assets/vendor/flatpickr/flatpickr.min.css');
/* path lama proyek: @import url('/js/vendor/flatpickr/flatpickr.css'); */</code></pre>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Inisialisasi dasar pada elemen <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[11px] text-slate-800">#date-picker</code>
                            dan <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[11px] text-slate-800">#date-range-picker</code>
                            tetap dapat digunakan seperti contoh lama berikut:
                        </p>
                        <pre class="ez-flatpickr-snippet mt-2"><code class="language-javascript">document.addEventListener('DOMContentLoaded', function() {
  flatpickr("#date-picker", {
    altInput: true,
    altFormat: "F j, Y",
    dateFormat: "Y-m-d",
  });

  flatpickr("#date-range-picker", {
    mode: "range",
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "F j, Y",
  });
});</code></pre>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Flatpickr Pertama Anda', 'Panduan Memulai', 'https://flatpickr.js.org/getting-started/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Inisialisasi Flatpickr dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">flatpickr("#fp-basic", { ... })</code>.
                        Opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">altInput</code>
                        menampilkan format tanggal yang ramah pengguna, sementara nilai asli tetap memakai
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">dateFormat</code>.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-2">
                            <div class="ez-flatpickr-field">
                                <label for="fp-basic" class="ez-flatpickr-field-label">Tanggal</label>
                                <input type="text" id="fp-basic" name="tanggal_dasar" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="basicPlaceholder" translate="no">
                            </div>
                            <div class="ez-flatpickr-field">
                                <span class="ez-flatpickr-field-label">Nilai Tersimpan</span>
                                <output id="dasar-value" class="ez-flatpickr-readonly" translate="no">-</output>
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="dasar-today" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="calendar-check" class="h-4 w-4" aria-hidden="true"></i> Atur ke Hari Ini
                            </button>
                            <button type="button" id="dasar-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="dasar-status" aria-live="polite" translate="no" data-flatpickr-text="basicStatusInitial">Belum ada tanggal dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
flatpickr("#fp-basic", {
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
  onChange(selectedDates, dateStr) {
    console.log("Tanggal dipilih:", dateStr);
  },
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderRangeSection(): void
    {
        ?>
        <section id="rentang" class="scroll-mt-28" aria-labelledby="heading-rentang">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-rentang', 'Rentang Tanggal', 'Contoh', 'https://flatpickr.js.org/examples/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">mode: "range"</code>
                        untuk memilih tanggal mulai dan selesai sekaligus. Flatpickr mengisi dua tanggal berurutan pada
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">selectedDates</code>.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-field">
                            <label for="fp-range" class="ez-flatpickr-field-label">Rentang tanggal</label>
                            <input type="text" id="fp-range" name="rentang_tanggal" class="ez-flatpickr-input" placeholder="Pilih rentang tanggal..." data-flatpickr-placeholder="rangePlaceholder" translate="no">
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="rentang-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="rentang-status" aria-live="polite" translate="no" data-flatpickr-text="rangeStatusInitial">Pilih tanggal mulai dan tanggal selesai.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-rentang', <<<'CODE'
flatpickr("#fp-range", {
  mode: "range",
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
  onChange(selectedDates) {
    console.log("Rentang dipilih:", selectedDates);
  },
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDateTimeSection(): void
    {
        ?>
        <section id="waktu" class="scroll-mt-28" aria-labelledby="heading-waktu">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-waktu', 'Tanggal & Waktu', 'Referensi Opsi', 'https://flatpickr.js.org/options/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Aktifkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">enableTime: true</code>
                        untuk menampilkan pemilih jam dan menit. Atur
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">time_24hr</code>
                        serta format tanggal sesuai kebutuhan formulir.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-2">
                            <div class="ez-flatpickr-field">
                                <label for="fp-datetime" class="ez-flatpickr-field-label">Tanggal & waktu</label>
                                <input type="text" id="fp-datetime" name="tanggal_waktu" class="ez-flatpickr-input" placeholder="Pilih tanggal dan waktu..." data-flatpickr-placeholder="timePlaceholder" translate="no">
                            </div>
                            <div class="ez-flatpickr-field">
                                <label for="waktu-format" class="ez-flatpickr-field-label">Format waktu</label>
                                <select id="waktu-format" class="ez-flatpickr-input">
                                    <option value="24" selected>24 jam</option>
                                    <option value="12">12 jam (AM/PM)</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="waktu-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="waktu-status" aria-live="polite" translate="no" data-flatpickr-text="timeStatusInitial">Pilih tanggal dan waktu.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-waktu', <<<'CODE'
flatpickr("#fp-datetime", {
  enableTime: true,
  time_24hr: true,
  minuteIncrement: 5,
  dateFormat: "Y-m-d H:i",
  altInput: true,
  altFormat: "j F Y H:i",
  locale: "id",
  disableMobile: true,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderMultipleSection(): void
    {
        ?>
        <section id="multiple" class="scroll-mt-28" aria-labelledby="heading-multiple">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-multiple', 'Pilih Banyak Tanggal', 'Referensi Opsi', 'https://flatpickr.js.org/options/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Mode
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">multiple</code>
                        memungkinkan pengguna memilih beberapa tanggal dalam satu input. Atur pemisah tampilan lewat opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">conjunction</code>.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-field">
                            <label for="fp-multiple" class="ez-flatpickr-field-label">Tanggal yang dipilih</label>
                            <input type="text" id="fp-multiple" name="banyak_tanggal" class="ez-flatpickr-input" placeholder="Pilih beberapa tanggal..." data-flatpickr-placeholder="multiplePlaceholder" translate="no">
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="multiple-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="multiple-status" aria-live="polite" translate="no" data-flatpickr-text="multipleStatusInitial">Belum ada tanggal dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-multiple', <<<'CODE'
flatpickr("#fp-multiple", {
  mode: "multiple",
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  conjunction: ", ",
  locale: "id",
  disableMobile: true,
  onChange(selectedDates) {
    console.log("Jumlah tanggal:", selectedDates.length);
  },
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderBoundsSection(): void
    {
        ?>
        <section id="batas" class="scroll-mt-28" aria-labelledby="heading-batas">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-batas', 'Batas & Tanggal Nonaktif', 'Referensi Opsi', 'https://flatpickr.js.org/options/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Batasi pilihan dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">minDate</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">maxDate</code>,
                        dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">disable</code>.
                        Contoh ini mengizinkan tanggal 1 Januari hingga 31 Desember 2026 dan menonaktifkan 20&ndash;26 Desember 2026.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-field">
                            <label for="fp-bounds" class="ez-flatpickr-field-label">Tanggal terbatas</label>
                            <input type="text" id="fp-bounds" name="tanggal_terbatas" class="ez-flatpickr-input" placeholder="Pilih tanggal dalam batas..." data-flatpickr-placeholder="boundsPlaceholder" translate="no">
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="batas-valid" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="calendar-check" class="h-4 w-4" aria-hidden="true"></i> Isi Tanggal Valid
                            </button>
                            <button type="button" id="batas-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="batas-status" aria-live="polite" translate="no" data-flatpickr-text="boundsStatusInitial">Belum ada tanggal dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-batas', <<<'CODE'
flatpickr("#fp-bounds", {
  minDate: "2026-01-01",
  maxDate: "2026-12-31",
  disable: [{ from: "2026-12-20", to: "2026-12-26" }],
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderInlineSection(): void
    {
        ?>
        <section id="inline" class="scroll-mt-28" aria-labelledby="heading-inline">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-inline', 'Kalender Inline', 'Contoh', 'https://flatpickr.js.org/examples/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">inline: true</code>
                        menampilkan kalender langsung di dalam halaman, cocok untuk pemesanan, jadwal, atau dasbor yang selalu memperlihatkan tanggal.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-2 ez-flatpickr-grid-2--align-start">
                            <div class="ez-flatpickr-field">
                                <span class="ez-flatpickr-field-label">Pratinjau kalender</span>
                                <div id="fp-inline" class="ez-flatpickr-inline-host" translate="no"></div>
                            </div>
                            <div class="ez-flatpickr-inline-panel">
                                <span class="ez-flatpickr-field-label">Tanggal terpilih</span>
                                <output id="inline-value" class="ez-flatpickr-readonly" translate="no">-</output>
                                <div class="ez-flatpickr-toolbar ez-flatpickr-toolbar--stack">
                                    <button type="button" id="inline-select" class="ez-flatpickr-btn is-primary is-sm">
                                        <i data-lucide="calendar-check" class="h-4 w-4" aria-hidden="true"></i> Pilih 25 Desember 2026
                                    </button>
                                    <button type="button" id="inline-clear" class="ez-flatpickr-btn is-sm">
                                        <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                                    </button>
                                </div>
                                <p class="ez-flatpickr-meta" id="inline-status" aria-live="polite" translate="no" data-flatpickr-text="inlineStatusInitial">Klik tanggal pada kalender inline.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-inline', <<<'CODE'
flatpickr("#fp-inline", {
  inline: true,
  dateFormat: "Y-m-d",
  locale: "id",
  onChange(selectedDates, dateStr) {
    console.log("Tanggal inline:", dateStr);
  },
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLocaleSection(): void
    {
        ?>
        <section id="lokal" class="scroll-mt-28" aria-labelledby="heading-lokal">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-lokal', 'Lokalisasi Bahasa', 'Lokalisasi', 'https://flatpickr.js.org/localization/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Flatpickr menyimpan nama hari, bulan, dan teks antarmuka dalam objek
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">locale</code>.
                        Halaman ini mendaftarkan locale Indonesia dan Inggris sehingga kalender otomatis mengikuti bahasa situs.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-2">
                            <div class="ez-flatpickr-field">
                                <label for="lokal-select" class="ez-flatpickr-field-label">Bahasa kalender</label>
                                <select id="lokal-select" class="ez-flatpickr-input">
                                    <option value="id" selected>Bahasa Indonesia</option>
                                    <option value="en">English</option>
                                </select>
                            </div>
                            <div class="ez-flatpickr-field">
                                <label for="fp-locale" class="ez-flatpickr-field-label">Tanggal (format panjang)</label>
                                <input type="text" id="fp-locale" name="tanggal_lokal" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="localePlaceholder" translate="no">
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="lokal-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <p class="ez-flatpickr-meta" id="lokal-status" aria-live="polite" translate="no" data-flatpickr-text="localeStatusInitial">Pilih tanggal untuk melihat format bahasa.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-lokal', <<<'CODE'
flatpickr("#fp-locale", {
  locale: "id",
  altInput: true,
  altFormat: "l, j F Y",
  dateFormat: "Y-m-d",
  disableMobile: true,
});
CODE); ?>

                <div class="ez-flatpickr-preview ez-flatpickr-preview--note">
                    <p class="text-sm leading-relaxed text-slate-600">
                        Pilihan bahasa kalender di sini hanya memengaruhi datepicker contoh. Picker lain mengikuti bahasa situs secara otomatis.
                    </p>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderConfigSection(): void
    {
        ?>
        <section id="konfigurasi" class="scroll-mt-28" aria-labelledby="heading-konfigurasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-konfigurasi', 'Playground Konfigurasi', 'Referensi Opsi', 'https://flatpickr.js.org/options/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah opsi di bawah untuk melihat pengaruhnya terhadap Flatpickr. Kode yang dihasilkan diperbarui langsung dan siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-3">
                            <div class="ez-flatpickr-field">
                                <label for="config-mode" class="ez-flatpickr-field-label">Mode</label>
                                <select id="config-mode" class="ez-flatpickr-input">
                                    <option value="single" selected>Tanggal Tunggal</option>
                                    <option value="range">Rentang Tanggal</option>
                                    <option value="multiple">Multi-Tanggal</option>
                                </select>
                            </div>
                            <div class="ez-flatpickr-field">
                                <label for="fp-config" class="ez-flatpickr-field-label">Pratinjau</label>
                                <input type="text" id="fp-config" name="tanggal_konfigurasi" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="configPlaceholder" translate="no">
                            </div>
                            <div class="ez-flatpickr-field ez-flatpickr-field--checks">
                                <span class="ez-flatpickr-field-label">Opsi tambahan</span>
                                <label class="ez-flatpickr-check"><input type="checkbox" id="config-time"><span>Aktifkan pemilih waktu</span></label>
                                <label class="ez-flatpickr-check"><input type="checkbox" id="config-week"><span>Tampilkan nomor minggu</span></label>
                                <label class="ez-flatpickr-check"><input type="checkbox" id="config-alt" checked><span>Gunakan altInput (format tampilan)</span></label>
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="config-apply" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> Terapkan Konfigurasi
                            </button>
                            <button type="button" id="config-reset" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Atur Ulang
                            </button>
                            <p class="ez-flatpickr-meta" id="config-status" aria-live="polite" translate="no" data-flatpickr-text="configStatusInitial">Ubah opsi untuk memperbarui kode.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('config-code', <<<'CODE'
flatpickr("#fp-config", {
  mode: "single",
  enableTime: false,
  weekNumbers: false,
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormSection(): void
    {
        ?>
        <section id="formulir" class="scroll-mt-28" aria-labelledby="heading-formulir">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-formulir', 'Integrasi Formulir & Validasi', 'Event & Callback', 'https://flatpickr.js.org/events/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gabungkan Flatpickr dengan formulir HTML biasa. Flatpickr menulis nilai terpilih ke input asli sehingga data siap dikirim bersama bidang lain.
                    </p>

                    <form id="fp-form" class="ez-flatpickr-demo-card" novalidate>
                        <div class="ez-flatpickr-grid-2">
                            <div class="ez-flatpickr-field">
                                <label for="fp-form-name" class="ez-flatpickr-field-label">Nama lengkap</label>
                                <input type="text" id="fp-form-name" name="nama" class="ez-flatpickr-input" placeholder="Masukkan nama..." data-flatpickr-placeholder="formNamePlaceholder" translate="no">
                            </div>
                            <div class="ez-flatpickr-field">
                                <label for="fp-form-date" class="ez-flatpickr-field-label">Tanggal keberangkatan</label>
                                <input type="text" id="fp-form-date" name="tanggal" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="formDatePlaceholder" translate="no">
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="submit" id="fp-form-submit" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Kirim Formulir
                            </button>
                            <button type="button" id="fp-form-reset" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Atur Ulang
                            </button>
                            <p class="ez-flatpickr-meta" id="fp-form-status" aria-live="polite" translate="no" data-flatpickr-text="formStatusReady">Isi nama dan tanggal, lalu kirim formulir.</p>
                        </div>

                        <div id="fp-form-result-box" class="ez-flatpickr-result-box" hidden>
                            <i data-lucide="circle-check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" aria-hidden="true"></i>
                            <p id="fp-form-result" class="text-sm text-emerald-800" translate="no"></p>
                        </div>
                    </form>
                </div>

                <?php $this->renderCodeBlock('code-formulir', <<<'CODE'
const form = document.querySelector("#fp-form");
const dateInput = document.querySelector("#fp-form-date");

flatpickr(dateInput, {
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
});

form.addEventListener("submit", (event) => {
  event.preventDefault();
  if (!dateInput.value) {
    console.log("Tanggal wajib dipilih.");
    return;
  }
  console.log("Formulir dikirim:", dateInput.value);
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderApiSection(): void
    {
        ?>
        <section id="api" class="scroll-mt-28" aria-labelledby="heading-api">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 10', 'heading-api', 'Menjelajahi API Flatpickr', 'Instance Methods', 'https://flatpickr.js.org/instance-methods/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap input memiliki instance Flatpickr yang menyediakan method seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setDate()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">clear()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">open()</code>,
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">formatDate()</code>.
                        Jalankan operasi di bawah untuk melihat status dan output JSON-nya.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-field">
                            <label for="fp-api" class="ez-flatpickr-field-label">Tanggal API</label>
                            <input type="text" id="fp-api" name="tanggal_api" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="apiPlaceholder" translate="no">
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="api-set" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="calendar-check" class="h-4 w-4" aria-hidden="true"></i> Set Tanggal
                            </button>
                            <button type="button" id="api-clear" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <button type="button" id="api-open" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="calendar" class="h-4 w-4" aria-hidden="true"></i> Buka Kalender
                            </button>
                            <button type="button" id="api-close" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="calendar-x" class="h-4 w-4" aria-hidden="true"></i> Tutup Kalender
                            </button>
                            <button type="button" id="api-format" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="text-cursor-input" class="h-4 w-4" aria-hidden="true"></i> Format Tanggal
                            </button>
                        </div>

                        <p class="ez-flatpickr-meta" id="api-status" aria-live="polite" translate="no" data-flatpickr-text="apiStatusInitial">Pilih operasi API untuk memulai.</p>
                        <div class="ez-flatpickr-json-panel">
                            <p class="ez-flatpickr-json-title">Output API Flatpickr</p>
                            <pre class="ez-flatpickr-json-output"><code id="api-output" translate="no">{"operation": null, "value": null}</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const picker = flatpickr("#fp-api", {
  dateFormat: "Y-m-d",
  altInput: true,
  altFormat: "j F Y",
  locale: "id",
  disableMobile: true,
});

picker.setDate("2026-12-25", true); // isi tanggal
picker.open();                      // buka kalender
picker.close();                     // tutup kalender
picker.clear();                     // kosongkan pilihan
console.log(picker.formatDate("2026-12-25", "l, j F Y"));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderThemeSection(): void
    {
        ?>
        <section id="tema" class="scroll-mt-28" aria-labelledby="heading-tema">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 11', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://flatpickr.js.org/'); ?>

                <div class="ez-flatpickr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna kalender Flatpickr dapat disesuaikan dengan variabel CSS kustom yang di-scope ke halaman ini.
                        Pilih palet untuk melihat perubahan pada kalender, lalu uji mode terang dan gelap situs.
                    </p>

                    <div class="ez-flatpickr-demo-card">
                        <div class="ez-flatpickr-grid-2">
                            <div class="ez-flatpickr-field">
                                <label for="tema-palette" class="ez-flatpickr-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-flatpickr-input">
                                    <option value="blue" selected>Biru</option>
                                    <option value="emerald">Zamrud</option>
                                    <option value="rose">Mawar</option>
                                </select>
                            </div>
                            <div class="ez-flatpickr-field">
                                <label for="fp-theme" class="ez-flatpickr-field-label">Pratinjau kalender</label>
                                <input type="text" id="fp-theme" name="tanggal_tema" class="ez-flatpickr-input" placeholder="Pilih tanggal..." data-flatpickr-placeholder="themePlaceholder" translate="no">
                            </div>
                        </div>

                        <div class="ez-flatpickr-toolbar">
                            <button type="button" id="tema-open" class="ez-flatpickr-btn is-primary is-sm">
                                <i data-lucide="calendar" class="h-4 w-4" aria-hidden="true"></i> Buka Kalender
                            </button>
                            <button type="button" id="tema-theme-toggle" class="ez-flatpickr-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ubah Tema Situs
                            </button>
                            <p class="ez-flatpickr-meta" id="tema-status" aria-live="polite" translate="no" data-flatpickr-text="themeStatusInitial">Pengaturan tema siap digunakan.</p>
                        </div>
                        <p class="ez-flatpickr-meta" id="tema-site" translate="no" data-flatpickr-text="themeSiteLight">Tema situs: Terang</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
.ez-flatpickr {
  --ez-fp-accent: #2563eb;
  --ez-fp-accent-strong: #1d4ed8;
  --ez-fp-accent-soft: #eff6ff;
}

.flatpickr-calendar.ez-flatpickr-calendar .flatpickr-day.selected {
  background: var(--ez-fp-accent);
  border-color: var(--ez-fp-accent);
  color: #ffffff;
}
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderBenefits(): void
    {
        ?>
        <section id="manfaat" class="scroll-mt-28" aria-labelledby="heading-manfaat">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat flatpickr</h2>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white shadow-sm">
                                <i data-lucide="<?= self::e($benefit['icon']) ?>" class="h-5 w-5 <?= self::e($benefit['color']) ?>" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($benefit['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderTips(): void
    {
        ?>
        <section id="tips" class="scroll-mt-28" aria-labelledby="heading-tips">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Praktik Terbaik Flatpickr</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Flatpickr mudah dipasang, tetapi perhatikan urutan pemuatan vendor, lokalisasi, validasi tanggal,
                        dan aksesibilitas agar formulir tetap cepat serta ramah pengguna.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderOfficialDocs(): void
    {
        ?>
        <section id="dokumentasi" class="scroll-mt-28" aria-labelledby="heading-dokumentasi">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Flatpickr berikut untuk memahami instalasi, opsi konfigurasi, event, contoh penggunaan,
                        lokalisasi, kode sumber, hingga riwayat rilis terbaru.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-white hover:shadow-md">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl <?= self::e($doc['icon_bg']) ?> text-white shadow-sm">
                                    <i data-lucide="<?= self::e($doc['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900"><?= self::e($doc['title']) ?></span>
                                        <i data-lucide="external-link" class="h-4 w-4 shrink-0 text-slate-400 transition-colors <?= self::e($doc['accent']) ?>" aria-hidden="true"></i>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600"><?= self::e($doc['description']) ?></span>
                                    <span class="mt-2 block break-all text-[11px] font-medium <?= self::e($doc['accent']) ?>"><?= self::e($doc['domain']) ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $docLabel, string $docUrl): void
    {
        ?>
        <header class="ez-flatpickr-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition-colors hover:border-blue-300 hover:bg-blue-100 hover:text-blue-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-flatpickr-code-wrap">
            <button type="button" class="ez-flatpickr-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-flatpickr-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new FlatpickrPage())->render();
?>
