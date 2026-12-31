<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class HeroSectionsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#hero-v1', 'icon' => 'gallery-horizontal', 'label' => 'V1 Teks & Gambar'],
        ['href' => '#hero-v2', 'icon' => 'shapes', 'label' => 'V2 Bentuk Abstrak'],
        ['href' => '#hero-v3', 'icon' => 'circuit-board', 'label' => 'V3 Efek Garis'],
        ['href' => '#hero-v4', 'icon' => 'gallery-vertical', 'label' => 'V4 Navigasi Thumbnail'],
        ['href' => '#panduan', 'icon' => 'sliders-horizontal', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi Resmi'],
    ];

    private const V1_SLIDES = [
        [
            'image' => '/assets/images/hero/hero-1.webp',
            'alt' => 'Inovasi Masa Depan',
            'icon' => 'lightbulb',
            'icon_class' => 'text-yellow-300',
            'title' => 'EazZy UI: Inovasi Tanpa Batas',
            'text' => 'Wujudkan ide-ide terliar Anda dengan komponen UI yang intuitif dan fungsional.',
            'cta' => 'Jelajahi Solusi',
            'cta_icon' => 'arrow-right',
            'cta_class' => 'bg-blue-600 text-white hover:bg-blue-500',
            'align' => 'items-start text-left',
            'overlay' => 'bg-gradient-to-r from-black/75 via-black/40 to-transparent',
        ],
        [
            'image' => '/assets/images/hero/hero-2.webp',
            'alt' => 'Desain Intuitif',
            'icon' => 'layout-grid',
            'icon_class' => 'text-blue-300',
            'title' => 'Pengalaman Pengguna Prioritas Utama',
            'text' => 'Bangun aplikasi yang tidak hanya indah, tetapi juga mudah digunakan.',
            'cta' => 'Pelajari Desain',
            'cta_icon' => 'sparkles',
            'cta_class' => 'bg-emerald-500 text-white hover:bg-emerald-400',
            'align' => 'items-center text-center',
            'overlay' => 'bg-gradient-to-t from-black/75 via-black/45 to-transparent',
        ],
        [
            'image' => '/assets/images/hero/hero-3.webp',
            'alt' => 'Pengembangan Cepat',
            'icon' => 'rocket',
            'icon_class' => 'text-rose-300',
            'title' => 'Akselerasi Proyek Anda',
            'text' => 'Hemat waktu berjam-jam dengan aset UI/UX yang siap pakai dan modular.',
            'cta' => 'Mulai Sekarang',
            'cta_icon' => 'chevron-right',
            'cta_class' => 'border-2 border-white text-white hover:bg-white hover:text-blue-700',
            'align' => 'items-end text-right',
            'overlay' => 'bg-gradient-to-l from-black/75 via-black/40 to-transparent',
        ],
    ];

    private const GRADIENT_SLIDES = [
        [
            'icon' => 'lightbulb',
            'title' => 'EazZy UI: Inovasi Tanpa Batas',
            'text' => 'Wujudkan ide-ide terliar Anda dengan komponen UI yang intuitif dan fungsional.',
            'short_text' => 'Wujudkan ide-ide terliar Anda.',
            'cta' => 'Jelajahi Solusi',
            'cta_icon' => 'arrow-right',
            'align' => 'items-start text-left',
            'cta_class' => 'bg-black text-white hover:bg-slate-800',
            'shape_color' => 'rgba(0, 0, 0, 0.2)',
            'dark_cta' => 'bg-black text-white hover:bg-slate-800',
        ],
        [
            'icon' => 'layout-grid',
            'title' => 'Pengalaman Pengguna Prioritas Utama',
            'text' => 'Bangun aplikasi yang tidak hanya indah, tetapi juga mudah digunakan.',
            'short_text' => 'Bangun aplikasi yang indah dan mudah digunakan.',
            'cta' => 'Pelajari Desain',
            'cta_icon' => 'sparkles',
            'align' => 'items-center text-center',
            'cta_class' => 'bg-black text-white hover:bg-slate-800',
            'shape_color' => 'rgba(0, 0, 0, 0.3)',
            'dark_cta' => 'bg-black text-white hover:bg-slate-800',
        ],
        [
            'icon' => 'rocket',
            'title' => 'Akselerasi Proyek Anda',
            'text' => 'Hemat waktu berjam-jam dengan aset UI/UX yang siap pakai dan modular.',
            'short_text' => 'Hemat waktu dengan aset UI/UX siap pakai.',
            'cta' => 'Mulai Sekarang',
            'cta_icon' => 'chevron-right',
            'align' => 'items-end text-right',
            'cta_class' => 'border-2 border-white text-white hover:bg-white hover:text-slate-900',
            'shape_color' => 'rgba(0, 0, 0, 0.2)',
            'dark_cta' => 'border-2 border-white text-white hover:bg-white hover:text-black',
        ],
    ];

    private const FEATURES = [
        [
            'icon' => 'gallery-horizontal',
            'title' => 'V1 — Teks & Gambar Dinamis',
            'text' => 'Slider penuh dengan gambar latar, caption rata kiri/tengah/kanan, serta animasi bertahap tiap slide.',
        ],
        [
            'icon' => 'shapes',
            'title' => 'V2 — Bentuk Abstrak',
            'text' => 'Latar gradien dengan lingkaran acak yang muncul perlahan memberi kesan modern dan dinamis.',
        ],
        [
            'icon' => 'circuit-board',
            'title' => 'V3 & V4 — Efek Garis Sirkuit',
            'text' => 'Garis horizontal dan vertikal tumbuh acak seperti sirkuit, dilengkapi navigasi thumbnail di V4.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'target',
            'title' => 'Satu pesan utama',
            'text' => 'Fokuskan hero pada satu nilai proposisi dan satu CTA utama agar tidak membingungkan pengunjung.',
        ],
        [
            'icon' => 'timer',
            'title' => 'Autoplay yang nyaman',
            'text' => 'Gunakan interval 4–8 detik, jeda saat hover, dan animasi masuk yang tidak berlebihan.',
        ],
        [
            'icon' => 'monitor-smartphone',
            'title' => 'Responsif di semua layar',
            'text' => 'Pastikan teks tidak terpotong di mobile dan tombol navigasi tetap dapat dijangkau.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Aksesibilitas',
            'text' => 'Sediakan alt pada gambar, kontras teks yang cukup, serta dukungan navigasi keyboard.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Splide — Dokumentasi Resmi',
            'url' => 'https://splidejs.com/guides/',
            'domain' => 'splidejs.com/guides',
            'description' => 'Panduan lengkap memasang dan mengonfigurasi slider Splide.',
            'icon' => 'gallery-horizontal',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'Splide — Options',
            'url' => 'https://splidejs.com/guides/options/',
            'domain' => 'splidejs.com/guides/options',
            'description' => 'Daftar opsi seperti type, autoplay, interval, lazyLoad, dan easing.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Splide — Events',
            'url' => 'https://splidejs.com/guides/events/',
            'domain' => 'splidejs.com/guides/events',
            'description' => 'Event mounted, move, dan active untuk menyinkronkan animasi serta thumbnail.',
            'icon' => 'workflow',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN — CSS Animations',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dasar animasi CSS untuk efek masuk dan gerakan latar hero.',
            'icon' => 'sparkles',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
        [
            'title' => 'Animate.css',
            'url' => 'https://animate.style/',
            'domain' => 'animate.style',
            'description' => 'Koleksi kelas animasi siap pakai yang digunakan pada caption hero.',
            'icon' => 'wand-sparkles',
            'icon_bg' => 'bg-amber-500',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'imagesLoaded',
            'url' => 'https://imagesloaded.desandro.com/',
            'domain' => 'imagesloaded.desandro.com',
            'description' => 'Mendeteksi kapan gambar selesai dimuat sebelum menjalankan animasi slide.',
            'icon' => 'image',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-hero flex-1 bg-slate-50">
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
                            'root_class' => 'ez-hero',
                            'css_file' => '/css/ui-hero.css',
                            'js_files' => [['src' => '/js/basic-js/hero-sections.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/splide/splide.min.js', '/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js'],
                            'code_wrap_class' => 'ez-hero-code-wrap',
                            'code_class' => 'ez-hero-code',
                            'copy_class' => 'ez-hero-copy-btn',
                            'accent' => 'indigo',
                        ]);
                        $this->renderV1();
                        $this->renderV2();
                        $this->renderV3();
                        $this->renderV4();
                        $this->renderGuide();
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
        <header class="ez-hero-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-hero-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-hero-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-hero-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Hero Sections</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-indigo-400/25 bg-indigo-400/10 px-4 py-1.5 text-xs font-medium text-indigo-200">
                            <span class="flex h-2 w-2 rounded-full bg-indigo-400"></span>
                            EazZy UI Docs &bull; Hero Sections
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-hero-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600/20 text-indigo-300 ring-1 ring-indigo-400/30 sm:flex">
                                <i data-lucide="layout-template" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Hero <span class="ez-hero-gradient-text">Sections</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Koleksi slider hero yang interaktif dan memukau&mdash;dari animasi teks &amp; gambar dinamis,
                                    latar bentuk abstrak, efek garis sirkuit, hingga navigasi thumbnail.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-template" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> 4 Varian Hero
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="play" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Splide Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-violet-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-500">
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
        <nav class="ez-hero-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi hero sections">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-hero-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-indigo-100 bg-indigo-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-indigo-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-indigo-700/80">
                    Keempat varian menggunakan Splide dengan kontrol panah, pagination, dan autoplay.
                    Gunakan tombol <span class="font-semibold">Salin</span> untuk menyalin konfigurasi slider.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa Itu Hero Section?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Hero Section adalah bagian paling atas dari sebuah halaman web, dirancang untuk menarik perhatian pengunjung
                        secara instan dan menyampaikan pesan inti situs. Ini sering kali menjadi kesan pertama yang didapat pengguna,
                        sehingga penting untuk membuatnya menarik, informatif, dan relevan. Hero section biasanya mencakup judul besar,
                        deskripsi singkat, gambar atau video latar belakang, dan ajakan bertindak (Call-to-Action/CTA).
                    </p>
                    <p>
                        Tujuan utama hero section adalah untuk mengkomunikasikan nilai proposisi utama situs Anda dengan cepat dan
                        mendorong pengguna untuk menjelajahi lebih lanjut atau melakukan tindakan tertentu. Berbagai efek visual dan
                        animasi dapat ditambahkan untuk meningkatkan daya tarik dan pengalaman pengguna.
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
            </article>
        </section>
        <?php
    }

    private function renderV1(): void
    {
        ?>
        <section id="hero-v1" class="scroll-mt-28" aria-labelledby="heading-v1">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Hero 01', 'heading-v1', 'Hero Section v1: Animasi Teks & Gambar Dinamis', 'Dokumentasi Splide', 'https://splidejs.com/guides/'); ?>

                <div class="ez-hero-preview">
                    <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl hero-section-main group ez-hero-stage">
                        <div id="splide-hero-main" class="splide h-full">
                            <div class="splide__track h-full">
                                <ul class="splide__list h-full">
                                    <?php foreach (self::V1_SLIDES as $slide): ?>
                                        <li class="splide__slide">
                                            <img data-splide-lazy="<?= self::e($slide['image']) ?>" alt="<?= self::e($slide['alt']) ?>" class="splide-img h-full w-full object-cover transition-transform duration-1000 ease-out">
                                            <div class="splide-caption absolute inset-0 flex flex-col justify-center <?= self::e($slide['align']) ?> p-8 text-white opacity-0 transition-opacity duration-500 md:p-12 lg:p-20 <?= self::e($slide['overlay']) ?>">
                                                <i data-lucide="<?= self::e($slide['icon']) ?>" class="hero-icon mb-4 h-12 w-12 md:h-16 md:w-16 <?= self::e($slide['icon_class']) ?>" aria-hidden="true"></i>
                                                <h2 class="hero-heading mb-4 text-4xl font-bold drop-shadow-lg md:text-6xl"><?= self::e($slide['title']) ?></h2>
                                                <p class="hero-text mb-8 max-w-3xl text-lg drop-shadow-md md:text-xl"><?= self::e($slide['text']) ?></p>
                                                <a href="#" class="hero-cta inline-flex items-center gap-2 rounded-full px-8 py-4 text-lg font-bold shadow-lg transition-all duration-300 hover:scale-105 <?= self::e($slide['cta_class']) ?>">
                                                    <?= self::e($slide['cta']) ?> <i data-lucide="<?= self::e($slide['cta_icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-hero-v1', <<<'CODE'
<div id="splide-hero-main" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <li class="splide__slide">
        <img data-splide-lazy="/assets/images/hero/hero-1.webp" alt="Inovasi Masa Depan" class="splide-img">
        <div class="splide-caption">
          <i data-lucide="lightbulb" class="hero-icon"></i>
          <h2 class="hero-heading">EazZy UI: Inovasi Tanpa Batas</h2>
          <p class="hero-text">Wujudkan ide-ide terliar Anda dengan komponen UI yang intuitif dan fungsional.</p>
          <a href="#" class="hero-cta">Jelajahi Solusi</a>
        </div>
      </li>
    </ul>
  </div>
</div>

<script>
new Splide("#splide-hero-main", {
  type: "loop",
  autoplay: true,
  interval: 6000,
  lazyLoad: "sequential",
  speed: 1000,
  pauseOnHover: true,
  keyboard: true,
}).mount();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderV2(): void
    {
        ?>
        <section id="hero-v2" class="scroll-mt-28" aria-labelledby="heading-v2">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Hero 02', 'heading-v2', 'Hero Section v2: Efek Latar Bentuk Abstrak', 'Dokumentasi Splide', 'https://splidejs.com/guides/options/'); ?>

                <div class="ez-hero-preview">
                    <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl hero-section-main group ez-hero-stage">
                        <div id="splide-hero-main-v2" class="splide h-full">
                            <div class="splide__track h-full">
                                <ul class="splide__list h-full">
                                    <?php foreach (self::GRADIENT_SLIDES as $slide): ?>
                                        <li class="splide__slide" data-shape-color="<?= self::e($slide['shape_color']) ?>" style="background-image: linear-gradient(to right, #2563EB, #1D4ED8);">
                                            <div class="splide-caption absolute inset-0 flex flex-col justify-center <?= self::e($slide['align']) ?> p-8 md:p-12 lg:p-20">
                                                <div class="shape-container absolute inset-0 overflow-hidden"></div>
                                                <div class="relative z-10 text-white">
                                                    <i data-lucide="<?= self::e($slide['icon']) ?>" class="hero-icon mb-4 h-12 w-12 md:h-16 md:w-16" aria-hidden="true"></i>
                                                    <h2 class="hero-heading mb-4 text-4xl font-bold drop-shadow-lg md:text-6xl"><?= self::e($slide['title']) ?></h2>
                                                    <p class="hero-text mb-8 max-w-3xl text-lg drop-shadow-md md:text-xl"><?= self::e($slide['text']) ?></p>
                                                    <a href="#" class="hero-cta inline-flex items-center gap-2 rounded-full px-8 py-4 text-lg font-bold shadow-lg transition-all duration-300 hover:scale-105 <?= self::e($slide['cta_class']) ?>">
                                                        <?= self::e($slide['cta']) ?> <i data-lucide="<?= self::e($slide['cta_icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-hero-v2', <<<'CODE'
<li class="splide__slide" style="background-image: linear-gradient(to right, #2563EB, #1D4ED8);">
  <div class="shape-container absolute inset-0 overflow-hidden"></div>
  <div class="relative z-10 text-white">
    <h2 class="hero-heading">EazZy UI: Inovasi Tanpa Batas</h2>
    <p class="hero-text">Wujudkan ide-ide terliar Anda dengan komponen UI yang intuitif dan fungsional.</p>
  </div>
</li>

<script>
new Splide("#splide-hero-main-v2", {
  type: "loop",
  autoplay: true,
  interval: 8000,
  arrows: true,
  pagination: true,
  speed: 1000,
  pauseOnHover: true,
}).mount();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderV3(): void
    {
        ?>
        <section id="hero-v3" class="scroll-mt-28" aria-labelledby="heading-v3">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Hero 03', 'heading-v3', 'Hero Section v3: Efek Latar Garis', 'Dokumentasi Splide', 'https://splidejs.com/guides/'); ?>

                <div class="ez-hero-preview">
                    <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl hero-section-main group ez-hero-stage">
                        <div id="splide-hero-main-v3" class="splide h-full">
                            <div class="splide__track h-full">
                                <ul class="splide__list h-full">
                                    <?php foreach (self::GRADIENT_SLIDES as $slide): ?>
                                        <li class="splide__slide" style="background-color: #2563EB;">
                                            <div class="splide-caption absolute inset-0 flex flex-col justify-center <?= self::e($slide['align']) ?> p-8 md:p-12 lg:p-20">
                                                <div class="circuit-container absolute inset-0 overflow-hidden"></div>
                                                <div class="relative z-10 text-white">
                                                    <i data-lucide="<?= self::e($slide['icon']) ?>" class="hero-icon mb-4 h-12 w-12 md:h-16 md:w-16" aria-hidden="true"></i>
                                                    <h2 class="hero-heading mb-4 text-4xl font-bold drop-shadow-lg md:text-6xl"><?= self::e($slide['title']) ?></h2>
                                                    <p class="hero-text mb-8 max-w-3xl text-lg drop-shadow-md md:text-xl"><?= self::e($slide['short_text']) ?></p>
                                                    <a href="#" class="hero-cta inline-flex items-center gap-2 rounded-full px-8 py-4 text-lg font-bold shadow-lg transition-all duration-300 hover:scale-105 <?= self::e($slide['cta_class']) ?>">
                                                        <?= self::e($slide['cta']) ?> <i data-lucide="<?= self::e($slide['cta_icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-hero-v3', <<<'CODE'
<li class="splide__slide" style="background-color: #2563EB;">
  <div class="circuit-container absolute inset-0 overflow-hidden"></div>
  <div class="relative z-10 text-white">
    <h2 class="hero-heading">EazZy UI: Inovasi Tanpa Batas</h2>
    <p class="hero-text">Wujudkan ide-ide terliar Anda.</p>
    <a href="#" class="hero-cta bg-white text-blue-600">Jelajahi Solusi</a>
  </div>
</li>

<script>
new Splide("#splide-hero-main-v3", {
  type: "loop",
  autoplay: true,
  interval: 8000,
  arrows: true,
  pagination: true,
  speed: 1000,
}).mount();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderV4(): void
    {
        ?>
        <section id="hero-v4" class="scroll-mt-28" aria-labelledby="heading-v4">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Hero 04', 'heading-v4', 'Hero Section v4: Garis dengan Navigasi Thumbnail', 'Dokumentasi Splide', 'https://splidejs.com/guides/events/'); ?>

                <div class="ez-hero-preview">
                    <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl hero-section-main group ez-hero-stage">
                        <div id="splide-hero-main-v4" class="splide h-full">
                            <div class="splide__track h-full">
                                <ul class="splide__list h-full">
                                    <?php foreach (self::GRADIENT_SLIDES as $slide): ?>
                                        <li class="splide__slide" style="background-color: #2563EB;">
                                            <div class="splide-caption absolute inset-0 flex flex-col justify-center <?= self::e($slide['align']) ?> p-8 md:p-12 lg:p-20">
                                                <div class="circuit-container absolute inset-0 overflow-hidden"></div>
                                                <div class="relative z-10 text-white">
                                                    <i data-lucide="<?= self::e($slide['icon']) ?>" class="hero-icon mb-4 h-12 w-12 md:h-16 md:w-16" aria-hidden="true"></i>
                                                    <h2 class="hero-heading mb-4 text-4xl font-bold drop-shadow-lg md:text-6xl"><?= self::e($slide['title']) ?></h2>
                                                    <p class="hero-text mb-8 max-w-3xl text-lg drop-shadow-md md:text-xl"><?= self::e($slide['short_text']) ?></p>
                                                    <a href="#" class="hero-cta inline-flex items-center gap-2 rounded-full px-8 py-4 text-lg font-bold shadow-lg transition-all duration-300 hover:scale-105 <?= self::e($slide['cta_class']) ?>">
                                                        <?= self::e($slide['cta']) ?> <i data-lucide="<?= self::e($slide['cta_icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="flex w-full justify-center">
                        <div id="hero-thumbnails-container-v4" class="relative z-20">
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-hero-v4', <<<'CODE'
<div id="splide-hero-main-v4" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <li class="splide__slide">
        <div class="circuit-container"></div>
        <i data-lucide="lightbulb" class="hero-icon"></i>
        <h2 class="hero-heading">EazZy UI: Inovasi Tanpa Batas</h2>
      </li>
    </ul>
  </div>
</div>
<div id="hero-thumbnails-container-v4"></div>

<script>
const splide = new Splide("#splide-hero-main-v4", {
  type: "loop",
  autoplay: true,
  interval: 4000,
  pagination: false,
  speed: 700,
});
splide.on("mounted active", (slide) => {
  document.querySelectorAll(".thumbnail-item")
    .forEach((thumb, index) => thumb.classList.toggle("is-active", index === slide.index));
});
splide.mount();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderGuide(): void
    {
        ?>
        <section id="panduan" class="scroll-mt-28" aria-labelledby="heading-panduan">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Membuat Hero Section yang Efektif</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Perhatikan prinsip berikut agar hero section tidak hanya memukau secara visual, tetapi juga membantu
                        pengunjung memahami produk dan bertindak.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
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
                        Pelajari sumber resmi berikut untuk memahami konfigurasi Splide, animasi CSS, dan pemuatan gambar
                        sebelum menjalankan slider.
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
        <header class="ez-hero-card-head">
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
        <div class="ez-hero-code-wrap">
            <button type="button" class="ez-hero-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-hero-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new HeroSectionsPage())->render();
?>
<script src="/assets/vendor/splide/splide.min.js" defer></script>
<script src="/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js" defer></script>
