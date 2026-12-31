<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class TinymcePage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'square-pen', 'label' => 'Dasar'],
        ['href' => '#toolbar', 'icon' => 'panel-top', 'label' => 'Toolbar'],
        ['href' => '#plugin', 'icon' => 'puzzle', 'label' => 'Plugin'],
        ['href' => '#konten', 'icon' => 'file-text', 'label' => 'Konten'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema'],
        ['href' => '#event', 'icon' => 'radio', 'label' => 'Event'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#konfigurasi', 'icon' => 'settings-2', 'label' => 'Konfigurasi'],
        ['href' => '#contoh', 'icon' => 'layout-template', 'label' => 'Contoh Penerapan'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'type',
            'title' => 'WYSIWYG Lengkap',
            'text' => 'Antarmuka menyerupai aplikasi pengolah kata dengan format teks, daftar, tautan, gambar, dan tabel.',
        ],
        [
            'icon' => 'puzzle',
            'title' => 'Plugin Melimpah',
            'text' => 'Lebih dari 30 plugin bawaan siap diaktifkan untuk memperluas kemampuan editor.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Mudah Dikustomisasi',
            'text' => 'Atur toolbar, menubar, skin, bahasa, dan opsi inisialisasi lewat satu objek konfigurasi.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'user-check',
            'color' => 'text-green-500',
            'title' => 'Antarmuka Intuitif',
            'text' => 'Menyediakan pengalaman mengedit yang familiar seperti aplikasi pengolah kata, sehingga mudah digunakan oleh siapa saja.',
        ],
        [
            'icon' => 'settings-2',
            'color' => 'text-purple-500',
            'title' => 'Sangat Dapat Disesuaikan',
            'text' => 'Konfigurasi toolbar, menu, skin, dan fungsionalitas dapat diubah dengan mudah melalui plugin dan opsi inisialisasi.',
        ],
        [
            'icon' => 'puzzle',
            'color' => 'text-blue-500',
            'title' => 'Ekosistem Plugin yang Luas',
            'text' => 'Tersedia banyak plugin (baik gratis maupun premium) untuk memperluas fungsionalitas, seperti manajemen gambar dan tabel.',
        ],
        [
            'icon' => 'shield-check',
            'color' => 'text-yellow-500',
            'title' => 'Stabil dan Teruji',
            'text' => 'Telah dikembangkan selama bertahun-tahun dan digunakan oleh jutaan proyek, menjadikannya pilihan yang andal dan aman.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali',
            'text' => 'Sertakan tinymce.min.js satu kali sebelum skrip halaman, lalu inisialisasi editor melalui selector yang unik.',
        ],
        [
            'icon' => 'layout-template',
            'title' => 'Batasi area editor',
            'text' => 'Bungkus editor dalam root .ez-tinymce agar gaya tombol, toolbar, dan mode gelap tetap terisolasi dari halaman lain.',
        ],
        [
            'icon' => 'save',
            'title' => 'Simpan konten sebelum rebuild',
            'text' => 'Saat mengganti tema, bahasa, atau konfigurasi toolbar, simpan HTML dengan getContent() lalu pulihkan lewat setContent().',
        ],
        [
            'icon' => 'refresh-cw',
            'title' => 'Bersihkan editor saat berpindah',
            'text' => 'Gunakan editor.remove() sebelum inisialisasi ulang agar iframe dan event listener lama tidak menumpuk.',
        ],
    ];

    private const PLUGINS = [
        'lists' => true,
        'link' => true,
        'image' => true,
        'table' => true,
        'code' => true,
        'help' => true,
        'wordcount' => true,
        'autoresize' => true,
        'preview' => false,
        'searchreplace' => false,
        'fullscreen' => false,
        'charmap' => false,
    ];

    private const API_METHODS = [
        ['signature' => 'tinymce.init(options)', 'description' => 'Menginisialisasi satu atau beberapa editor TinyMCE dengan opsi konfigurasi.'],
        ['signature' => 'tinymce.get(id)', 'description' => 'Mengambil instance editor berdasarkan ID textarea target.'],
        ['signature' => 'tinymce.remove(selector)', 'description' => 'Menghapus instance editor beserta iframe, toolbar, dan event listener-nya.'],
        ['signature' => 'editor.setContent(html)', 'description' => 'Mengganti seluruh konten editor dengan HTML baru.'],
        ['signature' => 'editor.getContent()', 'description' => 'Mengambil konten editor saat ini dalam bentuk string HTML.'],
        ['signature' => 'editor.insertContent(html)', 'description' => 'Menyisipkan HTML pada posisi kursor atau di akhir konten.'],
        ['signature' => 'editor.execCommand(command)', 'description' => 'Menjalankan perintah editor seperti Bold, Italic, atau JustifyCenter.'],
        ['signature' => 'editor.formatter', 'description' => 'Mengakses formatter untuk memeriksa atau menerapkan format inline dan blok.'],
        ['signature' => 'editor.undoManager.undo() / redo()', 'description' => 'Membatalkan atau mengulang perubahan terakhir pada riwayat editor.'],
        ['signature' => 'editor.mode.set(mode)', 'description' => 'Mengubah mode editor antara design (dapat diedit) dan readonly.'],
        ['signature' => 'editor.focus() / editor.save()', 'description' => 'Memindahkan fokus ke editor atau menyinkronkan konten ke textarea asli.'],
        ['signature' => 'editor.on(event, callback)', 'description' => 'Mendaftarkan listener event seperti init, change, focus, blur, undo, dan redo.'],
        ['signature' => 'editor.destroy()', 'description' => 'Melepaskan editor dari DOM dan membersihkan seluruh sumber daya terkait.'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'TinyMCE — Situs Resmi',
            'url' => 'https://www.tiny.cloud/',
            'domain' => 'www.tiny.cloud',
            'description' => 'Situs resmi TinyMCE: produk, demo, paket, dan informasi lisensi.',
            'icon' => 'globe',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'TinyMCE — Dokumentasi',
            'url' => 'https://www.tiny.cloud/docs/tinymce/latest/',
            'domain' => 'www.tiny.cloud/docs/tinymce/latest/',
            'description' => 'Panduan resmi konfigurasi, API, plugin, dan migrasi TinyMCE versi terbaru.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'TinyMCE — Repositori GitHub',
            'url' => 'https://github.com/tinymce/tinymce',
            'domain' => 'github.com/tinymce/tinymce',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek TinyMCE.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'TinyMCE — Paket npm',
            'url' => 'https://www.npmjs.com/package/tinymce',
            'domain' => 'npmjs.com/package/tinymce',
            'description' => 'Informasi paket npm tinymce beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'TinyMCE — Referensi Opsi',
            'url' => 'https://www.tiny.cloud/docs/tinymce/latest/options/',
            'domain' => 'www.tiny.cloud/docs/tinymce/latest/',
            'description' => 'Daftar lengkap opsi inisialisasi TinyMCE seperti toolbar, plugin, skin, dan bahasa.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'TinyMCE — Paket Bahasa',
            'url' => 'https://www.tiny.cloud/docs/tinymce/latest/localization/',
            'domain' => 'www.tiny.cloud/docs/tinymce/latest/',
            'description' => 'Panduan lokalisasi antarmuka TinyMCE dan daftar paket bahasa yang tersedia.',
            'icon' => 'languages',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-tinymce flex-1 bg-slate-50" data-palette="emerald">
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
                            'root_class' => 'ez-tinymce',
                            'css_file' => '/css/ui-tinymce.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/tinymce.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/tinymce/tinymce.min.js'],
                            'code_wrap_class' => 'ez-tm-code-wrap',
                            'code_class' => 'ez-tm-code',
                            'copy_class' => 'ez-tm-copy-btn',
                            'accent' => 'emerald',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBasicSection();
                        $this->renderToolbarSection();
                        $this->renderPluginSection();
                        $this->renderContentSection();
                        $this->renderThemeSection();
                        $this->renderEventSection();
                        $this->renderApiSection();
                        $this->renderConfigSection();
                        $this->renderExampleSection();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/tinymce/tinymce.min.js"></script>
        <script src="/assets/vendor/tinymce/langs/id.js"></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-tm-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tm-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tm-glow-emerald pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tm-glow-sky pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">TinyMCE</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="ez-tm-hero-pill inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-medium">
                            <span class="ez-tm-hero-dot flex h-2 w-2 rounded-full"></span>
                            EazZy UI Library &bull; TinyMCE
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-tm-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-500/20 text-emerald-300 ring-1 ring-emerald-400/30 sm:flex">
                                <i data-lucide="edit-3" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://www.tiny.cloud/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-emerald-200">TinyMCE</a>
                                    <span class="ez-tm-gradient-text">Editor Teks Kaya WYSIWYG</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Panduan untuk menambahkan Rich Text Editor WYSIWYG ke dalam proyek. Pelajari
                                    pemasangan, demo dasar, toolbar, plugin, konten, tema, event, API, hingga
                                    konfigurasi siap salin.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> 14 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> 9 Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#pengantar" class="ez-tm-hero-cta inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5">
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
        <nav class="ez-tinymce-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi TinyMCE">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tinymce-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="ez-tm-toc-tip mt-4 hidden rounded-xl border p-3 lg:block">
                <p class="ez-tm-toc-tip-title text-xs font-semibold">Tips cepat</p>
                <p class="ez-tm-toc-tip-text mt-1 text-xs leading-relaxed">
                    Semua demo di halaman ini berjalan langsung di browser. Ubah toolbar, plugin, konten,
                    tema, atau konfigurasi untuk melihat editor dibangun ulang tanpa kehilangan isi.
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
                    <p class="ez-tm-eyebrow text-xs font-semibold uppercase tracking-wider">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu TinyMCE?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        TinyMCE adalah editor teks kaya (rich text editor) berbasis web yang bersifat WYSIWYG (What You See Is What You Get). Library ini memungkinkan pengguna untuk membuat dan mengedit konten dengan format yang kompleks, mirip seperti menggunakan Microsoft Word, langsung di dalam halaman web.
                    </p>
                    <p>
                        Pelajari lebih lanjut di: <a href="https://www.tiny.cloud/" class="ez-tm-link font-semibold hover:underline" target="_blank" rel="noopener noreferrer">Situs Resmi TinyMCE</a>.
                    </p>
                    <p>
                        Halaman ini memakai library TinyMCE 8.12.0 yang tersedia lokal di
                        <code class="ez-tm-inline-code">assets/vendor/tinymce/tinymce.min.js</code>
                        beserta paket bahasa Indonesia di
                        <code class="ez-tm-inline-code">assets/vendor/tinymce/langs/id.js</code>,
                        keduanya dimuat otomatis oleh controller halaman.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="ez-tm-accent-icon flex h-10 w-10 items-center justify-center rounded-xl text-white">
                                <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($feature['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($feature['text']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="ez-tm-info-box">
                    <i data-lucide="terminal" class="ez-tm-accent-text mt-0.5 h-5 w-5 shrink-0" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            TinyMCE dapat diinstal melalui npm dan file vendornya sudah tersedia lokal di proyek ini.
                            Anda juga dapat menyertakan skrip TinyMCE langsung melalui tag HTML:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-tm-snippet"><code class="language-bash">npm install tinymce</code></pre>
                            <pre class="ez-tm-snippet"><code class="language-javascript">import tinymce from "tinymce";</code></pre>
                        </div>
                        <pre class="ez-tm-snippet ez-tm-snippet-wide"><code class="language-html">&lt;script src="/assets/vendor/tinymce/tinymce.min.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah library dimuat, objek global
                            <code class="ez-tm-inline-code">tinymce</code>
                            dapat dipakai untuk menginisialisasi editor dengan opsi lengkap.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderLegacyGuide(): void
    {
        ?>
        <article id="panduan-pemasangan" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <?php $this->renderCardHead('Panduan', 'heading-panduan-pemasangan', 'Panduan Pemasangan', 'Situs Resmi', 'https://www.tiny.cloud/'); ?>

            <div class="ez-tm-preview">
                <p class="mb-5 text-sm leading-relaxed text-slate-600">
                    Untuk tujuan demonstrasi, kita akan memasang TinyMCE secara manual dengan menyalin file-filenya ke dalam proyek:
                </p>
                <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                    <li>
                        <strong class="text-slate-900">Langkah 1: Buat Folder Tujuan</strong>
                        <p class="mt-1">Buat folder baru di dalam `public/assets/vendor/` bernama `tinymce`.</p>
                    </li>
                    <li>
                        <strong class="text-slate-900">Langkah 2: Salin File Inti</strong>
                        <p class="mt-1">Salin file dan folder berikut dari `node_modules/tinymce/` ke folder tujuan:</p>
                        <ul class="mt-2 list-disc list-inside space-y-1 pl-6 text-slate-500">
                            <li>File `tinymce.min.js`</li>
                            <li>Folder `skins`</li>
                            <li>Folder `themes`</li>
                            <li>Folder `plugins`</li>
                            <li>Folder `icons`</li>
                        </ul>
                    </li>
                    <li>
                        <strong class="text-slate-900">Langkah 3: Muat Skrip di Halaman</strong>
                        <p class="mt-1">Panggil skrip utama TinyMCE dan file inisialisasi kustom Anda di bagian bawah halaman.</p>
                        <pre class="ez-tm-snippet mt-2"><code class="language-html">&lt;!-- Pertama Download TinyMCE --&gt;
npm install tinymce

&lt;!-- Panggil library utama --&gt;
&lt;script src="/assets/vendor/tinymce/tinymce.min.js"&gt;&lt;/script&gt;

&lt;!-- Panggil file inisialisasi Anda --&gt;
&lt;script src="/js/tinymce.js"&gt;&lt;/script&gt;</code></pre>
                    </li>
                </ol>
                <p class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-relaxed text-slate-600">
                    Di proyek ini, <code class="ez-tm-inline-code">config/js-config.php</code> memuat
                    <code class="ez-tm-inline-code">js/basic-js/tinymce.js</code> sebagai module dan controller
                    halaman menginisialisasi seluruh demo TinyMCE dengan paket bahasa yang mengikuti bahasa situs.
                </p>
            </div>
        </article>
        <?php
    }

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Demo Dasar TinyMCE', 'Situs Resmi', 'https://www.tiny.cloud/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ketik langsung pada editor di bawah atau pilih contoh konten cepat. Jumlah kata dan karakter
                        diperbarui otomatis setiap kali konten berubah.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-editor-shell">
                            <label class="ez-tm-sr-only" for="dasar-editor">Editor demo dasar</label>
                            <textarea id="dasar-editor"></textarea>
                        </div>
                        <div class="ez-tm-toolbar ez-tm-toolbar-wrap">
                            <div class="ez-tm-chip-group">
                                <button type="button" class="ez-tm-chip is-active" data-tm-sample="artikel" data-tm-dynamic="sampleArtikel" translate="no">Artikel</button>
                                <button type="button" class="ez-tm-chip" data-tm-sample="tugas" data-tm-dynamic="sampleTugas" translate="no">Daftar Tugas</button>
                                <button type="button" class="ez-tm-chip" data-tm-sample="kutipan" data-tm-dynamic="sampleKutipan" translate="no">Kutipan</button>
                            </div>
                            <button type="button" id="dasar-clear" class="ez-tm-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="dasarClear" translate="no">Kosongkan</span>
                            </button>
                        </div>
                        <p class="ez-tm-meta" id="dasar-status" aria-live="polite" translate="no">Editor siap: 0 kata, 0 karakter.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
tinymce.init({
  selector: "textarea#dasar-editor",
  license_key: "gpl",
  plugins: "lists link code",
  toolbar: "undo redo | blocks | bold italic underline | bullist numlist | link code",
  menubar: false,
  statusbar: false,
  branding: false,
  min_height: 280,
  placeholder: "Tulis konten Anda di sini..."
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderToolbarSection(): void
    {
        ?>
        <section id="toolbar" class="scroll-mt-28" aria-labelledby="heading-toolbar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-toolbar', 'Toolbar & Menubar', 'Dokumentasi Opsi', 'https://www.tiny.cloud/docs/tinymce/latest/options/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih preset toolbar lalu aktifkan atau nonaktifkan menubar dan statusbar. Editor dibangun
                        ulang dengan menyimpan konten yang sedang Anda tulis.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-grid-2">
                            <div class="ez-tm-field">
                                <label for="toolbar-preset" class="ez-tm-field-label">Preset toolbar</label>
                                <select id="toolbar-preset" class="ez-tm-input">
                                    <option value="ringkas">Ringkas</option>
                                    <option value="standar" selected>Standar</option>
                                    <option value="lengkap">Lengkap</option>
                                </select>
                            </div>
                            <div class="ez-tm-field">
                                <span class="ez-tm-field-label">Tampilan</span>
                                <div class="ez-tm-check-grid">
                                    <label class="ez-tm-check" for="toolbar-menubar">
                                        <input type="checkbox" id="toolbar-menubar" checked>
                                        <span>Tampilkan menubar</span>
                                    </label>
                                    <label class="ez-tm-check" for="toolbar-statusbar">
                                        <input type="checkbox" id="toolbar-statusbar">
                                        <span>Tampilkan statusbar</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="ez-tm-editor-shell mt-4">
                            <label class="ez-tm-sr-only" for="toolbar-editor">Editor demo toolbar</label>
                            <textarea id="toolbar-editor"></textarea>
                        </div>

                        <div class="ez-tm-toolbar">
                            <button type="button" id="toolbar-reset" class="ez-tm-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="toolbarReset" translate="no">Atur Ulang</span>
                            </button>
                            <p class="ez-tm-meta" id="toolbar-status" aria-live="polite" translate="no">Preset Standar diterapkan.</p>
                        </div>

                        <div class="ez-tm-code-wrap mt-4">
                            <button type="button" class="ez-tm-copy-btn" data-copy-target="toolbar-code" aria-label="Salin kode">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-tm-code"><code id="toolbar-code" class="language-javascript">tinymce.init({ ... })</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-toolbar', <<<'CODE'
tinymce.init({
  selector: "textarea#toolbar-editor",
  license_key: "gpl",
  plugins: "lists link image code table help wordcount autoresize",
  toolbar: "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image | code",
  menubar: true,
  statusbar: false,
  branding: false,
  min_height: 280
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
                <?php $this->renderCardHead('Fitur 03', 'heading-plugin', 'Plugin TinyMCE', 'Dokumentasi Plugin', 'https://www.tiny.cloud/docs/tinymce/latest/plugins/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Aktifkan atau nonaktifkan plugin bawaan. Setiap perubahan membangun ulang editor,
                        mempertahankan konten, dan memperbarui kode konfigurasi.
                    </p>

                    <div class="ez-tm-demo-card">
                        <p class="ez-tm-group-title">Plugin bawaan</p>
                        <div class="ez-tm-check-grid">
                            <?php foreach (self::PLUGINS as $plugin => $checked): ?>
                                <label class="ez-tm-check" for="plugin-<?= self::e($plugin) ?>">
                                    <input type="checkbox" id="plugin-<?= self::e($plugin) ?>" data-tm-plugin="<?= self::e($plugin) ?>"<?= $checked ? ' checked' : '' ?>>
                                    <span translate="no"><?= self::e($plugin) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="ez-tm-editor-shell mt-4">
                            <label class="ez-tm-sr-only" for="plugin-editor">Editor demo plugin</label>
                            <textarea id="plugin-editor"></textarea>
                        </div>

                        <div class="ez-tm-toolbar">
                            <button type="button" id="plugin-reset" class="ez-tm-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="pluginReset" translate="no">Atur Ulang</span>
                            </button>
                            <p class="ez-tm-meta" id="plugin-status" aria-live="polite" translate="no">8 plugin aktif.</p>
                        </div>

                        <div class="ez-tm-code-wrap mt-4">
                            <button type="button" class="ez-tm-copy-btn" data-copy-target="plugin-config-code" aria-label="Salin kode">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-tm-code"><code id="plugin-config-code" class="language-javascript">tinymce.init({ ... })</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-plugin', <<<'CODE'
tinymce.init({
  selector: "textarea#plugin-editor",
  license_key: "gpl",
  plugins: "lists link image code table help wordcount autoresize",
  toolbar: "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | code | help",
  menubar: false,
  statusbar: true,
  branding: false,
  min_height: 300
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderContentSection(): void
    {
        ?>
        <section id="konten" class="scroll-mt-28" aria-labelledby="heading-konten">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-konten', 'Konten & Mode Baca', 'Dokumentasi API', 'https://www.tiny.cloud/docs/tinymce/latest/apis/tinymce/editor/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Uji operasi konten seperti mengambil HTML, mengganti isi, menyisipkan elemen, dan mengosongkan
                        editor. Mode baca mengunci editor tanpa menghapus konten.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-editor-shell">
                            <label class="ez-tm-sr-only" for="konten-editor">Editor demo konten</label>
                            <textarea id="konten-editor"></textarea>
                        </div>

                        <div class="ez-tm-toolbar ez-tm-toolbar-wrap">
                            <button type="button" id="konten-get" class="ez-tm-btn is-sm">
                                <i data-lucide="code" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="kontenGet" translate="no">Ambil HTML</span>
                            </button>
                            <button type="button" id="konten-set" class="ez-tm-btn is-sm">
                                <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="kontenSetBtn" translate="no">Isi Contoh</span>
                            </button>
                            <button type="button" id="konten-insert" class="ez-tm-btn is-sm">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="kontenInsertBtn" translate="no">Sisipkan Konten</span>
                            </button>
                            <button type="button" id="konten-clear" class="ez-tm-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="kontenClearBtn" translate="no">Kosongkan</span>
                            </button>
                            <button type="button" id="konten-readonly" class="ez-tm-btn is-primary is-sm">
                                <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="kontenReadonlyEnable" translate="no">Aktifkan Mode Baca</span>
                            </button>
                        </div>
                        <p class="ez-tm-meta" id="konten-status" aria-live="polite" translate="no">Editor konten siap.</p>

                        <div class="ez-tm-group-title mt-4">Output HTML</div>
                        <pre class="ez-tm-html-output"><code id="konten-output" translate="no">Belum ada output HTML.</code></pre>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-konten', <<<'CODE'
const editor = tinymce.get("konten-editor");

// Ambil HTML saat ini
const html = editor.getContent();

// Ganti seluruh konten
editor.setContent("<h2>Konten Baru</h2><p>Halo dunia!</p>");

// Sisipkan konten di posisi kursor
editor.insertContent("<p>Paragraf tambahan.</p>");

// Aktifkan mode baca lalu kembali ke mode edit
editor.mode.set("readonly");
editor.mode.set("design");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderThemeSection(): void
    {
        ?>
        <section id="tema" class="scroll-mt-28" aria-labelledby="heading-tema">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://www.tiny.cloud/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna aksen halaman diatur lewat variabel CSS yang di-scope ke halaman ini. Pilih palet untuk
                        melihat perubahan pada tombol dan aksen, lalu uji mode terang serta gelap situs. Seluruh
                        editor TinyMCE mengikuti skin situs secara otomatis.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-grid-2">
                            <div class="ez-tm-field">
                                <label for="tema-palette" class="ez-tm-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-tm-input">
                                    <option value="emerald" selected>Zamrud</option>
                                    <option value="blue">Biru</option>
                                    <option value="indigo">Indigo</option>
                                    <option value="teal">Teal</option>
                                    <option value="amber">Amar</option>
                                </select>
                            </div>
                            <div class="ez-tm-field">
                                <span class="ez-tm-field-label">Mode situs</span>
                                <button type="button" id="tema-theme-toggle" class="ez-tm-btn is-sm">
                                    <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-tm-dynamic="themeToggle" translate="no">Ganti Tema</span>
                                </button>
                            </div>
                        </div>

                        <div class="ez-tm-theme-preview">
                            <span class="ez-tm-theme-badge">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i>
                                <span id="tema-preview-label" data-tm-dynamic="themePreviewLabel" translate="no">Pratinjau palet</span>
                            </span>
                            <div class="ez-tm-theme-content">
                                <div class="ez-tm-theme-color" id="tema-preview-color" aria-hidden="true"></div>
                                <div>
                                    <p class="ez-tm-theme-preview-title" id="tema-preview-title" translate="no">Warna aksen TinyMCE: Zamrud</p>
                                    <p class="ez-tm-readonly">Palet aktif: <span id="tema-palette-active" translate="no">Zamrud</span></p>
                                    <p class="ez-tm-readonly">Skin editor aktif: <span id="tema-skin-active" translate="no">oxide</span></p>
                                    <p class="ez-tm-meta" id="tema-status" aria-live="polite" translate="no">Tema situs: Terang</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
// Warna aksen halaman diatur lewat CSS custom properties
.ez-tinymce[data-palette="blue"] {
  --ez-tm-accent: #2563eb;
  --ez-tm-accent-strong: #1d4ed8;
}

// Skin dan konten editor mengikuti tema situs
const isDark = document.documentElement.getAttribute("data-theme") === "dark";

tinymce.init({
  selector: "textarea#tinymce-editor",
  skin: isDark ? "oxide-dark" : "oxide",
  content_css: isDark ? "dark" : "default",
  content_style: isDark
    ? "body { background-color: #222f3e; color: #f8fafc; }"
    : "body { background-color: #ffffff; color: #111827; }"
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderEventSection(): void
    {
        ?>
        <section id="event" class="scroll-mt-28" aria-labelledby="heading-event">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-event', 'Event & Log Aktivitas', 'Dokumentasi Event', 'https://www.tiny.cloud/docs/tinymce/latest/apis/tinymce/editor/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        TinyMCE memancarkan event saat editor siap, difokuskan, diubah, atau saat riwayat dibatalkan.
                        Gunakan tombol pemicu di bawah untuk mengisi log secara langsung.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-editor-shell">
                            <label class="ez-tm-sr-only" for="event-editor">Editor demo event</label>
                            <textarea id="event-editor"></textarea>
                        </div>

                        <div class="ez-tm-toolbar ez-tm-toolbar-wrap">
                            <button type="button" class="ez-tm-btn is-sm" data-tm-event="set">
                                <span data-tm-dynamic="eventSetBtn" translate="no">Set Konten</span>
                            </button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-event="insert">
                                <span data-tm-dynamic="eventInsertBtn" translate="no">Sisipkan</span>
                            </button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-event="focus">
                                <span data-tm-dynamic="eventFocusBtn" translate="no">Fokus</span>
                            </button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-event="undo">
                                <span data-tm-dynamic="eventUndoBtn" translate="no">Urungkan</span>
                            </button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-event="redo">
                                <span data-tm-dynamic="eventRedoBtn" translate="no">Ulangi</span>
                            </button>
                            <button type="button" id="event-clear" class="ez-tm-btn is-sm">
                                <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="eventClear" translate="no">Bersihkan Log</span>
                            </button>
                        </div>
                        <p class="ez-tm-group-title mt-4">Log event</p>
                        <ol id="event-log" class="ez-tm-event-log" translate="no" aria-live="polite"></ol>
                        <p class="ez-tm-meta" id="event-status" aria-live="polite" translate="no">Belum ada event tercatat.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-event', <<<'CODE'
const editor = tinymce.get("event-editor");

["init", "focus", "blur", "change", "input", "undo", "redo"].forEach((eventName) => {
  editor.on(eventName, () => {
    console.log(eventName, editor.getContent());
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
                <?php $this->renderCardHead('Fitur 07', 'heading-api', 'Menjelajahi API TinyMCE', 'Dokumentasi API', 'https://www.tiny.cloud/docs/tinymce/latest/apis/tinymce/editor/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap editor TinyMCE memiliki method untuk mengelola konten, format, riwayat, fokus, dan mode.
                        Klik tombol di bawah untuk mencobanya langsung pada editor.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-editor-shell">
                            <label class="ez-tm-sr-only" for="api-editor">Editor demo API</label>
                            <textarea id="api-editor"></textarea>
                        </div>

                        <div class="ez-tm-toolbar ez-tm-toolbar-wrap">
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="set-content" translate="no">setContent()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="get-content" translate="no">getContent()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="insert-content" translate="no">insertContent()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="exec-bold" translate="no">execCommand('Bold')</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="undo" translate="no">undo()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="redo" translate="no">redo()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="focus" translate="no">focus()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="save" translate="no">save()</button>
                            <button type="button" class="ez-tm-btn is-sm" data-tm-api="toggle-mode" translate="no">mode.set()</button>
                            <button type="button" id="api-reset" class="ez-tm-btn is-primary is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-tm-dynamic="apiReset" translate="no">Atur Ulang</span>
                            </button>
                        </div>
                        <p class="ez-tm-meta" id="api-status" aria-live="polite" translate="no">Pilih operasi API untuk memulai.</p>

                        <div class="ez-tm-group-title mt-4">Output API</div>
                        <pre class="ez-tm-html-output"><code id="api-output" translate="no">Belum ada output.</code></pre>

                        <div class="ez-tm-method-list">
                            <?php foreach (self::API_METHODS as $method): ?>
                                <div class="ez-tm-method-item">
                                    <code class="ez-tm-method-signature" translate="no"><?= self::e($method['signature']) ?></code>
                                    <p class="ez-tm-method-desc"><?= self::e($method['description']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const editor = tinymce.get("api-editor");

editor.setContent("<h2>Konten Baru</h2><p>Halo dunia!</p>");
console.log(editor.getContent());
editor.insertContent("<p>Paragraf tambahan.</p>");
editor.execCommand("Bold");
editor.undoManager.undo();
editor.undoManager.redo();
editor.focus();
editor.save();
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
                <?php $this->renderCardHead('Fitur 08', 'heading-konfigurasi', 'Konfigurasi Interaktif', 'Dokumentasi Opsi', 'https://www.tiny.cloud/docs/tinymce/latest/options/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur tinggi minimum, toolbar, menubar, statusbar, dan branding. Editor dibangun ulang
                        otomatis sambil mempertahankan konten dan kode konfigurasi diperbarui.
                    </p>

                    <div class="ez-tm-demo-card">
                        <div class="ez-tm-builder-layout">
                            <div class="ez-tm-builder-controls">
                                <div class="ez-tm-grid-2">
                                    <div class="ez-tm-field">
                                        <label for="konfigurasi-preset" class="ez-tm-field-label">Preset toolbar</label>
                                        <select id="konfigurasi-preset" class="ez-tm-input">
                                            <option value="ringkas">Ringkas</option>
                                            <option value="standar">Standar</option>
                                            <option value="lengkap" selected>Lengkap</option>
                                        </select>
                                    </div>
                                    <div class="ez-tm-field">
                                        <label for="konfigurasi-height" class="ez-tm-field-label">Tinggi minimum: <output id="konfigurasi-height-value" translate="no">300</output> px</label>
                                        <input type="range" id="konfigurasi-height" class="ez-tm-range" min="200" max="600" step="20" value="300">
                                    </div>
                                </div>
                                <div class="ez-tm-check-grid">
                                    <label class="ez-tm-check" for="konfigurasi-menubar">
                                        <input type="checkbox" id="konfigurasi-menubar" checked>
                                        <span>Tampilkan menubar</span>
                                    </label>
                                    <label class="ez-tm-check" for="konfigurasi-statusbar">
                                        <input type="checkbox" id="konfigurasi-statusbar">
                                        <span>Tampilkan statusbar</span>
                                    </label>
                                    <label class="ez-tm-check" for="konfigurasi-branding">
                                        <input type="checkbox" id="konfigurasi-branding">
                                        <span>Tampilkan branding</span>
                                    </label>
                                </div>
                                <div class="ez-tm-toolbar">
                                    <button type="button" id="konfigurasi-reset" class="ez-tm-btn is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-tm-dynamic="konfigurasiReset" translate="no">Atur Ulang</span>
                                    </button>
                                    <p class="ez-tm-meta" id="konfigurasi-status" aria-live="polite" translate="no">Konfigurasi diterapkan.</p>
                                </div>
                            </div>

                            <div class="ez-tm-builder-output">
                                <div class="ez-tm-editor-shell">
                                    <label class="ez-tm-sr-only" for="konfigurasi-editor">Editor demo konfigurasi</label>
                                    <textarea id="konfigurasi-editor"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="ez-tm-code-wrap mt-4">
                            <button type="button" class="ez-tm-copy-btn" data-copy-target="konfigurasi-code" aria-label="Salin kode">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-tm-code"><code id="konfigurasi-code" class="language-javascript">tinymce.init({ ... })</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-konfigurasi', <<<'CODE'
tinymce.init({
  selector: "textarea#konfigurasi-editor",
  license_key: "gpl",
  plugins: "lists link image code table wordcount",
  toolbar: "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | code",
  menubar: true,
  statusbar: false,
  branding: false,
  min_height: 300
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderExampleSection(): void
    {
        ?>
        <section id="contoh" class="scroll-mt-28" aria-labelledby="heading-contoh">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-contoh', 'Contoh Penerapan', 'Situs Resmi', 'https://www.tiny.cloud/'); ?>

                <div class="ez-tm-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Berikut adalah contoh penerapan TinyMCE. Cukup sediakan sebuah elemen `textarea` dengan ID yang sesuai.
                    </p>

                    <div class="ez-tm-demo-card mb-6">
                        <div class="ez-tm-editor-shell">
                            <label class="ez-tm-sr-only" for="tinymce-editor">Editor contoh penerapan</label>
                            <textarea id="tinymce-editor" class="w-full"></textarea>
                        </div>
                    </div>

                    <p class="text-sm leading-relaxed text-slate-600 md:text-base">
                        File `tinymce.js` akan secara otomatis mencari `textarea` dengan ID `tinymce-editor` dan mengubahnya menjadi editor teks.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Controller halaman menyimpan konten sebelum membangun ulang editor, sehingga tema gelap,
                        pergantian bahasa, dan perubahan konfigurasi tidak menghapus tulisan Anda.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-contoh', <<<'CODE'
tinymce.init({
  selector: "textarea#tinymce-editor",
  license_key: "gpl",
  plugins: "lists link image code table help wordcount autoresize",
  toolbar: "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image | code",
  menubar: true,
  min_height: 600,
  statusbar: false,
  branding: false,
  content_style: "body { font-family: Helvetica, Arial, sans-serif; font-size: 16px; }"
});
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
                    <p class="ez-tm-eyebrow text-xs font-semibold uppercase tracking-wider">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat TinyMCE</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        TinyMCE membantu Anda menghadirkan editor teks kaya yang konsisten, lengkap, dan mudah disesuaikan dengan kebutuhan aplikasi.
                    </p>
                </header>

                <ul class="mt-6 space-y-4">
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

    private function renderTips(): void
    {
        ?>
        <section id="tips" class="scroll-mt-28" aria-labelledby="heading-tips">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="ez-tm-eyebrow text-xs font-semibold uppercase tracking-wider">Praktik Terbaik</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips TinyMCE</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        TinyMCE mudah dipasang, tetapi perhatikan pemuatan vendor, isolasi area editor, lokalisasi paket bahasa, dan penyimpanan konten agar pengalaman pengguna tetap konsisten.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="ez-tm-accent-icon flex h-10 w-10 items-center justify-center rounded-xl text-white">
                                <i data-lucide="<?= self::e($tip['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($tip['title']) ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($tip['text']) ?></p>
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
                    <p class="ez-tm-eyebrow text-xs font-semibold uppercase tracking-wider">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi TinyMCE berikut untuk memahami instalasi, opsi tampilan, API, event,
                        lokalisasi, dan pembaruan terbaru.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-emerald-200 hover:bg-white">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white shadow-md <?= self::e($doc['icon_bg']) ?>">
                                    <i data-lucide="<?= self::e($doc['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900 <?= self::e($doc['accent']) ?>"><?= self::e($doc['title']) ?></span>
                                    <span class="mt-0.5 block truncate text-xs font-medium text-slate-500"><?= self::e($doc['domain']) ?></span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600"><?= self::e($doc['description']) ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $linkLabel, string $linkUrl): void
    {
        ?>
        <header class="ez-tm-card-head">
            <div class="min-w-0">
                <p class="ez-tm-eyebrow text-xs font-semibold uppercase tracking-wider"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($linkUrl) ?>" target="_blank" rel="noopener noreferrer" class="ez-tm-link inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold transition-colors">
                <?= self::e($linkLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code, string $language = 'javascript'): void
    {
        ?>
        <div class="border-t border-slate-200 px-6 py-5 md:px-8 md:py-6">
            <div class="ez-tm-code-wrap">
                <button type="button" class="ez-tm-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin kode">
                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                </button>
                <pre class="ez-tm-code"><code id="<?= self::e($codeId) ?>" class="language-<?= self::e($language) ?>"><?= self::e($code) ?></code></pre>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TinymcePage())->render();
