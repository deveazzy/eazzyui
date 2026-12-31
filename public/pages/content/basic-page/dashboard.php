<?php
final class DashboardPage
{
    private const FEATURES = [
        [
            'icon' => 'layout-dashboard',
            'tone' => 'blue',
            'title' => 'Widget Interaktif:',
            'text' => 'Kartu ringkasan pendapatan, pengguna baru, dan skor performa situs yang responsif.',
        ],
        [
            'icon' => 'share-2',
            'tone' => 'indigo',
            'title' => 'Media Sosial:',
            'text' => 'Statistik pengikut Twitter, Instagram, dan suka Facebook dalam satu kartu.',
        ],
        [
            'icon' => 'music',
            'tone' => 'emerald',
            'title' => 'Pemutar Musik:',
            'text' => 'Kontrol putar dan jeda pemutar musik beserta bilah progres.',
        ],
        [
            'icon' => 'play-circle',
            'tone' => 'sky',
            'title' => 'Video & Gambar:',
            'text' => 'Sematan video YouTube dan kartu gambar unggulan dengan takarir.',
        ],
        [
            'icon' => 'mail',
            'tone' => 'amber',
            'title' => 'Formulir & Tim Support:',
            'text' => 'Formulir pesan cepat dan daftar tim dukungan dengan status online.',
        ],
        [
            'icon' => 'moon',
            'tone' => 'rose',
            'title' => 'Tema Gelap/Terang:',
            'text' => 'Seluruh widget menyesuaikan tema yang dipilih di header.',
        ],
    ];

    private const SOCIAL_STATS = [
        ['icon' => 'twitter', 'icon_class' => 'ez-db-social-icon--twitter', 'value' => '12.8k', 'label' => 'Pengikut'],
        ['icon' => 'instagram', 'icon_class' => 'ez-db-social-icon--instagram', 'value' => '25.3k', 'label' => 'Pengikut'],
        ['icon' => 'facebook', 'icon_class' => 'ez-db-social-icon--facebook', 'value' => '8.1k', 'label' => 'Suka'],
    ];

    private const QUICK_ACTIONS = [
        ['href' => '#', 'icon' => 'plus-circle', 'label' => 'Tambah Post', 'tone' => 'blue'],
        ['href' => '#', 'icon' => 'bar-chart-2', 'label' => 'Lihat Laporan', 'tone' => 'green'],
        ['href' => '#', 'icon' => 'settings', 'label' => 'Pengaturan', 'tone' => 'slate'],
        ['href' => '#', 'icon' => 'users', 'label' => 'Manajemen User', 'tone' => 'slate'],
    ];

