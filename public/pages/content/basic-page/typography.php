<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class TypographyPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#font-family', 'icon' => 'type', 'label' => 'Font Family'],
        ['href' => '#type-scale', 'icon' => 'heading', 'label' => 'Skala Tipografi'],
        ['href' => '#font-weight', 'icon' => 'bold', 'label' => 'Ketebalan Font'],
        ['href' => '#spacing', 'icon' => 'move-vertical', 'label' => 'Spasi & Jarak'],
        ['href' => '#paragraphs', 'icon' => 'align-left', 'label' => 'Paragraf'],
        ['href' => '#alignments', 'icon' => 'align-center', 'label' => 'Perataan'],
        ['href' => '#states', 'icon' => 'highlighter', 'label' => 'Gaya Teks'],
        ['href' => '#lists', 'icon' => 'list', 'label' => 'Daftar'],
        ['href' => '#transform', 'icon' => 'case-sensitive', 'label' => 'Transformasi Teks'],
        ['href' => '#dropcaps', 'icon' => 'a-large-small', 'label' => 'Drop Caps'],
        ['href' => '#blockquotes', 'icon' => 'quote', 'label' => 'Blockquotes'],
        ['href' => '#dokumentasi', 'icon' => 'book-open', 'label' => 'Dokumentasi Resmi'],
    ];

    private const TYPE_SCALE = [
        ['class' => 'text-5xl', 'name' => 'Display', 'size' => '48px', 'leading' => '1', 'weight' => '700', 'preview' => 'font-bold tracking-tight'],
        ['class' => 'text-4xl', 'name' => 'Heading 1', 'size' => '36px', 'leading' => '1.1', 'weight' => '700', 'preview' => 'font-bold tracking-tight'],
        ['class' => 'text-3xl', 'name' => 'Heading 2', 'size' => '30px', 'leading' => '1.2', 'weight' => '700', 'preview' => 'font-bold tracking-tight'],
        ['class' => 'text-2xl', 'name' => 'Heading 3', 'size' => '24px', 'leading' => '1.3', 'weight' => '600', 'preview' => 'font-semibold tracking-tight'],
        ['class' => 'text-xl', 'name' => 'Heading 4', 'size' => '20px', 'leading' => '1.4', 'weight' => '600', 'preview' => 'font-semibold'],
        ['class' => 'text-lg', 'name' => 'Body Large', 'size' => '18px', 'leading' => '1.75', 'weight' => '400', 'preview' => 'text-slate-600'],
        ['class' => 'text-base', 'name' => 'Body', 'size' => '16px', 'leading' => '1.75', 'weight' => '400', 'preview' => 'text-slate-600'],
        ['class' => 'text-sm', 'name' => 'Body Small', 'size' => '14px', 'leading' => '1.6', 'weight' => '400', 'preview' => 'text-slate-600'],
        ['class' => 'text-xs', 'name' => 'Caption', 'size' => '12px', 'leading' => '1.5', 'weight' => '500', 'preview' => 'text-slate-500'],
    ];

    private const FONT_WEIGHTS = [
        ['class' => 'font-thin', 'value' => '100', 'name' => 'Thin'],
        ['class' => 'font-light', 'value' => '300', 'name' => 'Light'],
        ['class' => 'font-normal', 'value' => '400', 'name' => 'Normal'],
        ['class' => 'font-medium', 'value' => '500', 'name' => 'Medium'],
        ['class' => 'font-semibold', 'value' => '600', 'name' => 'Semibold'],
        ['class' => 'font-bold', 'value' => '700', 'name' => 'Bold'],
        ['class' => 'font-extrabold', 'value' => '800', 'name' => 'Extrabold'],
        ['class' => 'font-black', 'value' => '900', 'name' => 'Black'],
    ];

    private const ALIGNMENTS = [
        [
            'title' => 'Rata Kiri (Default)',
            'class' => 'text-left',
            'text' => 'Setiap elemen desain harus memiliki tujuan yang jelas dan ditempatkan secara strategis untuk menciptakan pengalaman pengguna yang kohesif dan intuitif.',
        ],
        [
            'title' => 'Rata Tengah',
            'class' => 'text-center',
            'text' => 'Setiap elemen desain harus memiliki tujuan yang jelas dan ditempatkan secara strategis untuk menciptakan pengalaman pengguna yang kohesif dan intuitif.',
        ],
        [
            'title' => 'Rata Kanan',
            'class' => 'text-right',
            'text' => 'Setiap elemen desain harus memiliki tujuan yang jelas dan ditempatkan secara strategis untuk menciptakan pengalaman pengguna yang kohesif dan intuitif.',
        ],
        [
            'title' => 'Rata Kiri-Kanan (Justify)',
            'class' => 'text-justify',
            'text' => 'Setiap elemen desain harus memiliki tujuan yang jelas dan ditempatkan secara strategis untuk menciptakan pengalaman pengguna yang kohesif dan intuitif. Tata letak yang baik akan memandu mata pengguna secara alami.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Inter',
            'url' => 'https://rsms.me/inter/',
            'domain' => 'rsms.me/inter',
            'description' => 'Situs resmi font Inter: fitur variable font, OpenType, dan panduan implementasi.',
            'icon' => 'type',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'Tailwind CSS — Font Size',
            'url' => 'https://tailwindcss.com/docs/font-size',
            'domain' => 'tailwindcss.com/docs/font-size',
            'description' => 'Skala ukuran teks, line-height bawaan, dan cara kustomisasi tema tipografi.',
            'icon' => 'wind',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN Web Docs — Text Styling',
            'url' => 'https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Text_styling',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dasar styling teks: font, alignment, decoration, dan praktik aksesibilitas.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'W3C CSS Text Module Level 3',
            'url' => 'https://www.w3.org/TR/css-text-3/',
            'domain' => 'w3.org/TR/css-text-3',
            'description' => 'Spesifikasi resmi CSS untuk properti teks: spacing, wrapping, dan alignment.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-typography flex-1 bg-slate-50">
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
                            'root_class' => 'ez-typography',
                            'css_file' => '/css/ui-typography.css',
                            'js_files' => [['src' => '/js/basic-js/typography-docs.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-typo-code-wrap',
                            'code_class' => 'ez-typo-code',
                            'copy_class' => 'ez-typo-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderFontFamily();
                        $this->renderTypeScale();
                        $this->renderFontWeights();
                        $this->renderSpacing();
                        $this->renderParagraphs();
                        $this->renderAlignments();
                        $this->renderTextStates();
                        $this->renderLists();
                        $this->renderTransformations();
                        $this->renderDropCaps();
                        $this->renderBlockquotes();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/js/basic-js/typography-docs.js?v=20261230" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-typo-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-typo-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-typo-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-typo-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tipografi</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Docs &bull; Tipografi
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-typo-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="type" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Tipografi <span class="ez-typo-gradient-text">(Typography)</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Referensi lengkap gaya teks EazZy UI&mdash;mulai dari font family, skala ukuran,
                                    ketebalan, perataan, hingga drop caps&mdash;dilengkapi contoh siap salin dan
                                    tautan dokumentasi resmi.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="type" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Font Inter Variable
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="heading" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> 13 Kategori Gaya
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
        <nav class="ez-typo-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi tipografi">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-typo-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Gunakan tombol <span class="font-semibold">Salin</span> pada blok kode untuk menyalin
                    contoh markup langsung ke proyek Anda.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tipografi?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Tipografi adalah seni dan teknik mengatur jenis huruf untuk membuat bahasa tertulis terbaca,
                        mudah dibaca, dan menarik secara visual. Ini melibatkan pemilihan jenis huruf, ukuran font,
                        spasi baris (<code class="ez-typo-inline-code">line-height</code>), spasi huruf
                        (<code class="ez-typo-inline-code">letter-spacing</code>), dan penempatan teks pada halaman.
                        Dalam desain web, tipografi yang baik sangat penting untuk pengalaman pengguna karena sebagian
                        besar informasi disampaikan melalui teks.
                    </p>
                    <p>
                        Tujuan utama tipografi adalah mengoptimalkan keterbacaan dan daya tarik visual teks sehingga
                        pesan dapat disampaikan secara efektif kepada pembaca. Dengan mengelola elemen tipografi, kita
                        dapat menciptakan hierarki visual, menyorot informasi penting, dan membangun identitas merek
                        yang kuat.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                            <i data-lucide="type" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">1. Font konsisten</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Seluruh halaman memakai font Inter Variable agar tampilan seragam di semua perangkat.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                            <i data-lucide="heading" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">2. Hierarki jelas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Gunakan skala heading dan body yang konsisten untuk memandu mata pembaca.
                        </p>
                    </li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                            <i data-lucide="check-circle" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-900">3. Keterbacaan</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Jaga kontras warna dan panjang baris agar teks nyaman dibaca di berbagai ukuran layar.
                        </p>
                    </li>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderFontFamily(): void
    {
        ?>
        <section id="font-family" class="scroll-mt-28" aria-labelledby="heading-font-family">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 01', 'heading-font-family', 'Font Family', 'Inter Variable', 'https://rsms.me/inter/'); ?>

                <div class="ez-typo-preview space-y-6">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 md:p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Inter Variable &mdash; Primary</p>
                        <p class="mt-2 break-words text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                            ABCDEFGHIJKLMNOPQRSTUVWXYZ
                        </p>
                        <p class="mt-1 break-words text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                            abcdefghijklmnopqrstuvwxyz
                        </p>
                        <p class="mt-2 text-xl text-slate-600">0123456789 &amp; @#$%?!&mdash;( ) [ ] { }</p>
                    </div>

                    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-slate-200 p-5">
                            <dt class="text-sm font-semibold text-slate-900">Primary</dt>
                            <dd class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                <code class="ez-typo-inline-code">Inter</code> &mdash; di-host sendiri (self-host) dengan dukungan bobot 100&ndash;900.
                            </dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 p-5">
                            <dt class="text-sm font-semibold text-slate-900">Fallback Stack</dt>
                            <dd class="mt-1.5 break-words text-sm leading-relaxed text-slate-600">
                                <code class="ez-typo-inline-code">Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif</code>
                            </dd>
                        </div>
                    </dl>
                </div>

                <?php $this->renderCodeBlock('code-font-family', <<<'CODE'
<p class="font-sans text-base leading-relaxed text-slate-700">
  Teks menggunakan font Inter Variable.
</p>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTypeScale(): void
    {
        ?>
        <section id="type-scale" class="scroll-mt-28" aria-labelledby="heading-type-scale">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 02', 'heading-type-scale', 'Skala Tipografi', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/font-size'); ?>

                <div class="ez-typo-preview">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left text-sm">
                            <caption class="sr-only">Skala ukuran teks Tailwind CSS yang dipakai EazZy UI</caption>
                            <thead>
                                <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                    <th scope="col" class="pb-3 pr-4 font-semibold">Contoh</th>
                                    <th scope="col" class="pb-3 pr-4 font-semibold">Kelas</th>
                                    <th scope="col" class="pb-3 pr-4 font-semibold">Ukuran</th>
                                    <th scope="col" class="pb-3 font-semibold">Line Height &middot; Weight</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach (self::TYPE_SCALE as $row): ?>
                                    <tr>
                                        <td class="py-3 pr-4">
                                            <span class="<?= self::e($row['class']) ?> <?= self::e($row['preview']) ?> block whitespace-nowrap text-slate-900"><?= self::e($row['name']) ?></span>
                                        </td>
                                        <td class="py-3 pr-4">
                                            <code class="ez-typo-inline-code"><?= self::e($row['class']) ?></code>
                                        </td>
                                        <td class="whitespace-nowrap py-3 pr-4 text-slate-500"><?= self::e($row['size']) ?></td>
                                        <td class="whitespace-nowrap py-3 text-slate-500"><?= self::e($row['leading']) ?> &middot; <?= self::e($row['weight']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-type-scale', <<<'CODE'
<h1 class="text-4xl font-bold tracking-tight text-slate-900">Heading 1</h1>
<h2 class="text-3xl font-bold tracking-tight text-slate-900">Heading 2</h2>
<h3 class="text-2xl font-semibold text-slate-900">Heading 3</h3>
<p class="text-base leading-relaxed text-slate-600">Body text.</p>
<p class="text-sm text-slate-500">Keterangan kecil.</p>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFontWeights(): void
    {
        ?>
        <section id="font-weight" class="scroll-mt-28" aria-labelledby="heading-font-weight">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 03', 'heading-font-weight', 'Ketebalan Font', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/font-weight'); ?>

                <div class="ez-typo-preview">
                    <ul class="divide-y divide-slate-100">
                        <?php foreach (self::FONT_WEIGHTS as $weight): ?>
                            <li class="flex flex-col gap-1 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                                <p class="<?= self::e($weight['class']) ?> text-lg text-slate-900 sm:text-xl">
                                    Tipografi yang baik memudahkan pembaca memahami pesan.
                                </p>
                                <p class="flex shrink-0 items-center gap-3 text-xs text-slate-500">
                                    <span class="font-semibold text-slate-700"><?= self::e($weight['name']) ?></span>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 font-mono"><?= self::e($weight['value']) ?></span>
                                    <code class="ez-typo-inline-code"><?= self::e($weight['class']) ?></code>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php $this->renderCodeBlock('code-font-weight', <<<'CODE'
<p class="font-light">Light 300</p>
<p class="font-normal">Normal 400</p>
<p class="font-semibold">Semibold 600</p>
<p class="font-bold">Bold 700</p>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSpacing(): void
    {
        ?>
        <section id="spacing" class="scroll-mt-28" aria-labelledby="heading-spacing">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 04', 'heading-spacing', 'Spasi & Jarak', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/line-height'); ?>

                <div class="ez-typo-preview grid grid-cols-1 gap-8 md:grid-cols-2">
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">Line Height</h3>
                        <dl class="space-y-3 text-sm text-slate-600">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">leading-tight</code></dt>
                                <dd class="leading-tight">Spasi baris rapat cocok untuk heading agar blok judul terasa padat dan kuat.</dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">leading-normal</code></dt>
                                <dd class="leading-normal">Spasi baris normal seimbang untuk teks antarmuka dan label komponen.</dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">leading-relaxed</code></dt>
                                <dd class="leading-relaxed">Spasi baris longgar memberi ruang napas pada paragraf bacaan panjang.</dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">Letter Spacing</h3>
                        <dl class="space-y-3 text-sm text-slate-600">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">tracking-tight</code></dt>
                                <dd class="tracking-tight">Rapat untuk heading berukuran besar.</dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">tracking-normal</code></dt>
                                <dd class="tracking-normal">Jarak huruf normal untuk teks umum.</dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 p-4">
                                <dt class="mb-1 font-semibold text-slate-800"><code class="ez-typo-inline-code">tracking-widest</code></dt>
                                <dd class="tracking-widest">Renggang untuk label huruf kapital.</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderParagraphs(): void
    {
        ?>
        <section id="paragraphs" class="scroll-mt-28" aria-labelledby="heading-paragraphs">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 05', 'heading-paragraphs', 'Paragraphs', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/line-height'); ?>

                <div class="ez-typo-preview space-y-4 text-base leading-relaxed text-slate-700 md:text-lg">
                    <p>
                        Ini adalah contoh paragraf standar. Teknologi terus berkembang dengan pesat, membawa perubahan
                        signifikan dalam berbagai aspek kehidupan manusia. Dari cara kita berkomunikasi hingga bekerja,
                        inovasi digital telah membuka peluang baru yang tak terbayangkan sebelumnya.
                    </p>
                    <p>
                        Paragraf kedua untuk menunjukkan spasi antar paragraf. Adaptasi terhadap kemajuan ini menjadi
                        kunci untuk tetap relevan di era modern. Oleh karena itu, pemahaman mendasar tentang konsep
                        teknologi dan kemampuan untuk belajar secara berkelanjutan sangatlah penting bagi setiap individu.
                    </p>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderAlignments(): void
    {
        ?>
        <section id="alignments" class="scroll-mt-28" aria-labelledby="heading-alignments">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 06', 'heading-alignments', 'Alignments', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/text-align'); ?>

                <div class="ez-typo-preview">
                    <ul class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <?php foreach (self::ALIGNMENTS as $alignment): ?>
                            <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="mb-2 text-sm font-semibold text-slate-800"><?= self::e($alignment['title']) ?></h3>
                                <p class="<?= self::e($alignment['class']) ?> text-base text-slate-600">
                                    <?= self::e($alignment['text']) ?>
                                </p>
                                <p class="mt-3 text-xs text-slate-400"><code class="ez-typo-inline-code"><?= self::e($alignment['class']) ?></code></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php $this->renderCodeBlock('code-alignments', <<<'CODE'
<p class="text-left">Rata kiri (default)</p>
<p class="text-center">Rata tengah</p>
<p class="text-right">Rata kanan</p>
<p class="text-justify">Rata kiri-kanan untuk paragraf panjang.</p>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTextStates(): void
    {
        ?>
        <section id="states" class="scroll-mt-28" aria-labelledby="heading-states">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 07', 'heading-states', 'Text States', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/color'); ?>

                <div class="ez-typo-preview space-y-3 text-base leading-relaxed text-slate-700 md:text-lg">
                    <p>
                        Anda dapat menekankan teks dengan berbagai cara. Ini adalah contoh
                        <a href="#" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">sebuah link (biru)</a>.
                    </p>
                    <p>
                        Gunakan warna untuk status, seperti <span class="font-semibold text-green-700">teks sukses (hijau)</span>
                        atau <span class="font-semibold text-red-700">teks error (merah)</span>.
                    </p>
                    <p>
                        Anda juga bisa <mark class="rounded-md bg-blue-100 px-2 py-1 text-blue-800">menyorot teks</mark>
                        untuk menarik perhatian, atau <mark class="rounded-md bg-green-100 px-2 py-1 text-green-800">dengan warna lain</mark>.
                    </p>
                    <p>
                        Gaya standar seperti <strong>tebal (bold)</strong>, <em>miring (italic)</em>, <s>dicoret</s>,
                        dan <u>garis bawah</u> juga tersedia. Gunakan <code class="ez-typo-inline-code">code</code> untuk
                        nama kelas, atau <kbd class="rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">Ctrl</kbd>
                        + <kbd class="rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-700">K</kbd>
                        untuk pintasan papan tik.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-states', <<<'CODE'
<a href="#" class="font-semibold text-blue-600 hover:underline">Tautan</a>
<span class="font-semibold text-green-700">Sukses</span>
<span class="font-semibold text-red-700">Error</span>
<mark class="rounded-md bg-blue-100 px-2 py-1 text-blue-800">Sorotan</mark>
<strong>Tebal</strong> <em>Miring</em> <s>Coret</s> <u>Garis bawah</u>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLists(): void
    {
        ?>
        <section id="lists" class="scroll-mt-28" aria-labelledby="heading-lists">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 08', 'heading-lists', 'Daftar (Lists)', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/list-style-type'); ?>

                <div class="ez-typo-preview grid grid-cols-1 gap-8 md:grid-cols-3">
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">Unordered List</h3>
                        <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                            <li>Desain yang konsisten</li>
                            <li>Struktur konten jelas</li>
                            <li>Mudah dirawat</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">Ordered List</h3>
                        <ol class="list-decimal space-y-1.5 pl-5 text-sm leading-relaxed text-slate-600">
                            <li>Pilih komponen</li>
                            <li>Salin kode markup</li>
                            <li>Tempel di halaman PHP</li>
                        </ol>
                    </div>
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">Description List</h3>
                        <dl class="space-y-2 text-sm leading-relaxed">
                            <div>
                                <dt class="font-semibold text-slate-800">Heading</dt>
                                <dd class="text-slate-600">Pembuka bagian konten.</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-slate-800">Body</dt>
                                <dd class="text-slate-600">Isi utama yang mudah dibaca.</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderTransformations(): void
    {
        ?>
        <section id="transform" class="scroll-mt-28" aria-labelledby="heading-transform">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 09', 'heading-transform', 'Transformasi Teks', 'Dokumentasi Tailwind', 'https://tailwindcss.com/docs/text-transform'); ?>

                <div class="ez-typo-preview">
                    <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">uppercase</code></p>
                            <p class="mt-2 text-sm font-medium uppercase text-slate-800">Desain intuitif, pengembangan cepat</p>
                        </li>
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">lowercase</code></p>
                            <p class="mt-2 text-sm font-medium lowercase text-slate-800">Desain intuitif, pengembangan cepat</p>
                        </li>
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">capitalize</code></p>
                            <p class="mt-2 text-sm font-medium capitalize text-slate-800">desain intuitif, pengembangan cepat</p>
                        </li>
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">underline</code></p>
                            <p class="mt-2 text-sm font-medium text-blue-600 underline">Tautan dengan garis bawah</p>
                        </li>
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">line-through</code></p>
                            <p class="mt-2 text-sm font-medium text-slate-500 line-through">Rp150.000</p>
                        </li>
                        <li class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400"><code class="ez-typo-inline-code">truncate</code></p>
                            <p class="mt-2 truncate text-sm font-medium text-slate-800">Kalimat yang sangat panjang akan dipotong dengan elipsis bila ruang tidak cukup.</p>
                        </li>
                    </ul>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderDropCaps(): void
    {
        ?>
        <section id="dropcaps" class="scroll-mt-28" aria-labelledby="heading-dropcaps">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 10', 'heading-dropcaps', 'Drop Caps', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/CSS/initial-letter'); ?>

                <div class="ez-typo-preview space-y-8">
                    <div>
                        <h3 class="mb-4 text-base font-semibold text-slate-700">Gaya Berbingkai</h3>
                        <ul class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <li class="rounded-xl border border-slate-200 p-6">
                                <p class="text-base leading-relaxed text-slate-700">
                                    <span class="drop-cap-framed blue">G</span>aya ini memberikan sentuhan dekoratif.
                                    Perataan yang presisi dicapai dengan mengatur <code class="ez-typo-inline-code">line-height</code>
                                    dan <code class="ez-typo-inline-code">margin</code> secara cermat.
                                </p>
                            </li>
                            <li class="rounded-xl border border-slate-200 p-6">
                                <p class="text-base leading-relaxed text-slate-700">
                                    <span class="drop-cap-framed green">V</span>ariasi warna hijau pada gaya berbingkai
                                    menunjukkan konsistensi tema dan memberikan nuansa yang lebih segar dan positif.
                                </p>
                            </li>
                            <li class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                                <p class="text-base leading-relaxed text-slate-300">
                                    <span class="drop-cap-framed dark">D</span>iterapkan pada tema gelap, gaya ini
                                    memberikan kesan yang kuat, modern, dan sangat terbaca dengan kontras yang tinggi.
                                </p>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-4 text-base font-semibold text-slate-700">Gaya Lainnya</h3>
                        <ul class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <li class="rounded-xl border border-slate-200 p-6">
                                <h4 class="mb-2 text-sm font-semibold text-slate-800">Modern (initial-letter)</h4>
                                <p class="text-base leading-relaxed text-slate-700">
                                    <span class="drop-cap-initial">M</span>enggunakan properti CSS
                                    <code class="ez-typo-inline-code">initial-letter</code> adalah cara paling modern dan
                                    akurat untuk membuat drop cap. Desain yang baik selalu dimulai dari pemahaman mendalam
                                    terhadap kebutuhan pengguna.
                                </p>
                            </li>
                            <li class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                                <h4 class="mb-2 text-sm font-semibold text-white">Elegan (Lingkaran Gelap)</h4>
                                <p class="text-base leading-relaxed text-slate-300">
                                    <span class="drop-cap-circle-dark">E</span>legan dan formal, drop cap dengan latar
                                    belakang pada tema gelap memberikan nuansa premium. Tipografi yang dipilih dengan baik
                                    adalah fondasi dari semua komunikasi visual yang efektif.
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dropcaps', <<<'CODE'
<p class="text-base leading-relaxed">
  <span class="drop-cap-framed blue">G</span>aya drop cap berbingkai.
</p>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderBlockquotes(): void
    {
        ?>
        <section id="blockquotes" class="scroll-mt-28" aria-labelledby="heading-blockquotes">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Komponen 11', 'heading-blockquotes', 'Blockquotes', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/blockquote'); ?>

                <div class="ez-typo-preview space-y-5">
                    <figure class="relative rounded-xl border-l-4 border-blue-500 bg-blue-50 p-6 shadow-sm md:p-8">
                        <i data-lucide="quote" class="absolute right-4 top-4 h-10 w-10 text-blue-200 opacity-60" aria-hidden="true"></i>
                        <blockquote class="text-base italic leading-relaxed text-blue-900 md:text-lg">
                            <p>&ldquo;Desain yang bagus adalah membuat produk dapat dipahami dan berguna. Desain yang hebat adalah membuatnya juga menyenangkan untuk digunakan.&rdquo;</p>
                        </blockquote>
                        <figcaption class="mt-3 text-right text-sm font-semibold not-italic text-blue-700">&mdash; Joshua Porter</figcaption>
                    </figure>

                    <figure class="relative rounded-xl border-l-4 border-green-500 bg-green-50 p-6 shadow-sm md:p-8">
                        <i data-lucide="quote" class="absolute right-4 top-4 h-10 w-10 text-green-200 opacity-60" aria-hidden="true"></i>
                        <blockquote class="text-base italic leading-relaxed text-green-900 md:text-lg">
                            <p>&ldquo;Kesederhanaan adalah sofistikasi tertinggi. Mencapai titik di mana tidak ada lagi yang bisa diambil adalah tujuan dari desain yang baik.&rdquo;</p>
                        </blockquote>
                        <figcaption class="mt-3 text-right text-sm font-semibold not-italic text-green-700">&mdash; Leonardo da Vinci</figcaption>
                    </figure>

                    <figure class="relative rounded-xl border-l-4 border-slate-600 bg-slate-100 p-6 shadow-sm md:p-8">
                        <i data-lucide="quote" class="absolute right-4 top-4 h-10 w-10 text-slate-400 opacity-60" aria-hidden="true"></i>
                        <blockquote class="text-base italic leading-relaxed text-slate-900 md:text-lg">
                            <p>&ldquo;Orang mengabaikan desain yang mengabaikan orang. Fokus pada pengguna dan semua hal lain akan mengikuti.&rdquo;</p>
                        </blockquote>
                        <figcaption class="mt-3 text-right text-sm font-semibold not-italic text-slate-500">&mdash; Frank Chimero</figcaption>
                    </figure>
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
                        Pelajari sumber resmi berikut untuk memahami standar tipografi web, utilitas Tailwind CSS,
                        dan spesifikasi CSS yang dipakai EazZy UI.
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
                    masing-masing sumber. Halaman Tipografi ini adalah dokumentasi visual EazZy UI untuk referensi internal tim.
                </p>
            </article>
        </section>
        <?php
    }

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $docLabel, string $docUrl): void
    {
        ?>
        <header class="ez-typo-card-head">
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
        <div class="ez-typo-code-wrap">
            <button type="button" class="ez-typo-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-typo-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TypographyPage())->render();
