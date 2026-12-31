<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class XlsxPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#baca', 'icon' => 'file-up', 'label' => 'Baca File'],
        ['href' => '#tulis', 'icon' => 'file-pen-line', 'label' => 'Tulis Data'],
        ['href' => '#buku', 'icon' => 'book-open-check', 'label' => 'Multi-Sheet'],
        ['href' => '#util', 'icon' => 'repeat-2', 'label' => 'Konversi JSON'],
        ['href' => '#formula', 'icon' => 'sigma', 'label' => 'Rumus'],
        ['href' => '#format', 'icon' => 'calendar-clock', 'label' => 'Format Sel'],
        ['href' => '#ekspor', 'icon' => 'download', 'label' => 'Ekspor Format'],
        ['href' => '#csv', 'icon' => 'file-text', 'label' => 'CSV'],
        ['href' => '#opsi', 'icon' => 'sliders-horizontal', 'label' => 'Opsi Baca'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API Utilitas'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#panduan', 'icon' => 'lightbulb', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'file-stack',
            'title' => 'Dukungan Format Luas',
            'text' => 'Mendukung berbagai format spreadsheet populer termasuk XLSX, XLS, XLSB, ODS, CSV, dan TXT untuk kebutuhan baca maupun tulis.',
        ],
        [
            'icon' => 'wrench',
            'title' => 'Fungsionalitas Kaya',
            'text' => 'Menyediakan utilitas untuk konversi data yang mudah antara spreadsheet, array, JSON, HTML, serta akses langsung ke sel dan rentang.',
        ],
        [
            'icon' => 'monitor-smartphone',
            'title' => 'Kompatibilitas Lintas Platform',
            'text' => 'Dapat digunakan di browser web modern dengan File API maupun di lingkungan server Node.js memakai API yang sama.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'file-up',
            'color' => 'text-teal-600',
            'title' => 'Baca Spreadsheet Langsung di Browser',
            'text' => 'Pengguna dapat mengunggah berkas Excel atau CSV lalu datanya langsung dibaca untuk ditampilkan, divalidasi, atau diproses di aplikasi.',
        ],
        [
            'icon' => 'file-down',
            'color' => 'text-emerald-500',
            'title' => 'Ekspor Data ke Banyak Format',
            'text' => 'Tabel dan kumpulan data dapat diubah menjadi XLSX, CSV, JSON, atau HTML sehingga mudah dibagikan dan diolah di aplikasi lain.',
        ],
        [
            'icon' => 'table-2',
            'color' => 'text-blue-500',
            'title' => 'Kelola Banyak Sheet dan Sel',
            'text' => 'Buat beberapa lembar kerja, atur lebar kolom, gabungkan sel, dan format angka atau tanggal agar laporan terlihat rapi.',
        ],
        [
            'icon' => 'sigma',
            'color' => 'text-amber-500',
            'title' => 'Hitung Nilai Tanpa Ribet',
            'text' => 'Rumus umum dan utilitas sel membantu Anda menghitung total, rata-rata, atau mengubah data tanpa menulis logika perhitungan dari nol.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'shield-check',
            'title' => 'Pastikan library sudah dimuat',
            'text' => 'Periksa window.XLSX sebelum memanggil API-nya. Muat vendor dengan defer lalu tunggu hingga siap agar tidak terjadi error saat inisialisasi.',
        ],
        [
            'icon' => 'gauge',
            'title' => 'Batasi data besar dengan opsi baca',
            'text' => 'Gunakan sheetRows atau range saat hanya membutuhkan sebagian data, dan tampilkan pratinjau beberapa baris pertama agar halaman tetap ringan.',
        ],
        [
            'icon' => 'calendar-days',
            'title' => 'Pilih raw, cellDates, dan defval dengan tepat',
            'text' => 'Gunakan raw:false untuk nilai terformat, cellDates untuk objek tanggal, dan defval untuk mengisi sel kosong secara konsisten.',
        ],
        [
            'icon' => 'shield-alert',
            'title' => 'Validasi file dan bersihkan tampilan',
            'text' => 'Periksa ekstensi serta ukuran file sebelum diproses, dan batasi jumlah baris pratinjau saat menampilkan isi spreadsheet dari pengguna.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'SheetJS — Getting Started',
            'url' => 'https://docs.sheetjs.com/docs/',
            'domain' => 'docs.sheetjs.com/docs',
            'description' => 'Panduan instalasi, konsep dasar workbook dan worksheet, serta langkah pertama memakai SheetJS.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'SheetJS — Parse Options',
            'url' => 'https://docs.sheetjs.com/docs/api/parse-options/',
            'domain' => 'docs.sheetjs.com/docs/api',
            'description' => 'Opsi membaca file seperti type, cellDates, sheetRows, range, raw, dan pemilih lembar kerja.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'SheetJS — Write Options',
            'url' => 'https://docs.sheetjs.com/docs/api/write-options/',
            'domain' => 'docs.sheetjs.com/docs/api',
            'description' => 'Opsi menulis file seperti bookType, type, compression, dan pengaturan tanggal saat ekspor.',
            'icon' => 'file-output',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'SheetJS — Array Utilities',
            'url' => 'https://docs.sheetjs.com/docs/api/utilities/array',
            'domain' => 'docs.sheetjs.com/docs/api',
            'description' => 'Utilitas array dan objek: aoa_to_sheet, json_to_sheet, sheet_to_json, serta sheet_add_aoa.',
            'icon' => 'rows-3',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'SheetJS — CSV Utilities',
            'url' => 'https://docs.sheetjs.com/docs/api/utilities/csv',
            'domain' => 'docs.sheetjs.com/docs/api',
            'description' => 'Konversi CSV dan teks: sheet_to_csv, sheet_to_txt, pemisah FS, dan opsi pemformatan.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'SheetJS — Common Spreadsheet Format',
            'url' => 'https://docs.sheetjs.com/docs/csf/',
            'domain' => 'docs.sheetjs.com/docs/csf',
            'description' => 'Struktur workbook, worksheet, sel (t, v, f, z), rentang, dan buku kerja multi-sheet.',
            'icon' => 'table-2',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'SheetJS — File Formats',
            'url' => 'https://docs.sheetjs.com/docs/miscellany/formats/',
            'domain' => 'docs.sheetjs.com/docs',
            'description' => 'Daftar format spreadsheet yang didukung beserta dukungan baca dan tulisnya.',
            'icon' => 'file-stack',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'SheetJS — Input Solutions',
            'url' => 'https://docs.sheetjs.com/docs/solutions/input',
            'domain' => 'docs.sheetjs.com/docs/solutions',
            'description' => 'Pola membaca file dari input pengguna, drag dan drop, FileReader, serta unggahan server.',
            'icon' => 'upload-cloud',
            'icon_bg' => 'bg-teal-700',
            'accent' => 'group-hover:text-teal-700',
        ],
        [
            'title' => 'SheetJS — Output Solutions',
            'url' => 'https://docs.sheetjs.com/docs/solutions/output',
            'domain' => 'docs.sheetjs.com/docs/solutions',
            'description' => 'Pola menulis dan mengunduh file: Blob, writeFile, dan integrasi tombol ekspor.',
            'icon' => 'download',
            'icon_bg' => 'bg-cyan-700',
            'accent' => 'group-hover:text-cyan-700',
        ],
        [
            'title' => 'SheetJS — Demos',
            'url' => 'https://docs.sheetjs.com/docs/demos/',
            'domain' => 'docs.sheetjs.com/docs/demos',
            'description' => 'Contoh integrasi SheetJS dengan framework, bundler, dan berbagai lingkungan aplikasi.',
            'icon' => 'app-window',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-xlsx flex-1 bg-slate-50">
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
                            'root_class' => 'ez-xlsx',
                            'css_file' => '/css/ui-xlsx.css',
                            'js_files' => [['src' => '/js/basic-js/xlsx.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/xlxs/xlsx.min.js'],
                            'code_wrap_class' => 'ez-xlsx-code-wrap',
                            'code_class' => 'ez-xlsx-code',
                            'copy_class' => 'ez-xlsx-copy-btn',
                            'accent' => 'teal',
                        ]);
                        $this->renderReadSection();
                        $this->renderWriteSection();
                        $this->renderWorkbookSection();
                        $this->renderConvertSection();
                        $this->renderFormulaSection();
                        $this->renderFormatSection();
                        $this->renderExportSection();
                        $this->renderCsvSection();
                        $this->renderOptionsSection();
                        $this->renderApiSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <!-- Memuat library SheetJS dari lokal -->
        <script src="/assets/vendor/xlxs/xlsx.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-xlsx-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-xlsx-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-xlsx-glow-teal pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-xlsx-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">SheetJS (XLSX)</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-teal-400/25 bg-teal-400/10 px-4 py-1.5 text-xs font-medium text-teal-200">
                            <span class="flex h-2 w-2 rounded-full bg-teal-400"></span>
                            EazZy UI Library &bull; SheetJS
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-xlsx-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-teal-500/20 text-teal-300 ring-1 ring-teal-400/30 sm:flex">
                                <i data-lucide="table-properties" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://sheetjs.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-teal-200">SheetJS (XLSX)</a>
                                    <span class="ez-xlsx-gradient-text">Spreadsheet</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Library JavaScript untuk membaca, menulis, dan mengonversi file spreadsheet langsung di browser&mdash;lengkap
                                    dengan dukungan XLSX, XLS, ODS, CSV, HTML, rumus, format sel, hingga ekspor multi-sheet.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-teal-300" aria-hidden="true"></i> 15 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 10+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-teal-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-teal-400">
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
        <nav class="ez-xlsx-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi SheetJS">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-xlsx-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-teal-100 bg-teal-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-teal-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-teal-700/80">
                    Semua demo di halaman ini berjalan di browser tanpa server. Coba unggah file contoh, ubah data,
                    lalu unduh hasilnya dalam format XLSX, CSV, atau JSON.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu SheetJS (XLSX)?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">SheetJS</strong> adalah pustaka JavaScript serbaguna untuk memproses
                        file spreadsheet. Anda dapat membaca file dari komputer pengguna, mengubah datanya menjadi array atau JSON,
                        membuat buku kerja baru dari data aplikasi, hingga mengekspor tabel ke berbagai format file.
                    </p>
                    <p>
                        Dalam proyek ini, SheetJS digunakan untuk memproses data spreadsheet; contoh implementasi nyata dapat dilihat
                        pada halaman
                        <a href="https://ui.eaz-zy.site/data-management" class="font-semibold text-teal-600 hover:underline" target="_blank" rel="noopener noreferrer">Manajemen Data</a>.
                        Halaman ini memakai SheetJS versi 0.20.3 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/xlxs/</code>.
                        Kunjungi situs resmi
                        <a href="https://sheetjs.com/" class="font-semibold text-teal-600 hover:underline" target="_blank" rel="noopener noreferrer">sheetjs.com</a>
                        untuk informasi produk dan dokumentasi lengkap.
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
            </article>
        </section>
        <?php
    }

    private function renderReadSection(): void
    {
        ?>
        <section id="baca" class="scroll-mt-28" aria-labelledby="heading-baca">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-baca', 'Baca File & Pratinjau Spreadsheet', 'Panduan Membaca', 'https://docs.sheetjs.com/docs/api/parse-options/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Unggah file <strong>XLSX</strong>, <strong>XLS</strong>, <strong>CSV</strong>, <strong>ODS</strong>, atau
                        <strong>XLSB</strong> untuk dibaca dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">XLSX.read()</code>.
                        Pilih lembar kerja pada daftar untuk melihat pratinjau tabelnya. Anda juga dapat memuat atau mengunduh
                        buku kerja contoh untuk mencoba tanpa file eksternal.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div id="read-dropzone" class="ez-xlsx-dropzone">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-600 text-white shadow-md shadow-teal-600/20">
                                <i data-lucide="upload-cloud" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900">Tarik &amp; lepas file spreadsheet di sini</p>
                                <p class="mt-0.5 text-xs text-slate-500">Format yang didukung: .xlsx, .xls, .xlsb, .ods, .csv, .txt</p>
                            </div>
                            <label for="read-file-input" class="ez-xlsx-btn is-primary is-sm ez-xlsx-cursor-pointer">
                                <i data-lucide="file-up" class="h-4 w-4" aria-hidden="true"></i> Pilih File
                            </label>
                            <input type="file" id="read-file-input" accept=".xlsx,.xls,.xlsm,.xlsb,.ods,.fods,.csv,.txt" class="ez-xlsx-sr-only">
                        </div>

                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol baca file spreadsheet">
                            <button type="button" id="read-load-sample" class="ez-xlsx-btn is-sm">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Muat Contoh
                            </button>
                            <button type="button" id="read-download-sample" class="ez-xlsx-btn is-sm">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Unduh Contoh XLSX
                            </button>
                            <button type="button" id="read-clear" class="ez-xlsx-btn is-sm">
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i> Bersihkan
                            </button>
                            <div class="ez-xlsx-field ez-xlsx-field--sheet">
                                <label for="read-sheet-select" class="ez-xlsx-field-label">Lembar kerja</label>
                                <select id="read-sheet-select" class="ez-xlsx-input" disabled>
                                    <option value="0">Belum ada buku kerja</option>
                                </select>
                            </div>
                        </div>

                        <p class="ez-xlsx-meta" id="read-status" aria-live="polite">Menyiapkan pembaca spreadsheet...</p>
                        <p class="ez-xlsx-meta" id="read-meta"></p>

                        <div id="read-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau lembar spreadsheet">
                            <p class="ez-xlsx-empty">Pilih file spreadsheet atau muat contoh untuk melihat pratinjau.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-baca', <<<'CODE'
<input type="file" id="file-input" accept=".xlsx,.xls,.csv,.ods">

<script src="/assets/vendor/xlxs/xlsx.min.js" defer></script>
<script>
  const input = document.getElementById("file-input");

  input.addEventListener("change", async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const buffer = await file.arrayBuffer();
    const workbook = XLSX.read(buffer, {
      type: "array",
      cellDates: true,
      sheetRows: 500,
    });

    const sheetName = workbook.SheetNames[0];
    const worksheet = workbook.Sheets[sheetName];

    // Ubah lembar kerja menjadi array objek JSON
    const rows = XLSX.utils.sheet_to_json(worksheet, { defval: "" });

    // Tampilkan pratinjau tabel HTML
    const html = XLSX.utils.sheet_to_html(worksheet);
    document.querySelector("#preview").innerHTML = html;

    console.log(sheetName, rows);
  });
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderWriteSection(): void
    {
        ?>
        <section id="tulis" class="scroll-mt-28" aria-labelledby="heading-tulis">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-tulis', 'Tulis Data & Ekspor dari Tabel Interaktif', 'Panduan Menulis', 'https://docs.sheetjs.com/docs/api/write-options/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah isi tabel langsung di halaman, tambah atau hapus baris, lalu ekspor hasilnya. SheetJS mengubah data
                        menjadi lembar kerja dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">json_to_sheet()</code>
                        dan menulis file melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">XLSX.writeFile()</code>.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol editor data tabel">
                            <button type="button" id="write-add-row" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah Baris
                            </button>
                            <button type="button" id="write-reset" class="ez-xlsx-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset Data
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="write-count" aria-live="polite">0 baris siap diekspor</p>
                        </div>

                        <div class="ez-xlsx-sheet-wrap">
                            <table class="ez-xlsx-table" id="write-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Departemen</th>
                                        <th scope="col">Gaji</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="write-rows"></tbody>
                            </table>
                        </div>

                        <div class="ez-xlsx-toolbar ez-xlsx-toolbar--export" role="group" aria-label="Ekspor tabel data karyawan">
                            <button type="button" id="write-export-xlsx" class="ez-xlsx-btn is-sm">
                                <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i> Unduh XLSX
                            </button>
                            <button type="button" id="write-export-csv" class="ez-xlsx-btn is-sm">
                                <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i> Unduh CSV
                            </button>
                            <button type="button" id="write-export-json" class="ez-xlsx-btn is-sm">
                                <i data-lucide="braces" class="h-4 w-4" aria-hidden="true"></i> Unduh JSON
                            </button>
                            <button type="button" id="write-export-html" class="ez-xlsx-btn is-sm">
                                <i data-lucide="file-code-2" class="h-4 w-4" aria-hidden="true"></i> Unduh HTML
                            </button>
                            <span class="ez-xlsx-status-inline" id="write-status" aria-live="polite"></span>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tulis', <<<'CODE'
const rows = [
  { Nama: "Budi Santoso", Departemen: "Teknologi", Gaji: 8500000, Status: true },
  { Nama: "Siti Aminah", Departemen: "Keuangan", Gaji: 9200000, Status: false },
];

const worksheet = XLSX.utils.json_to_sheet(rows);
const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, worksheet, "Karyawan");

