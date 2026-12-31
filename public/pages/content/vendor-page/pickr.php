<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class PickrPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'pipette', 'label' => 'Dasar'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema'],
        ['href' => '#format', 'icon' => 'braces', 'label' => 'Format'],
        ['href' => '#komponen', 'icon' => 'sliders-horizontal', 'label' => 'Komponen'],
        ['href' => '#swatch', 'icon' => 'grid-3x3', 'label' => 'Swatch'],
        ['href' => '#inline', 'icon' => 'layout-grid', 'label' => 'Inline'],
        ['href' => '#posisi', 'icon' => 'move-horizontal', 'label' => 'Posisi'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#event', 'icon' => 'radio', 'label' => 'Event'],
        ['href' => '#konfigurasi', 'icon' => 'settings-2', 'label' => 'Konfigurasi'],
        ['href' => '#contoh', 'icon' => 'file-text', 'label' => 'Contoh Penerapan'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'feather',
            'title' => 'Tanpa Dependensi',
            'text' => 'Dibuat dengan Vanilla JS sehingga ringan, cepat, dan tidak menambah beban dependensi eksternal.',
        ],
        [
            'icon' => 'palette',
            'title' => 'Kaya Format Warna',
            'text' => 'Mendukung HEX, RGB, HSL, HSV, dan CMYK dengan keluaran yang dapat dipilih sesuai kebutuhan.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Mudah Dikustomisasi',
            'text' => 'Atur komponen, tema, swatch, posisi, dan label i18n langsung melalui satu objek opsi.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'feather',
            'color' => 'text-green-500',
            'title' => 'Sangat Ringan & Tanpa Dependensi',
            'text' => 'Dibangun dengan Vanilla JS, memastikan ukuran file kecil dan performa cepat tanpa beban tambahan.',
        ],
        [
            'icon' => 'sliders',
            'color' => 'text-blue-500',
            'title' => 'Fleksibel & Dapat Dikustomisasi',
            'text' => 'Menyediakan banyak opsi konfigurasi, tema, dan komponen untuk menyesuaikan tampilan dan fungsionalitas.',
        ],
        [
            'icon' => 'brush',
            'color' => 'text-purple-500',
            'title' => 'Dukungan Berbagai Format Warna',
            'text' => 'Mendukung format warna umum seperti HEX, RGB, HSL, HSVA, dan CMYK.',
        ],
        [
            'icon' => 'smartphone',
            'color' => 'text-red-500',
            'title' => 'Responsif & Mobile-Friendly',
            'text' => 'Antarmuka yang responsif memastikan pengalaman yang baik di berbagai ukuran layar.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'package-check',
            'title' => 'Muat CSS dan JS sekali',
            'text' => 'Sertakan classic.min.css dan pickr.min.js satu kali, lalu periksa window.Pickr sebelum inisialisasi.',
        ],
        [
            'icon' => 'layout-grid',
            'title' => 'Batasi area aplikasi Pickr',
            'text' => 'Gunakan opsi container dan appClass agar elemen .pcr-app tetap berada di dalam root .ez-pickr sehingga mudah di-scope dan mengikuti mode gelap.',
        ],
        [
            'icon' => 'languages',
            'title' => 'Terjemahkan label bawaan',
            'text' => 'Lewati objek i18n ke Pickr dan bangun ulang instance saat bahasa situs berubah agar label tombol serta ARIA tetap sesuai.',
        ],
        [
            'icon' => 'save',
            'title' => 'Simpan state sebelum rebuild',
            'text' => 'Saat membangun ulang picker, simpan warna terpilih lalu jadikan nilai default agar pilihan pengguna tidak hilang.',
        ],
    ];

    private const API_METHODS = [
        ['signature' => 'Pickr.create(options)', 'description' => 'Membuat instance Pickr baru dengan opsi tema, komponen, swatch, posisi, dan i18n.'],
        ['signature' => 'on(event, callback)', 'description' => 'Mendaftarkan listener untuk event init, save, change, show, hide, clear, cancel, dan swatchselect.'],
        ['signature' => 'off(event, callback)', 'description' => 'Melepaskan listener event yang sebelumnya didaftarkan pada instance.'],
        ['signature' => 'show() / hide()', 'description' => 'Membuka atau menutup panel pemilih warna secara terprogram.'],
        ['signature' => 'setColor(color)', 'description' => 'Mengatur warna aktif dari string HEX, RGB, HSL, HSV, atau CMYK; setColor(null) membersihkan warna.'],
        ['signature' => 'setHSVA(h, s, v, a)', 'description' => 'Mengatur warna aktif menggunakan nilai hue, saturation, value, dan alpha.'],
        ['signature' => 'setColorRepresentation(type)', 'description' => 'Mengubah representasi keluaran yang aktif seperti HEXA, RGBA, HSLA, HSVA, atau CMYK.'],
        ['signature' => 'getColor() / getSelectedColor()', 'description' => 'Mengambil objek warna aktif atau warna terakhir yang disimpan beserta method konversinya.'],
        ['signature' => 'applyColor()', 'description' => 'Menerapkan warna aktif ke tombol pemicu dan memicu event save.'],
        ['signature' => 'addSwatch(color) / removeSwatch(index)', 'description' => 'Menambah atau menghapus swatch warna secara dinamis pada panel Pickr.'],
        ['signature' => 'disable() / enable()', 'description' => 'Menonaktifkan atau mengaktifkan kembali tombol pemicu Pickr.'],
        ['signature' => 'isOpen()', 'description' => 'Mengembalikan true bila panel pemilih warna sedang terbuka.'],
        ['signature' => 'destroy() / destroyAndRemove()', 'description' => 'Melepaskan event listener dan menghapus elemen Pickr dari halaman.'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Pickr — Situs Resmi',
            'url' => 'https://simonwep.github.io/pickr/',
            'domain' => 'simonwep.github.io/pickr/',
            'description' => 'Halaman demo interaktif, tema, dan dokumentasi resmi Pickr.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'Pickr — Repositori GitHub',
            'url' => 'https://github.com/simonwep/pickr',
            'domain' => 'github.com/simonwep/pickr',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi proyek Pickr.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Pickr — Paket npm',
            'url' => 'https://www.npmjs.com/package/@simonwep/pickr',
            'domain' => 'npmjs.com/package/@simonwep/pickr',
            'description' => 'Informasi paket npm @simonwep/pickr beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'Pickr — Opsi & API README',
            'url' => 'https://github.com/simonwep/pickr#options',
            'domain' => 'github.com/simonwep/pickr',
            'description' => 'Referensi opsi, method, event, dan tema bawaan Pickr di README resmi.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'Pickr — Rilis GitHub',
            'url' => 'https://github.com/simonwep/pickr/releases',
            'domain' => 'github.com/simonwep/pickr/releases',
            'description' => 'Daftar rilis versi, perbaikan bug, dan perubahan terbaru pustaka Pickr.',
            'icon' => 'history',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'MDN — Clipboard API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Clipboard_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dokumentasi Clipboard API yang dipakai tombol salin kode di halaman ini.',
            'icon' => 'clipboard',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-pickr flex-1 bg-slate-50" data-palette="rose">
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
                            'root_class' => 'ez-pickr',
                            'css_file' => '/css/ui-pickr.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/pickr.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/pickr/pickr.min.js'],
                            'code_wrap_class' => 'ez-pk-code-wrap',
                            'code_class' => 'ez-pk-code',
                            'copy_class' => 'ez-pk-copy-btn',
                            'accent' => 'rose',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBasicSection();
                        $this->renderThemeSection();
                        $this->renderFormatSection();
                        $this->renderComponentsSection();
                        $this->renderSwatchSection();
                        $this->renderInlineSection();
                        $this->renderPositionSection();
                        $this->renderApiSection();
                        $this->renderEventSection();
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
        <script src="/assets/vendor/pickr/pickr.min.js"></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-pk-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-pk-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-pk-glow-rose pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-pk-glow-amber pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Pickr</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-rose-400/25 bg-rose-400/10 px-4 py-1.5 text-xs font-medium text-rose-200">
                            <span class="flex h-2 w-2 rounded-full bg-rose-400"></span>
                            EazZy UI Library &bull; Pickr
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-pk-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-300 ring-1 ring-rose-400/30 sm:flex">
                                <i data-lucide="palette" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://simonwep.github.io/pickr/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-rose-200">Pickr</a>
                                    <span class="ez-pk-gradient-text">Pemilih Warna Interaktif</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Library JavaScript Ringan untuk Pemilih Warna Interaktif. Pelajari pemasangan, demo
                                    dasar, tema, format warna, komponen, swatch, mode inline, posisi, API, event, hingga
                                    konfigurasi siap salin.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-rose-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> 12+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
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
        <nav class="ez-pickr-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Pickr">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-pickr-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-rose-100 bg-rose-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-rose-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-rose-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Klik tombol warna untuk membuka palet
                    Pickr lalu ubah warna, swatch, atau posisi untuk melihat perubahannya.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Pickr?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Pickr adalah library JavaScript pemilih warna yang modern, minimalis, dan sangat fleksibel. Dibuat tanpa dependensi (Vanilla JS), Pickr ringan, responsif, dan mendukung berbagai format warna seperti HEX, RGB, HSL, HSVA, dan CMYK. Ini adalah solusi ideal untuk aplikasi yang membutuhkan fitur pemilihan warna yang canggih namun dengan footprint yang kecil.
                    </p>
                    <p>
                        Pickr menawarkan pengalaman pengguna yang intuitif dengan antarmuka yang bersih, dan menyediakan banyak opsi kustomisasi untuk menyesuaikan tampilannya agar sesuai dengan desain proyek Anda.
                    </p>
                    <p>
                        Pelajari lebih lanjut dan jelajahi semua fiturnya di:
                        <a href="https://simonwep.github.io/pickr/" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">simonwep.github.io/pickr/</a>.
                    </p>
                    <p>
                        Halaman ini memakai library Pickr yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/pickr/pickr.min.js</code>
                        beserta CSS tema
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/pickr/css/classic.min.css</code>,
                        keduanya dimuat satu kali melalui tag HTML.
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

                <div class="ez-pk-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Pickr dapat diinstal melalui npm dan file vendornya sudah tersedia lokal di proyek ini.
                            Anda juga dapat menyertakan CSS tema dan JavaScript Pickr langsung melalui tag HTML:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-pk-snippet"><code class="language-bash">npm install @simonwep/pickr</code></pre>
                            <pre class="ez-pk-snippet"><code class="language-javascript">import Pickr from "@simonwep/pickr";</code></pre>
                        </div>
                        <pre class="ez-pk-snippet ez-pk-snippet-wide"><code class="language-html">&lt;link rel="stylesheet" href="/assets/vendor/pickr/css/classic.min.css"&gt;
&lt;script src="/assets/vendor/pickr/pickr.min.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah library dimuat, kelas global
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">Pickr</code>
                            dapat dipakai untuk membuat pemilih warna dengan opsi lengkap.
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
        <article id="panduan-lengkap" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <?php $this->renderCardHead('Panduan', 'heading-panduan-lengkap', 'Panduan Pemasangan', 'Dokumentasi Resmi', 'https://simonwep.github.io/pickr/'); ?>

            <div class="ez-pk-preview">
                <p class="mb-5 text-sm leading-relaxed text-slate-600">
                    Ikuti langkah-langkah berikut untuk mengintegrasikan Pickr ke dalam proyek Anda:
                </p>
                <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                    <li>
                        <strong class="text-slate-900">Instalasi via npm:</strong>
                        <p class="mt-1">Buka terminal di direktori root proyek Anda dan jalankan perintah:</p>
                        <pre class="ez-pk-snippet mt-2"><code class="language-bash">npm install @simonwep/pickr</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Sertakan CSS Pickr:</strong>
                        <p class="mt-1">Salin file CSS tema Pickr yang Anda inginkan (misalnya `classic.min.css`) dari `node_modules/@simonwep/pickr/dist/themes/` ke `public/assets/vendor/pickr/css/` Anda. Kemudian sertakan di bagian `&lt;head&gt;` HTML Anda:</p>
                        <pre class="ez-pk-snippet mt-2"><code class="language-html">&lt;link rel=&quot;stylesheet&quot; href=&quot;/assets/vendor/pickr/css/classic.min.css&quot;&gt;</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Sertakan JavaScript Pickr:</strong>
                        <p class="mt-1">Salin `pickr.min.js` dari `node_modules/@simonwep/pickr/dist/` ke `public/assets/vendor/pickr/js/`. Kemudian sertakan di bagian bawah `&lt;/body&gt;` HTML Anda (sebelum skrip khusus halaman Anda):</p>
                        <pre class="ez-pk-snippet mt-2"><code class="language-html">&lt;script src=&quot;/assets/vendor/pickr/pickr.min.js&quot;&gt;&lt;/script&gt;</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Buat Struktur HTML untuk Color Picker:</strong>
                        <p class="mt-1">Siapkan elemen HTML tempat Pickr akan diikat. Misalnya, sebuah `div` atau `input`:</p>
                        <pre class="ez-pk-snippet mt-2"><code class="language-html">&lt;div class=&quot;color-picker-instance&quot;&gt;&lt;/div&gt;</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Inisialisasi dengan JavaScript Halaman:</strong>
                        <p class="mt-1">Tambahkan logika inisialisasi Pickr di file JavaScript khusus halaman Anda (`public/js/basic/pickr.js`).</p>
                        <pre class="ez-pk-snippet mt-2"><code class="language-javascript">// Contoh Kode JavaScript (akan ada di public/js/basic/pickr.js)
document.addEventListener('DOMContentLoaded', function () {
    // Logika inisialisasi Pickr Anda di sini
});</code></pre>
                    </li>
                </ol>
            </div>
        </article>
        <?php
    }

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Demo Dasar Pickr', 'Situs Resmi', 'https://simonwep.github.io/pickr/'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Klik tombol warna untuk membuka panel Pickr. Pilih warna dari palet, lalu simpan untuk melihat
                        nilainya berubah pada pratinjau dan kode di bawah.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div class="ez-pk-swatch-preview" id="dasar-swatch" aria-hidden="true"></div>
                                    <div id="dasar-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="dasar-app-host" class="ez-pk-app-host"></div>
                                </div>
                                <p class="ez-pk-meta">Nilai warna aktif</p>
                                <dl class="ez-pk-output-grid">
                                    <div class="ez-pk-output-item">
                                        <dt>HEX</dt>
                                        <dd id="dasar-hex" translate="no">#2563EB</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>RGB</dt>
                                        <dd id="dasar-rgb" translate="no">rgb(37, 99, 235)</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>HSL</dt>
                                        <dd id="dasar-hsl" translate="no">hsl(221, 83%, 53%)</dd>
                                    </div>
                                </dl>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Pilih cepat</p>
                                <div class="ez-pk-chip-group">
                                    <button type="button" class="ez-pk-chip is-active" data-pickr-dasar-color="#2563eb">Biru</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-dasar-color="#e11d48">Mawar</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-dasar-color="#059669">Zamrud</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-dasar-color="#d97706">Amar</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-dasar-color="#7c3aed">Ungu</button>
                                </div>
                                <p class="ez-pk-meta" id="dasar-status" aria-live="polite" translate="no">Warna dipilih: #2563EB.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#2563EB",
  components: {
    preview: true,
    opacity: true,
    hue: true,
    interaction: {
      hex: true,
      rgba: true,
      hsla: true,
      hsva: true,
      input: true,
      clear: true,
      save: true
    }
  }
});

