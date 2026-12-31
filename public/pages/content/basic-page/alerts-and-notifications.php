<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class AlertsNotificationsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#statis', 'icon' => 'bell', 'label' => 'Alert Statis'],
        ['href' => '#dasar', 'icon' => 'mouse-pointer-click', 'label' => 'Notifikasi Dasar'],
        ['href' => '#posisi', 'icon' => 'map-pin', 'label' => 'Posisi'],
        ['href' => '#animasi', 'icon' => 'timer', 'label' => 'Animasi'],
        ['href' => '#tombol', 'icon' => 'mouse-pointer-2', 'label' => 'Tombol Tutup'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema'],
        ['href' => '#konfigurasi', 'icon' => 'sliders-horizontal', 'label' => 'Konfigurasi'],
        ['href' => '#formulir', 'icon' => 'clipboard-check', 'label' => 'Formulir'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#keamanan', 'icon' => 'shield-check', 'label' => 'Keamanan'],
        ['href' => '#aksesibilitas', 'icon' => 'accessibility', 'label' => 'Aksesibilitas'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Praktik Terbaik'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'bell-ring',
            'title' => 'Notifikasi Non-Blokir',
            'text' => 'Tampilkan pesan penting tanpa menghentikan alur kerja pengguna atau memaksa mereka menutup dialog terlebih dahulu.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Empat Tipe Utama',
            'text' => 'Success, info, error, dan notice tersedia siap pakai dengan warna serta ikon yang konsisten.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Kontrol Penuh',
            'text' => 'Atur posisi stack, animasi, durasi, lebar, bayangan, ikon, hingga tombol tutup dan sticky sesuai kebutuhan.',
        ],
    ];

    private const STATIC_ALERTS = [
        [
            'key' => 'success',
            'icon' => 'check-circle-2',
            'title' => 'Success',
            'text' => 'Data Anda telah berhasil disimpan.',
            'close_label' => 'Tutup alert sukses',
        ],
        [
            'key' => 'info',
            'icon' => 'info',
            'title' => 'Information',
            'text' => 'Update baru akan tersedia pada tanggal 1 Agustus 2025.',
            'close_label' => 'Tutup alert informasi',
        ],
        [
            'key' => 'warning',
            'icon' => 'alert-triangle',
            'title' => 'Warning',
            'text' => 'Sesi Anda akan berakhir dalam 5 menit. Harap simpan pekerjaan Anda.',
            'close_label' => 'Tutup alert peringatan',
        ],
        [
            'key' => 'error',
            'icon' => 'alert-circle',
            'title' => 'Error',
            'text' => 'Gagal terhubung ke server. Silakan periksa koneksi internet Anda.',
            'close_label' => 'Tutup alert error',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'bell',
            'color' => 'text-rose-500',
            'title' => 'Non-Blokir & Tidak Mengganggu',
            'text' => 'Menyampaikan informasi penting tanpa mengganggu alur kerja pengguna atau memerlukan interaksi langsung.',
        ],
        [
            'icon' => 'palette',
            'color' => 'text-violet-500',
            'title' => 'Sangat Dapat Disesuaikan',
            'text' => 'Fleksibilitas tinggi dalam tampilan, posisi, animasi, dan perilaku notifikasi agar sesuai dengan desain aplikasi Anda.',
        ],
        [
            'icon' => 'zap',
            'color' => 'text-amber-500',
            'title' => 'Umpan Balik Instan',
            'text' => 'Memberikan konfirmasi atau peringatan segera setelah tindakan pengguna, meningkatkan responsivitas aplikasi.',
        ],
        [
            'icon' => 'smartphone',
            'color' => 'text-emerald-500',
            'title' => 'Responsif & Ramah Seluler',
            'text' => 'Dirancang untuk bekerja dengan baik di berbagai ukuran layar, termasuk perangkat seluler.',
        ],
    ];

    private const ACCESSIBILITY_ITEMS = [
        [
            'icon' => 'megaphone',
            'title' => 'Role & Live Region',
            'text' => 'PNotify menambahkan role alert dan aria-live assertive pada kontainer notifikasi sehingga pembaca layar dapat mengumumkannya.',
        ],
        [
            'icon' => 'keyboard',
            'title' => 'Dapat dijangkau keyboard',
            'text' => 'Tombol tutup dan sticky memiliki peran tombol serta dapat difokuskan, sehingga pengguna keyboard tetap dapat mengendalikannya.',
        ],
        [
            'icon' => 'eye',
            'title' => 'Jangan hanya bergantung pada warna',
            'text' => 'Setiap tipe memiliki ikon dan teks judul yang berbeda. Gunakan pesan yang jelas agar makna tetap tersampaikan tanpa warna.',
        ],
        [
            'icon' => 'timer',
            'title' => 'Beri waktu yang cukup',
            'text' => 'Gunakan durasi lebih lama atau tombol sticky untuk pesan penting, dan jangan menutup notifikasi terlalu cepat.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali saja',
            'text' => 'Impor PNotify dari folder vendor melalui modul JavaScript dan hindari memuat skrip yang sama berulang kali.',
        ],
        [
            'icon' => 'clock',
            'title' => 'Pilih durasi sesuai konteks',
            'text' => 'Notifikasi sukses singkat cukup 2 detik, sedangkan pesan penting sebaiknya lebih lama atau menggunakan mode sticky.',
        ],
        [
            'icon' => 'eraser',
            'title' => 'Bersihkan notifikasi lama',
            'text' => 'Panggil closeAll saat berpindah bahasa atau halaman agar notifikasi lama tidak menumpuk dan tetap relevan.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Utamakan teks aman',
            'text' => 'Gunakan opsi text untuk data pengguna dan aktifkan textTrusted hanya untuk HTML statis yang benar-benar tepercaya.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'PNotify — Situs Resmi',
            'url' => 'https://sciactive.com/pnotify/',
            'domain' => 'sciactive.com/pnotify',
            'description' => 'Halaman utama PNotify dengan ringkasan fitur, tautan cepat, dan contoh penggunaan.',
            'icon' => 'globe',
            'icon_bg' => 'bg-rose-600',
            'accent' => 'group-hover:text-rose-600',
        ],
        [
            'title' => 'PNotify — Dokumentasi',
            'url' => 'https://sciactive.github.io/pnotify/',
            'domain' => 'sciactive.github.io/pnotify',
            'description' => 'Dokumentasi resmi PNotify yang mencakup API, opsi konfigurasi, modul, dan contoh interaktif.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'PNotify — Panduan Memulai',
            'url' => 'https://sciactive.github.io/pnotify/#getting-started',
            'domain' => 'sciactive.github.io/pnotify',
            'description' => 'Panduan memulai cepat untuk memasang dan menampilkan notifikasi pertama Anda dengan PNotify.',
            'icon' => 'rocket',
            'icon_bg' => 'bg-amber-500',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'PNotify — Referensi Opsi',
            'url' => 'https://sciactive.github.io/pnotify/#options',
            'domain' => 'sciactive.github.io/pnotify',
            'description' => 'Daftar lengkap opsi notifikasi seperti tipe, durasi, lebar, animasi, ikon, dan posisi stack.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'PNotify — Modul & Addon',
            'url' => 'https://sciactive.github.io/pnotify/#modules',
            'domain' => 'sciactive.github.io/pnotify',
            'description' => 'Informasi modul tambahan PNotify seperti tombol tutup, sticky, konfirmasi, dan input.',
            'icon' => 'puzzle',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'PNotify — Repositori GitHub',
            'url' => 'https://github.com/sciactive/pnotify',
            'domain' => 'github.com/sciactive/pnotify',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi untuk proyek PNotify.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'PNotify — README',
            'url' => 'https://github.com/sciactive/pnotify/blob/master/README.md',
            'domain' => 'github.com/sciactive/pnotify',
            'description' => 'Ringkasan pemasangan, contoh dasar, dan tautan penting di repositori PNotify.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-rose-700',
            'accent' => 'group-hover:text-rose-700',
        ],
        [
            'title' => 'PNotify — Rilis Versi',
            'url' => 'https://github.com/sciactive/pnotify/releases',
            'domain' => 'github.com/sciactive/pnotify/releases',
            'description' => 'Daftar rilis versi, perbaikan bug, dan perubahan terbaru pustaka PNotify.',
            'icon' => 'tag',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'PNotify — Issues',
            'url' => 'https://github.com/sciactive/pnotify/issues',
            'domain' => 'github.com/sciactive/pnotify/issues',
            'description' => 'Laporkan bug, ajukan fitur, atau cari solusi dari masalah yang sudah dibahas komunitas.',
            'icon' => 'circle-alert',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'PNotify — Paket npm',
            'url' => 'https://www.npmjs.com/package/pnotify',
            'domain' => 'npmjs.com/package/pnotify',
            'description' => 'Informasi paket npm PNotify beserta versi terbaru dan tautan instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-alerts-and-notifications flex-1 bg-slate-50">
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
                            'root_class' => 'ez-alerts-and-notifications',
                            'css_file' => '/css/ui-alerts.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/alerts-and-notifications.js', 'module' => true],
                            ],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-alerts-code-wrap',
                            'code_class' => 'ez-alerts-code',
                            'copy_class' => 'ez-alerts-copy-btn',
                            'accent' => 'rose',
                        ]);
                        $this->renderStaticSection();
                        $this->renderBasicSection();
                        $this->renderPositionSection();
                        $this->renderAnimationSection();
                        $this->renderButtonsSection();
                        $this->renderThemeSection();
                        $this->renderConfigSection();
                        $this->renderFormSection();
                        $this->renderApiSection();
                        $this->renderSecuritySection();
                        $this->renderAccessibilitySection();
                        $this->renderBenefits();
                        $this->renderTips();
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
        <header class="ez-alerts-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-alerts-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-alerts-glow-rose pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-alerts-glow-amber pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">PNotify</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-rose-400/25 bg-rose-400/10 px-4 py-1.5 text-xs font-medium text-rose-200">
                            <span class="flex h-2 w-2 rounded-full bg-rose-400"></span>
                            EazZy UI Library &bull; PNotify
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-alerts-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-300 ring-1 ring-rose-400/30 sm:flex">
                                <i data-lucide="bell-ring" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-alerts-gradient-text">Alerts &amp; Notifications</span>
                                    <span class="text-slate-300">dengan</span>
                                    <a href="https://sciactive.com/pnotify/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-rose-200">PNotify</a>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Koleksi komponen pesan dan notifikasi untuk berbagai keperluan.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-rose-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> 10+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-orange-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-rose-400">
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
        <nav class="ez-alerts-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Alerts & Notifications">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-alerts-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-rose-100 bg-rose-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-rose-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-rose-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Klik tombol untuk memicu notifikasi,
                    lalu coba posisi, animasi, tombol, tema, dan playground konfigurasi yang tersedia.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu PNotify?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        PNotify adalah pustaka JavaScript ringan yang menyediakan notifikasi non-blokir yang dapat disesuaikan sepenuhnya untuk aplikasi web. Ini memungkinkan Anda menampilkan pesan yang menarik secara visual kepada pengguna tanpa mengganggu alur kerja mereka.
                    </p>
                    <p>
                        Dengan berbagai jenis notifikasi (sukses, info, peringatan, error, dan notice), PNotify sangat ideal untuk memberikan umpan balik instan setelah tindakan pengguna, seperti pengiriman formulir, pembaruan data, atau indikasi kesalahan.
                    </p>
                    <p>
                        Pelajari lebih lanjut tentang PNotify dan jelajahi dokumentasinya di situs resmi mereka:
                        <a href="http://sciactive.com/pnotify/" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">sciactive.com/pnotify</a>.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-600 text-white shadow-md shadow-rose-600/20">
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

    private function renderStaticSection(): void
    {
        ?>
        <section id="statis" class="scroll-mt-28" aria-labelledby="heading-statis">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-statis', 'Static Alerts', 'Panduan Dasar', 'https://sciactive.github.io/pnotify/'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Alert ini dibuat murni dengan Tailwind CSS dan Lucide. Cocok untuk pesan yang perlu tetap terlihat di dalam konten halaman, seperti di atas formulir atau dalam sebuah panel.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <ul class="ez-alerts-static-list">
                            <?php foreach (self::STATIC_ALERTS as $alert): ?>
                                <li class="ez-alerts-static-alert is-<?= self::e($alert['key']) ?>" data-alert-card="<?= self::e($alert['key']) ?>">
                                    <span class="shrink-0" aria-hidden="true">
                                        <i aria-hidden="true" data-lucide="<?= self::e($alert['icon']) ?>" class="h-6 w-6"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="ez-alerts-static-title"><?= self::e($alert['title']) ?></h3>
                                        <p class="ez-alerts-static-text"><?= self::e($alert['text']) ?></p>
                                    </div>
                                    <button type="button" class="ez-alerts-icon-btn" data-alert-dismiss="<?= self::e($alert['key']) ?>" aria-label="<?= self::e($alert['close_label']) ?>">
                                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="ez-alerts-toolbar">
                            <button type="button" id="static-alerts-restore" class="ez-alerts-btn is-sm" translate="no">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="staticRestore">Tampilkan Semua Alert</span>
                            </button>
                            <p class="ez-alerts-meta" id="static-alerts-status" aria-live="polite" translate="no" data-alert-text="staticStatusAll">Semua alert sedang ditampilkan.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-statis', <<<'CODE'
<div class="flex items-start gap-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
  <svg data-lucide="check-circle-2" class="h-6 w-6 text-emerald-600"></svg>
  <div class="flex-1">
    <h3 class="font-semibold text-emerald-800">Success</h3>
    <p class="text-sm text-emerald-700">Data Anda telah berhasil disimpan.</p>
  </div>
  <button type="button" aria-label="Tutup alert sukses">×</button>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-dasar', 'Contoh Notifikasi Dinamis', 'Panduan Dasar', 'https://sciactive.github.io/pnotify/'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Berikut adalah contoh notifikasi yang dapat dipicu secara dinamis. Klik tombol di bawah untuk melihat berbagai jenis notifikasi PNotify.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-demo-grid">
                            <button type="button" id="notify-success" class="ez-alerts-btn is-success" translate="no">
                                <i data-lucide="circle-check" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="basicShowSuccess">Tampilkan Sukses</span>
                            </button>
                            <button type="button" id="notify-info" class="ez-alerts-btn is-info" translate="no">
                                <i data-lucide="info" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="basicShowInfo">Tampilkan Info</span>
                            </button>
                            <button type="button" id="notify-error" class="ez-alerts-btn is-error" translate="no">
                                <i data-lucide="circle-alert" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="basicShowError">Tampilkan Error</span>
                            </button>
                            <button type="button" id="notify-notice" class="ez-alerts-btn is-notice" translate="no">
                                <i data-lucide="bell-ring" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="basicShowNotice">Tampilkan Notice</span>
                            </button>
                        </div>

                        <div class="ez-alerts-toolbar">
                            <p class="ez-alerts-meta" id="dasar-status" aria-live="polite" translate="no" data-alert-text="basicStatusInitial">Klik salah satu tombol untuk menampilkan notifikasi.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
import PNotify from "/assets/vendor/pnotify/PNotify.js";

PNotify.defaults.delay = 2000;
PNotify.defaults.stack = {
  dir1: "up",
  dir2: "left",
  firstpos1: 25,
  firstpos2: 25,
  push: "top",
};

PNotify.success({
  title: "Success!",
  text: "This is a success notification.",
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPositionSection(): void
    {
        ?>
        <section id="posisi" class="scroll-mt-28" aria-labelledby="heading-posisi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-posisi', 'Posisi & Stack Notifikasi', 'Referensi Opsi', 'https://sciactive.github.io/pnotify/#options'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap notifikasi dapat muncul dari sudut layar yang berbeda. Pilih posisi, lalu klik tombol untuk melihat cara kerja opsi stack PNotify.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-toolbar">
                            <div class="ez-alerts-field ez-alerts-field--max">
                                <label for="posisi-select" class="ez-alerts-field-label">Posisi notifikasi</label>
                                <select id="posisi-select" class="ez-alerts-input" translate="no">
                                    <option value="top-right" data-alert-option="posTopRight">Kanan Atas</option>
                                    <option value="top-left" data-alert-option="posTopLeft">Kiri Atas</option>
                                    <option value="bottom-right" data-alert-option="posBottomRight">Kanan Bawah</option>
                                    <option value="bottom-left" data-alert-option="posBottomLeft">Kiri Bawah</option>
                                </select>
                            </div>
                            <button type="button" id="posisi-show" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="map-pin" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="posShow">Tampilkan Notifikasi</span>
                            </button>
                        </div>
                        <p class="ez-alerts-meta" id="posisi-status" aria-live="polite" translate="no" data-alert-text="posStatusInitial">Pilih posisi lalu tampilkan notifikasi.</p>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                        <div class="ez-alerts-code-wrap">
                            <button type="button" class="ez-alerts-copy-btn" data-copy-target="posisi-code" aria-label="Salin kode konfigurasi">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-alerts-code"><code id="posisi-code"></code></pre>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderAnimationSection(): void
    {
        ?>
        <section id="animasi" class="scroll-mt-28" aria-labelledby="heading-animasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-animasi', 'Animasi & Durasi', 'Referensi Opsi', 'https://sciactive.github.io/pnotify/#options'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur efek animasi, kecepatan, dan lama notifikasi tampil. Pilih kombinasi di bawah lalu klik tombol untuk mencobanya langsung.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-toolbar">
                            <div class="ez-alerts-field ez-alerts-field--max">
                                <label for="animasi-effect" class="ez-alerts-field-label">Efek animasi</label>
                                <select id="animasi-effect" class="ez-alerts-input" translate="no">
                                    <option value="fade" data-alert-option="animFade">Fade</option>
                                    <option value="none" data-alert-option="animNone">Tanpa Animasi</option>
                                </select>
                            </div>
                            <div class="ez-alerts-field ez-alerts-field--max">
                                <label for="animasi-speed" class="ez-alerts-field-label">Kecepatan animasi</label>
                                <select id="animasi-speed" class="ez-alerts-input" translate="no">
                                    <option value="slow" data-alert-option="animSlow">Lambat</option>
                                    <option value="normal" data-alert-option="animNormal" selected>Normal</option>
                                    <option value="fast" data-alert-option="animFast">Cepat</option>
                                </select>
                            </div>
                            <div class="ez-alerts-field ez-alerts-field--max">
                                <label for="animasi-delay" class="ez-alerts-field-label">Durasi tampil</label>
                                <select id="animasi-delay" class="ez-alerts-input" translate="no">
                                    <option value="1000" data-alert-option="animDelay1000">1 detik</option>
                                    <option value="2000" data-alert-option="animDelay2000" selected>2 detik</option>
                                    <option value="4000" data-alert-option="animDelay4000">4 detik</option>
                                    <option value="8000" data-alert-option="animDelay8000">8 detik</option>
                                </select>
                            </div>
                            <button type="button" id="animasi-show" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="timer" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="animShow">Tampilkan Animasi</span>
                            </button>
                        </div>
                        <p class="ez-alerts-meta" id="animasi-status" aria-live="polite" translate="no" data-alert-text="animStatusInitial">Kombinasi animasi siap dicoba.</p>

                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                            <div class="ez-alerts-code-wrap">
                                <button type="button" class="ez-alerts-copy-btn" data-copy-target="animasi-code" aria-label="Salin kode konfigurasi">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                </button>
                                <pre class="ez-alerts-code"><code id="animasi-code"></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderButtonsSection(): void
    {
        ?>
        <section id="tombol" class="scroll-mt-28" aria-labelledby="heading-tombol">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-tombol', 'Tombol Tutup & Sticky', 'Modul & Addon', 'https://sciactive.github.io/pnotify/#modules'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Modul Buttons menambahkan tombol tutup dan sticky pada notifikasi. Tombol sticky berguna untuk menahan notifikasi tetap tampil sampai pengguna menutupnya.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-check-row">
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="tombol-closer" checked>
                                <span translate="no" data-alert-text="tombolCloser">Tampilkan tombol tutup</span>
                            </label>
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="tombol-sticker" checked>
                                <span translate="no" data-alert-text="tombolSticker">Tampilkan tombol sticky</span>
                            </label>
                        </div>

                        <div class="ez-alerts-toolbar">
                            <button type="button" id="tombol-show" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="mouse-pointer-click" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="tombolShow">Tampilkan dengan Tombol</span>
                            </button>
                            <p class="ez-alerts-meta" id="tombol-status" aria-live="polite" translate="no" data-alert-text="tombolStatusInitial">Aktifkan tombol lalu tampilkan notifikasi.</p>
                        </div>

                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                            <div class="ez-alerts-code-wrap">
                                <button type="button" class="ez-alerts-copy-btn" data-copy-target="tombol-code" aria-label="Salin kode konfigurasi">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                </button>
                                <pre class="ez-alerts-code"><code id="tombol-code"></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderThemeSection(): void
    {
        ?>
        <section id="tema" class="scroll-mt-28" aria-labelledby="heading-tema">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-tema', 'Tema, Ikon & Mode Gelap', 'Referensi Opsi', 'https://sciactive.github.io/pnotify/#options'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pesan notifikasi memakai kelas warna yang konsisten dengan halaman ini. Aktifkan atau matikan ikon dan bayangan, lalu uji tampilan notifikasi pada mode terang maupun gelap.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-swatches" aria-hidden="true">
                            <span class="ez-alerts-swatch is-success"><i aria-hidden="true" data-lucide="check-circle-2" class="h-5 w-5"></i></span>
                            <span class="ez-alerts-swatch is-info"><i aria-hidden="true" data-lucide="info" class="h-5 w-5"></i></span>
                            <span class="ez-alerts-swatch is-notice"><i aria-hidden="true" data-lucide="bell-ring" class="h-5 w-5"></i></span>
                            <span class="ez-alerts-swatch is-error"><i aria-hidden="true" data-lucide="circle-alert" class="h-5 w-5"></i></span>
                        </div>

                        <div class="ez-alerts-check-row">
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="tema-icon" checked>
                                <span translate="no" data-alert-text="temaIcon">Tampilkan ikon</span>
                            </label>
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="tema-shadow" checked>
                                <span translate="no" data-alert-text="temaShadow">Tampilkan bayangan</span>
                            </label>
                        </div>

                        <div class="ez-alerts-toolbar">
                            <button type="button" id="tema-show" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="palette" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="temaShow">Tampilkan Notifikasi Bertema</span>
                            </button>
                            <button type="button" id="tema-theme-toggle" class="ez-alerts-btn is-sm" translate="no">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="temaToggle">Ubah Tema Situs</span>
                            </button>
                            <p class="ez-alerts-meta" id="tema-status" aria-live="polite" translate="no" data-alert-text="temaStatusInitial">Pengaturan tema siap digunakan.</p>
                        </div>
                        <p class="ez-alerts-meta" id="tema-site" aria-live="polite" translate="no">Tema situs: Terang</p>

                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                            <div class="ez-alerts-code-wrap">
                                <button type="button" class="ez-alerts-copy-btn" data-copy-target="tema-code" aria-label="Salin kode konfigurasi">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                </button>
                                <pre class="ez-alerts-code"><code id="tema-code"></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderConfigSection(): void
    {
        ?>
        <section id="konfigurasi" class="scroll-mt-28" aria-labelledby="heading-konfigurasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-konfigurasi', 'Playground Konfigurasi', 'Referensi Opsi', 'https://sciactive.github.io/pnotify/#options'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah judul, isi, tipe, durasi, dan lebar notifikasi di bawah. Kode yang dihasilkan diperbarui langsung dan siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-grid-2">
                            <div class="ez-alerts-field">
                                <label for="config-title" class="ez-alerts-field-label">Judul notifikasi</label>
                                <input type="text" id="config-title" class="ez-alerts-input" value="Pembaruan berhasil" placeholder="Masukkan judul..." translate="no">
                            </div>
                            <div class="ez-alerts-field">
                                <label for="config-text" class="ez-alerts-field-label">Isi notifikasi</label>
                                <input type="text" id="config-text" class="ez-alerts-input" value="Data Anda telah berhasil disimpan." placeholder="Masukkan isi notifikasi..." translate="no">
                            </div>
                        </div>

                        <div class="ez-alerts-grid-3">
                            <div class="ez-alerts-field">
                                <label for="config-type" class="ez-alerts-field-label">Tipe notifikasi</label>
                                <select id="config-type" class="ez-alerts-input" translate="no">
                                    <option value="success" data-alert-option="configTypeSuccess">Sukses</option>
                                    <option value="info" data-alert-option="configTypeInfo">Info</option>
                                    <option value="error" data-alert-option="configTypeError">Error</option>
                                    <option value="notice" data-alert-option="configTypeNotice">Notice</option>
                                </select>
                            </div>
                            <div class="ez-alerts-field">
                                <label for="config-delay" class="ez-alerts-field-label">Durasi (ms)</label>
                                <select id="config-delay" class="ez-alerts-input" translate="no">
                                    <option value="1000" data-alert-option="animDelay1000">1 detik</option>
                                    <option value="2000" data-alert-option="animDelay2000" selected>2 detik</option>
                                    <option value="4000" data-alert-option="animDelay4000">4 detik</option>
                                    <option value="8000" data-alert-option="animDelay8000">8 detik</option>
                                </select>
                            </div>
                            <div class="ez-alerts-field">
                                <label for="config-width" class="ez-alerts-field-label">Lebar notifikasi</label>
                                <select id="config-width" class="ez-alerts-input" translate="no">
                                    <option value="320px">320 px</option>
                                    <option value="360px" selected>360 px</option>
                                    <option value="420px">420 px</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-alerts-check-row">
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="config-icon" checked>
                                <span translate="no" data-alert-text="configIcon">Tampilkan ikon</span>
                            </label>
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="config-shadow" checked>
                                <span translate="no" data-alert-text="configShadow">Tampilkan bayangan</span>
                            </label>
                            <label class="ez-alerts-check">
                                <input type="checkbox" id="config-hide" checked>
                                <span translate="no" data-alert-text="configHide">Tutup otomatis</span>
                            </label>
                        </div>

                        <div class="ez-alerts-toolbar">
                            <button type="button" id="config-show" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="configShow">Tampilkan Notifikasi</span>
                            </button>
                            <button type="button" id="config-reset" class="ez-alerts-btn is-sm" translate="no">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="configReset">Atur Ulang</span>
                            </button>
                            <p class="ez-alerts-meta" id="config-status" aria-live="polite" translate="no" data-alert-text="configStatusInitial">Ubah opsi untuk memperbarui kode.</p>
                        </div>

                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                            <div class="ez-alerts-code-wrap">
                                <button type="button" class="ez-alerts-copy-btn" data-copy-target="config-code" aria-label="Salin kode konfigurasi">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                </button>
                                <pre class="ez-alerts-code"><code id="config-code"></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderFormSection(): void
    {
        ?>
        <section id="formulir" class="scroll-mt-28" aria-labelledby="heading-formulir">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-formulir', 'Notifikasi Formulir', 'Contoh Interaktif', 'https://sciactive.github.io/pnotify/'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Kombinasikan validasi formulir dengan PNotify. Kesalahan ditampilkan sebagai notifikasi error, sedangkan pengiriman berhasil memunculkan notifikasi sukses.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <form id="alert-form" class="ez-alerts-form" novalidate>
                            <div class="ez-alerts-grid-2">
                                <div class="ez-alerts-field">
                                    <label for="alert-form-name" class="ez-alerts-field-label">Nama lengkap</label>
                                    <input type="text" id="alert-form-name" name="name" class="ez-alerts-input" placeholder="Masukkan nama..." autocomplete="name" translate="no">
                                </div>
                                <div class="ez-alerts-field">
                                    <label for="alert-form-email" class="ez-alerts-field-label">Alamat email</label>
                                    <input type="email" id="alert-form-email" name="email" class="ez-alerts-input" placeholder="nama@email.com" autocomplete="email" translate="no">
                                </div>
                            </div>
                            <div class="ez-alerts-field">
                                <label for="alert-form-message" class="ez-alerts-field-label">Pesan (opsional)</label>
                                <textarea id="alert-form-message" name="message" class="ez-alerts-input ez-alerts-textarea" rows="3" placeholder="Tulis pesan singkat..." translate="no"></textarea>
                            </div>

                            <div class="ez-alerts-toolbar">
                                <button type="submit" id="alert-form-submit" class="ez-alerts-btn is-primary" translate="no">
                                    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-alert-text="formSubmit">Kirim Formulir</span>
                                </button>
                                <button type="button" id="alert-form-reset" class="ez-alerts-btn is-sm" translate="no">
                                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-alert-text="formReset">Atur Ulang</span>
                                </button>
                                <p class="ez-alerts-meta" id="alert-form-status" aria-live="polite" translate="no" data-alert-text="formReady">Isi nama dan email, lalu kirim formulir.</p>
                            </div>
                        </form>

                        <div id="alert-form-result-box" class="ez-alerts-info-box mt-4" hidden>
                            <i data-lucide="circle-check" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                            <p class="ez-alerts-meta" id="alert-form-result" aria-live="polite"></p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-formulir', <<<'CODE'
const form = document.querySelector("#alert-form");

form.addEventListener("submit", (event) => {
  event.preventDefault();

  if (!form.name.value.trim()) {
    PNotify.error({
      title: "Validasi gagal",
      text: "Nama wajib diisi.",
    });
    return;
  }

  PNotify.success({
    title: "Formulir terkirim",
    text: `Terima kasih, ${form.name.value.trim()}!`,
  });
});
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
                <?php $this->renderCardHead('Fitur 09', 'heading-api', 'Eksplorasi API PNotify', 'Referensi API', 'https://sciactive.github.io/pnotify/'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap notifikasi adalah instance PNotify yang dapat diperbarui, ditutup, atau dibuka kembali. Jalankan operasi di bawah untuk melihat status dan output JSON-nya.
                    </p>

                    <div class="ez-alerts-demo-card">
                        <div class="ez-alerts-api-actions">
                            <button type="button" id="api-open" class="ez-alerts-btn is-primary" translate="no">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="apiOpen">Buat Notifikasi</span>
                            </button>
                            <button type="button" id="api-update" class="ez-alerts-btn" translate="no">
                                <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="apiUpdate">Perbarui Teks</span>
                            </button>
                            <button type="button" id="api-close" class="ez-alerts-btn" translate="no">
                                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="apiClose">Tutup Notifikasi</span>
                            </button>
                            <button type="button" id="api-close-all" class="ez-alerts-btn is-danger" translate="no">
                                <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="apiCloseAll">Tutup Semua</span>
                            </button>
                        </div>

                        <p class="ez-alerts-meta" id="api-status" aria-live="polite" translate="no" data-alert-text="apiReady">Buat notifikasi untuk memulai.</p>
                        <pre class="ez-alerts-json-output" id="api-output" aria-label="Output API PNotify" translate="no">{}</pre>
                    </div>

                    <dl class="ez-alerts-api-grid mt-5">
                        <div class="ez-alerts-api-item">
                            <dt>new PNotify(options)</dt>
                            <dd>Membuat instance notifikasi baru dengan opsi yang diberikan.</dd>
                        </div>
                        <div class="ez-alerts-api-item">
                            <dt>notice.update(options)</dt>
                            <dd>Memperbarui judul, teks, atau opsi lain pada notifikasi yang sedang tampil.</dd>
                        </div>
                        <div class="ez-alerts-api-item">
                            <dt>notice.close()</dt>
                            <dd>Menutup satu notifikasi lalu menghapus elemennya dari halaman.</dd>
                        </div>
                        <div class="ez-alerts-api-item">
                            <dt>PNotify.closeAll()</dt>
                            <dd>Menutup semua notifikasi aktif sekaligus, berguna saat berpindah halaman atau bahasa.</dd>
                        </div>
                    </dl>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const notice = new PNotify({
  title: "Notifikasi API",
  text: "Contoh notifikasi dari API.",
  type: "info",
  hide: false,
});

notice.update({
  title: "Teks diperbarui",
  text: "Isi notifikasi berhasil diperbarui melalui update().",
});

notice.close();
PNotify.closeAll();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSecuritySection(): void
    {
        ?>
        <section id="keamanan" class="scroll-mt-28" aria-labelledby="heading-keamanan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 10', 'heading-keamanan', 'Keamanan & Teks Tepercaya', 'Panduan Keamanan', 'https://sciactive.github.io/pnotify/#options'); ?>

                <div class="ez-alerts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Opsi text menampilkan teks apa adanya sehingga aman untuk data pengguna. Opsi textTrusted merender HTML, jadi hanya gunakan untuk konten statis yang benar-benar tepercaya.
                    </p>

                    <div class="ez-alerts-grid-2">
                        <div class="ez-alerts-demo-card">
                            <h3 class="ez-alerts-subhead">Teks aman dengan text</h3>
                            <p class="ez-alerts-meta">Tag HTML ditampilkan sebagai teks biasa dan tidak dieksekusi oleh browser.</p>
                            <button type="button" id="security-text-show" class="ez-alerts-btn is-sm" translate="no">
                                <i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="securitySafeShow">Tampilkan Teks Aman</span>
                            </button>
                        </div>
                        <div class="ez-alerts-demo-card">
                            <h3 class="ez-alerts-subhead">HTML tepercaya dengan textTrusted</h3>
                            <p class="ez-alerts-meta">HTML pada teks dirender. Jangan pernah mengisi opsi ini dengan input pengguna tanpa sanitasi.</p>
                            <button type="button" id="security-trusted-show" class="ez-alerts-btn is-sm" translate="no">
                                <i data-lucide="code-2" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-alert-text="securityTrustedShow">Tampilkan HTML Tepercaya</span>
                            </button>
                        </div>
                    </div>

                    <p class="ez-alerts-meta mt-4" id="security-status" aria-live="polite" translate="no" data-alert-text="securityStatusInitial">Pilih salah satu tombol untuk melihat perbedaannya.</p>
                </div>

                <?php $this->renderCodeBlock('code-keamanan', <<<'CODE'
// Aman: teks ditampilkan apa adanya.
new PNotify({
  title: "Teks aman",
  text: "<strong>Pesan aman</strong> ditampilkan sebagai teks biasa.",
});

// Hanya untuk HTML statis yang tepercaya.
new PNotify({
  title: "HTML tepercaya",
  text: "<strong>Pesan tepercaya</strong> dirender sebagai HTML.",
  textTrusted: true,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAccessibilitySection(): void
    {
        ?>
        <section id="aksesibilitas" class="scroll-mt-28" aria-labelledby="heading-aksesibilitas">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Aksesibilitas</p>
                    <h2 id="heading-aksesibilitas" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Notifikasi yang Ramah Semua Pengguna</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        PNotify sudah menyiapkan atribut ARIA dasar. Lengkapi dengan pesan yang jelas, durasi yang cukup, dan kontrol keyboard agar pengalaman tetap inklusif.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::ACCESSIBILITY_ITEMS as $item): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-md shadow-rose-600/20">
                                <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($item['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($item['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Kenapa PNotify?</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat PNotify</h2>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm">
                                <i data-lucide="<?= self::e($benefit['icon']) ?>" class="h-5 w-5 <?= self::e($benefit['color']) ?>" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderTips(): void
    {
        ?>
        <section id="tips" class="scroll-mt-28" aria-labelledby="heading-tips">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Panduan</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Praktik Terbaik PNotify</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Gunakan notifikasi secukupnya agar membantu pengguna tanpa mengganggu. Perhatikan pemuatan vendor, durasi, kebersihan antrean, dan keamanan konten.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-md shadow-rose-600/20">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-alerts-info-box mt-6">
                    <i data-lucide="info" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                    <p class="ez-alerts-meta">
                        Di proyek ini PNotify sudah tersedia di folder vendor dan diimpor sebagai modul JavaScript. Tidak perlu memuat skrip PNotify tambahan dari CDN.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi PNotify berikut untuk memahami instalasi, opsi konfigurasi, modul tambahan,
                        contoh penggunaan, kode sumber, hingga riwayat rilis terbaru.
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
        <header class="ez-alerts-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition-colors hover:border-rose-300 hover:bg-rose-100 hover:text-rose-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-alerts-code-wrap">
            <button type="button" class="ez-alerts-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-alerts-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new AlertsNotificationsPage())->render();
?>
