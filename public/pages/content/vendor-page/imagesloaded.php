<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class ImagesLoadedPage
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
            'icon' => 'image',
            'title' => 'Deteksi Gambar Akurat',
            'text' => 'Memantau setiap gambar dalam kontainer dan menjalankan tata letak setelah semuanya selesai dimuat.',
        ],
        [
            'icon' => 'activity',
            'title' => 'Event Progres Lengkap',
            'text' => 'Menyediakan event progress, always, done, dan fail untuk mengontrol alur pemuatan.',
        ],
        [
            'icon' => 'layout-grid',
            'title' => 'Kompatibel dengan Masonry',
            'text' => 'Bekerja mulus bersama Masonry atau Isotope untuk galeri dengan tinggi dinamis.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'check-circle',
            'color' => 'text-green-500',
            'title' => 'Mencegah Layout Shift',
            'text' => 'Memastikan tata letak dihitung setelah semua gambar memiliki dimensi yang tepat, menghindari pergeseran konten mendadak.',
        ],
        [
            'icon' => 'scan',
            'color' => 'text-yellow-500',
            'title' => 'Deteksi Media Komprehensif',
            'text' => 'Tidak hanya gambar, tetapi juga elemen media lain seperti `&lt;video&gt;` dan `&lt;canvas&gt;`.',
        ],
        [
            'icon' => 'link',
            'color' => 'text-blue-500',
            'title' => 'Integrasi Mudah',
            'text' => 'Dirancang untuk bekerja secara mulus dengan library tata letak seperti Masonry atau Isotope.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'ImagesLoaded — Situs Resmi',
            'url' => 'https://imagesloaded.desandro.com/',
            'domain' => 'imagesloaded.desandro.com',
            'description' => 'Situs resmi ImagesLoaded dengan dokumentasi API, opsi, dan contoh pemakaian.',
            'icon' => 'globe',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'ImagesLoaded — Repositori GitHub',
            'url' => 'https://github.com/desandro/imagesloaded',
            'domain' => 'github.com/desandro/imagesloaded',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek ImagesLoaded.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'ImagesLoaded — Paket npm',
            'url' => 'https://www.npmjs.com/package/imagesloaded',
            'domain' => 'npmjs.com/package/imagesloaded',
            'description' => 'Informasi paket npm imagesloaded beserta perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'ImagesLoaded — CDN unpkg',
            'url' => 'https://unpkg.com/browse/imagesloaded@4.1.4/',
            'domain' => 'unpkg.com/browse/imagesloaded@4.1.4',
            'description' => 'Berkas ImagesLoaded yang dapat dimuat langsung dari CDN unpkg.',
            'icon' => 'cloud',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'ImagesLoaded — CDNjs',
            'url' => 'https://cdnjs.com/libraries/imagesloaded',
            'domain' => 'cdnjs.com/libraries/imagesloaded',
            'description' => 'Salinan CDN ImagesLoaded untuk memuat script dari internet.',
            'icon' => 'server',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Masonry — Situs Resmi',
            'url' => 'https://masonry.desandro.com/',
            'domain' => 'masonry.desandro.com',
            'description' => 'Pustaka tata letak pendamping yang bekerja sama dengan ImagesLoaded untuk menyusun grid.',
            'icon' => 'layout-grid',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
    ];

    private const LIVE_SNIPPET = "// Gambar: 5, background: nonaktif, fade 0,5 dtk\nconst gallery = document.querySelector('#my-gallery');\nconst imgLoad = imagesLoaded(gallery, { background: false });\n\nimgLoad.on('progress', (instance, image) => {\n  image.img.parentNode.classList.add('loaded');\n});\n\nimgLoad.on('always', () => {\n  console.log('Semua gambar selesai dimuat!');\n});";

    public function render(): void
    {
        ?>
        <main class="ez-imagesloaded flex-1 bg-slate-50">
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
                            'root_class' => 'ez-imagesloaded',
                            'css_file' => '/css/ui-imagesloaded.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/imagesloaded.js', 'module' => true],
                            ],
                            'vendor_scripts' => [
                                '/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js',
                            ],
                            'code_wrap_class' => 'ez-il-code-wrap',
                            'code_class' => 'ez-il-code',
                            'copy_class' => 'ez-il-copy-btn',
                            'accent' => 'teal',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBenefits();
                        $this->renderExample();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>

                <div id="imagesloaded-copy-notification" class="ez-il-toast" role="status" aria-live="polite" translate="no">Kode disalin ke clipboard.</div>
            </div>
        </main>
        <script src="/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-il-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-il-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-il-glow-teal pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-il-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">ImagesLoaded</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-teal-400/25 bg-teal-400/10 px-4 py-1.5 text-xs font-medium text-teal-200">
                            <span class="flex h-2 w-2 rounded-full bg-teal-400"></span>
                            EazZy UI Library &bull; ImagesLoaded
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-il-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-teal-500/20 text-teal-300 ring-1 ring-teal-400/30 sm:flex">
                                <i data-lucide="image" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://imagesloaded.desandro.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-teal-200">ImagesLoaded</a>
                                    <span class="ez-il-gradient-text">Deteksi Pemuatan Gambar untuk Tata Letak yang Sempurna.</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Pastikan semua gambar selesai dimuat sebelum Masonry atau tata letak lain dihitung,
                                    lengkap dengan kontrol demo interaktif untuk memantau event pemuatan.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-checks" class="h-3.5 w-3.5 text-teal-300" aria-hidden="true"></i> 2 Langkah Pemasangan
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 3 Manfaat
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#pengantar" class="inline-flex items-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/25 transition-colors hover:bg-teal-400">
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
        <nav class="ez-il-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi ImagesLoaded">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-il-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-teal-100 bg-teal-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-teal-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-teal-700/80">
                    Pantau progres pemuatan gambar, event, dan kode konfigurasi ImagesLoaded langsung dari panel demo.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu ImagesLoaded?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        ImagesLoaded adalah library JavaScript kecil yang mendeteksi kapan gambar dan elemen media lainnya dalam sebuah kontainer telah selesai dimuat sepenuhnya. Ini sangat penting untuk tata letak yang akurat dan mencegah "lompatan" visual (Cumulative Layout Shift) yang tidak diinginkan, terutama ketika bekerja dengan grid atau layout dinamis di mana dimensi elemen sangat bergantung pada ukuran gambar yang dimuat.
                    </p>
                    <p>
                        Dalam konteks halaman <a href="https://ui.eaz-zy.site/gallery" class="font-semibold text-teal-600 hover:underline">Galeri</a> dan penggunaan Masonry, ImagesLoaded menjadi pasangan yang sempurna. Masonry membutuhkan ukuran item yang akurat untuk menghitung tata letak, dan ImagesLoaded memastikan bahwa semua gambar telah selesai dimuat sehingga Masonry dapat bekerja dengan data dimensi yang benar.
                    </p>
                    <p>
                        Kunjungi situs resmi ImagesLoaded untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://imagesloaded.desandro.com/" target="_blank" rel="noopener noreferrer" class="font-semibold text-teal-600 hover:underline">ImagesLoaded</a>.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-600 text-white shadow-md shadow-teal-600/20">
                                <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($feature['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($feature['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-il-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-teal-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via CDN</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            ImagesLoaded dapat dimuat langsung dari CDN atau memakai file vendor proyek:
                        </p>
                        <pre class="ez-il-snippet mt-3"><code class="language-html">&lt;script src="https://unpkg.com/imagesloaded@4.1.4/imagesloaded.pkgd.min.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Di proyek ini, file vendor tersedia di
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/imagesloaded/imagesloaded.pkgd.min.js</code>
                            dan dimuat khusus halaman ini.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderLegacyGuide(): void
    {
        $steps = $this->legacySteps();
        ?>
        <section id="panduan-penggunaan" class="scroll-mt-28" aria-labelledby="heading-panduan-penggunaan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-il-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Panduan Dasar</p>
                        <h2 id="heading-panduan-penggunaan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Panduan Pemasangan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Ikuti langkah-langkah berikut untuk mengintegrasikan ImagesLoaded ke dalam proyek Anda:
                        </p>
                    </div>
                    <a href="https://imagesloaded.desandro.com/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-teal-600 transition-colors hover:text-teal-700">
                        Lihat Panduan Penggunaan <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-il-preview">
                    <ol class="ez-il-steps space-y-6 text-sm text-slate-600 md:text-base">
                        <?php foreach ($steps as $step): ?>
                            <li>
                                <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                                <p class="mt-1"><?= self::e($step['text']) ?></p>
                                <div class="ez-il-code-wrap mt-3">
                                    <button type="button" class="ez-il-copy-btn" data-copy-target="<?= self::e($step['code_id']) ?>" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-il-code"><code id="<?= self::e($step['code_id']) ?>" class="language-<?= self::e($step['lang']) ?>"><?= self::e($step['code']) ?></code></pre>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </article>
        </section>
        <?php
    }

    private function legacySteps(): array
    {
        return [
            [
                'title' => 'Instalasi via npm:',
                'text' => 'Buka terminal di direktori root proyek Anda dan jalankan perintah:',
                'code_id' => 'imagesloaded-code-1',
                'lang' => 'bash',
                'code' => 'npm install imagesloaded',
            ],
            [
                'title' => 'Inisialisasi dengan JavaScript:',
                'text' => 'Gunakan JavaScript untuk mendeteksi pemuatan gambar. Contoh di bawah menunjukkan bagaimana menggunakannya sebelum menginisialisasi Masonry atau melakukan tata letak lainnya.',
                'code_id' => 'imagesloaded-code-2',
                'lang' => 'javascript',
                'code' => <<<'CODE'
// Impor library
import imagesLoaded from 'imagesloaded';
import Masonry from 'masonry-layout'; // Asumsi Masonry juga diimpor

// Tunggu hingga DOM siap
document.addEventListener('DOMContentLoaded', function() {
    var grid = document.querySelector('.grid');

    // Gunakan imagesLoaded untuk mendeteksi saat semua gambar dalam grid selesai dimuat
    imagesLoaded( grid, function() {
      // Setelah semua gambar dimuat, baru inisialisasi Masonry
      var msnry = new Masonry( grid, {
        itemSelector: '.grid-item',
        percentPosition: true
      });
      console.log('Semua gambar dimuat dan Masonry diinisialisasi!');
    });
});
CODE,
            ],
        ];
    }

    private function renderBenefits(): void
    {
        ?>
        <section id="manfaat" class="scroll-mt-28" aria-labelledby="heading-manfaat">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat ImagesLoaded</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        ImagesLoaded memastikan tata letak dihitung setelah semua gambar selesai dimuat sehingga konten tidak bergeser mendadak.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <i data-lucide="<?= self::e($benefit['icon']) ?>" class="mt-1 h-6 w-6 shrink-0 <?= self::e($benefit['color']) ?>" aria-hidden="true"></i>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= $benefit['text'] ?></p>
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
                <header class="ez-il-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Contoh</p>
                        <h2 id="heading-contoh-penerapan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Contoh Penerapan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Ubah pengaturan deteksi lalu jalankan ulang demo untuk melihat ImagesLoaded memantau gambar secara langsung.
                        </p>
                    </div>
                    <a href="https://imagesloaded.desandro.com/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-teal-600 transition-colors hover:text-teal-700">
                        Situs Resmi <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-il-preview">
                    <p class="mb-6 max-w-3xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Contoh di bawah menunjukkan bagaimana ImagesLoaded digunakan untuk memastikan gambar-gambar dimuat sebelum memicu tata letak grid, yang krusial untuk galeri yang rapi. Video YouTube disertakan terpisah karena ImagesLoaded tidak mendeteksi pemuatan iframe.
                    </p>

                    <div class="ez-il-demo-card">
                        <div class="ez-il-demo-layout">
                            <div class="ez-il-demo-stage-panel">
                                <p class="ez-il-group-title">Area Demo</p>
                                <div class="ez-il-stage-chrome" aria-hidden="true">
                                    <span class="ez-il-stage-dot ez-il-stage-dot--red"></span>
                                    <span class="ez-il-stage-dot ez-il-stage-dot--amber"></span>
                                    <span class="ez-il-stage-dot ez-il-stage-dot--green"></span>
                                    <span class="ez-il-stage-url">ui.eaz-zy.site/imagesloaded</span>
                                </div>
                                <div class="ez-il-stage-body">
                                    <div class="gallery-container" id="my-gallery">
                                        <div class="gallery-item" style="width: 180px;"><img src="https://placehold.co/180x100/A2E3FE/000?text=Gambar 1" alt="Gambar 1" onerror="this.src='https://placehold.co/180x100/E0E0E0/555?text=Error'"></div>
                                        <div class="gallery-item" style="width: 220px;"><img src="https://placehold.co/220x150/B5EEA9/000?text=Gambar 2" alt="Gambar 2" onerror="this.src='https://placehold.co/220x150/E0E0E0/555?text=Error'"></div>
                                        <div class="gallery-item" style="width: 300px;">
                                            <div class="video-responsive">
                                                <iframe
                                                    src="https://www.youtube.com/embed/a8-yGm49kqk?rel=0"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%;"
                                                ></iframe>
                                            </div>
                                            <p class="text-sm mt-2">Contoh Video YouTube</p>
                                        </div>
                                        <div class="gallery-item" style="width: 150px;"><img src="https://placehold.co/150x80/FFC99C/000?text=Gambar 3" alt="Gambar 3" onerror="this.src='https://placehold.co/150x80/E0E0E0/555?text=Error'"></div>
                                        <div class="gallery-item" style="width: 200px;"><img src="https://placehold.co/200x120/E8BCEF/000?text=Gambar 4" alt="Gambar 4" onerror="this.src='https://placehold.co/200x120/E0E0E0/555?text=Error'"></div>
                                        <div class="gallery-item" style="width: 190px;"><img src="https://placehold.co/190x130/B4E4D2/000?text=Gambar 5" alt="Gambar 5" onerror="this.src='https://placehold.co/190x130/E0E0E0/555?text=Error'"></div>
                                    </div>
                                    <p class="ez-il-caption">Perhatikan bagaimana gambar dan video muncul dengan mulus setelah dimuat.</p>
                                </div>

                                <p id="imagesloaded-status" class="ez-il-status" role="status" aria-live="polite" translate="no">Mendeteksi pemuatan gambar...</p>

                                <div class="ez-il-progress-wrap">
                                    <div class="ez-il-progress-head">
                                        <span class="ez-il-group-title">Progres Pemuatan</span>
                                        <span id="imagesloaded-progress-label" class="ez-il-progress-label" translate="no">0 dari 0 gambar diproses</span>
                                    </div>
                                    <div id="imagesloaded-progress" class="ez-il-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Progres pemuatan gambar">
                                        <span id="imagesloaded-progress-bar" class="ez-il-progress-bar"></span>
                                    </div>
                                </div>

                                <div class="ez-il-button-grid">
                                    <button type="button" id="imagesloaded-reload-btn" class="ez-il-play-btn ez-il-play-btn--reload">
                                        <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>
                                        Deteksi Ulang
                                    </button>
                                    <button type="button" id="imagesloaded-reset-btn" class="ez-il-play-btn ez-il-play-btn--reset">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        Atur Ulang
                                    </button>
                                </div>
                            </div>

                            <div class="ez-il-demo-control-panel">
                                <p class="ez-il-group-title">Pengaturan Demo</p>
                                <div class="ez-il-control-grid">
                                    <div class="ez-il-field">
                                        <label for="imagesloaded-background" class="ez-il-field-label">Deteksi Background</label>
                                        <select id="imagesloaded-background" class="ez-il-select">
                                            <option value="false" selected>Nonaktif (default)</option>
                                            <option value="true">Aktif</option>
                                        </select>
                                    </div>
                                    <div class="ez-il-field">
                                        <label for="imagesloaded-fade" class="ez-il-field-label">Durasi Fade</label>
                                        <select id="imagesloaded-fade" class="ez-il-select">
                                            <option value="0.2s">Cepat (0,2 dtk)</option>
                                            <option value="0.5s" selected>Normal (0,5 dtk)</option>
                                            <option value="1s">Lambat (1 dtk)</option>
                                        </select>
                                    </div>
                                </div>
                                <p class="ez-il-note">Perubahan pengaturan langsung menjalankan ulang deteksi gambar.</p>

                                <div class="ez-il-output">
                                    <p class="ez-il-group-title">Kode konfigurasi</p>
                                    <div class="ez-il-code-wrap">
                                        <button type="button" class="ez-il-copy-btn" data-copy-target="imagesloaded-live-code" aria-label="Salin kode">
                                            <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                        </button>
                                        <pre class="ez-il-code"><code id="imagesloaded-live-code" translate="no"><?= self::e(self::LIVE_SNIPPET) ?></code></pre>
                                    </div>
                                    <p class="ez-il-meta" id="imagesloaded-config-summary" translate="no">Konfigurasi: background nonaktif, durasi fade 0,5 dtk.</p>
                                </div>

                                <div class="ez-il-log-panel">
                                    <p class="ez-il-group-title">Log Event</p>
                                    <ul id="imagesloaded-log" class="ez-il-log" translate="no"></ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="mt-8 text-sm leading-relaxed text-slate-600 md:text-base">
                        Untuk melihat bagaimana ImagesLoaded bekerja, Anda bisa memantau konsol browser Anda. Event `always` akan terpicu setelah semua gambar dalam kontainer `my-gallery` selesai dimuat. Perlu diingat, ImagesLoaded mendeteksi pemuatan iframe itu sendiri, bukan konten video di dalamnya, dan kami telah memastikan iframe YouTube terlihat secara default.
                    </p>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi ImagesLoaded dan Masonry berikut untuk memahami API, event, paket npm,
                        dan cara memuat gambar sebelum menyusun tata letak.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-teal-200 hover:bg-white">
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

(new ImagesLoadedPage())->render();
