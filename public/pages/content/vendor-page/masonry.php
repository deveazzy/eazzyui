<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class MasonryPage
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
            'icon' => 'layout-grid',
            'title' => 'Tata Letak Kolom Dinamis',
            'text' => 'Menyusun item dengan tinggi berbeda ke kolom berikutnya yang tersedia tanpa celah kosong.',
        ],
        [
            'icon' => 'move-horizontal',
            'title' => 'Gutter Fleksibel',
            'text' => 'Atur jarak antarkolom dan transisi tata letak langsung dari panel demo.',
        ],
        [
            'icon' => 'copy',
            'title' => 'Kode Siap Salin',
            'text' => 'Salin konfigurasi Masonry yang dihasilkan untuk dipakai di proyek Anda.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'layout-grid',
            'color' => 'text-green-500',
            'title' => 'Tata Letak Adaptif',
            'text' => 'Mengatur item dengan tinggi bervariasi secara otomatis, mengisi ruang kosong untuk tampilan yang padat dan efisien.',
        ],
        [
            'icon' => 'smartphone',
            'color' => 'text-blue-500',
            'title' => 'Responsif Penuh',
            'text' => 'Menyesuaikan diri dengan sempurna pada berbagai ukuran layar, dari desktop hingga perangkat seluler.',
        ],
        [
            'icon' => 'brush',
            'color' => 'text-purple-500',
            'title' => 'Estetika Visual',
            'text' => 'Menciptakan tampilan galeri atau koleksi yang menarik dan profesional, menghilangkan area kosong yang tidak diinginkan.',
        ],
    ];

    private const DEMO_ITEMS = [
        [
            'class' => 'grid-item',
            'title' => 'Item 1',
            'paragraphs' => [
                'Ini adalah konten untuk item pertama yang lebih pendek.',
            ],
        ],
        [
            'class' => 'grid-item grid-item--width2',
            'title' => 'Item 2 (Lebar)',
            'paragraphs' => [
                'Konten yang lebih panjang untuk item yang lebih besar, menunjukkan bagaimana Masonry akan menyusunnya dengan rapi di dalam grid yang ada.',
            ],
        ],
        [
            'class' => 'grid-item',
            'title' => 'Item 3',
            'paragraphs' => [
                'Item ini juga memiliki konten yang ringkas.',
            ],
        ],
        [
            'class' => 'grid-item',
            'title' => 'Item 4',
            'paragraphs' => [
                'Konten di sini.',
            ],
        ],
        [
            'class' => 'grid-item',
            'title' => 'Item 5',
            'paragraphs' => [
                'Item ini agak tinggi karena teksnya lumayan panjang untuk contoh.',
                'Anda dapat melihat bagaimana Masonry akan menyusun ini dengan item lain.',
            ],
        ],
        [
            'class' => 'grid-item',
            'title' => 'Item 6',
            'paragraphs' => [
                'Item grid terakhir.',
            ],
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Masonry — Situs Resmi',
            'url' => 'https://masonry.desandro.com/',
            'domain' => 'masonry.desandro.com',
            'description' => 'Situs resmi Masonry dengan dokumentasi opsi, metode, dan contoh tata letak.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Masonry — Repositori GitHub',
            'url' => 'https://github.com/desandro/masonry',
            'domain' => 'github.com/desandro/masonry',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek Masonry.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Masonry — Paket npm',
            'url' => 'https://www.npmjs.com/package/masonry-layout',
            'domain' => 'npmjs.com/package/masonry-layout',
            'description' => 'Informasi paket npm masonry-layout beserta perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'Masonry — CDN unpkg',
            'url' => 'https://unpkg.com/browse/masonry-layout@4.2.2/dist/',
            'domain' => 'unpkg.com/browse/masonry-layout@4.2.2/dist',
            'description' => 'Berkas Masonry yang dapat dimuat langsung dari CDN unpkg.',
            'icon' => 'cloud',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Masonry — CDNjs',
            'url' => 'https://cdnjs.com/libraries/masonry',
            'domain' => 'cdnjs.com/libraries/masonry',
            'description' => 'Salinan CDN Masonry untuk memuat script dari internet.',
            'icon' => 'server',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'ImagesLoaded — Situs Resmi',
            'url' => 'https://imagesloaded.desandro.com/',
            'domain' => 'imagesloaded.desandro.com',
            'description' => 'Pustaka pendamping untuk memastikan gambar selesai dimuat sebelum Masonry menyusun grid.',
            'icon' => 'image',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    private const LIVE_SNIPPET = "// Kolom: 3, tinggi item: bervariasi\nconst grid = document.querySelector('#my-masonry-grid');\nconst msnry = new Masonry(grid, {\n  itemSelector: '.grid-item',\n  columnWidth: '.grid-sizer',\n  percentPosition: true,\n  gutter: 10,\n  transitionDuration: '0.4s'\n});\nmsnry.layout();";

    public function render(): void
    {
        ?>
        <main class="ez-masonry flex-1 bg-slate-50">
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
                            'root_class' => 'ez-masonry',
                            'css_file' => '/css/ui-masonry.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/masonry.js', 'module' => true],
                            ],
                            'vendor_scripts' => [
                                '/assets/vendor/masonry/masonry.pkgd.min.js',
                            ],
                            'code_wrap_class' => 'ez-ms-code-wrap',
                            'code_class' => 'ez-ms-code',
                            'copy_class' => 'ez-ms-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBenefits();
                        $this->renderExample();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>

                <div id="masonry-copy-notification" class="ez-ms-toast" role="status" aria-live="polite" translate="no">Kode disalin ke clipboard.</div>
            </div>
        </main>
        <script src="/assets/vendor/masonry/masonry.pkgd.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-ms-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-ms-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-ms-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-ms-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Masonry</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; Masonry
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-ms-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="layout-grid" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://masonry.desandro.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">Masonry</a>
                                    <span class="ez-ms-gradient-text">Tata Letak Grid Responsif Berbasis Kolom.</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Susun item dengan tinggi berbeda menjadi tata letak kolom yang rapat dan rapi seperti susunan batu bata,
                                    lengkap dengan kontrol demo interaktif untuk mencoba setiap opsi.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-checks" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 3 Langkah Pemasangan
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 3 Manfaat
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
        <nav class="ez-ms-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Masonry">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-ms-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Atur jumlah kolom, gutter, transisi, dan variasi tinggi item, lalu lihat Masonry menyusun ulang grid secara langsung.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Masonry?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Masonry adalah *library* tata letak grid JavaScript yang sangat populer. Berbeda dengan grid tradisional yang mengatur item dalam baris dan kolom yang kaku, Masonry mengatur elemen-elemen dalam tata letak seperti "batu bata" yang tersusun rapi. Ini sangat berguna untuk menampilkan koleksi item dengan tinggi yang bervariasi, seperti gambar galeri atau kartu berita, sehingga tidak ada ruang kosong yang mengganggu di antara baris.
                    </p>
                    <p>
                        Masonry bekerja dengan menempatkan elemen di posisi vertikal berikutnya yang tersedia dalam grid, mirip dengan seorang tukang batu yang mengisi ruang kosong. Hasilnya adalah tata letak yang padat dan efisien secara visual, yang secara otomatis menyesuaikan diri dengan lebar layar (responsif).
                    </p>
                    <p>
                        Kunjungi situs resmi Masonry untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://masonry.desandro.com/" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:underline">Masonry</a>.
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

                <div class="ez-ms-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via CDN</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Masonry dapat dimuat langsung dari CDN atau memakai file vendor proyek:
                        </p>
                        <pre class="ez-ms-snippet mt-3"><code class="language-html">&lt;script src="https://unpkg.com/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Di proyek ini, file vendor tersedia di
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/masonry/masonry.pkgd.min.js</code>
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
                <header class="ez-ms-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan Dasar</p>
                        <h2 id="heading-panduan-penggunaan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Panduan Pemasangan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Ikuti langkah-langkah berikut untuk mengintegrasikan Masonry ke dalam proyek Anda:
                        </p>
                    </div>
                    <a href="https://masonry.desandro.com/options.html" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700">
                        Lihat Panduan Penggunaan <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-ms-preview">
                    <ol class="ez-ms-steps space-y-6 text-sm text-slate-600 md:text-base">
                        <?php foreach ($steps as $step): ?>
                            <li>
                                <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                                <p class="mt-1"><?= self::e($step['text']) ?></p>
                                <div class="ez-ms-code-wrap mt-3">
                                    <button type="button" class="ez-ms-copy-btn" data-copy-target="<?= self::e($step['code_id']) ?>" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-ms-code"><code id="<?= self::e($step['code_id']) ?>" class="language-<?= self::e($step['lang']) ?>"><?= self::e($step['code']) ?></code></pre>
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
                'code_id' => 'masonry-code-1',
                'lang' => 'bash',
                'code' => 'npm install masonry-layout',
            ],
            [
                'title' => 'Struktur HTML:',
                'text' => 'Buat kontainer untuk grid Anda dengan kelas `grid` dan elemen untuk setiap item dengan kelas `grid-item`. Anda juga dapat menambahkan elemen `grid-sizer` untuk mengontrol lebar kolom.',
                'code_id' => 'masonry-code-2',
                'lang' => 'html',
                'code' => <<<'CODE'
<div class="grid">
    <div class="grid-sizer"></div> <!-- Opsional: Untuk mengontrol lebar kolom -->
    <div class="grid-item">...</div>
    <div class="grid-item">...</div>
    <!-- Tambahkan item grid lainnya -->
</div>
CODE,
            ],
            [
                'title' => 'Inisialisasi dengan JavaScript:',
                'text' => 'Gunakan JavaScript untuk menginisialisasi Masonry pada kontainer grid Anda. Penting untuk memastikan semua gambar (atau media lain) dalam grid telah dimuat sebelum menginisialisasi Masonry. Anda dapat menggunakan ImagesLoaded untuk ini.',
                'code_id' => 'masonry-code-3',
                'lang' => 'javascript',
                'code' => <<<'CODE'
// Impor library
import Masonry from 'masonry-layout';
import imagesLoaded from 'imagesloaded'; // Opsional: Pastikan ImagesLoaded juga diimpor jika diperlukan

document.addEventListener('DOMContentLoaded', function() {
    var grid = document.querySelector('.grid');

    // Pastikan media dimuat sebelum inisialisasi Masonry
    // Direkomendasikan menggunakan ImagesLoaded untuk konten dengan gambar
    imagesLoaded( grid, function() { // Gunakan imagesLoaded jika ada gambar
        var msnry = new Masonry( grid, {
            itemSelector: '.grid-item',
            columnWidth: '.grid-sizer',
            percentPosition: true,
            gutter: 10
        });
        console.log('Masonry diinisialisasi setelah media dimuat!');
    });

    // Jika tidak ada gambar atau media yang perlu dimuat, bisa langsung inisialisasi:
    // var msnry = new Masonry( grid, {
    //   itemSelector: '.grid-item',
    //   columnWidth: '.grid-sizer',
    //   percentPosition: true,
    //   gutter: 10
    // });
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Masonry</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Masonry membantu menyusun konten dengan tinggi berbeda agar setiap ruang terisi rapi dan efisien.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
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
                <header class="ez-ms-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Contoh</p>
                        <h2 id="heading-contoh-penerapan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Contoh Penerapan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Ubah pengaturan tata letak lalu susun ulang grid untuk melihat Masonry bekerja secara langsung.
                        </p>
                    </div>
                    <a href="https://masonry.desandro.com/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700">
                        Situs Resmi <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-ms-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Berikut adalah contoh tata letak Masonry. Perhatikan bagaimana item-item dengan tinggi yang berbeda tersusun rapi tanpa celah kosong.
                    </p>

                    <div class="ez-ms-demo-card">
                        <div class="ez-ms-demo-layout">
                            <div class="ez-ms-demo-stage-panel">
                                <p class="ez-ms-group-title">Area Demo</p>
                                <div class="ez-ms-stage-chrome" aria-hidden="true">
                                    <span class="ez-ms-stage-dot ez-ms-stage-dot--red"></span>
                                    <span class="ez-ms-stage-dot ez-ms-stage-dot--amber"></span>
                                    <span class="ez-ms-stage-dot ez-ms-stage-dot--green"></span>
                                    <span class="ez-ms-stage-url">ui.eaz-zy.site/masonry</span>
                                </div>
                                <div class="ez-ms-stage-body">
                                    <div class="grid" id="my-masonry-grid" data-columns="3">
                                        <div class="grid-sizer"></div>
                                        <?php foreach (self::DEMO_ITEMS as $item): ?>
                                            <div class="<?= self::e($item['class']) ?>">
                                                <h4 class="ez-ms-item-title"><?= self::e($item['title']) ?></h4>
                                                <?php foreach ($item['paragraphs'] as $index => $paragraph): ?>
                                                    <p class="ez-ms-item-text<?= $index > 0 ? ' mt-1' : '' ?>"><?= self::e($paragraph) ?></p>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <p id="masonry-status" class="ez-ms-status" role="status" aria-live="polite" translate="no">Grid siap: 6 item tersusun dalam 3 kolom.</p>
                                <div class="ez-ms-button-grid">
                                    <button type="button" id="masonry-layout-btn" class="ez-ms-play-btn ez-ms-play-btn--layout">
                                        <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>
                                        Susun Ulang
                                    </button>
                                    <button type="button" id="masonry-reset-btn" class="ez-ms-play-btn ez-ms-play-btn--reset">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        Atur Ulang
                                    </button>
                                </div>
                            </div>

                            <div class="ez-ms-demo-control-panel">
                                <p class="ez-ms-group-title">Pengaturan Tata Letak</p>
                                <div class="ez-ms-control-grid">
                                    <div class="ez-ms-field">
                                        <label for="masonry-columns" class="ez-ms-field-label">Jumlah Kolom</label>
                                        <select id="masonry-columns" class="ez-ms-select">
                                            <option value="2">2 Kolom</option>
                                            <option value="3" selected>3 Kolom</option>
                                            <option value="4">4 Kolom</option>
                                        </select>
                                    </div>
                                    <div class="ez-ms-field">
                                        <label for="masonry-gutter" class="ez-ms-field-label">Jarak Gutter</label>
                                        <select id="masonry-gutter" class="ez-ms-select">
                                            <option value="0">0 px (rapat)</option>
                                            <option value="10" selected>10 px (default)</option>
                                            <option value="20">20 px</option>
                                        </select>
                                    </div>
                                    <div class="ez-ms-field">
                                        <label for="masonry-transition" class="ez-ms-field-label">Transisi Tata Letak</label>
                                        <select id="masonry-transition" class="ez-ms-select">
                                            <option value="0.2s">Cepat (0,2 dtk)</option>
                                            <option value="0.4s" selected>Normal (0,4 dtk)</option>
                                            <option value="0s">Tanpa animasi</option>
                                        </select>
                                    </div>
                                    <div class="ez-ms-field">
                                        <label for="masonry-heights" class="ez-ms-field-label">Tinggi Item</label>
                                        <select id="masonry-heights" class="ez-ms-select">
                                            <option value="varied" selected>Bervariasi (default)</option>
                                            <option value="uniform">Seragam</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="ez-ms-output">
                                    <p class="ez-ms-group-title">Kode konfigurasi</p>
                                    <div class="ez-ms-code-wrap">
                                        <button type="button" class="ez-ms-copy-btn" data-copy-target="masonry-live-code" aria-label="Salin kode">
                                            <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                        </button>
                                        <pre class="ez-ms-code"><code id="masonry-live-code" translate="no"><?= self::e(self::LIVE_SNIPPET) ?></code></pre>
                                    </div>
                                    <p class="ez-ms-meta" id="masonry-config-summary" translate="no">Konfigurasi: 3 kolom, gutter 10 px, transisi 0,4 dtk, tinggi bervariasi.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="mt-6 text-sm text-slate-600 md:text-base">Grid akan menyesuaikan diri secara responsif saat Anda mengubah ukuran jendela browser.</p>

                    <p class="mt-6 text-sm leading-relaxed text-slate-600 md:text-base">
                        Untuk menginisialisasi contoh Masonry di atas, gunakan kode JavaScript berikut. Pastikan Anda sudah mengimpor Masonry dan semua gambar dalam grid sudah dimuat (misalnya, menggunakan ImagesLoaded) sebelum memanggil inisialisasi Masonry.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Masonry dan ImagesLoaded berikut untuk memahami opsi tata letak,
                        paket npm, dan cara memuat gambar sebelum menyusun grid.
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

(new MasonryPage())->render();
