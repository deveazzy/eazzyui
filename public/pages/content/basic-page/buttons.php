<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class ButtonsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'mouse-pointer-click', 'label' => 'Tombol Dasar'],
        ['href' => '#ukuran', 'icon' => 'ruler', 'label' => 'Ukuran & Grup'],
        ['href' => '#dropdown', 'icon' => 'chevron-down', 'label' => 'Dropdown CRUD'],
        ['href' => '#hover', 'icon' => 'sparkles', 'label' => 'Efek Hover'],
        ['href' => '#link', 'icon' => 'link', 'label' => 'Tombol Link'],
        ['href' => '#icon-only', 'icon' => 'circle-plus', 'label' => 'Icon Only'],
        ['href' => '#social', 'icon' => 'share-2', 'label' => 'Social Media'],
        ['href' => '#toggle', 'icon' => 'toggle-right', 'label' => 'Toggle'],
        ['href' => '#status', 'icon' => 'badge-check', 'label' => 'Status'],
        ['href' => '#block', 'icon' => 'stretch-horizontal', 'label' => 'Block'],
        ['href' => '#minimal', 'icon' => 'minus', 'label' => 'Minimalis'],
        ['href' => '#notifikasi', 'icon' => 'bell', 'label' => 'Notifikasi'],
        ['href' => '#tooltip', 'icon' => 'message-circle', 'label' => 'Tooltip'],
        ['href' => '#search', 'icon' => 'search', 'label' => 'Search & Slider'],
        ['href' => '#dokumentasi', 'icon' => 'book-open', 'label' => 'Dokumentasi Resmi'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'MDN — <button>',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/button',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi elemen tombol HTML: atribut type, aksesibilitas, dan praktik terbaik.',
            'icon' => 'mouse-pointer-click',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'WAI-ARIA APG — Button Pattern',
            'url' => 'https://www.w3.org/WAI/ARIA/apg/patterns/button/',
            'domain' => 'w3.org/WAI/ARIA/apg',
            'description' => 'Pola aksesibilitas tombol resmi W3C: label, status toggle, dan interaksi papan tik.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tailwind CSS — Hover, Focus & States',
            'url' => 'https://tailwindcss.com/docs/hover-focus-and-other-states',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Dokumentasi resmi varian hover, focus, active, disabled, dan group-hover.',
            'icon' => 'wind',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Lucide Icons',
            'url' => 'https://lucide.dev/icons/',
            'domain' => 'lucide.dev/icons',
            'description' => 'Katalog ikon Lucide untuk tombol ikon, social media, dan aksi antarmuka.',
            'icon' => 'sparkles',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
        [
            'title' => 'Animate.css',
            'url' => 'https://animate.style/',
            'domain' => 'animate.style',
            'description' => 'Library animasi CSS yang dipakai untuk animasi klik tombol (animate__animated).',
            'icon' => 'wand-sparkles',
            'icon_bg' => 'bg-amber-500',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'Tailwind CSS — Colors',
            'url' => 'https://tailwindcss.com/docs/colors',
            'domain' => 'tailwindcss.com/docs/colors',
            'description' => 'Palet warna resmi untuk varian primer, sukses, peringatan, dan bahaya.',
            'icon' => 'palette',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-buttons flex-1 bg-slate-50">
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
                            'root_class' => 'ez-buttons',
                            'css_file' => '/css/ui-buttons.css',
                            'js_files' => [['src' => '/js/basic-js/buttons.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-btn-code-wrap',
                            'code_class' => 'ez-btn-code',
                            'copy_class' => 'ez-btn-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderBasicButtons();
                        $this->renderSizes();
                        $this->renderDropdowns();
                        $this->renderHoverButtons();
                        $this->renderLinkButtons();
                        $this->renderIconButtons();
                        $this->renderSocialButtons();
                        $this->renderToggleButtons();
                        $this->renderStatusButtons();
                        $this->renderBlockButtons();
                        $this->renderMinimalButtons();
                        $this->renderNotificationButtons();
                        $this->renderTooltipButtons();
                        $this->renderSearchButtons();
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
        <header class="ez-btn-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-btn-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-btn-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-btn-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Buttons</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Docs &bull; Buttons
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-btn-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="mouse-pointer-click" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Tombol <span class="ez-btn-gradient-text">(Buttons)</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Koleksi lengkap variasi tombol EazZy UI&mdash;dari tombol dasar, ukuran, dropdown CRUD,
                                    efek hover, hingga search &amp; slider&mdash;dilengkapi contoh interaktif, kode siap
                                    salin, dan tautan dokumentasi resmi.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layers" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 15 Kategori Tombol
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Efek Hover &amp; Animasi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-violet-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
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
        <nav class="ez-btn-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi buttons">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-btn-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Semua tombol di halaman ini aktif&mdash;coba klik dropdown, hover, dan form pencarian.
                    Gunakan tombol <span class="font-semibold">Salin</span> untuk menyalin contoh kode.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tombol (Buttons)?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Tombol adalah salah satu elemen antarmuka pengguna (UI) yang paling fundamental dan sering digunakan
                        dalam pengembangan web dan aplikasi. Fungsinya adalah untuk memungkinkan pengguna berinteraksi dengan
                        sistem, memicu tindakan, atau menavigasi ke bagian lain dari aplikasi. Tombol dapat memiliki berbagai
                        bentuk, ukuran, warna, dan gaya, namun tujuan utamanya tetap sama: memberikan indikasi visual yang
                        jelas tentang aksi yang akan terjadi saat diklik atau disentuh.
                    </p>
                    <p>
                        Desain tombol yang efektif sangat penting untuk pengalaman pengguna yang baik. Tombol harus mudah
                        ditemukan, jelas dalam fungsinya, dan memberikan umpan balik visual saat berinteraksi (misalnya, efek
                        hover atau klik). Dalam koleksi ini, Anda akan menemukan berbagai variasi tombol yang dirancang untuk
                        memenuhi kebutuhan desain yang beragam, mulai dari tombol dasar hingga tombol dengan efek interaktif
                        dan fungsionalitas khusus.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                            <i data-lucide="target" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">1. Aksi yang jelas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Gunakan label singkat dan kata kerja yang menjelaskan hasil aksi, seperti Simpan atau Hapus.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                            <i data-lucide="sparkles" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">2. Umpan balik visual</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Berikan state hover, focus, active, dan disabled agar pengguna tahu tombol sedang bereaksi.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                            <i data-lucide="accessibility" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">3. Aksesibel</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Gunakan <code class="ez-btn-inline-code">&lt;button type="button"&gt;</code> dan
                            <code class="ez-btn-inline-code">aria-label</code> untuk tombol berikon.
                        </p>
                    </li>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderBasicButtons(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 01', 'heading-dasar', 'Tombol Dasar & Modern', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/hover-focus-and-other-states'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol dasar dan modern">
                    <button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 transition-colors">Primer</button>
                    <button type="button" class="bg-green-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-green-600 transition-colors">Sekunder</button>
                    <button type="button" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-red-600 transition-colors">Bahaya</button>
                    <button type="button" class="bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-indigo-600 transition-colors">Info</button>
                    <button type="button" class="bg-white text-gray-700 font-semibold py-2 px-4 rounded-lg border border-gray-300 hover:bg-gray-100 transition-colors">Netral</button>
                    <button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-full shadow-md hover:bg-blue-600 transition-colors">Bentuk Pil</button>
                    <button type="button" class="bg-linear-to-r from-blue-500 to-indigo-600 text-white font-semibold py-2 px-4 rounded-lg shadow-lg hover:from-blue-600 hover:to-indigo-700 transition-all">Gradient</button>
                    <button type="button" class="backdrop-blur-md bg-white/30 border border-white/40 text-blue-700 font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-white/50 transition-all">Glass</button>
                    <button type="button" class="bg-transparent border-2 border-blue-500 text-blue-500 font-semibold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors">Outline</button>
                    <button type="button" class="bg-transparent text-gray-700 font-semibold py-2 px-4 rounded-lg hover:bg-gray-100 border border-transparent transition-colors">Ghost</button>
                    <button type="button" class="bg-purple-500 text-white font-semibold py-2 px-4 rounded-lg shadow-2xl hover:bg-purple-600 transition-colors">Shadow XL</button>
                    <button type="button" class="bg-pink-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-pink-600 transition-colors relative overflow-hidden ripple">Ripple</button>
                    <button type="button" class="bg-gray-300 text-gray-500 font-semibold py-2 px-4 rounded-lg shadow-md cursor-not-allowed opacity-60" disabled>Disabled</button>
                    <button type="button" disabled class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md flex items-center gap-2 hover:bg-blue-600 transition-colors">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        Loading
                    </button>
                    <button type="button" class="relative bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 transition-colors">
                        <span>Inbox</span>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-xs text-white rounded-full px-2 py-0.5">5</span>
                    </button>
                    <button type="button" class="bg-green-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md flex items-center gap-2 hover:bg-green-600 transition-colors">
                        <i data-lucide="arrow-left" class="w-5 h-5" aria-hidden="true"></i>Kembali
                    </button>
                    <button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md flex items-center gap-2 hover:bg-blue-600 transition-colors">
                        Lanjut<i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </div>

                <?php $this->renderCodeBlock('code-basic', <<<'CODE'
<button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 transition-colors">
  Primer
</button>
<button type="button" class="bg-transparent border-2 border-blue-500 text-blue-500 font-semibold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors">
  Outline
</button>
<button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md" disabled>
  Disabled
</button>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSizes(): void
    {
        ?>
        <section id="ukuran" class="scroll-mt-28" aria-labelledby="heading-ukuran">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 02', 'heading-ukuran', 'Ukuran & Grup (Bentuk Kotak)', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/padding'); ?>

                <div class="ez-btn-preview space-y-4">
                    <div class="flex flex-wrap items-center gap-4" role="group" aria-label="Contoh ukuran tombol">
                        <button type="button" class="font-semibold transition-colors flex items-center justify-center gap-2 bg-transparent text-blue-600 border-2 border-blue-600 rounded-sm py-1 px-2 text-xs">Tombol XS</button>
                        <button type="button" class="font-semibold transition-colors flex items-center justify-center gap-2 bg-transparent text-blue-600 border-2 border-blue-600 rounded-sm py-1.5 px-3 text-sm">Tombol SM</button>
                        <button type="button" class="font-semibold transition-colors flex items-center justify-center gap-2 bg-transparent text-blue-600 border-2 border-blue-600 rounded-sm py-2 px-4 text-base">Tombol Base</button>
                        <button type="button" class="font-semibold transition-colors flex items-center justify-center gap-2 bg-transparent text-blue-600 border-2 border-blue-600 rounded-sm py-2.5 px-5 text-lg">Tombol LG</button>
                        <button type="button" class="font-semibold transition-colors flex items-center justify-center gap-2 bg-transparent text-blue-600 border-2 border-blue-600 rounded-sm py-3 px-6 text-xl">Tombol XL</button>
                    </div>

                    <div class="inline-flex shadow-sm" role="group" aria-label="Contoh tombol grup">
                        <button type="button" class="px-4 py-2 text-sm font-medium text-blue-700 bg-white border border-gray-300 rounded-l-sm hover:bg-gray-100">Satu</button>
                        <button type="button" class="px-4 py-2 text-sm font-medium text-blue-700 bg-white border-t border-b border-gray-300 hover:bg-gray-100">Dua</button>
                        <button type="button" class="px-4 py-2 text-sm font-medium text-blue-700 bg-white border border-gray-300 rounded-r-sm hover:bg-gray-100">Tiga</button>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-sizes', <<<'CODE'
<button class="text-xs py-1 px-2 border-2 border-blue-600 rounded-sm">Tombol XS</button>
<button class="text-sm py-1.5 px-3 border-2 border-blue-600 rounded-sm">Tombol SM</button>
<button class="text-base py-2 px-4 border-2 border-blue-600 rounded-sm">Tombol Base</button>
<button class="text-lg py-2.5 px-5 border-2 border-blue-600 rounded-sm">Tombol LG</button>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDropdowns(): void
    {
        ?>
        <section id="dropdown" class="scroll-mt-28" aria-labelledby="heading-dropdown">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 03', 'heading-dropdown', 'Dropdown & Grup Aksi CRUD', 'WAI-ARIA Pattern', 'https://www.w3.org/WAI/ARIA/apg/patterns/menu-button/'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-6">
                    <div class="relative inline-block text-left dropdown-wrapper group">
                        <button type="button" class="dropdown-toggle inline-flex w-full justify-center gap-x-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-md border border-gray-200 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all" aria-haspopup="true" aria-expanded="false">
                            Opsi
                            <i data-lucide="chevron-down" class="w-5 h-5 -mr-1" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-animated absolute left-0 md:right-0 md:left-auto z-20 mt-2 min-w-40 w-56 origin-top-right rounded-xl bg-white shadow-2xl ring-1 ring-blue-200 ring-opacity-60 overflow-hidden border border-blue-100">
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-700 hover:bg-blue-50 transition-colors"><i data-lucide="edit-3" class="w-4 h-4" aria-hidden="true"></i>Edit</a>
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"><i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>Hapus</a>
                        </div>
                    </div>

                    <div class="relative inline-block text-left dropdown-wrapper group">
                        <button type="button" class="dropdown-toggle inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all" aria-haspopup="true" aria-expanded="false">
                            <i data-lucide="save" class="h-5 w-5" aria-hidden="true"></i>
                            <span>Simpan</span>
                            <i data-lucide="chevron-down" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-animated absolute left-0 md:right-0 md:left-auto z-20 mt-2 min-w-40 w-56 origin-top-right rounded-xl bg-white shadow-2xl ring-1 ring-blue-200 ring-opacity-60 overflow-hidden border border-blue-100">
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-700 hover:bg-blue-50 transition-colors"><i data-lucide="check-circle" class="w-4 h-4" aria-hidden="true"></i>Simpan &amp; Publikasi</a>
                        </div>
                    </div>

                    <div class="relative inline-block text-left dropdown-wrapper group">
                        <button type="button" class="dropdown-toggle p-2 rounded-full bg-white text-gray-500 hover:bg-gray-100 border border-gray-200 shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all" aria-label="Aksi lainnya" aria-haspopup="true" aria-expanded="false">
                            <i data-lucide="more-vertical" class="w-5 h-5" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-animated absolute left-0 md:right-0 md:left-auto z-20 mt-2 min-w-40 w-56 origin-top-right rounded-xl bg-white shadow-2xl ring-1 ring-blue-200 ring-opacity-60 overflow-hidden border border-blue-100">
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-700 hover:bg-blue-50 transition-colors"><i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dropdown', <<<'CODE'
<div class="relative inline-block text-left dropdown-wrapper group">
  <button type="button" class="dropdown-toggle inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">
    <span>Simpan</span>
    <i data-lucide="chevron-down" class="h-5 w-5"></i>
  </button>
  <div class="dropdown-menu dropdown-animated absolute z-20 mt-2 w-56 rounded-xl bg-white shadow-2xl border border-blue-100">
    <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-700 hover:bg-blue-50">Simpan &amp; Publikasi</a>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderHoverButtons(): void
    {
        ?>
        <section id="hover" class="scroll-mt-28" aria-labelledby="heading-hover">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 04', 'heading-hover', 'Tombol dengan Efek Hover', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/hover-focus-and-other-states'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol dengan efek hover">
                    <button type="button" class="btn-hover-pop bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Pop</button>
                    <button type="button" class="btn-hover-glow-blue bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Glow Biru</button>
                    <button type="button" class="btn-hover-fill-up bg-green-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2 relative overflow-hidden">Isi</button>
                    <button type="button" class="btn-hover-pop bg-green-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Pop Hijau</button>
                    <button type="button" class="btn-hover-icon-spin bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2"><i data-lucide="refresh-cw" class="w-5 h-5" aria-hidden="true"></i><span>Icon Putar</span></button>
                    <button type="button" class="btn-hover-icon-bounce bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2"><i data-lucide="navigation" class="w-5 h-5" aria-hidden="true"></i><span>Icon Lompat</span></button>
                    <button type="button" class="btn-hover-shadow-grow bg-purple-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Shadow Grow</button>
                    <button type="button" class="btn-hover-border-slide bg-white text-blue-500 border-2 border-blue-500 font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Border Slide</button>
                    <button type="button" class="btn-hover-text-slide bg-pink-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2 overflow-hidden relative"><span>Text Slide</span></button>
                    <button type="button" class="btn-hover-icon-slide bg-yellow-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2"><i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i><span>Icon Slide</span></button>
                    <button type="button" class="btn-hover-scale-up bg-teal-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Scale Up</button>
                    <button type="button" class="btn-hover-rotate bg-orange-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Rotate</button>
                    <button type="button" class="btn-hover-flip bg-gray-800 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2"><span>Flip</span></button>
                    <button type="button" class="btn-hover-gradient bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Gradient Hover</button>
                    <button type="button" class="btn-hover-glass bg-white/30 border border-white/40 text-blue-700 backdrop-blur-md font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Glass Hover</button>
                    <button type="button" class="btn-hover-pulse bg-red-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Pulse</button>
                    <button type="button" class="btn-hover-wobble bg-blue-900 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Wobble</button>
                    <button type="button" class="btn-hover-bounce bg-green-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center justify-center gap-2">Bounce</button>
                </div>

                <?php $this->renderCodeBlock('code-hover', <<<'CODE'
<button class="btn-hover-pop bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg">Pop</button>
<button class="btn-hover-glow-blue bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg">Glow Biru</button>
<button class="btn-hover-icon-spin bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2">
  <i data-lucide="refresh-cw" class="w-5 h-5"></i><span>Icon Putar</span>
</button>
<button class="clickable-animated-btn animate__animated" data-animation="bounce">Animasi Klik</button>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLinkButtons(): void
    {
        ?>
        <section id="link" class="scroll-mt-28" aria-labelledby="heading-link">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 05', 'heading-link', 'Tombol Link', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/a'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol link">
                    <a href="#" class="inline-block bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-700 transition-colors">Link Primer</a>
                    <a href="#" class="inline-block bg-transparent border-2 border-blue-600 text-blue-600 font-semibold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors">Link Outline</a>
                    <a href="#" class="inline-block underline text-blue-600 font-semibold py-2 px-4 hover:text-blue-800 transition-colors">Link Underline</a>
                    <a href="#" class="inline-block text-gray-600 font-semibold py-2 px-4 hover:text-blue-600 transition-colors">Link Minimal</a>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderIconButtons(): void
    {
        ?>
        <section id="icon-only" class="scroll-mt-28" aria-labelledby="heading-icon-only">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 06', 'heading-icon-only', 'Tombol Icon Only', 'Dokumentasi Lucide', 'https://lucide.dev/icons/'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol ikon">
                    <button type="button" class="p-3 rounded-full bg-blue-600 text-white shadow-md hover:bg-blue-700 transition-colors" aria-label="Tambah"><i data-lucide="plus" class="w-5 h-5" aria-hidden="true"></i></button>
                    <button type="button" class="p-3 rounded-full bg-green-600 text-white shadow-md hover:bg-green-700 transition-colors" aria-label="Konfirmasi"><i data-lucide="check" class="w-5 h-5" aria-hidden="true"></i></button>
                    <button type="button" class="p-3 rounded-full bg-red-600 text-white shadow-md hover:bg-red-700 transition-colors" aria-label="Tutup"><i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i></button>
                    <button type="button" class="p-3 rounded-full bg-gray-200 text-gray-700 shadow-md hover:bg-gray-300 transition-colors" aria-label="Cari"><i data-lucide="search" class="w-5 h-5" aria-hidden="true"></i></button>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderSocialButtons(): void
    {
        ?>
        <section id="social" class="scroll-mt-28" aria-labelledby="heading-social">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 07', 'heading-social', 'Tombol Social Media', 'Dokumentasi Lucide', 'https://lucide.dev/icons/'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol social media">
                    <a href="#" class="flex items-center gap-2 bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-800 transition-colors"><i data-lucide="facebook" class="w-5 h-5" aria-hidden="true"></i>Facebook</a>
                    <a href="#" class="flex items-center gap-2 bg-sky-400 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-sky-500 transition-colors"><i data-lucide="twitter" class="w-5 h-5" aria-hidden="true"></i>Twitter</a>
                    <a href="#" class="flex items-center gap-2 bg-pink-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-pink-600 transition-colors"><i data-lucide="instagram" class="w-5 h-5" aria-hidden="true"></i>Instagram</a>
                    <a href="#" class="flex items-center gap-2 bg-gray-900 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-gray-800 transition-colors"><i data-lucide="github" class="w-6 h-6" aria-hidden="true"></i>GitHub</a>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderToggleButtons(): void
    {
        ?>
        <section id="toggle" class="scroll-mt-28" aria-labelledby="heading-toggle">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 08', 'heading-toggle', 'Tombol Toggle (Aktif/Nonaktif)', 'WAI-ARIA Pattern', 'https://www.w3.org/WAI/ARIA/apg/patterns/button/'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol toggle">
                    <button type="button" class="bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-green-700 transition-colors">Aktif</button>
                    <button type="button" class="bg-gray-300 text-gray-500 font-semibold py-2 px-4 rounded-lg shadow-md">Nonaktif</button>
                    <button type="button" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-700 transition-colors">ON</button>
                    <button type="button" class="bg-gray-200 text-gray-500 font-semibold py-2 px-4 rounded-lg shadow-md">OFF</button>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderStatusButtons(): void
    {
        ?>
        <section id="status" class="scroll-mt-28" aria-labelledby="heading-status">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 09', 'heading-status', 'Tombol Status', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/colors'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol status">
                    <button type="button" class="bg-green-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-green-600 transition-colors">Success</button>
                    <button type="button" class="bg-yellow-400 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-yellow-500 transition-colors">Warning</button>
                    <button type="button" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 transition-colors">Info</button>
                    <button type="button" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-red-600 transition-colors">Error</button>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderBlockButtons(): void
    {
        ?>
        <section id="block" class="scroll-mt-28" aria-labelledby="heading-block">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 10', 'heading-block', 'Tombol Block / Full Width', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/width'); ?>

                <div class="ez-btn-preview flex flex-col items-stretch gap-4" role="group" aria-label="Contoh tombol block">
                    <button type="button" class="w-full bg-blue-600 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:bg-blue-700 transition-colors">Block Button</button>
                    <button type="button" class="w-full bg-linear-to-r from-green-400 to-blue-500 text-white font-semibold py-3 px-4 rounded-lg shadow-lg hover:from-green-500 hover:to-blue-600 transition-all">Block Gradient</button>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderMinimalButtons(): void
    {
        ?>
        <section id="minimal" class="scroll-mt-28" aria-labelledby="heading-minimal">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 11', 'heading-minimal', 'Tombol Minimalis', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/text-color'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-4" role="group" aria-label="Contoh tombol minimalis">
                    <button type="button" class="bg-transparent text-blue-600 font-semibold py-2 px-4 rounded hover:bg-blue-50 transition-colors">Minimalis</button>
                    <button type="button" class="bg-transparent text-gray-600 font-semibold py-2 px-4 rounded hover:bg-gray-100 transition-colors">Minimalis 2</button>
                    <button type="button" class="bg-transparent text-red-600 font-semibold py-2 px-4 rounded hover:bg-red-50 transition-colors">Minimalis Danger</button>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderNotificationButtons(): void
    {
        ?>
        <section id="notifikasi" class="scroll-mt-28" aria-labelledby="heading-notifikasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 12', 'heading-notifikasi', 'Button Link Lingkaran dengan Notifikasi', 'WAI-ARIA Pattern', 'https://www.w3.org/WAI/ARIA/apg/patterns/button/'); ?>

                <div class="ez-btn-preview flex gap-6" role="group" aria-label="Contoh tombol notifikasi">
                    <div class="relative">
                        <a href="#" class="flex items-center justify-center w-14 h-14 rounded-full bg-blue-600 text-white shadow-md hover:bg-blue-700 transition-colors" aria-label="Notifikasi, 3 pesan baru">
                            <i data-lucide="bell" class="w-7 h-7" aria-hidden="true"></i>
                        </a>
                        <span class="absolute top-0 right-0 translate-x-1/3 -translate-y-1/3 bg-red-500 text-xs text-white rounded-full px-2 py-0.5 ring-2 ring-white animate-pulse z-10">3</span>
                    </div>
                    <div class="relative">
                        <a href="#" class="flex items-center justify-center w-14 h-14 rounded-full bg-green-600 text-white shadow-md hover:bg-green-700 transition-colors" aria-label="Pesan, 9 atau lebih pesan baru">
                            <i data-lucide="mail" class="w-7 h-7" aria-hidden="true"></i>
                        </a>
                        <span class="absolute top-0 right-0 translate-x-1/3 -translate-y-1/3 bg-yellow-400 text-xs text-white rounded-full px-2 py-0.5 ring-2 ring-white z-10">9+</span>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderTooltipButtons(): void
    {
        ?>
        <section id="tooltip" class="scroll-mt-28" aria-labelledby="heading-tooltip">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 13', 'heading-tooltip', 'Button Icon Media Sosial dengan Tooltip Slider', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/hover-focus-and-other-states'); ?>

                <div class="ez-btn-preview flex flex-wrap items-center gap-6" role="group" aria-label="Contoh tombol social media dengan tooltip">
                    <div class="relative group">
                        <a href="#" class="flex items-center justify-center p-4 rounded-full bg-blue-700 text-white shadow-md hover:bg-blue-800 transition-colors" aria-label="Facebook">
                            <i data-lucide="facebook" class="w-6 h-6" aria-hidden="true"></i>
                        </a>
                        <span class="social-tooltip bg-blue-700 text-white">Facebook</span>
                    </div>
                    <div class="relative group">
                        <a href="#" class="flex items-center justify-center p-4 rounded-full bg-sky-400 text-white shadow-md hover:bg-sky-500 transition-colors" aria-label="Twitter">
                            <i data-lucide="twitter" class="w-6 h-6" aria-hidden="true"></i>
                        </a>
                        <span class="social-tooltip bg-sky-400 text-white">Twitter</span>
                    </div>
                    <div class="relative group">
                        <a href="#" class="flex items-center justify-center p-4 rounded-full bg-pink-500 text-white shadow-md hover:bg-pink-600 transition-colors" aria-label="Instagram">
                            <i data-lucide="instagram" class="w-6 h-6" aria-hidden="true"></i>
                        </a>
                        <span class="social-tooltip bg-pink-500 text-white">Instagram</span>
                    </div>
                    <div class="relative group">
                        <a href="#" class="flex items-center justify-center p-4 rounded-full bg-gray-900 text-white shadow-md hover:bg-gray-800 transition-colors" aria-label="GitHub">
                            <i data-lucide="github" class="w-6 h-6" aria-hidden="true"></i>
                        </a>
                        <span class="social-tooltip bg-gray-900 text-white">GitHub</span>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderSearchButtons(): void
    {
        ?>
        <section id="search" class="scroll-mt-28" aria-labelledby="heading-search">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 14', 'heading-search', 'Search & Slider Buttons', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/search'); ?>

                <div class="ez-btn-preview flex flex-col gap-6">
                    <div class="relative group flex items-center mobile-slider-scroll w-full md:w-auto">
                        <form action="#" class="flex items-center bg-white rounded-full shadow-md border border-gray-300 transition-all duration-300 h-[56px] overflow-hidden desktop-expandable-form">
                            <button type="button" tabindex="-1" class="shrink-0 flex items-center justify-center p-4 rounded-full bg-white text-gray-700 transition-all duration-300 focus:outline-none" aria-label="Buka pencarian">
                                <i data-lucide="search" class="w-6 h-6" aria-hidden="true"></i>
                            </button>
                            <input type="text" placeholder="Cari..." aria-label="Cari" class="search-expand-input w-0 opacity-0 px-0 py-2 text-gray-700 bg-white border-0 rounded-full transition-all duration-300 focus:outline-none grow" autocomplete="off">
                        </form>
                    </div>

                    <div class="relative group flex items-center mobile-slider-scroll w-full justify-end search-form-right">
                        <form action="#" class="flex items-center overflow-hidden bg-white rounded-full shadow-md border border-gray-300 transition-all duration-300 h-[56px] desktop-expandable-form">
                            <input type="text" placeholder="Cari..." aria-label="Cari" class="search-expand-input w-0 opacity-0 px-0 py-2 text-gray-700 bg-white border-0 rounded-full transition-all duration-300 focus:outline-none grow" autocomplete="off">
                            <button type="button" tabindex="-1" class="shrink-0 flex items-center justify-center p-4 rounded-full bg-white text-gray-700 transition-all duration-300 focus:outline-none" aria-label="Buka pencarian">
                                <i data-lucide="search" class="w-6 h-6" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>

                    <div class="relative group mobile-slider-scroll slider-hover-desktop slider-hover-icononly">
                        <a href="#" class="flex items-center justify-center p-4 rounded-full bg-blue-500 text-white shadow-md transition-all duration-300 overflow-hidden min-w-[56px]">
                            <i data-lucide="zap" class="w-6 h-6 transition-all duration-300" aria-hidden="true"></i>
                            <span class="slider-label-icononly max-w-0 overflow-hidden whitespace-nowrap opacity-0 ml-0 slider-hover-desktop-hover:max-w-xs slider-hover-desktop-hover:opacity-100 slider-hover-desktop-hover:ml-3 transition-all duration-300">Slider Hover</span>
                        </a>
                    </div>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi berikut untuk memahami elemen tombol HTML, praktik aksesibilitas,
                        utilitas Tailwind CSS, ikon Lucide, dan animasi Animate.css.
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

                <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-600">
                    <strong class="font-semibold text-slate-800">Catatan:</strong> tautan di atas mengarah ke situs resmi
                    masing-masing sumber. Halaman Buttons ini adalah dokumentasi visual EazZy UI untuk referensi internal tim.
                </p>
            </article>
        </section>
        <?php
    }

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $docLabel, string $docUrl): void
    {
        ?>
        <header class="ez-btn-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition-colors hover:border-blue-300 hover:bg-blue-100 hover:text-blue-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-btn-code-wrap">
            <button type="button" class="ez-btn-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-btn-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new ButtonsPage())->render();
