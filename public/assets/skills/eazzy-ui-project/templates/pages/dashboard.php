<?php
declare(strict_types=1);

/**
 * Starter halaman Dashboard EazZy UI.
 * Acuan live: /dashboard (pages/content/basic-page/dashboard.php).
 * Ganti ez-dashboard -> ez-<halaman> dan ez-db- -> ez-<prefix> sebelum dipakai.
 * CSS halaman: build dari templates/input.css + templates/custom.css lalu scope ke .ez-dashboard.
 */
final class DashboardStarterPage
{
    private const FEATURES = [
        ['icon' => 'layout-dashboard', 'tone' => 'blue', 'title' => 'Widget Interaktif:', 'text' => 'Kartu ringkasan pendapatan, pengguna baru, dan skor performa situs.'],
        ['icon' => 'share-2', 'tone' => 'indigo', 'title' => 'Media Sosial:', 'text' => 'Statistik pengikut dan suka dalam satu kartu.'],
        ['icon' => 'music', 'tone' => 'emerald', 'title' => 'Pemutar Musik:', 'text' => 'Kontrol putar dan jeda beserta bilah progres.'],
        ['icon' => 'play-circle', 'tone' => 'sky', 'title' => 'Video & Gambar:', 'text' => 'Sematan video dan kartu gambar unggulan.'],
        ['icon' => 'mail', 'tone' => 'amber', 'title' => 'Formulir & Tim Support:', 'text' => 'Formulir pesan cepat dan daftar tim dukungan.'],
        ['icon' => 'moon', 'tone' => 'rose', 'title' => 'Tema Gelap/Terang:', 'text' => 'Seluruh widget menyesuaikan tema yang dipilih.'],
    ];

    private const STATS = [
        ['label' => 'Pendapatan', 'value' => 'Rp 1.2 M', 'icon' => 'dollar-sign', 'tone' => 'blue', 'trend' => '+12%', 'note' => 'Total bulan ini'],
        ['label' => 'User Baru', 'value' => '3,452', 'icon' => 'users', 'tone' => 'green', 'trend' => '+8%', 'note' => '30 hari terakhir'],
        ['label' => 'Skor Situs', 'value' => '92', 'icon' => 'gauge', 'tone' => 'indigo', 'trend' => '+3%', 'note' => 'Performa rata-rata'],
    ];

    private const ACTIONS = [
        ['href' => '#', 'icon' => 'plus-circle', 'label' => 'Tambah Post', 'tone' => 'blue'],
        ['href' => '#', 'icon' => 'bar-chart-2', 'label' => 'Lihat Laporan', 'tone' => 'green'],
        ['href' => '#', 'icon' => 'settings', 'label' => 'Pengaturan', 'tone' => 'slate'],
        ['href' => '#', 'icon' => 'users', 'label' => 'Manajemen User', 'tone' => 'slate'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-dashboard flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-db-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeatures();
                    $this->renderStatsPanel();
                    $this->renderActionsPanel();
                    ?>
                    <p class="ez-db-footnote flex items-start justify-center gap-2 text-center text-xs leading-relaxed">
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
        <header class="ez-db-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-db-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-db-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-db-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-db-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Dasbor Widget</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Dashboard &bull; Dasbor Interaktif
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-db-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="layout-grid" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-db-gradient-text">Dasbor Widget</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Selamat datang kembali! Berikut adalah ringkasan aktivitas Anda.
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Pantau performa situs, media sosial, musik, dan tim dukungan dalam satu ruang kerja yang rapi.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-dashboard" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Widget Responsif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="moon-star" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Mode Gelap
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="zap" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Ringan
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#ringkasan" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Ringkasan
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Fitur
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Widget</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">12</dd>
                        </div>
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Tema</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">Light / Dark</dd>
                        </div>
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Status</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">Online</dd>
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
            <div class="ez-db-section-head">
                <h2 id="heading-fitur" class="ez-db-section-title">Fitur Dasbor</h2>
                <span class="ez-db-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-db-section-desc mt-3">
                Widget yang menampilkan data statis untuk demonstrasi antarmuka dasbor.
            </p>

            <ul class="ez-db-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-db-feature">
                        <span class="ez-db-feature-icon ez-db-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-db-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-db-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderStatsPanel(): void
    {
        ?>
        <section id="ringkasan" aria-labelledby="heading-ringkasan" class="scroll-mt-28">
            <div class="ez-db-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-db-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-db-section-head">
                        <h2 id="heading-ringkasan" class="ez-db-section-title">Ringkasan Utama</h2>
                        <span class="ez-db-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-db-section-desc mt-3">
                        Ringkasan pendapatan, pengguna baru, dan skor performa situs dalam kartu statistik.
                    </p>
                </div>
                <div class="ez-db-panel-body p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
                        <?php foreach (self::STATS as $stat): ?>
                            <article class="widget-card ez-db-card animated-on-scroll animated-fade-in-up delay-100 lg:col-span-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="ez-db-card-label"><?= self::e($stat['label']) ?></h3>
                                        <p class="ez-db-card-value mt-2"><?= self::e($stat['value']) ?></p>
                                    </div>
                                    <span class="ez-db-icon-badge ez-db-icon-badge--<?= self::e($stat['tone']) ?>">
                                        <i data-lucide="<?= self::e($stat['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div class="ez-db-card-foot mt-5 flex items-center gap-2 text-xs">
                                    <span class="ez-db-trend ez-db-trend--up inline-flex items-center gap-1">
                                        <i data-lucide="trending-up" class="h-3.5 w-3.5" aria-hidden="true"></i> <?= self::e($stat['trend']) ?>
                                    </span>
                                    <span class="ez-db-muted"><?= self::e($stat['note']) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderActionsPanel(): void
    {
        ?>
        <section id="aksi" aria-labelledby="heading-aksi" class="scroll-mt-28">
            <div class="ez-db-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-db-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-db-section-head">
                        <h2 id="heading-aksi" class="ez-db-section-title">Aksi Cepat</h2>
                        <span class="ez-db-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-db-section-desc mt-3">Tautan cepat untuk tugas yang sering dipakai.</p>
                </div>
                <div class="ez-db-panel-body p-5 sm:p-6">
                    <div class="ez-db-quick-grid grid grid-cols-2 gap-3 lg:grid-cols-4">
                        <?php foreach (self::ACTIONS as $action): ?>
                            <a href="<?= self::e($action['href']) ?>" class="ez-db-quick-link ez-db-quick-link--<?= self::e($action['tone']) ?> flex items-center gap-3 rounded-xl p-4">
                                <span class="ez-db-quick-icon ez-db-quick-icon--<?= self::e($action['tone']) ?>">
                                    <i data-lucide="<?= self::e($action['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="ez-db-quick-label min-w-0 text-xs font-semibold"><?= self::e($action['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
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

(new DashboardStarterPage())->render();
