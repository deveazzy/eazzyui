<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class TimelinePage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#timeline-vertical', 'icon' => 'gallery-vertical', 'label' => 'Vertical Timeline'],
        ['href' => '#timeline-horizontal', 'icon' => 'move-horizontal', 'label' => 'Horizontal Step'],
        ['href' => '#timeline-list', 'icon' => 'list', 'label' => 'Simple List'],
        ['href' => '#timeline-compact', 'icon' => 'list-ordered', 'label' => 'Compact Timeline'],
        ['href' => '#timeline-cards', 'icon' => 'layout-list', 'label' => 'Card Timeline'],
        ['href' => '#timeline-progress', 'icon' => 'workflow', 'label' => 'Progress Steps'],
        ['href' => '#timeline-filter', 'icon' => 'filter', 'label' => 'Filter Interaktif'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi Resmi'],
    ];

    private const VERTICAL_ITEMS = [
        [
            'date' => 'Q1 Juni 2025',
            'icon' => 'lightbulb',
            'title' => 'Konsep & Riset Pasar',
            'description' => 'Mengidentifikasi kebutuhan pelaku usaha dan merumuskan konsep inti aplikasi.',
            'side' => 'right-timeline',
        ],
        [
            'date' => 'Q2 Juli 2025',
            'icon' => 'figma',
            'title' => 'Desain UI/UX & Perencanaan',
            'description' => 'Merancang antarmuka yang intuitif dan menyusun arsitektur teknis aplikasi.',
            'side' => 'left-timeline',
        ],
        [
            'date' => 'Q3 Agustus 2025',
            'icon' => 'code-2',
            'title' => 'Pengembangan Inti',
            'description' => 'Tim developer mulai membangun fitur-fitur utama dan fungsionalitas aplikasi.',
            'side' => 'right-timeline',
        ],
        [
            'date' => 'Q4 2025',
            'icon' => 'test-tube-2',
            'title' => 'Uji Coba Internal',
            'description' => 'Melakukan alpha testing untuk memastikan stabilitas dan kualitas aplikasi.',
            'side' => 'left-timeline',
        ],
        [
            'date' => 'Q1 2026',
            'icon' => 'rocket',
            'title' => 'Peluncuran Beta & Rilis',
            'description' => 'Aplikasi siap diluncurkan ke publik dan tersedia untuk diunduh.',
            'side' => 'right-timeline',
        ],
        [
            'date' => 'Q2 2026',
            'icon' => 'refresh-cw',
            'title' => 'Pembaruan Berkala',
            'description' => 'Rilis pembaruan fitur dan peningkatan performa berdasarkan masukan pengguna.',
            'side' => 'left-timeline',
        ],
    ];

    private const HORIZONTAL_STEPS = [
        ['icon' => 'check', 'dot' => 'bg-green-500', 'icon_class' => 'h-6 w-6', 'title' => 'Riset', 'description' => 'Analisis kebutuhan pengguna.'],
        ['icon' => 'check', 'dot' => 'bg-green-500', 'icon_class' => 'h-6 w-6', 'title' => 'Desain', 'description' => 'Membuat prototipe dan mockup.'],
        ['icon' => 'loader', 'dot' => 'bg-blue-600', 'icon_class' => 'h-6 w-6 animate-spin', 'title' => 'Development', 'description' => 'Proses coding sedang berjalan.'],
        ['icon' => 'rocket', 'dot' => 'bg-gray-400', 'icon_class' => 'h-6 w-6', 'title' => 'Rilis', 'description' => 'Peluncuran produk ke publik.'],
    ];

    private const SIMPLE_ITEMS = [
        ['date' => '10 Juni 2025', 'title' => 'Proyek Dimulai', 'description' => 'Kick-off meeting dan pembentukan tim inti.'],
        ['date' => '15 Juli 2025', 'title' => 'Desain Awal Selesai', 'description' => 'Wireframe dan mockup awal telah disetujui.'],
        ['date' => '28 Juli 2025', 'title' => 'Pengembangan Dimulai', 'description' => 'Tahap coding untuk fitur-fitur utama dimulai.'],
    ];

    private const COMPACT_ITEMS = [
        ['date' => '12 Jan 2026', 'title' => 'Rencana Sprint Disusun', 'description' => 'Prioritas fitur dan target rilis ditetapkan bersama tim produk.', 'tone' => 'bg-blue-600'],
        ['date' => '03 Feb 2026', 'title' => 'Komponen Inti Selesai', 'description' => 'Seluruh komponen dasar UI selesai diimplementasikan.', 'tone' => 'bg-indigo-600'],
        ['date' => '21 Mar 2026', 'title' => 'Pengujian Pengguna', 'description' => 'Sesi uji coba bersama pengguna awal mengumpulkan umpan balik.', 'tone' => 'bg-emerald-600'],
        ['date' => '18 Apr 2026', 'title' => 'Rilis Stabil', 'description' => 'Versi stabil dirilis dengan perbaikan bug dan dokumentasi baru.', 'tone' => 'bg-amber-500'],
    ];

    private const CARD_ITEMS = [
        [
            'date' => '10 Juni 2025',
            'title' => 'Kick-off Proyek',
            'description' => 'Tim inti dibentuk dan ruang lingkup proyek disepakati.',
            'icon' => 'flag',
            'color' => 'bg-blue-600',
            'badge' => 'Selesai',
            'badge_class' => 'bg-emerald-100 text-emerald-700',
            'owner' => 'Tim Produk',
        ],
        [
            'date' => '15 Juli 2025',
            'title' => 'Desain Disetujui',
            'description' => 'Wireframe dan prototipe utama mendapat persetujuan pemangku kepentingan.',
            'icon' => 'palette',
            'color' => 'bg-indigo-600',
            'badge' => 'Berjalan',
            'badge_class' => 'bg-blue-100 text-blue-700',
            'owner' => 'Tim Desain',
        ],
        [
            'date' => '28 Juli 2025',
            'title' => 'Pengembangan Fitur',
            'description' => 'Implementasi fitur utama dan integrasi komponen antarmuka.',
            'icon' => 'package',
            'color' => 'bg-amber-500',
            'badge' => 'Rencana',
            'badge_class' => 'bg-amber-100 text-amber-700',
            'owner' => 'Tim Developer',
        ],
    ];

    private const PROGRESS_STEPS = [
        ['icon' => 'check', 'title' => 'Pesanan Diterima', 'description' => 'Pembayaran terverifikasi.', 'state' => 'done'],
        ['icon' => 'package', 'title' => 'Sedang Diproses', 'description' => 'Pesanan sedang disiapkan.', 'state' => 'done'],
        ['icon' => 'truck', 'title' => 'Dalam Pengiriman', 'description' => 'Paket menuju alamat tujuan.', 'state' => 'current'],
        ['icon' => 'map-pin', 'title' => 'Diterima', 'description' => 'Paket sampai di tujuan.', 'state' => 'upcoming'],
    ];

    private const FILTER_ITEMS = [
        ['category' => 'desain', 'label' => 'Desain', 'date' => '12 Juni 2025', 'title' => 'Riset Pengguna', 'description' => 'Wawancara dengan target pengguna dan analisis kebutuhan.', 'icon' => 'eye'],
        ['category' => 'desain', 'label' => 'Desain', 'date' => '24 Juni 2025', 'title' => 'Wireframe Awal', 'description' => 'Menyusun kerangka halaman utama aplikasi.', 'icon' => 'palette'],
        ['category' => 'development', 'label' => 'Development', 'date' => '08 Juli 2025', 'title' => 'Setup Arsitektur', 'description' => 'Konfigurasi proyek, struktur folder, dan komponen dasar.', 'icon' => 'code-2'],
        ['category' => 'development', 'label' => 'Development', 'date' => '22 Juli 2025', 'title' => 'Fitur Inti', 'description' => 'Pengembangan modul utama dan integrasi data.', 'icon' => 'layers'],
        ['category' => 'rilis', 'label' => 'Rilis', 'date' => '05 Agustus 2025', 'title' => 'Beta Publik', 'description' => 'Peluncuran versi beta kepada pengguna terdaftar.', 'icon' => 'rocket'],
        ['category' => 'rilis', 'label' => 'Rilis', 'date' => '19 Agustus 2025', 'title' => 'Rilis Stabil', 'description' => 'Perbaikan bug dan rilis versi stabil pertama.', 'icon' => 'badge-check'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'MDN — Intersection Observer API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi animasi reveal saat elemen masuk viewport menggunakan IntersectionObserver.',
            'icon' => 'eye',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'MDN — CSS Transitions',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_transitions/Using_CSS_transitions',
            'domain' => 'developer.mozilla.org',
            'description' => 'Panduan transisi CSS untuk animasi opacity dan transform yang halus.',
            'icon' => 'sparkles',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tailwind CSS — Flexbox & Grid',
            'url' => 'https://tailwindcss.com/docs/flex',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Utilitas layout Flexbox dan Grid untuk menyusun timeline responsif.',
            'icon' => 'wind',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Lucide Icons',
            'url' => 'https://lucide.dev/icons/',
            'domain' => 'lucide.dev/icons',
            'description' => 'Katalog ikon Lucide untuk penanda tahapan dan status timeline.',
            'icon' => 'layers',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'W3C — CSS Transitions Module Level 1',
            'url' => 'https://www.w3.org/TR/css-transitions-1/',
            'domain' => 'w3.org/TR/css-transitions-1',
            'description' => 'Spesifikasi resmi W3C untuk CSS Transitions.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-amber-500',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'MDN — HTML List Elements',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/ol',
            'domain' => 'developer.mozilla.org',
            'description' => 'Elemen daftar berurutan untuk struktur konten timeline yang semantik.',
            'icon' => 'list',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-timeline flex-1 bg-slate-50">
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
                            'root_class' => 'ez-timeline',
                            'css_file' => '/css/ui-timeline.css',
                            'js_files' => [['src' => '/js/basic-js/timeline.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-tl-code-wrap',
                            'code_class' => 'ez-tl-code',
                            'copy_class' => 'ez-tl-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderVerticalTimeline();
                        $this->renderHorizontalTimeline();
                        $this->renderSimpleList();
                        $this->renderCompactTimeline();
                        $this->renderCardTimeline();
                        $this->renderProgressSteps();
                        $this->renderFilterTimeline();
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
        <header class="ez-tl-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tl-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tl-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tl-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Timeline</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Docs &bull; Timeline
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-tl-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="gallery-vertical" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Timeline <span class="ez-tl-gradient-text">Components</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Berbagai gaya untuk menampilkan data secara kronologis&mdash;dari vertical timeline,
                                    horizontal step, simple list, card timeline, hingga progress steps dan filter interaktif.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layers" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 9 Bagian Timeline
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Animasi Scroll Reveal
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-violet-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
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
        <nav class="ez-tl-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi timeline">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tl-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Item timeline muncul otomatis saat di-scroll. Coba filter kategori di bagian
                    <span class="font-semibold">Filter Interaktif</span> dan tombol <span class="font-semibold">Salin</span> pada kode.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa Itu Timeline?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Timeline adalah representasi visual dari serangkaian peristiwa atau tahapan yang diatur secara kronologis.
                        Ini adalah cara yang efektif untuk menceritakan kisah, menampilkan riwayat proyek, atau menunjukkan
                        perkembangan suatu proses dari waktu ke waktu. Timeline membantu pengguna memahami urutan kejadian dan
                        melihat hubungan antara satu peristiwa dengan peristiwa lainnya.
                    </p>
                    <p>
                        Penggunaan timeline sangat luas, mulai dari riwayat hidup, alur proyek, sejarah produk, hingga jadwal acara.
                        Desain timeline dapat bervariasi dari vertikal, horizontal, hingga daftar sederhana, disesuaikan dengan
                        kebutuhan presentasi data.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                            <i data-lucide="history" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">1. Kronologis</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">Menampilkan urutan peristiwa dari waktu ke waktu secara jelas.</p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                            <i data-lucide="sparkles" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">2. Visual</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">Garis, titik, dan ikon membantu memindai informasi dengan cepat.</p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                            <i data-lucide="target" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">3. Fleksibel</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">Tersedia versi vertikal, horizontal, daftar, hingga kartu status.</p>
                    </li>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderVerticalTimeline(): void
    {
        ?>
        <section id="timeline-vertical" class="scroll-mt-28" aria-labelledby="heading-vertical">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 01', 'heading-vertical', '1. Vertical Timeline', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout'); ?>

                <div class="ez-tl-preview">
                    <ol class="ez-tl-vertical">
                        <?php foreach (self::VERTICAL_ITEMS as $item): ?>
                            <li class="timeline-item <?= self::e($item['side']) ?> ez-tl-v-item">
                                <span class="ez-tl-v-dot">
                                    <i data-lucide="<?= self::e($item['icon']) ?>" class="h-6 w-6" aria-hidden="true"></i>
                                </span>
                                <div class="ez-tl-v-card">
                                    <p class="ez-tl-v-date"><?= self::e($item['date']) ?></p>
                                    <h3 class="ez-tl-v-title"><?= self::e($item['title']) ?></h3>
                                    <p class="ez-tl-v-desc"><?= self::e($item['description']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php $this->renderCodeBlock('code-vertical', <<<'CODE'
<ol class="timeline">
  <li class="timeline-item">
    <span class="dot"><i data-lucide="lightbulb"></i></span>
    <article class="card">
      <p class="date">Q1 Juni 2025</p>
      <h3>Konsep &amp; Riset Pasar</h3>
      <p>Mengidentifikasi kebutuhan pelaku usaha dan merumuskan konsep inti aplikasi.</p>
    </article>
  </li>
  <li class="timeline-item">
    <span class="dot"><i data-lucide="figma"></i></span>
    <article class="card">
      <p class="date">Q2 Juli 2025</p>
      <h3>Desain UI/UX &amp; Perencanaan</h3>
      <p>Merancang antarmuka yang intuitif dan menyusun arsitektur teknis aplikasi.</p>
    </article>
  </li>
</ol>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderHorizontalTimeline(): void
    {
        ?>
        <section id="timeline-horizontal" class="scroll-mt-28" aria-labelledby="heading-horizontal">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 02', 'heading-horizontal', '2. Horizontal Step Timeline', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/flex'); ?>

                <div class="ez-tl-preview">
                    <div class="ez-tl-hscroll">
                        <ol class="ez-tl-horizontal">
                            <?php foreach (self::HORIZONTAL_STEPS as $step): ?>
                                <li class="timeline-item ez-tl-h-step">
                                    <span class="ez-tl-h-dot <?= self::e($step['dot']) ?>">
                                        <i data-lucide="<?= self::e($step['icon']) ?>" class="<?= self::e($step['icon_class']) ?>" aria-hidden="true"></i>
                                    </span>
                                    <h3 class="ez-tl-h-title"><?= self::e($step['title']) ?></h3>
                                    <p class="ez-tl-h-desc"><?= self::e($step['description']) ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-horizontal', <<<'CODE'
<ol class="grid grid-cols-4 gap-4 text-center">
  <li>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-500 text-white">
      <i data-lucide="check"></i>
    </span>
    <h3 class="mt-4 font-bold">Riset</h3>
    <p class="text-sm text-slate-600">Analisis kebutuhan pengguna.</p>
  </li>
  <li>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-500 text-white">
      <i data-lucide="check"></i>
    </span>
    <h3 class="mt-4 font-bold">Desain</h3>
    <p class="text-sm text-slate-600">Membuat prototipe dan mockup.</p>
  </li>
  <li>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-600 text-white">
      <i data-lucide="loader" class="animate-spin"></i>
    </span>
    <h3 class="mt-4 font-bold">Development</h3>
    <p class="text-sm text-slate-600">Proses coding sedang berjalan.</p>
  </li>
  <li>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-400 text-white">
      <i data-lucide="rocket"></i>
    </span>
    <h3 class="mt-4 font-bold">Rilis</h3>
    <p class="text-sm text-slate-600">Peluncuran produk ke publik.</p>
  </li>
</ol>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSimpleList(): void
    {
        ?>
        <section id="timeline-list" class="scroll-mt-28" aria-labelledby="heading-list">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 03', 'heading-list', '3. Simple List Timeline', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/ol'); ?>

                <div class="ez-tl-preview">
                    <div class="space-y-8">
                        <?php foreach (self::SIMPLE_ITEMS as $item): ?>
                            <div class="timeline-item simple-list-item">
                                <div class="flex items-center">
                                    <div class="simple-list-dot"></div>
                                    <p class="font-semibold text-blue-600"><?= self::e($item['date']) ?></p>
                                </div>
                                <div class="ml-8">
                                    <h3 class="text-lg font-bold text-slate-900"><?= self::e($item['title']) ?></h3>
                                    <p class="mt-1 text-slate-600"><?= self::e($item['description']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-list', <<<'CODE'
<div class="space-y-8">
  <div class="simple-list-item relative pl-8">
    <div class="flex items-center">
      <span class="simple-list-dot"></span>
      <p class="font-semibold text-blue-600">10 Juni 2025</p>
    </div>
    <div class="ml-8">
      <h3 class="text-lg font-bold">Proyek Dimulai</h3>
      <p class="text-slate-600">Kick-off meeting dan pembentukan tim inti.</p>
    </div>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCompactTimeline(): void
    {
        ?>
        <section id="timeline-compact" class="scroll-mt-28" aria-labelledby="heading-compact">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 04', 'heading-compact', '4. Compact Timeline', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/border-width'); ?>

                <div class="ez-tl-preview">
                    <ol class="ez-tl-compact">
                        <?php foreach (self::COMPACT_ITEMS as $item): ?>
                            <li class="timeline-item ez-tl-compact-item">
                                <span class="ez-tl-compact-dot <?= self::e($item['tone']) ?>"></span>
                                <div class="ez-tl-compact-body">
                                    <p class="ez-tl-compact-date"><?= self::e($item['date']) ?></p>
                                    <h3 class="ez-tl-compact-title"><?= self::e($item['title']) ?></h3>
                                    <p class="ez-tl-compact-desc"><?= self::e($item['description']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php $this->renderCodeBlock('code-compact', <<<'CODE'
<ol class="space-y-6 border-l-2 border-slate-200 pl-6">
  <li class="relative">
    <span class="absolute -left-[1.85rem] top-1 h-3 w-3 rounded-full bg-blue-600 ring-4 ring-white"></span>
    <p class="text-xs font-semibold text-slate-500">12 Jan 2026</p>
    <h3 class="font-bold text-slate-900">Rencana Sprint Disusun</h3>
    <p class="text-sm text-slate-600">Prioritas fitur dan target rilis ditetapkan bersama tim produk.</p>
  </li>
</ol>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCardTimeline(): void
    {
        ?>
        <section id="timeline-cards" class="scroll-mt-28" aria-labelledby="heading-cards">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 05', 'heading-cards', '5. Card Timeline dengan Status', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/background-color'); ?>

                <div class="ez-tl-preview">
                    <ol class="ez-tl-cards">
                        <?php foreach (self::CARD_ITEMS as $item): ?>
                            <li class="timeline-item ez-tl-card-item">
                                <span class="ez-tl-card-dot <?= self::e($item['color']) ?>">
                                    <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <article class="ez-tl-card">
                                    <header class="ez-tl-card-header">
                                        <div>
                                            <p class="ez-tl-card-date"><?= self::e($item['date']) ?></p>
                                            <h3 class="ez-tl-card-title"><?= self::e($item['title']) ?></h3>
                                        </div>
                                        <span class="ez-tl-badge <?= self::e($item['badge_class']) ?>"><?= self::e($item['badge']) ?></span>
                                    </header>
                                    <p class="ez-tl-card-desc"><?= self::e($item['description']) ?></p>
                                    <footer class="ez-tl-card-footer">
                                        <span class="ez-tl-avatar"><?= self::e(substr($item['owner'], 0, 1)) ?></span>
                                        <span><?= self::e($item['owner']) ?></span>
                                    </footer>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php $this->renderCodeBlock('code-cards', <<<'CODE'
<ol class="space-y-6">
  <li class="flex gap-4">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white">
      <i data-lucide="flag"></i>
    </span>
    <article class="flex-1 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
      <header class="flex items-start justify-between gap-3">
        <div>
          <p class="text-xs text-slate-500">10 Juni 2025</p>
          <h3 class="font-bold text-slate-900">Kick-off Proyek</h3>
        </div>
        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Selesai</span>
      </header>
      <p class="mt-2 text-sm text-slate-600">Tim inti dibentuk dan ruang lingkup proyek disepakati.</p>
    </article>
  </li>
</ol>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderProgressSteps(): void
    {
        ?>
        <section id="timeline-progress" class="scroll-mt-28" aria-labelledby="heading-progress">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 06', 'heading-progress', '6. Progress Steps Timeline', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/flex'); ?>

                <div class="ez-tl-preview">
                    <ol class="ez-tl-progress">
                        <?php foreach (self::PROGRESS_STEPS as $step): ?>
                            <li class="timeline-item ez-tl-progress-step is-<?= self::e($step['state']) ?>">
                                <span class="ez-tl-progress-dot">
                                    <i data-lucide="<?= self::e($step['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <h3 class="ez-tl-progress-title"><?= self::e($step['title']) ?></h3>
                                <p class="ez-tl-progress-desc"><?= self::e($step['description']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php $this->renderCodeBlock('code-progress', <<<'CODE'
<ol class="grid grid-cols-1 gap-6 md:grid-cols-4">
  <li class="text-center">
    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-blue-600 text-white">
      <i data-lucide="check"></i>
    </span>
    <h3 class="mt-3 font-semibold">Pesanan Diterima</h3>
    <p class="text-sm text-slate-600">Pembayaran terverifikasi.</p>
  </li>
  <li class="text-center">
    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-blue-600 text-white ring-4 ring-blue-100">
      <i data-lucide="truck"></i>
    </span>
    <h3 class="mt-3 font-semibold">Dalam Pengiriman</h3>
    <p class="text-sm text-slate-600">Paket menuju alamat tujuan.</p>
  </li>
  <li class="text-center opacity-60">
    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-slate-200 text-slate-500">
      <i data-lucide="map-pin"></i>
    </span>
    <h3 class="mt-3 font-semibold">Diterima</h3>
    <p class="text-sm text-slate-600">Paket sampai di tujuan.</p>
  </li>
</ol>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFilterTimeline(): void
    {
        ?>
        <section id="timeline-filter" class="scroll-mt-28" aria-labelledby="heading-filter">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 07', 'heading-filter', '7. Filter Timeline Interaktif', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/data-attribute'); ?>

                <div class="ez-tl-preview">
                    <div class="ez-tl-filter-bar" role="group" aria-label="Filter kategori timeline">
                        <?php foreach (['semua' => 'Semua', 'desain' => 'Desain', 'development' => 'Development', 'rilis' => 'Rilis'] as $value => $label): ?>
                            <button type="button" class="ez-tl-filter-btn<?= $value === 'semua' ? ' is-active' : '' ?>" data-filter="<?= self::e($value) ?>" aria-pressed="<?= $value === 'semua' ? 'true' : 'false' ?>">
                                <?= self::e($label) ?>
                            </button>
                        <?php endforeach; ?>
                        <span id="timeline-filter-count" class="ez-tl-filter-count">6 item</span>
                    </div>

                    <ol id="timeline-filter-list" class="ez-tl-filter-list">
                        <?php foreach (self::FILTER_ITEMS as $item): ?>
                            <li class="ez-tl-filter-item" data-category="<?= self::e($item['category']) ?>">
                                <span class="ez-tl-filter-icon">
                                    <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <article class="ez-tl-filter-card">
                                    <header class="ez-tl-filter-header">
                                        <span class="ez-tl-filter-date"><?= self::e($item['date']) ?></span>
                                        <span class="ez-tl-filter-tag"><?= self::e($item['label']) ?></span>
                                    </header>
                                    <h3 class="ez-tl-filter-title"><?= self::e($item['title']) ?></h3>
                                    <p class="ez-tl-filter-desc"><?= self::e($item['description']) ?></p>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <?php $this->renderCodeBlock('code-filter', <<<'CODE'
<div role="group" aria-label="Filter kategori">
  <button type="button" data-filter="semua" aria-pressed="true">Semua</button>
  <button type="button" data-filter="desain" aria-pressed="false">Desain</button>
  <button type="button" data-filter="development" aria-pressed="false">Development</button>
  <button type="button" data-filter="rilis" aria-pressed="false">Rilis</button>
</div>
<ol>
  <li data-category="desain">Riset Pengguna</li>
  <li data-category="development">Fitur Inti</li>
  <li data-category="rilis">Beta Publik</li>
</ol>
CODE); ?>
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
                        Pelajari sumber resmi berikut untuk memahami animasi scroll reveal, transisi CSS, utilitas layout,
                        dan struktur daftar semantik.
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
        <header class="ez-tl-card-head">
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
        <div class="ez-tl-code-wrap">
            <button type="button" class="ez-tl-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-tl-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TimelinePage())->render();
