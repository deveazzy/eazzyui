<?php
final class ErrorPageView
{
    private const QUICK_LINKS = [
        [
            'href' => '/',
            'icon' => 'house',
            'label' => 'Beranda',
            'text' => 'Kembali ke halaman utama',
        ],
        [
            'href' => '/atoms',
            'icon' => 'layout-grid',
            'label' => 'Komponen',
            'text' => 'Jelajahi elemen UI dasar',
        ],
        [
            'href' => '/tabs',
            'icon' => 'panels-top-left',
            'label' => 'Tabs',
            'text' => 'Lihat komponen tab interaktif',
        ],
        [
            'href' => '/accordions',
            'icon' => 'chevrons-down',
            'label' => 'Accordions',
            'text' => 'Lihat komponen accordion',
        ],
        [
            'href' => '/tailwind-css',
            'icon' => 'wind',
            'label' => 'Tailwind CSS',
            'text' => 'Panduan utilitas Tailwind',
        ],
        [
            'href' => '/login',
            'icon' => 'log-in',
            'label' => 'Login',
            'text' => 'Masuk ke akun Anda',
        ],
    ];

    private const OTHER_ERRORS = [
        [
            'href' => '/401',
            'code' => '401',
            'title' => 'Tidak Sah',
            'text' => 'Perlu masuk atau kredensial yang valid untuk mengakses halaman.',
            'icon' => 'user-x',
            'icon_bg' => 'bg-amber-50 text-amber-600',
            'code_color' => 'text-amber-600',
            'hover' => 'hover:border-amber-200',
        ],
        [
            'href' => '/403',
            'code' => '403',
            'title' => 'Akses Ditolak',
            'text' => 'Anda tidak memiliki izin untuk mengakses halaman tersebut.',
            'icon' => 'lock',
            'icon_bg' => 'bg-red-50 text-red-600',
            'code_color' => 'text-red-600',
            'hover' => 'hover:border-red-200',
        ],
        [
            'href' => '/404',
            'code' => '404',
            'title' => 'Halaman Tidak Ditemukan',
            'text' => 'Halaman yang Anda cari tidak ditemukan atau telah dihapus.',
            'icon' => 'circle-alert',
            'icon_bg' => 'bg-blue-50 text-blue-600',
            'code_color' => 'text-blue-600',
            'hover' => 'hover:border-blue-200',
        ],
        [
            'href' => '/500',
            'code' => '500',
            'title' => 'Kesalahan Server Internal',
            'text' => 'Terjadi kesalahan di server saat memproses permintaan Anda.',
            'icon' => 'server-crash',
            'icon_bg' => 'bg-rose-50 text-rose-600',
            'code_color' => 'text-rose-600',
            'hover' => 'hover:border-rose-200',
        ],
        [
            'href' => '/503',
            'code' => '503',
            'title' => 'Layanan Tidak Tersedia',
            'text' => 'Situs sedang dalam pemeliharaan dan akan segera kembali.',
            'icon' => 'construction',
            'icon_bg' => 'bg-orange-50 text-orange-600',
            'code_color' => 'text-orange-600',
            'hover' => 'hover:border-orange-200',
        ],
    ];

