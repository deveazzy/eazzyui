<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class ApexChartsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'line-chart', 'label' => 'Grafik Garis'],
        ['href' => '#area', 'icon' => 'area-chart', 'label' => 'Area & Gradien'],
        ['href' => '#kolom', 'icon' => 'bar-chart-3', 'label' => 'Kolom & Batang'],
        ['href' => '#campuran', 'icon' => 'layers', 'label' => 'Kombinasi'],
        ['href' => '#proporsi', 'icon' => 'pie-chart', 'label' => 'Proporsi'],
        ['href' => '#radial', 'icon' => 'gauge', 'label' => 'Radial & Gauge'],
        ['href' => '#radar', 'icon' => 'radar', 'label' => 'Radar'],
        ['href' => '#statistik', 'icon' => 'activity', 'label' => 'Statistik'],
        ['href' => '#heatmap', 'icon' => 'layout-grid', 'label' => 'Heatmap'],
        ['href' => '#hierarki', 'icon' => 'boxes', 'label' => 'Hierarki'],
        ['href' => '#keuangan', 'icon' => 'trending-up', 'label' => 'Keuangan'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API & Ekspor'],
        ['href' => '#tema', 'icon' => 'sun-moon', 'label' => 'Tema'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#panduan', 'icon' => 'lightbulb', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'sparkles',
            'title' => 'Tampilan Modern & Estetis',
            'text' => 'Menghasilkan grafik yang terlihat profesional dan indah secara default, dengan animasi yang halus saat data dimuat.',
        ],
        [
            'icon' => 'mouse-pointer-click',
            'title' => 'Sangat Interaktif',
            'text' => 'Mendukung fitur zoom, pan, dan tooltips yang kaya tanpa konfigurasi tambahan, meningkatkan pengalaman pengguna.',
        ],
        [
            'icon' => 'settings-2',
            'title' => 'Kaya Opsi Kustomisasi',
            'text' => 'Menyediakan API yang luas untuk mengubah hampir setiap aspek visual dari grafik, mulai dari warna hingga format label.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'eye',
            'color' => 'text-sky-500',
            'title' => 'Data Lebih Mudah Dipahami',
            'text' => 'Grafik interaktif membantu pemula dan tim melihat tren, perbandingan, serta pola data tanpa membaca tabel angka yang panjang.',
        ],
        [
            'icon' => 'mouse-pointer-click',
            'color' => 'text-blue-500',
            'title' => 'Langsung Bisa Dijelajahi',
            'text' => 'Tooltip, zoom, dan legenda aktif membantu pengguna memeriksa detail nilai hanya dengan mengarahkan kursor atau mengetuk grafik.',
        ],
        [
            'icon' => 'palette',
            'color' => 'text-amber-500',
            'title' => 'Tampilan Konsisten di Semua Tema',
            'text' => 'Warna, label, dan grid dapat menyesuaikan tema terang maupun gelap sehingga grafik tetap nyaman dibaca di halaman Anda.',
        ],
        [
            'icon' => 'file-down',
            'color' => 'text-emerald-500',
            'title' => 'Mudah Diekspor dan Dibagikan',
            'text' => 'Hasil grafik dapat diunduh sebagai gambar atau SVG untuk laporan, presentasi, dan dokumentasi tanpa perlu mengambil tangkapan layar.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'lightbulb',
            'title' => 'Pilih tipe grafik sesuai pertanyaan data',
            'text' => 'Garis untuk tren waktu, batang untuk perbandingan kategori, proporsi untuk komposisi, dan scatter untuk korelasi.',
        ],
        [
            'icon' => 'gauge',
            'title' => 'Jaga agar grafik tetap ringan',
            'text' => 'Batasi jumlah seri dan titik data yang ditampilkan sekaligus, serta matikan animasi saat membangun ulang banyak grafik.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Gunakan formatter angka dan tanggal',
            'text' => 'Format mata uang, persentase, dan tanggal melalui formatter agar label sumbu dan tooltip konsisten dengan bahasa pengguna.',
        ],
        [
            'icon' => 'refresh-cw',
            'title' => 'Hancurkan instance sebelum membangun ulang',
            'text' => 'Panggil chart.destroy() ketika mengganti tema atau bahasa, lalu buat instance baru dengan opsi yang sudah disesuaikan.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'ApexCharts — Installation',
            'url' => 'https://apexcharts.com/docs/installation/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Panduan instalasi via npm, CDN, dan cara memuat ApexCharts di halaman.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'ApexCharts — Chart Types',
            'url' => 'https://apexcharts.com/docs/chart-types/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Daftar semua jenis grafik: garis, area, batang, pie, radar, heatmap, candlestick, dan lainnya.',
            'icon' => 'pie-chart',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'ApexCharts — Chart Options',
            'url' => 'https://apexcharts.com/docs/options/chart/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Opsi dasar grafik seperti tinggi, tipe, toolbar, animasi, dan pengaturan font.',
            'icon' => 'settings-2',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'ApexCharts — Series & Data',
            'url' => 'https://apexcharts.com/docs/options/series/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Struktur data seri untuk grafik tunggal, multi-seri, sumbu waktu, dan data bertingkat.',
            'icon' => 'database',
            'icon_bg' => 'bg-cyan-600',
            'accent' => 'group-hover:text-cyan-600',
        ],
        [
            'title' => 'ApexCharts — X & Y Axis',
            'url' => 'https://apexcharts.com/docs/options/xaxis/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Konfigurasi sumbu X dan Y: kategori, tipe, label, judul, dan tick.',
            'icon' => 'sliders-horizontal',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
        [
            'title' => 'ApexCharts — Tooltip & Legend',
            'url' => 'https://apexcharts.com/docs/options/tooltip/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Mengatur tooltip interaktif, formatter nilai, serta posisi dan tampilan legenda.',
            'icon' => 'message-square',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'ApexCharts — Colors & Theme',
            'url' => 'https://apexcharts.com/docs/options/colors/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Palet warna, mode gelap, tema bawaan, dan penyesuaian warna per seri.',
            'icon' => 'palette',
            'icon_bg' => 'bg-fuchsia-600',
            'accent' => 'group-hover:text-fuchsia-600',
        ],
        [
            'title' => 'ApexCharts — Toolbar & Export',
            'url' => 'https://apexcharts.com/docs/options/chart/toolbar/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Tombol toolbar bawaan: unduh PNG/SVG, zoom, pan, seleksi, dan reset.',
            'icon' => 'download',
            'icon_bg' => 'bg-blue-700',
            'accent' => 'group-hover:text-blue-700',
        ],
        [
            'title' => 'ApexCharts — Methods & API',
            'url' => 'https://apexcharts.com/docs/methods/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Method API seperti updateSeries, updateOptions, dataURI, dan destroy.',
            'icon' => 'code-2',
            'icon_bg' => 'bg-sky-700',
            'accent' => 'group-hover:text-sky-700',
        ],
        [
            'title' => 'ApexCharts — Responsive',
            'url' => 'https://apexcharts.com/docs/options/responsive/',
            'domain' => 'apexcharts.com/docs',
            'description' => 'Breakpoint responsif untuk menyesuaikan legenda, tinggi, dan toolbar di layar kecil.',
            'icon' => 'layout-grid',
            'icon_bg' => 'bg-cyan-700',
            'accent' => 'group-hover:text-cyan-700',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-apexcharts flex-1 bg-slate-50">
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
                            'root_class' => 'ez-apexcharts',
                            'css_file' => '/css/ui-apexcharts.css',
                            'js_files' => [['src' => '/js/basic-js/apexcharts.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/apexcharts/apexcharts.min.js'],
                            'code_wrap_class' => 'ez-apexcharts-code-wrap',
                            'code_class' => 'ez-apexcharts-code',
                            'copy_class' => 'ez-apexcharts-copy-btn',
                            'accent' => 'blue',
                        ]);
                        $this->renderLineSection();
                        $this->renderAreaSection();
                        $this->renderColumnSection();
                        $this->renderMixedSection();
                        $this->renderProportionSection();
                        $this->renderRadialSection();
                        $this->renderRadarSection();
                        $this->renderStatisticSection();
                        $this->renderHeatmapSection();
                        $this->renderHierarchySection();
                        $this->renderFinanceSection();
                        $this->renderApiSection();
                        $this->renderThemeSection();
                        $this->renderBenefits();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <script src="/assets/vendor/apexcharts/apexcharts.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-apexcharts-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-apexcharts-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-apexcharts-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-apexcharts-glow-cyan pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">ApexCharts</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-4 py-1.5 text-xs font-medium text-sky-200">
                            <span class="flex h-2 w-2 rounded-full bg-sky-400"></span>
                            EazZy UI Library &bull; ApexCharts
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-apexcharts-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-500/20 text-sky-300 ring-1 ring-sky-400/30 sm:flex">
                                <i data-lucide="area-chart" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://apexcharts.com/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-sky-200">ApexCharts</a>
                                    <span class="ez-apexcharts-gradient-text">Interaktif</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Pustaka grafik JavaScript modern untuk visualisasi data yang indah dan interaktif&mdash;lengkap dengan
                                    belasan jenis grafik, animasi halus, zoom dan pan, tooltip informatif, toolbar unduh, hingga tema
                                    terang dan gelap.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-sky-300" aria-hidden="true"></i> 15 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-cyan-300" aria-hidden="true"></i> 20+ Demo Grafik
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="ez-apexcharts-hero-cta inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-500">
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
        <nav class="ez-apexcharts-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi apexcharts">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-apexcharts-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-sky-100 bg-sky-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-sky-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-sky-700/80">
                    Arahkan kursor ke grafik untuk melihat tooltip, gunakan toolbar di kanan atas untuk zoom, pan, atau mengunduh
                    gambar, dan coba tombol <strong>Ganti Tema</strong> pada bagian tema untuk melihat palet gelap.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu ApexCharts?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">ApexCharts</strong> adalah pustaka grafik (charting library) modern
                        yang bersifat open-source untuk membuat visualisasi data yang indah dan interaktif. Keunggulan utamanya terletak
                        pada tampilannya yang sangat profesional, animasi yang halus, dan fitur interaktif seperti zoom, pan, serta
                        tooltip yang informatif langsung dari kotaknya.
                    </p>
                    <p>
                        Pustaka ini sangat cocok untuk dasbor analitik dan laporan data karena kemampuannya menyajikan data kompleks
                        dengan cara yang mudah dipahami dan menarik secara visual. Halaman ini memakai ApexCharts versi 4.7.0 yang
                        tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/apexcharts/</code>.
                        Kunjungi situs resmi ApexCharts untuk melihat semua fitur dan dokumentasi lengkapnya:
                        <a href="https://apexcharts.com/" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-600 hover:underline">apexcharts.com</a>.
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

    private function renderLineSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 01', 'heading-dasar', 'Grafik Garis Dasar', 'Panduan Line Chart', 'https://apexcharts.com/docs/chart-types/line-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Contoh paling dasar: grafik garis tren suhu rata-rata bulanan. Arahkan kursor ke titik data untuk melihat
                        tooltip, atau gunakan toolbar di kanan atas untuk zoom dan mengunduh gambar SVG/PNG.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div id="lineChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik garis suhu rata-rata bulanan"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
<div id="lineChartNew"></div>

<script src="/assets/vendor/apexcharts/apexcharts.min.js"></script>
<script>
  const options = {
    series: [{
      name: "Suhu (°C)",
      data: [25, 26, 27, 26, 28, 29, 27, 25, 26, 28, 29, 30],
    }],
    chart: { type: "line", height: 340, toolbar: { show: true } },
    stroke: { curve: "smooth", width: 3 },
    xaxis: {
      categories: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
      title: { text: "Bulan" },
    },
    yaxis: { title: { text: "Suhu Rata-rata" } },
    tooltip: { y: { formatter: (val) => val + " °C" } },
  };

  const chart = new ApexCharts(document.querySelector("#lineChartNew"), options);
  chart.render();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAreaSection(): void
    {
        ?>
        <section id="area" class="scroll-mt-28" aria-labelledby="heading-area">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 02', 'heading-area', 'Area & Gradien Interaktif', 'Panduan Area Chart', 'https://apexcharts.com/docs/chart-types/area-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Grafik area dengan isian gradien menampilkan pendapatan bulanan. Gunakan tombol di bawah untuk mengacak data
                        melalui <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">updateSeries()</code>
                        atau mengganti tipe grafik antara area dan garis melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">updateOptions()</code>.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-toolbar" role="group" aria-label="Kontrol grafik pendapatan">
                            <button type="button" id="revenue-randomize" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="shuffle" class="h-4 w-4" aria-hidden="true"></i> Acak Data
                            </button>
                            <button type="button" id="revenue-type-toggle" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i> Ganti Tipe
                            </button>
                            <p class="ez-apexcharts-meta mb-0 ml-auto" aria-live="polite">
                                Tipe aktif: <strong id="revenue-type-status" class="text-slate-900">Area</strong>
                            </p>
                        </div>

                        <div id="chart-pendapatan-bulanan" class="ez-apexcharts-chart" role="img" aria-label="Grafik area pendapatan bulanan"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-area', <<<'CODE'
const options = {
  series: [{
    name: "Pendapatan (Juta Rp)",
    data: [120, 155, 130, 180, 160, 210, 240, 220, 250, 280, 310, 300],
  }],
  chart: { type: "area", height: 340 },
  stroke: { curve: "smooth", width: 2 },
  fill: {
    type: "gradient",
    gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.2 },
  },
  xaxis: {
    categories: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
    title: { text: "Bulan" },
  },
  yaxis: { title: { text: "Pendapatan (Juta Rp)" } },
};

const chart = new ApexCharts(document.querySelector("#chart-pendapatan-bulanan"), options);
chart.render();

// Perbarui data tanpa membangun ulang grafik
chart.updateSeries([{ name: "Pendapatan (Juta Rp)", data: [140, 170, 150, 190] }]);

// Ganti tipe grafik
chart.updateOptions({ chart: { type: "line" } });
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderColumnSection(): void
    {
        ?>
        <section id="kolom" class="scroll-mt-28" aria-labelledby="heading-kolom">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 03', 'heading-kolom', 'Kolom & Batang Horizontal', 'Panduan Bar Chart', 'https://apexcharts.com/docs/chart-types/bar-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Dua orientasi grafik batang: kolom vertikal untuk membandingkan penjualan antar bulan, dan batang horizontal
                        untuk menampilkan peringkat kepuasan pelanggan. Label data persentase ditampilkan langsung di ujung batang.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-2">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Kolom Vertikal (Penjualan Produk)</h3>
                                    <p>Perbandingan volume penjualan produk antar bulan.</p>
                                </figcaption>
                                <div id="columnChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik kolom penjualan produk"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Batang Horizontal (Survei Kepuasan)</h3>
                                    <p>Peringkat tingkat kepuasan pelanggan dari sangat puas hingga tidak puas.</p>
                                </figcaption>
                                <div id="barChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik batang kepuasan pelanggan"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-kolom', <<<'CODE'
const columnOptions = {
  series: [{ name: "Penjualan", data: [76, 85, 101, 98, 87, 105, 91, 114, 94] }],
  chart: { type: "bar", height: 320 },
  plotOptions: { bar: { horizontal: false, columnWidth: "55%", borderRadius: 5 } },
  dataLabels: { enabled: false },
  xaxis: {
    categories: ["Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt"],
    title: { text: "Bulan" },
  },
  yaxis: { title: { text: "Jumlah Penjualan" } },
};

const horizontalOptions = {
  series: [{ name: "Tingkat Kepuasan", data: [85, 90, 78, 92, 88] }],
  chart: { type: "bar", height: 320 },
  plotOptions: { bar: { horizontal: true, borderRadius: 5 } },
  dataLabels: { enabled: true, formatter: (val) => val + "%" },
  xaxis: {
    categories: ["Sangat Puas", "Puas", "Cukup Puas", "Kurang Puas", "Tidak Puas"],
    title: { text: "Tingkat Kepuasan (%)" },
  },
};

new ApexCharts(document.querySelector("#columnChart"), columnOptions).render();
new ApexCharts(document.querySelector("#barChartNew"), horizontalOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderMixedSection(): void
    {
        ?>
        <section id="campuran" class="scroll-mt-28" aria-labelledby="heading-campuran">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-campuran', 'Kombinasi & Linimasa (Range Bar)', 'Panduan Mixed Chart', 'https://apexcharts.com/docs/chart-types/mixed-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Grafik kombinasi menggabungkan kolom penjualan dengan garis laba dalam satu sumbu. Di sampingnya, grafik
                        <strong>range bar</strong> menampilkan rentang waktu setiap tugas pada linimasa proyek.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-2">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Mixed Chart (Penjualan & Laba)</h3>
                                    <p>Kolom untuk penjualan dan garis untuk laba per bulan.</p>
                                </figcaption>
                                <div id="mixedChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik kombinasi penjualan dan laba"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Range Bar (Linimasa Tugas)</h3>
                                    <p>Rentang tanggal mulai dan selesai setiap tugas proyek.</p>
                                </figcaption>
                                <div id="rangeBarChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik range bar linimasa tugas"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-campuran', <<<'CODE'
const mixedOptions = {
  series: [
    { name: "Penjualan", type: "column", data: [23, 11, 22, 27, 13, 22, 37, 21, 44, 22, 30, 18] },
    { name: "Laba", type: "line", data: [30, 25, 36, 30, 45, 35, 64, 52, 59, 36, 39, 51] },
  ],
  chart: { type: "line", height: 320, stacked: false },
  stroke: { width: [0, 2] },
  plotOptions: { bar: { columnWidth: "50%" } },
  xaxis: { type: "datetime" },
  yaxis: { title: { text: "Jumlah" }, min: 0 },
  tooltip: { shared: true, intersect: false },
};

const rangeBarOptions = {
  series: [{
    name: "Linimasa Tugas",
    data: [
      { x: "Tugas 1", y: [new Date("2024-01-01").getTime(), new Date("2024-01-05").getTime()] },
      { x: "Tugas 2", y: [new Date("2024-01-04").getTime(), new Date("2024-01-09").getTime()] },
    ],
  }],
  chart: { type: "rangeBar", height: 320 },
  plotOptions: { bar: { horizontal: true, borderRadius: 5 } },
  xaxis: { type: "datetime", title: { text: "Tanggal" } },
};

new ApexCharts(document.querySelector("#mixedChart"), mixedOptions).render();
new ApexCharts(document.querySelector("#rangeBarChart"), rangeBarOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderProportionSection(): void
    {
        ?>
        <section id="proporsi" class="scroll-mt-28" aria-labelledby="heading-proporsi">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-proporsi', 'Pie, Donut & Polar Area', 'Panduan Pie Chart', 'https://apexcharts.com/docs/chart-types/pie-donut/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tiga cara menampilkan komposisi data: donut pada wadah <strong>Contoh Anda</strong>, pie chart distribusi
                        trafik, dan polar area untuk preferensi kategori. Semua legenda ditempatkan di bawah grafik agar rapi di
                        layar sempit.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-3">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Donut (Contoh Anda)</h3>
                                    <p>Wadah <code>#chart-contoh-anda</code> yang dapat Anda sesuaikan sendiri.</p>
                                </figcaption>
                                <div id="chart-contoh-anda" class="ez-apexcharts-chart" role="img" aria-label="Grafik donut contoh Anda"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Pie Chart (Distribusi Trafik)</h3>
                                    <p>Proporsi sumber kunjungan situs dalam persen.</p>
                                </figcaption>
                                <div id="pieChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik pie distribusi trafik"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Polar Area (Preferensi Kategori)</h3>
                                    <p>Ukuran irisan lingkaran menunjukkan proporsi kategori.</p>
                                </figcaption>
                                <div id="polarAreaChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik polar area preferensi kategori"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-proporsi', <<<'CODE'
const donutOptions = {
  series: [44, 55, 13, 33],
  labels: ["Tim A", "Tim B", "Tim C", "Tim D"],
  chart: { type: "donut", height: 300 },
  legend: { position: "bottom" },
  plotOptions: {
    pie: {
      donut: {
        labels: {
          show: true,
          total: { show: true, label: "Total" },
        },
      },
    },
  },
};

const pieOptions = {
  series: [35, 25, 20, 12, 8],
  labels: ["Organik", "Sosial", "Langsung", "Rujukan", "Iklan"],
  chart: { type: "pie", height: 300 },
  legend: { position: "bottom" },
  dataLabels: { formatter: (val) => val.toFixed(1) + "%" },
};

const polarOptions = {
  series: [42, 30, 15, 8, 5],
  labels: ["Elektronik", "Pakaian", "Makanan", "Otomotif", "Lainnya"],
  chart: { type: "polarArea", height: 300 },
  legend: { position: "bottom" },
};

new ApexCharts(document.querySelector("#chart-contoh-anda"), donutOptions).render();
new ApexCharts(document.querySelector("#pieChart"), pieOptions).render();
new ApexCharts(document.querySelector("#polarAreaChartNew"), polarOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderRadialSection(): void
    {
        ?>
        <section id="radial" class="scroll-mt-28" aria-labelledby="heading-radial">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-radial', 'Radial Bar & Gauge', 'Panduan Radial Bar', 'https://apexcharts.com/docs/chart-types/radialbar-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Radial bar menampilkan kemajuan beberapa tahap proyek dalam bentuk persentase melingkar, sedangkan gauge
                        setengah lingkaran cocok untuk satu indikator utama seperti skor kepuasan pelanggan.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-2">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Radial Bar (Kemajuan Proyek)</h3>
                                    <p>Empat tahap proyek dengan persentase kemajuan masing-masing.</p>
                                </figcaption>
                                <div id="radialBarChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik radial bar kemajuan proyek"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Gauge (Kepuasan Pelanggan)</h3>
                                    <p>Indikator tunggal setengah lingkaran dengan nilai persentase.</p>
                                </figcaption>
                                <div id="gaugeChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik gauge kepuasan pelanggan"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-radial', <<<'CODE'
const radialOptions = {
  series: [85, 70, 60, 95],
  labels: ["Desain", "Pengembangan", "Pengujian", "Implementasi"],
  chart: { type: "radialBar", height: 320 },
  plotOptions: {
    radialBar: {
      hollow: { size: "50%" },
      dataLabels: {
        name: { show: true },
        value: { show: true, formatter: (val) => val + "%" },
        total: {
          show: true,
          label: "Total",
          formatter: (w) => {
            const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
            return total / w.globals.series.length + "%";
          },
        },
      },
    },
  },
};

const gaugeOptions = {
  series: [72],
  labels: ["Kepuasan Pelanggan"],
  chart: { type: "radialBar", height: 300 },
  plotOptions: {
    radialBar: {
      startAngle: -90,
      endAngle: 90,
      hollow: { size: "60%" },
      dataLabels: {
        name: { show: true },
        value: { show: true, formatter: (val) => val + "%" },
        total: { show: true, label: "Skor" },
      },
    },
  },
};

new ApexCharts(document.querySelector("#radialBarChartNew"), radialOptions).render();
new ApexCharts(document.querySelector("#gaugeChart"), gaugeOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderRadarSection(): void
    {
        ?>
        <section id="radar" class="scroll-mt-28" aria-labelledby="heading-radar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-radar', 'Radar Chart Multi-Seri', 'Panduan Radar Chart', 'https://apexcharts.com/docs/chart-types/radar-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Grafik radar membandingkan dua pemain pada enam atribut sekaligus: kecepatan, kekuatan, ketahanan,
                        agility, akurasi, dan kerja sama. Semakin luas area yang terbentuk, semakin seimbang performanya.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div id="radarChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik radar statistik pemain"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-radar', <<<'CODE'
const radarOptions = {
  series: [
    { name: "Pemain A", data: [70, 80, 65, 90, 75, 85] },
    { name: "Pemain B", data: [60, 75, 80, 70, 85, 90] },
  ],
  chart: { type: "radar", height: 340 },
  xaxis: {
    categories: ["Kecepatan", "Kekuatan", "Ketahanan", "Agility", "Akurasi", "Kerja Sama"],
  },
  yaxis: { tickAmount: 5 },
  fill: { opacity: 0.2 },
  stroke: { width: 2 },
  markers: { size: 4 },
};

new ApexCharts(document.querySelector("#radarChartNew"), radarOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderStatisticSection(): void
    {
        ?>
        <section id="statistik" class="scroll-mt-28" aria-labelledby="heading-statistik">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 08', 'heading-statistik', 'Box Plot, Bubble & Scatter', 'Panduan Scatter Chart', 'https://apexcharts.com/docs/chart-types/scatter-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tiga grafik untuk analisis statistik: box plot menunjukkan distribusi nilai melalui kuartil dan median,
                        bubble memvisualisasikan tiga dimensi data (X, Y, ukuran gelembung), dan scatter menunjukkan korelasi dua
                        variabel numerik.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-3">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Box Plot (Distribusi Nilai)</h3>
                                    <p>Kuartil, median, dan rentang nilai setiap grup data.</p>
                                </figcaption>
                                <div id="boxPlotChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik box plot distribusi nilai"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Bubble (Kinerja Karyawan)</h3>
                                    <p>Jam kerja mingguan, poin kinerja, dan jumlah tugas selesai.</p>
                                </figcaption>
                                <div id="bubbleChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik bubble kinerja karyawan"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Scatter (Korelasi Data)</h3>
                                    <p>Hubungan antara variabel X dan variabel Y dari dua data set.</p>
                                </figcaption>
                                <div id="scatterChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik scatter korelasi data"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-statistik', <<<'CODE'
const boxPlotOptions = {
  series: [{
    type: "boxPlot",
    data: [
      { x: "Grup A", y: [10, 20, 30, 40, 50] },
      { x: "Grup B", y: [15, 25, 35, 45, 55] },
      { x: "Grup C", y: [20, 30, 40, 50, 60] },
    ],
  }],
  chart: { type: "boxPlot", height: 320 },
  plotOptions: {
    boxPlot: { colors: { upper: "#0ea5e9", lower: "#6366f1" } },
  },
  xaxis: { title: { text: "Grup Data" } },
  yaxis: { title: { text: "Nilai" } },
};

const bubbleOptions = {
  series: [
    { name: "Departemen 1", data: [[10, 120, 30], [25, 150, 45]] },
    { name: "Departemen 2", data: [[15, 90, 20], [30, 130, 35]] },
  ],
  chart: { type: "bubble", height: 320 },
  xaxis: {
    title: { text: "Jam Kerja Mingguan" },
    labels: { formatter: (val) => Math.round(val) + " Jam Kerja" },
  },
  yaxis: {
    title: { text: "Poin Kinerja" },
    labels: { formatter: (val) => Math.round(val) + " Poin" },
  },
};

const scatterOptions = {
  series: [
    { name: "Data Set A", data: [[5.4, 170], [6.2, 175], [7.1, 180]] },
    { name: "Data Set B", data: [[5.0, 160], [5.8, 165], [6.7, 170]] },
  ],
  chart: { type: "scatter", height: 320 },
  markers: { size: 6 },
  xaxis: { title: { text: "Variabel X" } },
  yaxis: { title: { text: "Variabel Y" } },
};

new ApexCharts(document.querySelector("#boxPlotChartNew"), boxPlotOptions).render();
new ApexCharts(document.querySelector("#bubbleChartNew"), bubbleOptions).render();
new ApexCharts(document.querySelector("#scatterChartNew"), scatterOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderHeatmapSection(): void
    {
        ?>
        <section id="heatmap" class="scroll-mt-28" aria-labelledby="heading-heatmap">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 09', 'heading-heatmap', 'Heatmap & Treemap', 'Panduan Heatmap', 'https://apexcharts.com/docs/chart-types/heatmap-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Heatmap menampilkan intensitas aktivitas pengguna sepanjang hari dalam gradasi warna, sementara treemap
                        merepresentasikan ukuran file per kategori dalam persegi panjang yang proporsional dengan nilainya.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-2">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Heatmap (Aktivitas Pengguna)</h3>
                                    <p>Intensitas aktivitas per jam pada pagi, siang, sore, dan malam.</p>
                                </figcaption>
                                <div id="heatmapChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik heatmap aktivitas pengguna"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Treemap (Struktur File)</h3>
                                    <p>Ukuran file berdasarkan kategori dokumen, gambar, video, dan lainnya.</p>
                                </figcaption>
                                <div id="treemapChartNew" class="ez-apexcharts-chart" role="img" aria-label="Grafik treemap struktur file"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-heatmap', <<<'CODE'
const heatmapOptions = {
  series: [
    { name: "Pagi", data: [{ x: "1 Jam", y: 32 }, { x: "2 Jam", y: 45 }] },
    { name: "Siang", data: [{ x: "1 Jam", y: 58 }, { x: "2 Jam", y: 64 }] },
  ],
  chart: { type: "heatmap", height: 320 },
  xaxis: {
    categories: ["1 Jam", "2 Jam", "3 Jam"],
    title: { text: "Waktu (Jam)" },
  },
  yaxis: { title: { text: "Bagian Hari" } },
  plotOptions: {
    heatmap: {
      colorScale: {
        ranges: [
          { from: 0, to: 25, name: "Rendah", color: "#f59e0b" },
          { from: 26, to: 50, name: "Sedang", color: "#10b981" },
          { from: 51, to: 75, name: "Tinggi", color: "#3b82f6" },
          { from: 76, to: 100, name: "Sangat Tinggi", color: "#8b5cf6" },
        ],
      },
    },
  },
};

const treemapOptions = {
  series: [{
    data: [
      { x: "Dokumen", y: 400 },
      { x: "Gambar", y: 300 },
      { x: "Video", y: 250 },
      { x: "Audio", y: 150 },
      { x: "Aplikasi", y: 100 },
    ],
  }],
  chart: { type: "treemap", height: 320 },
  title: { text: "Ukuran File Berdasarkan Kategori", align: "center" },
};

new ApexCharts(document.querySelector("#heatmapChartNew"), heatmapOptions).render();
new ApexCharts(document.querySelector("#treemapChartNew"), treemapOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderHierarchySection(): void
    {
        ?>
        <section id="hierarki" class="scroll-mt-28" aria-labelledby="heading-hierarki">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 10', 'heading-hierarki', 'Treemap & Slope Chart', 'Panduan Treemap', 'https://apexcharts.com/docs/chart-types/treemap-chart/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Selain treemap di bagian sebelumnya, <strong>slope chart</strong> memvisualisasikan perubahan peringkat
                        atau nilai antara dua titik waktu. Garis yang naik menunjukkan perbaikan peringkat, sedangkan garis turun
                        menunjukkan penurunan.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div id="slopeChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik slope perubahan peringkat produk"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-hierarki', <<<'CODE'
const slopeOptions = {
  series: [
    { name: "Produk A", data: [{ x: "2023", y: 3 }, { x: "2024", y: 1 }] },
    { name: "Produk B", data: [{ x: "2023", y: 5 }, { x: "2024", y: 2 }] },
    { name: "Produk C", data: [{ x: "2023", y: 2 }, { x: "2024", y: 4 }] },
  ],
  chart: { type: "line", height: 340, zoom: { enabled: false } },
  stroke: { curve: "straight", width: 3 },
  markers: { size: 6, strokeWidth: 2 },
  xaxis: {
    type: "category",
    categories: ["2023", "2024"],
    axisBorder: { show: false },
    axisTicks: { show: false },
  },
  yaxis: {
    reversed: true,
    min: 1,
    max: 10,
    tickAmount: 9,
    labels: { formatter: (val) => `Peringkat ${Math.round(val)}` },
  },
  tooltip: {
    shared: false,
    intersect: true,
    y: {
      formatter: (val, { seriesIndex, dataPointIndex, w }) => {
        const kategori = w.config.series[seriesIndex].name;
        const tahun = w.config.xaxis.categories[dataPointIndex];
        return `${kategori}: Peringkat ${Math.round(val)} pada ${tahun}`;
      },
    },
  },
  legend: { position: "right", offsetY: 40 },
};

new ApexCharts(document.querySelector("#slopeChart"), slopeOptions).render();
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFinanceSection(): void
    {
        ?>
        <section id="keuangan" class="scroll-mt-28" aria-labelledby="heading-keuangan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 11', 'heading-keuangan', 'Range Area & Candlestick', 'Panduan Candlestick', 'https://apexcharts.com/docs/chart-types/candlestick/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Untuk data keuangan, <strong>range area</strong> menunjukkan rentang harga minimum dan maksimum harian,
                        sedangkan <strong>candlestick</strong> menampilkan harga open, high, low, dan close setiap periode.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-grid-2">
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Range Area (Rentang Harga Saham)</h3>
                                    <p>Rentang harga minimum dan maksimum harian selama 30 hari.</p>
                                </figcaption>
                                <div id="rangeAreaChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik range area rentang harga saham"></div>
                            </figure>
                            <figure class="ez-apexcharts-chart-card">
                                <figcaption>
                                    <h3>Candlestick (Pergerakan Harga Saham)</h3>
                                    <p>Harga open, high, low, dan close selama 20 periode.</p>
                                </figcaption>
                                <div id="candlestickChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik candlestick pergerakan harga saham"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-keuangan', <<<'CODE'
const rangeAreaOptions = {
  series: [{
    name: "Rentang Harga",
    data: [
      { x: new Date("2024-01-01").getTime(), y: [110, 135] },
      { x: new Date("2024-01-02").getTime(), y: [118, 142] },
    ],
  }],
  chart: { type: "rangeArea", height: 320 },
  stroke: { curve: "smooth" },
  xaxis: { type: "datetime", title: { text: "Tanggal" } },
  yaxis: { title: { text: "Harga" } },
  tooltip: {
    x: { format: "dd MMM" },
    y: { formatter: (val) => `Min: ${val[0]}, Max: ${val[1]}` },
  },
};

const candlestickOptions = {
  series: [{
    name: "Harga Saham",
    data: [
      { x: new Date("2024-01-01").getTime(), y: [65, 72, 63, 70] },
      { x: new Date("2024-01-02").getTime(), y: [70, 75, 68, 73] },
    ],
  }],
  chart: { type: "candlestick", height: 340 },
  plotOptions: {
    candlestick: {
      colors: { upward: "#10b981", downward: "#ef4444" },
      wick: { useFillColor: true },
    },
  },
  xaxis: { type: "datetime", title: { text: "Tanggal" } },
  yaxis: { title: { text: "Harga" } },
};

new ApexCharts(document.querySelector("#rangeAreaChart"), rangeAreaOptions).render();
new ApexCharts(document.querySelector("#candlestickChart"), candlestickOptions).render();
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
                <?php $this->renderCardHead('Fitur 12', 'heading-api', 'API, Event & Ekspor Grafik', 'Dokumentasi Methods', 'https://apexcharts.com/docs/methods/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Grafik dapat dikendalikan dari JavaScript setelah dirender: perbarui data dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">updateSeries()</code>,
                        tampilkan atau sembunyikan legenda dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">updateOptions()</code>,
                        serta unduh PNG memakai
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">dataURI()</code>.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-toolbar" role="group" aria-label="Kontrol API grafik">
                            <button type="button" id="api-randomize" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="shuffle" class="h-4 w-4" aria-hidden="true"></i> Perbarui Data
                            </button>
                            <button type="button" id="api-toggle-legend" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="eye" class="h-4 w-4" aria-hidden="true"></i><span data-api-legend-label>Sembunyikan Legenda</span>
                            </button>
                            <button type="button" id="api-export-png" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="image" class="h-4 w-4" aria-hidden="true"></i> Unduh PNG
                            </button>
                            <button type="button" id="api-export-csv" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i> Ekspor CSV
                            </button>
                            <button type="button" id="api-reset" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> Reset
                            </button>
                            <p class="ez-apexcharts-meta mb-0 ml-auto" aria-live="polite">
                                <span id="api-status">2 seri aktif</span>
                            </p>
                        </div>

                        <div id="apiChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik garis interaktif pengunjung dan konversi"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const chart = new ApexCharts(document.querySelector("#apiChart"), {
  series: [
    { name: "Pengunjung", data: [820, 932, 901, 934, 1290, 1330, 1320] },
    { name: "Konversi", data: [120, 132, 101, 134, 290, 230, 220] },
  ],
  chart: {
    type: "line",
    height: 320,
    events: {
      dataPointSelection: (event, ctx, config) => {
        console.log("Titik dipilih:", config.dataPointIndex);
      },
    },
  },
  xaxis: {
    categories: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
    title: { text: "Hari" },
  },
  yaxis: { title: { text: "Jumlah" } },
});
chart.render();

// Perbarui data
chart.updateSeries([
  { name: "Pengunjung", data: [900, 880, 950, 1020, 1400, 1380, 1350] },
  { name: "Konversi", data: [130, 128, 115, 150, 310, 260, 240] },
]);

// Sembunyikan legenda
chart.updateOptions({ legend: { show: false } });

// Unduh PNG
chart.dataURI().then(({ imgURI }) => {
  const link = document.createElement("a");
  link.href = imgURI;
  link.download = "grafik-api.png";
  link.click();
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
                <?php $this->renderCardHead('Fitur 13', 'heading-tema', 'Tema Terang & Gelap serta Responsif', 'Panduan Responsive', 'https://apexcharts.com/docs/options/responsive/'); ?>

                <div class="ez-apexcharts-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Seluruh grafik di halaman ini mengikuti tema situs melalui atribut
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">data-theme</code>
                        pada elemen <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">html</code>.
                        Saat tema berubah, grafik dibangun ulang dengan palet warna, warna teks, dan garis grid yang sesuai.
                    </p>

                    <div class="ez-apexcharts-demo-card">
                        <div class="ez-apexcharts-toolbar" role="group" aria-label="Kontrol tema grafik">
                            <button type="button" id="theme-demo-toggle" class="ez-apexcharts-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> Ganti Tema
                            </button>
                            <p class="ez-apexcharts-meta mb-0 ml-auto">
                                Tema situs saat ini: <strong id="theme-demo-status" class="text-slate-900">Terang</strong>
                            </p>
                        </div>

                        <div id="themeChart" class="ez-apexcharts-chart" role="img" aria-label="Grafik batang pendapatan dan target yang mengikuti tema"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
const isDark = document.documentElement.getAttribute("data-theme") === "dark";

const options = {
  series: [
    { name: "Pendapatan", data: [44, 55, 57, 56, 61, 58] },
    { name: "Target", data: [50, 52, 55, 58, 60, 62] },
  ],
  chart: { type: "bar", height: 320, foreColor: isDark ? "#cbd5e1" : "#475569" },
  theme: { mode: isDark ? "dark" : "light" },
  grid: { borderColor: isDark ? "#1e293b" : "#e2e8f0" },
  xaxis: { title: { text: "Bulan" } },
  yaxis: { title: { text: "Penjualan (Juta Rp)" } },
  legend: { show: true },
};

let chart = new ApexCharts(document.querySelector("#themeChart"), options);
chart.render();

document.addEventListener("eaz:themechange", () => {
  chart.destroy();
  chart = new ApexCharts(document.querySelector("#themeChart"), buildThemeOptions());
  chart.render();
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Keunggulan</p>
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat ApexCharts</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        ApexCharts membantu pemula menyajikan data dalam bentuk grafik yang mudah dibaca, interaktif, dan tetap ringan di halaman web.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips ApexCharts yang Nyaman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Grafik yang baik langsung menjawab pertanyaan data, tetap terbaca di layar kecil, dan konsisten dengan tema
                        serta bahasa halaman.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi ApexCharts berikut untuk memahami jenis grafik, opsi, sumbu, tooltip, warna, toolbar,
                        method API, dan pengaturan responsif.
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
        <header class="ez-apexcharts-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 transition-colors hover:border-sky-300 hover:bg-sky-100 hover:text-sky-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-apexcharts-code-wrap">
            <button type="button" class="ez-apexcharts-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-apexcharts-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new ApexChartsPage())->render();
?>