pickr.on("save", (color) => {
  console.log(color.toHEXA().toString());
});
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
                <?php $this->renderCardHead('Fitur 02', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://simonwep.github.io/pickr/'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna aksen demo Pickr diatur lewat variabel CSS kustom yang di-scope ke halaman ini. Pilih
                        palet untuk melihat perubahan pada semua tombol dan panel Pickr, lalu uji mode terang dan gelap situs.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-grid-2">
                            <div class="ez-pk-field">
                                <label for="tema-palette" class="ez-pk-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-pk-input">
                                    <option value="rose" selected>Mawar</option>
                                    <option value="blue">Biru</option>
                                    <option value="indigo">Indigo</option>
                                    <option value="emerald">Zamrud</option>
                                    <option value="amber">Amar</option>
                                </select>
                            </div>
                            <div class="ez-pk-field">
                                <span class="ez-pk-field-label">Mode situs</span>
                                <button type="button" id="tema-theme-toggle" class="ez-pk-btn is-sm">
                                    <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-pickr-dynamic="themeToggle" translate="no">Ganti Tema</span>
                                </button>
                            </div>
                        </div>

                        <div class="ez-pk-theme-preview">
                            <span class="ez-pk-theme-badge">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i>
                                <span id="tema-preview-label" translate="no">Pratinjau palet</span>
                            </span>
                            <div class="ez-pk-theme-content">
                                <div class="ez-pk-theme-color" id="tema-preview-color" aria-hidden="true"></div>
                                <div>
                                    <p class="ez-pk-theme-preview-title" id="tema-preview-title" translate="no">Warna aksen Pickr: Mawar</p>
                                    <p class="ez-pk-readonly">Palet aktif: <span id="tema-palette-active" translate="no">Mawar</span></p>
                                    <p class="ez-pk-meta" id="tema-status" aria-live="polite" translate="no">Tema situs: Terang</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
// Warna aksen halaman diatur lewat CSS custom properties
.ez-pickr[data-palette="emerald"] {
  --ez-pk-accent: #059669;
  --ez-pk-accent-strong: #047857;
}

// Panel Pickr mengikuti variabel yang sama
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#059669",
  appClass: "ez-pk-app"
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormatSection(): void
    {
        ?>
        <section id="format" class="scroll-mt-28" aria-labelledby="heading-format">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-format', 'Format Warna & Representasi', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pickr mendukung HEX, RGB, HSL, HSV, dan CMYK. Ubah representasi aktif melalui tombol format
                        atau ganti warna untuk melihat konversi seluruh format secara langsung.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div class="ez-pk-swatch-preview" id="format-swatch" aria-hidden="true"></div>
                                    <div id="format-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="format-app-host" class="ez-pk-app-host"></div>
                                </div>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Representasi aktif</p>
                                <div class="ez-pk-chip-group">
                                    <button type="button" class="ez-pk-chip is-active" data-pickr-format="HEXA">HEX</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-format="RGBA">RGBA</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-format="HSLA">HSLA</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-format="HSVA">HSVA</button>
                                    <button type="button" class="ez-pk-chip" data-pickr-format="CMYK">CMYK</button>
                                </div>
                                <dl class="ez-pk-output-grid">
                                    <div class="ez-pk-output-item">
                                        <dt>HEX</dt>
                                        <dd id="format-hex" translate="no">#3B82F6</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>RGBA</dt>
                                        <dd id="format-rgba" translate="no">rgba(59, 130, 246, 1)</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>HSLA</dt>
                                        <dd id="format-hsla" translate="no">hsla(217, 91%, 60%, 1)</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>HSVA</dt>
                                        <dd id="format-hsva" translate="no">hsva(217, 91%, 96%, 1)</dd>
                                    </div>
                                    <div class="ez-pk-output-item">
                                        <dt>CMYK</dt>
                                        <dd id="format-cmyk" translate="no">cmyk(76%, 47%, 0%, 4%)</dd>
                                    </div>
                                </dl>
                                <p class="ez-pk-meta" id="format-status" aria-live="polite" translate="no">Representasi aktif: HEXA.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-format', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#3B82F6",
  defaultRepresentation: "HEXA",
  components: {
    interaction: {
      hex: true,
      rgba: true,
      hsla: true,
      hsva: true,
      cmyk: true,
      input: true,
      clear: true,
      save: true
    }
  }
});