    private const SUPPORT_TEAM = [
        ['name' => 'Dewi Lestari', 'role' => 'Spesialis Produk', 'online' => true, 'alt' => 'Support 1', 'avatar' => '22c55e'],
        ['name' => 'Bambang Susilo', 'role' => 'Dukungan Teknis', 'online' => true, 'alt' => 'Support 2', 'avatar' => '22c55e'],
        ['name' => 'Citra Kirana', 'role' => 'Manajer Akun', 'online' => false, 'alt' => 'Support 3', 'avatar' => '9ca3af'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-dashboard flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-db-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderOverviewSection();
                    $this->renderProfileMediaSection();
                    $this->renderContentActionsSection();
                    $this->renderInteractionSection();
                    ?>
                    <p class="ez-db-footnote flex items-start justify-center gap-2 text-center text-xs leading-relaxed">
                        <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        <span>Semua data di dasbor ini adalah contoh statis untuk keperluan demonstrasi antarmuka.</span>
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
                                <i data-lucide="layout-dashboard" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Widget Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="monitor-smartphone" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Responsif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="moon-star" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Mode Gelap
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#ringkasan" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Ringkasan
                            </a>
                            <a href="#interaksi" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Kirim Pesan
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Pendapatan</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">Rp 1.2 M</dd>
                        </div>
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">User Baru</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">3,452</dd>
                        </div>
                        <div class="ez-db-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Skor Performa</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">92/100</dd>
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
            <div class="ez-db-section-head">
                <h2 id="heading-fitur" class="ez-db-section-title">Fitur Dasbor</h2>
                <span class="ez-db-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-db-section-desc mt-3">
                Jelajahi widget interaktif yang didemonstrasikan pada halaman dasbor.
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

    private function renderOverviewSection(): void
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
                        <article class="widget-card ez-db-card animated-on-scroll animated-fade-in-up delay-100 lg:col-span-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="ez-db-card-label">Pendapatan</h3>
                                    <p class="ez-db-card-value mt-2">Rp 1.2 M</p>
                                </div>
                                <span class="ez-db-icon-badge ez-db-icon-badge--blue">
                                    <i data-lucide="dollar-sign" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="ez-db-card-foot mt-5 flex items-center gap-2 text-xs">
                                <span class="ez-db-trend ez-db-trend--up inline-flex items-center gap-1">
                                    <i data-lucide="trending-up" class="h-3.5 w-3.5" aria-hidden="true"></i> +12%
                                </span>
                                <span class="ez-db-muted">Total bulan ini</span>
                            </div>
                        </article>

                        <article class="widget-card ez-db-card animated-on-scroll animated-fade-in-up delay-100 lg:col-span-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="ez-db-card-label">User Baru</h3>
                                    <p class="ez-db-card-value mt-2">3,452</p>
                                </div>
                                <span class="ez-db-icon-badge ez-db-icon-badge--green">
                                    <i data-lucide="users" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="ez-db-card-foot mt-5 flex items-center gap-2 text-xs">
                                <span class="ez-db-trend ez-db-trend--up inline-flex items-center gap-1">
                                    <i data-lucide="trending-up" class="h-3.5 w-3.5" aria-hidden="true"></i> +8%
                                </span>
                                <span class="ez-db-muted">30 hari terakhir</span>
                            </div>
                        </article>

                        <article class="widget-card ez-db-card ez-db-performance animated-on-scroll animated-fade-in-up delay-200 performance-widget lg:col-span-6" data-score="92">
                            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <span class="ez-db-icon-badge ez-db-icon-badge--indigo mb-4">
                                        <i data-lucide="gauge" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <h3 class="ez-db-card-title">Performa Situs Web</h3>
                                    <dl class="mt-3 space-y-1.5 text-sm">
                                        <div class="flex flex-wrap items-center gap-x-2">
                                            <dt class="ez-db-muted">Rata-rata waktu muat:</dt>
                                            <dd class="ez-db-strong">1.2s</dd>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-x-2">
                                            <dt class="ez-db-muted">Uptime:</dt>
                                            <dd class="ez-db-strong ez-db-strong--green">99.98%</dd>
                                        </div>
                                    </dl>
                                </div>
                                <div id="dashboard-performance-meter" class="ez-db-performance-meter mx-auto flex h-28 w-28 shrink-0 items-center justify-center sm:mx-0" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Skor performa situs web" translate="no">
                                    <svg class="performance-ring h-full w-full" viewBox="0 0 36 36" aria-hidden="true">
                                        <circle class="ez-db-ring-track" cx="18" cy="18" r="15.915" fill="none" stroke-width="3"></circle>
                                        <circle class="performance-progress-bar ez-db-ring-bar" cx="18" cy="18" r="15.915" fill="none" stroke-width="3" stroke-dasharray="100, 100" stroke-dashoffset="100"></circle>
                                    </svg>
                                    <span class="performance-text ez-db-performance-text">0%</span>
                                </div>
                            </div>
                        </article>
                    </div>

                </div>
            </div>
        </section>
        <?php
    }

    private function renderProfileMediaSection(): void
    {
        ?>
        <section id="profil-media" aria-labelledby="heading-profil-media" class="scroll-mt-28">
            <div class="ez-db-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-db-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-db-section-head">
                        <h2 id="heading-profil-media" class="ez-db-section-title">Profil &amp; Media</h2>
                        <span class="ez-db-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-db-section-desc mt-3">
                        Kartu profil, statistik media sosial, dan pemutar musik dalam satu tampilan.
                    </p>
                </div>

                <div class="ez-db-panel-body p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
                        <article class="widget-card ez-db-card ez-db-profile animated-on-scroll animated-zoom-in delay-300 lg:col-span-4">
                            <div class="flex flex-col items-center text-center">
                                <span class="ez-db-avatar-ring">
                                    <img class="ez-db-avatar h-24 w-24 rounded-full object-cover" src="https://placehold.co/150x150/1f2937/ffffff?text=User+Avatar" alt="User avatar" width="150" height="150">
                                </span>
                                <h3 class="ez-db-card-title mt-4">EazZy</h3>
                                <p class="ez-db-muted mt-1 text-sm">Administrator</p>
                            </div>
                            <div class="ez-db-profile-actions mt-5 grid grid-cols-3 gap-2 border-t pt-4">
                                <button type="button" class="ez-db-icon-btn ez-db-icon-btn--blue" aria-label="Pengaturan akun" title="Pengaturan akun">
                                    <i data-lucide="user-cog" class="h-5 w-5" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="ez-db-icon-btn ez-db-icon-btn--indigo" aria-label="Kirim email ke EazZy" title="Kirim email ke EazZy">
                                    <i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="ez-db-icon-btn ez-db-icon-btn--red" aria-label="Keluar dari akun" title="Keluar dari akun">
                                    <i data-lucide="log-out" class="h-5 w-5" aria-hidden="true"></i>
                                </button>
                            </div>
                        </article>

                        <article class="widget-card ez-db-card animated-on-scroll animated-zoom-in delay-400 lg:col-span-4">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="ez-db-card-title">Media Sosial</h3>
                                <span class="ez-db-icon-badge ez-db-icon-badge--sky">
                                    <i data-lucide="share-2" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                            </div>
                            <ul class="mt-5 space-y-3">
                                <?php foreach (self::SOCIAL_STATS as $item): ?>
                                    <li class="ez-db-social-row flex items-center justify-between gap-3 rounded-xl px-3 py-2.5">
                                        <span class="flex min-w-0 items-center gap-3">
                                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5 shrink-0 <?= self::e($item['icon_class']) ?>" aria-hidden="true"></i>
                                            <span class="ez-db-strong"><?= self::e($item['value']) ?></span>
                                        </span>
                                        <span class="ez-db-muted text-sm"><?= self::e($item['label']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </article>

                        <article class="widget-card ez-db-card music-player ez-db-music animated-on-scroll animated-zoom-in delay-500 lg:col-span-4">
                            <div class="flex items-center gap-4">
                                <img class="h-16 w-16 shrink-0 rounded-xl object-cover" src="https://placehold.co/80x80/1f2937/ffffff?text=Song" alt="Album Art" width="80" height="80">
                                <div class="min-w-0 flex-1">
                                    <h4 class="ez-db-music-title truncate">Melodi Senja</h4>
                                    <p class="ez-db-music-artist truncate text-sm">Instrumen Relaksasi</p>
                                    <div class="music-progress-bar-bg mt-3 h-1.5 w-full overflow-hidden rounded-full">
                                        <div class="music-progress-bar-fg h-full rounded-full"></div>
                                    </div>
                                </div>
                                <button id="dashboard-music-toggle" type="button" class="play-pause-btn ez-db-music-btn shrink-0" aria-label="Putar musik" aria-pressed="false" translate="no">
                                    <i data-lucide="play-circle" class="h-10 w-10" aria-hidden="true"></i>
                                </button>
                            </div>
                        </article>
                    </div>

                </div>
            </div>
        </section>
        <?php
    }

    private function renderContentActionsSection(): void
    {
        ?>
        <section id="konten" aria-labelledby="heading-konten" class="scroll-mt-28">
            <div class="ez-db-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-db-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-db-section-head">
                        <h2 id="heading-konten" class="ez-db-section-title">Konten &amp; Aksi</h2>
                        <span class="ez-db-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-db-section-desc mt-3">
                        Video sorotan, gambar unggulan, dan tautan aksi cepat untuk navigasi.
                    </p>
                </div>

                <div class="ez-db-panel-body p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12">
                        <article class="widget-card ez-db-card ez-db-video-card animated-on-scroll animated-slide-in-left delay-300 lg:col-span-7">
                            <div class="mb-4 flex items-center gap-2">
                                <span class="ez-db-icon-badge ez-db-icon-badge--red">
                                    <i data-lucide="play-circle" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <h3 class="ez-db-card-title">Video Sorotan</h3>
                            </div>
                            <div class="ez-db-video-frame relative w-full overflow-hidden rounded-xl">
                                <iframe class="absolute left-0 top-0 h-full w-full" src="https://www.youtube.com/embed/a8-yGm49kqk?si=WAogVvmGVM40ZC6C" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </article>

                        <figure class="widget-card ez-db-card ez-db-featured animated-on-scroll animated-slide-in-right delay-400 lg:col-span-5">
                            <img src="https://placehold.co/600x400/7c3aed/ffffff?text=Featured+Image" class="ez-db-featured-img w-full object-cover" alt="Featured Image" width="600" height="400">
                            <figcaption class="ez-db-featured-caption absolute bottom-0 left-0 w-full p-4">
                                <h3 class="ez-db-featured-title font-bold text-white">Pemandangan Alam</h3>
                                <p class="ez-db-featured-date text-xs text-gray-200">Diambil pada 4 Juli 2025</p>
                            </figcaption>
                        </figure>

                        <article class="widget-card ez-db-card animated-on-scroll animated-fade-in-up delay-500 lg:col-span-12">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="ez-db-card-title">Aksi Cepat</h3>
                                <span class="ez-db-icon-badge ez-db-icon-badge--slate">
                                    <i data-lucide="zap" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="ez-db-quick-grid mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
                                <?php foreach (self::QUICK_ACTIONS as $action): ?>
                                    <a href="<?= self::e($action['href']) ?>" class="ez-db-quick-link ez-db-quick-link--<?= self::e($action['tone']) ?> flex items-center gap-3 rounded-xl p-4">
                                        <span class="ez-db-quick-icon ez-db-quick-icon--<?= self::e($action['tone']) ?>">
                                            <i data-lucide="<?= self::e($action['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <span class="ez-db-quick-label min-w-0 text-xs font-semibold"><?= self::e($action['label']) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    </div>

                </div>
            </div>
        </section>
        <?php
    }

    private function renderInteractionSection(): void
    {
        ?>
        <section id="interaksi" aria-labelledby="heading-interaksi" class="scroll-mt-28">
            <div class="ez-db-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-db-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-db-section-head">
                        <h2 id="heading-interaksi" class="ez-db-section-title">Interaksi &amp; Dukungan</h2>
                        <span class="ez-db-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-db-section-desc mt-3">
                        Formulir kirim pesan cepat dan daftar tim dukungan yang sedang online.
                    </p>
                </div>

                <div class="ez-db-panel-body p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                        <article class="widget-card ez-db-card form-widget ez-db-form-card animated-on-scroll animated-fade-in-up delay-600 lg:col-span-6">
                            <div class="flex items-center gap-2">
                                <span class="ez-db-icon-badge ez-db-icon-badge--blue">
                                    <i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <h3 class="ez-db-card-title">Kirim Pesan Cepat</h3>
                            </div>
                            <form id="dashboard-quick-message-form" class="ez-db-form mt-5 space-y-3" novalidate>
                                <label for="dashboard-email" class="sr-only">Email tujuan</label>
                                <input id="dashboard-email" name="email" type="email" autocomplete="email" placeholder="Email tujuan" class="ez-db-input w-full rounded-xl px-3.5 py-2.5 text-sm">
                                <label for="dashboard-message" class="sr-only">Tulis pesan Anda di sini...</label>
                                <textarea id="dashboard-message" name="message" rows="4" placeholder="Tulis pesan Anda di sini..." class="ez-db-input w-full resize-y rounded-xl px-3.5 py-2.5 text-sm"></textarea>
                                <button id="dashboard-send-btn" type="submit" class="ez-db-submit flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold">
                                    <span class="btn-text" translate="no">Kirim Email</span>
                                    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                                </button>
                                <p id="dashboard-form-status" class="ez-db-form-status text-xs" role="status" aria-live="polite" translate="no"></p>
                            </form>
                        </article>

                        <article class="widget-card ez-db-card animated-on-scroll animated-fade-in-up delay-700 lg:col-span-6">
                            <div class="flex items-center gap-2">
                                <span class="ez-db-icon-badge ez-db-icon-badge--green">
                                    <i data-lucide="headphones" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <h3 class="ez-db-card-title">Tim Support Online</h3>
                            </div>
                            <ul class="mt-5 space-y-3">
                                <?php foreach (self::SUPPORT_TEAM as $member): ?>
                                    <li class="ez-db-support-row flex items-center gap-3 rounded-xl p-3">
                                        <div class="relative shrink-0">
                                            <img class="h-10 w-10 rounded-full object-cover" src="https://placehold.co/80x80/<?= self::e($member['avatar']) ?>/ffffff?text=User" alt="<?= self::e($member['alt']) ?>" width="80" height="80">
                                            <span class="ez-db-status-dot absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full ring-2 <?= $member['online'] ? 'ez-db-status-dot--online' : 'ez-db-status-dot--offline' ?>"></span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="ez-db-strong truncate"><?= self::e($member['name']) ?></p>
                                            <p class="ez-db-muted truncate text-sm"><?= self::e($member['role']) ?></p>
                                        </div>
                                        <?php if ($member['online']): ?>
                                            <button type="button" class="ez-db-chat-btn shrink-0 text-sm font-semibold">Chat</button>
                                        <?php else: ?>
                                            <button type="button" class="ez-db-chat-btn ez-db-chat-btn--offline shrink-0 cursor-not-allowed text-sm font-semibold" disabled>Offline</button>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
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

(new DashboardPage())->render();
