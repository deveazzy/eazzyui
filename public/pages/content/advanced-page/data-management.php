<?php
/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */
final class DataManagementPage
{
    private const FEATURES = [
        [
            'icon' => 'list-tree',
            'tone' => 'sky',
            'title' => 'Hierarki 3 Level:',
            'text' => 'Kelola perusahaan, cabang, dan produk dalam struktur pohon yang dapat diperluas.',
        ],
        [
            'icon' => 'square-pen',
            'tone' => 'blue',
            'title' => 'Formulir CRUD:',
            'text' => 'Tambah, ubah, dan hapus data melalui modal dengan validasi bidang.',
        ],
        [
            'icon' => 'chart-column',
            'tone' => 'indigo',
            'title' => 'Grafik Interaktif:',
            'text' => 'Komposisi status dan nilai produk diperbarui otomatis dari data terkini.',
        ],
        [
            'icon' => 'arrow-up-down',
            'tone' => 'amber',
            'title' => 'Impor & Ekspor:',
            'text' => 'Impor CSV atau XLSX, lalu ekspor data ke CSV, XLSX, dan PDF.',
        ],
        [
            'icon' => 'filter',
            'tone' => 'emerald',
            'title' => 'Filter & Pencarian:',
            'text' => 'Saring berdasarkan status dan cari data dengan cepat di seluruh level.',
        ],
        [
            'icon' => 'hard-drive',
            'tone' => 'rose',
            'title' => 'Penyimpanan Lokal:',
            'text' => 'Perubahan data tersimpan otomatis di browser melalui localStorage.',
        ],
    ];

