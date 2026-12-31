<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class NProgressPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#panduan-penggunaan', 'icon' => 'list-checks', 'label' => 'Panduan Penggunaan'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#contoh-penerapan', 'icon' => 'play-circle', 'label' => 'Contoh Interaktif'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'feather',
            'title' => 'Ringan & Tanpa Dependensi',
            'text' => 'Hanya membutuhkan satu file JavaScript dan CSS kecil tanpa dependensi tambahan.',
        ],
        [
            'icon' => 'activity',
            'title' => 'Umpan Balik Real-time',
            'text' => 'Progress bar dan spinner bergerak otomatis selama proses berlangsung.',
        ],
        [
            'icon' => 'code-2',
            'title' => 'API Sederhana',
            'text' => 'Kendalikan progress lewat start(), inc(), set(), dan done() dalam beberapa baris kode.',
        ],
    ];

    private const GUIDE_STEPS = [
        [
            'title' => '1. Sisipkan CSS di dalam <head>',
            'code_id' => 'nprogress-code-1',
            'lang' => 'html',
            'code' => '<link rel="stylesheet" href="https://unpkg.com/nprogress@0.2.0/nprogress.css"/>',
        ],
        [
            'title' => '2. Sisipkan JS sebelum </body>',
            'code_id' => 'nprogress-code-2',
            'lang' => 'html',
            'code' => '<script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>',
            'note' => 'Di proyek ini, CSS NProgress sudah tertanam di config/asset-config.php dan file vendor tersedia di assets/vendor/nprogress/nprogress.js.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'user-check',
            'color' => 'text-yellow-500',
            'title' => 'Meningkatkan Pengalaman Pengguna (UX)',
            'text' => 'Memberikan feedback instan bahwa aplikasi sedang bekerja, mengurangi ketidakpastian pengguna.',
        ],
        [
            'icon' => 'award',
            'color' => 'text-purple-500',
            'title' => 'Estetika Modern & Profesional',
            'text' => 'Memberikan tampilan profesional seperti yang ditemukan di situs-situs besar (YouTube, Medium, dll).',
        ],
        [
            'icon' => 'feather',
            'color' => 'text-green-500',
            'title' => 'Sangat Ringan',
            'text' => 'Ukuran file yang kecil memastikan library ini tidak memperlambat aplikasi Anda.',
        ],
        [
            'icon' => 'code',
            'color' => 'text-blue-500',
            'title' => 'Mudah Diimplementasikan',
            'text' => 'Hanya memerlukan beberapa baris kode untuk memulai dan menghentikan progress bar.',
        ],
    ];

    private const LIVE_SNIPPET = "NProgress.configure({\n  minimum: 0.08,\n  speed: 200,\n  trickleSpeed: 800,\n  showSpinner: true\n});\nNProgress.start();\nNProgress.done();";

    private const DOC_LINKS = [
        [
            'title' => 'NProgress — Situs Resmi',
            'url' => 'https://ricostacruz.com/nprogress/',
            'domain' => 'ricostacruz.com/nprogress',
            'description' => 'Situs resmi NProgress dengan dokumentasi API, opsi konfigurasi, dan contoh pemakaian.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'NProgress — Repositori GitHub',
            'url' => 'https://github.com/rstacruz/nprogress',
            'domain' => 'github.com/rstacruz/nprogress',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek NProgress.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'NProgress — Paket npm',
            'url' => 'https://www.npmjs.com/package/nprogress',
            'domain' => 'npmjs.com/package/nprogress',
            'description' => 'Informasi paket npm nprogress beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'NProgress — CDN unpkg',
            'url' => 'https://unpkg.com/browse/nprogress@0.2.0/',
            'domain' => 'unpkg.com/browse/nprogress@0.2.0',
            'description' => 'Berkas NProgress versi 0.2.0 yang dapat dimuat langsung dari CDN unpkg.',
            'icon' => 'cloud',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'NProgress — CDNjs',
            'url' => 'https://cdnjs.com/libraries/nprogress',
            'domain' => 'cdnjs.com/libraries/nprogress',
            'description' => 'Salinan CDN NProgress untuk memuat stylesheet dan script dari internet.',
            'icon' => 'server',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'MDN — Mengurangi Gerakan Animasi',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion',
            'domain' => 'developer.mozilla.org',
            'description' => 'Panduan menghormati preferensi pengguna yang memilih mengurangi gerakan animasi.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-nprogress flex-1 bg-slate-50">
            <div id="main-content-container" class="container relative mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
                <?php $this->renderHero(); ?>

                <div class="mt-8 grid grid-cols-1 gap-8 lg:mt-10 lg:grid-cols-12">
                    <aside class="lg:col-span-3">
                        <?php $this->renderNavigation(); ?>
                    </aside>

                    <div class="min-w-0 space-y-8 lg:col-span-9">
                        <?php
                        $this->renderIntroduction();
                        HeadAssetsGuide::render([
                            'root_class' => 'ez-nprogress',
                            'css_file' => '/css/ui-nprogress.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/nprogress.js', 'module' => true],
                            ],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-np-code-wrap',
                            'code_class' => 'ez-np-code',
                            'copy_class' => 'ez-np-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBenefits();
                        $this->renderExample();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>

                <div id="nprogress-copy-notification" class="ez-np-toast" role="status" aria-live="polite" translate="no">Kode disalin ke clipboard.</div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-np-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-np-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-np-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-np-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">NProgress</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; NProgress
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-np-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="refresh-ccw" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://github.com/rstacruz/nprogress" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">NProgress</a>
                                    <span class="ez-np-gradient-text">Panduan lengkap untuk progress bar yang realistis dan menarik.</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Tambahkan progress bar tipis di bagian atas halaman untuk memberi tahu pengguna bahwa
                                    proses sedang berjalan, baik saat halaman dimuat maupun saat memanggil data di latar belakang.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-checks" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 2 Langkah Pemasangan
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 4 Manfaat
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#pengantar" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Mulai Belajar
                            </a>
                            <a href="#dokumentasi" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Dokumentasi Resmi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderNavigation(): void
    {
        ?>
        <nav class="ez-np-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi NProgress">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-np-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Atur kecepatan, trickle, spinner, dan titik awal, lalu coba progress bar langsung di area demo.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu NProgress?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-blue-600"><a href="https://github.com/rstacruz/nprogress" target="_blank" rel="noopener noreferrer" class="hover:underline">NProgress</a></strong>
                        adalah library JavaScript yang sangat ringan untuk membuat progress bar di bagian atas halaman Anda. Tujuannya adalah untuk memberikan umpan balik visual yang cepat kepada pengguna saat halaman sedang dimuat atau saat ada proses latar belakang (seperti panggilan AJAX). Ini menciptakan ilusi bahwa sesuatu sedang terjadi, membuat waktu tunggu terasa lebih singkat dan aplikasi terasa lebih responsif.
                    </p>
                    <p>
                        Pustaka ini tidak memiliki dependensi dan hanya membutuhkan satu file JavaScript serta CSS kecil,
                        sehingga cocok dipakai di halaman mana pun tanpa menambah beban berarti.
                    </p>
                    <p>
                        Di proyek ini, file vendor tersedia di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/nprogress/nprogress.js</code>
                        dan dimuat otomatis oleh
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">config/asset-config.php</code>
                        bersama CSS NProgress.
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

                <div class="ez-np-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via CDN</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            NProgress dapat dimuat langsung dari CDN atau memakai file vendor proyek:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-np-snippet"><code class="language-html">&lt;link rel="stylesheet" href="https://unpkg.com/nprogress@0.2.0/nprogress.css"/&gt;</code></pre>
                            <pre class="ez-np-snippet"><code class="language-html">&lt;script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"&gt;&lt;/script&gt;</code></pre>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah stylesheet dan script dimuat, panggil
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">NProgress.start()</code>
                            saat proses dimulai dan
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">NProgress.done()</code>
                            saat selesai.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderLegacyGuide(): void
    {
        ?>
        <section id="panduan-penggunaan" class="scroll-mt-28" aria-labelledby="heading-panduan-penggunaan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-np-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan Dasar</p>
                        <h2 id="heading-panduan-penggunaan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Panduan Pemasangan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Cara tercepat adalah menggunakan CDN. Sisipkan kode berikut di template utama Anda.
                        </p>
                    </div>
                    <a href="https://github.com/rstacruz/nprogress#install" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700">
                        Lihat Panduan Penggunaan <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-np-preview">
                    <ol class="space-y-6 text-sm text-slate-600 md:text-base">
                        <?php foreach (self::GUIDE_STEPS as $step): ?>
                            <li>
                                <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                                <div class="ez-np-code-wrap mt-3">
                                    <button type="button" class="ez-np-copy-btn" data-copy-target="<?= self::e($step['code_id']) ?>" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-np-code"><code id="<?= self::e($step['code_id']) ?>" class="language-<?= self::e($step['lang']) ?>"><?= self::e($step['code']) ?></code></pre>
                                </div>
                                <?php if (!empty($step['note'])): ?>
                                    <p class="mt-2 text-sm text-slate-500"><?= self::e($step['note']) ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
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
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat NProgress</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        NProgress membantu pengguna memahami bahwa aplikasi sedang bekerja tanpa mengganggu alur halaman.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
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

    private function renderExample(): void
    {
        ?>
        <section id="contoh-penerapan" class="scroll-mt-28" aria-labelledby="heading-contoh-penerapan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-np-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Contoh</p>
                        <h2 id="heading-contoh-penerapan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Contoh Interaktif</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Uji progress bar dengan berbagai pengaturan, lalu salin kode konfigurasi yang dihasilkan.
                        </p>
                    </div>
                    <a href="https://ricostacruz.com/nprogress/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700">
                        Situs Resmi <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-np-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Klik tombol di bawah untuk melihat NProgress beraksi.
                    </p>

                    <div class="ez-np-demo-card">
                        <div class="ez-np-demo-layout">
                            <div class="ez-np-demo-stage-panel">
                                <p class="ez-np-group-title">Area Demo</p>
                                <div id="nprogress-demo-stage" class="ez-np-demo-stage">
                                    <div class="ez-np-stage-chrome" aria-hidden="true">
                                        <span class="ez-np-stage-dot ez-np-stage-dot--red"></span>
                                        <span class="ez-np-stage-dot ez-np-stage-dot--amber"></span>
                                        <span class="ez-np-stage-dot ez-np-stage-dot--green"></span>
                                        <span class="ez-np-stage-url">ui.eaz-zy.site/nprogress</span>
                                    </div>
                                    <div class="ez-np-stage-body">
                                        <p class="ez-np-stage-label">Simulasi Pemuatan Halaman</p>
                                        <p id="nprogress-value" class="ez-np-stage-value" translate="no">0%</p>
                                        <p class="ez-np-stage-hint">Klik Mulai (Start) untuk menjalankan progress bar.</p>
                                    </div>
                                </div>
                                <p id="nprogress-status" class="ez-np-status" role="status" aria-live="polite" translate="no">Demo siap: klik Mulai (Start) untuk menjalankan progress bar.</p>
                                <div class="ez-np-button-grid">
                                    <button type="button" id="startButton" class="ez-np-play-btn ez-np-play-btn--start">
                                        <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i>
                                        Mulai (Start)
                                    </button>
                                    <button type="button" id="doneButton" class="ez-np-play-btn ez-np-play-btn--done">
                                        <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                                        Selesai (Done)
                                    </button>
                                    <button type="button" id="nprogress-inc-btn" class="ez-np-play-btn ez-np-play-btn--inc">
                                        <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                                        Tambah (Inc)
                                    </button>
                                    <button type="button" id="nprogress-reset-btn" class="ez-np-play-btn ez-np-play-btn--reset">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        Atur Ulang
                                    </button>
                                </div>
                            </div>

                            <div class="ez-np-demo-control-panel">
                                <p class="ez-np-group-title">Pengaturan Progress Bar</p>
                                <div class="ez-np-control-grid">
                                    <div class="ez-np-field">
                                        <label for="nprogress-speed" class="ez-np-field-label">Kecepatan Animasi</label>
                                        <select id="nprogress-speed" class="ez-np-select">
                                            <option value="200" selected>Cepat (200 md)</option>
                                            <option value="400">Normal (400 md)</option>
                                            <option value="800">Lambat (800 md)</option>
                                        </select>
                                    </div>
                                    <div class="ez-np-field">
                                        <label for="nprogress-trickle" class="ez-np-field-label">Interval Trickle</label>
                                        <select id="nprogress-trickle" class="ez-np-select">
                                            <option value="400">Cepat (400 md)</option>
                                            <option value="800" selected>Normal (800 md)</option>
                                            <option value="1600">Lambat (1,6 dtk)</option>
                                        </select>
                                    </div>
                                    <div class="ez-np-field">
                                        <label for="nprogress-spinner" class="ez-np-field-label">Spinner</label>
                                        <select id="nprogress-spinner" class="ez-np-select">
                                            <option value="show" selected>Tampilkan</option>
                                            <option value="hide">Sembunyikan</option>
                                        </select>
                                    </div>
                                    <div class="ez-np-field">
                                        <label for="nprogress-minimum" class="ez-np-field-label">Titik Awal</label>
                                        <select id="nprogress-minimum" class="ez-np-select">
                                            <option value="0.08" selected>8% (default)</option>
                                            <option value="0.15">15%</option>
                                            <option value="0.3">30%</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="ez-np-output">
                                    <p class="ez-np-group-title">Kode konfigurasi</p>
                                    <div class="ez-np-code-wrap">
                                        <button type="button" class="ez-np-copy-btn" data-copy-target="nprogress-live-code" aria-label="Salin kode">
                                            <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                        </button>
                                        <pre class="ez-np-code"><code id="nprogress-live-code" translate="no"><?= self::e(self::LIVE_SNIPPET) ?></code></pre>
                                    </div>
                                    <p class="ez-np-meta" id="nprogress-config-summary" translate="no">Konfigurasi: minimum 8%, speed 200 md, trickle 800 md, spinner tampil.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                        Pelajari sumber resmi NProgress berikut untuk memahami API, opsi konfigurasi, paket npm,
                        dan aksesibilitas gerakan.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-blue-200 hover:bg-white">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white shadow-md <?= self::e($doc['icon_bg']) ?>">
                                    <i data-lucide="<?= self::e($doc['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900 <?= self::e($doc['accent']) ?>"><?= self::e($doc['title']) ?></span>
                                    <span class="mt-0.5 block truncate text-xs font-medium text-slate-500"><?= self::e($doc['domain']) ?></span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600"><?= self::e($doc['description']) ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new NProgressPage())->render();