// Unduh sebagai XLSX
XLSX.writeFile(workbook, "data-karyawan.xlsx");

// Unduh sebagai CSV (lembar pertama)
XLSX.writeFile(workbook, "data-karyawan.csv", { bookType: "csv" });

// Ambil JSON untuk keperluan lain
const json = XLSX.utils.sheet_to_json(worksheet, { defval: "" });
console.log(json);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderWorkbookSection(): void
    {
        ?>
        <section id="buku" class="scroll-mt-28" aria-labelledby="heading-buku">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-buku', 'Buku Kerja Multi-Sheet & Navigasi Tab', 'Format Buku Kerja', 'https://docs.sheetjs.com/docs/csf/book'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Satu file Excel dapat berisi beberapa lembar kerja. Buat buku kerja dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">book_new()</code>
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">book_append_sheet()</code>,
                        lalu berpindah tab untuk melihat isi setiap lembar sebelum mengunduh buku kerja contoh.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol buku kerja multi-sheet">
                            <div id="workbook-tabs" class="ez-xlsx-tabs" role="tablist" aria-label="Lembar buku kerja"></div>
                            <button type="button" id="workbook-download" class="ez-xlsx-btn is-sm is-primary ml-auto">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Unduh Buku Kerja
                            </button>
                        </div>

                        <p class="ez-xlsx-meta" id="workbook-meta" aria-live="polite"></p>

                        <div id="workbook-preview" class="ez-xlsx-sheet-wrap" role="tabpanel" aria-live="polite"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-buku', <<<'CODE'
const workbook = XLSX.utils.book_new();

const produk = XLSX.utils.json_to_sheet([
  { Kode: "P01", Produk: "Kaos", Harga: 12000 },
  { Kode: "P02", Produk: "Topi", Harga: 15000 },
]);
const penjualan = XLSX.utils.aoa_to_sheet([
  ["Bulan", "Terjual", "Pendapatan"],
  ["Januari", 120, 1440000],
  ["Februari", 150, 1800000],
]);

XLSX.utils.book_append_sheet(workbook, produk, "Produk");
XLSX.utils.book_append_sheet(workbook, penjualan, "Penjualan");

// Nama semua lembar kerja
console.log(workbook.SheetNames); // ["Produk", "Penjualan"]

// Unduh satu file berisi semua lembar
XLSX.writeFile(workbook, "laporan-multi-sheet.xlsx");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderConvertSection(): void
    {
        ?>
        <section id="util" class="scroll-mt-28" aria-labelledby="heading-util">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-util', 'Konversi JSON ↔ Tabel Spreadsheet', 'Utilitas Array', 'https://docs.sheetjs.com/docs/api/utilities/array'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tempel array JSON di bawah, lalu konversi menjadi lembar kerja dan tabel HTML dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">json_to_sheet()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">sheet_to_html()</code>,
                        atau kembalikan ke JSON dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">sheet_to_json()</code>.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-field">
                            <label for="convert-json" class="ez-xlsx-field-label">Data JSON (array objek)</label>
                            <textarea id="convert-json" class="ez-xlsx-input ez-xlsx-textarea" rows="8" spellcheck="false" placeholder="Tempel array JSON di sini..."></textarea>
                        </div>

                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol konversi JSON ke tabel">
                            <button type="button" id="convert-run" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> Konversi ke Tabel
                            </button>
                            <button type="button" id="convert-reset" class="ez-xlsx-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Muat Contoh
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="convert-status" aria-live="polite"></p>
                        </div>

                        <div id="convert-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau hasil konversi JSON"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-util', <<<'CODE'
const data = [
  { name: "Budi Santoso", city: "Jakarta", score: 92 },
  { name: "Siti Aminah", city: "Bandung", score: 88 },
];

const worksheet = XLSX.utils.json_to_sheet(data);
const htmlTable = XLSX.utils.sheet_to_html(worksheet);
const backToJson = XLSX.utils.sheet_to_json(worksheet);

// Array of arrays (tanpa baris judul)
const worksheet2 = XLSX.utils.aoa_to_sheet([
  ["Nama", "Kota", "Skor"],
  ["Budi Santoso", "Jakarta", 92],
]);

console.log(htmlTable, backToJson, worksheet2);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormulaSection(): void
    {
        ?>
        <section id="formula" class="scroll-mt-28" aria-labelledby="heading-formula">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-formula', 'Rumus & Perhitungan dalam Sel', 'Format Spreadsheet', 'https://docs.sheetjs.com/docs/csf/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Sel spreadsheet dapat menyimpan rumus melalui properti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">f</code>.
                        SheetJS menyimpan rumus beserta nilai tersimpannya, lalu aplikasi spreadsheet seperti Excel menghitung ulang
                        saat file dibuka. Gunakan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">sheet_to_formulae()</code>
                        untuk memeriksa daftar rumus.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-grid-2">
                            <div>
                                <h3 class="ez-xlsx-subhead">Pratinjau nilai sel</h3>
                                <div id="formula-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau tabel dengan rumus"></div>
                            </div>
                            <div>
                                <h3 class="ez-xlsx-subhead">Hasil sheet_to_formulae()</h3>
                                <pre id="formula-output" class="ez-xlsx-formula-output" aria-live="polite"></pre>
                            </div>
                        </div>

                        <div class="ez-xlsx-toolbar ez-xlsx-toolbar--export" role="group" aria-label="Kontrol demo rumus">
                            <button type="button" id="formula-download" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Unduh Contoh Rumus
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="formula-status" aria-live="polite"></p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-formula', <<<'CODE'
const worksheet = XLSX.utils.aoa_to_sheet([
  ["Produk", "Harga", "Qty", "Subtotal"],
  ["Kaos", 12000, 3],
  ["Topi", 15000, 2],
  ["Total", "", ""],
]);

// Sel D2 = B2 * C2, D3 = B3 * C3, D5 = SUM(D2:D3)
worksheet["D2"] = { t: "n", v: 36000, f: "B2*C2" };
worksheet["D3"] = { t: "n", v: 30000, f: "B3*C3" };
worksheet["D5"] = { t: "n", v: 66000, f: "SUM(D2:D3)" };

worksheet["!ref"] = "A1:D5";

console.log(XLSX.utils.sheet_to_formulae(worksheet));

const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, worksheet, "Rumus");
XLSX.writeFile(workbook, "contoh-rumus.xlsx");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormatSection(): void
    {
        ?>
        <section id="format" class="scroll-mt-28" aria-labelledby="heading-format">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-format', 'Format Angka, Persentase & Tanggal', 'Format Sel', 'https://docs.sheetjs.com/docs/miscellany/formats/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Properti <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">z</code>
                        menyimpan kode format angka sel, seperti ribuan, persen, desimal, atau tanggal. Fungsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">format_cell()</code>
                        menampilkan teks terformat sesuai kode tersebut.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-grid-2">
                            <div>
                                <h3 class="ez-xlsx-subhead">Pratinjau tampilan terformat</h3>
                                <div id="format-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau sel dengan format angka dan tanggal"></div>
                            </div>
                            <div>
                                <h3 class="ez-xlsx-subhead">Nilai mentah &amp; hasil format_cell()</h3>
                                <pre id="format-output" class="ez-xlsx-formula-output" aria-live="polite"></pre>
                            </div>
                        </div>

                        <div class="ez-xlsx-toolbar ez-xlsx-toolbar--export" role="group" aria-label="Kontrol demo format sel">
                            <button type="button" id="format-download" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Unduh Contoh Format
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="format-status" aria-live="polite"></p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-format', <<<'CODE'
const worksheet = { "!ref": "A1:B4" };

worksheet["A1"] = { t: "s", v: "Harga" };
worksheet["B1"] = { t: "n", v: 1250000, z: "#,##0" };

worksheet["A2"] = { t: "s", v: "Diskon" };
worksheet["B2"] = { t: "n", v: 0.15, z: "0%" };

worksheet["A3"] = { t: "s", v: "Rasio" };
worksheet["B3"] = { t: "n", v: 0.825, z: "0.00" };

worksheet["A4"] = { t: "s", v: "Tanggal" };
worksheet["B4"] = { t: "n", v: 46386, z: "yyyy-mm-dd" };

// Hasil: "1,250,000", "15%", "0.83", "2026-12-30"
console.log(XLSX.utils.format_cell(worksheet["B1"]));
console.log(XLSX.utils.format_cell(worksheet["B2"]));
console.log(XLSX.utils.format_cell(worksheet["B3"]));
console.log(XLSX.utils.format_cell(worksheet["B4"]));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderExportSection(): void
    {
        ?>
        <section id="ekspor" class="scroll-mt-28" aria-labelledby="heading-ekspor">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-ekspor', 'Ekspor ke Berbagai Format File', 'Panduan Output', 'https://docs.sheetjs.com/docs/solutions/output'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Satu buku kerja yang sama dapat ditulis ke beberapa format. Tentukan nama file, pilih format
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">bookType</code>,
                        lalu file akan diunduh langsung dari browser.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol ekspor laporan penjualan">
                            <div class="ez-xlsx-field">
                                <label for="export-filename" class="ez-xlsx-field-label">Nama file</label>
                                <input type="text" id="export-filename" class="ez-xlsx-input" value="laporan-penjualan" autocomplete="off" spellcheck="false">
                            </div>
                        </div>

                        <div class="ez-xlsx-toolbar" role="group" aria-label="Pilih format ekspor">
                            <button type="button" class="ez-xlsx-btn is-sm is-primary" data-export-format="xlsx">
                                <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i> XLSX
                            </button>
                            <button type="button" class="ez-xlsx-btn is-sm" data-export-format="csv">
                                <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i> CSV
                            </button>
                            <button type="button" class="ez-xlsx-btn is-sm" data-export-format="ods">
                                <i data-lucide="table-2" class="h-4 w-4" aria-hidden="true"></i> ODS
                            </button>
                            <button type="button" class="ez-xlsx-btn is-sm" data-export-format="html">
                                <i data-lucide="file-code-2" class="h-4 w-4" aria-hidden="true"></i> HTML
                            </button>
                            <button type="button" class="ez-xlsx-btn is-sm" data-export-format="json">
                                <i data-lucide="braces" class="h-4 w-4" aria-hidden="true"></i> JSON
                            </button>
                        </div>

                        <p class="ez-xlsx-meta" id="export-status" aria-live="polite"></p>

                        <div id="export-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau data ekspor penjualan"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ekspor', <<<'CODE'
const data = [
  { Produk: "Kaos", Kota: "Jakarta", Terjual: 120, Pendapatan: 1440000 },
  { Produk: "Topi", Kota: "Bandung", Terjual: 90, Pendapatan: 1350000 },
  { Produk: "Jaket", Kota: "Surabaya", Terjual: 60, Pendapatan: 1080000 },
];

const worksheet = XLSX.utils.json_to_sheet(data);
const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, worksheet, "Penjualan");

// Tulis dengan bookType eksplisit
XLSX.writeFile(workbook, "laporan-penjualan.xlsx", { bookType: "xlsx" });
XLSX.writeFile(workbook, "laporan-penjualan.csv", { bookType: "csv" });
XLSX.writeFile(workbook, "laporan-penjualan.ods", { bookType: "ods" });
XLSX.writeFile(workbook, "laporan-penjualan.html", { bookType: "html" });

// JSON langsung dari data aplikasi
const blob = new Blob([JSON.stringify(data, null, 2)], {
  type: "application/json;charset=utf-8;",
});
const url = URL.createObjectURL(blob);
const link = document.createElement("a");
link.href = url;
link.download = "laporan-penjualan.json";
link.click();
URL.revokeObjectURL(url);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCsvSection(): void
    {
        ?>
        <section id="csv" class="scroll-mt-28" aria-labelledby="heading-csv">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-csv', 'Baca & Tulis CSV dengan Pemilih Pemisah', 'Utilitas CSV', 'https://docs.sheetjs.com/docs/api/utilities/csv'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        CSV dapat dibaca melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">XLSX.read(text, { type: "string" })</code>.
                        Pilih pemisah kolom secara otomatis atau tentukan sendiri dengan opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">FS</code>,
                        lalu unduh hasilnya sebagai XLSX.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-field">
                            <label for="csv-input" class="ez-xlsx-field-label">Teks CSV</label>
                            <textarea id="csv-input" class="ez-xlsx-input ez-xlsx-textarea" rows="7" spellcheck="false" placeholder="Tempel teks CSV di sini..."></textarea>
                        </div>

                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol konversi CSV">
                            <div class="ez-xlsx-field">
                                <label for="csv-delimiter" class="ez-xlsx-field-label">Pemisah kolom</label>
                                <select id="csv-delimiter" class="ez-xlsx-input">
                                    <option value="auto">Otomatis</option>
                                    <option value=",">Koma (,)</option>
                                    <option value=";">Titik koma (;)</option>
                                    <option value="tab">Tab</option>
                                </select>
                            </div>
                            <button type="button" id="csv-run" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> Konversi CSV
                            </button>
                            <button type="button" id="csv-download" class="ez-xlsx-btn is-sm">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Unduh XLSX
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="csv-status" aria-live="polite"></p>
                        </div>

                        <div id="csv-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau tabel hasil CSV"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-csv', <<<'CODE'
const csvText = `Nama,Departemen,Gaji
Budi Santoso,Teknologi,8500000
Siti Aminah,Keuangan,9200000`;

// Pemisah otomatis
const workbook = XLSX.read(csvText, { type: "string" });
const worksheet = workbook.Sheets[workbook.SheetNames[0]];

// Pemisah titik koma secara eksplisit
const csvSemicolon = "Nama;Kota\nBudi;Jakarta\nSiti;Bandung";
const wb2 = XLSX.read(csvSemicolon, { type: "string", FS: ";" });

// Kembalikan ke teks CSV
const output = XLSX.utils.sheet_to_csv(worksheet, { FS: "," });
const rows = XLSX.utils.sheet_to_json(worksheet);
console.log(output, rows, wb2.SheetNames);
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderOptionsSection(): void
    {
        ?>
        <section id="opsi" class="scroll-mt-28" aria-labelledby="heading-opsi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-opsi', 'Opsi Pembacaan: raw, header, defval & Tanggal', 'Opsi Parse', 'https://docs.sheetjs.com/docs/api/parse-options/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Saat mengubah lembar kerja menjadi JSON dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">sheet_to_json()</code>,
                        opsi seperti <strong>raw</strong>, <strong>header</strong>, dan <strong>defval</strong> menentukan bentuk hasilnya.
                        Ubah opsi di bawah dan lihat perubahan JSON secara langsung.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol opsi pembacaan lembar kerja">
                            <label class="ez-xlsx-check">
                                <input type="checkbox" id="options-raw">
                                <span>Nilai mentah (raw: true)</span>
                            </label>
                            <label class="ez-xlsx-check">
                                <input type="checkbox" id="options-defval">
                                <span>Isi sel kosong (defval: "")</span>
                            </label>
                            <div class="ez-xlsx-field">
                                <label for="options-header" class="ez-xlsx-field-label">Bentuk header</label>
                                <select id="options-header" class="ez-xlsx-input">
                                    <option value="object">Objek (baris pertama sebagai kunci)</option>
                                    <option value="array">Array (header: 1)</option>
                                </select>
                            </div>
                            <p class="ez-xlsx-meta mb-0 ml-auto" id="options-status" aria-live="polite"></p>
                        </div>

                        <pre id="options-output" class="ez-xlsx-formula-output ez-xlsx-json-output" aria-live="polite"></pre>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-opsi', <<<'CODE'
const worksheet = XLSX.utils.aoa_to_sheet([
  ["Nama", "Skor", "Tanggal", "Catatan"],
  ["Budi Santoso", 85.5, 46386, "Selesai"],
  ["Siti Aminah", 92.25, 46387, "Proses"],
  ["Andi Pratama", 78, 46388, ""],
]);

// Nilai terformat (bukan angka mentah)
const formatted = XLSX.utils.sheet_to_json(worksheet, {
  raw: false,
  defval: "-",
});

// Array, bukan objek
const asArray = XLSX.utils.sheet_to_json(worksheet, {
  header: 1,
  raw: true,
});

console.log(formatted, asArray);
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
                <?php $this->renderCardHead('Fitur 10', 'heading-api', 'Jelajahi API Utilitas SheetJS', 'Dokumentasi API', 'https://docs.sheetjs.com/docs/api/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Objek <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">XLSX.utils</code>
                        menyediakan helper alamat sel dan rentang. Masukkan alamat sel seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">C5</code>
                        dan rentang seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">A1:C5</code>
                        untuk melihat hasil encode/decode beserta contoh format sel.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol API utilitas sel dan rentang">
                            <div class="ez-xlsx-field">
                                <label for="api-cell-input" class="ez-xlsx-field-label">Alamat sel</label>
                                <input type="text" id="api-cell-input" class="ez-xlsx-input ez-xlsx-input--mono" value="C5" autocomplete="off" spellcheck="false">
                            </div>
                            <div class="ez-xlsx-field">
                                <label for="api-range-input" class="ez-xlsx-field-label">Rentang sel</label>
                                <input type="text" id="api-range-input" class="ez-xlsx-input ez-xlsx-input--mono" value="A1:C5" autocomplete="off" spellcheck="false">
                            </div>
                            <button type="button" id="api-run" class="ez-xlsx-btn is-sm is-primary">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> Hitung
                            </button>
                            <button type="button" id="api-reset" class="ez-xlsx-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset
                            </button>
                        </div>

                        <p class="ez-xlsx-meta" id="api-status" aria-live="polite"></p>

                        <dl class="ez-xlsx-api-grid">
                            <div class="ez-xlsx-api-item">
                                <dt>encode_cell()</dt>
                                <dd><code id="api-encode-cell">C5</code></dd>
                            </div>
                            <div class="ez-xlsx-api-item">
                                <dt>decode_cell()</dt>
                                <dd><code id="api-decode-cell">{ r: 4, c: 2 }</code></dd>
                            </div>
                            <div class="ez-xlsx-api-item">
                                <dt>encode_range()</dt>
                                <dd><code id="api-encode-range">A1:C5</code></dd>
                            </div>
                            <div class="ez-xlsx-api-item">
                                <dt>decode_range()</dt>
                                <dd><code id="api-decode-range">{ s: { r: 0, c: 0 }, e: { r: 4, c: 2 } }</code></dd>
                            </div>
                            <div class="ez-xlsx-api-item">
                                <dt>format_cell()</dt>
                                <dd><code id="api-format-cell">1,234.50</code></dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const cellAddress = XLSX.utils.encode_cell({ r: 4, c: 2 }); // "C5"
const cellObject = XLSX.utils.decode_cell("C5");           // { r: 4, c: 2 }

const rangeAddress = XLSX.utils.encode_range({
  s: { r: 0, c: 0 },
  e: { r: 4, c: 2 },
}); // "A1:C5"

const rangeObject = XLSX.utils.decode_range("A1:C5");
// { s: { r: 0, c: 0 }, e: { r: 4, c: 2 } }

// Format sel angka
const cell = { t: "n", v: 1234.5, z: "#,##0.00" };
console.log(XLSX.utils.format_cell(cell)); // "1,234.50"

console.log(cellAddress, cellObject, rangeAddress, rangeObject);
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
                <?php $this->renderCardHead('Fitur 11', 'heading-tema', 'Tema Terang & Gelap serta Tampilan Responsif', 'Demo Interaktif', 'https://docs.sheetjs.com/docs/demos/'); ?>

                <div class="ez-xlsx-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Seluruh pratinjau tabel di halaman ini mengikuti tema situs melalui atribut
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">data-theme</code>
                        pada elemen <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">html</code>.
                        Pada layar kecil, tabel dapat digulir horizontal tanpa merusak tata letak halaman.
                    </p>

                    <div class="ez-xlsx-demo-card">
                        <div class="ez-xlsx-toolbar" role="group" aria-label="Kontrol tema tampilan tabel">
                            <button type="button" id="theme-demo-toggle" class="ez-xlsx-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ganti Tema
                            </button>
                            <p class="ez-xlsx-meta mb-0 ml-auto">
                                Tema situs saat ini: <strong id="theme-demo-status" class="ez-xlsx-strong">Terang</strong>
                            </p>
                        </div>

                        <div id="theme-preview" class="ez-xlsx-sheet-wrap" role="region" aria-label="Pratinjau tabel yang mengikuti tema"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
// Tabel bawaan sudah mengikuti CSS variabel & class dark
function currentTheme() {
  return document.documentElement.getAttribute("data-theme") || "light";
}

document.addEventListener("eaz:themechange", (event) => {
  const theme = event.detail?.theme || currentTheme();
  console.log("Tema aktif:", theme);
  // Bangun ulang pratinjau atau warna khusus bila diperlukan
});

console.log("Tema awal:", currentTheme());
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat SheetJS</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        SheetJS membantu aplikasi web membaca, mengolah, dan mengekspor data spreadsheet tanpa memerlukan perangkat lunak tambahan di komputer pengguna.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips SheetJS yang Aman &amp; Efisien</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pemrosesan spreadsheet di browser memberi pengalaman langsung kepada pengguna, tetapi tetap perlu
                        memperhatikan performa, ukuran data, dan keamanan tampilan.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-600 text-white shadow-md shadow-teal-600/20">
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi SheetJS berikut untuk memahami opsi baca dan tulis, utilitas array dan CSV,
                        struktur format spreadsheet, solusi input/output, serta contoh integrasi di berbagai lingkungan.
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
        <header class="ez-xlsx-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-700 transition-colors hover:border-teal-300 hover:bg-teal-100 hover:text-teal-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-xlsx-code-wrap">
            <button type="button" class="ez-xlsx-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-xlsx-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new XlsxPage())->render();
?>
