<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class SplidePage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'gallery-horizontal', 'label' => 'Dasar'],
        ['href' => '#autoplay', 'icon' => 'play-circle', 'label' => 'Autoplay'],
        ['href' => '#perpage', 'icon' => 'layout-grid', 'label' => 'Per Page'],
        ['href' => '#thumbnail', 'icon' => 'images', 'label' => 'Thumbnail'],
        ['href' => '#vertikal', 'icon' => 'move-vertical', 'label' => 'Vertikal'],
        ['href' => '#fade', 'icon' => 'layers', 'label' => 'Fade'],
        ['href' => '#drag', 'icon' => 'move-horizontal', 'label' => 'Drag & Keyboard'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#konfigurasi', 'icon' => 'sliders-horizontal', 'label' => 'Konfigurasi'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema'],
        ['href' => '#ekstensi', 'icon' => 'puzzle', 'label' => 'Ekstensi'],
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
            'icon' => 'gallery-horizontal',
            'title' => 'Slider Responsif',
            'text' => 'Atur jumlah slide per halaman dan breakpoint agar tampilan tetap rapi di desktop maupun ponsel.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Aksesibel',
            'text' => 'Dilengkapi navigasi keyboard, ARIA, dan dukungan pembaca layar sejak bawaan.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'zap',
            'color' => 'text-yellow-500',
            'title' => 'Sangat Ringan dan Cepat',
            'text' => 'Ukuran file yang kecil dan performa yang dioptimalkan untuk pengalaman pengguna yang lancar.',
        ],
        [
            'icon' => 'unlink',
            'color' => 'text-red-500',
            'title' => 'Tanpa Ketergantungan (No Dependency)',
            'text' => 'Dibangun dengan Vanilla JavaScript, tidak memerlukan jQuery, sehingga menjaga proyek tetap ramping.',
        ],
        [
            'icon' => 'accessibility',
            'color' => 'text-blue-500',
            'title' => 'Aksesibilitas Tinggi',
            'text' => 'Dirancang dengan standar WAI-ARIA untuk memastikan dapat digunakan oleh semua orang.',
        ],
        [
            'icon' => 'settings-2',
            'color' => 'text-purple-500',
            'title' => 'Kaya Fitur dan Fleksibel',
            'text' => 'Mendukung slider vertikal, thumbnail, lazy loading, video, dan banyak lagi melalui API yang mudah digunakan.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali dengan defer',
            'text' => 'Sertakan splide.min.js satu kali dengan atribut defer, lalu periksa window.Splide sebelum inisialisasi.',
        ],
        [
            'icon' => 'layout-grid',
            'title' => 'Atur breakpoint untuk layar kecil',
            'text' => 'Gunakan breakpoints agar perPage dan gap menyesuaikan diri di tablet dan ponsel.',
        ],
        [
            'icon' => 'radio',
            'title' => 'Manfaatkan event untuk sinkronisasi',
            'text' => 'Sambungkan event move dan moved dengan panel status, thumbnail, atau komponen lain.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Perhatikan aksesibilitas',
            'text' => 'Pertahankan aria-label, navigasi keyboard, dan kontras warna di mode terang maupun gelap.',
        ],
    ];

    private const EXTENSIONS = [
        [
            'title' => 'Auto Scroll',
            'url' => 'https://splidejs.com/extensions/auto-scroll/',
            'icon' => 'move-horizontal',
            'color' => 'bg-blue-600',
            'text' => 'Memutar slide secara otomatis dan terus-menerus seperti ticker atau logo marquee.',
        ],
        [
            'title' => 'Grid',
            'url' => 'https://splidejs.com/extensions/grid/',
            'icon' => 'layout-grid',
            'color' => 'bg-indigo-600',
            'text' => 'Menampilkan slide dalam beberapa baris sekaligus dengan opsi grid dan pembagian halaman.',
        ],
        [
            'title' => 'Video',
            'url' => 'https://splidejs.com/extensions/video/',
            'icon' => 'play-circle',
            'color' => 'bg-rose-600',
            'text' => 'Mengintegrasikan pemutar video lokal maupun embed dan menghentikannya saat slide tidak aktif.',
        ],
        [
            'title' => 'Intersection',
            'url' => 'https://splidejs.com/extensions/intersection/',
            'icon' => 'scan-eye',
            'color' => 'bg-emerald-600',
            'text' => 'Menunda pemuatan atau memutar slider hanya ketika slider terlihat di viewport.',
        ],
        [
            'title' => 'URL Hash',
            'url' => 'https://splidejs.com/extensions/url-hash/',
            'icon' => 'link-2',
            'color' => 'bg-sky-600',
            'text' => 'Menyimpan indeks slide aktif di hash URL agar dapat dibagikan atau dimuat ulang.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Splide — Situs Resmi',
            'url' => 'https://splidejs.com/',
            'domain' => 'splidejs.com',
            'description' => 'Halaman utama Splide dengan ringkasan fitur, contoh cepat, dan tautan dokumentasi.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Splide — Panduan Memulai',
            'url' => 'https://splidejs.com/guides/getting-started/',
            'domain' => 'splidejs.com/guides/getting-started',
            'description' => 'Panduan instalasi, pemuatan aset, dan inisialisasi slider Splide pertama Anda.',
            'icon' => 'rocket',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Splide — Referensi Opsi',
            'url' => 'https://splidejs.com/guides/options/',
            'domain' => 'splidejs.com/guides/options',
            'description' => 'Daftar lengkap opsi konfigurasi seperti tipe, perPage, gap, autoplay, arrows, dan pagination.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Splide — Event & Callback',
            'url' => 'https://splidejs.com/guides/events/',
            'domain' => 'splidejs.com/guides/events',
            'description' => 'Dokumentasi event seperti move, moved, active, inactive, dan autoplay beserta contoh penggunaannya.',
            'icon' => 'bell-ring',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'Splide — Method API',
            'url' => 'https://splidejs.com/guides/methods/',
            'domain' => 'splidejs.com/guides/methods',
            'description' => 'Referensi method seperti go, next, prev, mount, sync, refresh, dan destroy.',
            'icon' => 'code-2',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'Splide — Breakpoint Responsif',
            'url' => 'https://splidejs.com/guides/breakpoints/',
            'domain' => 'splidejs.com/guides/breakpoints',
            'description' => 'Panduan mengatur perPage, gap, dan opsi lain berdasarkan lebar layar perangkat.',
            'icon' => 'layout-grid',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'Splide — Autoplay',
            'url' => 'https://splidejs.com/guides/autoplay/',
            'domain' => 'splidejs.com/guides/autoplay',
            'description' => 'Cara mengaktifkan autoplay, mengatur interval, dan menghentikannya sementara saat hover atau fokus.',
            'icon' => 'play-circle',
            'icon_bg' => 'bg-amber-600',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'Splide — Thumbnail',
            'url' => 'https://splidejs.com/guides/thumbnails/',
            'domain' => 'splidejs.com/guides/thumbnails',
            'description' => 'Membuat slider utama dengan navigasi thumbnail yang saling tersinkronisasi.',
            'icon' => 'images',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'Splide — Repositori GitHub',
            'url' => 'https://github.com/Splidejs/splide',
            'domain' => 'github.com/Splidejs/splide',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi untuk proyek Splide.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Splide — Paket npm',
            'url' => 'https://www.npmjs.com/package/@splidejs/splide',
            'domain' => 'npmjs.com/package/@splidejs/splide',
            'description' => 'Informasi paket npm Splide beserta versi terbaru dan tautan instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-splide flex-1 bg-slate-50">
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
                            'root_class' => 'ez-splide',
                            'css_file' => '/css/ui-splide.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/splide.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/splide/splide.min.js'],
                            'code_wrap_class' => 'ez-splide-code-wrap',
                            'code_class' => 'ez-splide-code',
                            'copy_class' => 'ez-splide-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderBasicSection();
                        $this->renderAutoplaySection();
                        $this->renderPerPageSection();
                        $this->renderThumbnailSection();
                        $this->renderVerticalSection();
                        $this->renderFadeSection();
                        $this->renderDragSection();
                        $this->renderApiSection();
                        $this->renderConfigSection();
                        $this->renderThemeSection();
                        $this->renderExtensionsSection();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/splide/splide.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-splide-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-splide-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-splide-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-splide-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Splide</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; Splide
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-splide-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="gallery-horizontal" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://splidejs.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">Splide</a>
                                    <span class="ez-splide-gradient-text">Slider Ringan</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Slider/Carousel Ringan, Fleksibel, dan Aksesibel. Pelajari mulai dari slider dasar, loop, autoplay,
                                    breakpoint, thumbnail, vertikal, fade, hingga playground konfigurasi, API, dan tema gelap.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 10+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Kode Siap Salin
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
        <nav class="ez-splide-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Splide">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-splide-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Geser slide, gunakan tombol panah,
                    atau ubah opsi untuk melihat perilaku Splide secara langsung.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Splide?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Splide adalah library slider atau carousel yang ringan, kuat, dan fleksibel. Ditulis dalam JavaScript murni (Vanilla JS), Splide tidak memerlukan jQuery atau dependensi lainnya. Fokus utamanya adalah pada performa, aksesibilitas, dan pengalaman pengembang yang baik.
                    </p>
                    <p>
                        Dengan API yang kaya fitur dan desain modular, Splide memungkinkan Anda membuat slider sederhana hingga carousel yang kompleks dengan mudah, sambil memastikan ukurannya tetap kecil dan performanya tetap cepat.
                    </p>
                    <p>
                        Halaman ini memakai Splide versi 4.1.4 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/splide/splide.min.js</code>
                        dan CSS-nya sudah dimuat melalui
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">style.css</code>.
                    </p>
                    <p>
                        Pelajari lebih lanjut dan jelajahi semua fiturnya di situs resmi:
                        <a href="https://splidejs.com/" class="font-semibold text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">splidejs.com</a>.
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

                <div class="ez-splide-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Splide dapat diinstal dengan mudah melalui npm dan sudah termasuk dalam
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">package.json</code>
                            proyek ini.
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-splide-snippet"><code class="language-bash">npm install @splidejs/splide</code></pre>
                            <pre class="ez-splide-snippet"><code class="language-javascript">import Splide from '@splidejs/splide';</code></pre>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Pastikan Anda memuat CSS Splide sebelum JavaScript-nya. Dalam proyek ini, CSS Splide sudah tertanam di
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[11px] text-slate-800">style.css</code>
                            dan JavaScript vendor dimuat dari folder lokal. Untuk proyek lain, gunakan:
                        </p>
                        <pre class="ez-splide-snippet mt-2"><code class="language-html">&lt;link rel="stylesheet" href="/assets/vendor/splide/splide.min.css"&gt;
&lt;script src="/assets/vendor/splide/splide.min.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Inisialisasi dasar pada elemen <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[11px] text-slate-800">#contoh-slider</code>
                            tetap dapat digunakan seperti contoh lama berikut:
                        </p>
                        <pre class="ez-splide-snippet mt-2"><code class="language-javascript">document.addEventListener('DOMContentLoaded', function () {
  var splide = new Splide('#contoh-slider', {
    type: 'loop',
    perPage: 3,
    perMove: 1,
    gap: '1rem',
    pagination: true,
    arrows: true,
    breakpoints: {
      768: { perPage: 2 },
      640: { perPage: 1 },
    },
  });
  splide.mount();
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
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Slider Dasar', 'Panduan Memulai', 'https://splidejs.com/guides/getting-started/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Inisialisasi Splide pada elemen
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">.splide</code>
                        dengan memanggil
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">new Splide('#contoh-slider', { ... }).mount()</code>.
                        Struktur dasarnya terdiri dari track, list, dan slide.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="contoh-slider" class="splide" role="group" aria-label="Contoh Splide Slider">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 1); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="dasar-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="dasar-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="dasar-status" aria-live="polite" translate="no">Slide aktif: 1 dari 5. Mode loop aktif.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
document.addEventListener('DOMContentLoaded', function () {
  var splide = new Splide('#contoh-slider', {
    type       : 'loop',
    perPage    : 3,
    perMove    : 1,
    gap        : '1rem',
    pagination : true,
    arrows     : false,
    breakpoints: {
      768: { perPage: 2 },
      640: { perPage: 1 },
    },
  });
  splide.mount();
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAutoplaySection(): void
    {
        ?>
        <section id="autoplay" class="scroll-mt-28" aria-labelledby="heading-autoplay">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-autoplay', 'Loop & Autoplay', 'Panduan Autoplay', 'https://splidejs.com/guides/autoplay/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Aktifkan autoplay untuk memutar slide secara otomatis. Opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">interval</code>
                        mengatur jeda antar-slide, sedangkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">pauseOnHover</code>
                        menghentikan sementara saat kursor berada di atas slider.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="splide-autoplay" class="splide" role="group" aria-label="Contoh Slider Autoplay">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(4, 6); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="autoplay-toggle" class="ez-splide-btn is-primary is-sm" aria-label="Jeda autoplay">
                                <i data-lucide="play-circle" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-splide-dynamic="autoplayLabel" translate="no">Jeda Autoplay</span>
                            </button>
                            <p class="ez-splide-meta" id="autoplay-status" aria-live="polite" translate="no">Autoplay aktif — slide berganti otomatis.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-autoplay', <<<'CODE'
new Splide('#splide-autoplay', {
  type: 'loop',
  perPage: 1,
  arrows: true,
  pagination: true,
  autoplay: true,
  interval: 1800,
  pauseOnHover: true,
  pauseOnFocus: true,
}).mount();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPerPageSection(): void
    {
        ?>
        <section id="perpage" class="scroll-mt-28" aria-labelledby="heading-perpage">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-perpage', 'Per Page & Breakpoint', 'Referensi Opsi', 'https://splidejs.com/guides/breakpoints/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur jumlah slide yang tampil sekaligus melalui opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">perPage</code>.
                        Pada contoh lama,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">breakpoints</code>
                        mengubah perPage menjadi 2 di tablet dan 1 di ponsel.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-field">
                            <label for="perpage-count" class="ez-splide-field-label">Slide per halaman</label>
                            <select id="perpage-count" class="ez-splide-input">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3" selected>3</option>
                            </select>
                        </div>

                        <div class="ez-splide-slider">
                            <section id="splide-perpage" class="splide" role="group" aria-label="Contoh Slider Per Page">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 5); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="perpage-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="perpage-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="perpage-status" aria-live="polite" translate="no">Menampilkan 3 slide per halaman. Slide aktif: 1 dari 5.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-perpage', <<<'CODE'
new Splide('#splide-perpage', {
  type: 'slide',
  perPage: 3,
  perMove: 1,
  gap: '1rem',
  pagination: true,
  arrows: false,
}).mount();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderThumbnailSection(): void
    {
        ?>
        <section id="thumbnail" class="scroll-mt-28" aria-labelledby="heading-thumbnail">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-thumbnail', 'Thumbnail & Sinkronisasi', 'Panduan Thumbnail', 'https://splidejs.com/guides/thumbnails/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan dua instance Splide lalu hubungkan dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">main.sync(thumbs)</code>
                        serta opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">isNavigation</code>
                        pada slider thumbnail. Klik thumbnail untuk berpindah slide utama.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="splide-main" class="splide" role="group" aria-label="Slider Utama">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 3); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-slider ez-splide-thumbs-wrap">
                            <section id="splide-thumbs" class="splide" role="group" aria-label="Thumbnail Slider">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 5, true); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="thumbnail-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="thumbnail-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="thumbnail-status" aria-live="polite" translate="no">Slide aktif: 1 dari 5. Klik thumbnail untuk berpindah.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-thumbnail', <<<'CODE'
const main = new Splide('#splide-main', {
  type: 'loop',
  pagination: false,
  arrows: false,
});

const thumbs = new Splide('#splide-thumbs', {
  fixedWidth: 96,
  fixedHeight: 64,
  gap: 8,
  isNavigation: true,
  pagination: false,
  arrows: false,
  cover: true,
  focus: 'center',
  breakpoints: { 640: { fixedWidth: 72, fixedHeight: 48 } },
});

main.sync(thumbs);
main.mount();
thumbs.mount();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderVerticalSection(): void
    {
        ?>
        <section id="vertikal" class="scroll-mt-28" aria-labelledby="heading-vertikal">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-vertikal', 'Slider Vertikal', 'Panduan Opsi', 'https://splidejs.com/guides/options/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">direction: 'ttb'</code>
                        dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">height</code>
                        untuk membuat slider bergerak dari atas ke bawah. Cocok untuk daftar fitur, pengumuman,
                        atau panel samping.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider ez-splide-vertical">
                            <section id="splide-vertical" class="splide" role="group" aria-label="Contoh Slider Vertikal">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(4, 1); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="vertical-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-up" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="vertical-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="vertical-status" aria-live="polite" translate="no">Slide aktif: 1 dari 4. Arah vertikal aktif.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-vertikal', <<<'CODE'
new Splide('#splide-vertical', {
  direction: 'ttb',
  height: '18rem',
  type: 'slide',
  perPage: 1,
  gap: '0.75rem',
  arrows: false,
  pagination: true,
}).mount();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFadeSection(): void
    {
        ?>
        <section id="fade" class="scroll-mt-28" aria-labelledby="heading-fade">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-fade', 'Fade & Rewind', 'Referensi Opsi', 'https://splidejs.com/guides/options/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Mode
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">fade</code>
                        mengganti slide dengan transisi opacity, sementara
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">rewind</code>
                        memungkinkan navigasi kembali ke slide pertama setelah slide terakhir.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="splide-fade" class="splide" role="group" aria-label="Contoh Slider Fade">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(3, 4); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="fade-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="fade-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="fade-status" aria-live="polite" translate="no">Slide aktif: 1 dari 3. Transisi fade aktif.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-fade', <<<'CODE'
new Splide('#splide-fade', {
  type: 'fade',
  rewind: true,
  perPage: 1,
  arrows: false,
  pagination: true,
}).mount();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDragSection(): void
    {
        ?>
        <section id="drag" class="scroll-mt-28" aria-labelledby="heading-drag">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-drag', 'Drag Bebas & Keyboard', 'Referensi Opsi', 'https://splidejs.com/guides/options/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">drag: 'free'</code>
                        memungkinkan pengguna menggeser slide dengan bebas lalu snap ke posisi terdekat. Aktifkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">keyboard: 'global'</code>
                        agar tombol panah mengendalikan slider.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="splide-drag" class="splide" role="group" aria-label="Contoh Slider Drag Bebas">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 2, true); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="drag-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="drag-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <p class="ez-splide-meta" id="drag-status" aria-live="polite" translate="no">Mode drag bebas & keyboard aktif. Slide aktif: 1 dari 5.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-drag', <<<'CODE'
new Splide('#splide-drag', {
  type: 'slide',
  perPage: 2,
  perMove: 1,
  gap: '1rem',
  drag: 'free',
  snap: true,
  keyboard: 'global',
  arrows: false,
  pagination: true,
  breakpoints: { 640: { perPage: 1 } },
}).mount();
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
                <?php $this->renderCardHead('Fitur 08', 'heading-api', 'Menjelajahi API Splide', 'Referensi Method', 'https://splidejs.com/guides/methods/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap instance Splide menyediakan method seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">go()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">refresh()</code>,
                        dan properti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">index</code>.
                        Jalankan operasi di bawah untuk melihat status dan output JSON-nya.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-slider">
                            <section id="splide-api" class="splide" role="group" aria-label="Contoh Slider API">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 1); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="api-prev" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" id="api-next" class="ez-splide-btn is-sm">
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i> Berikutnya
                            </button>
                            <button type="button" id="api-first" class="ez-splide-btn is-sm">
                                <i data-lucide="chevrons-left" class="h-4 w-4" aria-hidden="true"></i> Ke Awal
                            </button>
                            <button type="button" id="api-last" class="ez-splide-btn is-sm">
                                <i data-lucide="chevrons-right" class="h-4 w-4" aria-hidden="true"></i> Ke Akhir
                            </button>
                        </div>

                        <p class="ez-splide-meta" id="api-status" aria-live="polite" translate="no">Pilih operasi API untuk memulai.</p>
                        <div class="ez-splide-json-panel">
                            <p class="ez-splide-json-title">Output API Splide</p>
                            <pre class="ez-splide-json-output"><code id="api-output" translate="no">{"operation": null, "index": null, "slideCount": null}</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const splide = new Splide('#splide-api', {
  type: 'loop',
  perPage: 3,
  perMove: 1,
  gap: '1rem',
  arrows: false,
}).mount();

splide.go('<');     // slide sebelumnya
splide.go('>');     // slide berikutnya
splide.go(0);       // ke slide pertama
splide.go(splide.length - 1); // ke slide terakhir

console.log(splide.index);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderConfigSection(): void
    {
        ?>
        <section id="konfigurasi" class="scroll-mt-28" aria-labelledby="heading-konfigurasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-konfigurasi', 'Konfigurasi Interaktif', 'Referensi Opsi', 'https://splidejs.com/guides/options/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah opsi di bawah untuk melihat pengaruhnya terhadap Splide. Kode yang dihasilkan diperbarui
                        langsung dan siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-grid-2">
                            <div class="ez-splide-field">
                                <label for="config-type" class="ez-splide-field-label">Tipe slider</label>
                                <select id="config-type" class="ez-splide-input">
                                    <option value="slide" selected>Slide</option>
                                    <option value="loop">Loop</option>
                                    <option value="fade">Fade</option>
                                </select>
                            </div>
                            <div class="ez-splide-field">
                                <label for="config-perpage" class="ez-splide-field-label">Slide per halaman</label>
                                <select id="config-perpage" class="ez-splide-input">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3" selected>3</option>
                                </select>
                            </div>
                            <div class="ez-splide-field">
                                <label for="config-gap" class="ez-splide-field-label">Jarak antar slide</label>
                                <select id="config-gap" class="ez-splide-input">
                                    <option value="0.5rem">0.5rem</option>
                                    <option value="1rem" selected>1rem</option>
                                    <option value="1.5rem">1.5rem</option>
                                </select>
                            </div>
                            <div class="ez-splide-field ez-splide-field--checks">
                                <span class="ez-splide-field-label">Kontrol navigasi</span>
                                <label class="ez-splide-check">
                                    <input type="checkbox" id="config-arrows" checked>
                                    <span>Tampilkan panah navigasi</span>
                                </label>
                                <label class="ez-splide-check">
                                    <input type="checkbox" id="config-pagination" checked>
                                    <span>Tampilkan pagination</span>
                                </label>
                            </div>
                        </div>

                        <div class="ez-splide-slider">
                            <section id="splide-config" class="splide" role="group" aria-label="Contoh Slider Konfigurasi">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 5); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="config-apply" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i> Terapkan Konfigurasi
                            </button>
                            <button type="button" id="config-reset" class="ez-splide-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Atur Ulang
                            </button>
                            <p class="ez-splide-meta" id="config-status" aria-live="polite" translate="no">Ubah opsi untuk memperbarui kode.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-konfigurasi', <<<'CODE'
new Splide('#splide-config', {
  type: 'slide',
  perPage: 3,
  perMove: 1,
  gap: '1rem',
  arrows: true,
  pagination: true,
}).mount();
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
                <?php $this->renderCardHead('Fitur 10', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://splidejs.com/'); ?>

                <div class="ez-splide-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna aksen tombol panah dan pagination Splide dapat disesuaikan dengan variabel CSS kustom
                        yang di-scope ke halaman ini. Pilih palet untuk melihat perubahan, lalu uji mode terang dan
                        gelap situs.
                    </p>

                    <div class="ez-splide-demo-card">
                        <div class="ez-splide-grid-2">
                            <div class="ez-splide-field">
                                <label for="tema-palette" class="ez-splide-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-splide-input">
                                    <option value="blue" selected>Biru</option>
                                    <option value="emerald">Zamrud</option>
                                    <option value="rose">Mawar</option>
                                </select>
                            </div>
                            <div class="ez-splide-field">
                                <span class="ez-splide-field-label">Pratinjau slider</span>
                                <div class="ez-splide-readonly">Palet aktif: <span id="tema-palette-active" translate="no" data-splide-dynamic="paletteName">Biru</span></div>
                            </div>
                        </div>

                        <div class="ez-splide-slider">
                            <section id="splide-theme" class="splide" role="group" aria-label="Contoh Slider Tema">
                                <div class="splide__track">
                                    <ul class="splide__list">
                                        <?php $this->renderSlides(5, 3); ?>
                                    </ul>
                                </div>
                            </section>
                        </div>

                        <div class="ez-splide-toolbar">
                            <button type="button" id="tema-theme-toggle" class="ez-splide-btn is-primary is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ubah Tema Situs
                            </button>
                            <p class="ez-splide-meta" id="tema-status" aria-live="polite" translate="no">Pengaturan tema siap digunakan.</p>
                        </div>
                        <p class="ez-splide-meta" id="tema-site" translate="no">Tema situs: Terang</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
.ez-splide {
  --ez-sp-accent: #2563eb;
  --ez-sp-accent-strong: #1d4ed8;
}

.ez-splide .splide__arrow {
  background: var(--ez-sp-accent);
  color: #ffffff;
}

.ez-splide .splide__pagination__page.is-active {
  background: var(--ez-sp-accent);
}
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderExtensionsSection(): void
    {
        ?>
        <section id="ekstensi" class="scroll-mt-28" aria-labelledby="heading-ekstensi">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Ekosistem</p>
                    <h2 id="heading-ekstensi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Ekstensi Resmi Splide</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Splide menyediakan ekstensi resmi untuk kebutuhan lanjutan. Muat hanya ekstensi yang benar-benar
                        dipakai agar ukuran halaman tetap ringan.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <?php foreach (self::EXTENSIONS as $extension): ?>
                        <li>
                            <a href="<?= self::e($extension['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full flex-col rounded-xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-white hover:shadow-md">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl <?= self::e($extension['color']) ?> text-white shadow-sm">
                                    <i data-lucide="<?= self::e($extension['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="mt-3 flex items-center gap-1.5 text-sm font-semibold text-slate-900">
                                    <?= self::e($extension['title']) ?>
                                    <i data-lucide="external-link" class="h-3.5 w-3.5 text-slate-400 transition-colors group-hover:text-blue-600" aria-hidden="true"></i>
                                </span>
                                <span class="mt-1.5 text-xs leading-relaxed text-slate-600"><?= self::e($extension['text']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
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
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Splide</h2>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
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
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Praktik Terbaik Splide</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Splide mudah dipasang, tetapi perhatikan urutan pemuatan vendor, breakpoint, sinkronisasi,
                        dan aksesibilitas agar slider tetap ringan serta ramah pengguna.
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
                        Pelajari sumber resmi Splide berikut untuk memahami instalasi, opsi konfigurasi, event,
                        method API, breakpoint, autoplay, thumbnail, hingga kode sumber terbaru.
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
        <header class="ez-splide-card-head">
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
        <div class="ez-splide-code-wrap">
            <button type="button" class="ez-splide-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-splide-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private function renderSlides(int $count, int $paletteStart = 1, bool $compact = false): void
    {
        $palettes = ['blue', 'violet', 'teal', 'orange', 'rose', 'emerald', 'sky', 'indigo', 'amber', 'fuchsia'];
        $icons = ['gallery-horizontal', 'layers', 'sparkles', 'rocket', 'star', 'zap', 'circle-check', 'heart', 'bolt', 'award'];
        for ($i = 1; $i <= $count; $i++) {
            $palette = $palettes[($paletteStart + $i - 2) % count($palettes)];
            $icon = $icons[($paletteStart + $i - 2) % count($icons)];
            $compactClass = $compact ? ' is-compact' : '';
            ?>
            <li class="splide__slide">
                <div class="ez-splide-slide-card is-<?= self::e($palette) ?><?= $compactClass ?>">
                    <i data-lucide="<?= self::e($icon) ?>" class="h-7 w-7" aria-hidden="true"></i>
                    <span class="text-3xl font-extrabold leading-none"><?= $i ?></span>
                </div>
            </li>
            <?php
        }
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new SplidePage())->render();
?>