    private string $code;
    private string $routeCode;
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->code = $config['code'];
        $this->routeCode = $config['route'] ?? $config['code'];
    }

    public function render(): void
    {
        $code = self::e($this->code);
        $routeCode = self::e($this->routeCode);
        ?>
        <main class="ez-<?= $routeCode ?> ez-error-page flex-1 bg-slate-50" data-error-code="<?= $code ?>" data-error-route="<?= $routeCode ?>">
            <div class="container mx-auto max-w-6xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
                <?php $this->renderHero(); ?>

                <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <?php
                    $this->renderHelp();
                    $this->renderQuickLinks();
                    ?>
                </div>

                <?php $this->renderOtherErrors(); ?>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        $accent = $this->config['accent'];
        $action = $this->config['action'];
        ?>
        <section class="ez-error-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15" aria-labelledby="error-title">
            <div class="ez-error-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-error-glow ez-error-glow-a pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full <?= self::e($accent['glow_a']) ?>"></div>
            <div class="ez-error-glow ez-error-glow-b pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full <?= self::e($accent['glow_b']) ?>"></div>

            <div class="relative z-10 px-5 py-8 sm:px-10 sm:py-12 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Error</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200"><?= self::e($this->code) ?></span>
                </nav>

                <div class="mx-auto mt-8 flex max-w-3xl flex-col items-center text-center sm:mt-10">
                    <p class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-medium <?= self::e($accent['badge']) ?>">
                        <span class="flex h-2 w-2 rounded-full <?= self::e($accent['dot']) ?>"></span>
                        <?= self::e($this->config['badge']) ?>
                    </p>

                    <span class="mt-7 flex h-20 w-20 items-center justify-center rounded-2xl ring-1 <?= self::e($accent['icon']) ?>">
                        <i data-lucide="<?= self::e($this->config['icon']) ?>" class="h-10 w-10" aria-hidden="true"></i>
                    </span>

                    <p class="ez-error-gradient-text mt-5 text-7xl font-extrabold leading-none tracking-tight sm:text-8xl lg:text-9xl <?= self::e($accent['code']) ?>"><?= self::e($this->code) ?></p>
                    <h1 id="error-title" class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl"><?= self::e($this->config['title']) ?></h1>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        <?= self::e($this->config['description']) ?>
                    </p>

                    <div class="mt-8 flex w-full flex-col items-stretch gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:justify-center">
                        <a href="/" class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold shadow-lg transition-all duration-200 hover:-translate-y-0.5 <?= self::e($accent['primary']) ?>">
                            Kembali ke Beranda <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <button type="button" class="ez-error-back-btn inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/70 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white" data-error-action="back">
                            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i> Halaman Sebelumnya
                        </button>
                        <?php if ($action['type'] === 'copy'): ?>
                            <button type="button" class="ez-error-copy-btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/10 hover:text-white" data-error-copy>
                                <i data-lucide="copy" class="h-4 w-4" aria-hidden="true"></i><span data-copy-label><?= self::e($action['label']) ?></span>
                            </button>
                        <?php else: ?>
                            <button type="button" class="ez-error-reload-btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/10 hover:text-white" data-error-action="reload">
                                <i data-lucide="<?= self::e($action['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i><span data-reload-label><?= self::e($action['label']) ?></span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <ul class="mt-7 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-300">
                        <?php foreach ($this->config['chips'] as $chip): ?>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="<?= self::e($chip['icon']) ?>" class="h-3.5 w-3.5 <?= self::e($accent['chip_icon']) ?>" aria-hidden="true"></i> <?= self::e($chip['label']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderHelp(): void
    {
        $help = $this->config['help'];
        ?>
        <section class="lg:col-span-7" aria-labelledby="error-help-title">
            <article class="h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider <?= self::e($this->config['accent']['eyebrow']) ?>"><?= self::e($help['eyebrow']) ?></p>
                    <h2 id="error-help-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($help['title']) ?></h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        <?= self::e($help['text']) ?>
                    </p>
                </header>

                <ol class="mt-6 space-y-4">
                    <?php foreach ($help['steps'] as $index => $step): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl <?= self::e($step['accent']) ?>">
                                <i data-lucide="<?= self::e($step['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3 class="flex flex-wrap items-center gap-2 text-sm font-semibold text-slate-900">
                                    <span class="text-xs font-bold text-slate-400">0<?= $index + 1 ?></span>
                                    <?= self::e($step['title']) ?>
                                </h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($step['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </article>
        </section>
        <?php
    }

    private function renderQuickLinks(): void
    {
        $search = !empty($this->config['search']);
        ?>
        <aside class="lg:col-span-5" aria-labelledby="error-links-title">
            <article class="h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header>
                    <p class="text-xs font-semibold uppercase tracking-wider <?= self::e($this->config['accent']['eyebrow']) ?>">Navigasi</p>
                    <h2 id="error-links-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tautan Cepat</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pilih halaman yang ingin Anda buka berikutnya.</p>
                </header>

                <?php if ($search): ?>
                    <div class="mt-5">
                        <label for="errorSearchInput" class="sr-only">Cari halaman</label>
                        <div class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input id="errorSearchInput" type="search" data-error-search placeholder="<?= self::e($this->config['search_placeholder'] ?? 'Cari halaman...') ?>" autocomplete="off" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 focus:border-slate-400 focus:bg-white">
                        </div>
                        <p id="errorSearchCount" class="mt-2 hidden text-xs text-slate-500" data-error-search-count aria-live="polite"></p>
                        <p id="errorSearchEmpty" class="mt-3 hidden rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-sm text-slate-500" data-error-search-empty>
                            Tidak ada halaman yang cocok. Coba kata kunci lain atau kembali ke Beranda.
                        </p>
                    </div>
                <?php endif; ?>

                <ul class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2" <?= $search ? 'data-error-search-list' : '' ?>>
                    <?php foreach (self::QUICK_LINKS as $link): ?>
                        <li data-error-search-item data-search-text="<?= self::e(strtolower($link['label'] . ' ' . $link['text'])) ?>">
                            <a href="<?= self::e($link['href']) ?>" class="ez-error-quick-link group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-white hover:shadow-md">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-600 ring-1 ring-slate-200 transition-colors group-hover:bg-slate-50">
                                    <i data-lucide="<?= self::e($link['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900"><?= self::e($link['label']) ?></span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-slate-500"><?= self::e($link['text']) ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </aside>
        <?php
    }

    private function renderOtherErrors(): void
    {
        $others = array_values(array_filter(
            self::OTHER_ERRORS,
            fn(array $error): bool => $error['code'] !== $this->routeCode
        ));
        ?>
        <section class="mt-6" aria-labelledby="error-other-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider <?= self::e($this->config['accent']['eyebrow']) ?>">Koleksi</p>
                    <h2 id="error-other-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Template Error Lainnya</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        EazZy UI menyediakan beberapa halaman error siap pakai dengan gaya yang konsisten.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($others as $error): ?>
                        <li>
                            <a href="<?= self::e($error['href']) ?>" class="ez-error-link group flex h-full flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-md <?= self::e($error['hover']) ?>">
                                <span class="flex items-center justify-between gap-2">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl <?= self::e($error['icon_bg']) ?>">
                                        <i data-lucide="<?= self::e($error['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-2xl font-extrabold tracking-tight <?= self::e($error['code_color']) ?>"><?= self::e($error['code']) ?></span>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900"><?= self::e($error['title']) ?></span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-500"><?= self::e($error['text']) ?></span>
                                </span>
                                <span class="mt-auto inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 transition-colors group-hover:text-slate-900">
                                    Buka halaman <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true"></i>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
