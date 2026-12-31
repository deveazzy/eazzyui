<?php
declare(strict_types=1);

/**
 * Template halaman EazZy UI.
 * Ganti `ez-starter` -> `ez-<halaman>` dan `ez-st` -> `ez-<prefix>` sebelum dipakai.
 */
final class StarterPage
{
    private const FEATURES = [
        ['icon' => 'layout-dashboard', 'tone' => 'blue', 'title' => 'Fitur Utama', 'text' => 'Ringkasan singkat fitur pertama.'],
        ['icon' => 'smartphone', 'tone' => 'indigo', 'title' => 'Responsif', 'text' => 'Tampil rapi di ponsel, tablet, dan desktop.'],
        ['icon' => 'moon-star', 'tone' => 'sky', 'title' => 'Mode Gelap', 'text' => 'Menyesuaikan preferensi tema pengguna.'],
        ['icon' => 'accessibility', 'tone' => 'emerald', 'title' => 'Aksesibel', 'text' => 'Markup semantik dan atribut ARIA yang tepat.'],
        ['icon' => 'zap', 'tone' => 'amber', 'title' => 'Cepat', 'text' => 'Aset lokal dan pemuatan yang efisien.'],
        ['icon' => 'shield-check', 'tone' => 'rose', 'title' => 'Konsisten', 'text' => 'Bahasa visual seragam dengan EazZy UI.'],
    ];

    private const STATS = [
        ['label' => 'Komponen', 'value' => '40+'],
        ['label' => 'Lisensi', 'value' => 'MIT'],
        ['label' => 'Tema', 'value' => 'Light / Dark'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-starter flex-1 bg-slate-50">
            <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php $this->renderFeatures(); ?>
                    <?php $this->renderPanel(); ?>
                    <p class="ez-st-footnote flex items-start justify-center gap-2 border-t border-slate-200 pt-5 text-center text-xs leading-relaxed text-slate-500">
                        <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        <span>Semua data pada halaman ini adalah contoh statis untuk demonstrasi antarmuka.</span>
                    </p>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-st-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-st-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-st-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-st-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Halaman</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI &bull; Halaman Contoh
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-st-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="layout-grid" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-st-gradient-text">Judul Halaman</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Deskripsi singkat halaman yang menjelaskan tujuan dan isi utama.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-dashboard" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Konsisten
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="monitor-smartphone" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Responsif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="moon-star" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Mode Gelap
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Fitur
                            </a>
                            <a href="#konten" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Dokumentasi
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <?php foreach (self::STATS as $stat): ?>
                            <div class="ez-st-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                                <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400"><?= self::e($stat['label']) ?></dt>
                                <dd class="mt-1.5 text-xl font-extrabold text-white"><?= self::e($stat['value']) ?></dd>
                            </div>
                        <?php endforeach; ?>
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
            <div class="ez-st-section-head">
                <h2 id="heading-fitur" class="ez-st-section-title">Fitur</h2>
                <span class="ez-st-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-st-section-desc mt-3">Fitur utama yang ditawarkan halaman atau produk ini.</p>

            <ul class="ez-st-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-st-feature">
                        <span class="ez-st-feature-icon ez-st-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-st-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-st-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderPanel(): void
    {
        ?>
        <section id="konten" aria-labelledby="heading-konten" class="scroll-mt-28">
            <div class="ez-st-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-st-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-st-section-head">
                        <h2 id="heading-konten" class="ez-st-section-title">Konten Utama</h2>
                        <span class="ez-st-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-st-section-desc mt-3">Ganti bagian ini dengan konten nyata halaman.</p>
                </div>
                <div class="ez-st-panel-body p-5 sm:p-6">
                    <form class="space-y-4" novalidate>
                        <div>
                            <label for="starter-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                            <input id="starter-email" name="email" type="email" autocomplete="email" placeholder="nama@contoh.com"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">
                            <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Kirim
                        </button>
                        <p role="status" aria-live="polite" class="text-xs text-slate-500"></p>
                    </form>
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

(new StarterPage())->render();
