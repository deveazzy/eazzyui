<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class TomSelectPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'mouse-pointer-click', 'label' => 'Dasar'],
        ['href' => '#tagging', 'icon' => 'tags', 'label' => 'Tagging'],
        ['href' => '#multiple', 'icon' => 'list-checks', 'label' => 'Multi-Select'],
        ['href' => '#pencarian', 'icon' => 'search', 'label' => 'Pencarian'],
        ['href' => '#grup', 'icon' => 'folders', 'label' => 'Grup Opsi'],
        ['href' => '#plugin', 'icon' => 'puzzle', 'label' => 'Plugin'],
        ['href' => '#checkbox', 'icon' => 'square-check', 'label' => 'Checkbox'],
        ['href' => '#dragdrop', 'icon' => 'grip-vertical', 'label' => 'Drag & Drop'],
        ['href' => '#form', 'icon' => 'clipboard-check', 'label' => 'Formulir'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#konfigurasi', 'icon' => 'sliders-horizontal', 'label' => 'Konfigurasi'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#panduan', 'icon' => 'lightbulb', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'search',
            'title' => 'Pencarian & Filter Cepat',
            'text' => 'Temukan opsi dengan mengetik langsung di kontrol, lengkap dengan sorotan kata kunci dan navigasi keyboard.',
        ],
        [
            'icon' => 'tags',
            'title' => 'Multi-Select & Tagging',
            'text' => 'Pilih banyak nilai sekaligus, batasi jumlah pilihan, dan buat tag baru langsung dari input.',
        ],
        [
            'icon' => 'puzzle',
            'title' => 'Plugin Modular',
            'text' => 'Aktifkan plugin bawaan seperti checkbox, drag & drop, tombol hapus, dan header dropdown sesuai kebutuhan.',
        ],
    ];

    private const PLUGINS = [
        'caret_position',
        'change_listener',
        'checkbox_options',
        'clear_button',
        'drag_drop',
        'dropdown_header',
        'dropdown_input',
        'input_autogrow',
        'no_active_items',
        'no_backspace_delete',
        'optgroup_columns',
        'remove_button',
        'restore_on_backspace',
        'virtual_scroll',
    ];

    private const BENEFITS = [
        [
            'icon' => 'search',
            'color' => 'text-blue-500',
            'title' => 'Pemilihan Cepat dengan Pencarian',
            'text' => 'Pengguna dapat mengetik untuk menyaring opsi, sehingga daftar pilihan yang panjang tetap mudah dicari tanpa menggulir berlebihan.',
        ],
        [
            'icon' => 'tags',
            'color' => 'text-sky-500',
            'title' => 'Mendukung Banyak Pilihan dan Tag',
            'text' => 'Pilih beberapa nilai sekaligus atau buat tag baru langsung dari input, cocok untuk kategori, keterampilan, dan label artikel.',
        ],
        [
            'icon' => 'puzzle',
            'color' => 'text-amber-500',
            'title' => 'Fitur Tambahan Sesuai Kebutuhan',
            'text' => 'Plugin bawaan seperti checkbox, tombol hapus, grup opsi, dan drag & drop dapat diaktifkan tanpa menulis ulang komponen dari awal.',
        ],
        [
            'icon' => 'keyboard',
            'color' => 'text-emerald-500',
            'title' => 'Ramah Keyboard dan Layar Kecil',
            'text' => 'Navigasi keyboard, pencarian bawaan, serta tata letak responsif membuat formulir nyaman digunakan di desktop maupun ponsel.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'shield-check',
            'title' => 'Muat vendor sekali dengan defer',
            'text' => 'Sertakan tom-select.complete.min.js satu kali dengan atribut defer, lalu periksa window.TomSelect sebelum inisialisasi.',
        ],
        [
            'icon' => 'puzzle',
            'title' => 'Pilih plugin sesuai kebutuhan',
            'text' => 'Gunakan hanya plugin yang benar-benar dipakai agar berkas tetap ringan dan perilaku input mudah diprediksi.',
        ],
        [
            'icon' => 'database',
            'title' => 'Sinkronkan opsi dengan data asli',
            'text' => 'Saat bahasa atau data berubah, perbarui label opsi dan placeholder melalui locale lalu bangun ulang instance.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Perhatikan aksesibilitas & performa',
            'text' => 'Pertahankan label, aria-label, dan atribut name pada elemen asli, serta batasi jumlah opsi untuk dropdown besar.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Tom Select — Situs Resmi',
            'url' => 'https://tom-select.js.org/',
            'domain' => 'tom-select.js.org',
            'description' => 'Halaman utama Tom Select dengan ringkasan fitur, tautan cepat, dan contoh penggunaan.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Tom Select — Dokumentasi',
            'url' => 'https://tom-select.js.org/docs/',
            'domain' => 'tom-select.js.org/docs',
            'description' => 'Panduan instalasi, opsi konfigurasi, method, event, dan struktur data Tom Select.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'Tom Select — Katalog Plugin',
            'url' => 'https://tom-select.js.org/plugins/',
            'domain' => 'tom-select.js.org/plugins',
            'description' => 'Daftar lengkap plugin bawaan beserta deskripsi singkat dan contoh penggunaannya.',
            'icon' => 'puzzle',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Tom Select — Dokumentasi Plugin',
            'url' => 'https://tom-select.js.org/docs/plugins/',
            'domain' => 'tom-select.js.org/docs/plugins',
            'description' => 'Cara mengaktifkan plugin, mengatur opsinya, dan menulis plugin kustom untuk Tom Select.',
            'icon' => 'puzzle',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'Tom Select — Contoh Penggunaan',
            'url' => 'https://tom-select.js.org/examples/',
            'domain' => 'tom-select.js.org/examples',
            'description' => 'Kumpulan contoh resmi mulai dari select dasar, multi-select, hingga plugin lanjutan.',
            'icon' => 'app-window',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'Tom Select — Repositori GitHub',
            'url' => 'https://github.com/orchidjs/tom-select',
            'domain' => 'github.com/orchidjs/tom-select',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi untuk pustaka Tom Select.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Tom Select — README & Panduan Cepat',
            'url' => 'https://github.com/orchidjs/tom-select/blob/master/README.md',
            'domain' => 'github.com/orchidjs/tom-select',
            'description' => 'Ringkasan pemasangan, contoh dasar, opsi penting, dan tautan dokumentasi dalam repositori.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-blue-700',
            'accent' => 'group-hover:text-blue-700',
        ],
        [
            'title' => 'Tom Select — Rilis Versi',
            'url' => 'https://github.com/orchidjs/tom-select/releases',
            'domain' => 'github.com/orchidjs/tom-select/releases',
            'description' => 'Daftar rilis versi, perbaikan bug, dan perubahan terbaru pustaka Tom Select.',
            'icon' => 'tag',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'Tom Select — Issues',
            'url' => 'https://github.com/orchidjs/tom-select/issues',
            'domain' => 'github.com/orchidjs/tom-select/issues',
            'description' => 'Laporkan bug, ajukan fitur, atau cari solusi dari masalah yang sudah dibahas komunitas.',
            'icon' => 'circle-alert',
            'icon_bg' => 'bg-amber-600',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'Tom Select — Paket jsDelivr',
            'url' => 'https://www.jsdelivr.com/package/npm/tom-select',
            'domain' => 'jsdelivr.com/package/npm/tom-select',
            'description' => 'Informasi paket npm Tom Select dan tautan CDN untuk versi lengkap maupun per plugin.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-tom-select flex-1 bg-slate-50">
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
                            'root_class' => 'ez-tom-select',
                            'css_file' => '/css/ui-tom-select.css',
                            'js_files' => [['src' => '/js/basic-js/tom-select.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/tom/js/tom-select.complete.min.js'],
                            'code_wrap_class' => 'ez-tom-select-code-wrap',
                            'code_class' => 'ez-tom-select-code',
                            'copy_class' => 'ez-tom-select-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderBasicSection();
                        $this->renderTaggingSection();
                        $this->renderMultipleSection();
                        $this->renderSearchSection();
                        $this->renderGroupSection();
                        $this->renderPluginSection();
                        $this->renderCheckboxSection();
                        $this->renderDragDropSection();
                        $this->renderFormSection();
                        $this->renderApiSection();
                        $this->renderConfigSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/tom/js/tom-select.complete.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tom-select-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tom-select-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tom-select-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tom Select</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; Tom Select
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="tags" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://tom-select.js.org/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">Tom Select</a>
                                    <span class="ez-tom-select-gradient-text">Select &amp; Tagging</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Panduan lengkap untuk menerapkan fungsionalitas Multi-Select dan Tagging&mdash;mulai dari select dasar,
                                    pencarian, optgroup, plugin bawaan, hingga playground API dan tema yang konsisten dengan EazZy UI.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 13+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-400">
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
        <nav class="ez-tom-select-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Tom Select">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tom-select-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Buka dropdown, ketik untuk mencari,
                    pilih beberapa opsi, lalu coba plugin dan API yang tersedia.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tom Select?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">Tom Select</strong> adalah library JavaScript ringan dan modular untuk membuat
                        input select box yang canggih dengan fitur pencarian, multi-select, dan tagging. Ini adalah pengganti modern untuk elemen
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">&lt;select&gt;</code> HTML standar,
                        sangat cocok untuk form yang membutuhkan pilihan dinamis.
                    </p>
                    <p>
                        Dalam proyek ini, Tom Select dapat dimanfaatkan untuk filter kategori, pemilihan tag, hingga formulir bertingkat. Halaman ini
                        memakai Tom Select versi 2.7.0 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/tom/js/tom-select.complete.min.js</code>.
                    </p>
                    <p>
                        Kunjungi situs resmi Tom Select untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://tom-select.js.org/" class="font-semibold text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">Situs Resmi Tom Select</a>
                        dan
                        <a href="https://tom-select.js.org/examples/" class="font-semibold text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">contoh interaktif Tom Select</a>.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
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

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Tom Select Pertama Anda', 'Panduan Dasar', 'https://tom-select.js.org/docs/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah elemen
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">&lt;select&gt;</code>
                        menjadi Tom Select dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">new TomSelect()</code>.
                        Aktifkan pencarian bawaan dan placeholder untuk single select, lalu baca nilai terpilih melalui event
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">change</code>.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-basic" class="ez-tom-select-field-label">Kategori produk</label>
                            <select id="ts-basic" name="kategori" class="ez-tom-select-input" placeholder="Pilih kategori..." translate="no">
                                <option value="" data-tom-option="basicPlaceholder">Pilih kategori...</option>
                                <option value="elektronik" data-tom-option="catElectronics">Elektronik</option>
                                <option value="fashion" data-tom-option="catFashion">Fashion</option>
                                <option value="makanan" data-tom-option="catFood">Makanan</option>
                                <option value="minuman" data-tom-option="catDrinks">Minuman</option>
                                <option value="rumah-tangga" data-tom-option="catHome">Rumah Tangga</option>
                                <option value="kecantikan" data-tom-option="catBeauty">Kecantikan</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-basic-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan Pilihan
                            </button>
                            <p class="ez-tom-select-meta" id="ts-basic-status" aria-live="polite">Belum ada kategori dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
new TomSelect("#ts-basic", {
  create: false,
  allowEmptyOption: true,
  maxItems: 1,
  placeholder: "Pilih kategori...",
});

const basic = document.querySelector("#ts-basic").tomselect;
basic.on("change", (value) => {
  const option = basic.getOption(value);
  console.log("Kategori dipilih:", option ? option.text : "Belum ada");
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTaggingSection(): void
    {
        ?>
        <section id="tagging" class="scroll-mt-28" aria-labelledby="heading-tagging">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-tagging', 'Tagging & Input Bebas', 'Plugin & Opsi', 'https://tom-select.js.org/docs/plugins/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Contoh penerapan Tom Select untuk tag produk. Anda dapat menggunakan elemen
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">&lt;select multiple&gt;</code>
                        lalu mengaktifkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">create: true</code>
                        agar pengguna bisa menambahkan tag baru dengan mengetik lalu menekan Enter.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="product-tags" class="ez-tom-select-field-label">Tag produk</label>
                            <select id="product-tags" name="product_tags[]" multiple placeholder="Ketik atau pilih tag produk..." translate="no">
                                <option value="kopi" data-tom-option="tagCoffee">Kopi</option>
                                <option value="susu" data-tom-option="tagMilk">Susu</option>
                                <option value="gula-aren" data-tom-option="tagPalmSugar">Gula Aren</option>
                                <option value="minuman-dingin" data-tom-option="tagColdDrinks">Minuman Dingin</option>
                                <option value="makanan-ringan" data-tom-option="tagSnacks">Makanan Ringan</option>
                                <option value="sarapan" data-tom-option="tagBreakfast">Sarapan</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-tagging-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Hapus Semua Tag
                            </button>
                            <p class="ez-tom-select-meta" id="ts-tagging-status" aria-live="polite">Belum ada tag produk dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tagging', <<<'CODE'
new TomSelect("#product-tags", {
  plugins: ["caret_position", "input_autogrow", "remove_button"],
  persist: false,
  create: true,
  placeholder: "Ketik atau pilih tag produk...",
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderMultipleSection(): void
    {
        ?>
        <section id="multiple" class="scroll-mt-28" aria-labelledby="heading-multiple">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-multiple', 'Multi-Select & Batas Pilihan', 'Referensi Opsi', 'https://tom-select.js.org/docs/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan atribut
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">multiple</code>
                        dan opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">maxItems: 3</code>
                        untuk membatasi jumlah pilihan. Plugin
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">remove_button</code>
                        menambahkan tombol hapus pada setiap item terpilih.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-multiple" class="ez-tom-select-field-label">Keahlian tim</label>
                            <select id="ts-multiple" name="keahlian[]" multiple placeholder="Pilih maksimal 3 keahlian..." translate="no">
                                <option value="desain-grafis" data-tom-option="skillGraphicDesign">Desain Grafis</option>
                                <option value="pengembangan-web" data-tom-option="skillWebDev">Pengembangan Web</option>
                                <option value="penulisan-konten" data-tom-option="skillCopywriting">Penulisan Konten</option>
                                <option value="pemasaran-digital" data-tom-option="skillDigitalMarketing">Pemasaran Digital</option>
                                <option value="analisis-data" data-tom-option="skillDataAnalysis">Analisis Data</option>
                                <option value="manajemen-proyek" data-tom-option="skillProjectManagement">Manajemen Proyek</option>
                                <option value="fotografi" data-tom-option="skillPhotography">Fotografi</option>
                                <option value="videografi" data-tom-option="skillVideography">Videografi</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-multiple-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset Pilihan
                            </button>
                            <p class="ez-tom-select-meta" id="ts-multiple-status" aria-live="polite">Belum ada keahlian dipilih (maksimal 3).</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-multiple', <<<'CODE'
new TomSelect("#ts-multiple", {
  plugins: ["remove_button", "caret_position"],
  maxItems: 3,
  placeholder: "Pilih maksimal 3 keahlian...",
  persist: false,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSearchSection(): void
    {
        ?>
        <section id="pencarian" class="scroll-mt-28" aria-labelledby="heading-pencarian">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-pencarian', 'Pencarian & Filter Cepat', 'Plugin dropdown_input', 'https://tom-select.js.org/plugins/dropdown-input/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Plugin
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">dropdown_input</code>
                        memindahkan input pencarian ke dalam dropdown sehingga pengguna dapat memfilter opsi dengan nyaman.
                        Tom Select juga mendukung pencarian bawaan melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">searchField</code>.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-search" class="ez-tom-select-field-label">Kota tujuan</label>
                            <select id="ts-search" name="kota" class="ez-tom-select-input" placeholder="Cari kota..." translate="no">
                                <option value="jakarta">Jakarta</option>
                                <option value="bandung">Bandung</option>
                                <option value="surabaya">Surabaya</option>
                                <option value="yogyakarta">Yogyakarta</option>
                                <option value="medan">Medan</option>
                                <option value="makassar">Makassar</option>
                                <option value="semarang">Semarang</option>
                                <option value="denpasar">Denpasar</option>
                                <option value="palembang">Palembang</option>
                                <option value="balikpapan">Balikpapan</option>
                                <option value="malang">Malang</option>
                                <option value="solo">Solo</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-search-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="search-x" class="h-4 w-4" aria-hidden="true"></i> Tutup Pencarian
                            </button>
                            <p class="ez-tom-select-meta" id="ts-search-status" aria-live="polite">Kota dipilih: Jakarta</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-pencarian', <<<'CODE'
new TomSelect("#ts-search", {
  plugins: ["dropdown_input"],
  searchField: ["text"],
  placeholder: "Cari kota...",
  maxOptions: 50,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderGroupSection(): void
    {
        ?>
        <section id="grup" class="scroll-mt-28" aria-labelledby="heading-grup">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-grup', 'Pengelompokan Opsi & Kolom', 'Plugin optgroup_columns', 'https://tom-select.js.org/plugins/optgroup-columns/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tom Select membaca elemen
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">&lt;optgroup&gt;</code>
                        secara otomatis. Tambahkan plugin
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">optgroup_columns</code>
                        agar setiap grup tampil berdampingan sebagai kolom di dalam dropdown.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-group" class="ez-tom-select-field-label">Teknologi &amp; alat favorit</label>
                            <select id="ts-group" name="teknologi" class="ez-tom-select-input" placeholder="Pilih teknologi atau alat..." translate="no">
                                <optgroup label="Frontend" data-tom-group="groupFrontend">
                                    <option value="html">HTML</option>
                                    <option value="css">CSS</option>
                                    <option value="javascript">JavaScript</option>
                                    <option value="react">React</option>
                                    <option value="vue">Vue</option>
                                </optgroup>
                                <optgroup label="Backend" data-tom-group="groupBackend">
                                    <option value="php">PHP</option>
                                    <option value="nodejs">Node.js</option>
                                    <option value="python">Python</option>
                                    <option value="go">Go</option>
                                    <option value="sql">SQL</option>
                                </optgroup>
                                <optgroup label="Desain" data-tom-group="groupDesign">
                                    <option value="figma">Figma</option>
                                    <option value="photoshop">Photoshop</option>
                                    <option value="illustrator">Illustrator</option>
                                    <option value="blender">Blender</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <p class="ez-tom-select-meta" id="ts-group-status" aria-live="polite">Dipilih: HTML</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-grup', <<<'CODE'
new TomSelect("#ts-group", {
  plugins: ["optgroup_columns"],
  placeholder: "Pilih teknologi atau alat...",
  allowEmptyOption: false,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPluginSection(): void
    {
        ?>
        <section id="plugin" class="scroll-mt-28" aria-labelledby="heading-plugin">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-plugin', 'Menjelajahi Plugin Bawaan', 'Katalog Plugin', 'https://tom-select.js.org/plugins/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Plugin diaktifkan melalui array
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">plugins</code>.
                        Demo ini menggabungkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">clear_button</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">dropdown_header</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">no_active_items</code>, dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">remove_button</code>.
                    </p>

                    <ul class="ez-tom-select-plugin-list" aria-label="Daftar plugin bawaan Tom Select">
                        <?php foreach (self::PLUGINS as $plugin): ?>
                            <li><code><?= self::e($plugin) ?></code></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-plugin" class="ez-tom-select-field-label">Label prioritas</label>
                            <select id="ts-plugin" name="label_prioritas[]" multiple placeholder="Pilih label prioritas..." translate="no">
                                <option value="tinggi" data-tom-option="priorityHigh">Prioritas Tinggi</option>
                                <option value="sedang" data-tom-option="priorityMedium">Prioritas Sedang</option>
                                <option value="rendah" data-tom-option="priorityLow">Prioritas Rendah</option>
                                <option value="tinjauan" data-tom-option="priorityReview">Dalam Tinjauan</option>
                                <option value="selesai" data-tom-option="priorityDone">Selesai</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-plugin-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Bersihkan Label
                            </button>
                            <p class="ez-tom-select-meta" id="ts-plugin-status" aria-live="polite">Belum ada label dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-plugin', <<<'CODE'
new TomSelect("#ts-plugin", {
  plugins: ["clear_button", "dropdown_header", "no_active_items", "remove_button"],
  placeholder: "Pilih label prioritas...",
  clear_button: { title: "Hapus semua" },
  dropdown_header: { title: "Filter label" },
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderCheckboxSection(): void
    {
        ?>
        <section id="checkbox" class="scroll-mt-28" aria-labelledby="heading-checkbox">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-checkbox', 'Pilihan dengan Checkbox', 'Plugin checkbox_options', 'https://tom-select.js.org/plugins/checkbox-options/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Plugin
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">checkbox_options</code>
                        menampilkan kotak centang di setiap opsi multi-select sehingga pengguna dapat memilih beberapa
                        preferensi sekaligus tanpa kehilangan posisi dropdown.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-checkbox" class="ez-tom-select-field-label">Preferensi notifikasi</label>
                            <select id="ts-checkbox" name="preferensi[]" multiple placeholder="Pilih preferensi notifikasi..." translate="no">
                                <option value="buletin" data-tom-option="prefNewsletter">Berlangganan Buletin</option>
                                <option value="produk" data-tom-option="prefProducts">Notifikasi Produk</option>
                                <option value="tips" data-tom-option="prefTips">Tips Mingguan</option>
                                <option value="promo" data-tom-option="prefOffers">Penawaran Khusus</option>
                                <option value="acara" data-tom-option="prefEvents">Pembaruan Acara</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-checkbox-clear" class="ez-tom-select-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan Preferensi
                            </button>
                            <p class="ez-tom-select-meta" id="ts-checkbox-status" aria-live="polite">0 preferensi dipilih.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-checkbox', <<<'CODE'
new TomSelect("#ts-checkbox", {
  plugins: ["checkbox_options"],
  placeholder: "Pilih preferensi notifikasi...",
  hideSelected: false,
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDragDropSection(): void
    {
        ?>
        <section id="dragdrop" class="scroll-mt-28" aria-labelledby="heading-dragdrop">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-dragdrop', 'Urutan dengan Drag & Drop', 'Plugin drag_drop', 'https://tom-select.js.org/plugins/drag-drop/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pada mode
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">multiple</code>,
                        plugin
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">drag_drop</code>
                        memungkinkan item terpilih diurutkan ulang dengan menyeretnya. Nilai terbaru dapat dibaca dari
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">getValue()</code>.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-dragdrop" class="ez-tom-select-field-label">Tahapan proyek</label>
                            <select id="ts-dragdrop" name="tahapan[]" multiple placeholder="Pilih dan seret untuk mengurutkan..." translate="no">
                                <option value="riset" data-tom-option="stepResearch" selected>Riset Pengguna</option>
                                <option value="wireframe" data-tom-option="stepWireframe" selected>Wireframe</option>
                                <option value="visual" data-tom-option="stepVisual" selected>Desain Visual</option>
                                <option value="development" data-tom-option="stepDevelopment">Pengembangan</option>
                                <option value="testing" data-tom-option="stepTesting">Pengujian</option>
                                <option value="launch" data-tom-option="stepLaunch">Peluncuran</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-dragdrop-reset" class="ez-tom-select-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Urutkan Ulang Default
                            </button>
                            <p class="ez-tom-select-meta" id="ts-dragdrop-status" aria-live="polite">Urutan saat ini: Riset Pengguna &rarr; Wireframe &rarr; Desain Visual</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dragdrop', <<<'CODE'
const dragdrop = new TomSelect("#ts-dragdrop", {
  plugins: ["drag_drop", "remove_button"],
  placeholder: "Pilih dan seret untuk mengurutkan...",
  persist: false,
});

dragdrop.on("change", () => {
  console.log("Urutan terbaru:", dragdrop.getValue());
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormSection(): void
    {
        ?>
        <section id="form" class="scroll-mt-28" aria-labelledby="heading-form">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-form', 'Formulir & Validasi', 'Panduan Dasar', 'https://tom-select.js.org/docs/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tom Select terhubung dengan formulir melalui atribut
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">name</code>
                        pada elemen asli. Validasi tetap dilakukan di JavaScript dengan membaca
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">getValue()</code>
                        sebelum data dikirim.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <form id="ts-form" class="ez-tom-select-form" novalidate>
                            <div class="ez-tom-select-grid-2">
                                <div class="ez-tom-select-field">
                                    <label for="ts-form-name" class="ez-tom-select-field-label">Nama peserta</label>
                                    <input type="text" id="ts-form-name" name="nama" class="ez-tom-select-input" placeholder="Masukkan nama lengkap...">
                                </div>
                                <div class="ez-tom-select-field">
                                    <label for="ts-form-skills" class="ez-tom-select-field-label">Keahlian yang diminati</label>
                                    <select id="ts-form-skills" name="keahlian_peserta[]" multiple placeholder="Pilih minimal 2 keahlian..." translate="no">
                                        <option value="desain" data-tom-option="formSkillDesign">Desain</option>
                                        <option value="pemrograman" data-tom-option="formSkillProgramming">Pemrograman</option>
                                        <option value="data" data-tom-option="formSkillData">Analisis Data</option>
                                        <option value="pemasaran" data-tom-option="formSkillMarketing">Pemasaran</option>
                                        <option value="bahasa" data-tom-option="formSkillLanguage">Bahasa Asing</option>
                                    </select>
                                </div>
                            </div>

                            <div class="ez-tom-select-toolbar">
                                <button type="submit" id="ts-form-submit" class="ez-tom-select-btn is-primary">
                                    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Kirim Pendaftaran
                                </button>
                                <button type="button" id="ts-form-reset" class="ez-tom-select-btn is-sm">
                                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset Formulir
                                </button>
                            </div>
                        </form>

                        <p class="ez-tom-select-meta" id="ts-form-status" aria-live="polite">Isi nama dan pilih minimal 2 keahlian.</p>
                        <div class="ez-tom-select-info-box" id="ts-form-result-box" hidden>
                            <i data-lucide="circle-check" class="h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                            <p class="ez-tom-select-meta" id="ts-form-result" aria-live="polite"></p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-form', <<<'CODE'
const skills = new TomSelect("#ts-form-skills", {
  plugins: ["remove_button", "caret_position"],
  placeholder: "Pilih minimal 2 keahlian...",
});

document.querySelector("#ts-form").addEventListener("submit", (event) => {
  event.preventDefault();
  const name = document.querySelector("#ts-form-name").value.trim();
  const selected = skills.getValue();

  if (!name) {
    showError("Nama peserta wajib diisi.");
    return;
  }
  if (selected.length < 2) {
    showError("Pilih minimal 2 keahlian.");
    return;
  }
  console.log({ name, skills: selected });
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
                <?php $this->renderCardHead('Fitur 10', 'heading-api', 'Eksplorasi API Tom Select', 'Dokumentasi API', 'https://tom-select.js.org/docs/api/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Jalankan method utama Tom Select pada contoh berikut. Panel hasil menampilkan nilai
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">getValue()</code>,
                        jumlah opsi, serta status
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">disabled</code> dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">locked</code>.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-field">
                            <label for="ts-api" class="ez-tom-select-field-label">Bahasa pemrograman</label>
                            <select id="ts-api" name="bahasa[]" multiple placeholder="Pilih bahasa pemrograman..." translate="no">
                                <option value="javascript" selected>JavaScript</option>
                                <option value="typescript">TypeScript</option>
                                <option value="python">Python</option>
                                <option value="php">PHP</option>
                                <option value="go">Go</option>
                                <option value="rust">Rust</option>
                                <option value="ruby">Ruby</option>
                                <option value="swift">Swift</option>
                            </select>
                        </div>

                        <div class="ez-tom-select-field">
                            <label for="ts-api-value" class="ez-tom-select-field-label">Nilai uji</label>
                            <input type="text" id="ts-api-value" class="ez-tom-select-input" value="typescript" placeholder="Masukkan nilai opsi...">
                        </div>

                        <div class="ez-tom-select-toolbar" role="group" aria-label="Kontrol API Tom Select">
                            <button type="button" id="ts-api-add-item" class="ez-tom-select-btn is-sm is-primary">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah Item
                            </button>
                            <button type="button" id="ts-api-remove-item" class="ez-tom-select-btn is-sm">
                                <i data-lucide="minus" class="h-4 w-4" aria-hidden="true"></i> Hapus Item
                            </button>
                            <button type="button" id="ts-api-set-value" class="ez-tom-select-btn is-sm">
                                <i data-lucide="list-checks" class="h-4 w-4" aria-hidden="true"></i> Atur Nilai
                            </button>
                            <button type="button" id="ts-api-clear" class="ez-tom-select-btn is-sm is-danger">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i> Kosongkan
                            </button>
                            <button type="button" id="ts-api-add-option" class="ez-tom-select-btn is-sm">
                                <i data-lucide="plus-circle" class="h-4 w-4" aria-hidden="true"></i> Tambah Opsi
                            </button>
                            <button type="button" id="ts-api-refresh" class="ez-tom-select-btn is-sm">
                                <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i> Muat Ulang Opsi
                            </button>
                            <button type="button" id="ts-api-toggle-disable" class="ez-tom-select-btn is-sm">
                                <i data-lucide="power" class="h-4 w-4" aria-hidden="true"></i> <span id="ts-api-disable-label">Nonaktifkan</span>
                            </button>
                            <button type="button" id="ts-api-toggle-lock" class="ez-tom-select-btn is-sm">
                                <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i> <span id="ts-api-lock-label">Kunci</span>
                            </button>
                            <button type="button" id="ts-api-focus" class="ez-tom-select-btn is-sm">
                                <i data-lucide="chevrons-up-down" class="h-4 w-4" aria-hidden="true"></i> Buka Dropdown
                            </button>
                            <button type="button" id="ts-api-get" class="ez-tom-select-btn is-sm">
                                <i data-lucide="braces" class="h-4 w-4" aria-hidden="true"></i> Ambil Nilai
                            </button>
                        </div>

                        <p class="ez-tom-select-meta" id="ts-api-status" aria-live="polite">Jalankan operasi API untuk melihat hasilnya.</p>
                        <div role="region" aria-label="Output API Tom Select">
                            <pre id="ts-api-output" class="ez-tom-select-json-output">{
  "operation": "init",
  "value": ["javascript"],
  "options": 8,
  "disabled": false,
  "locked": false
}</pre>
                        </div>
                    </div>

                    <dl class="ez-tom-select-api-grid ez-tom-select-api-grid--methods">
                        <div class="ez-tom-select-api-item">
                            <dt>new TomSelect(element, options)</dt>
                            <dd>Membuat instance Tom Select baru dengan opsi dan plugin yang dipilih.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>addItem(value)</dt>
                            <dd>Menambahkan item ke pilihan berdasarkan nilai opsi.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>removeItem(value)</dt>
                            <dd>Menghapus item tertentu dari pilihan.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>setValue(value)</dt>
                            <dd>Mengatur seluruh nilai pilihan sekaligus.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>getValue()</dt>
                            <dd>Mengembalikan nilai terpilih berupa string atau array.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>clear()</dt>
                            <dd>Mengosongkan semua pilihan aktif.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>addOption(data)</dt>
                            <dd>Menambahkan opsi baru ke daftar pilihan.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>refreshOptions()</dt>
                            <dd>Membangun ulang daftar dropdown dari opsi terkini.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>enable() / disable()</dt>
                            <dd>Mengaktifkan atau menonaktifkan interaksi input.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>lock() / unlock()</dt>
                            <dd>Mengunci atau membuka kunci perubahan pilihan.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>focus() / open() / close()</dt>
                            <dd>Memindahkan fokus, membuka, atau menutup dropdown.</dd>
                        </div>
                        <div class="ez-tom-select-api-item">
                            <dt>destroy()</dt>
                            <dd>Menghapus instance dan mengembalikan elemen asli.</dd>
                        </div>
                    </dl>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const select = new TomSelect("#ts-api", {
  plugins: ["remove_button", "caret_position"],
  create: false,
  persist: false,
});

select.addItem("typescript");
select.removeItem("javascript");
select.addOption({ value: "svelte", text: "Svelte" });
select.refreshOptions(false);
select.setValue(["typescript", "svelte"]);
console.log(select.getValue());

select.disable();
select.enable();
select.lock();
select.unlock();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderConfigSection(): void
    {
        ?>
        <section id="konfigurasi" class="scroll-mt-28" aria-labelledby="heading-konfigurasi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 11', 'heading-konfigurasi', 'Konfigurasi Interaktif', 'Referensi Opsi', 'https://tom-select.js.org/docs/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah opsi di bawah untuk melihat pengaruhnya terhadap Tom Select. Kode yang dihasilkan diperbarui
                        langsung dan siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-toolbar">
                            <div class="ez-tom-select-field ez-tom-select-field--max">
                                <label for="ts-config-max" class="ez-tom-select-field-label">Batas pilihan (maxItems)</label>
                                <select id="ts-config-max" class="ez-tom-select-input" translate="no">
                                    <option value="none" data-tom-option="maxUnlimited">Tanpa batas</option>
                                    <option value="2" data-tom-option="maxTwo">Maksimal 2</option>
                                    <option value="3" data-tom-option="maxThree">Maksimal 3</option>
                                    <option value="4" data-tom-option="maxFour">Maksimal 4</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-tom-select-check-row">
                            <label class="ez-tom-select-check">
                                <input type="checkbox" id="ts-config-create" checked>
                                <span>Izinkan membuat tag baru</span>
                            </label>
                            <label class="ez-tom-select-check">
                                <input type="checkbox" id="ts-config-remove" checked>
                                <span>Aktifkan tombol hapus (remove_button)</span>
                            </label>
                            <label class="ez-tom-select-check">
                                <input type="checkbox" id="ts-config-clear" checked>
                                <span>Tampilkan tombol bersihkan (clear_button)</span>
                            </label>
                            <label class="ez-tom-select-check">
                                <input type="checkbox" id="ts-config-hide-selected">
                                <span>Sembunyikan opsi yang sudah dipilih</span>
                            </label>
                            <label class="ez-tom-select-check">
                                <input type="checkbox" id="ts-config-close-selected">
                                <span>Tutup dropdown setelah memilih</span>
                            </label>
                        </div>

                        <div class="ez-tom-select-field">
                            <label for="ts-config-preview" class="ez-tom-select-field-label">Pratinjau konfigurasi</label>
                            <select id="ts-config-preview" name="topik[]" multiple placeholder="Pilih topik..." translate="no">
                                <option value="desain" data-tom-option="topicDesign">Desain</option>
                                <option value="pemrograman" data-tom-option="topicProgramming">Pemrograman</option>
                                <option value="data" data-tom-option="topicData">Data</option>
                                <option value="pemasaran" data-tom-option="topicMarketing">Pemasaran</option>
                                <option value="bisnis" data-tom-option="topicBusiness">Bisnis</option>
                                <option value="bahasa" data-tom-option="topicLanguage">Bahasa</option>
                            </select>
                        </div>

                        <p class="ez-tom-select-meta" id="ts-config-status" aria-live="polite">Konfigurasi diterapkan.</p>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                        <div class="ez-tom-select-code-wrap">
                            <button type="button" class="ez-tom-select-copy-btn" data-copy-target="ts-config-code" aria-label="Salin kode konfigurasi">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-tom-select-code"><code id="ts-config-code"></code></pre>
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
                <?php $this->renderCardHead('Fitur 12', 'heading-tema', 'Tema & Palet Warna', 'Referensi Opsi', 'https://tom-select.js.org/docs/'); ?>

                <div class="ez-tom-select-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna Tom Select dapat disesuaikan dengan variabel CSS kustom yang di-scope ke halaman ini.
                        Pilih palet untuk melihat perubahan pada item terpilih, fokus kontrol, dan opsi aktif di dropdown,
                        lalu unduh atau ubah tema situs untuk menguji mode gelap.
                    </p>

                    <div class="ez-tom-select-demo-card">
                        <div class="ez-tom-select-toolbar" role="group" aria-label="Kontrol palet warna Tom Select">
                            <button type="button" class="ez-tom-select-btn is-sm is-active" data-tom-palette="blue" aria-pressed="true">
                                <i data-lucide="droplet" class="h-4 w-4" aria-hidden="true"></i> Biru
                            </button>
                            <button type="button" class="ez-tom-select-btn is-sm" data-tom-palette="emerald" aria-pressed="false">
                                <i data-lucide="leaf" class="h-4 w-4" aria-hidden="true"></i> Zamrud
                            </button>
                            <button type="button" class="ez-tom-select-btn is-sm" data-tom-palette="rose" aria-pressed="false">
                                <i data-lucide="flower-2" class="h-4 w-4" aria-hidden="true"></i> Mawar
                            </button>
                            <button type="button" class="ez-tom-select-btn is-sm" data-tom-palette="amber" aria-pressed="false">
                                <i data-lucide="sun" class="h-4 w-4" aria-hidden="true"></i> Amber
                            </button>
                            <button type="button" class="ez-tom-select-btn is-sm" data-tom-palette="slate" aria-pressed="false">
                                <i data-lucide="mountain" class="h-4 w-4" aria-hidden="true"></i> Slate
                            </button>
                        </div>

                        <div id="ts-theme-preview" class="ez-tom-select-palette ez-tom-select-theme-demo" data-palette="blue">
                            <div class="ez-tom-select-field">
                                <label for="ts-theme" class="ez-tom-select-field-label">Label materi</label>
                                <select id="ts-theme" name="label_materi[]" multiple placeholder="Pilih label materi..." translate="no">
                                    <option value="desain" data-tom-option="themeTagDesign" selected>Desain</option>
                                    <option value="pemrograman" data-tom-option="themeTagCode" selected>Pemrograman</option>
                                    <option value="data" data-tom-option="themeTagData">Data</option>
                                    <option value="pemasaran" data-tom-option="themeTagMarketing">Pemasaran</option>
                                    <option value="bisnis" data-tom-option="themeTagBusiness">Bisnis</option>
                                    <option value="bahasa" data-tom-option="themeTagLanguage">Bahasa</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-tom-select-toolbar">
                            <button type="button" id="ts-theme-toggle" class="ez-tom-select-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ubah Tema Situs
                            </button>
                            <p class="ez-tom-select-meta" id="ts-theme-status" aria-live="polite">Palet Biru dipilih.</p>
                            <p class="ez-tom-select-meta" id="ts-theme-site" aria-live="polite">Tema situs: Terang</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
:root {
  --ez-ts-accent: #2563eb;
  --ez-ts-accent-strong: #1d4ed8;
  --ez-ts-accent-soft: #eff6ff;
  --ez-ts-accent-border: #bfdbfe;
  --ez-ts-accent-ring: rgba(37, 99, 235, 0.18);
}

.ez-tom-select .ts-wrapper.multi .ts-control > div.item {
  background: var(--ez-ts-accent-soft);
  border: 1px solid var(--ez-ts-accent-border);
  color: var(--ez-ts-accent-strong);
}

.ez-tom-select .ts-wrapper.focus .ts-control {
  border-color: var(--ez-ts-accent);
  box-shadow: 0 0 0 3px var(--ez-ts-accent-ring);
}

.ez-tom-select .ts-dropdown .active {
  background: var(--ez-ts-accent-soft);
  color: var(--ez-ts-accent-strong);
}
CODE); ?>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Tom Select</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tom Select mengubah pilihan formulir biasa menjadi kontrol yang lebih cepat dicari, mendukung banyak pilihan, dan nyaman di berbagai perangkat.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <i data-lucide="<?= self::e($benefit['icon']) ?>" class="mt-1 h-6 w-6 shrink-0 <?= self::e($benefit['color']) ?>" aria-hidden="true"></i>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderGuide(): void
    {
        ?>
        <section id="panduan" class="scroll-mt-28" aria-labelledby="heading-panduan">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Tom Select yang Aman &amp; Efisien</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tom Select sangat fleksibel, tetapi tetap perlu memperhatikan urutan pemuatan vendor, pilihan plugin,
                        sinkronisasi data, dan aksesibilitas agar formulir tetap cepat serta mudah digunakan.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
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
                        Pelajari sumber resmi Tom Select berikut untuk memahami instalasi, opsi konfigurasi, katalog plugin,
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
        <header class="ez-tom-select-card-head">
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
        <div class="ez-tom-select-code-wrap">
            <button type="button" class="ez-tom-select-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-tom-select-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TomSelectPage())->render();
?>
