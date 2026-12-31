<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';
final class TabulatorPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'table-2', 'label' => 'Tabel Dasar'],
        ['href' => '#filter', 'icon' => 'list-filter', 'label' => 'Sortir & Filter'],
        ['href' => '#pagination', 'icon' => 'list-ordered', 'label' => 'Paginasi'],
        ['href' => '#selection', 'icon' => 'check-square', 'label' => 'Seleksi Baris'],
        ['href' => '#group', 'icon' => 'layers', 'label' => 'Pengelompokan'],
        ['href' => '#edit', 'icon' => 'pencil-line', 'label' => 'Edit & Baris'],
        ['href' => '#formatter', 'icon' => 'sparkles', 'label' => 'Formatter Kustom'],
        ['href' => '#tree', 'icon' => 'folder-tree', 'label' => 'Data Bertingkat'],
        ['href' => '#layout', 'icon' => 'layout-template', 'label' => 'Layout & Kolom'],
        ['href' => '#export', 'icon' => 'download', 'label' => 'Ekspor & Cetak'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema & Responsif'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#panduan', 'icon' => 'keyboard', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'zap',
            'title' => 'Ringan & Cepat',
            'text' => 'Dirancang untuk menangani ribuan baris data dengan lancar, menjadikannya pilihan yang lebih ringan dari alternatif lain.',
        ],
        [
            'icon' => 'settings-2',
            'title' => 'Fitur Lengkap',
            'text' => 'Mendukung penyortiran, pemfilteran, pengelompokan, pengeditan sel, paginasi, data bertingkat, ekspor, dan cetak.',
        ],
        [
            'icon' => 'mouse-pointer-click',
            'title' => 'API & Event Kaya',
            'text' => 'Dokumentasi detail dan event yang jelas memudahkan integrasi tabel dengan logika aplikasi tanpa mengikat DOM secara manual.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'table-2',
            'color' => 'text-emerald-500',
            'title' => 'Tabel Rapi untuk Data Banyak',
            'text' => 'Tampilkan ratusan hingga ribuan baris dengan pengurutan, filter, dan paginasi agar informasi penting cepat ditemukan.',
        ],
        [
            'icon' => 'pencil-line',
            'color' => 'text-blue-500',
            'title' => 'Edit dan Pilih Data dengan Mudah',
            'text' => 'Sel dapat diedit langsung, baris dipilih, dan aksi khusus ditambahkan sehingga tabel terasa seperti aplikasi data interaktif.',
        ],
        [
            'icon' => 'layers',
            'color' => 'text-amber-500',
            'title' => 'Kelompokkan dan Beri Format',
            'text' => 'Gunakan grouping, data bertingkat, dan formatter untuk menampilkan status, mata uang, atau label khusus dengan jelas.',
        ],
        [
            'icon' => 'download',
            'color' => 'text-sky-500',
            'title' => 'Siap Ekspor dan Cetak',
            'text' => 'Unduh data ke CSV, XLSX, PDF, atau cetak langsung dari tabel untuk laporan rapat dan arsip tanpa menyalin manual.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'gauge',
            'title' => 'Tentukan kebutuhan sebelum memilih fitur',
            'text' => 'Mulai dari tabel sederhana; aktifkan filter, paginasi, atau data tree hanya jika diperlukan agar halaman tetap ringan.',
        ],
        [
            'icon' => 'list-ordered',
            'title' => 'Gunakan paginasi atau tinggi tetap',
            'text' => 'Tabulator merender baris secara efisien, tetapi paginasi lokal/remote dan tinggi tetap membuat data besar lebih nyaman dibaca.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Validasi input editor',
            'text' => 'Pasang validator seperti required, integer, atau min:0 pada kolom yang dapat diedit agar data tetap bersih sebelum disimpan.',
        ],
        [
            'icon' => 'code-2',
            'title' => 'Manfaatkan API dan event',
            'text' => 'Gunakan event tableBuilt, cellEdited, rowSelectionChanged, dan dataFiltered untuk menghubungkan tabel dengan logika aplikasi.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Tabulator — Getting Started',
            'url' => 'https://tabulator.info/docs/6.3/quickstart',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Panduan instalasi, opsi dasar, dan inisialisasi tabel pertama Anda.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'Tabulator — Column Definitions',
            'url' => 'https://tabulator.info/docs/6.3/columns',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Definisi kolom, lebar, perataan, formatter, editor, dan opsi header.',
            'icon' => 'columns',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'Tabulator — Formatters',
            'url' => 'https://tabulator.info/docs/6.3/format',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Formatter bawaan dan kustom untuk menampilkan sel lebih informatif.',
            'icon' => 'sparkles',
            'icon_bg' => 'bg-green-600',
            'accent' => 'group-hover:text-green-600',
        ],
        [
            'title' => 'Tabulator — Editors & Validators',
            'url' => 'https://tabulator.info/docs/6.3/edit',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Pengeditan sel langsung beserta validator dan event perubahan data.',
            'icon' => 'pencil-line',
            'icon_bg' => 'bg-lime-600',
            'accent' => 'group-hover:text-lime-600',
        ],
        [
            'title' => 'Tabulator — Filters & Sorting',
            'url' => 'https://tabulator.info/docs/6.3/filter',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Filter header kolom, filter programatik, dan pengurutan data.',
            'icon' => 'list-filter',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'Tabulator — Grouping',
            'url' => 'https://tabulator.info/docs/6.3/group',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Mengelompokkan baris berdasarkan nilai kolom dengan header grup.',
            'icon' => 'layers',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Tabulator — Pagination',
            'url' => 'https://tabulator.info/docs/6.3/page',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Paginasi lokal dan remote, ukuran halaman, serta navigasi halaman.',
            'icon' => 'list-ordered',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tabulator — Tree Data',
            'url' => 'https://tabulator.info/docs/6.3/tree',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Menampilkan data bertingkat seperti struktur organisasi atau kategori.',
            'icon' => 'folder-tree',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'Tabulator — Download & Print',
            'url' => 'https://tabulator.info/docs/6.3/download',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Mengekspor tabel ke CSV, JSON, HTML, dan mencetak tabel.',
            'icon' => 'download',
            'icon_bg' => 'bg-slate-800',
            'accent' => 'group-hover:text-slate-800',
        ],
        [
            'title' => 'Tabulator — Events & API',
            'url' => 'https://tabulator.info/docs/6.3/events',
            'domain' => 'tabulator.info/docs/6.3',
            'description' => 'Daftar event dan method API untuk mengontrol tabel dari JavaScript.',
            'icon' => 'code-2',
            'icon_bg' => 'bg-emerald-700',
            'accent' => 'group-hover:text-emerald-700',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-tabulator flex-1 bg-slate-50">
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
                            'root_class' => 'ez-tabulator',
                            'css_file' => '/css/ui-tabulator.css',
                            'js_files' => [['src' => '/js/basic-js/tabulator.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/luxon/luxon.min.js', '/assets/vendor/tabulator/tabulator.min.js'],
                            'code_wrap_class' => 'ez-tabulator-code-wrap',
                            'code_class' => 'ez-tabulator-code',
                            'copy_class' => 'ez-tabulator-copy-btn',
                            'accent' => 'emerald',
                        ]);
                        $this->renderBasicTable();
                        $this->renderFilterTable();
                        $this->renderPaginationTable();
                        $this->renderSelectionTable();
                        $this->renderGroupTable();
                        $this->renderEditableTable();
                        $this->renderFormatterTable();
                        $this->renderTreeTable();
                        $this->renderLayoutTable();
                        $this->renderExportTable();
                        $this->renderThemeTable();
                        $this->renderBenefits();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <!-- Memuat library Tabulator dari lokal (Luxon diperlukan formatter datetime) -->
        <script src="/assets/vendor/luxon/luxon.min.js" defer></script>
        <script src="/assets/vendor/tabulator/tabulator.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-tabulator-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tabulator-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tabulator-glow-emerald pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tabulator-glow-teal pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tabulator</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-4 py-1.5 text-xs font-medium text-emerald-200">
                            <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            EazZy UI Library &bull; Tabulator
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-tabulator-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-600/20 text-emerald-300 ring-1 ring-emerald-400/30 sm:flex">
                                <i data-lucide="table-2" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://tabulator.info/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-emerald-200">Tabulator</a>
                                    <span class="ez-tabulator-gradient-text">Interaktif</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Pustaka tabel data JavaScript yang ringan dan fleksibel&mdash;lengkap dengan sortir, filter,
                                    paginasi, seleksi baris, pengelompokan, editor sel, formatter kustom, data bertingkat,
                                    ekspor, hingga dukungan tema terang dan gelap.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="table-2" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> 13 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-teal-300" aria-hidden="true"></i> 10+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-lime-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="ez-tabulator-hero-cta inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500">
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
        <nav class="ez-tabulator-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi tabulator">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tabulator-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-emerald-100 bg-emerald-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-emerald-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-emerald-700/80">
                    Klik header kolom untuk mengurutkan, gunakan filter di bawah judul kolom, dan klik ganda sel untuk mengedit.
                    Tekan <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">Enter</kbd>
                    untuk menyimpan atau <kbd class="rounded border border-emerald-200 bg-white px-1 text-[10px] font-semibold">Esc</kbd>
                    untuk membatalkan.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tabulator?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">Tabulator</strong> adalah pustaka JavaScript yang ringan dan sangat
                        fleksibel untuk membuat tabel data interaktif di halaman web Anda. Berbeda dengan pustaka tabel lain yang
                        mungkin lebih berat, Tabulator fokus pada performa dan kustomisasi yang mendalam, memungkinkan Anda untuk
                        menampilkan, memanipulasi, dan berinteraksi dengan data tabel dengan efisien.
                    </p>
                    <p>
                        Ini adalah alternatif yang sangat baik untuk pustaka seperti DataTables jika Anda membutuhkan solusi yang lebih
                        ringan namun tetap kaya fitur seperti penyortiran, pemfilteran, pengelompokan, pengeditan sel, dan paginasi.
                    </p>
                    <p>
                        Halaman ini memakai Tabulator versi 6.3.1 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/tabulator/</code>.
                        Kunjungi situs resmi Tabulator untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://tabulator.info/" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-600 hover:underline">tabulator.info</a>.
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

    private function renderBasicTable(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 01', 'heading-dasar', 'Tabel Dasar dengan Edit Sel & Sortir', 'Panduan Kolom', 'https://tabulator.info/docs/6.3/columns'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Contoh tabel sederhana yang diinisialisasi menggunakan Tabulator. Klik header kolom untuk menyortir,
                        atau klik ganda sel <strong>Nama Lengkap</strong> dan <strong>Kota</strong> untuk mengeditnya.
                        Kolom status memakai formatter <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">tickCross</code>
                        dengan ikon Lucide.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div id="my-data-table" class="ez-tabulator-table" role="region" aria-label="Contoh tabel data karyawan"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
<div id="my-data-table"></div>

<script src="/assets/vendor/tabulator/tabulator.min.js" defer></script>
<script>
  const table = new Tabulator("#my-data-table", {
    height: "311px",
    data: [
      { id: 1, nama: "Budi Santoso", umur: 30, kota: "Jakarta", status: true },
      { id: 2, nama: "Siti Aminah", umur: 24, kota: "Bandung", status: false },
    ],
    layout: "fitColumns",
    columns: [
      { title: "ID", field: "id", width: 60 },
      { title: "Nama Lengkap", field: "nama", minWidth: 150, editor: "input" },
      { title: "Umur", field: "umur", width: 80, hozAlign: "center", sorter: "number" },
      { title: "Kota", field: "kota", minWidth: 100, editor: "input" },
      { title: "Status", field: "status", width: 120, hozAlign: "center",
        formatter: "tickCross", sorter: "boolean" },
    ],
  });
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFilterTable(): void
    {
        ?>
        <section id="filter" class="scroll-mt-28" aria-labelledby="heading-filter">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-filter', 'Sortir, Filter Header & Pencarian Cepat', 'Panduan Filter', 'https://tabulator.info/docs/6.3/filter'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap kolom memiliki filter di bawah judulnya. Gunakan pencarian cepat untuk mencocokkan nama, jabatan,
                        departemen, atau kota sekaligus, lalu padukan dengan tombol status. Jumlah hasil diperbarui otomatis.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol filter karyawan">
                            <div class="ez-tabulator-field ez-tabulator-field--search">
                                <label for="filter-search">Pencarian cepat</label>
                                <input type="search" id="filter-search" class="form-input" placeholder="Cari nama, jabatan, kota..." autocomplete="off">
                            </div>
                            <div class="ez-tabulator-field">
                                <span class="ez-tabulator-field-label">Status</span>
                                <div class="ez-tabulator-segmented" role="group" aria-label="Filter status karyawan">
                                    <button type="button" class="ez-tabulator-seg-btn is-active" data-filter-status="all" aria-pressed="true">Semua</button>
                                    <button type="button" class="ez-tabulator-seg-btn" data-filter-status="true" aria-pressed="false">Aktif</button>
                                    <button type="button" class="ez-tabulator-seg-btn" data-filter-status="false" aria-pressed="false">Nonaktif</button>
                                </div>
                            </div>
                            <button type="button" id="filter-reset" class="ez-tabulator-btn">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset Filter
                            </button>
                        </div>

                        <p class="ez-tabulator-meta" aria-live="polite">
                            Menampilkan <strong id="filter-count" class="text-slate-900">24</strong>
                            <span>karyawan</span>
                        </p>

                        <div id="filter-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan dengan filter"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-filter', <<<'CODE'
const table = new Tabulator("#filter-table", {
  layout: "fitColumns",
  pagination: false,
  columns: [
    { title: "Nama", field: "nama", headerFilter: "input" },
    { title: "Departemen", field: "departemen", headerFilter: "list",
      headerFilterParams: { values: { Teknologi: "Teknologi", Keuangan: "Keuangan", Pemasaran: "Pemasaran" }, clearable: true } },
    { title: "Gaji", field: "gaji", formatter: "money", hozAlign: "right" },
    { title: "Status", field: "status", formatter: "tickCross" },
  ],
});

// Filter cepat lintas kolom
table.setFilter((data) =>
  [data.nama, data.jabatan, data.departemen, data.kota]
    .some((nilai) => String(nilai).toLowerCase().includes(kataKunci))
);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPaginationTable(): void
    {
        ?>
        <section id="pagination" class="scroll-mt-28" aria-labelledby="heading-pagination">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-pagination', 'Paginasi Lokal dengan Kontrol Halaman', 'Panduan Paginasi', 'https://tabulator.info/docs/6.3/page'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Data karyawan dibagi menjadi beberapa halaman. Gunakan tombol navigasi atau pilih ukuran halaman
                        dari daftar bawaan Tabulator. Teks antarmuka paginasi otomatis mengikuti bahasa aktif.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div id="pagination-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan dengan paginasi"></div>

                        <div class="ez-tabulator-pagination-bar" role="group" aria-label="Navigasi halaman tabel">
                            <div class="ez-tabulator-toolbar ez-tabulator-toolbar--compact">
                                <button type="button" id="pagination-first" class="ez-tabulator-btn is-sm" aria-label="Halaman pertama">
                                    <i data-lucide="chevrons-left" class="h-4 w-4" aria-hidden="true"></i> Awal
                                </button>
                                <button type="button" id="pagination-prev" class="ez-tabulator-btn is-sm" aria-label="Halaman sebelumnya">
                                    <i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i> Sebelumnya
                                </button>
                                <button type="button" id="pagination-next" class="ez-tabulator-btn is-sm" aria-label="Halaman berikutnya">
                                    Berikutnya <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                                </button>
                                <button type="button" id="pagination-last" class="ez-tabulator-btn is-sm" aria-label="Halaman terakhir">
                                    Akhir <i data-lucide="chevrons-right" class="h-4 w-4" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="ez-tabulator-meta mb-0" aria-live="polite">
                                Halaman <strong id="pagination-page" class="text-slate-900">1</strong>
                                <span>dari</span> <strong id="pagination-total" class="text-slate-900">5</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-pagination', <<<'CODE'
const table = new Tabulator("#pagination-table", {
  layout: "fitColumns",
  pagination: true,
  paginationMode: "local",
  paginationSize: 5,
  paginationSizeSelector: [5, 10, 20],
  paginationCounter: "rows",
  langs: {
    id: {
      pagination: {
        page_size: "Ukuran Halaman",
        first: "Awal", prev: "Sebelumnya",
        next: "Berikutnya", last: "Akhir",
      },
    },
  },
  locale: "id",
  columns: [
    { title: "ID", field: "id", width: 70 },
    { title: "Nama", field: "nama", minWidth: 180 },
    { title: "Departemen", field: "departemen", minWidth: 150 },
    { title: "Kota", field: "kota", minWidth: 130 },
    { title: "Gaji", field: "gaji", formatter: "money", hozAlign: "right" },
  ],
});

table.on("pageLoaded", () => {
  console.log("Halaman", table.getPage(), "dari", table.getPageMax());
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSelectionTable(): void
    {
        ?>
        <section id="selection" class="scroll-mt-28" aria-labelledby="heading-selection">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-selection', 'Seleksi Baris dengan Checkbox', 'Panduan Seleksi', 'https://tabulator.info/docs/6.3/select'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih baris melalui checkbox di kolom pertama atau checkbox pada header untuk memilih semua.
                        Pilihan dapat dihapus sekaligus; jumlah baris terpilih selalu diperbarui.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol seleksi baris">
                            <button type="button" id="selection-select-all" class="ez-tabulator-btn is-sm">
                                <i data-lucide="check-check" class="h-4 w-4" aria-hidden="true"></i> Pilih Semua
                            </button>
                            <button type="button" id="selection-clear" class="ez-tabulator-btn is-sm">
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i> Kosongkan Pilihan
                            </button>
                            <button type="button" id="selection-delete" class="ez-tabulator-btn is-sm is-danger" disabled>
                                <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i> Hapus Terpilih
                            </button>
                            <p class="ez-tabulator-meta mb-0 ml-auto" aria-live="polite">
                                Terpilih: <strong id="selection-count" class="text-slate-900">0</strong>
                                <span>baris</span>
                            </p>
                        </div>

                        <div id="selection-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan dengan seleksi baris"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-selection', <<<'CODE'
const table = new Tabulator("#selection-table", {
  layout: "fitColumns",
  selectableRows: true,
  columns: [
    { formatter: "rowSelection", titleFormatter: "rowSelection",
      hozAlign: "center", headerSort: false, width: 44 },
    { title: "Nama", field: "nama", minWidth: 160 },
    { title: "Departemen", field: "departemen" },
    { title: "Kota", field: "kota" },
  ],
});

table.on("rowSelectionChanged", (data, rows) => {
  const info = document.querySelector("#selection-count");
  info.textContent = rows.length;
});

table.selectRow([1, 3, 5]); // pilih berdasarkan ID baris
table.deselectRow();        // kosongkan semua pilihan
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderGroupTable(): void
    {
        ?>
        <section id="group" class="scroll-mt-28" aria-labelledby="heading-group">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-group', 'Pengelompokan Baris per Departemen', 'Panduan Grouping', 'https://tabulator.info/docs/6.3/group'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Baris dikelompokkan berdasarkan nilai kolom yang dipilih. Header grup menampilkan nama grup beserta
                        jumlah anggotanya, dan grup dapat dibuka atau ditutup sekaligus.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol pengelompokan tabel">
                            <div class="ez-tabulator-field">
                                <label for="group-field">Kelompokkan berdasarkan</label>
                                <select id="group-field" class="form-input">
                                    <option value="departemen">Departemen</option>
                                    <option value="kota">Kota</option>
                                    <option value="status">Status</option>
                                </select>
                            </div>
                            <label class="ez-tabulator-check">
                                <input type="checkbox" id="group-open" checked>
                                <span>Buka semua grup</span>
                            </label>
                        </div>

                        <div id="group-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan yang dikelompokkan"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-group', <<<'CODE'
const table = new Tabulator("#group-table", {
  layout: "fitColumns",
  groupBy: "departemen",
  groupStartOpen: true,
  groupHeader: (value, count) =>
    `<span class="ez-tabulator-group-title">${value}</span>
     <span class="ez-tabulator-group-count">${count} anggota</span>`,
  columns: [
    { title: "Nama", field: "nama", minWidth: 170 },
    { title: "Jabatan", field: "jabatan", minWidth: 170 },
    { title: "Kota", field: "kota" },
    { title: "Gaji", field: "gaji", formatter: "money", hozAlign: "right" },
  ],
});

table.setGroupBy("kota");
table.setGroupStartOpen(false);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderEditableTable(): void
    {
        ?>
        <section id="edit" class="scroll-mt-28" aria-labelledby="heading-edit">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-edit', 'Edit Sel, Validasi & Baris Dinamis', 'Panduan Editor', 'https://tabulator.info/docs/6.3/edit'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Klik ganda sel untuk mengedit nama, departemen, jabatan, kota, gaji, atau status. Kolom gaji memakai
                        editor angka dengan validasi minimal 0. Tambahkan baris baru lewat formulir di bawah, atau hapus baris
                        melalui tombol tempat sampah.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div id="edit-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan yang dapat diedit"></div>

                        <form id="edit-form" class="ez-tabulator-add-form" novalidate>
                            <div class="ez-tabulator-add-head">
                                <h3 class="text-sm font-semibold text-slate-900">Tambah Baris Baru</h3>
                                <p class="ez-tabulator-meta mb-0">
                                    Total baris: <strong id="edit-count" class="text-slate-900">10</strong>
                                </p>
                            </div>
                            <div class="ez-tabulator-form-grid">
                                <div>
                                    <label for="edit-name">Nama</label>
                                    <input type="text" id="edit-name" name="nama" class="form-input" placeholder="Nama lengkap" required>
                                </div>
                                <div>
                                    <label for="edit-dept">Departemen</label>
                                    <select id="edit-dept" name="departemen" class="form-input">
                                        <option value="Teknologi">Teknologi</option>
                                        <option value="Keuangan">Keuangan</option>
                                        <option value="Pemasaran">Pemasaran</option>
                                        <option value="Desain">Desain</option>
                                        <option value="Operasional">Operasional</option>
                                        <option value="Sumber Daya Manusia">Sumber Daya Manusia</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="edit-role">Jabatan</label>
                                    <input type="text" id="edit-role" name="jabatan" class="form-input" placeholder="Contoh: Web Developer" required>
                                </div>
                                <div>
                                    <label for="edit-city">Kota</label>
                                    <input type="text" id="edit-city" name="kota" class="form-input" placeholder="Contoh: Jakarta" required>
                                </div>
                                <div>
                                    <label for="edit-salary">Gaji</label>
                                    <input type="number" id="edit-salary" name="gaji" class="form-input" min="0" step="100000" placeholder="8000000" required>
                                </div>
                                <div>
                                    <label for="edit-status">Status</label>
                                    <select id="edit-status" name="status" class="form-input">
                                        <option value="true">Aktif</option>
                                        <option value="false">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="ez-tabulator-form-actions">
                                <button type="submit" class="ez-tabulator-btn is-primary">
                                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah Baris
                                </button>
                                <button type="button" id="edit-reset" class="ez-tabulator-btn">
                                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-edit', <<<'CODE'
const table = new Tabulator("#edit-table", {
  layout: "fitColumns",
  columns: [
    { title: "Nama", field: "nama", editor: "input",
      validator: ["required", "minLength:2"] },
    { title: "Departemen", field: "departemen", editor: "list",
      editorParams: { values: ["Teknologi", "Keuangan", "Pemasaran"] } },
    { title: "Gaji", field: "gaji", editor: "number", hozAlign: "right",
      validator: ["required", "min:0"], formatter: "money" },
    { title: "Status", field: "status", editor: true,
      formatter: "tickCross" },
    { title: "Aksi", formatter: "buttonCross", hozAlign: "center",
      cellClick: (event, cell) => cell.getRow().delete() },
  ],
});

table.addRow({ id: 11, nama: "Rara", gaji: 7500000, status: true });
table.on("cellEdited", (cell) => console.log(cell.getField(), cell.getValue()));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormatterTable(): void
    {
        ?>
        <section id="formatter" class="scroll-mt-28" aria-labelledby="heading-formatter">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-formatter', 'Formatter Kustom: Badge, Progres & Avatar', 'Panduan Formatter', 'https://tabulator.info/docs/6.3/format'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Formatter kustom mengubah nilai sel menjadi komponen visual: avatar inisial untuk pemilik proyek,
                        badge prioritas dan status berwarna, bilah progres, format mata uang, serta tanggal.
                        Arahkan kursor ke bilah progres untuk melihat persentasenya.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div id="formatter-table" class="ez-tabulator-table" role="region" aria-label="Tabel proyek dengan formatter kustom"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-formatter', <<<'CODE'
const progressFormatter = (cell) => {
  const nilai = Number(cell.getValue()) || 0;
  const state = nilai >= 70 ? "is-high" : nilai >= 40 ? "is-mid" : "is-low";
  return `<div class="ez-tabulator-progress ${state}" title="${nilai}%">
    <span class="ez-tabulator-progress-track">
      <span class="ez-tabulator-progress-bar" style="width:${nilai}%"></span>
    </span>
    <span class="ez-tabulator-progress-label">${nilai}%</span>
  </div>`;
};

const badgeFormatter = (cell) => {
  const kelas = { Mendesak: "is-danger", Normal: "is-info", Rendah: "is-neutral" };
  return `<span class="ez-tabulator-badge ${kelas[cell.getValue()] || "is-neutral"}">${cell.getValue()}</span>`;
};

new Tabulator("#formatter-table", {
  layout: "fitColumns",
  columns: [
    { title: "Progres", field: "progres", formatter: progressFormatter },
    { title: "Prioritas", field: "prioritas", formatter: badgeFormatter },
  ],
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTreeTable(): void
    {
        ?>
        <section id="tree" class="scroll-mt-28" aria-labelledby="heading-tree">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-tree', 'Data Bertingkat (Nested Tree) 3 Level', 'Panduan Tree Data', 'https://tabulator.info/docs/6.3/tree'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Struktur organisasi ditampilkan sebagai pohon tiga tingkat: divisi, tim, lalu proyek.
                        Klik ikon panah di samping nama unit untuk membuka atau menutup cabang, atau gunakan tombol
                        buka/tutup semua di bawah.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol data bertingkat">
                            <button type="button" id="tree-expand-all" class="ez-tabulator-btn is-sm">
                                <i data-lucide="chevrons-down-up" class="h-4 w-4" aria-hidden="true"></i> Buka Semua
                            </button>
                            <button type="button" id="tree-collapse-all" class="ez-tabulator-btn is-sm">
                                <i data-lucide="chevrons-up-down" class="h-4 w-4" aria-hidden="true"></i> Tutup Semua
                            </button>
                            <p class="ez-tabulator-meta mb-0 ml-auto">
                                Klik header <strong>Unit</strong> untuk mengurutkan cabang.
                            </p>
                        </div>

                        <div id="tree-table" class="ez-tabulator-table" role="region" aria-label="Tabel struktur organisasi bertingkat"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tree', <<<'CODE'
const dataOrganisasi = [
  {
    id: 1, unit: "Divisi Teknologi", pimpinan: "Budi Santoso", anggota: 12, status: true,
    _children: [
      {
        id: 11, unit: "Tim Frontend", pimpinan: "Budi Santoso", anggota: 4, status: true,
        _children: [
          { id: 111, unit: "Portal Pelanggan", pimpinan: "Budi Santoso", anggota: 2, status: true },
        ],
      },
    ],
  },
];

const table = new Tabulator("#tree-table", {
  layout: "fitColumns",
  dataTree: true,
  dataTreeChildField: "_children",
  dataTreeStartExpanded: true,
  data: dataOrganisasi,
  columns: [
    { title: "Unit", field: "unit", minWidth: 240 },
    { title: "Pimpinan", field: "pimpinan", minWidth: 160 },
    { title: "Anggota", field: "anggota", hozAlign: "center", width: 100 },
    { title: "Status", field: "status", formatter: "tickCross", hozAlign: "center", width: 90 },
  ],
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLayoutTable(): void
    {
        ?>
        <section id="layout" class="scroll-mt-28" aria-labelledby="heading-layout">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-layout', 'Layout, Visibilitas & Urutan Kolom', 'Panduan Layout', 'https://tabulator.info/docs/6.3/layout'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ganti mode layout tabel, tampilkan atau sembunyikan kolom lewat checkbox, dan seret header kolom
                        untuk mengubah urutannya. Setiap perubahan layout membangun ulang tabel dengan opsi yang dipilih.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol layout dan kolom">
                            <div class="ez-tabulator-field">
                                <label for="layout-select">Mode layout</label>
                                <select id="layout-select" class="form-input">
                                    <option value="fitColumns">fitColumns</option>
                                    <option value="fitData">fitData</option>
                                    <option value="fitDataFill">fitDataFill</option>
                                    <option value="fitDataStretch">fitDataStretch</option>
                                    <option value="fitDataTable">fitDataTable</option>
                                </select>
                            </div>
                            <div class="ez-tabulator-field ez-tabulator-field--grow">
                                <span class="ez-tabulator-field-label">Tampilkan kolom</span>
                                <div class="ez-tabulator-column-toggles">
                                    <label class="ez-tabulator-check"><input type="checkbox" data-column-toggle="produk" checked> <span>Produk</span></label>
                                    <label class="ez-tabulator-check"><input type="checkbox" data-column-toggle="kategori" checked> <span>Kategori</span></label>
                                    <label class="ez-tabulator-check"><input type="checkbox" data-column-toggle="stok" checked> <span>Stok</span></label>
                                    <label class="ez-tabulator-check"><input type="checkbox" data-column-toggle="harga" checked> <span>Harga</span></label>
                                    <label class="ez-tabulator-check"><input type="checkbox" data-column-toggle="rating" checked> <span>Rating</span></label>
                                </div>
                            </div>
                        </div>

                        <div id="layout-table" class="ez-tabulator-table" role="region" aria-label="Tabel produk dengan pengaturan layout"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-layout', <<<'CODE'
const table = new Tabulator("#layout-table", {
  layout: "fitColumns",      // fitData | fitDataFill | fitDataStretch | fitDataTable
  movableColumns: true,      // seret header untuk memindahkan kolom
  resizableColumns: true,
  columns: [
    { title: "Produk", field: "produk", minWidth: 160 },
    { title: "Kategori", field: "kategori", minWidth: 140 },
    { title: "Stok", field: "stok", hozAlign: "center", width: 90 },
  ],
});

table.toggleColumn("stok", false); // sembunyikan kolom
table.showColumn("stok");          // tampilkan kembali
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderExportTable(): void
    {
        ?>
        <section id="export" class="scroll-mt-28" aria-labelledby="heading-export">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 10', 'heading-export', 'Ekspor CSV, JSON, HTML & Cetak', 'Panduan Download', 'https://tabulator.info/docs/6.3/download'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tabulator dapat mengekspor data tabel ke CSV, JSON, atau HTML melalui method
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">download()</code>,
                        menyalin JSON ke clipboard, serta membuka jendela cetak dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">print()</code>.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol ekspor tabel">
                            <button type="button" class="ez-tabulator-btn is-sm" data-export="csv">
                                <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i> Ekspor CSV
                            </button>
                            <button type="button" class="ez-tabulator-btn is-sm" data-export="json">
                                <i data-lucide="file-json" class="h-4 w-4" aria-hidden="true"></i> Ekspor JSON
                            </button>
                            <button type="button" class="ez-tabulator-btn is-sm" data-export="html">
                                <i data-lucide="file-code" class="h-4 w-4" aria-hidden="true"></i> Ekspor HTML
                            </button>
                            <button type="button" class="ez-tabulator-btn is-sm" data-export="copy">
                                <i data-lucide="clipboard-copy" class="h-4 w-4" aria-hidden="true"></i> Salin JSON
                            </button>
                            <button type="button" class="ez-tabulator-btn is-sm" data-export="print">
                                <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i> Cetak
                            </button>
                        </div>

                        <div id="export-table" class="ez-tabulator-table" role="region" aria-label="Tabel karyawan untuk ekspor"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-export', <<<'CODE'
// Ekspor data tabel
table.download("csv", "karyawan.csv");
table.download("json", "karyawan.json");
table.download("html", "karyawan.html");

// Salin JSON ke clipboard
const json = JSON.stringify(table.getData(), null, 2);
await navigator.clipboard.writeText(json);

// Cetak tabel (semua baris, sertakan gaya)
table.print(false, true);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderThemeTable(): void
    {
        ?>
        <section id="tema" class="scroll-mt-28" aria-labelledby="heading-tema">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 11', 'heading-tema', 'Tema Terang & Gelap serta Layout Responsif', 'Panduan Tema', 'https://tabulator.info/docs/6.3/layout'); ?>

                <div class="ez-tabulator-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tabel ini mengikuti tema aktif situs melalui atribut <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">data-theme</code>
                        pada elemen <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">html</code>.
                        Pada layar sempit, layout <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">responsiveLayout: "collapse"</code>
                        melipat kolom ke panel yang dapat dibuka.
                    </p>

                    <div class="ez-tabulator-demo-card">
                        <div class="ez-tabulator-toolbar" role="group" aria-label="Kontrol tema tabel">
                            <button type="button" id="theme-demo-toggle" class="ez-tabulator-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ganti Tema
                            </button>
                            <p class="ez-tabulator-meta mb-0 ml-auto">
                                Tema situs saat ini: <strong id="theme-demo-status" class="text-slate-900">Terang</strong>
                            </p>
                        </div>

                        <div id="theme-table" class="ez-tabulator-table" role="region" aria-label="Tabel ringkasan proyek yang mengikuti tema"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
const table = new Tabulator("#theme-table", {
  layout: "fitColumns",
  responsiveLayout: "collapse",
  responsiveLayoutCollapseStartOpen: false,
  columns: [
    { title: "Proyek", field: "proyek", minWidth: 190 },
    { title: "Pemilik", field: "pemilik", minWidth: 160 },
    { title: "Progres", field: "progres", minWidth: 140 },
    { title: "Prioritas", field: "prioritas", width: 110 },
    { title: "Status", field: "status", width: 110 },
  ],
});

// Sinkronkan ulang saat tema situs berubah
document.addEventListener("eaz:themechange", ({ detail }) => {
  table.redraw();
  console.log("Tema aktif:", detail.theme);
});
CODE); ?>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Tabulator</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tabulator membuat tabel data interaktif tetap rapi dan mudah dipindai, baik untuk puluhan baris maupun data yang jauh lebih besar.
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

    private function renderGuide(): void
    {
        ?>
        <section id="panduan" class="scroll-mt-28" aria-labelledby="heading-panduan">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Tabulator yang Nyaman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tabel yang baik mudah dipindai, tetap ringan saat datanya bertambah, dan aman ketika pengguna mengedit isinya.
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
                        Pelajari sumber resmi Tabulator berikut untuk memahami kolom, formatter, editor, filter, grouping,
                        paginasi, data tree, ekspor, serta event dan API.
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
        <header class="ez-tabulator-card-head">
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
        <div class="ez-tabulator-code-wrap">
            <button type="button" class="ez-tabulator-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-tabulator-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TabulatorPage())->render();
?>