const color = pickr.getColor();
console.log(color.toHEXA().toString());
console.log(color.toRGBA().toString(0));
console.log(color.toHSLA().toString(0));
console.log(color.toHSVA().toString(0));
console.log(color.toCMYK().toString(0));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderComponentsSection(): void
    {
        ?>
        <section id="komponen" class="scroll-mt-28" aria-labelledby="heading-komponen">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-komponen', 'Komponen & Interaksi', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Aktifkan atau nonaktifkan komponen tampilan dan interaksi. Setiap perubahan membangun ulang
                        panel Pickr dan memperbarui kode konfigurasi yang dihasilkan.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div id="komponen-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="komponen-app-host" class="ez-pk-app-host"></div>
                                </div>
                                <p class="ez-pk-meta" id="komponen-status" aria-live="polite" translate="no">Semua komponen utama aktif.</p>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Komponen tampilan</p>
                                <div class="ez-pk-check-grid">
                                    <label class="ez-pk-check" for="komponen-preview">
                                        <input type="checkbox" id="komponen-preview" checked>
                                        <span>Preview</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-opacity">
                                        <input type="checkbox" id="komponen-opacity" checked>
                                        <span>Opacity</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-hue">
                                        <input type="checkbox" id="komponen-hue" checked>
                                        <span>Hue</span>
                                    </label>
                                </div>
                                <p class="ez-pk-group-title mt-4">Interaksi</p>
                                <div class="ez-pk-check-grid">
                                    <label class="ez-pk-check" for="komponen-hex">
                                        <input type="checkbox" id="komponen-hex" checked>
                                        <span>HEX</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-rgba">
                                        <input type="checkbox" id="komponen-rgba" checked>
                                        <span>RGBA</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-hsla">
                                        <input type="checkbox" id="komponen-hsla" checked>
                                        <span>HSLA</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-hsva">
                                        <input type="checkbox" id="komponen-hsva" checked>
                                        <span>HSVA</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-cmyk">
                                        <input type="checkbox" id="komponen-cmyk">
                                        <span>CMYK</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-input">
                                        <input type="checkbox" id="komponen-input" checked>
                                        <span>Input</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-clear">
                                        <input type="checkbox" id="komponen-clear" checked>
                                        <span>Clear</span>
                                    </label>
                                    <label class="ez-pk-check" for="komponen-save">
                                        <input type="checkbox" id="komponen-save" checked>
                                        <span>Save</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="ez-pk-code-wrap mt-4">
                            <button type="button" class="ez-pk-copy-btn" data-copy-target="komponen-code" aria-label="Salin kode">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-pk-code"><code id="komponen-code" class="language-javascript">Pickr.create({ ... })</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-komponen', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#7C3AED",
  components: {
    preview: true,
    opacity: true,
    hue: true,
    interaction: {
      hex: true,
      rgba: true,
      hsla: true,
      hsva: true,
      cmyk: false,
      input: true,
      clear: true,
      save: true
    }
  }
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSwatchSection(): void
    {
        ?>
        <section id="swatch" class="scroll-mt-28" aria-labelledby="heading-swatch">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-swatch', 'Swatch Warna', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tampilkan deretan swatch siap pakai di bawah panel Pickr. Tambahkan warna aktif sebagai swatch
                        baru atau atur ulang daftar ke pilihan bawaan.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div id="swatch-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="swatch-app-host" class="ez-pk-app-host"></div>
                                </div>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Kelola swatch</p>
                                <div class="ez-pk-toolbar ez-pk-toolbar-wrap">
                                    <button type="button" id="swatch-add" class="ez-pk-btn is-primary is-sm">
                                        <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-pickr-dynamic="swatchAdd" translate="no">Tambah Warna</span>
                                    </button>
                                    <button type="button" id="swatch-reset" class="ez-pk-btn is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-pickr-dynamic="swatchReset" translate="no">Atur Ulang</span>
                                    </button>
                                </div>
                                <p class="ez-pk-meta" id="swatch-count" translate="no">8 swatch tersedia.</p>
                                <p class="ez-pk-meta" id="swatch-status" aria-live="polite" translate="no">Pilih swatch atau simpan warna untuk memulai.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-swatch', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#F43F5E",
  swatches: [
    "#F43F5E", "#FB923C", "#FACC15", "#4ADE80",
    "#22D3EE", "#60A5FA", "#A78BFA", "#F472B6"
  ]
});