    private const EXPORTS = [
        [
            'id' => 'export-csv-btn',
            'icon' => 'file-text',
            'label' => 'Export CSV',
            'tone' => 'emerald',
        ],
        [
            'id' => 'export-xlsx-btn',
            'icon' => 'file-spreadsheet',
            'label' => 'Export XLSX',
            'tone' => 'violet',
        ],
        [
            'id' => 'export-pdf-btn',
            'icon' => 'file-type',
            'label' => 'Export PDF',
            'tone' => 'rose',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-data-management flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-dm-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderAnalyticsSection();
                    $this->renderDataSection();
                    ?>
                    <p class="ez-dm-footnote flex items-start justify-center gap-2 text-center text-xs leading-relaxed">
                        <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        <span>Semua perubahan data dan hasil impor disimpan di localStorage browser Anda.</span>
                    </p>
                </div>
            </div>

            <?php
            $this->renderFormModal();
            $this->renderImportModal();
            $this->renderConfirmModal();
            ?>
            <div id="dm-toast-region" class="ez-dm-toast-region" role="status" aria-live="polite" aria-atomic="true"></div>
        </main>
        <script src="/assets/vendor/apexcharts/apexcharts.min.js" defer></script>
        <script src="/assets/vendor/xlxs/xlsx.min.js" defer></script>
        <script src="/assets/vendor/jspdf/jspdf.umd.min.js" defer></script>
        <script src="/assets/vendor/jspdf/jspdf.plugin.autotable.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-dm-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-dm-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-dm-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-dm-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-dm-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Manajemen Data</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Components &bull; Manajemen Data
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-dm-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="database" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-dm-gradient-text">Manajemen Data</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Kelola data perusahaan, cabang, dan produk dalam satu dasbor terpadu.
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Kombinasikan tabel pohon tiga level, grafik interaktif, formulir CRUD, serta impor dan ekspor data dalam satu halaman.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-tree" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Hierarki 3 Level
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="chart-column" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Grafik ApexCharts
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="arrow-up-down" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Impor &amp; Ekspor
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#data" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="table-2" class="h-4 w-4" aria-hidden="true"></i> Kelola Data
                            </a>
                            <a href="#grafik" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="chart-no-axes-combined" class="h-4 w-4" aria-hidden="true"></i> Lihat Grafik
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-dm-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Data Perusahaan</dt>
                            <dd id="dm-hero-companies" class="mt-1.5 text-xl font-extrabold text-white">20</dd>
                        </div>
                        <div class="ez-dm-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Total Cabang</dt>
                            <dd id="dm-hero-branches" class="mt-1.5 text-xl font-extrabold text-white">7</dd>
                        </div>
                        <div class="ez-dm-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Total Produk</dt>
                            <dd id="dm-hero-products" class="mt-1.5 text-xl font-extrabold text-white">4</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeaturesSection(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-dm-section-head">
                <h2 id="heading-fitur" class="ez-dm-section-title">Fitur Manajemen Data</h2>
                <span class="ez-dm-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-dm-section-desc mt-3">
                Satu halaman untuk mengelola, menganalisis, dan memindahkan data perusahaan secara menyeluruh.
            </p>

            <ul class="ez-dm-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-dm-feature">
                        <span class="ez-dm-feature-icon ez-dm-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-dm-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-dm-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderAnalyticsSection(): void
    {
        ?>
        <section id="grafik" aria-labelledby="heading-grafik" class="scroll-mt-28">
            <div class="ez-dm-section-head">
                <h2 id="heading-grafik" class="ez-dm-section-title">Ringkasan &amp; Grafik</h2>
                <span class="ez-dm-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-dm-section-desc mt-3">
                Statistik dan visualisasi diperbarui otomatis setiap kali data ditambah, diubah, dihapus, atau diimpor.
            </p>

            <div class="ez-dm-kpi-grid mt-5">
                <article class="ez-dm-kpi ez-dm-kpi--blue">
                    <span class="ez-dm-kpi-icon"><i data-lucide="building-2" class="h-5 w-5" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="ez-dm-kpi-label">Total Perusahaan</p>
                        <p id="dm-kpi-companies" class="ez-dm-kpi-value">20</p>
                        <p class="ez-dm-kpi-meta">Perusahaan terdaftar</p>
                    </div>
                </article>
                <article class="ez-dm-kpi ez-dm-kpi--indigo">
                    <span class="ez-dm-kpi-icon"><i data-lucide="layers" class="h-5 w-5" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="ez-dm-kpi-label">Total Cabang</p>
                        <p id="dm-kpi-branches" class="ez-dm-kpi-value">7</p>
                        <p class="ez-dm-kpi-meta">Cabang &amp; unit usaha</p>
                    </div>
                </article>
                <article class="ez-dm-kpi ez-dm-kpi--emerald">
                    <span class="ez-dm-kpi-icon"><i data-lucide="package" class="h-5 w-5" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="ez-dm-kpi-label">Total Produk</p>
                        <p id="dm-kpi-products" class="ez-dm-kpi-value">4</p>
                        <p class="ez-dm-kpi-meta">Produk &amp; layanan</p>
                    </div>
                </article>
                <article class="ez-dm-kpi ez-dm-kpi--amber">
                    <span class="ez-dm-kpi-icon"><i data-lucide="banknote" class="h-5 w-5" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <p class="ez-dm-kpi-label">Nilai Produk</p>
                        <p id="dm-kpi-value" class="ez-dm-kpi-value ez-dm-kpi-value--money">Rp 215.000.000</p>
                        <p class="ez-dm-kpi-meta">Akumulasi harga produk</p>
                    </div>
                </article>
            </div>

            <div class="ez-dm-chart-grid mt-5">
                <article class="ez-dm-panel ez-dm-chart-panel">
                    <div class="ez-dm-chart-head">
                        <h3 class="ez-dm-chart-title">Status Perusahaan</h3>
                        <span class="ez-dm-chart-badge">Aktif vs Nonaktif</span>
                    </div>
                    <div id="dm-chart-status" class="ez-dm-chart" role="img" aria-label="Grafik status perusahaan"></div>
                </article>
                <article class="ez-dm-panel ez-dm-chart-panel">
                    <div class="ez-dm-chart-head">
                        <h3 class="ez-dm-chart-title">Nilai Produk per Perusahaan</h3>
                        <span class="ez-dm-chart-badge">Akumulasi harga</span>
                    </div>
                    <div id="dm-chart-value" class="ez-dm-chart" role="img" aria-label="Grafik nilai produk per perusahaan"></div>
                </article>
            </div>
        </section>
        <?php
    }

    private function renderDataSection(): void
    {
        ?>
        <section id="data" aria-labelledby="heading-data" class="scroll-mt-28">
            <div class="ez-dm-panel ez-dm-data-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-dm-data-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-dm-section-head">
                        <h2 id="heading-data" class="ez-dm-section-title">Data Perusahaan, Cabang &amp; Produk</h2>
                        <span class="ez-dm-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-dm-section-desc mt-3">
                        Gunakan kontrol pohon untuk membuka level, tombol aksi untuk mengubah data, atau tambahkan data baru. Semua perubahan tersimpan otomatis di browser.
                    </p>
                </div>

                <div class="ez-dm-data-body p-5 sm:p-6">
                    <div class="ez-dm-toolbar">
                        <div class="ez-dm-toolbar-filters">
                            <label for="dm-search" class="ez-dm-sr-only">Cari data</label>
                            <div class="ez-dm-search">
                                <i data-lucide="search" class="ez-dm-search-icon h-4 w-4" aria-hidden="true"></i>
                                <input id="dm-search" type="search" class="ez-dm-input ez-dm-search-input" placeholder="Cari nama, ID, atau lokasi..." autocomplete="off">
                            </div>
                            <label for="dm-filter-status" class="ez-dm-sr-only">Filter status</label>
                            <select id="dm-filter-status" class="ez-dm-input ez-dm-select">
                                <option value="all">Semua Status</option>
                                <option value="active">Aktif (Perusahaan)</option>
                                <option value="operational">Operasional (Cabang)</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                            <button id="dm-reset-btn" type="button" class="ez-dm-btn ez-dm-btn--ghost" title="Reset Data" aria-label="Reset Data">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Reset</span>
                            </button>
                        </div>

                        <div class="ez-dm-toolbar-actions">
                            <button id="dm-add-btn" type="button" class="ez-dm-btn ez-dm-btn--primary" title="Tambah Data" aria-label="Tambah Data">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Tambah Data</span>
                            </button>
                            <button id="dm-import-btn" type="button" class="ez-dm-btn ez-dm-btn--secondary" title="Impor Data" aria-label="Impor Data">
                                <i data-lucide="upload" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Impor</span>
                            </button>
                            <div class="ez-dm-exports" role="group" aria-label="Aksi ekspor data">
                                <?php foreach (self::EXPORTS as $export): ?>
                                    <button
                                        id="<?= self::e($export['id']) ?>"
                                        type="button"
                                        class="ez-dm-export-btn ez-dm-export-btn--<?= self::e($export['tone']) ?>"
                                        title="<?= self::e($export['label']) ?>"
                                        aria-label="<?= self::e($export['label']) ?>"
                                    >
                                        <i data-lucide="<?= self::e($export['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                                        <span><?= self::e($export['label']) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <p id="dm-result-info" class="ez-dm-result-info" aria-live="polite"></p>

                    <div class="ez-dm-table-wrap mt-4">
                        <div
                            id="dm-table"
                            class="ez-dm-table"
                            aria-label="Tabel Manajemen Data"
                        ></div>
                        <div
                            id="dm-table-pagination"
                            class="ez-dm-pagination"
                            aria-label="Paginasi tabel"
                        ></div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderFormModal(): void
    {
        ?>
        <div
            id="dm-form-modal"
            class="ez-dm-modal hidden fixed inset-0 z-50"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dm-form-title"
            aria-hidden="true"
        >
            <div id="dm-form-backdrop" class="ez-dm-modal-backdrop absolute inset-0" aria-hidden="true"></div>
            <div class="ez-dm-modal-wrap pointer-events-none relative flex h-full w-full items-center justify-center p-4">
                <div class="ez-dm-modal-card ez-dm-form-card pointer-events-auto w-full max-w-2xl rounded-2xl">
                    <div class="ez-dm-modal-head flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="ez-dm-modal-title" id="dm-form-title">Tambah Data</h3>
                            <p id="dm-form-subtitle" class="ez-dm-modal-subtitle">Lengkapi bidang berikut untuk menambahkan data baru.</p>
                        </div>
                        <button
                            id="dm-form-close"
                            type="button"
                            class="ez-dm-modal-close inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                            aria-label="Tutup formulir"
                        >
                            <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                    </div>

                    <form id="dm-data-form" class="ez-dm-form" novalidate>
                        <div id="dm-form-error" class="ez-dm-form-error hidden" role="alert"></div>

                        <div class="ez-dm-form-grid">
                            <div id="dm-level-group" class="ez-dm-field">
                                <label for="dm-level" class="ez-dm-label">Level Data</label>
                                <select id="dm-level" name="level" class="ez-dm-input ez-dm-select">
                                    <option value="company">Perusahaan</option>
                                    <option value="branch">Cabang</option>
                                    <option value="product">Produk</option>
                                </select>
                            </div>

                            <div id="dm-parent-company-group" class="ez-dm-field hidden">
                                <label for="dm-parent-company" class="ez-dm-label">Perusahaan Induk</label>
                                <select id="dm-parent-company" name="parent_company" class="ez-dm-input ez-dm-select"></select>
                            </div>

                            <div id="dm-parent-branch-group" class="ez-dm-field hidden">
                                <label for="dm-parent-branch" class="ez-dm-label">Cabang Induk</label>
                                <select id="dm-parent-branch" name="parent_branch" class="ez-dm-input ez-dm-select"></select>
                            </div>
                        </div>

                        <fieldset id="dm-fields-company" class="ez-dm-fields-group">
                            <legend class="ez-dm-legend">Informasi Perusahaan</legend>
                            <div class="ez-dm-form-grid">
                                <div class="ez-dm-field">
                                    <label for="dm-nama-perusahaan" class="ez-dm-label">Nama Perusahaan <span class="ez-dm-required">*</span></label>
                                    <input id="dm-nama-perusahaan" name="nama_perusahaan" type="text" class="ez-dm-input" placeholder="Contoh: PT. Inovasi Digital" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-id-perusahaan" class="ez-dm-label">ID Perusahaan <span class="ez-dm-required">*</span></label>
                                    <input id="dm-id-perusahaan" name="id_perusahaan" type="text" class="ez-dm-input" placeholder="Contoh: CORP-001" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-bidang-usaha" class="ez-dm-label">Bidang Usaha <span class="ez-dm-required">*</span></label>
                                    <input id="dm-bidang-usaha" name="bidang_usaha" type="text" class="ez-dm-input" placeholder="Contoh: Teknologi Informasi" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-lokasi-perusahaan" class="ez-dm-label">Lokasi <span class="ez-dm-required">*</span></label>
                                    <input id="dm-lokasi-perusahaan" name="lokasi_perusahaan" type="text" class="ez-dm-input" placeholder="Contoh: Bandung" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-status-perusahaan" class="ez-dm-label">Status</label>
                                    <select id="dm-status-perusahaan" name="status_perusahaan" class="ez-dm-input ez-dm-select">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset id="dm-fields-branch" class="ez-dm-fields-group hidden">
                            <legend class="ez-dm-legend">Informasi Cabang</legend>
                            <div class="ez-dm-form-grid">
                                <div class="ez-dm-field">
                                    <label for="dm-nama-cabang" class="ez-dm-label">Nama Cabang <span class="ez-dm-required">*</span></label>
                                    <input id="dm-nama-cabang" name="nama_cabang" type="text" class="ez-dm-input" placeholder="Contoh: Kantor Cabang Jakarta" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-id-cabang" class="ez-dm-label">ID Cabang <span class="ez-dm-required">*</span></label>
                                    <input id="dm-id-cabang" name="id_cabang" type="text" class="ez-dm-input" placeholder="Contoh: BRANCH-JKT01" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-tipe-cabang" class="ez-dm-label">Tipe Cabang <span class="ez-dm-required">*</span></label>
                                    <input id="dm-tipe-cabang" name="tipe_cabang" type="text" class="ez-dm-input" placeholder="Contoh: Logistik" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-lokasi-kota" class="ez-dm-label">Lokasi <span class="ez-dm-required">*</span></label>
                                    <input id="dm-lokasi-kota" name="lokasi_kota" type="text" class="ez-dm-input" placeholder="Contoh: Jakarta Pusat" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-kepala-cabang" class="ez-dm-label">Kepala Cabang</label>
                                    <input id="dm-kepala-cabang" name="kepala_cabang" type="text" class="ez-dm-input" placeholder="Contoh: Budi Santoso" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-status-cabang" class="ez-dm-label">Status</label>
                                    <select id="dm-status-cabang" name="status_cabang" class="ez-dm-input ez-dm-select">
                                        <option value="Operasional">Operasional</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset id="dm-fields-product" class="ez-dm-fields-group hidden">
                            <legend class="ez-dm-legend">Informasi Produk</legend>
                            <div class="ez-dm-form-grid">
                                <div class="ez-dm-field">
                                    <label for="dm-nama-produk" class="ez-dm-label">Nama Produk <span class="ez-dm-required">*</span></label>
                                    <input id="dm-nama-produk" name="nama_produk" type="text" class="ez-dm-input" placeholder="Contoh: Sistem CRM Cloud" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-sku-produk" class="ez-dm-label">SKU Produk <span class="ez-dm-required">*</span></label>
                                    <input id="dm-sku-produk" name="sku_produk" type="text" class="ez-dm-input" placeholder="Contoh: SaaS-CRM-01" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-deskripsi-produk" class="ez-dm-label">Deskripsi <span class="ez-dm-required">*</span></label>
                                    <input id="dm-deskripsi-produk" name="deskripsi_produk" type="text" class="ez-dm-input" placeholder="Contoh: Platform Manajemen Hubungan Pelanggan" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-lokasi-produk" class="ez-dm-label">Lokasi <span class="ez-dm-required">*</span></label>
                                    <input id="dm-lokasi-produk" name="lokasi_produk" type="text" class="ez-dm-input" placeholder="Contoh: Virtual" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-kategori-produk" class="ez-dm-label">Kategori <span class="ez-dm-required">*</span></label>
                                    <input id="dm-kategori-produk" name="kategori_produk" type="text" class="ez-dm-input" placeholder="Contoh: Software as a Service" autocomplete="off">
                                </div>
                                <div class="ez-dm-field">
                                    <label for="dm-harga" class="ez-dm-label">Harga (Rp) <span class="ez-dm-required">*</span></label>
                                    <input id="dm-harga" name="harga" type="number" min="0" step="1000" class="ez-dm-input" placeholder="Contoh: 75000000" autocomplete="off">
                                </div>
                            </div>
                        </fieldset>

                        <div class="ez-dm-form-actions">
                            <button id="dm-form-cancel" type="button" class="ez-dm-btn ez-dm-btn--ghost">
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Batal</span>
                            </button>
                            <button id="dm-form-submit" type="submit" class="ez-dm-btn ez-dm-btn--primary">
                                <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                                <span id="dm-form-submit-label">Simpan Data</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    private function renderImportModal(): void
    {
        ?>
        <div
            id="dm-import-modal"
            class="ez-dm-modal hidden fixed inset-0 z-50"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dm-import-title"
            aria-hidden="true"
        >
            <div id="dm-import-backdrop" class="ez-dm-modal-backdrop absolute inset-0" aria-hidden="true"></div>
            <div class="ez-dm-modal-wrap pointer-events-none relative flex h-full w-full items-center justify-center p-4">
                <div class="ez-dm-modal-card ez-dm-form-card pointer-events-auto w-full max-w-xl rounded-2xl">
                    <div class="ez-dm-modal-head flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="ez-dm-modal-title" id="dm-import-title">Impor Data</h3>
                            <p class="ez-dm-modal-subtitle">Unggah file CSV atau XLSX dengan format kolom yang sesuai.</p>
                        </div>
                        <button
                            id="dm-import-close"
                            type="button"
                            class="ez-dm-modal-close inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                            aria-label="Tutup impor"
                        >
                            <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                    </div>

                    <form id="dm-import-form" class="ez-dm-form" novalidate>
                        <div id="dm-import-error" class="ez-dm-form-error hidden" role="alert"></div>

                        <div class="ez-dm-import-format">
                            <div class="min-w-0">
                                <p class="ez-dm-import-format-title">Format Kolom</p>
                                <p class="ez-dm-import-format-list">Level, Nama, ID, Deskripsi, Lokasi, Status, Kepala Cabang, Kategori, Harga, Induk</p>
                            </div>
                            <button id="dm-template-btn" type="button" class="ez-dm-btn ez-dm-btn--ghost ez-dm-btn--sm">
                                <i data-lucide="file-down" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Unduh Template</span>
                            </button>
                        </div>

                        <label for="dm-import-file" class="ez-dm-file-drop">
                            <i data-lucide="cloud-upload" class="ez-dm-file-icon h-7 w-7" aria-hidden="true"></i>
                            <span id="dm-import-file-name" class="ez-dm-file-name">Pilih file CSV/XLSX atau seret ke sini</span>
                            <span class="ez-dm-file-hint">Format didukung: .csv, .xlsx, .xls, .ods</span>
                            <input id="dm-import-file" name="import_file" type="file" accept=".csv,.xlsx,.xls,.ods" class="ez-dm-file-input">
                        </label>

                        <fieldset class="ez-dm-import-mode">
                            <legend class="ez-dm-legend">Mode Impor</legend>
                            <label class="ez-dm-radio">
                                <input type="radio" name="import_mode" value="merge" checked>
                                <span>
                                    <strong>Gabungkan</strong>
                                    <small>Perbarui data dengan ID yang sama, tambahkan yang baru.</small>
                                </span>
                            </label>
                            <label class="ez-dm-radio">
                                <input type="radio" name="import_mode" value="replace">
                                <span>
                                    <strong>Ganti Semua</strong>
                                    <small>Hapus data saat ini lalu ganti dengan isi file.</small>
                                </span>
                            </label>
                        </fieldset>

                        <div class="ez-dm-form-actions">
                            <button id="dm-import-cancel" type="button" class="ez-dm-btn ez-dm-btn--ghost">
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Batal</span>
                            </button>
                            <button id="dm-import-submit" type="submit" class="ez-dm-btn ez-dm-btn--primary">
                                <i data-lucide="upload" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Impor Sekarang</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    private function renderConfirmModal(): void
    {
        ?>
        <div
            id="dm-confirm-modal"
            class="ez-dm-modal hidden fixed inset-0 z-50"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dm-confirm-title"
            aria-hidden="true"
        >
            <div id="dm-confirm-backdrop" class="ez-dm-modal-backdrop absolute inset-0" aria-hidden="true"></div>
            <div class="ez-dm-modal-wrap pointer-events-none relative flex h-full w-full items-center justify-center p-4">
                <div class="ez-dm-modal-card pointer-events-auto w-full max-w-md rounded-2xl">
                    <div class="ez-dm-modal-head flex items-center justify-between gap-3">
                        <h3 class="ez-dm-modal-title" id="dm-confirm-title">Konfirmasi</h3>
                        <button
                            id="dm-confirm-close"
                            type="button"
                            class="ez-dm-modal-close inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                            aria-label="Tutup konfirmasi"
                        >
                            <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p id="dm-confirm-message" class="ez-dm-confirm-message"></p>
                    <div class="ez-dm-form-actions">
                        <button id="dm-confirm-cancel" type="button" class="ez-dm-btn ez-dm-btn--ghost">
                            <span>Batal</span>
                        </button>
                        <button id="dm-confirm-ok" type="button" class="ez-dm-btn ez-dm-btn--danger">
                            <span id="dm-confirm-ok-label">Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new DataManagementPage())->render();
