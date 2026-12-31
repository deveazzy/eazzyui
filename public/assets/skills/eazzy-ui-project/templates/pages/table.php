<?php
declare(strict_types=1);

/**
 * Starter halaman Tabel Data EazZy UI.
 * Acuan live: /advanced-table (pages/content/advanced-page/advanced-table.php).
 * Root: ez-advanced-table, prefix: ez-at-.
 * CSS halaman: build Tailwind lalu scope ke .ez-advanced-table.
 * Vendor opsional untuk ekspor: luxon, xlxs/xlsx.min.js, jspdf.umd.min.js, jspdf.plugin.autotable.min.js.
 */
final class TableStarterPage
{
    private const FEATURES = [
        ['icon' => 'table-2', 'tone' => 'blue', 'title' => 'Tabel Responsif:', 'text' => 'Tabel lebar dibungkus wrapper yang bisa digeser horizontal.'],
        ['icon' => 'search', 'tone' => 'indigo', 'title' => 'Pencarian:', 'text' => 'Kolom pencarian menyaring baris secara instan.'],
        ['icon' => 'download', 'tone' => 'emerald', 'title' => 'Ekspor:', 'text' => 'Tombol ekspor CSV/XLSX/PDF dapat dihubungkan ke vendor.'],
    ];

    private const ROWS = [
        ['id' => 'EMP-001', 'nama' => 'Dewi Lestari', 'divisi' => 'Produk', 'status' => 'Aktif'],
        ['id' => 'EMP-002', 'nama' => 'Bambang Susilo', 'divisi' => 'Teknis', 'status' => 'Aktif'],
        ['id' => 'EMP-003', 'nama' => 'Citra Kirana', 'divisi' => 'Akun', 'status' => 'Cuti'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-advanced-table flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-at-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php $this->renderFeatures(); ?>
                    <?php $this->renderTablePanel(); ?>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-at-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-at-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-at-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-at-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tabel Data</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI &bull; Tabel Data
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-at-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="table-2" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-at-gradient-text">Tabel Data</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Kelola data perusahaan dengan tabel yang rapi dan mudah diekspor.
                                </p>
                            </div>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Baris</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white" translate="no"><?= count(self::ROWS) ?></dd>
                        </div>
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Kolom</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white" translate="no">4</dd>
                        </div>
                        <div class="ez-at-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Ekspor</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">CSV</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeatures(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-at-section-head">
                <h2 id="heading-fitur" class="ez-at-section-title">Fitur Tabel</h2>
                <span class="ez-at-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-at-section-desc mt-3">Kemampuan dasar tabel yang bisa dikembangkan sesuai kebutuhan.</p>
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

    private function renderTablePanel(): void
    {
        ?>
        <section id="tabel" aria-labelledby="heading-tabel" class="scroll-mt-28">
            <div class="ez-at-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-at-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-at-section-head">
                        <h2 id="heading-tabel" class="ez-at-section-title">Data Karyawan</h2>
                        <span class="ez-at-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-at-section-desc mt-3">Cari data lalu gunakan tombol ekspor untuk mengunduh CSV.</p>
                </div>

                <div class="ez-at-panel-body p-5 sm:p-6">
                    <div class="ez-at-toolbar flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <label class="ez-at-search relative w-full lg:max-w-xs">
                            <span class="sr-only">Cari data</span>
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input id="table-search" type="search" placeholder="Cari karyawan..." class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        </label>

                        <div class="ez-at-exports flex flex-wrap gap-2" role="group" aria-label="Aksi ekspor data">
                            <button id="table-export-csv" type="button" class="ez-at-export-btn ez-at-export-btn--blue inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Ekspor CSV</span>
                            </button>
                        </div>
                    </div>

                    <div class="ez-at-table-wrap mt-4 overflow-x-auto">
                        <table id="table-data" class="ez-at-table w-full min-w-[40rem] border-collapse text-left text-sm">
                            <caption class="sr-only">Daftar karyawan contoh</caption>
                            <thead>
                                <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                                    <th scope="col" class="px-4 py-3 font-semibold">ID</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Nama</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Divisi</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (self::ROWS as $row): ?>
                                    <tr class="border-b border-slate-100 text-slate-700">
                                        <td class="px-4 py-3 font-medium" translate="no"><?= self::e($row['id']) ?></td>
                                        <td class="px-4 py-3"><?= self::e($row['nama']) ?></td>
                                        <td class="px-4 py-3"><?= self::e($row['divisi']) ?></td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700"><?= self::e($row['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <nav class="ez-at-pagination mt-4 flex items-center justify-between text-xs text-slate-500" aria-label="Paginasi tabel">
                        <span>Menampilkan <span translate="no"><?= count(self::ROWS) ?></span> data</span>
                        <div class="flex gap-2">
                            <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 disabled:opacity-50" disabled aria-label="Halaman sebelumnya">Sebelumnya</button>
                            <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 disabled:opacity-50" disabled aria-label="Halaman berikutnya">Berikutnya</button>
                        </div>
                    </nav>
                </div>
            </div>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TableStarterPage())->render();
