<?php
final class GalleryPage
{
    private const FEATURES = [
        [
            'icon' => 'layout-grid',
            'tone' => 'blue',
            'title' => 'Tata Letak Masonry:',
            'text' => 'Grid dinamis yang menyusun gambar secara optimal.',
        ],
        [
            'icon' => 'filter',
            'tone' => 'indigo',
            'title' => 'Filter Kategori:',
            'text' => 'Tombol untuk menyaring galeri berdasarkan kategori proyek.',
        ],
        [
            'icon' => 'gallery-horizontal',
            'tone' => 'sky',
            'title' => 'Splide Slider:',
            'text' => 'Tampilan gambar layar penuh dengan navigasi slider saat gambar di-klik.',
        ],
        [
            'icon' => 'zap',
            'tone' => 'amber',
            'title' => 'Lazy Loading:',
            'text' => 'Peningkatan performa dengan memuat gambar saat dibutuhkan, didukung oleh Splide.',
        ],
        [
            'icon' => 'monitor-smartphone',
            'tone' => 'emerald',
            'title' => 'Desain Responsif:',
            'text' => 'Tampilan optimal di semua perangkat.',
        ],
    ];

    private const FILTERS = [
        ['filter' => '*', 'label' => 'Semua', 'active' => true],
        ['filter' => '.ui-ux', 'label' => 'Desain UI/UX', 'active' => false],
        ['filter' => '.web-dev', 'label' => 'Web Development', 'active' => false],
        ['filter' => '.apps', 'label' => 'Aplikasi', 'active' => false],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-gallery flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-gl-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderCollectionSection();
                    ?>
                </div>
            </div>

            <?php $this->renderModal(); ?>
        </main>
        <script src="/assets/vendor/masonry/masonry.pkgd.min.js" defer></script>
        <script src="/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js" defer></script>
        <script src="/assets/vendor/splide/splide.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-gl-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-gl-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-gl-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-gl-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-gl-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Galeri</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Gallery &bull; Koleksi Visual
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-gl-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="gallery-thumbnails" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-gl-gradient-text">Galeri</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Tata Letak Masonry dengan Filter &amp; Slider
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Jelajahi koleksi proyek pilihan yang disusun rapi dengan tata letak masonry, filter kategori, dan penampil layar penuh.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-grid" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Tata Letak Masonry
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="filter" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Filter Kategori
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="gallery-horizontal" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Splide Slider
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#koleksi" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Koleksi
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Fitur Galeri
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeaturesSection(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-gl-section-head">
                <h2 id="heading-fitur" class="ez-gl-section-title">Fitur Galeri</h2>
                <span class="ez-gl-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-gl-section-desc mt-3">
                Jelajahi galeri melalui tata letak masonry, filter kategori, dan penampil Splide layar penuh.
            </p>

            <ul class="ez-gl-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-gl-feature">
                        <span class="ez-gl-feature-icon ez-gl-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-gl-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-gl-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderCollectionSection(): void
    {
        ?>
        <section id="koleksi" aria-labelledby="heading-koleksi" class="scroll-mt-28">
            <div class="ez-gl-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-gl-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-gl-section-head">
                        <h2 id="heading-koleksi" class="ez-gl-section-title">Koleksi Galeri</h2>
                        <span class="ez-gl-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-gl-section-desc mt-3">
                        Pilih kategori untuk menyaring proyek yang ingin Anda lihat, lalu klik gambar untuk membuka tampilan slider.
                    </p>
                </div>

                <div class="ez-gl-panel-body p-5 sm:p-6">
                    <div class="ez-gl-toolbar flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div id="gallery-filters" class="ez-gl-filters flex flex-wrap gap-2" role="group" aria-label="Filter kategori galeri">
                            <?php foreach (self::FILTERS as $filter): ?>
                                <button
                                    type="button"
                                    data-filter="<?= self::e($filter['filter']) ?>"
                                    class="ez-gl-filter<?= $filter['active'] ? ' is-checked' : '' ?>"
                                    aria-pressed="<?= $filter['active'] ? 'true' : 'false' ?>"
                                ><?= self::e($filter['label']) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <p id="gallery-count" class="ez-gl-count" translate="no" aria-live="polite"></p>
                    </div>

                    <div id="gallery-grid" class="gallery-container ez-gl-grid mt-4"></div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderModal(): void
    {
        ?>
        <div
            id="splide-modal"
            class="splide-modal ez-gl-modal fixed inset-0 z-[9999] flex items-center justify-center transition-opacity duration-300 opacity-0 invisible pointer-events-none p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="gallery-modal-title"
            aria-hidden="true"
        >
            <div class="splide-modal-container ez-gl-modal-container relative flex max-h-[90vh] w-full max-w-5xl flex-col overflow-hidden">
                <h2 id="gallery-modal-title" class="sr-only">Galeri Proyek</h2>
                <div id="splide-main" class="splide ez-gl-splide min-h-0 flex-1">
                    <div class="splide__track h-full">
                        <ul class="splide__list h-full">
                            <!-- Slide items akan dirender di sini oleh JavaScript -->
                        </ul>
                    </div>
                </div>
                <button
                    id="splide-modal-close"
                    type="button"
                    class="ez-gl-modal-close absolute right-3 top-3 z-50 inline-flex h-10 w-10 items-center justify-center rounded-full"
                    aria-label="Tutup galeri"
                    translate="no"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new GalleryPage())->render();
