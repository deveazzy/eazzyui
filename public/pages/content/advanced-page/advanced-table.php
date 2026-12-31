<?php
final class AdvancedTablePage
{
    private const FEATURES = [
        [
            'icon' => 'snowflake',
            'tone' => 'sky',
            'title' => 'Frozen Columns:',
            'text' => 'Beberapa kolom akan tetap terlihat saat tabel digulir secara horizontal.',
        ],
        [
            'icon' => 'list-tree',
            'tone' => 'blue',
            'title' => 'Nested Data Trees (Hierarki 3 Level):',
            'text' => 'Data ditampilkan dalam struktur pohon yang dapat diperluas/dilipat.',
        ],
        [
            'icon' => 'braces',
            'tone' => 'indigo',
            'title' => 'Custom Formatters:',
            'text' => 'Contoh pemformatan sel kustom.',
        ],
        [
            'icon' => 'more-vertical',
            'tone' => 'amber',
            'title' => 'Aksi Baris:',
            'text' => 'Menu popups CRUD pada setiap baris.',
        ],
        [
            'icon' => 'download',
            'tone' => 'emerald',
            'title' => 'Ekspor Data:',
            'text' => 'Opsi untuk mengekspor data ke CSV, XLSX dan PDF.',
        ],
        [
            'icon' => 'layout-list',
            'tone' => 'rose',
            'title' => 'Paginasi Lokal:',
            'text' => 'Menampilkan data dalam halaman-halaman.',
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
        <main class="ez-advanced-table flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-at-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderTableSection();
                    ?>
                </div>
            </div>

            <?php $this->renderPopup(); ?>
        </main>
        <script src="/assets/vendor/xlxs/xlsx.min.js" defer></script>
        <script src="/assets/vendor/luxon/luxon.min.js" defer></script>
        <script src="/assets/vendor/jspdf/jspdf.umd.min.js"></script>
        <script src="/assets/vendor/jspdf/jspdf.plugin.autotable.min.js"></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-at-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-at-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-at-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-at-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-at-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tabel Nested</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Components &bull; Tabel Bertingkat
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-at-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="table-2" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-at-gradient-text">Nested Data Trees (Hierarki 3 Level)</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Implementasi Tabel dengan Aksi Popup
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Kelola data perusahaan, cabang, dan produk dalam struktur pohon tiga level dengan aksi baris popup serta ekspor CSV, XLSX, dan PDF.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="snowflake" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Frozen Columns
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-tree" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Data Bertingkat 3 Level
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="download" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Ekspor CSV/XLSX/PDF
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#tabel" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Tabel
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Fitur Halaman
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Data Perusahaan</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">20</dd>
                        </div>
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Level Hierarki</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">3</dd>
                        </div>
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Fitur Halaman</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">6</dd>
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
            <div class="ez-at-section-head">
                <h2 id="heading-fitur" class="ez-at-section-title">Fitur yang Didemonstrasikan</h2>
                <span class="ez-at-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-at-section-desc mt-3">
                Tabel bertingkat dengan kolom beku, aksi baris popup, dan ekspor data dalam satu tampilan.
            </p>

            <ul class="ez-at-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-at-feature">
                        <span class="ez-at-feature-icon ez-at-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-at-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-at-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderTableSection(): void
    {
        ?>
        <section id="tabel" aria-labelledby="heading-tabel" class="scroll-mt-28">
            <div class="ez-at-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-at-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-at-section-head">
                        <h2 id="heading-tabel" class="ez-at-section-title">Tabel Data Perusahaan</h2>
                        <span class="ez-at-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-at-section-desc mt-3">
                        Klik kontrol pohon untuk membuka cabang dan produk, lalu gunakan tombol aksi di setiap baris untuk membuka menu popup.
                    </p>
                </div>

                <div class="ez-at-panel-body p-5 sm:p-6">
                    <div class="ez-at-toolbar flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <p class="ez-at-toolbar-label">
                            <span class="ez-at-toolbar-icon">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <span>Ekspor Data</span>
                        </p>

                        <div class="ez-at-exports" role="group" aria-label="Aksi ekspor data">
                            <?php foreach (self::EXPORTS as $export): ?>
                                <button
                                    id="<?= self::e($export['id']) ?>"
                                    type="button"
                                    class="ez-at-export-btn ez-at-export-btn--<?= self::e($export['tone']) ?>"
                                    title="<?= self::e($export['label']) ?>"
                                    aria-label="<?= self::e($export['label']) ?>"
                                >
                                    <i data-lucide="<?= self::e($export['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                                    <span><?= self::e($export['label']) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="ez-at-table-wrap mt-4">
                        <div
                            id="my-example-table"
                            class="ez-at-table"
                            aria-label="Tabel Data Perusahaan"
                        ></div>
                        <div
                            id="my-example-table-pagination"
                            class="ez-at-pagination"
                            aria-label="Paginasi tabel"
                        ></div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderPopup(): void
    {
        ?>
        <div
            id="action-popup"
            class="ez-at-modal hidden fixed inset-0 z-50"
            role="dialog"
            aria-modal="true"
            aria-labelledby="popup-title"
            aria-hidden="true"
        >
            <div id="popup-backdrop" class="ez-at-modal-backdrop absolute inset-0" aria-hidden="true"></div>
            <div class="ez-at-modal-wrap pointer-events-none relative flex h-full w-full items-center justify-center p-4">
                <div id="popup-content" class="ez-at-modal-card pointer-events-auto w-full max-w-sm rounded-2xl">
                    <div class="ez-at-modal-head flex items-center justify-between gap-3">
                        <h3 class="ez-at-modal-title" id="popup-title">Aksi untuk Item</h3>
                        <button
                            id="close-popup-btn"
                            type="button"
                            class="ez-at-modal-close inline-flex h-9 w-9 items-center justify-center rounded-full"
                            aria-label="Tutup popup"
                        >
                            <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="ez-at-popup-actions space-y-2" id="popup-actions"></div>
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

(new AdvancedTablePage())->render();