// Tambah swatch baru secara dinamis
pickr.addSwatch("#0F172A");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderInlineSection(): void
    {
        ?>
        <section id="inline" class="scroll-mt-28" aria-labelledby="heading-inline">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-inline', 'Mode Inline', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Dengan opsi <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">inline: true</code>
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">showAlways: true</code>,
                        panel Pickr selalu terbuka di dalam halaman tanpa tombol pemicu.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-inline-layout">
                            <div class="ez-pk-inline-stage">
                                <div id="inline-picker-anchor" class="ez-pk-inline-anchor"></div>
                                <div id="inline-app-host" class="ez-pk-app-host"></div>
                            </div>
                            <div>
                                <div class="ez-pk-swatch-preview" id="inline-swatch" aria-hidden="true"></div>
                                <p class="ez-pk-output-item mt-4">
                                    <span class="ez-pk-field-label">Warna aktif</span>
                                    <strong id="inline-hex" translate="no">#3B82F6</strong>
                                </p>
                                <p class="ez-pk-meta" id="inline-status" aria-live="polite" translate="no">Warna inline dipilih: #3B82F6.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-inline', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker-inline",
  theme: "classic",
  inline: true,
  showAlways: true,
  default: "#3B82F6"
});

pickr.on("change", (color) => {
  document.getElementById("inline-hex").textContent = color.toHEXA().toString();
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPositionSection(): void
    {
        $positions = [
            'bottom-start' => 'Bawah Awal',
            'bottom-middle' => 'Bawah Tengah',
            'bottom-end' => 'Bawah Akhir',
            'top-start' => 'Atas Awal',
            'top-middle' => 'Atas Tengah',
            'top-end' => 'Atas Akhir',
            'left-middle' => 'Kiri Tengah',
            'right-middle' => 'Kanan Tengah',
        ];
        ?>
        <section id="posisi" class="scroll-mt-28" aria-labelledby="heading-posisi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-posisi', 'Posisi Panel Pickr', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur arah munculnya panel Pickr terhadap tombol pemicu menggunakan opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">position</code>.
                        Pilih posisi lalu buka panel untuk memeriksa hasilnya.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-grid-2">
                            <div class="ez-pk-field">
                                <label for="posisi-select" class="ez-pk-field-label">Posisi panel</label>
                                <select id="posisi-select" class="ez-pk-input">
                                    <?php foreach ($positions as $value => $label): ?>
                                        <option value="<?= self::e($value) ?>"<?= $value === 'bottom-middle' ? ' selected' : '' ?>><?= self::e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="ez-pk-field">
                                <span class="ez-pk-field-label">Aksi</span>
                                <button type="button" id="posisi-open" class="ez-pk-btn is-primary is-sm">
                                    <i data-lucide="pipette" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-pickr-dynamic="posisiOpen" translate="no">Buka Picker</span>
                                </button>
                            </div>
                        </div>
                        <div class="ez-pk-anchor-wrap mt-4">
                            <div id="posisi-picker-anchor" class="ez-pk-anchor"></div>
                            <div id="posisi-app-host" class="ez-pk-app-host"></div>
                        </div>
                        <p class="ez-pk-meta" id="posisi-status" aria-live="polite" translate="no">Posisi panel: Bawah Tengah.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-posisi', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#0EA5E9",
  position: "bottom-middle"
});

// Buka panel untuk memeriksa posisi
pickr.show();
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
                <?php $this->renderCardHead('Fitur 08', 'heading-api', 'Menjelajahi API Pickr', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap instance Pickr memiliki method untuk membuka panel, mengatur warna, mengelola swatch,
                        membaca nilai aktif, hingga menghapus instance. Klik tombol di bawah untuk mencobanya langsung.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div id="api-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="api-app-host" class="ez-pk-app-host"></div>
                                </div>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Operasi API</p>
                                <div class="ez-pk-toolbar ez-pk-toolbar-wrap">
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="show">show()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="hide">hide()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="set-color">setColor('#e11d48')</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="clear">setColor(null)</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="disable">disable()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="enable">enable()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="is-open">isOpen()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-api="get-color">getColor().toHEXA()</button>
                                    <button type="button" id="api-reset" class="ez-pk-btn is-primary is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-pickr-dynamic="apiReset" translate="no">Atur Ulang</span>
                                    </button>
                                </div>
                                <p class="ez-pk-meta" id="api-status" aria-live="polite" translate="no">Pilih operasi API untuk memulai.</p>
                            </div>
                        </div>

                        <div class="ez-pk-method-list">
                            <?php foreach (self::API_METHODS as $method): ?>
                                <div class="ez-pk-method-item">
                                    <code class="ez-pk-method-signature" translate="no"><?= self::e($method['signature']) ?></code>
                                    <p class="ez-pk-method-desc"><?= self::e($method['description']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#10B981"
});

pickr.on("save", (color) => {
  console.log("HEX:", color.toHEXA().toString());
});

// Operasi API
pickr.show();
pickr.setColor("#E11D48");
pickr.hide();
console.log(pickr.isOpen());
console.log(pickr.getColor().toHEXA().toString());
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
                <?php $this->renderCardHead('Fitur 09', 'heading-event', 'Event & Log Aktivitas', 'Dokumentasi API', 'https://github.com/simonwep/pickr#events'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pickr memancarkan event <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">init</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">save</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">change</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">show</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">hide</code>,
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">clear</code>.
                        Gunakan tombol pemicu di bawah untuk mengisi log secara langsung.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-demo-grid">
                            <div class="ez-pk-stage">
                                <div class="ez-pk-anchor-wrap">
                                    <div id="event-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="event-app-host" class="ez-pk-app-host"></div>
                                </div>
                            </div>
                            <div class="ez-pk-controls">
                                <p class="ez-pk-group-title">Picu event</p>
                                <div class="ez-pk-toolbar ez-pk-toolbar-wrap">
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-event="show">show()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-event="hide">hide()</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-event="set-color">setColor('#22c55e')</button>
                                    <button type="button" class="ez-pk-btn is-sm" data-pickr-event="clear">setColor(null)</button>
                                    <button type="button" id="event-clear" class="ez-pk-btn is-sm">
                                        <i data-lucide="eraser" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-pickr-dynamic="eventClear" translate="no">Bersihkan Log</span>
                                    </button>
                                </div>
                                <p class="ez-pk-group-title mt-4">Log event</p>
                                <ol id="event-log" class="ez-pk-event-log" translate="no" aria-live="polite"></ol>
                                <p class="ez-pk-meta" id="event-status" aria-live="polite" translate="no">Belum ada event tercatat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-event', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#F97316"
});

