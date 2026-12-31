<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class GridPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'layout-grid', 'label' => 'Grid Dasar'],
        ['href' => '#kolom', 'icon' => 'columns-3', 'label' => 'Kolom & Span'],
        ['href' => '#responsif', 'icon' => 'monitor-smartphone', 'label' => 'Responsif'],
        ['href' => '#auto-fit', 'icon' => 'expand', 'label' => 'Auto-fit'],
        ['href' => '#area', 'icon' => 'layout-dashboard', 'label' => 'Template Area'],
        ['href' => '#baris', 'icon' => 'rows-3', 'label' => 'Row Span'],
        ['href' => '#perataan', 'icon' => 'align-center', 'label' => 'Perataan'],
        ['href' => '#gap', 'icon' => 'grip-horizontal', 'label' => 'Gap'],
        ['href' => '#nested', 'icon' => 'boxes', 'label' => 'Nested Grid'],
        ['href' => '#interaktif', 'icon' => 'sliders-horizontal', 'label' => 'Playground'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi Resmi'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'MDN — CSS Grid Layout',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi lengkap CSS Grid: konsep dasar, properti, dan contoh interaktif.',
            'icon' => 'layout-grid',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'MDN — grid-template-areas',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/grid-template-areas',
            'domain' => 'developer.mozilla.org',
            'description' => 'Panduan menamai area grid untuk tata letak halaman yang mudah dibaca.',
            'icon' => 'layout-dashboard',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tailwind CSS — Grid',
            'url' => 'https://tailwindcss.com/docs/grid-template-columns',
            'domain' => 'tailwindcss.com/docs',
            'description' => 'Utilitas grid-template-columns, grid-column, dan grid-row di Tailwind CSS.',
            'icon' => 'wind',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'W3C — CSS Grid Layout Module Level 1',
            'url' => 'https://www.w3.org/TR/css-grid-1/',
            'domain' => 'w3.org/TR/css-grid-1',
            'description' => 'Spesifikasi resmi W3C untuk CSS Grid Layout Level 1.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-amber-500',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'W3C — CSS Grid Layout Module Level 2',
            'url' => 'https://www.w3.org/TR/css-grid-2/',
            'domain' => 'w3.org/TR/css-grid-2',
            'description' => 'Spesifikasi terbaru termasuk subgrid dan fitur lanjutan CSS Grid.',
            'icon' => 'layers',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'CSS-Tricks — Complete Guide to Grid',
            'url' => 'https://css-tricks.com/snippets/css/complete-guide-grid/',
            'domain' => 'css-tricks.com',
            'description' => 'Panduan visual populer properti dan istilah CSS Grid.',
            'icon' => 'sparkles',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-grid flex-1 bg-slate-50">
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
                            'root_class' => 'ez-grid',
                            'css_file' => '/css/ui-grid.css',
                            'js_files' => [['src' => '/js/basic-js/grid-docs.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-grid-code-wrap',
                            'code_class' => 'ez-grid-code',
                            'copy_class' => 'ez-grid-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderBasicDemo();
                        $this->renderColumns();
                        $this->renderResponsive();
                        $this->renderAutoFit();
                        $this->renderAreas();
                        $this->renderRowSpan();
                        $this->renderAlignment();
                        $this->renderGap();
                        $this->renderNested();
                        $this->renderPlayground();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/js/basic-js/grid-docs.js?v=20261230" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-grid-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-grid-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-grid-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-grid-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Grid</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Docs &bull; Grid
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-grid-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="layout-panel-top" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Grid <span class="ez-grid-gradient-text">Layout</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Membangun tata letak responsif dengan Grid&mdash;pelajari kolom, span, template area,
                                    auto-fit, perataan, hingga playground interaktif lengkap dengan kode siap salin.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-grid" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 12 Materi Grid
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Playground Interaktif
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
        <nav class="ez-grid-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi grid">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-grid-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Coba playground di bagian bawah untuk mengubah kolom, gap, dan jumlah item secara langsung.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa Itu Grid?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        CSS Grid Layout adalah sistem tata letak dua dimensi yang sangat kuat untuk web. Dengan Grid, Anda dapat
                        mendefinisikan baris dan kolom secara eksplisit, lalu menempatkan item-item ke dalam sel atau area grid
                        yang Anda inginkan. Ini berbeda dengan Flexbox yang lebih berfokus pada satu dimensi (baris atau kolom saja).
                        Grid sangat ideal untuk tata letak halaman secara keseluruhan atau komponen kompleks yang membutuhkan kontrol
                        posisi dan ukuran yang presisi.
                    </p>
                    <p>
                        Keunggulan utama Grid meliputi kemampuannya untuk membuat tata letak yang responsif dengan mudah,
                        menumpuk item, dan mengatur celah antar item (gap) secara konsisten.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                            <i data-lucide="layout-grid" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">1. Dua dimensi</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Atur baris dan kolom sekaligus untuk tata letak yang presisi.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                            <i data-lucide="monitor-smartphone" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">2. Responsif</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Gunakan breakpoint atau auto-fit agar grid menyesuaikan layar.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                            <i data-lucide="target" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">3. Presisi</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Tempatkan item di area atau baris tertentu dengan mudah.
                        </p>
                    </li>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderBasicDemo(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 01', 'heading-dasar', 'Demo Grid Sederhana', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/grid-template-columns'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3" role="group" aria-label="Demo grid sederhana">
                        <div class="flex h-24 items-center justify-center rounded-lg bg-blue-500 p-6 text-white shadow">Item 1</div>
                        <div class="flex h-24 items-center justify-center rounded-lg bg-green-500 p-6 text-white shadow">Item 2</div>
                        <div class="flex h-24 items-center justify-center rounded-lg bg-red-500 p-6 text-white shadow">Item 3</div>
                        <div class="col-span-1 flex h-24 items-center justify-center rounded-lg bg-purple-500 p-6 text-white shadow md:col-span-2">Item 4 (2 kolom)</div>
                        <div class="flex h-24 items-center justify-center rounded-lg bg-yellow-500 p-6 text-white shadow">Item 5</div>
                    </div>
                    <p class="mt-4 text-sm text-slate-600">
                        Contoh di atas menggunakan kelas Tailwind CSS seperti <code class="ez-grid-inline-code">grid</code>,
                        <code class="ez-grid-inline-code">grid-cols-3</code>, <code class="ez-grid-inline-code">gap-4</code>, dan
                        <code class="ez-grid-inline-code">col-span-2</code> untuk dengan mudah membuat tata letak grid.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-basic', <<<'CODE'
<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
  <div class="h-24 rounded-lg bg-blue-500">Item 1</div>
  <div class="h-24 rounded-lg bg-green-500">Item 2</div>
  <div class="h-24 rounded-lg bg-red-500">Item 3</div>
  <div class="col-span-1 h-24 rounded-lg bg-purple-500 md:col-span-2">Item 4 (2 kolom)</div>
  <div class="h-24 rounded-lg bg-yellow-500">Item 5</div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderColumns(): void
    {
        ?>
        <section id="kolom" class="scroll-mt-28" aria-labelledby="heading-kolom">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 02', 'heading-kolom', 'Kolom & Rentang (Span)', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/grid-column'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-12" role="group" aria-label="Demo 12 kolom dan span">
                        <div class="flex h-16 items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white shadow md:col-span-8">col-span-8</div>
                        <div class="flex h-16 items-center justify-center rounded-lg bg-indigo-600 px-4 text-sm font-semibold text-white shadow md:col-span-4">col-span-4</div>
                        <div class="flex h-16 items-center justify-center rounded-lg bg-sky-500 px-4 text-sm font-semibold text-white shadow md:col-span-3">col-span-3</div>
                        <div class="flex h-16 items-center justify-center rounded-lg bg-teal-500 px-4 text-sm font-semibold text-white shadow md:col-span-3">col-span-3</div>
                        <div class="flex h-16 items-center justify-center rounded-lg bg-emerald-600 px-4 text-sm font-semibold text-white shadow md:col-span-6">col-span-6</div>
                        <div class="flex h-16 items-center justify-center rounded-lg bg-slate-800 px-4 text-sm font-semibold text-white shadow md:col-span-12">col-span-12</div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-columns', <<<'CODE'
<div class="grid grid-cols-1 gap-3 md:grid-cols-12">
  <div class="md:col-span-8">col-span-8</div>
  <div class="md:col-span-4">col-span-4</div>
  <div class="md:col-span-3">col-span-3</div>
  <div class="md:col-span-3">col-span-3</div>
  <div class="md:col-span-6">col-span-6</div>
  <div class="md:col-span-12">col-span-12</div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderResponsive(): void
    {
        ?>
        <section id="responsif" class="scroll-mt-28" aria-labelledby="heading-responsif">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 03', 'heading-responsif', 'Grid Responsif dengan Breakpoint', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/responsive-design'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" role="group" aria-label="Demo grid responsif">
                        <?php foreach ([1, 2, 3, 4] as $index): ?>
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-sm font-bold text-blue-700"><?= $index ?></span>
                                <p class="mt-3 text-sm font-semibold text-slate-900">Kartu <?= $index ?></p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">1 kolom di mobile, 2 di tablet, 4 di desktop.</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-responsive', <<<'CODE'
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <article class="rounded-xl border p-4">Kartu 1</article>
  <article class="rounded-xl border p-4">Kartu 2</article>
  <article class="rounded-xl border p-4">Kartu 3</article>
  <article class="rounded-xl border p-4">Kartu 4</article>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAutoFit(): void
    {
        ?>
        <section id="auto-fit" class="scroll-mt-28" aria-labelledby="heading-auto-fit">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 04', 'heading-auto-fit', 'Auto-fit & minmax', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/repeat'); ?>

                <div class="ez-grid-preview">
                    <div class="ez-grid-auto-demo" role="group" aria-label="Demo auto-fit minmax">
                        <?php foreach ([1, 2, 3, 4] as $index): ?>
                            <div class="flex h-24 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-sm font-semibold text-white shadow">
                                Auto <?= $index ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        <code class="ez-grid-inline-code">auto-fit</code> dengan <code class="ez-grid-inline-code">minmax()</code>
                        membuat kolom menyesuaikan lebar container tanpa perlu breakpoint manual.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-autofit', <<<'CODE'
<div class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(180px,1fr))]">
  <div class="rounded-xl bg-blue-500 p-6 text-white">Auto 1</div>
  <div class="rounded-xl bg-blue-500 p-6 text-white">Auto 2</div>
  <div class="rounded-xl bg-blue-500 p-6 text-white">Auto 3</div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAreas(): void
    {
        ?>
        <section id="area" class="scroll-mt-28" aria-labelledby="heading-area">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 05', 'heading-area', 'Template Area (Holy Grail)', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/grid-template-areas'); ?>

                <div class="ez-grid-preview">
                    <div class="ez-grid-areas-demo" role="group" aria-label="Demo template area">
                        <div class="ez-grid-area-header">Header</div>
                        <div class="ez-grid-area-sidebar">Sidebar</div>
                        <div class="ez-grid-area-main">Main Content</div>
                        <div class="ez-grid-area-aside">Aside</div>
                        <div class="ez-grid-area-footer">Footer</div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-areas', <<<'CODE'
.layout {
  display: grid;
  grid-template-columns: 200px 1fr 200px;
  grid-template-areas:
    "header header header"
    "sidebar main aside"
    "footer footer footer";
  gap: 1rem;
}
.header  { grid-area: header; }
.sidebar { grid-area: sidebar; }
.main    { grid-area: main; }
.aside   { grid-area: aside; }
.footer  { grid-area: footer; }
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderRowSpan(): void
    {
        ?>
        <section id="baris" class="scroll-mt-28" aria-labelledby="heading-baris">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 06', 'heading-baris', 'Row Span & Grid Otomatis', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/grid-row'); ?>

                <div class="ez-grid-preview">
                    <div class="ez-grid-rows-demo" role="group" aria-label="Demo row span">
                        <div class="ez-grid-row-span-2 rounded-xl bg-blue-600 p-4 text-sm font-semibold text-white shadow">Tinggi (2 baris)</div>
                        <div class="rounded-xl bg-slate-200 p-4 text-sm font-semibold text-slate-700">Item 2</div>
                        <div class="rounded-xl bg-slate-200 p-4 text-sm font-semibold text-slate-700">Item 3</div>
                        <div class="rounded-xl bg-slate-200 p-4 text-sm font-semibold text-slate-700">Item 4</div>
                        <div class="rounded-xl bg-slate-200 p-4 text-sm font-semibold text-slate-700">Item 5</div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-rows', <<<'CODE'
<div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:auto-rows-[minmax(84px,auto)]">
  <div class="rounded-xl bg-blue-600 p-4 text-white md:row-span-2">Tinggi (2 baris)</div>
  <div class="rounded-xl bg-slate-200 p-4">Item 2</div>
  <div class="rounded-xl bg-slate-200 p-4">Item 3</div>
  <div class="rounded-xl bg-slate-200 p-4">Item 4</div>
  <div class="rounded-xl bg-slate-200 p-4">Item 5</div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAlignment(): void
    {
        ?>
        <section id="perataan" class="scroll-mt-28" aria-labelledby="heading-perataan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 07', 'heading-perataan', 'Perataan Item & Konten', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/justify-items'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="mb-2 text-xs font-semibold text-slate-500">justify-items-start</p>
                            <div class="ez-grid-align-box justify-items-start">
                                <span class="ez-grid-align-item">A</span>
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="mb-2 text-xs font-semibold text-slate-500">justify-items-center</p>
                            <div class="ez-grid-align-box justify-items-center">
                                <span class="ez-grid-align-item">B</span>
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="mb-2 text-xs font-semibold text-slate-500">justify-items-end</p>
                            <div class="ez-grid-align-box justify-items-end">
                                <span class="ez-grid-align-item">C</span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-align', <<<'CODE'
<div class="grid justify-items-center items-center gap-4">
  <span class="rounded-lg bg-blue-600 px-4 py-2 text-white">B</span>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderGap(): void
    {
        ?>
        <section id="gap" class="scroll-mt-28" aria-labelledby="heading-gap">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 08', 'heading-gap', 'Gap & Celah Grid', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/gap'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-2 gap-x-8 gap-y-2" role="group" aria-label="Demo gap">
                        <?php for ($index = 1; $index <= 6; $index++): ?>
                            <div class="rounded-lg bg-white px-4 py-3 text-center text-sm font-semibold text-slate-700 shadow ring-1 ring-slate-200">
                                Item <?= $index ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        <code class="ez-grid-inline-code">gap-x-8</code> mengatur celah horizontal (2rem) dan
                        <code class="ez-grid-inline-code">gap-y-2</code> celah vertikal (0.5rem).
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-gap', <<<'CODE'
<div class="grid grid-cols-2 gap-x-8 gap-y-2">
  <div>Item 1</div>
  <div>Item 2</div>
  <div>Item 3</div>
  <div>Item 4</div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderNested(): void
    {
        ?>
        <section id="nested" class="scroll-mt-28" aria-labelledby="heading-nested">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 09', 'heading-nested', 'Nested Grid', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-xl bg-blue-600 p-4 text-sm font-semibold text-white shadow">Item Luar 1</div>
                        <div class="rounded-xl bg-slate-100 p-4 ring-1 ring-slate-200">
                            <p class="mb-3 text-xs font-semibold text-slate-500">Grid di dalam item</p>
                            <div class="grid grid-cols-2 gap-2">
                                <span class="flex h-14 items-center justify-center rounded-lg bg-indigo-600 text-xs font-semibold text-white">A</span>
                                <span class="flex h-14 items-center justify-center rounded-lg bg-sky-500 text-xs font-semibold text-white">B</span>
                                <span class="flex h-14 items-center justify-center rounded-lg bg-teal-500 text-xs font-semibold text-white">C</span>
                                <span class="flex h-14 items-center justify-center rounded-lg bg-emerald-600 text-xs font-semibold text-white">D</span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-nested', <<<'CODE'
<div class="grid grid-cols-2 gap-4">
  <div class="bg-blue-600 p-4 text-white">Item Luar 1</div>
  <div class="grid grid-cols-2 gap-2">
    <span class="bg-indigo-600 p-3 text-white">A</span>
    <span class="bg-sky-500 p-3 text-white">B</span>
    <span class="bg-teal-500 p-3 text-white">C</span>
    <span class="bg-emerald-600 p-3 text-white">D</span>
  </div>
</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPlayground(): void
    {
        ?>
        <section id="interaktif" class="scroll-mt-28" aria-labelledby="heading-interaktif">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Materi 10', 'heading-interaktif', 'Playground Grid Interaktif', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/grid-template-columns'); ?>

                <div class="ez-grid-preview">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <label class="ez-grid-control" for="playground-cols">
                            <span class="text-xs font-semibold text-slate-600">Kolom: <output id="playground-cols-value" for="playground-cols">3</output></span>
                            <input id="playground-cols" type="range" min="1" max="6" step="1" value="3" class="w-full accent-blue-600">
                        </label>
                        <label class="ez-grid-control" for="playground-gap">
                            <span class="text-xs font-semibold text-slate-600">Gap: <output id="playground-gap-value" for="playground-gap">16px</output></span>
                            <input id="playground-gap" type="range" min="0" max="8" step="1" value="4" class="w-full accent-blue-600">
                        </label>
                        <label class="ez-grid-control" for="playground-items">
                            <span class="text-xs font-semibold text-slate-600">Jumlah Item: <output id="playground-items-value" for="playground-items">6</output></span>
                            <input id="playground-items" type="range" min="1" max="12" step="1" value="6" class="w-full accent-blue-600">
                        </label>
                    </div>

                    <div id="playground-preview" class="ez-grid-playground mt-5" aria-live="polite"></div>
                </div>

                <?php $this->renderCodeBlock('code-playground', <<<'CODE'
<div class="grid grid-cols-3 gap-4">
  <div>Item 1</div>
  <div>Item 2</div>
  <div>Item 3</div>
  <div>Item 4</div>
  <div>Item 5</div>
  <div>Item 6</div>
</div>
CODE); ?>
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
                        Pelajari sumber resmi berikut untuk memahami CSS Grid Layout, template area, utilitas Tailwind CSS,
                        dan spesifikasi W3C.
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
        <header class="ez-grid-card-head">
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
        <div class="ez-grid-code-wrap">
            <button type="button" class="ez-grid-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-grid-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new GridPage())->render();
