<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class IconsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#panduan-penggunaan', 'icon' => 'list-checks', 'label' => 'Panduan Penggunaan'],
        ['href' => '#icon-gallery', 'icon' => 'layout-grid', 'label' => 'Galeri Ikon'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'shapes',
            'title' => 'Ikon SVG Open Source',
            'text' => 'Lebih dari seribu ikon SVG konsisten yang dapat dipakai gratis untuk kebutuhan antarmuka proyek Anda.',
        ],
        [
            'icon' => 'feather',
            'title' => 'Ringan & Tanpa Dependensi',
            'text' => 'Setiap ikon dirender sebagai SVG inline melalui data-lucide sehingga ringan dan mudah diwarnai.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Kustomisasi Fleksibel',
            'text' => 'Atur ukuran, warna, dan ketebalan garis memakai kelas utilitas tanpa menulis CSS tambahan.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'palette',
            'color' => 'text-blue-500',
            'title' => 'Tampilan Konsisten',
            'text' => 'Gaya garis yang seragam menjaga seluruh ikon terlihat selaras di berbagai halaman aplikasi.',
        ],
        [
            'icon' => 'zap',
            'color' => 'text-emerald-500',
            'title' => 'Ringan & Cepat',
            'text' => 'Ikon SVG inline mengikuti warna teks dan ukuran font sehingga tidak membutuhkan aset gambar tambahan.',
        ],
        [
            'icon' => 'sliders',
            'color' => 'text-violet-500',
            'title' => 'Mudah Dikustomisasi',
            'text' => 'Cukup tambahkan kelas Tailwind CSS pada elemen ikon untuk mengubah ukuran, warna, dan animasi.',
        ],
        [
            'icon' => 'heart',
            'color' => 'text-rose-500',
            'title' => 'Gratis & Open Source',
            'text' => 'Dirilis dengan lisensi ISC sehingga bebas digunakan untuk proyek pribadi maupun komersial.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'refresh-cw',
            'title' => 'Panggil createIcons setelah render dinamis',
            'text' => 'Setiap kali daftar ikon diperbarui, panggil lucide.createIcons() agar elemen baru berubah menjadi SVG.',
        ],
        [
            'icon' => 'scaling',
            'title' => 'Batasi ukuran dan warna lewat kelas',
            'text' => 'Gunakan kelas utilitas seperti w-5 h-5 dan text-blue-600 pada elemen data-lucide tanpa menulis style baru.',
        ],
        [
            'icon' => 'clipboard-copy',
            'title' => 'Salin nama ikon langsung dari galeri',
            'text' => 'Klik kartu ikon untuk menyalin nama persisnya agar tidak salah ketik saat memakai atribut data-lucide.',
        ],
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor satu kali dengan defer',
            'text' => 'Muat lucide.min.js satu kali dengan defer lalu periksa window.lucide sebelum memanggil createIcons().',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Lucide — Situs Resmi',
            'url' => 'https://lucide.dev/',
            'domain' => 'lucide.dev',
            'description' => 'Halaman utama Lucide dengan galeri ikon, pencarian, dan informasi rilis terbaru.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Lucide — Galeri Ikon',
            'url' => 'https://lucide.dev/icons/',
            'domain' => 'lucide.dev/icons',
            'description' => 'Jelajahi seluruh koleksi ikon Lucide beserta nama dan kategori resminya.',
            'icon' => 'layout-grid',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Lucide — Panduan Penggunaan',
            'url' => 'https://lucide.dev/guide/',
            'domain' => 'lucide.dev/guide',
            'description' => 'Panduan pemasangan, pemakaian atribut data-lucide, dan konfigurasi framework populer.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Lucide — Repositori GitHub',
            'url' => 'https://github.com/lucide-icons/lucide',
            'domain' => 'github.com/lucide-icons/lucide',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek Lucide.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Lucide — Paket npm',
            'url' => 'https://www.npmjs.com/package/lucide',
            'domain' => 'npmjs.com/package/lucide',
            'description' => 'Informasi paket npm lucide beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'MDN — Clipboard API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Clipboard_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dokumentasi Clipboard API yang dipakai fitur salin nama ikon di halaman ini.',
            'icon' => 'clipboard',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    private const GUIDE_STEPS = [
        [
            'title' => 'Langkah 1: Pemanggilan Script',
            'text' => "Pastikan Anda telah memanggil script Lucide Icons di dalam tag <head> pada file HTML Anda.",
            'code_id' => 'guide-code-1',
            'code' => "<!-- Tailwind CSS CDN --><script src=\"https://cdn.tailwindcss.com\"></script>\n<!-- Lucide Icons --><script src=\"https://unpkg.com/lucide@latest\"></script>",
        ],
        [
            'title' => 'Langkah 2: Inisialisasi Ikon',
            'text' => "Setelah memanggil script, tambahkan kode JavaScript ini sebelum tag penutup </body> untuk merender semua ikon.",
            'code_id' => 'guide-code-2',
            'code' => "<script>\n lucide.createIcons();\n</script>",
        ],
        [
            'title' => 'Langkah 3: Penggunaan',
            'text' => 'Klik ikon di galeri untuk menyalin namanya, lalu gunakan tag <i> dengan atribut data-lucide. Anda bisa menambahkan kelas utilitas Tailwind CSS untuk kustomisasi.',
            'code_id' => 'guide-code-3',
            'code' => '<i data-lucide="home" class="w-6 h-6 text-blue-500"></i>',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-icons flex-1 bg-slate-50">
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
                            'root_class' => 'ez-icons',
                            'css_file' => '/css/ui-icons.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/icons.js', 'module' => true],
                            ],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-ic-code-wrap',
                            'code_class' => 'ez-ic-code',
                            'copy_class' => 'ez-ic-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderGallery();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>

                <div id="copy-notification" class="ez-ic-toast" role="status" aria-live="polite" translate="no">Nama ikon disalin!</div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-ic-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-ic-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-ic-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-ic-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Lucide Icons</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-4 py-1.5 text-xs font-medium text-sky-200">
                            <span class="flex h-2 w-2 rounded-full bg-sky-400"></span>
                            EazZy UI Library &bull; Lucide Icons
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-ic-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-500/20 text-sky-300 ring-1 ring-sky-400/30 sm:flex">
                                <i data-lucide="palette" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://lucide.dev/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-sky-200">Galeri Ikon Lucide</a>
                                    <span class="ez-ic-gradient-text">Siap Pakai &amp; Terkategori</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Kumpulan ikon yang siap digunakan untuk proyek Anda, sekarang dikategorikan. Telusuri
                                    kategori, cari berdasarkan nama, lalu klik ikon untuk menyalin namanya.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="shapes" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 1.367 Ikon SVG
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-grid" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 10 Kategori
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Klik Salin
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#icon-gallery" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/25 transition-colors hover:bg-sky-400">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i> Jelajahi Galeri
                            </a>
                            <a href="https://lucide.dev/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Dokumentasi Resmi
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-3 gap-3 sm:max-w-md lg:w-80">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">Ikon</dt>
                            <dd class="text-2xl font-bold text-white">1.367</dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">Kategori</dt>
                            <dd class="text-2xl font-bold text-white">10</dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">Klik Salin</dt>
                            <dd class="text-2xl font-bold text-white">1</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderNavigation(): void
    {
        ?>
        <nav class="ez-ic-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi ikon">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-ic-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-sky-100 bg-sky-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-sky-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-sky-700/80">
                    Gunakan kolom pencarian atau filter kategori untuk menemukan ikon, lalu klik kartu ikon untuk
                    menyalin namanya ke clipboard.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Lucide Icons?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Lucide adalah kumpulan ikon SVG open-source yang konsisten, ringan, dan mudah dikustomisasi.
                        Setiap ikon dirender melalui atribut data-lucide lalu dapat diwarnai atau diatur ukurannya
                        dengan kelas utilitas Tailwind CSS.
                    </p>
                    <p>
                        Kumpulan ikon yang siap digunakan untuk proyek Anda, sekarang dikategorikan. Halaman ini
                        menyediakan 1.367 ikon dalam 10 kategori yang bisa dicari dan disalin namanya sekali klik.
                    </p>
                    <p>
                        Pelajari lebih lanjut dan jelajahi dokumentasi lengkapnya di situs resmi
                        <a href="https://lucide.dev/" class="font-semibold text-sky-600 hover:underline" target="_blank" rel="noopener noreferrer">lucide.dev</a>.
                    </p>
                    <p>
                        Halaman ini memakai library Lucide yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/lucide/umd/lucide.min.js</code>
                        dan dimuat satu kali melalui tag HTML.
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

                <div class="ez-ic-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Lucide dapat diinstal melalui npm dan file vendornya sudah tersedia lokal di proyek ini.
                            Anda juga dapat menyertakan JavaScript Lucide langsung melalui tag HTML:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-ic-snippet"><code class="language-bash">npm install lucide</code></pre>
                            <pre class="ez-ic-snippet"><code class="language-javascript">import { createIcons, icons } from "lucide";</code></pre>
                        </div>
                        <pre class="ez-ic-snippet ez-ic-snippet-wide"><code class="language-html">&lt;script src="/assets/vendor/lucide/umd/lucide.min.js" defer&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah library dimuat, panggil
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">lucide.createIcons()</code>
                            agar setiap elemen dengan atribut data-lucide berubah menjadi ikon SVG.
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
                <header class="ez-ic-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Panduan Dasar</p>
                        <h2 id="heading-panduan-penggunaan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Panduan Penggunaan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Tetap gunakan alur lama: panggil script Lucide, inisialisasi ikon, lalu pakai atribut data-lucide di markup.
                        </p>
                    </div>
                    <a href="https://lucide.dev/guide/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-sky-600 transition-colors hover:text-sky-700">
                        Lihat Panduan Penggunaan <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-ic-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ikuti tiga langkah berikut untuk memanggil script Lucide, merender semua ikon, lalu memakainya di markup.
                    </p>
                    <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                        <?php foreach (self::GUIDE_STEPS as $index => $step): ?>
                            <li>
                                <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                                <p class="mt-1"><?= self::e($step['text']) ?></p>
                                <div class="ez-ic-code-wrap mt-3">
                                    <button type="button" class="ez-ic-copy-btn" data-copy-target="<?= self::e($step['code_id']) ?>" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-ic-code"><code id="<?= self::e($step['code_id']) ?>" class="language-html"><?= self::e($step['code']) ?></code></pre>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderGallery(): void
    {
        ?>
        <section id="icon-gallery" class="scroll-mt-28" aria-labelledby="heading-galeri">
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-ic-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Galeri</p>
                        <h2 id="heading-galeri" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Galeri Ikon</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Cari berdasarkan nama atau filter kategori. Klik ikon untuk menyalin nama komponennya.
                        </p>
                    </div>
                    <a href="https://lucide.dev/icons/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-sky-600 transition-colors hover:text-sky-700">
                        Semua Ikon <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div id="sticky-search-section" class="ez-ic-search-shell">
                    <div class="ez-ic-search-row">
                        <div class="ez-ic-search-field">
                            <label for="icon-search" class="sr-only">Cari ikon</label>
                            <i data-lucide="search" class="ez-ic-search-icon" aria-hidden="true"></i>
                            <input type="text" id="icon-search" name="icon_search" placeholder="Cari ikon (misal: 'home', 'wallet', 'facebook')" class="ez-ic-search-input" autocomplete="off" spellcheck="false">
                            <button type="button" id="icon-search-clear" class="ez-ic-search-clear" aria-label="Hapus pencarian" data-i18n-aria-label hidden>
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </div>
                        <p id="icon-count" class="ez-ic-count" translate="no" aria-live="polite">Menampilkan 1.367 dari 1.367 ikon</p>
                    </div>
                    <div id="icon-category-group" class="ez-ic-chip-row" role="group" aria-label="Filter kategori ikon" data-i18n-aria-label translate="no"></div>
                </div>
                <div id="sticky-placeholder" style="display: none;"></div>

                <div class="p-6 md:p-8">
                    <div id="icon-grid" class="ez-ic-gallery" translate="no"></div>
                    <p class="mt-8 text-center text-sm leading-relaxed text-slate-600 md:text-base">
                        Dapatkan lebih banyak ikon dan dokumentasi lengkap di situs resmi
                        <a href="https://lucide.dev/" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-600 hover:underline">Lucide</a>.
                    </p>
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
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Lucide Icons</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Lucide membantu Anda menghadirkan ikon yang konsisten, ringan, dan mudah disesuaikan di seluruh antarmuka aplikasi.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Praktik Terbaik</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Lucide Icons</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Lucide mudah dipakai, tetapi perhatikan pemuatan vendor, render ulang ikon dinamis, dan penamaan ikon agar hasilnya konsisten.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-white shadow-md shadow-sky-600/20">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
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
                        Pelajari sumber resmi Lucide berikut untuk memahami galeri ikon, panduan pemakaian,
                        paket npm, dan pembaruan terbaru.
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

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new IconsPage())->render();