["init", "save", "change", "show", "hide", "clear"].forEach((eventName) => {
  pickr.on(eventName, (color) => {
    console.log(eventName, color ? color.toHEXA().toString() : null);
  });
});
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
                <?php $this->renderCardHead('Fitur 10', 'heading-konfigurasi', 'Konfigurasi Interaktif', 'Dokumentasi API', 'https://github.com/simonwep/pickr#options'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah warna default, representasi, presisi keluaran, dan opsi panel. Instance Pickr dibangun
                        ulang secara otomatis dan kode konfigurasi siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-pk-demo-card">
                        <div class="ez-pk-builder-layout">
                            <div class="ez-pk-builder-controls">
                                <div class="ez-pk-grid-2">
                                    <div class="ez-pk-field">
                                        <label for="konfigurasi-default" class="ez-pk-field-label">Warna default</label>
                                        <input type="color" id="konfigurasi-default" class="ez-pk-color" value="#4f46e5">
                                    </div>
                                    <div class="ez-pk-field">
                                        <label for="konfigurasi-representation" class="ez-pk-field-label">Representasi</label>
                                        <select id="konfigurasi-representation" class="ez-pk-input">
                                            <option value="HEXA" selected>HEX</option>
                                            <option value="RGBA">RGBA</option>
                                            <option value="HSLA">HSLA</option>
                                            <option value="HSVA">HSVA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ez-pk-field">
                                    <label for="konfigurasi-precision" class="ez-pk-field-label">Presisi keluaran: <output id="konfigurasi-precision-value" translate="no">0</output></label>
                                    <input type="range" id="konfigurasi-precision" class="ez-pk-range" min="0" max="4" step="1" value="0">
                                </div>
                                <div class="ez-pk-check-grid">
                                    <label class="ez-pk-check" for="konfigurasi-lock">
                                        <input type="checkbox" id="konfigurasi-lock">
                                        <span>Kunci opacity</span>
                                    </label>
                                    <label class="ez-pk-check" for="konfigurasi-show">
                                        <input type="checkbox" id="konfigurasi-show">
                                        <span>Selalu tampilkan panel</span>
                                    </label>
                                </div>
                                <div class="ez-pk-toolbar">
                                    <button type="button" id="konfigurasi-reset" class="ez-pk-btn is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-pickr-dynamic="konfigurasiReset" translate="no">Atur Ulang</span>
                                    </button>
                                </div>
                            </div>

                            <div class="ez-pk-builder-output">
                                <div class="ez-pk-anchor-wrap">
                                    <div id="konfigurasi-picker-anchor" class="ez-pk-anchor"></div>
                                    <div id="konfigurasi-app-host" class="ez-pk-app-host"></div>
                                </div>
                                <p class="ez-pk-meta" id="konfigurasi-status" aria-live="polite" translate="no">Konfigurasi diterapkan.</p>
                            </div>
                        </div>
                        <div class="ez-pk-code-wrap mt-4">
                            <button type="button" class="ez-pk-copy-btn" data-copy-target="konfigurasi-code" aria-label="Salin kode">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-pk-code"><code id="konfigurasi-code" class="language-javascript">Pickr.create({ ... })</code></pre>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-konfigurasi', <<<'CODE'
const pickr = Pickr.create({
  el: ".color-picker",
  theme: "classic",
  default: "#4F46E5",
  defaultRepresentation: "HEXA",
  outputPrecision: 0,
  lockOpacity: false,
  showAlways: false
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
                <?php $this->renderCardHead('Fitur 11', 'heading-contoh', 'Contoh Penerapan', 'Situs Resmi', 'https://simonwep.github.io/pickr/'); ?>

                <div class="ez-pk-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Berikut adalah contoh Pickr Color Picker dengan tema klasik dan beberapa komponen interaksi.
                    </p>

                    <div class="ez-pk-demo-card mb-6">
                        <div class="ez-pk-example-wrap">
                            <div id="contoh-picker-anchor" class="ez-pk-anchor ez-pk-example-anchor">
                                <div class="color-picker-instance"></div>
                            </div>
                            <div id="contoh-app-host" class="ez-pk-app-host"></div>
                        </div>
                        <p class="ez-pk-meta" id="contoh-status" aria-live="polite" translate="no">Warna dipilih: #42445A.</p>
                    </div>

                    <p class="text-sm leading-relaxed text-slate-600 md:text-base">
                        Untuk membuat contoh di atas, gunakan inisialisasi JavaScript yang ada di file `public/js/basic/pickr.js`.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Kontainer <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">.color-picker-instance</code>
                        dirender otomatis oleh <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">js/basic-js/pickr.js</code>
                        dengan opsi tema klasik, warna default <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">#42445A</code>,
                        serta komponen preview, opacity, hue, dan interaksi HEX/RGBA/HSLA/HSVA/input/clear/save.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-contoh', <<<'CODE'
document.addEventListener("DOMContentLoaded", function () {
  const el = document.querySelector(".color-picker-instance");

  if (el) {
    const pickr = Pickr.create({
      el: el,
      theme: "classic",
      default: "#42445A",

      components: {
        preview: true,
        opacity: true,
        hue: true,

        interaction: {
          hex: true,
          rgba: true,
          hsla: true,
          hsva: true,
          cmyk: false,
          input: true,
          clear: true,
          save: true,
        },
      },
    });

    pickr.on("save", (color, instance) => {
      console.log("Warna dipilih:", color.toHEXA().toString());
    });

    pickr.on("change", (color, source, instance) => {});

    pickr.on("show", (col, instance) => {});

    pickr.on("hide", (col, instance) => {});

    pickr.on("clear", (instance) => {
      console.log("Pickr dibersihkan");
    });
  }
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Pickr</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pickr membantu Anda menghadirkan pemilih warna yang ringan, konsisten, dan mudah disesuaikan dengan identitas visual aplikasi.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Praktik Terbaik</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Pickr</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pickr mudah dipasang, tetapi perhatikan pemuatan vendor, isolasi panel, lokalisasi label, dan penyimpanan state agar pengalaman pengguna tetap konsisten.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-600 text-white shadow-md shadow-rose-600/20">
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Pickr berikut untuk memahami instalasi, opsi tampilan, API, event,
                        dan pembaruan terbaru.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-rose-200 hover:bg-white">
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
        <header class="ez-pk-card-head">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($linkUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-rose-600 transition-colors hover:text-rose-700">
                <?= self::e($linkLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="border-t border-slate-200 px-6 py-5 md:px-8 md:py-6">
            <div class="ez-pk-code-wrap">
                <button type="button" class="ez-pk-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin kode">
                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                </button>
                <pre class="ez-pk-code"><code id="<?= self::e($codeId) ?>" class="language-javascript"><?= self::e($code) ?></code></pre>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new PickrPage())->render();
