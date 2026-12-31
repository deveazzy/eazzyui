<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class LuxonPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'clock', 'label' => 'Dasar'],
        ['href' => '#parsing', 'icon' => 'search-code', 'label' => 'Parsing'],
        ['href' => '#zona-waktu', 'icon' => 'globe', 'label' => 'Zona Waktu'],
        ['href' => '#aritmatika', 'icon' => 'calculator', 'label' => 'Aritmatika'],
        ['href' => '#relatif', 'icon' => 'history', 'label' => 'Waktu Relatif'],
        ['href' => '#interval', 'icon' => 'hourglass', 'label' => 'Interval'],
        ['href' => '#lokalisasi', 'icon' => 'languages', 'label' => 'Lokalisasi'],
        ['href' => '#playground', 'icon' => 'sliders-horizontal', 'label' => 'Playground'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#kalender', 'icon' => 'calendar-days', 'label' => 'Kalender'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'zap',
            'title' => 'Berbasis Intl API',
            'text' => 'Memanfaatkan Intl API bawaan browser untuk format tanggal, angka, dan nama hari tanpa data lokal tambahan.',
        ],
        [
            'icon' => 'globe-2',
            'title' => 'Zona Waktu IANA',
            'text' => 'Mendukung zona waktu seperti Asia/Jakarta dan America/New_York lengkap dengan aturan waktu musim panas.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Validasi Ketat',
            'text' => 'Objek tidak valid tidak melempar error, melainkan menyediakan properti isValid dan invalidReason.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'sparkles',
            'color' => 'text-green-500',
            'title' => 'Desain Imutabel',
            'text' => 'Operasi pada objek DateTime selalu mengembalikan objek baru, menjaga integritas data asli.',
        ],
        [
            'icon' => 'globe',
            'color' => 'text-purple-500',
            'title' => 'Dukungan Zona Waktu Penuh',
            'text' => 'Memanfaatkan Intl API untuk penanganan zona waktu yang akurat dan lokalisasi.',
        ],
        [
            'icon' => 'lightbulb',
            'color' => 'text-red-500',
            'title' => 'Modern & Ramah Developer',
            'text' => 'API yang intuitif dan ekspresif, dengan fokus pada praktik JavaScript modern.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali dengan defer',
            'text' => 'Sertakan luxon.min.js satu kali dengan atribut defer, lalu periksa window.luxon sebelum inisialisasi.',
        ],
        [
            'icon' => 'globe-2',
            'title' => 'Selalu tentukan zona waktu',
            'text' => 'Gunakan opsi zone seperti Asia/Jakarta agar hasil parsing tidak bergantung pada zona perangkat pengguna.',
        ],
        [
            'icon' => 'copy',
            'title' => 'Manfaatkan objek imutabel',
            'text' => 'Simpan hasil plus, minus, atau setZone ke variabel baru karena Luxon tidak mengubah objek asli.',
        ],
        [
            'icon' => 'languages',
            'title' => 'Andalkan Intl untuk bahasa',
            'text' => 'Gunakan opsi locale pada toLocaleString dan toFormat agar nama hari serta bulan mengikuti bahasa pengguna.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Luxon — Situs Resmi',
            'url' => 'https://moment.github.io/luxon/',
            'domain' => 'moment.github.io/luxon',
            'description' => 'Halaman utama Luxon dengan ringkasan fitur, demo interaktif, dan tautan dokumentasi.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Luxon — Dokumentasi API',
            'url' => 'https://moment.github.io/luxon/api-docs/index.html',
            'domain' => 'moment.github.io/luxon/api-docs',
            'description' => 'Referensi lengkap kelas DateTime, Duration, Interval, Info, Settings, dan Zone.',
            'icon' => 'code-2',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Luxon — Panduan Cepat',
            'url' => 'https://github.com/moment/luxon/blob/master/README.md',
            'domain' => 'github.com/moment/luxon',
            'description' => 'Panduan cepat pemasangan, parsing, format, aritmatika, dan konversi zona waktu.',
            'icon' => 'rocket',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Luxon — Repositori GitHub',
            'url' => 'https://github.com/moment/luxon',
            'domain' => 'github.com/moment/luxon',
            'description' => 'Kode sumber, laporan masalah, dan panduan kontribusi untuk proyek Luxon.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Luxon — Paket npm',
            'url' => 'https://www.npmjs.com/package/luxon',
            'domain' => 'npmjs.com/package/luxon',
            'description' => 'Informasi paket npm Luxon beserta versi terbaru dan tautan instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'Luxon — Catatan Rilis',
            'url' => 'https://github.com/moment/luxon/blob/master/CHANGELOG.md',
            'domain' => 'github.com/moment/luxon/CHANGELOG',
            'description' => 'Daftar perubahan, perbaikan bug, dan pembaruan perilaku pada setiap versi Luxon.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'MDN — Intl API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Intl',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dokumentasi Intl API yang menjadi fondasi lokalisasi dan zona waktu Luxon.',
            'icon' => 'languages',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'IANA — Basis Data Zona Waktu',
            'url' => 'https://www.iana.org/time-zones',
            'domain' => 'iana.org/time-zones',
            'description' => 'Sumber resmi nama zona waktu IANA yang dipakai Luxon seperti Asia/Jakarta.',
            'icon' => 'globe-2',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-luxon flex-1 bg-slate-50">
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
                            'root_class' => 'ez-luxon',
                            'css_file' => '/css/ui-luxon.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/luxon.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/luxon/luxon.min.js'],
                            'code_wrap_class' => 'ez-luxon-code-wrap',
                            'code_class' => 'ez-luxon-code',
                            'copy_class' => 'ez-luxon-copy-btn',
                            'accent' => 'indigo',
                        ]);
                        $this->renderBasicSection();
                        $this->renderParsingSection();
                        $this->renderZoneSection();
                        $this->renderArithmeticSection();
                        $this->renderRelativeSection();
                        $this->renderIntervalSection();
                        $this->renderLocaleSection();
                        $this->renderPlaygroundSection();
                        $this->renderApiSection();
                        $this->renderCalendarSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/luxon/luxon.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-luxon-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-luxon-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-luxon-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-luxon-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Luxon</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-indigo-400/25 bg-indigo-400/10 px-4 py-1.5 text-xs font-medium text-indigo-200">
                            <span class="flex h-2 w-2 rounded-full bg-indigo-400"></span>
                            EazZy UI Library &bull; Luxon
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-luxon-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-500/20 text-indigo-300 ring-1 ring-indigo-400/30 sm:flex">
                                <i data-lucide="clock" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://moment.github.io/luxon/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-indigo-200">Luxon</a>
                                    <span class="ez-luxon-gradient-text">Tanggal &amp; Waktu Modern</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Library JavaScript Modern untuk Penanganan Tanggal dan Waktu. Pelajari parsing, pemformatan,
                                    konversi zona waktu, durasi, interval, lokalisasi, hingga playground dan kalender interaktif.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 12+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-400">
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
        <nav class="ez-luxon-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Luxon">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-luxon-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-indigo-100 bg-indigo-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-indigo-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-indigo-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Ubah zona waktu, format, atau bahasa
                    untuk melihat perilaku Luxon secara langsung.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Luxon?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Luxon adalah library JavaScript yang kuat untuk bekerja dengan tanggal dan waktu. Dibuat oleh tim Moment.js, Luxon dirancang sebagai alternatif modern yang lebih baik, memanfaatkan fitur-fitur ES6 (seperti Intl API) untuk dukungan zona waktu, parsing, pemformatan, dan operasi aritmatika tanggal-waktu yang kompleks dengan cara yang imutabel.
                    </p>
                    <p>
                        Kunjungi situs resmi Luxon untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://moment.github.io/luxon/" class="font-semibold text-indigo-600 hover:underline" target="_blank" rel="noopener noreferrer">Luxon</a>.
                    </p>
                    <p>
                        Halaman ini memakai Luxon versi 3.7.1 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/luxon/luxon.min.js</code>
                        dan dimuat satu kali melalui tag script dengan atribut defer.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                                <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($feature['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($feature['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-luxon-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Luxon dapat diinstal melalui npm dan sudah tersedia lokal di proyek ini. Anda juga dapat
                            menyertakan file <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">luxon.min.js</code>
                            langsung melalui tag script:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-luxon-snippet"><code class="language-bash">npm install luxon</code></pre>
                            <pre class="ez-luxon-snippet"><code class="language-javascript">import { DateTime, Duration } from 'luxon';</code></pre>
                        </div>
                        <pre class="ez-luxon-snippet ez-luxon-snippet-wide"><code class="language-html">&lt;script src="/assets/vendor/luxon/luxon.min.js" defer&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah library dimuat, objek global <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">luxon</code>
                            dapat diakses untuk membuat DateTime, Duration, Interval, dan mengatur zona waktu.
                        </p>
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
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Dasar & Live Clock', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">DateTime.now()</code>
                        untuk mengambil waktu saat ini, lalu atur zona waktu dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setZone()</code>
                        dan format tampilan dengan token seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">toFormat()</code>.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-clock">
                            <p class="ez-luxon-clock-time" id="dasar-clock-time" translate="no">--:--:--</p>
                            <p class="ez-luxon-clock-date" id="dasar-clock-date" translate="no">--</p>
                            <p class="ez-luxon-clock-zone" id="dasar-clock-zone" translate="no">Asia/Jakarta</p>
                        </div>

                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="dasar-zone" class="ez-luxon-field-label">Zona waktu</label>
                                <select id="dasar-zone" class="ez-luxon-input">
                                    <?php $this->renderZoneOptions('Asia/Jakarta'); ?>
                                </select>
                            </div>
                            <div class="ez-luxon-field">
                                <label for="dasar-format" class="ez-luxon-field-label">Format tampilan</label>
                                <select id="dasar-format" class="ez-luxon-input">
                                    <option value="full">Tanggal &amp; jam lengkap</option>
                                    <option value="short">Tanggal &amp; jam singkat</option>
                                    <option value="iso">ISO 8601</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-luxon-toolbar">
                            <button type="button" id="dasar-toggle" class="ez-luxon-btn is-primary is-sm">
                                <i data-lucide="timer" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-luxon-dynamic="clockToggle" translate="no">Jeda</span>
                            </button>
                            <button type="button" id="dasar-now" class="ez-luxon-btn is-sm">
                                <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-luxon-dynamic="clockRefresh" translate="no">Perbarui</span>
                            </button>
                            <p class="ez-luxon-meta" id="dasar-status" aria-live="polite" translate="no">Jam berjalan setiap detik.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
const { DateTime } = luxon;

const now = DateTime.now().setZone('Asia/Jakarta');
console.log(now.toFormat('yyyy-MM-dd HH:mm:ss'));
console.log(now.toLocaleString(DateTime.DATETIME_FULL));
console.log(now.toISO());
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderParsingSection(): void
    {
        ?>
        <section id="parsing" class="scroll-mt-28" aria-labelledby="heading-parsing">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-parsing', 'Parsing & Format', 'Panduan Cepat', 'https://github.com/moment/luxon/blob/master/README.md'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Luxon menyediakan parser khusus seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">fromISO()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">fromSQL()</code>,
                        dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">fromMillis()</code>.
                        Ubah nilai masukan untuk melihat hasil parsing secara langsung.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="parsing-input" class="ez-luxon-field-label">Nilai masukan</label>
                                <input type="text" id="parsing-input" class="ez-luxon-input" value="2026-12-25T14:30:00+07:00" spellcheck="false" translate="no">
                            </div>
                            <div class="ez-luxon-field">
                                <label for="parsing-type" class="ez-luxon-field-label">Jenis parser</label>
                                <select id="parsing-type" class="ez-luxon-input">
                                    <option value="iso">ISO 8601 (fromISO)</option>
                                    <option value="sql">SQL (fromSQL)</option>
                                    <option value="millis">Milidetik (fromMillis)</option>
                                    <option value="rfc2822">RFC 2822 (fromRFC2822)</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-luxon-output-grid">
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">ISO 8601</span>
                                <code class="ez-luxon-output-value" id="parsing-iso" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">SQL</span>
                                <code class="ez-luxon-output-value" id="parsing-sql" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Format kustom</span>
                                <code class="ez-luxon-output-value" id="parsing-custom" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Format lokal</span>
                                <code class="ez-luxon-output-value" id="parsing-locale" translate="no">-</code>
                            </div>
                        </div>

                        <p class="ez-luxon-meta" id="parsing-status" aria-live="polite" translate="no">Parsing berhasil.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-parsing', <<<'CODE'
const dt = luxon.DateTime.fromISO('2026-12-25T14:30:00+07:00', {
  zone: 'Asia/Jakarta',
  locale: 'id-ID',
});

console.log(dt.toISO());
console.log(dt.toSQL());
console.log(dt.toFormat('cccc, dd MMMM yyyy HH:mm'));
console.log(dt.toLocaleString(luxon.DateTime.DATETIME_FULL));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderZoneSection(): void
    {
        $targets = [
            ['id' => 'utc', 'zone' => 'UTC', 'label' => 'UTC'],
            ['id' => 'newyork', 'zone' => 'America/New_York', 'label' => 'New York'],
            ['id' => 'london', 'zone' => 'Europe/London', 'label' => 'London'],
            ['id' => 'tokyo', 'zone' => 'Asia/Tokyo', 'label' => 'Tokyo'],
        ];
        ?>
        <section id="zona-waktu" class="scroll-mt-28" aria-labelledby="heading-zona-waktu">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-zona-waktu', 'Konversi Zona Waktu', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Waktu yang sama dapat ditampilkan pada zona waktu berbeda dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setZone()</code>.
                        Pilih tanggal, jam, dan zona sumber, lalu lihat konversinya ke beberapa kota dunia.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="zona-base" class="ez-luxon-field-label">Tanggal &amp; jam sumber</label>
                                <input type="datetime-local" id="zona-base" class="ez-luxon-input" value="2026-12-25T14:30" translate="no">
                            </div>
                            <div class="ez-luxon-field">
                                <label for="zona-source" class="ez-luxon-field-label">Zona waktu sumber</label>
                                <select id="zona-source" class="ez-luxon-input">
                                    <?php $this->renderZoneOptions('Asia/Jakarta'); ?>
                                </select>
                            </div>
                        </div>

                        <div class="ez-luxon-zone-grid">
                            <?php foreach ($targets as $target): ?>
                                <div class="ez-luxon-zone-card">
                                    <p class="ez-luxon-zone-city"><?= self::e($target['label']) ?></p>
                                    <p class="ez-luxon-zone-time" id="zona-out-<?= self::e($target['id']) ?>" translate="no">-</p>
                                    <p class="ez-luxon-zone-offset" id="zona-offset-<?= self::e($target['id']) ?>" translate="no">-</p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <p class="ez-luxon-meta" id="zona-status" aria-live="polite" translate="no">Konversi zona waktu diperbarui otomatis.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-zona-waktu', <<<'CODE'
const { DateTime } = luxon;

const source = DateTime.fromISO('2026-12-25T14:30', {
  zone: 'Asia/Jakarta',
});

console.log(source.setZone('UTC').toFormat('yyyy-MM-dd HH:mm ZZ'));
console.log(source.setZone('America/New_York').toFormat('yyyy-MM-dd HH:mm ZZ'));
console.log(source.setZone('Europe/London').toFormat('yyyy-MM-dd HH:mm ZZ'));
console.log(source.setZone('Asia/Tokyo').toFormat('yyyy-MM-dd HH:mm ZZ'));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderArithmeticSection(): void
    {
        ?>
        <section id="aritmatika" class="scroll-mt-28" aria-labelledby="heading-aritmatika">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-aritmatika', 'Aritmatika & Durasi', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Operasi <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">plus()</code>
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">diff()</code>
                        selalu menghasilkan objek baru. Ubah jumlah hari dan jam untuk melihat hasil penambahan
                        serta selisih terhadap tanggal target.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="aritmatika-days" class="ez-luxon-field-label">Tambah hari</label>
                                <input type="number" id="aritmatika-days" class="ez-luxon-input" value="5" min="-30" max="60" step="1">
                            </div>
                            <div class="ez-luxon-field">
                                <label for="aritmatika-hours" class="ez-luxon-field-label">Tambah jam</label>
                                <input type="number" id="aritmatika-hours" class="ez-luxon-input" value="2" min="-48" max="48" step="1">
                            </div>
                        </div>

                        <div class="ez-luxon-output-grid">
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Tanggal awal</span>
                                <code class="ez-luxon-output-value" id="aritmatika-base" translate="no">2026-12-25 09:30</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Hasil plus()</span>
                                <code class="ez-luxon-output-value" id="aritmatika-result" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Selisih ke 5 Januari 2027</span>
                                <code class="ez-luxon-output-value" id="aritmatika-diff" translate="no">-</code>
                            </div>
                        </div>

                        <p class="ez-luxon-meta" id="aritmatika-status" aria-live="polite" translate="no">Hasil aritmatika diperbarui otomatis.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-aritmatika', <<<'CODE'
const { DateTime } = luxon;

const base = DateTime.fromISO('2026-12-25T09:30:00', { zone: 'Asia/Jakarta' });
const future = base.plus({ days: 5, hours: 2 });

console.log(future.toFormat('yyyy-MM-dd HH:mm:ss'));

const target = DateTime.fromISO('2027-01-05T09:30:00', { zone: 'Asia/Jakarta' });
const diff = target.diff(base, ['days', 'hours']).toObject();
console.log(diff); // { days: 11, hours: 0 }
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderRelativeSection(): void
    {
        ?>
        <section id="relatif" class="scroll-mt-28" aria-labelledby="heading-relatif">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-relatif', 'Waktu Relatif', 'Panduan Cepat', 'https://github.com/moment/luxon/blob/master/README.md'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Method <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">toRelative()</code>
                        menghasilkan deskripsi waktu seperti "2 hari yang lalu" atau "dalam 3 jam" sesuai locale.
                        Pilih selisih dari waktu referensi 25 Desember 2026 pukul 12.00 UTC.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="relatif-offset" class="ez-luxon-field-label">Selisih waktu</label>
                                <select id="relatif-offset" class="ez-luxon-input">
                                    <option value="-2d">Dua hari lalu</option>
                                    <option value="-3h">Tiga jam lalu</option>
                                    <option value="3h">Tiga jam lagi</option>
                                    <option value="10m">Sepuluh menit lagi</option>
                                    <option value="1d">Satu hari lagi</option>
                                </select>
                            </div>
                            <div class="ez-luxon-field">
                                <label for="relatif-locale" class="ez-luxon-field-label">Locale keluaran</label>
                                <select id="relatif-locale" class="ez-luxon-input">
                                    <option value="id-ID">Indonesia</option>
                                    <option value="en-US">Inggris</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-luxon-output">
                            <p class="ez-luxon-output-label">Hasil toRelative()</p>
                            <p class="ez-luxon-output-big" id="relatif-out" translate="no">2 hari yang lalu</p>
                        </div>

                        <p class="ez-luxon-meta" id="relatif-status" aria-live="polite" translate="no">Pilih selisih untuk mengubah hasil.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-relatif', <<<'CODE'
const { DateTime } = luxon;

const reference = DateTime.fromISO('2026-12-25T12:00:00', { zone: 'UTC' });
const earlier = reference.minus({ days: 2 });

console.log(earlier.toRelative({ base: reference, locale: 'id-ID' }));
console.log(reference.plus({ hours: 3 }).toRelative({ base: reference, locale: 'id-ID' }));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderIntervalSection(): void
    {
        ?>
        <section id="interval" class="scroll-mt-28" aria-labelledby="heading-interval">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-interval', 'Interval & Rentang Waktu', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Kelas <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">Interval</code>
                        merepresentasikan rentang antara dua waktu. Method
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">toDuration()</code>
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">contains()</code>
                        membantu menghitung durasi serta memeriksa apakah suatu waktu berada di dalam rentang.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="interval-start" class="ez-luxon-field-label">Tanggal mulai</label>
                                <input type="date" id="interval-start" class="ez-luxon-input" value="2026-12-25" translate="no">
                            </div>
                            <div class="ez-luxon-field">
                                <label for="interval-end" class="ez-luxon-field-label">Tanggal selesai</label>
                                <input type="date" id="interval-end" class="ez-luxon-input" value="2027-01-05" translate="no">
                            </div>
                        </div>

                        <div class="ez-luxon-output-grid">
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Total hari</span>
                                <code class="ez-luxon-output-value" id="interval-days" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Total jam</span>
                                <code class="ez-luxon-output-value" id="interval-hours" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Durasi terurai</span>
                                <code class="ez-luxon-output-value" id="interval-duration" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Memuat 30 Des 2026?</span>
                                <code class="ez-luxon-output-value" id="interval-contains" translate="no">-</code>
                            </div>
                        </div>

                        <p class="ez-luxon-meta" id="interval-status" aria-live="polite" translate="no">Interval valid.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-interval', <<<'CODE'
const { DateTime, Interval } = luxon;

const start = DateTime.fromISO('2026-12-25', { zone: 'Asia/Jakarta' });
const end = DateTime.fromISO('2027-01-05', { zone: 'Asia/Jakarta' });
const interval = Interval.fromDateTimes(start, end);

console.log(interval.toDuration('days').days); // 11
console.log(interval.toDuration('hours').hours); // 264
console.log(interval.contains(DateTime.fromISO('2026-12-30', { zone: 'Asia/Jakarta' })));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLocaleSection(): void
    {
        ?>
        <section id="lokalisasi" class="scroll-mt-28" aria-labelledby="heading-lokalisasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-lokalisasi', 'Lokalisasi & Locale', 'MDN Intl API', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Intl'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Opsi <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">locale</code>
                        mengatur bahasa nama bulan, hari, dan format angka. Pilih locale untuk melihat perbedaan
                        keluaran dari waktu yang sama.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-field">
                            <label for="lokalisasi-locale" class="ez-luxon-field-label">Locale tampilan</label>
                            <select id="lokalisasi-locale" class="ez-luxon-input">
                                <option value="id-ID">Indonesia</option>
                                <option value="en-US">Inggris</option>
                                <option value="ja-JP">Jepang</option>
                                <option value="de-DE">Jerman</option>
                                <option value="fr-FR">Prancis</option>
                                <option value="ar-SA">Arab</option>
                            </select>
                        </div>

                        <div class="ez-luxon-output-grid">
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Tanggal lengkap</span>
                                <code class="ez-luxon-output-value" id="lokalisasi-full" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Format kustom</span>
                                <code class="ez-luxon-output-value" id="lokalisasi-custom" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Nama bulan</span>
                                <code class="ez-luxon-output-value" id="lokalisasi-months" translate="no">-</code>
                            </div>
                            <div class="ez-luxon-output-item">
                                <span class="ez-luxon-output-label">Nama hari</span>
                                <code class="ez-luxon-output-value" id="lokalisasi-weekdays" translate="no">-</code>
                            </div>
                        </div>

                        <p class="ez-luxon-meta" id="lokalisasi-status" aria-live="polite" translate="no">Locale tampilan diperbarui.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-lokalisasi', <<<'CODE'
const { DateTime, Info } = luxon;

const dt = DateTime.fromISO('2026-12-25T14:30:00', {
  zone: 'Asia/Jakarta',
  locale: 'id-ID',
});

console.log(dt.toLocaleString(DateTime.DATE_FULL)); // 25 Desember 2026
console.log(dt.toFormat('cccc, dd MMMM yyyy HH:mm'));
console.log(Info.months('long', { locale: 'id-ID' }));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPlaygroundSection(): void
    {
        ?>
        <section id="playground" class="scroll-mt-28" aria-labelledby="heading-playground">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-playground', 'Playground Konfigurasi', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah token format, zona waktu, dan locale untuk melihat hasilnya secara langsung. Kode yang
                        dihasilkan diperbarui otomatis dan siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-3">
                            <div class="ez-luxon-field">
                                <label for="playground-format" class="ez-luxon-field-label">Token format</label>
                                <input type="text" id="playground-format" class="ez-luxon-input" value="cccc, dd MMMM yyyy HH:mm" spellcheck="false" translate="no">
                            </div>
                            <div class="ez-luxon-field">
                                <label for="playground-zone" class="ez-luxon-field-label">Zona waktu</label>
                                <select id="playground-zone" class="ez-luxon-input">
                                    <?php $this->renderZoneOptions('Asia/Jakarta'); ?>
                                </select>
                            </div>
                            <div class="ez-luxon-field">
                                <label for="playground-locale" class="ez-luxon-field-label">Locale</label>
                                <select id="playground-locale" class="ez-luxon-input">
                                    <option value="id-ID">Indonesia</option>
                                    <option value="en-US">Inggris</option>
                                    <option value="ja-JP">Jepang</option>
                                    <option value="de-DE">Jerman</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-luxon-output">
                            <p class="ez-luxon-output-label">Pratinjau hasil</p>
                            <p class="ez-luxon-output-big" id="playground-preview" translate="no">-</p>
                        </div>

                        <div class="ez-luxon-toolbar">
                            <button type="button" id="playground-reset" class="ez-luxon-btn is-sm">
                                <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-luxon-dynamic="playgroundReset" translate="no">Atur Ulang</span>
                            </button>
                            <p class="ez-luxon-meta" id="playground-status" aria-live="polite" translate="no">Konfigurasi diperbarui.</p>
                        </div>
                    </div>
                </div>

                <div class="ez-luxon-playground-code">
                    <?php $this->renderCodeBlock('code-playground', <<<'CODE'
const dt = luxon.DateTime.fromISO('2026-12-25T14:30:00+07:00', {
  zone: 'Asia/Jakarta',
  locale: 'id-ID',
});

console.log(dt.toFormat('cccc, dd MMMM yyyy HH:mm'));
CODE); ?>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderApiSection(): void
    {
        ?>
        <section id="api" class="scroll-mt-28" aria-labelledby="heading-api">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-api', 'Menjelajahi API DateTime', 'Dokumentasi API', 'https://moment.github.io/luxon/api-docs/index.html'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap objek DateTime menyediakan method seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">startOf()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">plus()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">minus()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setZone()</code>,
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">toSQL()</code>.
                        Klik tombol operasi untuk menjalankannya pada tanggal contoh 25 Desember 2026 pukul 14.30 WIB.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-toolbar ez-luxon-toolbar-wrap">
                            <button type="button" class="ez-luxon-btn is-primary is-sm" data-api-op="startOf">startOf('day')</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="plus">plus</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="minus">minus</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="toUTC">setZone</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="toFormat">toFormat</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="toSQL">toSQL</button>
                            <button type="button" class="ez-luxon-btn is-sm" data-api-op="reset">Reset</button>
                        </div>

                        <p class="ez-luxon-meta" id="api-status" aria-live="polite" translate="no">Pilih operasi API untuk memulai.</p>

                        <div class="ez-luxon-output">
                            <p class="ez-luxon-output-label">Keluaran API</p>
                            <pre class="ez-luxon-json-output"><code id="api-output" translate="no">{"operation": null, "result": null}</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const { DateTime } = luxon;

const dt = DateTime.fromISO('2026-12-25T14:30:00', { zone: 'Asia/Jakarta' });
console.log(dt.startOf('day').toISO()); // 2026-12-25T00:00:00.000+07:00
console.log(dt.plus({ days: 7 }).toISODate()); // 2027-01-01
console.log(dt.setZone('UTC').toFormat('yyyy-MM-dd HH:mm ZZ'));
console.log(dt.toSQL()); // 2026-12-25T14:30:00.000+07:00
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCalendarSection(): void
    {
        ?>
        <section id="kalender" class="scroll-mt-28" aria-labelledby="heading-kalender">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 10', 'heading-kalender', 'Kalender Bulanan', 'Situs Resmi', 'https://moment.github.io/luxon/'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Contoh kalender interaktif yang dibangun dari
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">DateTime.fromObject()</code>
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">Info.weekdays()</code>.
                        Nama bulan dan hari mengikuti bahasa situs yang aktif.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-calendar-head">
                            <button type="button" id="kalender-prev" class="ez-luxon-btn is-sm" aria-label="Bulan sebelumnya">
                                <i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                            <p class="ez-luxon-calendar-title" id="kalender-title" aria-live="polite" translate="no">Desember 2026</p>
                            <button type="button" id="kalender-next" class="ez-luxon-btn is-sm" aria-label="Bulan berikutnya">
                                <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </div>

                        <div class="ez-luxon-calendar-grid" id="kalender-grid" translate="no"></div>

                        <p class="ez-luxon-meta" id="kalender-status" aria-live="polite" translate="no">Tanggal terpilih: 25 Desember 2026.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-kalender', <<<'CODE'
const { DateTime, Info } = luxon;

const locale = 'id-ID';
const monthStart = DateTime.fromObject({ year: 2026, month: 12, day: 1 }, {
  zone: 'Asia/Jakarta',
  locale,
});

console.log(monthStart.toLocaleString({ month: 'long', year: 'numeric' }));
console.log(Info.weekdays('short', { locale }));
console.log(monthStart.daysInMonth);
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
                <?php $this->renderCardHead('Fitur 11', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://moment.github.io/luxon/'); ?>

                <div class="ez-luxon-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna aksen demo Luxon dapat disesuaikan dengan variabel CSS kustom yang di-scope ke halaman ini.
                        Pilih palet untuk melihat perubahan, lalu uji mode terang dan gelap situs.
                    </p>

                    <div class="ez-luxon-demo-card">
                        <div class="ez-luxon-grid-2">
                            <div class="ez-luxon-field">
                                <label for="tema-palette" class="ez-luxon-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-luxon-input">
                                    <option value="indigo">Indigo</option>
                                    <option value="blue">Biru</option>
                                    <option value="emerald">Zamrud</option>
                                    <option value="rose">Mawar</option>
                                    <option value="amber">Amar</option>
                                </select>
                            </div>
                            <div class="ez-luxon-field">
                                <span class="ez-luxon-field-label">Mode situs</span>
                                <button type="button" id="tema-theme-toggle" class="ez-luxon-btn is-sm">
                                    <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-luxon-dynamic="themeToggle" translate="no">Ganti Tema</span>
                                </button>
                            </div>
                        </div>

                        <div class="ez-luxon-theme-preview">
                            <span class="ez-luxon-theme-badge">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i>
                                <span id="tema-preview-label" translate="no">Pratinjau palet</span>
                            </span>
                            <p class="ez-luxon-theme-preview-time" id="tema-preview-time" translate="no">-</p>
                            <p class="ez-luxon-readonly">Palet aktif: <span id="tema-palette-active" translate="no">Indigo</span></p>
                        </div>

                        <p class="ez-luxon-meta" id="tema-status" aria-live="polite" translate="no">Pengaturan tema siap digunakan.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
const { DateTime } = luxon;

const now = DateTime.now().setZone('Asia/Jakarta');
const pretty = now.toLocaleString({
  weekday: 'long',
  day: 'numeric',
  month: 'long',
  year: 'numeric',
});

console.log(pretty);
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Luxon</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Luxon membantu pengembang bekerja dengan tanggal dan waktu secara aman, akurat, dan modern.
                    </p>
                </header>

                <ul class="mt-6 space-y-4">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <i data-lucide="<?= self::e($benefit['icon']) ?>" class="mt-1 h-6 w-6 shrink-0 <?= self::e($benefit['color']) ?>" aria-hidden="true"></i>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                            </div>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Panduan</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Praktik Terbaik Luxon</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Luxon mudah dipasang, tetapi perhatikan urutan pemuatan vendor, zona waktu, dan locale
                        agar hasil tanggal selalu konsisten di semua perangkat.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Luxon berikut untuk memahami instalasi, API DateTime, Duration,
                        Interval, lokalisasi, zona waktu IANA, hingga kode sumber terbaru.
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
        <header class="ez-luxon-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition-colors hover:border-indigo-300 hover:bg-indigo-100 hover:text-indigo-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-luxon-code-wrap">
            <button type="button" class="ez-luxon-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-luxon-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private function renderZoneOptions(string $selected): void
    {
        $zones = [
            'Asia/Jakarta',
            'Asia/Makassar',
            'Asia/Jayapura',
            'Asia/Singapore',
            'Asia/Tokyo',
            'Europe/London',
            'Europe/Berlin',
            'America/New_York',
            'America/Los_Angeles',
            'UTC',
        ];
        foreach ($zones as $value) {
            $isSelected = $value === $selected ? ' selected' : '';
            echo '<option value="' . self::e($value) . '"' . $isSelected . '>' . self::e($value) . '</option>';
        }
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new LuxonPage())->render();
?>
