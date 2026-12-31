<?php
/**
 * page/content/basic-page/tailwind-css.php
 *
 * Halaman dokumentasi Tailwind CSS yang berfokus pada setup dan performa ringan.
 * Menggunakan: Tailwind CSS, Lucide Icons.
 */
require_once __DIR__ . '/partials/HeadAssetsGuide.php';

final class TailwindCssPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#panduan-lengkap', 'icon' => 'list-checks', 'label' => 'Setup Tailwind'],
        ['href' => '#setup-performa', 'icon' => 'gauge', 'label' => 'Setup Performa'],
        ['href' => '#optimasi', 'icon' => 'rocket', 'label' => 'Optimasi'],
        ['href' => '#contoh', 'icon' => 'layout-template', 'label' => 'Contoh Penerapan'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'wind',
            'title' => 'Pendekatan Utility-First',
            'text' => 'Gaya dibangun langsung di markup dengan kelas utilitas kecil, tanpa meninggalkan HTML.',
        ],
        [
            'icon' => 'gauge',
            'title' => 'CSS Sesuai Pemakaian',
            'text' => 'Hanya utilitas yang terdeteksi di sumber yang dikompilasi ke CSS akhir.',
        ],
        [
            'icon' => 'zap',
            'title' => 'Build Cepat & Ringan',
            'text' => 'Pemindaian sempit dan build statis menjaga waktu kompilasi serta ukuran file tetap kecil.',
        ],
    ];

    private const INSTALL_STEPS = [
        [
            'title' => 'Instalasi via npm:',
            'text' => 'Buka terminal di direktori root proyek lalu pasang Tailwind CSS beserta CLI resminya:',
            'code' => 'npm install -D tailwindcss @tailwindcss/cli',
            'lang' => 'bash',
        ],
        [
            'title' => 'Buat File CSS Input:',
            'text' => 'Buat file CSS input di proyek Anda, lalu tambahkan impor Tailwind dan direktif sumber yang dipindai:',
            'code' => '@import "tailwindcss";',
            'lang' => 'css',
        ],
        [
            'title' => 'Batasi Pemindaian Konten:',
            'text' => 'Gunakan direktif @source hanya untuk folder halaman dan komponen yang benar-benar memakai kelas Tailwind agar build cepat dan CSS tetap kecil:',
            'code' => '@source "../pages/content/basic-page/tailwind-css.php";
@source "../js/basic-js/tailwind-css.js";
@source "../pages/content/basic-page/partials/HeadAssetsGuide.php";',
            'lang' => 'css',
        ],
        [
            'title' => 'Build Produksi dengan Minify:',
            'text' => 'Jalankan CLI untuk menghasilkan file CSS akhir. Gunakan flag --minify saat produksi dan mode watch saat pengembangan:',
            'code' => 'npx @tailwindcss/cli -i ./css-tailwind-css/input.css -o ./css/ui-tailwind.css --minify
npx @tailwindcss/cli -i ./css-tailwind-css/input.css -o ./css/ui-tailwind.css --watch',
            'lang' => 'bash',
        ],
        [
            'title' => 'Panggil CSS Output di <head>:',
            'text' => 'Sertakan file CSS hasil build di bagian head dokumen dan tambahkan query versi agar cache diperbarui saat file berubah:',
            'code' => '<link rel="stylesheet" href="/css/ui-tailwind.css?v=20261230-1">',
            'lang' => 'html',
        ],
        [
            'title' => 'Hindari Play CDN di Produksi:',
            'text' => 'Skrip Play CDN memproses kelas langsung di browser sehingga tidak disarankan untuk produksi. Gunakan hanya untuk prototipe cepat, lalu ganti dengan build statis sebelum rilis.',
            'code' => '<script src="https://cdn.tailwindcss.com"></script>',
            'lang' => 'html',
        ],
    ];

    private const OPTIMIZATIONS = [
        [
            'icon' => 'scan-search',
            'title' => 'Pemindaian Sumber Sempit',
            'text' => 'Arahkan @source hanya ke folder halaman dan komponen yang memakai kelas Tailwind agar build cepat dan CSS tetap kecil.',
        ],
        [
            'icon' => 'file-minus',
            'title' => 'Build Statis + Minify',
            'text' => 'Gunakan CLI dengan flag --minify untuk produksi dan hindari Play CDN karena memproses kelas di browser.',
        ],
        [
            'icon' => 'shield-alert',
            'title' => 'Hindari Safelist & Glob Luas',
            'text' => 'Safelist berlebihan atau glob seluruh proyek memaksa Tailwind menghasilkan utilitas yang tidak pernah tampil.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Layer & CSS Halaman',
            'text' => 'Pisahkan utilitas Tailwind dari CSS khusus halaman yang di-scope ke .ez-tailwind dan muat file halaman setelah style.css.',
        ],
        [
            'icon' => 'refresh-cw',
            'title' => 'Cache & Versioning',
            'text' => 'Tambahkan query versi berbasis waktu file pada URL CSS agar browser memperbarui cache hanya saat hasil build berubah.',
        ],
        [
            'icon' => 'binary',
            'title' => 'JIT Utilitas Terpakai',
            'text' => 'Tailwind memindai kelas secara just-in-time sehingga CSS akhir hanya memuat utilitas yang benar-benar ada di markup.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'sparkles',
            'color' => 'text-yellow-500',
            'title' => 'Desain Kustom Tanpa Batas',
            'text' => 'Memberikan fleksibilitas penuh untuk membuat desain unik tanpa terikat pada komponen bawaan.',
        ],
        [
            'icon' => 'package',
            'color' => 'text-green-500',
            'title' => 'Ukuran File CSS Kecil',
            'text' => 'Hanya menyertakan CSS yang benar-benar Anda gunakan, menghasilkan ukuran file yang sangat kecil dan performa cepat.',
        ],
        [
            'icon' => 'code',
            'color' => 'text-blue-500',
            'title' => 'Pengembangan Lebih Cepat',
            'text' => 'Tidak perlu beralih antara file HTML dan CSS, memungkinkan alur kerja yang lebih cepat dan fokus.',
        ],
        [
            'icon' => 'repeat',
            'color' => 'text-purple-500',
            'title' => 'Konsistensi Desain',
            'text' => 'Meskipun utility-first, sistem desain berbasis token membantu menjaga konsistensi di seluruh proyek.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Tailwind CSS — Situs Resmi',
            'url' => 'https://tailwindcss.com/',
            'domain' => 'tailwindcss.com',
            'description' => 'Situs resmi Tailwind CSS: fitur, komponen, template, dan informasi rilis.',
            'icon' => 'globe',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Tailwind CSS — Dokumentasi',
            'url' => 'https://tailwindcss.com/docs',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Dokumentasi resmi untuk semua kelas utilitas, tema, dan panduan framework.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Tailwind CSS — Panduan Instalasi',
            'url' => 'https://tailwindcss.com/docs/installation',
            'domain' => 'tailwindcss.com/docs/installation',
            'description' => 'Panduan pemasangan Tailwind CSS dengan CLI, Vite, PostCSS, atau framework lain.',
            'icon' => 'download',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tailwind CSS — Deteksi Kelas',
            'url' => 'https://tailwindcss.com/docs/detecting-classes-in-source-files',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Cara Tailwind mendeteksi kelas dan mengatur direktif @source agar pemindaian tetap sempit.',
            'icon' => 'scan-search',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'Tailwind CSS — Optimasi Produksi',
            'url' => 'https://tailwindcss.com/docs/optimizing-for-production',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Praktik build produksi: minify, optimasi ukuran CSS, dan menghindari Play CDN.',
            'icon' => 'rocket',
            'icon_bg' => 'bg-rose-600',
            'accent' => 'group-hover:text-rose-600',
        ],
        [
            'title' => 'Tailwind CSS — Repositori GitHub',
            'url' => 'https://github.com/tailwindlabs/tailwindcss',
            'domain' => 'github.com/tailwindlabs/tailwindcss',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek Tailwind CSS.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-tailwind flex-1 bg-slate-50">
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
                            'root_class' => 'ez-tailwind',
                            'css_file' => '/css/ui-tailwind.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/tailwind-css.js', 'module' => true],
                            ],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-tw-code-wrap',
                            'code_class' => 'ez-tw-code',
                            'copy_class' => 'ez-tw-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderSetupGuide();
                        $this->renderPerformanceSetup();
                        $this->renderOptimizations();
                        $this->renderExample();
                        $this->renderBenefits();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-tw-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tw-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tw-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tw-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tailwind CSS</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-4 py-1.5 text-xs font-medium text-sky-200">
                            <span class="flex h-2 w-2 rounded-full bg-sky-400"></span>
                            EazZy UI Library &bull; Tailwind CSS
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-tw-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-500/20 text-sky-300 ring-1 ring-sky-400/30 sm:flex">
                                <i data-lucide="wind" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://tailwindcss.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-sky-200">Tailwind CSS</a>
                                    <span class="ez-tw-gradient-text">Framework CSS Utility-First</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Framework CSS Utility-First untuk Pengembangan Cepat. Pelajari setup ringan, pemindaian
                                    sumber, build statis, minify, hingga cache aset agar CSS hanya memuat utilitas yang dipakai.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 8 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="gauge" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 1 Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-400">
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
        <nav class="ez-tw-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Tailwind CSS">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tw-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-sky-100 bg-sky-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-sky-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-sky-700/80">
                    Setup ringan dimulai dari pemindaian sumber yang sempit, build statis dengan minify, dan URL aset
                    berversi. Ubah opsi di bagian Setup Performa untuk melihat kode siap salin.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tailwind CSS?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Tailwind CSS adalah framework CSS utility-first yang memungkinkan Anda membangun desain kustom dengan cepat tanpa meninggalkan HTML Anda. Alih-alih menggunakan kelas-kelas yang sudah jadi untuk komponen (seperti `btn` atau `card`), Tailwind menyediakan kelas-kelas utility tingkat rendah seperti `flex`, `pt-4`, `text-center`, dan `rotate-90` yang dapat Anda gabungkan langsung di markup Anda untuk membuat gaya yang unik.
                    </p>
                    <p>
                        Pendekatan ini menghasilkan CSS yang sangat kecil dan dioptimalkan, karena Anda hanya menggunakan utilitas yang benar-benar Anda butuhkan. Ini sangat cocok untuk proyek yang membutuhkan desain yang sangat spesifik dan fleksibilitas tinggi.
                    </p>
                    <p>
                        Pelajari lebih lanjut tentang Tailwind CSS dan jelajahi dokumentasinya di situs resmi mereka:
                        <a href="https://tailwindcss.com/" class="font-semibold text-sky-600 hover:underline" target="_blank" rel="noopener noreferrer">tailwindcss.com</a>.
                    </p>
                    <p>
                        Halaman ini memakai CSS Tailwind yang di-scope ke root halaman dan dimuat hanya saat halaman ini
                        dibuka melalui konfigurasi aset situs.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-white shadow-md shadow-sky-600/20">
                                <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($feature['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($feature['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-tw-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Tailwind CSS dapat diinstal melalui npm dengan CLI resmi. Pasang sebagai dependensi
                            pengembangan, lalu tambahkan impor pada file CSS input:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-tw-snippet"><code class="language-bash">npm install -D tailwindcss @tailwindcss/cli</code></pre>
                            <pre class="ez-tw-snippet"><code class="language-css">@import "tailwindcss";</code></pre>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah build, kelas utilitas dapat langsung dipakai di markup tanpa menulis CSS komponen baru.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderSetupGuide(): void
    {
        ?>
        <article id="panduan-lengkap" class="scroll-mt-28 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <?php $this->renderCardHead('Panduan', 'heading-panduan-lengkap', 'Panduan Pemasangan Tailwind CSS', 'Situs Resmi', 'https://tailwindcss.com/'); ?>

            <div class="ez-tw-preview">
                <p class="mb-5 text-sm leading-relaxed text-slate-600">
                    Berikut langkah-langkah dasar memasang dan mengonfigurasi Tailwind CSS agar build tetap ringan:
                </p>
                <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                    <?php foreach (self::INSTALL_STEPS as $step): ?>
                        <li>
                            <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                            <p class="mt-1"><?= self::e($step['text']) ?></p>
                            <pre class="ez-tw-snippet mt-2"><code class="language-<?= self::e($step['lang']) ?>"><?= self::e($step['code']) ?></code></pre>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </article>
        <?php
    }

    private function renderPerformanceSetup(): void
    {
        ?>
        <section id="setup-performa" class="scroll-mt-28" aria-labelledby="heading-setup-performa">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Interaktif', 'heading-setup-performa', 'Setup Performa Interaktif', 'Dokumentasi Optimasi', 'https://tailwindcss.com/docs/optimizing-for-production'); ?>

                <div class="ez-tw-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih cakupan sumber, mode build, dan opsi produksi. Kode setup serta status di bawah
                        diperbarui otomatis; state tetap tersimpan saat Anda mengganti bahasa atau tema situs.
                    </p>

                    <div class="ez-tw-demo-card">
                        <div class="ez-tw-builder-layout">
                            <div class="ez-tw-builder-controls">
                                <div class="ez-tw-field">
                                    <label for="setup-cakupan" class="ez-tw-field-label">Cakupan sumber</label>
                                    <select id="setup-cakupan" class="ez-tw-input">
                                        <option value="page" selected>Halaman ini saja</option>
                                        <option value="components">Halaman + komponen</option>
                                        <option value="project">Seluruh proyek</option>
                                    </select>
                                </div>
                                <div class="ez-tw-field">
                                    <label for="setup-mode" class="ez-tw-field-label">Mode build</label>
                                    <select id="setup-mode" class="ez-tw-input">
                                        <option value="static" selected>Build statis (disarankan)</option>
                                        <option value="cdn">Play CDN (prototipe)</option>
                                    </select>
                                </div>
                                <div class="ez-tw-field">
                                    <span class="ez-tw-field-label">Opsi produksi</span>
                                    <div class="ez-tw-check-grid">
                                        <label class="ez-tw-check" for="setup-minify">
                                            <input type="checkbox" id="setup-minify" checked>
                                            <span>Minify CSS produksi</span>
                                        </label>
                                        <label class="ez-tw-check" for="setup-versioning">
                                            <input type="checkbox" id="setup-versioning" checked>
                                            <span>Cache-busting ?v=mtime</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="ez-tw-builder-output">
                                <p class="ez-tw-group-title">Hasil setup</p>
                                <div class="ez-tw-code-wrap">
                                    <button type="button" class="ez-tw-copy-btn" data-copy-target="setup-code" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-tw-code"><code id="setup-code" translate="no">@import "tailwindcss";

@source "../pages/content/basic-page/tailwind-css.php";
@source "../js/basic-js/tailwind-css.js";

npx @tailwindcss/cli -i css-tailwind-css/input.css -o css/ui-tailwind.css --minify

&lt;link rel="stylesheet" href="/css/ui-tailwind.css?v=&lt;mtime&gt;"&gt;</code></pre>
                                </div>
                                <p class="ez-tw-meta" id="setup-status" aria-live="polite" translate="no">Setup siap: build statis, minify aktif, cache-busting aktif.</p>
                                <p class="ez-tw-meta" id="setup-hint" translate="no">Pemindaian sempit hanya menghasilkan utilitas yang benar-benar dipakai.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderOptimizations(): void
    {
        ?>
        <section id="optimasi" class="scroll-mt-28" aria-labelledby="heading-optimasi">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Optimasi</p>
                    <h2 id="heading-optimasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Optimasi Ringan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Terapkan kebiasaan berikut agar Tailwind CSS tetap ringan saat build maupun di browser:
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::OPTIMIZATIONS as $item): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-white shadow-md shadow-sky-600/20">
                                <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($item['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($item['text']) ?></p>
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
        <section id="contoh" class="scroll-mt-28" aria-labelledby="heading-contoh">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Contoh', 'heading-contoh', 'Contoh Penerapan', 'Situs Resmi', 'https://tailwindcss.com/'); ?>

                <div class="ez-tw-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Berikut contoh kartu sederhana yang seluruh gayanya dibangun dengan kelas utilitas Tailwind CSS.
                        Hanya satu contoh kartu agar fokus halaman tetap pada setup performa.
                    </p>

                    <div class="ez-tw-example-stage">
                        <article class="w-full max-w-sm overflow-hidden rounded-xl bg-white p-6 shadow-lg">
                            <h3 class="mb-2 text-xl font-bold text-slate-900">Judul Kartu</h3>
                            <p class="mb-4 text-base text-slate-700">
                                Ini adalah contoh teks deskripsi untuk kartu Anda. Anda bisa menggantinya dengan konten yang lebih relevan dan menarik.
                            </p>
                            <button type="button" class="rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors duration-300 hover:bg-blue-700">
                                Baca Selengkapnya
                            </button>
                        </article>
                    </div>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Tailwind CSS</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tailwind CSS membantu Anda membuat antarmuka konsisten dan ringan tanpa meninggalkan alur kerja HTML.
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

    private function renderOfficialDocs(): void
    {
        ?>
        <section id="dokumentasi" class="scroll-mt-28" aria-labelledby="heading-dokumentasi">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Tailwind CSS berikut untuk memahami instalasi, pemindaian kelas,
                        optimasi produksi, dan pembaruan terbaru.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-sky-200 hover:bg-white">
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

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $linkLabel, string $linkUrl): void
    {
        ?>
        <header class="ez-tw-card-head">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($linkUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-sky-600 transition-colors hover:text-sky-700">
                <?= self::e($linkLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TailwindCssPage())->render();
