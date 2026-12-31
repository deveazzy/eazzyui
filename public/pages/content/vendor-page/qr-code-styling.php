<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class QrCodeStylingPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#builder', 'icon' => 'qr-code', 'label' => 'Pembuat QR'],
        ['href' => '#pratinjau', 'icon' => 'scan-line', 'label' => 'Pratinjau Langsung'],
        ['href' => '#bentuk', 'icon' => 'shapes', 'label' => 'Bentuk & Titik'],
        ['href' => '#warna', 'icon' => 'palette', 'label' => 'Warna & Gradien'],
        ['href' => '#logo', 'icon' => 'image', 'label' => 'Logo'],
        ['href' => '#opsi', 'icon' => 'sliders-horizontal', 'label' => 'Opsi QR'],
        ['href' => '#ekspor', 'icon' => 'download', 'label' => 'Ekspor'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API'],
        ['href' => '#contoh', 'icon' => 'file-text', 'label' => 'Contoh Penerapan'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#tips', 'icon' => 'lightbulb', 'label' => 'Tips'],
        ['href' => '#kompatibilitas', 'icon' => 'shield-check', 'label' => 'Kompatibilitas'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'layers',
            'title' => 'Berbasis Canvas & SVG',
            'text' => 'Render QR Code ke elemen canvas atau SVG sesuai kebutuhan, termasuk ekspor PNG, JPEG, WEBP, dan SVG.',
        ],
        [
            'icon' => 'palette',
            'title' => 'Gradien & Logo',
            'text' => 'Dukung warna gradien linear maupun radial serta logo di tengah QR Code dengan pengaturan ukuran dan margin.',
        ],
        [
            'icon' => 'zap',
            'title' => 'API Sederhana',
            'text' => 'Cukup buat instance QRCodeStyling, panggil append(), lalu perbarui opsi kapan saja dengan update().',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'palette',
            'color' => 'text-green-500',
            'title' => 'Kustomisasi Visual Penuh',
            'text' => 'Desain QR Code Anda dengan logo, warna, dan bentuk unik untuk branding yang kuat.',
        ],
        [
            'icon' => 'brush',
            'color' => 'text-purple-500',
            'title' => 'Berbagai Opsi Desain',
            'text' => 'Pilih dari berbagai jenis titik, sudut, dan warna untuk menciptakan tampilan yang menarik.',
        ],
        [
            'icon' => 'check-circle',
            'color' => 'text-red-500',
            'title' => 'Mudah Diimplementasikan',
            'text' => 'API yang intuitif membuat proses pembuatan dan kustomisasi QR Code menjadi sederhana.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'eye',
            'title' => 'Jaga kontras warna',
            'text' => 'Pastikan warna titik dan latar memiliki kontras tinggi agar QR Code mudah dipindai oleh kamera.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Gunakan koreksi error H untuk logo',
            'text' => 'Logo di tengah menutupi sebagian pola; pilih errorCorrectionLevel H agar data tetap terbaca.',
        ],
        [
            'icon' => 'smartphone',
            'title' => 'Uji hasil pindai',
            'text' => 'Setelah mengubah warna atau gradien, pindai QR Code dengan beberapa perangkat sebelum dipublikasikan.',
        ],
        [
            'icon' => 'package-check',
            'title' => 'Muat vendor sekali',
            'text' => 'Sertakan qr-code-styling.js satu kali dengan atribut defer dan periksa window.QRCodeStyling sebelum inisialisasi.',
        ],
    ];

    private const COMPATIBILITY = [
        [
            'icon' => 'globe',
            'title' => 'Browser Modern',
            'text' => 'Berjalan di Chrome, Firefox, Safari, dan Edge modern karena memakai Canvas, SVG, serta Blob API bawaan browser.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Dua Tipe Render',
            'text' => 'Pilih tipe canvas untuk unduhan raster cepat atau SVG untuk hasil vektor yang tajam di segala ukuran.',
        ],
        [
            'icon' => 'download',
            'title' => 'Format Ekspor',
            'text' => 'download() dan getRawData() mendukung PNG, JPEG, WEBP, dan SVG sesuai dukungan browser.',
        ],
        [
            'icon' => 'package',
            'title' => 'Aset Lokal',
            'text' => 'File library tersedia di /assets/vendor/qrcode/qr-code-styling.js sehingga tidak bergantung pada CDN saat produksi.',
        ],
    ];

    private const API_METHODS = [
        ['signature' => 'new QRCodeStyling(options)', 'description' => 'Membuat instance QR Code baru dengan objek opsi seperti data, ukuran, warna, dan logo.'],
        ['signature' => 'append(container)', 'description' => 'Menempelkan elemen QR Code hasil render ke dalam container DOM yang diberikan.'],
        ['signature' => 'update(options)', 'description' => 'Memperbarui opsi instance dan merender ulang QR Code di container yang sama.'],
        ['signature' => 'getRawData(extension)', 'description' => 'Mengembalikan Promise berisi Blob QR Code dalam format png, jpeg, webp, atau svg.'],
        ['signature' => 'download(downloadOptions)', 'description' => 'Mengunduh QR Code dengan nama file dan ekstensi yang ditentukan.'],
        ['signature' => 'applyExtension(extension)', 'description' => 'Menambahkan fungsi ekstensi untuk memodifikasi elemen SVG sebelum dirender.'],
        ['signature' => 'deleteExtension()', 'description' => 'Menghapus fungsi ekstensi yang sebelumnya diterapkan pada instance.'],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'QR Code Styling — Situs Resmi',
            'url' => 'https://qr-code-styling.com/',
            'domain' => 'qr-code-styling.com',
            'description' => 'Halaman utama QR Code Styling dengan demo interaktif, fitur, dan tautan dokumentasi.',
            'icon' => 'globe',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'QR Code Styling — Repositori GitHub',
            'url' => 'https://github.com/kozakdenys/qr-code-styling',
            'domain' => 'github.com/kozakdenys/qr-code-styling',
            'description' => 'Kode sumber, laporan masalah, dan panduan kontribusi proyek QR Code Styling.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'QR Code Styling — Paket npm',
            'url' => 'https://www.npmjs.com/package/qr-code-styling',
            'domain' => 'npmjs.com/package/qr-code-styling',
            'description' => 'Informasi paket npm QR Code Styling beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'QR Code Styling — Panduan README',
            'url' => 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md',
            'domain' => 'github.com/kozakdenys/qr-code-styling',
            'description' => 'Panduan lengkap struktur opsi, method instance, dan contoh penggunaan library.',
            'icon' => 'file-text',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'qrcode-generator — Dependensi',
            'url' => 'https://github.com/kazuhikoarase/qrcode-generator',
            'domain' => 'github.com/kazuhikoarase/qrcode-generator',
            'description' => 'Library dasar pembentuk matriks QR Code yang menjadi dependensi QR Code Styling.',
            'icon' => 'boxes',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'MDN — Canvas API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Canvas_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dokumentasi Canvas API yang dipakai saat merender QR Code bertipe canvas.',
            'icon' => 'grid-3x3',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN — SVG',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/SVG',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi SVG untuk memahami keluaran vektor QR Code bertipe svg.',
            'icon' => 'shapes',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'jsDelivr — CDN QR Code Styling',
            'url' => 'https://www.jsdelivr.com/package/npm/qr-code-styling',
            'domain' => 'jsdelivr.com',
            'description' => 'Informasi distribusi CDN yang dapat dipakai untuk memuat library tanpa instalasi npm.',
            'icon' => 'globe',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'Can I use — WebP',
            'url' => 'https://caniuse.com/webp',
            'domain' => 'caniuse.com/webp',
            'description' => 'Tabel dukungan browser untuk ekspor gambar WEBP dari canvas.',
            'icon' => 'badge-check',
            'icon_bg' => 'bg-rose-600',
            'accent' => 'group-hover:text-rose-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-qr-code-styling flex-1 bg-slate-50" data-palette="indigo">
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
                            'root_class' => 'ez-qr-code-styling',
                            'css_file' => '/css/ui-qr-code-styling.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/qr-code-styling.js', 'module' => true],
                            ],
                            'vendor_scripts' => ['/assets/vendor/qrcode/qr-code-styling.js'],
                            'code_wrap_class' => 'ez-qr-code-wrap',
                            'code_class' => 'ez-qr-code',
                            'copy_class' => 'ez-qr-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBuilderSection();
                        $this->renderPreviewSection();
                        $this->renderShapeSection();
                        $this->renderColorSection();
                        $this->renderLogoSection();
                        $this->renderOptionsSection();
                        $this->renderExportSection();
                        $this->renderApiSection();
                        $this->renderLegacyExampleSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderTips();
                        $this->renderCompatibilitySection();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/qrcode/qr-code-styling.js"></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-qr-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-qr-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-qr-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-qr-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">QR Code Styling</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Library &bull; QR Code Styling
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-qr-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="qr-code" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://qr-code-styling.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-blue-200">QR Code Styling</a>
                                    <span class="ez-qr-gradient-text">Desain QR Kustom</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Library JavaScript untuk QR Code yang Dapat Dikustomisasi Penuh. Pelajari pemasangan,
                                    pembuat QR interaktif, bentuk titik, warna gradien, logo, opsi koreksi error, ekspor,
                                    hingga referensi API lengkap.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 16 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 12+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> Kode Siap Salin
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
        <nav class="ez-qr-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi QR Code Styling">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-qr-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                    Semua demo di halaman ini berjalan langsung di browser. Ubah data, bentuk, warna, atau logo
                    untuk melihat perubahan QR Code secara langsung.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu QR Code Styling?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        QR Code Styling adalah library JavaScript yang memungkinkan Anda tidak hanya menghasilkan QR Code fungsional, tetapi juga mendesainnya dengan gaya kustom yang unik. Anda dapat menambahkan logo di tengah, mengubah bentuk titik dan sudut, serta menggunakan warna gradien, menjadikannya sempurna untuk branding atau tampilan yang menarik.
                    </p>
                    <p>
                        Library ini ideal untuk aplikasi yang memerlukan QR Code dengan sentuhan visual yang berbeda.
                    </p>
                    <p>
                        Kunjungi situs resmi QR Code Styling untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://qr-code-styling.com/" class="font-semibold text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">QR Code Styling</a>.
                    </p>
                    <p>
                        Halaman ini memakai library QR Code Styling yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/qrcode/qr-code-styling.js</code>
                        dan dimuat satu kali melalui tag script.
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

                <div class="ez-qr-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            QR Code Styling dapat diinstal melalui npm dan sudah tersedia lokal di proyek ini. Anda juga dapat
                            menyertakan file <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">qr-code-styling.js</code>
                            langsung melalui tag script:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-qr-snippet"><code class="language-bash">npm install qr-code-styling</code></pre>
                            <pre class="ez-qr-snippet"><code class="language-javascript">import QRCodeStyling from "qr-code-styling";</code></pre>
                        </div>
                        <pre class="ez-qr-snippet ez-qr-snippet-wide"><code class="language-html">&lt;script src="/assets/vendor/qrcode/qr-code-styling.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah library dimuat, kelas global <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">QRCodeStyling</code>
                            dapat dipakai untuk membuat QR Code dengan opsi lengkap.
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
            <?php $this->renderCardHead('Panduan', 'heading-panduan-lengkap', 'Langkah Integrasi QR Code Styling', 'Dokumentasi Resmi', 'https://qr-code-styling.com/'); ?>

            <div class="ez-qr-preview">
                <p class="mb-5 text-sm leading-relaxed text-slate-600">
                    Ikuti langkah-langkah berikut untuk mengintegrasikan QR Code Styling ke dalam proyek Anda:
                </p>
                <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                    <li>
                        <strong class="text-slate-900">Instalasi via npm:</strong>
                        <p class="mt-1">Buka terminal di direktori root proyek Anda dan jalankan perintah:</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-bash">npm install qr-code-styling</code></pre>
                        <p class="mt-2">Atau dengan Yarn:</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-bash">yarn add qr-code-styling</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Inklusi via CDN:</strong>
                        <p class="mt-1">Tambahkan tag script berikut ke dalam HTML Anda, idealnya sebelum tag penutup <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">&lt;/body&gt;</code>:</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-html">&lt;script src="https://cdn.jsdelivr.net/npm/qr-code-styling@latest/lib/qr-code-styling.min.js"&gt;&lt;/script&gt;</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Penggunaan File Lokal (Sudah Tersedia):</strong>
                        <p class="mt-1">Karena file library sudah ada di <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">public/assets/vendor/qrcode/</code>, Anda bisa langsung menyertakannya:</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-html">&lt;script src="/assets/vendor/qrcode/qr-code-styling.js"&gt;&lt;/script&gt;</code></pre>
                        <p class="mt-2 text-xs text-slate-500">
                            Disarankan untuk menyertakan script ini sebelum tag penutup <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">&lt;/body&gt;</code> atau menggunakan atribut <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">defer</code>.
                        </p>
                    </li>
                    <li>
                        <strong class="text-slate-900">Buat Struktur HTML untuk QR Code:</strong>
                        <p class="mt-1">Siapkan elemen HTML di mana Anda ingin QR Code ditampilkan. Contohnya, sebuah <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">div</code>:</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-html">&lt;div id="qr-code-container"&gt;
    &lt;!-- QR Code akan dirender di sini --&gt;
