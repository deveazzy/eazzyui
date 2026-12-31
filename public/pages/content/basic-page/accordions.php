<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class AccordionsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'list', 'label' => 'Gaya Dasar'],
        ['href' => '#ikon', 'icon' => 'sparkles', 'label' => 'Dengan Ikon'],
        ['href' => '#faq', 'icon' => 'circle-help', 'label' => 'FAQ (Multi)'],
        ['href' => '#garis', 'icon' => 'list-tree', 'label' => 'Gaya Garis'],
        ['href' => '#kotak', 'icon' => 'boxes', 'label' => 'Gaya Kartu'],
        ['href' => '#terkontrol', 'icon' => 'sliders-horizontal', 'label' => 'Terkontrol'],
        ['href' => '#bersarang', 'icon' => 'folder-tree', 'label' => 'Bersarang'],
        ['href' => '#pencarian', 'icon' => 'search', 'label' => 'Pencarian'],
        ['href' => '#dinamis', 'icon' => 'square-plus', 'label' => 'Dinamis'],
        ['href' => '#ajax', 'icon' => 'database', 'label' => 'AJAX'],
        ['href' => '#panduan', 'icon' => 'keyboard', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'layers',
            'title' => 'Konten Ringkas',
            'text' => 'Menyembunyikan detail panjang di balik header yang mudah dipindai sehingga halaman tetap rapi dan fokus.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Aksesibel & Keyboard',
            'text' => 'Setiap header memakai tombol asli dengan aria-expanded, aria-controls, dan panel berlabel yang dapat dipindah dengan keyboard.',
        ],
        [
            'icon' => 'zap',
            'title' => 'Variatif & Dinamis',
            'text' => 'Mulai dari gaya dasar, ikon, FAQ multi-buka, garis, kartu, kontrol buka-tutup, bersarang, pencarian, tambah item, hingga konten AJAX.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'accessibility',
            'title' => 'Struktur tombol & ARIA yang benar',
            'text' => 'Bungkus header dengan heading dan tombol asli. Pasang aria-expanded pada tombol, aria-controls menuju id panel, lalu beri panel role="region" dan aria-labelledby.',
        ],
        [
            'icon' => 'keyboard',
            'title' => 'Navigasi keyboard',
            'text' => 'Enter atau Spasi membuka dan menutup panel karena header adalah tombol. Panah Atas/Bawah memindah fokus antar header, sedangkan Home dan End menuju ujung daftar.',
        ],
        [
            'icon' => 'circle-help',
            'title' => 'Pilih mode buka yang tepat',
            'text' => 'Gunakan satu panel terbuka untuk wizard atau pengaturan agar fokus terjaga. Izinkan banyak panel terbuka untuk FAQ atau perbandingan informasi.',
        ],
        [
            'icon' => 'database',
            'title' => 'Muat konten berat saat dibuka',
            'text' => 'Untuk panel yang datanya besar, muat lewat AJAX saat pertama kali dibuka. Tampilkan status memuat, pesan galat dengan tombol coba lagi, lalu simpan hasilnya di cache.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'WAI-ARIA APG — Accordion Pattern',
            'url' => 'https://www.w3.org/WAI/ARIA/apg/patterns/accordion/',
            'domain' => 'w3.org/WAI/ARIA/apg',
            'description' => 'Pola resmi accordion: struktur heading, peran ARIA, dan perilaku keyboard yang direkomendasikan.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'MDN — ARIA: aria-expanded',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Attributes/aria-expanded',
            'domain' => 'developer.mozilla.org',
            'description' => 'Atribut status yang menunjukkan apakah panel yang dikendalikan sedang terbuka atau tertutup.',
            'icon' => 'chevrons-down',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'MDN — ARIA: aria-controls',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Attributes/aria-controls',
            'domain' => 'developer.mozilla.org',
            'description' => 'Menghubungkan tombol header dengan id panel konten yang dibuka atau ditutupnya.',
            'icon' => 'link',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN — Elemen details',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/details',
            'domain' => 'developer.mozilla.org',
            'description' => 'Alternatif accordion bawaan HTML tanpa JavaScript untuk kebutuhan sederhana.',
            'icon' => 'file-code',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'MDN — ARIA: role="region"',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/region_role',
            'domain' => 'developer.mozilla.org',
            'description' => 'Peran landmark untuk panel konten accordion yang diberi nama lewat aria-labelledby.',
            'icon' => 'panel-top',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'MDN — Fetch API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dasar permintaan HTTP asinkron untuk memuat konten panel saat pertama kali dibuka.',
            'icon' => 'database',
            'icon_bg' => 'bg-slate-800',
            'accent' => 'group-hover:text-slate-800',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-accordions flex-1 bg-slate-50">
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
                            'root_class' => 'ez-accordions',
                            'css_file' => '/css/ui-accordions.css',
                            'js_files' => [['src' => '/js/basic-js/accordions.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-accordions-code-wrap',
                            'code_class' => 'ez-accordions-code',
                            'copy_class' => 'ez-accordions-copy-btn',
                            'accent' => 'emerald',
                        ]);
                        $this->renderBasicAccordion();
                        $this->renderIconAccordion();
                        $this->renderFaqAccordion();
                        $this->renderLineAccordion();
                        $this->renderCardAccordion();
                        $this->renderControlledAccordion();
                        $this->renderNestedAccordion();
                        $this->renderSearchAccordion();
                        $this->renderDynamicAccordion();
                        $this->renderAjaxAccordion();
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
        <header class="ez-accordions-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-accordions-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-accordions-glow-emerald pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-accordions-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Accordions</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-4 py-1.5 text-xs font-medium text-emerald-200">
                            <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            EazZy UI Docs &bull; Accordions
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-accordions-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-600/20 text-emerald-300 ring-1 ring-emerald-400/30 sm:flex">
                                <i data-lucide="chevrons-down" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Accordion <span class="ez-accordions-gradient-text">Interaktif</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Koleksi komponen accordion lengkap&mdash;gaya dasar, ikon, FAQ multi-buka, garis, kartu,
                                    kontrol buka-tutup, bersarang, pencarian langsung, item dinamis, hingga pemuatan konten AJAX.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> 13 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="accessibility" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Keyboard &amp; ARIA
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500">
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
        <nav class="ez-accordions-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi accordions">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-accordions-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-emerald-100 bg-emerald-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-emerald-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-emerald-700/80">
                    Fokuskan kursor ke header accordion lalu gunakan tombol
                    <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">Enter</kbd> /
                    <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">Spasi</kbd> untuk membuka,
                    serta <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">&uarr;</kbd>
                    <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">&darr;</kbd> untuk berpindah header.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Accordion?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">Accordion</strong> adalah komponen antarmuka pengguna yang memungkinkan
                        Anda mengorganisir konten ke dalam bagian-bagian yang dapat diperluas dan diciutkan. Setiap bagian (panel) biasanya
                        memiliki header yang dapat diklik untuk menampilkan atau menyembunyikan konten di dalamnya. Ini sangat berguna untuk
                        menyajikan banyak informasi dalam ruang yang ringkas, seperti FAQ, daftar fitur, atau detail produk yang panjang.
                    </p>
                    <p>
                        Penggunaan accordion membantu mengurangi <em>clutter</em> visual, mempermudah navigasi, dan memungkinkan pengguna
                        untuk fokus pada informasi yang relevan bagi mereka tanpa harus <em>scrolling</em> terlalu banyak.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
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

    private function renderBasicAccordion(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 01', 'heading-dasar', 'Gaya Dasar (Satu Panel Terbuka)', 'Panduan APG', 'https://www.w3.org/WAI/ARIA/apg/patterns/accordion/'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gaya paling umum: setiap panel berdiri sendiri dengan header dan ikon panah. Hanya satu panel yang terbuka
                        dalam satu waktu; membuka panel lain otomatis menutup panel sebelumnya.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="basic-accordion">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="basic-panel-1">
                                        <span>Bagian 1: Pengenalan</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="basic-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Ini adalah konten untuk Bagian 1. Anda dapat menempatkan teks, gambar, atau elemen HTML lainnya di sini. Accordion ini dirancang untuk hanya membuka satu panel pada satu waktu.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="basic-panel-2">
                                        <span>Bagian 2: Fitur Utama</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="basic-panel-2" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                                        <li>Desain responsif untuk semua perangkat.</li>
                                        <li>Mudah diintegrasikan dengan proyek Tailwind CSS.</li>
                                        <li>Meningkatkan keterbacaan konten yang padat.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="basic-panel-3">
                                        <span>Bagian 3: Cara Penggunaan</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="basic-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Untuk menggunakan accordion ini, cukup tambahkan struktur HTML yang sesuai dan inisialisasi dengan JavaScript yang disediakan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
<div class="accordion-container" data-accordion-group="basic-accordion">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="basic-panel-1">
        Bagian 1: Pengenalan
        <i data-lucide="chevron-down"></i>
      </button>
    </h3>
    <div id="basic-panel-1" class="accordion-content">
      Konten panel pertama...
    </div>
  </div>
</div>

<script>
  // Satu panel terbuka: tutup panel lain di grup yang sama
  document.querySelectorAll('[data-accordion-group="basic-accordion"]')
    .forEach((group) => new AccordionGroup(group, { multiple: false }));
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderIconAccordion(): void
    {
        ?>
        <section id="ikon" class="scroll-mt-28" aria-labelledby="heading-ikon">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 02', 'heading-ikon', 'Dengan Ikon & Subjudul', 'Lucide Icons', 'https://lucide.dev/icons/'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tambahkan ikon berwarna di kiri judul agar setiap bagian mudah dikenali. Header tetap berupa tombol penuh
                        sehingga seluruh area dapat diklik dan dijangkau keyboard.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="icon-accordion">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="icon-panel-1">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                            <i data-lucide="user-circle" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Profil Pengguna</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Informasi akun dan preferensi pribadi</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="icon-panel-1" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Informasi detail profil pengguna dapat ditempatkan di sini.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="icon-panel-2">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                            <i data-lucide="settings" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Pengaturan Akun</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Bahasa, zona waktu, dan notifikasi</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="icon-panel-2" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Berbagai opsi pengaturan akun seperti bahasa, zona waktu, dan notifikasi.</p>
                                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-relaxed text-slate-600">
                                        <li>Bahasa antarmuka: Indonesia atau Inggris.</li>
                                        <li>Zona waktu untuk laporan dan pengingat.</li>
                                        <li>Preferensi email dan notifikasi push.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="icon-panel-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                            <i data-lucide="shield" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Keamanan &amp; Sesi</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Kata sandi dan perangkat aktif</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="icon-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Kelola kata sandi, verifikasi dua langkah, dan perangkat yang masih masuk ke akun Anda.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="icon-panel-4">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                            <i data-lucide="bell" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Notifikasi</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Atur jenis pemberitahuan yang dikirim</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="icon-panel-4" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Pilih pemberitahuan email, ringkasan mingguan, atau pengingat aktivitas penting.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ikon', <<<'CODE'
<div class="accordion-container" data-accordion-group="icon-accordion">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="icon-panel-1">
        <i data-lucide="user-circle"></i>
        <span>
          <span>Profil Pengguna</span>
          <small>Informasi akun dan preferensi pribadi</small>
        </span>
        <i data-lucide="chevron-down"></i>
      </button>
    </h3>
    <div id="icon-panel-1" class="accordion-content">
      Detail profil pengguna...
    </div>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFaqAccordion(): void
    {
        ?>
        <section id="faq" class="scroll-mt-28" aria-labelledby="heading-faq">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 03', 'heading-faq', 'Banyak Panel Terbuka (FAQ)', 'MDN aria-expanded', 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Attributes/aria-expanded'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Untuk daftar pertanyaan umum, pengguna biasanya ingin membandingkan beberapa jawaban sekaligus. Atribut
                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">data-accordion-multiple="true"</code>
                        memungkinkan beberapa panel terbuka bersamaan.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="multiple-accordion" data-accordion-multiple="true">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="multi-panel-1">
                                        <span>Apa itu Eazzy Project?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="multi-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Eazzy Project adalah platform pengembangan perangkat lunak yang menyediakan solusi intuitif dan cepat untuk berbagai kebutuhan bisnis.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="multi-panel-2">
                                        <span>Bagaimana cara memulai?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="multi-panel-2" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Anda bisa memulai dengan mendaftar akun gratis dan menjelajahi fitur-fitur yang tersedia di dashboard kami.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="multi-panel-3">
                                        <span>Apakah ada dukungan teknis?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="multi-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Ya, kami menyediakan dukungan teknis 24/7 melalui email dan live chat untuk semua pengguna.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="multi-panel-4">
                                        <span>Apakah bisa digunakan untuk proyek komersial?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="multi-panel-4" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Bisa. Komponen dirilis dengan lisensi MIT sehingga bebas dipakai untuk proyek pribadi maupun komersial.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="multi-panel-5">
                                        <span>Bagaimana cara berkontribusi?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="multi-panel-5" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Buka repositori proyek, buat cabang baru, lalu kirim pull request beserta deskripsi perubahan dan langkah pengujiannya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-faq', <<<'CODE'
<div class="accordion-container"
     data-accordion-group="multiple-accordion"
     data-accordion-multiple="true">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="multi-panel-1">
        Apa itu Eazzy Project?
      </button>
    </h3>
    <div id="multi-panel-1" class="accordion-content">
      Eazzy Project adalah platform pengembangan...
    </div>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLineAccordion(): void
    {
        ?>
        <section id="garis" class="scroll-mt-28" aria-labelledby="heading-garis">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 04', 'heading-garis', 'Gaya Garis Minimal', 'MDN details', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/details'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tampilan bersih tanpa bayangan dengan pemisah garis tipis. Ikon plus berputar menjadi silang saat panel
                        terbuka, memberi isyarat visual yang jelas tanpa banyak ornamen.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-line" data-accordion-group="line-accordion">
                            <div class="accordion-item border-b border-slate-200">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:text-emerald-700" aria-expanded="true" aria-controls="line-panel-1">
                                        <span>Apa saja komponen dalam paket ini?</span>
                                        <i data-lucide="plus" class="accordion-plus h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="line-panel-1" class="accordion-content pb-4 text-sm leading-relaxed text-slate-600">
                                    Paket mencakup tombol, form, modal, tabs, accordion, timeline, dan puluhan utilitas lain yang siap disalin ke proyek Anda.
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:text-emerald-700" aria-expanded="false" aria-controls="line-panel-2">
                                        <span>Apakah bisa dipakai tanpa build tool?</span>
                                        <i data-lucide="plus" class="accordion-plus h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="line-panel-2" class="accordion-content hidden pb-4 text-sm leading-relaxed text-slate-600" hidden>
                                    Bisa. CSS hasil build sudah tersedia di folder publik, jadi Anda cukup menautkan stylesheet dan script tanpa konfigurasi tambahan.
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:text-emerald-700" aria-expanded="false" aria-controls="line-panel-3">
                                        <span>Bagaimana cara memperbarui versi?</span>
                                        <i data-lucide="plus" class="accordion-plus h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="line-panel-3" class="accordion-content hidden pb-4 text-sm leading-relaxed text-slate-600" hidden>
                                    Ganti file CSS dan JavaScript lama dengan versi terbaru, lalu perbarui nomor versi query string agar cache browser ikut diperbarui.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-garis', <<<'CODE'
<div class="accordion-container" data-accordion-group="line-accordion">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="line-panel-1">
        Apa saja komponen dalam paket ini?
        <i data-lucide="plus"></i>
      </button>
    </h3>
    <div id="line-panel-1" class="accordion-content">
      Paket mencakup tombol, form, modal, tabs...
    </div>
  </div>
</div>

<style>
  .accordion-header[aria-expanded="true"] .lucide-plus {
    transform: rotate(45deg);
  }
</style>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCardAccordion(): void
    {
        ?>
        <section id="kotak" class="scroll-mt-28" aria-labelledby="heading-kotak">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 05', 'heading-kotak', 'Gaya Kartu Terpisah', 'Pola APG', 'https://www.w3.org/WAI/ARIA/apg/patterns/accordion/'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap panel menjadi kartu tersendiri dengan judul, deskripsi singkat, dan daftar poin di dalamnya. Cocok untuk
                        membandingkan paket, fitur, atau langkah kerja.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="card-accordion">
                            <div class="accordion-item rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="card-panel-1">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                            <i data-lucide="box" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Paket Starter</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Untuk proyek pribadi dan eksperimen</span>
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Gratis</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="card-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                                        <li>Akses ke seluruh komponen dasar.</li>
                                        <li>Lisensi MIT untuk satu proyek.</li>
                                        <li>Pembaruan versi minor gratis.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="accordion-item rounded-2xl border border-emerald-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-emerald-50/60" aria-expanded="false" aria-controls="card-panel-2">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                            <i data-lucide="rocket" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Paket Pro</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Untuk tim produk dan agensi</span>
                                        </span>
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Populer</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="card-panel-2" class="accordion-content hidden border-t border-emerald-100 px-5 py-4" hidden>
                                    <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                                        <li>Semua komponen dasar ditambah komponen lanjutan.</li>
                                        <li>Halaman dokumentasi siap pakai untuk tim.</li>
                                        <li>Dukungan prioritas dan sesi konsultasi singkat.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="accordion-item rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="card-panel-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                                            <i data-lucide="briefcase" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Paket Enterprise</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Untuk organisasi dengan kebutuhan khusus</span>
                                        </span>
                                        <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700">Kustom</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="card-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                                        <li>Kustomisasi tema dan komponen sesuai brand.</li>
                                        <li>Panduan migrasi serta pelatihan tim.</li>
                                        <li>Kanal dukungan khusus dengan SLA.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-kotak', <<<'CODE'
<div class="accordion-container" data-accordion-group="card-accordion">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="card-panel-1">
        <i data-lucide="box"></i>
        <span>
          <strong>Paket Starter</strong>
          <small>Untuk proyek pribadi dan eksperimen</small>
        </span>
        <span>Gratis</span>
        <i data-lucide="chevron-down"></i>
      </button>
    </h3>
    <div id="card-panel-1" class="accordion-content">
      <ul>
        <li>Akses ke seluruh komponen dasar.</li>
        <li>Lisensi MIT untuk satu proyek.</li>
      </ul>
    </div>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderControlledAccordion(): void
    {
        ?>
        <section id="terkontrol" class="scroll-mt-28" aria-labelledby="heading-terkontrol">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 06', 'heading-terkontrol', 'Terkontrol (Buka / Tutup Semua)', 'MDN aria-controls', 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Attributes/aria-controls'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Untuk daftar langkah atau checklist, sediakan tombol yang mengendalikan seluruh panel sekaligus. Status
                        jumlah panel terbuka diumumkan melalui <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">aria-live="polite"</code>.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <button type="button" id="expandAllAccordions" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-emerald-600/20 transition-all hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-50">
                                <i data-lucide="unfold-vertical" class="h-4 w-4" aria-hidden="true"></i> Buka Semua
                            </button>
                            <button type="button" id="collapseAllAccordions" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-all hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
                                <i data-lucide="fold-vertical" class="h-4 w-4" aria-hidden="true"></i> Tutup Semua
                            </button>
                            <span id="controlAccordionStatus" class="ml-auto text-xs font-medium text-slate-500" role="status" aria-live="polite">0 dari 4 terbuka</span>
                        </div>

                        <div id="controlAccordionGroup" class="accordion-container ez-accordions-stack" data-accordion-group="control-accordion" data-accordion-multiple="true">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="control-panel-1">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">1</span>
                                        <span class="min-w-0 flex-1">Siapkan struktur HTML</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="control-panel-1" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Buat wadah dengan atribut <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">data-accordion-group</code>, lalu isi dengan item berisi tombol header dan panel konten.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="control-panel-2">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">2</span>
                                        <span class="min-w-0 flex-1">Tambahkan atribut ARIA</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="control-panel-2" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Pasang <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">aria-expanded</code> pada tombol dan hubungkan dengan panel lewat <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">aria-controls</code>.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="control-panel-3">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">3</span>
                                        <span class="min-w-0 flex-1">Hubungkan tombol kontrol</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="control-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Panggil method <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">expandAll()</code> dan <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">collapseAll()</code> dari controller saat tombol diklik.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="control-panel-4">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">4</span>
                                        <span class="min-w-0 flex-1">Uji aksesibilitas</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="control-panel-4" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Pastikan fokus keyboard terlihat, status terbuka terbaca pembaca layar, dan tombol nonaktif saat tidak ada aksi yang bisa dilakukan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-terkontrol', <<<'CODE'
<div class="accordion-container"
     data-accordion-group="control-accordion"
     data-accordion-multiple="true">
  <!-- item accordion di sini -->
</div>

<button type="button" id="expandAllAccordions">Buka Semua</button>
<button type="button" id="collapseAllAccordions">Tutup Semua</button>
<p id="controlAccordionStatus" role="status" aria-live="polite">
  0 dari 4 terbuka
</p>

<script>
  expandAllButton.addEventListener("click", () => controller.expandAll(group));
  collapseAllButton.addEventListener("click", () => controller.collapseAll(group));
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderNestedAccordion(): void
    {
        ?>
        <section id="bersarang" class="scroll-mt-28" aria-labelledby="heading-bersarang">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 07', 'heading-bersarang', 'Accordion Bersarang', 'MDN role="region"', 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/region_role'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Accordion dapat diletakkan di dalam panel accordion lain untuk kategori bertingkat. Controller mengenali
                        grup terdekat sehingga membuka panel dalam tidak ikut menutup panel luar.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="nested-accordion">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="nested-panel-1">
                                        <span>Mulai Cepat</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="nested-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="mb-3 text-sm leading-relaxed text-slate-600">Tiga langkah utama untuk menjalankan komponen di proyek Anda:</p>

                                    <div class="accordion-container ez-accordions-stack rounded-xl border border-slate-200 bg-slate-50 p-3" data-accordion-group="nested-child-a">
                                        <div class="accordion-item rounded-lg border border-slate-200 bg-white">
                                            <h4 class="m-0">
                                                <button type="button" class="accordion-header flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="nested-child-a-panel-1">
                                                    <span>Langkah 1: Unduh paket</span>
                                                    <i data-lucide="chevron-down" class="accordion-chevron h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                </button>
                                            </h4>
                                            <div id="nested-child-a-panel-1" class="accordion-content border-t border-slate-200 px-4 py-3">
                                                <p class="text-xs leading-relaxed text-slate-600">Ambil arsip rilis terbaru dari halaman unduhan atau repositori proyek.</p>
                                            </div>
                                        </div>
                                        <div class="accordion-item rounded-lg border border-slate-200 bg-white">
                                            <h4 class="m-0">
                                                <button type="button" class="accordion-header flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="nested-child-a-panel-2">
                                                    <span>Langkah 2: Pasang berkas</span>
                                                    <i data-lucide="chevron-down" class="accordion-chevron h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                </button>
                                            </h4>
                                            <div id="nested-child-a-panel-2" class="accordion-content hidden border-t border-slate-200 px-4 py-3" hidden>
                                                <p class="text-xs leading-relaxed text-slate-600">Salin CSS dan JavaScript ke folder publik lalu tautkan dari halaman Anda.</p>
                                            </div>
                                        </div>
                                        <div class="accordion-item rounded-lg border border-slate-200 bg-white">
                                            <h4 class="m-0">
                                                <button type="button" class="accordion-header flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="nested-child-a-panel-3">
                                                    <span>Langkah 3: Jalankan</span>
                                                    <i data-lucide="chevron-down" class="accordion-chevron h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                </button>
                                            </h4>
                                            <div id="nested-child-a-panel-3" class="accordion-content hidden border-t border-slate-200 px-4 py-3" hidden>
                                                <p class="text-xs leading-relaxed text-slate-600">Buka halaman di browser dan uji klik serta navigasi keyboard pada setiap header.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="nested-panel-2">
                                        <span>Kustomisasi Tema</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="nested-panel-2" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="mb-3 text-sm leading-relaxed text-slate-600">Sesuaikan komponen agar selaras dengan identitas visual proyek:</p>

                                    <div class="accordion-container ez-accordions-stack rounded-xl border border-slate-200 bg-slate-50 p-3" data-accordion-group="nested-child-b">
                                        <div class="accordion-item rounded-lg border border-slate-200 bg-white">
                                            <h4 class="m-0">
                                                <button type="button" class="accordion-header flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="nested-child-b-panel-1">
                                                    <span>Mengubah warna aksen</span>
                                                    <i data-lucide="chevron-down" class="accordion-chevron h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                </button>
                                            </h4>
                                            <div id="nested-child-b-panel-1" class="accordion-content border-t border-slate-200 px-4 py-3">
                                                <p class="text-xs leading-relaxed text-slate-600">Ganti nilai warna pada variabel atau kelas utilitas utama seperti emerald menjadi warna brand Anda.</p>
                                            </div>
                                        </div>
                                        <div class="accordion-item rounded-lg border border-slate-200 bg-white">
                                            <h4 class="m-0">
                                                <button type="button" class="accordion-header flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="nested-child-b-panel-2">
                                                    <span>Mengubah tipografi</span>
                                                    <i data-lucide="chevron-down" class="accordion-chevron h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                </button>
                                            </h4>
                                            <div id="nested-child-b-panel-2" class="accordion-content hidden border-t border-slate-200 px-4 py-3" hidden>
                                                <p class="text-xs leading-relaxed text-slate-600">Atur ukuran judul dan isi panel melalui kelas teks yang tersedia tanpa mengubah struktur HTML.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-bersarang', <<<'CODE'
<div class="accordion-container" data-accordion-group="nested-accordion">
  <div class="accordion-item">
    <h3>
      <button type="button" class="accordion-header"
              aria-expanded="true" aria-controls="nested-panel-1">
        Mulai Cepat
      </button>
    </h3>
    <div id="nested-panel-1" class="accordion-content">
      <div class="accordion-container" data-accordion-group="nested-child-a">
        <div class="accordion-item">
          <h4>
            <button type="button" class="accordion-header"
                    aria-expanded="true" aria-controls="nested-child-a-panel-1">
              Langkah 1: Unduh paket
            </button>
          </h4>
          <div id="nested-child-a-panel-1" class="accordion-content">
            Ambil arsip rilis terbaru...
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSearchAccordion(): void
    {
        ?>
        <section id="pencarian" class="scroll-mt-28" aria-labelledby="heading-pencarian">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 08', 'heading-pencarian', 'Pencarian FAQ Langsung', 'MDN input search', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/search'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Saring pertanyaan saat pengguna mengetik. Item yang tidak cocok disembunyikan, jumlah hasil diperbarui,
                        dan pesan kosong tampil bila tidak ada pertanyaan yang sesuai.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="relative mb-4">
                            <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input type="search" id="accordionSearch" class="form-input pl-10 pr-10" placeholder="Cari pertanyaan, misalnya: keyboard" aria-label="Cari pertanyaan pada accordion FAQ" autocomplete="off">
                            <button type="button" id="accordionSearchClear" class="absolute right-2.5 top-1/2 inline-flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700" aria-label="Bersihkan pencarian" hidden>
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </div>

                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-medium text-slate-500">Coba cari: keyboard, server, ikon, atau banyak panel.</p>
                            <span id="accordionSearchCount" class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">5 pertanyaan</span>
                        </div>

                        <div id="accordionSearchEmpty" class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center" hidden>
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm">
                                <i data-lucide="search" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Tidak ada pertanyaan yang cocok</p>
                            <p class="mt-1 text-xs text-slate-500">Coba kata kunci lain atau bersihkan pencarian.</p>
                        </div>

                        <div class="accordion-container ez-accordions-stack" data-accordion-group="search-accordion" data-accordion-multiple="true">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="true" aria-controls="search-panel-1">
                                        <span>Bagaimana cara memasang accordion?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="search-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Tautkan CSS dan JavaScript komponen, lalu tambahkan struktur HTML dengan atribut <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">data-accordion-group</code>. Tidak perlu konfigurasi build tambahan.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="search-panel-2">
                                        <span>Apakah accordion mendukung banyak panel terbuka?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="search-panel-2" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Ya. Tambahkan <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">data-accordion-multiple="true"</code> pada wadah grup agar beberapa panel dapat terbuka bersamaan, misalnya untuk daftar FAQ.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="search-panel-3">
                                        <span>Bagaimana cara mengubah ikon panah?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="search-panel-3" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Ganti elemen ikon di dalam header dengan ikon Lucide lain, misalnya <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">plus</code> atau <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">chevron-down</code>. Putar ikon melalui CSS berdasarkan atribut aria-expanded.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="search-panel-4">
                                        <span>Apakah bisa memuat konten dari server?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="search-panel-4" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Bisa. Dengarkan saat panel pertama kali terbuka, panggil endpoint dengan Fetch API, tampilkan status memuat dan galat, lalu simpan hasilnya agar tidak diambil berulang kali.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" aria-expanded="false" aria-controls="search-panel-5">
                                        <span>Apakah aksesibel untuk pengguna keyboard?</span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="search-panel-5" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Ya. Header memakai tombol asli sehingga Enter dan Spasi bekerja, panah atas/bawah memindah fokus antar header, dan status buka-tutup diumumkan lewat aria-expanded.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-pencarian', <<<'CODE'
<div class="accordion-search">
  <label for="accordionSearch">Cari pertanyaan</label>
  <input type="search" id="accordionSearch" placeholder="Cari pertanyaan...">
  <span id="accordionSearchCount">5 pertanyaan</span>

  <div class="accordion-container"
       data-accordion-group="search-accordion"
       data-accordion-multiple="true">
    <!-- item FAQ -->
  </div>
</div>

<script>
  searchInput.addEventListener("input", () => {
    const query = searchInput.value.trim().toLowerCase();
    let matches = 0;
    items.forEach((item) => {
      const match = !query || item.textContent.toLowerCase().includes(query);
      item.hidden = !match;
      if (match) matches += 1;
    });
    count.textContent = `${matches} pertanyaan`;
    empty.hidden = matches !== 0;
  });
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDynamicAccordion(): void
    {
        ?>
        <section id="dinamis" class="scroll-mt-28" aria-labelledby="heading-dinamis">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 09', 'heading-dinamis', 'Tambah & Hapus Item Dinamis', 'MDN DOM', 'https://developer.mozilla.org/en-US/docs/Web/API/Document_Object_Model'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Buat bagian accordion baru langsung dari halaman. Judul harus unik dan maksimal 32 karakter, jumlah item
                        dibatasi 1 sampai 6, dan item baru otomatis terbuka.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <form id="dynamicAccordionForm" class="ez-accordions-dyn-form" novalidate>
                            <div>
                                <label for="dynamicAccordionTitle" class="mb-1.5 block text-xs font-semibold text-slate-700">Judul bagian</label>
                                <input type="text" id="dynamicAccordionTitle" name="dynamic-title" class="form-input" maxlength="32" placeholder="Contoh: Pertanyaan Umum" autocomplete="off">
                            </div>
                            <div>
                                <label for="dynamicAccordionContent" class="mb-1.5 block text-xs font-semibold text-slate-700">Isi singkat <span class="font-normal text-slate-400">(opsional)</span></label>
                                <input type="text" id="dynamicAccordionContent" name="dynamic-content" class="form-input" placeholder="Tulis isi bagian..." autocomplete="off">
                            </div>
                            <button type="submit" id="dynamicAccordionAdd" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-600/20 transition-all hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-500">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah
                            </button>
                        </form>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span id="dynamicAccordionCount" class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">2 item</span>
                            <span class="text-xs text-slate-500">Maksimal 6 item, minimal 1 item harus tersisa.</span>
                        </div>

                        <div id="dynamicAccordionGroup" class="accordion-container ez-accordions-stack mt-4" data-accordion-group="dynamic-accordion">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm" data-dynamic-item data-dynamic-title="Pertanyaan Umum">
                                <div class="ez-accordions-dyn-head">
                                    <h3 class="m-0">
                                        <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" id="dynamic-header-1" aria-expanded="true" aria-controls="dynamic-panel-1">
                                            <i data-lucide="file-text" class="h-4 w-4 shrink-0 text-emerald-600" aria-hidden="true"></i>
                                            <span class="ez-accordions-dyn-title min-w-0 flex-1">Pertanyaan Umum</span>
                                            <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                        </button>
                                    </h3>
                                    <button type="button" class="ez-accordions-dyn-remove" data-dynamic-remove aria-label="Hapus bagian Pertanyaan Umum">
                                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div id="dynamic-panel-1" class="accordion-content border-t border-slate-200 px-5 py-4">
                                    <p class="text-sm leading-relaxed text-slate-600">Bagian ini adalah contoh bawaan. Anda dapat menambah bagian baru melalui formulir di atas atau menghapusnya selama tersisa satu item.</p>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm" data-dynamic-item data-dynamic-title="Catatan Rilis">
                                <div class="ez-accordions-dyn-head">
                                    <h3 class="m-0">
                                        <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50" id="dynamic-header-2" aria-expanded="false" aria-controls="dynamic-panel-2">
                                            <i data-lucide="file-text" class="h-4 w-4 shrink-0 text-emerald-600" aria-hidden="true"></i>
                                            <span class="ez-accordions-dyn-title min-w-0 flex-1">Catatan Rilis</span>
                                            <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                        </button>
                                    </h3>
                                    <button type="button" class="ez-accordions-dyn-remove" data-dynamic-remove aria-label="Hapus bagian Catatan Rilis">
                                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div id="dynamic-panel-2" class="accordion-content hidden border-t border-slate-200 px-5 py-4" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Ringkasan perubahan terbaru, perbaikan bug, dan peningkatan aksesibilitas pada komponen accordion.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dinamis', <<<'CODE'
<form id="dynamicAccordionForm">
  <label for="dynamicAccordionTitle">Judul bagian</label>
  <input type="text" id="dynamicAccordionTitle" maxlength="32">
  <button type="submit" id="dynamicAccordionAdd">Tambah</button>
</form>

<div id="dynamicAccordionGroup"
     data-accordion-group="dynamic-accordion">
  <!-- item bertambah di sini -->
</div>

<script>
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const title = titleInput.value.trim();
    if (!title || title.length > 32) return;

    const item = buildAccordionItem(title);
    group.appendChild(item);
    controller.refreshGroup(group);
    controller.toggle(item, true);
    titleInput.value = "";
  });
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAjaxAccordion(): void
    {
        ?>
        <section id="ajax" class="scroll-mt-28" aria-labelledby="heading-ajax">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Varian 10', 'heading-ajax', 'Konten AJAX Saat Dibuka', 'MDN Fetch API', 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API'); ?>

                <div class="ez-accordions-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Konten ketiga panel di bawah baru dimuat dari <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">/api/accordions-demo.php</code>
                        saat pertama kali dibuka. Setelah berhasil, hasilnya disimpan di cache sehingga pembukaan berikutnya instan.
                    </p>

                    <div class="ez-accordions-demo-card">
                        <div class="accordion-container ez-accordions-stack" data-accordion-group="ajax-accordion">
                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" id="ajax-header-install" aria-expanded="false" aria-controls="ajax-panel-install" data-accordion-ajax="install" data-accordion-endpoint="/api/accordions-demo.php?action=install">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                            <i data-lucide="download" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Panduan Instalasi Cepat</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Dimuat sekali saat panel pertama kali dibuka</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="ajax-panel-install" class="accordion-content hidden" hidden>
                                    <div id="ajaxInstallState" class="border-t border-slate-200 p-5" aria-live="polite">
                                        <div id="ajaxInstallLoading" class="ez-accordions-ajax-state">
                                            <span class="ez-accordions-spinner" aria-hidden="true"></span>
                                            <p class="text-sm text-slate-500">Memuat panduan instalasi...</p>
                                        </div>
                                        <div id="ajaxInstallError" class="ez-accordions-ajax-state ez-accordions-ajax-state-error" hidden>
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                                <i data-lucide="circle-alert" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-red-800">Gagal memuat panduan</p>
                                                <p id="ajaxInstallErrorText" class="mt-0.5 text-xs leading-relaxed text-red-700">Terjadi kesalahan saat mengambil data.</p>
                                                <button type="button" id="ajaxInstallRetry" data-ajax-retry="install" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50">
                                                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" aria-hidden="true"></i> Coba Lagi
                                                </button>
                                            </div>
                                        </div>
                                        <div id="ajaxInstallContent" class="ez-accordions-json" hidden></div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" id="ajax-header-refund" aria-expanded="false" aria-controls="ajax-panel-refund" data-accordion-ajax="refund" data-accordion-endpoint="/api/accordions-demo.php?action=refund">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                            <i data-lucide="shield" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Kebijakan Pengembalian Dana</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Ringkasan syarat dan alur pengajuan</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="ajax-panel-refund" class="accordion-content hidden" hidden>
                                    <div id="ajaxRefundState" class="border-t border-slate-200 p-5" aria-live="polite">
                                        <div id="ajaxRefundLoading" class="ez-accordions-ajax-state">
                                            <span class="ez-accordions-spinner" aria-hidden="true"></span>
                                            <p class="text-sm text-slate-500">Memuat kebijakan pengembalian...</p>
                                        </div>
                                        <div id="ajaxRefundError" class="ez-accordions-ajax-state ez-accordions-ajax-state-error" hidden>
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                                <i data-lucide="circle-alert" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-red-800">Gagal memuat kebijakan</p>
                                                <p id="ajaxRefundErrorText" class="mt-0.5 text-xs leading-relaxed text-red-700">Terjadi kesalahan saat mengambil data.</p>
                                                <button type="button" id="ajaxRefundRetry" data-ajax-retry="refund" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50">
                                                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" aria-hidden="true"></i> Coba Lagi
                                                </button>
                                            </div>
                                        </div>
                                        <div id="ajaxRefundContent" class="ez-accordions-json" hidden></div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item rounded-xl border border-slate-200 bg-white shadow-sm">
                                <h3 class="m-0">
                                    <button type="button" class="accordion-header flex w-full items-center gap-3 px-5 py-4 text-left transition-colors hover:bg-slate-50" id="ajax-header-changelog" aria-expanded="false" aria-controls="ajax-panel-changelog" data-accordion-ajax="changelog" data-accordion-endpoint="/api/accordions-demo.php?action=changelog">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                            <i data-lucide="list-checks" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-base font-semibold text-slate-800">Riwayat Pembaruan</span>
                                            <span class="mt-0.5 block text-xs font-normal text-slate-500">Perubahan pada versi terbaru</span>
                                        </span>
                                        <i data-lucide="chevron-down" class="accordion-chevron h-5 w-5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="ajax-panel-changelog" class="accordion-content hidden" hidden>
                                    <div id="ajaxChangelogState" class="border-t border-slate-200 p-5" aria-live="polite">
                                        <div id="ajaxChangelogLoading" class="ez-accordions-ajax-state">
                                            <span class="ez-accordions-spinner" aria-hidden="true"></span>
                                            <p class="text-sm text-slate-500">Memuat riwayat pembaruan...</p>
                                        </div>
                                        <div id="ajaxChangelogError" class="ez-accordions-ajax-state ez-accordions-ajax-state-error" hidden>
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                                <i data-lucide="circle-alert" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-red-800">Gagal memuat riwayat</p>
                                                <p id="ajaxChangelogErrorText" class="mt-0.5 text-xs leading-relaxed text-red-700">Terjadi kesalahan saat mengambil data.</p>
                                                <button type="button" id="ajaxChangelogRetry" data-ajax-retry="changelog" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50">
                                                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" aria-hidden="true"></i> Coba Lagi
                                                </button>
                                            </div>
                                        </div>
                                        <div id="ajaxChangelogContent" class="ez-accordions-json" hidden></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ajax', <<<'CODE'
<div class="accordion-item">
  <h3>
    <button type="button" class="accordion-header"
            aria-expanded="false" aria-controls="ajax-panel-install"
            data-accordion-ajax="install"
            data-accordion-endpoint="/api/accordions-demo.php?action=install">
      Panduan Instalasi Cepat
      <i data-lucide="chevron-down"></i>
    </button>
  </h3>
  <div id="ajax-panel-install" class="accordion-content" hidden>
    <div id="ajaxInstallLoading">Memuat...</div>
    <div id="ajaxInstallError" hidden>
      <p id="ajaxInstallErrorText"></p>
      <button type="button" id="ajaxInstallRetry" data-ajax-retry="install">
        Coba Lagi
      </button>
    </div>
    <div id="ajaxInstallContent" hidden></div>
  </div>
</div>

<script>
  controller.onOpen(async (header) => {
    const key = header.dataset.accordionAjax;
    if (!key || loaded.has(key)) return;

    showLoading(key);
    try {
      const response = await fetch(header.dataset.accordionEndpoint);
      const payload = await response.json();
      renderContent(key, payload.data);
      loaded.add(key);
      showContent(key);
    } catch (error) {
      showError(key, error.message);
    }
  });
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Accordion yang Nyaman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Accordion yang baik mudah dipahami, dapat dipakai tanpa mouse, dan tetap ringan ketika konten atau
                        jumlah itemnya bertambah.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi berikut untuk memahami pola accordion, atribut ARIA, elemen details, dan Fetch API.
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
        <header class="ez-accordions-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition-colors hover:border-emerald-300 hover:bg-emerald-100 hover:text-emerald-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-accordions-code-wrap">
            <button type="button" class="ez-accordions-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-accordions-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new AccordionsPage())->render();
?>