&lt;/div&gt;</code></pre>
                    </li>
                    <li>
                        <strong class="text-slate-900">Inisialisasi dengan JavaScript:</strong>
                        <p class="mt-1">Tambahkan skrip berikut setelah elemen HTML tempat QR Code akan dirender. Jika menggunakan file lokal atau CDN, Anda akan mengakses <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">QRCodeStyling</code> secara global.</p>
                        <pre class="ez-qr-snippet mt-2"><code class="language-javascript">document.addEventListener('DOMContentLoaded', () =&gt; {
    // Jika menggunakan npm, impor seperti ini:
    // import QRCodeStyling from "qr-code-styling";

    const qrCode = new QRCodeStyling({
        width: 300,
        height: 300,
        data: "https://ui.eaz-zy.site/", // Data yang akan di-encode
        image: "/assets/images/logo-example.png", // Opsional: Tambahkan logo
        dotsOptions: {
            color: "#4268FF",
            type: "rounded"
        },
        backgroundOptions: {
            color: "#ffffff",
        },
        imageOptions: {
            crossOrigin: "anonymous",
            margin: 10
        },
        cornersSquareOptions: {
            color: "#000000",
            type: "extra-rounded"
        },
        cornersDotOptions: {
            color: "#000000",
            type: "square"
        }
    });

    const qrCodeContainer = document.getElementById('qr-code-container');
    if (qrCodeContainer) {
        qrCode.append(qrCodeContainer);
    }
});</code></pre>
                    </li>
                </ol>
            </div>
        </article>
        <?php
    }

    private function renderBuilderSection(): void
    {
        $dotOptions = [
            'square' => 'Kotak',
            'rounded' => 'Bulat',
            'dots' => 'Titik',
            'extra-rounded' => 'Ekstra Bulat',
            'classy' => 'Klasik',
            'classy-rounded' => 'Klasik Bulat',
        ];
        $cornerOptions = [
            'square' => 'Kotak',
            'extra-rounded' => 'Ekstra Bulat',
            'dot' => 'Titik',
        ];
        $cornerDotOptions = [
            'square' => 'Kotak',
            'dot' => 'Titik',
            'extra-rounded' => 'Ekstra Bulat',
            'rounded' => 'Bulat',
        ];
        ?>
        <section id="builder" class="scroll-mt-28" aria-labelledby="heading-builder">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-builder', 'Pembuat QR Interaktif', 'Situs Resmi', 'https://qr-code-styling.com/'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah data, ukuran, bentuk titik, warna, sudut, latar, dan logo. QR Code di bawah diperbarui
                        otomatis dan kode konfigurasi siap disalin ke proyek Anda.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-builder-layout">
                            <div class="ez-qr-builder-controls">
                                <div class="ez-qr-field">
                                    <label for="builder-data" class="ez-qr-field-label">Data / URL</label>
                                    <input type="text" id="builder-data" class="ez-qr-input" value="https://ui.eaz-zy.site/" spellcheck="false" data-qr-placeholder="builderPlaceholder" placeholder="Masukkan URL atau teks..." translate="no">
                                </div>
                                <div class="ez-qr-field">
                                    <label for="builder-size" class="ez-qr-field-label">Ukuran (px): <output id="builder-size-value" translate="no">300</output></label>
                                    <input type="range" id="builder-size" class="ez-qr-range" min="160" max="420" step="10" value="300">
                                </div>
                                <div class="ez-qr-grid-2">
                                    <div class="ez-qr-field">
                                        <label for="builder-dot-type" class="ez-qr-field-label">Bentuk titik</label>
                                        <select id="builder-dot-type" class="ez-qr-input">
                                            <?php foreach ($dotOptions as $value => $label): ?>
                                                <option value="<?= self::e($value) ?>"<?= $value === 'rounded' ? ' selected' : '' ?>><?= self::e($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="builder-corner-type" class="ez-qr-field-label">Bentuk sudut luar</label>
                                        <select id="builder-corner-type" class="ez-qr-input">
                                            <?php foreach ($cornerOptions as $value => $label): ?>
                                                <option value="<?= self::e($value) ?>"<?= $value === 'extra-rounded' ? ' selected' : '' ?>><?= self::e($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="builder-corner-dot-type" class="ez-qr-field-label">Bentuk sudut dalam</label>
                                        <select id="builder-corner-dot-type" class="ez-qr-input">
                                            <?php foreach ($cornerDotOptions as $value => $label): ?>
                                                <option value="<?= self::e($value) ?>"<?= $value === 'square' ? ' selected' : '' ?>><?= self::e($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="builder-bg-color" class="ez-qr-field-label">Warna latar</label>
                                        <input type="color" id="builder-bg-color" class="ez-qr-color" value="#ffffff">
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="builder-dot-color" class="ez-qr-field-label">Warna titik</label>
                                        <input type="color" id="builder-dot-color" class="ez-qr-color" value="#4268ff">
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="builder-corner-color" class="ez-qr-field-label">Warna sudut</label>
                                        <input type="color" id="builder-corner-color" class="ez-qr-color" value="#000000">
                                    </div>
                                </div>
                                <label class="ez-qr-check" for="builder-logo">
                                    <input type="checkbox" id="builder-logo" checked>
                                    <span>Tampilkan logo di tengah</span>
                                </label>
                                <div class="ez-qr-toolbar">
                                    <button type="button" id="builder-reset" class="ez-qr-btn is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="reset" translate="no">Atur Ulang</span>
                                    </button>
                                </div>
                            </div>

                            <div class="ez-qr-builder-output">
                                <div class="ez-qr-canvas" id="builder-preview" aria-live="polite"></div>
                                <p class="ez-qr-meta" id="builder-status" aria-live="polite" translate="no">QR Code diperbarui otomatis.</p>
                                <div class="ez-qr-code-wrap mt-3">
                                    <button type="button" class="ez-qr-copy-btn" data-copy-target="builder-code" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-qr-code"><code id="builder-code" class="language-javascript">new QRCodeStyling({ ... })</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderPreviewSection(): void
    {
        ?>
        <section id="pratinjau" class="scroll-mt-28" aria-labelledby="heading-pratinjau">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-pratinjau', 'Pratinjau Langsung', 'Dokumentasi API', 'https://qr-code-styling.com/'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Contoh penerapan utama dengan logo dan gradien. QR Code ini dirender ke elemen
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">#qr-code-container-live</code>
                        menggunakan konfigurasi awal halaman.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-live-wrap">
                            <div id="qr-code-container-live" class="ez-qr-live-container" style="width: 300px; height: 300px;"></div>
                        </div>
                        <div class="ez-qr-toolbar">
                            <button type="button" id="pratinjau-copy" class="ez-qr-btn is-primary is-sm">
                                <i data-lucide="copy" class="h-4 w-4" aria-hidden="true"></i>
                                <span data-qr-dynamic="previewCopy" translate="no">Salin Data</span>
                            </button>
                            <p class="ez-qr-meta" id="pratinjau-status" aria-live="polite" translate="no">QR Code gradien dengan logo berhasil dirender.</p>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-pratinjau', <<<'CODE'
const qrLive = new QRCodeStyling({
  width: 300,
  height: 300,
  data: "https://eaz-zy.site/",
  image: "/assets/images/logo-512.png",
  type: "canvas",
  dotsOptions: {
    type: "dots",
    gradient: {
      type: "linear",
      rotation: 0,
      colorStops: [
        { offset: 0, color: "#1A73E8" },
        { offset: 1, color: "#8A2BE2" }
      ]
    }
  },
  backgroundOptions: { color: "#FFFFFF" },
  cornersSquareOptions: { type: "extra-rounded" },
  cornersDotOptions: { type: "dot" },
  imageOptions: { crossOrigin: "anonymous", margin: 15 }
});

qrLive.append(document.getElementById("qr-code-container-live"));
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderShapeSection(): void
    {
        $dotOptions = [
            'square' => 'Kotak',
            'rounded' => 'Bulat',
            'dots' => 'Titik',
            'extra-rounded' => 'Ekstra Bulat',
            'classy' => 'Klasik',
            'classy-rounded' => 'Klasik Bulat',
        ];
        $cornerOptions = [
            'square' => 'Kotak',
            'extra-rounded' => 'Ekstra Bulat',
            'dot' => 'Titik',
        ];
        ?>
        <section id="bentuk" class="scroll-mt-28" aria-labelledby="heading-bentuk">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-bentuk', 'Bentuk & Titik', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih jenis titik dan sudut untuk melihat gaya yang berbeda. Setiap tombol menerapkan opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">dotsOptions</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">cornersSquareOptions</code>,
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">cornersDotOptions</code>
                        pada QR contoh.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="bentuk-preview" aria-live="polite"></div>
                            <div>
                                <p class="ez-qr-group-title">Bentuk titik</p>
                                <div class="ez-qr-chip-group">
                                    <?php foreach ($dotOptions as $value => $label): ?>
                                        <button type="button" class="ez-qr-chip<?= $value === 'rounded' ? ' is-active' : '' ?>" data-qr-dot="<?= self::e($value) ?>"><?= self::e($label) ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <p class="ez-qr-group-title mt-4">Bentuk sudut</p>
                                <div class="ez-qr-chip-group">
                                    <?php foreach ($cornerOptions as $value => $label): ?>
                                        <button type="button" class="ez-qr-chip<?= $value === 'extra-rounded' ? ' is-active' : '' ?>" data-qr-corner="<?= self::e($value) ?>"><?= self::e($label) ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <p class="ez-qr-meta" id="bentuk-status" aria-live="polite" translate="no">Gaya titik: Bulat, sudut: Ekstra Bulat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-bentuk', <<<'CODE'
new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  dotsOptions: { type: "rounded", color: "#4268FF" },
  cornersSquareOptions: { type: "extra-rounded", color: "#000000" },
  cornersDotOptions: { type: "square", color: "#000000" }
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderColorSection(): void
    {
        $presets = [
            'blue' => ['label' => 'Biru', 'a' => '#2563eb', 'b' => '#06b6d4'],
            'indigo' => ['label' => 'Indigo', 'a' => '#4f46e5', 'b' => '#a855f7'],
            'emerald' => ['label' => 'Zamrud', 'a' => '#059669', 'b' => '#84cc16'],
            'rose' => ['label' => 'Mawar', 'a' => '#e11d48', 'b' => '#f97316'],
            'amber' => ['label' => 'Amar', 'a' => '#d97706', 'b' => '#facc15'],
        ];
        ?>
        <section id="warna" class="scroll-mt-28" aria-labelledby="heading-warna">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-warna', 'Warna & Gradien', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan warna solid atau gradien linear/radial. Pilih palet siap pakai atau atur dua warna
                        sendiri untuk melihat hasilnya pada QR contoh.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="warna-preview" aria-live="polite"></div>
                            <div>
                                <p class="ez-qr-group-title">Palet siap pakai</p>
                                <div class="ez-qr-chip-group">
                                    <?php foreach ($presets as $key => $preset): ?>
                                        <button type="button" class="ez-qr-chip<?= $key === 'blue' ? ' is-active' : '' ?>" data-qr-preset="<?= self::e($key) ?>"><?= self::e($preset['label']) ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <div class="ez-qr-grid-2 mt-4">
                                    <div class="ez-qr-field">
                                        <label for="warna-type" class="ez-qr-field-label">Tipe gradien</label>
                                        <select id="warna-type" class="ez-qr-input">
                                            <option value="linear">Linear</option>
                                            <option value="radial">Radial</option>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="warna-color-a" class="ez-qr-field-label">Warna awal</label>
                                        <input type="color" id="warna-color-a" class="ez-qr-color" value="#2563eb">
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="warna-color-b" class="ez-qr-field-label">Warna akhir</label>
                                        <input type="color" id="warna-color-b" class="ez-qr-color" value="#06b6d4">
                                    </div>
                                    <div class="ez-qr-field">
                                        <span class="ez-qr-field-label">Mode warna</span>
                                        <label class="ez-qr-check" for="warna-gradient">
                                            <input type="checkbox" id="warna-gradient" checked>
                                            <span>Aktifkan gradien</span>
                                        </label>
                                    </div>
                                </div>
                                <p class="ez-qr-meta" id="warna-status" aria-live="polite" translate="no">Palet Biru diterapkan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-warna', <<<'CODE'
new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  dotsOptions: {
    type: "rounded",
    gradient: {
      type: "linear",
      rotation: 0,
      colorStops: [
        { offset: 0, color: "#2563EB" },
        { offset: 1, color: "#06B6D4" }
      ]
    }
  },
  backgroundOptions: { color: "#FFFFFF" }
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLogoSection(): void
    {
        ?>
        <section id="logo" class="scroll-mt-28" aria-labelledby="heading-logo">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-logo', 'Logo di Tengah QR Code', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tambahkan logo ke tengah QR Code, atur ukuran dan margin, serta pilih apakah titik di belakang
                        logo disembunyikan agar QR Code tetap mudah dipindai.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="logo-preview" aria-live="polite"></div>
                            <div>
                                <label class="ez-qr-check" for="logo-enabled">
                                    <input type="checkbox" id="logo-enabled" checked>
                                    <span>Tampilkan logo</span>
                                </label>
                                <div class="ez-qr-field mt-4">
                                    <label for="logo-size" class="ez-qr-field-label">Ukuran logo: <output id="logo-size-value" translate="no">0.4</output></label>
                                    <input type="range" id="logo-size" class="ez-qr-range" min="0.2" max="0.5" step="0.05" value="0.4">
                                </div>
                                <div class="ez-qr-field">
                                    <label for="logo-margin" class="ez-qr-field-label">Margin logo: <output id="logo-margin-value" translate="no">10</output> px</label>
                                    <input type="range" id="logo-margin" class="ez-qr-range" min="0" max="30" step="1" value="10">
                                </div>
                                <label class="ez-qr-check" for="logo-hide-dots">
                                    <input type="checkbox" id="logo-hide-dots" checked>
                                    <span>Sembunyikan titik di balik logo</span>
                                </label>
                                <p class="ez-qr-meta" id="logo-status" aria-live="polite" translate="no">Logo ditampilkan dengan ukuran 0.4 dan margin 10 px.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-logo', <<<'CODE'
new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  width: 300,
  height: 300,
  image: "/assets/images/logo-512.png",
  imageOptions: {
    crossOrigin: "anonymous",
    imageSize: 0.4,
    margin: 10,
    hideBackgroundDots: true
  },
  qrOptions: { errorCorrectionLevel: "H" }
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderOptionsSection(): void
    {
        ?>
        <section id="opsi" class="scroll-mt-28" aria-labelledby="heading-opsi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-opsi', 'Opsi QR Code', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur tingkat koreksi error, bentuk QR, margin, dan tipe render. Tingkat koreksi H disarankan
                        jika QR Code memakai logo besar.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="opsi-preview" aria-live="polite"></div>
                            <div>
                                <div class="ez-qr-grid-2">
                                    <div class="ez-qr-field">
                                        <label for="opsi-ecc" class="ez-qr-field-label">Koreksi error</label>
                                        <select id="opsi-ecc" class="ez-qr-input">
                                            <option value="L">L — Rendah (7%)</option>
                                            <option value="M">M — Sedang (15%)</option>
                                            <option value="Q" selected>Q — Kuartil (25%)</option>
                                            <option value="H">H — Tinggi (30%)</option>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="opsi-shape" class="ez-qr-field-label">Bentuk QR</label>
                                        <select id="opsi-shape" class="ez-qr-input">
                                            <option value="square" selected>Kotak</option>
                                            <option value="circle">Lingkaran</option>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="opsi-type" class="ez-qr-field-label">Tipe render</label>
                                        <select id="opsi-type" class="ez-qr-input">
                                            <option value="canvas" selected>Canvas</option>
                                            <option value="svg">SVG</option>
                                        </select>
                                    </div>
                                    <div class="ez-qr-field">
                                        <label for="opsi-margin" class="ez-qr-field-label">Margin: <output id="opsi-margin-value" translate="no">0</output> px</label>
                                        <input type="range" id="opsi-margin" class="ez-qr-range" min="0" max="40" step="4" value="0">
                                    </div>
                                </div>
                                <p class="ez-qr-meta" id="opsi-status" aria-live="polite" translate="no">Koreksi error Q, bentuk Kotak, margin 0 px.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-opsi', <<<'CODE'
new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  type: "canvas",
  shape: "square",
  margin: 0,
  qrOptions: {
    typeNumber: 0,
    errorCorrectionLevel: "Q"
  }
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderExportSection(): void
    {
        ?>
        <section id="ekspor" class="scroll-mt-28" aria-labelledby="heading-ekspor">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-ekspor', 'Ekspor & Unduh', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Unduh QR Code dari Pembuat QR dalam format PNG, JPEG, WEBP, atau SVG, atau ambil data
                        mentahnya sebagai Blob melalui <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">getRawData()</code>.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="ekspor-preview" aria-live="polite"></div>
                            <div>
                                <p class="ez-qr-group-title">Unduh QR Code</p>
                                <div class="ez-qr-toolbar ez-qr-toolbar-wrap">
                                    <button type="button" class="ez-qr-btn is-primary is-sm" data-qr-download="png">
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="downloadPng" translate="no">Unduh PNG</span>
                                    </button>
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-download="svg">
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="downloadSvg" translate="no">Unduh SVG</span>
                                    </button>
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-download="jpeg">
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="downloadJpeg" translate="no">Unduh JPEG</span>
                                    </button>
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-download="webp">
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="downloadWebp" translate="no">Unduh WEBP</span>
                                    </button>
                                </div>
                                <div class="ez-qr-toolbar">
                                    <button type="button" id="ekspor-raw" class="ez-qr-btn is-sm">
                                        <i data-lucide="file-image" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="raw" translate="no">Cek Ukuran Blob</span>
                                    </button>
                                </div>
                                <p class="ez-qr-meta" id="ekspor-status" aria-live="polite" translate="no">Pilih format untuk mengunduh QR Code.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ekspor', <<<'CODE'
const qrCode = new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  width: 300,
  height: 300
});

qrCode.append(document.getElementById("qr-code-container"));

// Unduh langsung sebagai PNG atau SVG
await qrCode.download({ name: "eazzy-qr", extension: "png" });
await qrCode.download({ name: "eazzy-qr", extension: "svg" });

// Ambil data mentah sebagai Blob
const blob = await qrCode.getRawData("png");
console.log(blob.size);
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
                <?php $this->renderCardHead('Fitur 08', 'heading-api', 'Menjelajahi API QRCodeStyling', 'Dokumentasi API', 'https://github.com/kozakdenys/qr-code-styling/blob/master/README.md'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Setiap instance QRCodeStyling memiliki method seperti
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">append()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">update()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">getRawData()</code>,
                        dan <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">download()</code>.
                        Klik tombol untuk mencoba method update() pada QR contoh.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-demo-grid">
                            <div class="ez-qr-canvas" id="api-preview" aria-live="polite"></div>
                            <div>
                                <p class="ez-qr-group-title">Operasi API</p>
                                <div class="ez-qr-toolbar ez-qr-toolbar-wrap">
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-api="update-data">update({ data })</button>
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-api="update-color">update({ dotsOptions })</button>
                                    <button type="button" class="ez-qr-btn is-sm" data-qr-api="update-shape">update({ shape })</button>
                                    <button type="button" id="api-reset" class="ez-qr-btn is-primary is-sm">
                                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                        <span data-qr-dynamic="apiReset" translate="no">Atur Ulang</span>
                                    </button>
                                </div>
                                <p class="ez-qr-meta" id="api-status" aria-live="polite" translate="no">Pilih operasi API untuk memulai.</p>
                            </div>
                        </div>

                        <div class="ez-qr-method-list">
                            <?php foreach (self::API_METHODS as $method): ?>
                                <div class="ez-qr-method-item">
                                    <code class="ez-qr-method-signature" translate="no"><?= self::e($method['signature']) ?></code>
                                    <p class="ez-qr-method-desc"><?= self::e($method['description']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const qrCode = new QRCodeStyling({
  width: 300,
  height: 300,
  data: "https://ui.eaz-zy.site/",
  dotsOptions: { color: "#4268FF", type: "rounded" }
});

qrCode.append(document.getElementById("qr-code-container"));

// Perbarui opsi tanpa membuat instance baru
qrCode.update({
  data: "https://ui.eaz-zy.site/qr-code-styling",
  dotsOptions: { color: "#e11d48", type: "extra-rounded" },
  shape: "circle"
});
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderLegacyExampleSection(): void
    {
        ?>
        <section id="contoh" class="scroll-mt-28" aria-labelledby="heading-contoh">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-contoh', 'Contoh Penerapan', 'Situs Resmi', 'https://qr-code-styling.com/'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Berikut adalah <strong>contoh kode</strong> untuk membuat QR Code yang dapat dikustomisasi. Ketika Anda mengimplementasikan kode ini di halaman web Anda, QR Code akan muncul secara visual di dalam area yang Anda tentukan.
                    </p>

                    <div class="ez-qr-demo-card mb-6">
                        <div class="ez-qr-live-wrap">
                            <div id="qr-code-container" class="ez-qr-live-container" style="width: 300px; height: 300px;"></div>
                        </div>
                    </div>

                    <p class="text-sm leading-relaxed text-slate-600 md:text-base">
                        Ketika kode di atas diimplementasikan di halaman Anda dan dimuat di browser, Anda akan melihat QR Code yang dihasilkan secara visual di dalam elemen <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">#qr-code-container-live</code>.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Elemen <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">#qr-code-container</code> dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">#qr-code-container-live</code>
                        dirender otomatis oleh <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">js/basic-js/qr-code-styling.js</code>.
                    </p>
                </div>

                <?php $this->renderCodeBlock('code-contoh', <<<'CODE'
document.addEventListener("DOMContentLoaded", function () {
  const qrCodeContainer = document.getElementById("qr-code-container");
  if (!qrCodeContainer) return;

  const qrCode = new QRCodeStyling({
    width: 300,
    height: 300,
    data: "https://ui.eaz-zy.site/",
    image: "/assets/images/logo-512.png",
    dotsOptions: {
      color: "#4268FF",
      type: "rounded",
    },
    backgroundOptions: {
      color: "#ffffff",
    },
    imageOptions: {
      crossOrigin: "anonymous",
      margin: 10,
    },
    cornersSquareOptions: {
      color: "#000000",
      type: "extra-rounded",
    },
    cornersDotOptions: {
      color: "#000000",
      type: "square",
    },
  });

  qrCode.append(qrCodeContainer);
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
                <?php $this->renderCardHead('Fitur 10', 'heading-tema', 'Tema, Palet & Mode Gelap', 'Situs Resmi', 'https://qr-code-styling.com/'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Warna aksen demo QR Code Styling dapat disesuaikan dengan variabel CSS kustom yang di-scope ke
                        halaman ini. Pilih palet untuk melihat perubahan, lalu uji mode terang dan gelap situs.
                    </p>

                    <div class="ez-qr-demo-card">
                        <div class="ez-qr-grid-2">
                            <div class="ez-qr-field">
                                <label for="tema-palette" class="ez-qr-field-label">Palet warna</label>
                                <select id="tema-palette" class="ez-qr-input">
                                    <option value="indigo">Indigo</option>
                                    <option value="blue">Biru</option>
                                    <option value="emerald">Zamrud</option>
                                    <option value="rose">Mawar</option>
                                    <option value="amber">Amar</option>
                                </select>
                            </div>
                            <div class="ez-qr-field">
                                <span class="ez-qr-field-label">Mode situs</span>
                                <button type="button" id="tema-theme-toggle" class="ez-qr-btn is-sm">
                                    <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i>
                                    <span data-qr-dynamic="themeToggle" translate="no">Ganti Tema</span>
                                </button>
                            </div>
                        </div>

                        <div class="ez-qr-theme-preview">
                            <span class="ez-qr-theme-badge">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i>
                                <span id="tema-preview-label" translate="no">Pratinjau palet</span>
                            </span>
                            <div class="ez-qr-theme-content">
                                <div class="ez-qr-theme-qr" id="tema-preview-qr" aria-hidden="true"></div>
                                <div>
                                    <p class="ez-qr-theme-preview-title" id="tema-preview-title" translate="no">Warna aksen QR Code: Indigo</p>
                                    <p class="ez-qr-readonly">Palet aktif: <span id="tema-palette-active" translate="no">Indigo</span></p>
                                    <p class="ez-qr-meta" id="tema-status" aria-live="polite" translate="no">Pengaturan tema siap digunakan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
// Warna aksen halaman diatur lewat CSS custom properties
.ez-qr-code-styling[data-palette="emerald"] {
  --ez-qr-accent: #059669;
  --ez-qr-accent-strong: #047857;
}

// QR Code mengikuti warna aksen yang sama
new QRCodeStyling({
  data: "https://ui.eaz-zy.site/",
  dotsOptions: { color: "#059669", type: "rounded" },
  backgroundOptions: { color: "#FFFFFF" }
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat QR Code Styling</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        QR Code Styling membantu Anda menghadirkan QR Code yang konsisten dengan identitas visual merek.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Praktik Terbaik</p>
                    <h2 id="heading-tips" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips QR Code Styling</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        QR Code Styling mudah dipasang, tetapi perhatikan kontras warna, koreksi error, dan pengujian pindai agar QR Code tetap terbaca.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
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

    private function renderCompatibilitySection(): void
    {
        ?>
        <section id="kompatibilitas" class="scroll-mt-28" aria-labelledby="heading-kompatibilitas">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 11', 'heading-kompatibilitas', 'Kompatibilitas & Performa', 'MDN Canvas API', 'https://developer.mozilla.org/en-US/docs/Web/API/Canvas_API'); ?>

                <div class="ez-qr-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        QR Code Styling berjalan sepenuhnya di sisi klien. Berikut hal yang perlu diperhatikan saat
                        memakai library ini di produksi.
                    </p>

                    <ul class="ez-qr-grid-2">
                        <?php foreach (self::COMPATIBILITY as $item): ?>
                            <li class="ez-qr-demo-card">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                    <i data-lucide="<?= self::e($item['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <h3 class="mt-3 text-sm font-semibold text-slate-900"><?= self::e($item['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($item['text']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php $this->renderCodeBlock('code-kompatibilitas', <<<'CODE'
if (typeof window.QRCodeStyling === "function") {
  const qr = new QRCodeStyling({
    data: "https://ui.eaz-zy.site/",
    width: 300,
    height: 300
  });
  qr.append(document.getElementById("qr-code-container"));
} else {
  console.warn("QRCodeStyling belum dimuat.");
}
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
                        Pelajari sumber resmi QR Code Styling berikut untuk memahami instalasi, opsi tampilan, API,
                        dan pembaruan terbaru.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::DOC_LINKS as $doc): ?>
                        <li>
                            <a href="<?= self::e($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-blue-200 hover:bg-white">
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
        <header class="ez-qr-card-head">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($linkUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700">
                <?= self::e($linkLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="border-t border-slate-200 px-6 py-5 md:px-8 md:py-6">
            <div class="ez-qr-code-wrap">
                <button type="button" class="ez-qr-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin kode">
                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                </button>
                <pre class="ez-qr-code"><code id="<?= self::e($codeId) ?>" class="language-javascript"><?= self::e($code) ?></code></pre>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new QrCodeStylingPage())->render();
