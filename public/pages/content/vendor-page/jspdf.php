<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class JspdfPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'file-text', 'label' => 'Dokumen Dasar'],
        ['href' => '#teks', 'icon' => 'type', 'label' => 'Teks & Gaya'],
        ['href' => '#kertas', 'icon' => 'file', 'label' => 'Ukuran Kertas'],
        ['href' => '#bentuk', 'icon' => 'shapes', 'label' => 'Bentuk & Garis'],
        ['href' => '#gambar', 'icon' => 'image', 'label' => 'Gambar'],
        ['href' => '#tabel', 'icon' => 'table-2', 'label' => 'Tabel Data'],
        ['href' => '#multipage', 'icon' => 'files', 'label' => 'Multi-Halaman'],
        ['href' => '#keamanan', 'icon' => 'lock', 'label' => 'Keamanan'],
        ['href' => '#opsi', 'icon' => 'sliders-horizontal', 'label' => 'Opsi & Output'],
        ['href' => '#api', 'icon' => 'code-2', 'label' => 'API jsPDF'],
        ['href' => '#tema', 'icon' => 'palette', 'label' => 'Tema Warna'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#panduan', 'icon' => 'lightbulb', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'file-plus',
            'title' => 'Pembuatan PDF Sisi Klien',
            'text' => 'Memungkinkan pembuatan PDF langsung di browser tanpa beban server.',
        ],
        [
            'icon' => 'edit-3',
            'title' => 'Fleksibilitas Desain',
            'text' => 'Mendukung penambahan teks, gambar, bentuk, tabel, dan kustomisasi lainnya untuk output PDF.',
        ],
        [
            'icon' => 'file-type',
            'title' => 'Mudah Digunakan',
            'text' => 'API yang intuitif memungkinkan pengembang untuk dengan cepat mulai membuat dokumen PDF.',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'file-text',
            'color' => 'text-rose-500',
            'title' => 'Laporan PDF Tanpa Server',
            'text' => 'Dokumen PDF dibuat langsung di browser pengguna sehingga laporan, faktur, atau tiket dapat diunduh tanpa proses tambahan di server.',
        ],
        [
            'icon' => 'layout-template',
            'color' => 'text-blue-500',
            'title' => 'Isi Dokumen Fleksibel',
            'text' => 'Anda dapat menambahkan teks, gambar, garis, bentuk, dan tabel untuk menyusun dokumen yang rapi sesuai kebutuhan.',
        ],
        [
            'icon' => 'files',
            'color' => 'text-amber-500',
            'title' => 'Mendukung Banyak Halaman',
            'text' => 'Pisahkan konten ke beberapa halaman, atur ukuran kertas, dan tambahkan nomor halaman agar dokumen panjang tetap terstruktur.',
        ],
        [
            'icon' => 'shield-check',
            'color' => 'text-emerald-500',
            'title' => 'Aman untuk Data Pengguna',
            'text' => 'Karena diproses di sisi klien, data sensitif tidak perlu dikirim ke server hanya untuk dibuatkan berkas PDF.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'shield-check',
            'title' => 'Pastikan library sudah dimuat',
            'text' => 'Periksa window.jspdf sebelum memakai jsPDF. Muat vendor dengan defer lalu tunggu hingga siap agar dokumen tidak gagal dibuat.',
        ],
        [
            'icon' => 'ruler',
            'title' => 'Pahami satuan dan ukuran halaman',
            'text' => 'Tentukan unit (mm, pt, atau in), format kertas, dan orientasi di awal. Gunakan doc.internal.pageSize untuk menghitung batas margin.',
        ],
        [
            'icon' => 'shield-alert',
            'title' => 'Sanitasi nama file dan input pengguna',
            'text' => 'Bersihkan nama file dari karakter khusus serta batasi panjang teks pengguna sebelum ditulis ke dokumen PDF.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Pecah konten panjang menjadi halaman',
            'text' => 'Gunakan addPage() dan hitung tinggi teks dengan splitTextToSize() agar konten tidak terpotong di luar batas halaman.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'jsPDF — GitHub Repository',
            'url' => 'https://github.com/parallax/jsPDF',
            'domain' => 'github.com/parallax/jsPDF',
            'description' => 'Kode sumber, catatan rilis, dan panduan kontribusi untuk pustaka jsPDF.',
            'icon' => 'github',
            'icon_bg' => 'bg-rose-600',
            'accent' => 'group-hover:text-rose-600',
        ],
        [
            'title' => 'jsPDF — README & Panduan Cepat',
            'url' => 'https://github.com/parallax/jsPDF/blob/master/README.md',
            'domain' => 'github.com/parallax/jsPDF',
            'description' => 'Cara memasang, contoh dasar, opsi konstruktor, dan tautan penting dalam repositori.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-red-600',
            'accent' => 'group-hover:text-red-600',
        ],
        [
            'title' => 'jsPDF — Official API Docs',
            'url' => 'https://raw.githack.com/MrRio/jsPDF/master/docs/',
            'domain' => 'raw.githack.com/MrRio/jsPDF',
            'description' => 'Dokumentasi API resmi yang dihasilkan dari kode sumber jsPDF terbaru.',
            'icon' => 'book-text',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'jsPDF — Class Reference',
            'url' => 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html',
            'domain' => 'raw.githack.com/MrRio/jsPDF',
            'description' => 'Referensi lengkap kelas jsPDF: properti, konstruktor, dan seluruh method utama.',
            'icon' => 'code-2',
            'icon_bg' => 'bg-amber-600',
            'accent' => 'group-hover:text-amber-600',
        ],
        [
            'title' => 'jsPDF — Global Reference',
            'url' => 'https://raw.githack.com/MrRio/jsPDF/master/docs/global.html',
            'domain' => 'raw.githack.com/MrRio/jsPDF',
            'description' => 'Tipe global, utilitas internal, dan helper yang dipakai di dalam pustaka jsPDF.',
            'icon' => 'globe',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
        [
            'title' => 'jsPDF — Cell Module',
            'url' => 'https://raw.githack.com/MrRio/jsPDF/master/docs/module-cell.html',
            'domain' => 'raw.githack.com/MrRio/jsPDF',
            'description' => 'Dokumentasi modul cell untuk memahami struktur koordinat dan tabel internal.',
            'icon' => 'grid-3x3',
            'icon_bg' => 'bg-fuchsia-600',
            'accent' => 'group-hover:text-fuchsia-600',
        ],
        [
            'title' => 'jsPDF — Add Image Module',
            'url' => 'https://raw.githack.com/MrRio/jsPDF/master/docs/module-addImage.html',
            'domain' => 'raw.githack.com/MrRio/jsPDF',
            'description' => 'Panduan menambahkan gambar PNG, JPEG, dan format lain melalui addImage().',
            'icon' => 'image',
            'icon_bg' => 'bg-rose-700',
            'accent' => 'group-hover:text-rose-700',
        ],
        [
            'title' => 'jsPDF — Examples',
            'url' => 'https://github.com/parallax/jsPDF/tree/master/examples',
            'domain' => 'github.com/parallax/jsPDF',
            'description' => 'Kumpulan contoh resmi penggunaan jsPDF untuk berbagai kebutuhan dokumen.',
            'icon' => 'app-window',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'jsPDF — TypeScript Definitions',
            'url' => 'https://github.com/parallax/jsPDF/blob/master/types/index.d.ts',
            'domain' => 'github.com/parallax/jsPDF',
            'description' => 'Definisi tipe TypeScript untuk opsi konstruktor dan seluruh API jsPDF.',
            'icon' => 'file-code-2',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'jsPDF — Releases',
            'url' => 'https://github.com/parallax/jsPDF/releases',
            'domain' => 'github.com/parallax/jsPDF',
            'description' => 'Daftar rilis versi, perbaikan bug, dan perubahan terbaru pustaka jsPDF.',
            'icon' => 'tag',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-jspdf flex-1 bg-slate-50">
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
                            'root_class' => 'ez-jspdf',
                            'css_file' => '/css/ui-jspdf.css',
                            'js_files' => [['src' => '/js/basic-js/jspdf.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/jspdf/jspdf.umd.min.js'],
                            'code_wrap_class' => 'ez-jspdf-code-wrap',
                            'code_class' => 'ez-jspdf-code',
                            'copy_class' => 'ez-jspdf-copy-btn',
                            'accent' => 'rose',
                        ]);
                        $this->renderBasicSection();
                        $this->renderTextSection();
                        $this->renderPaperSection();
                        $this->renderShapeSection();
                        $this->renderImageSection();
                        $this->renderTableSection();
                        $this->renderMultiPageSection();
                        $this->renderSecuritySection();
                        $this->renderOptionsSection();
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
        <script src="/assets/vendor/jspdf/jspdf.umd.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-jspdf-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-jspdf-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-jspdf-glow-rose pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-jspdf-glow-orange pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">jsPDF</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-rose-400/25 bg-rose-400/10 px-4 py-1.5 text-xs font-medium text-rose-200">
                            <span class="flex h-2 w-2 rounded-full bg-rose-400"></span>
                            EazZy UI Library &bull; jsPDF
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-jspdf-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-300 ring-1 ring-rose-400/30 sm:flex">
                                <i data-lucide="file-text" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://github.com/parallax/jsPDF" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-rose-200">jsPDF</a>
                                    <span class="ez-jspdf-gradient-text">PDF Generator</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Library JavaScript untuk membuat file PDF di sisi klien&mdash;lengkap dengan demo teks, bentuk,
                                    gambar, tabel, multi-halaman, keamanan kata sandi, metadata, dan opsi output.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="book-open" class="h-3.5 w-3.5 text-rose-300" aria-hidden="true"></i> 15 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="sparkles" class="h-3.5 w-3.5 text-orange-300" aria-hidden="true"></i> 11+ Demo Interaktif
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Kode Siap Salin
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
        <nav class="ez-jspdf-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi jsPDF">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-jspdf-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-rose-100 bg-rose-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-rose-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-rose-700/80">
                    Semua demo di halaman ini berjalan di browser tanpa server. Ubah pengaturan, buat dokumen,
                    lalu unduh hasilnya sebagai file PDF asli.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu jsPDF?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">jsPDF</strong> adalah library JavaScript sumber terbuka untuk
                        menghasilkan dokumen PDF di sisi klien menggunakan HTML5. Ini sangat berguna untuk aplikasi web yang perlu
                        membuat laporan, faktur, atau dokumen lainnya langsung dari browser pengguna tanpa perlu interaksi server.
                        jsPDF mendukung penambahan teks, gambar, bentuk, tabel, dan banyak lagi.
                    </p>
                    <p>
                        Dalam proyek ini, jsPDF dapat dimanfaatkan untuk ekspor data menjadi format PDF, contoh implementasi dapat
                        dilihat pada halaman
                        <a href="https://ui.eaz-zy.site/data-management" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">Manajemen Data</a>.
                        Halaman ini memakai jsPDF versi 3.0.1 yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/jspdf/</code>.
                    </p>
                    <p>
                        Kunjungi situs resmi jsPDF untuk melihat semua fitur, demo, dan dokumentasi lengkapnya:
                        <a href="https://github.com/parallax/jsPDF" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">jsPDF</a>
                        dan
                        <a href="https://mrrio.github.io/jsPDF/" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">demo interaktif jsPDF</a>.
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

    private function renderBasicSection(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 01', 'heading-dasar', 'Dokumen PDF Pertama Anda', 'Panduan Dasar', 'https://github.com/parallax/jsPDF/blob/master/README.md'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Buat dokumen dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">new jsPDF()</code>,
                        tulis teks dan metadata melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">doc.text()</code>,
                        lalu simpan dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">doc.save()</code>.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-grid-2">
                            <div class="ez-jspdf-field">
                                <label for="pdf-basic-title" class="ez-jspdf-field-label" data-jspdf-text="basicTitleLabel">Judul dokumen</label>
                                <input type="text" id="pdf-basic-title" class="ez-jspdf-input" value="Laporan Sederhana">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-basic-text" class="ez-jspdf-field-label" data-jspdf-text="basicTextLabel">Isi dokumen</label>
                                <textarea id="pdf-basic-text" class="ez-jspdf-input ez-jspdf-textarea" rows="3">Dokumen PDF pertama dibuat langsung di browser dengan jsPDF.</textarea>
                            </div>
                        </div>

                        <div class="ez-jspdf-paper" aria-hidden="true">
                            <p class="ez-jspdf-paper-title" id="pdf-basic-preview-title">Laporan Sederhana</p>
                            <span class="ez-jspdf-paper-rule"></span>
                            <p class="ez-jspdf-paper-text" id="pdf-basic-preview-text">Dokumen PDF pertama dibuat langsung di browser dengan jsPDF.</p>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-basic-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="basicGenerate">Buat &amp; Unduh PDF</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-basic-status" aria-live="polite">Siap membuat PDF pertama Anda.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
const { jsPDF } = window.jspdf;

const doc = new jsPDF({ unit: "mm", format: "a4", orientation: "portrait" });

doc.setProperties({
  title: "Laporan Sederhana",
  author: "EazZy Studio",
  creator: "EazZy UI",
});

doc.setFont("helvetica", "bold");
doc.setFontSize(20);
doc.text("Laporan Sederhana", 20, 25);

doc.setFont("helvetica", "normal");
doc.setFontSize(12);
doc.text("Dokumen PDF pertama dibuat langsung di browser dengan jsPDF.", 20, 40);

doc.save("dokumen-dasar.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTextSection(): void
    {
        ?>
        <section id="teks" class="scroll-mt-28" aria-labelledby="heading-teks">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 02', 'heading-teks', 'Teks, Font, Warna & Perataan', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur font, gaya, ukuran, warna, dan perataan dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setFont()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setFontSize()</code>,
                        serta
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setTextColor()</code>.
                        Perubahan langsung terlihat pada pratinjau sebelum diunduh.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-text-font" class="ez-jspdf-field-label" data-jspdf-text="textFontLabel">Font</label>
                                <select id="pdf-text-font" class="ez-jspdf-input">
                                    <option value="helvetica">Helvetica</option>
                                    <option value="times">Times</option>
                                    <option value="courier">Courier</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-text-style" class="ez-jspdf-field-label" data-jspdf-text="textStyleLabel">Gaya</label>
                                <select id="pdf-text-style" class="ez-jspdf-input" translate="no">
                                    <option value="normal" data-jspdf-option="textStyleNormal">Normal</option>
                                    <option value="bold" data-jspdf-option="textStyleBold">Tebal</option>
                                    <option value="italic" data-jspdf-option="textStyleItalic">Miring</option>
                                    <option value="bolditalic" data-jspdf-option="textStyleBoldItalic">Tebal Miring</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-text-align" class="ez-jspdf-field-label" data-jspdf-text="textAlignLabel">Perataan</label>
                                <select id="pdf-text-align" class="ez-jspdf-input" translate="no">
                                    <option value="left" data-jspdf-option="textAlignLeft">Kiri</option>
                                    <option value="center" data-jspdf-option="textAlignCenter">Tengah</option>
                                    <option value="right" data-jspdf-option="textAlignRight">Kanan</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-text-size" class="ez-jspdf-field-label" data-jspdf-text="textSizeLabel">Ukuran</label>
                                <div class="ez-jspdf-range-row">
                                    <input type="range" id="pdf-text-size" min="12" max="36" step="1" value="20" class="ez-jspdf-range">
                                    <output for="pdf-text-size" id="pdf-text-size-value" class="ez-jspdf-output">20 pt</output>
                                </div>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-text-color" class="ez-jspdf-field-label" data-jspdf-text="textColorLabel">Warna</label>
                                <div class="ez-jspdf-color-row">
                                    <input type="color" id="pdf-text-color" value="#be123c" class="ez-jspdf-color" aria-label="Warna teks">
                                    <span class="ez-jspdf-color-code" id="pdf-text-color-value">#be123c</span>
                                </div>
                            </div>
                        </div>

                        <div class="ez-jspdf-field">
                            <label for="pdf-text-content" class="ez-jspdf-field-label" data-jspdf-text="textContentLabel">Teks PDF</label>
                            <textarea id="pdf-text-content" class="ez-jspdf-input ez-jspdf-textarea" rows="3">EazZy UI membantu Anda membuat dokumen PDF yang rapi langsung dari browser. Pilih font, ukuran, warna, dan perataan, lalu unduh hasilnya.</textarea>
                        </div>

                        <div class="ez-jspdf-paper ez-jspdf-paper--center">
                            <p id="pdf-text-preview" class="ez-jspdf-paper-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 20px; color: #be123c; text-align: left; font-weight: 400; font-style: normal;">EazZy UI membantu Anda membuat dokumen PDF yang rapi langsung dari browser. Pilih font, ukuran, warna, dan perataan, lalu unduh hasilnya.</p>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-text-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="textGenerate">Unduh PDF Teks</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-text-status" aria-live="polite">Pratinjau teks siap diatur.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-teks', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });

doc.setFont("times", "bolditalic");
doc.setFontSize(24);
doc.setTextColor("#be123c");
doc.text("Judul Berwarna", 105, 30, { align: "center" });

doc.setFont("helvetica", "normal");
doc.setFontSize(12);
doc.setTextColor("#1e293b");

const lines = doc.splitTextToSize(
  "Teks panjang akan dipecah otomatis mengikuti lebar halaman.",
  170
);
doc.text(lines, 20, 45, { lineHeightFactor: 1.5 });

doc.save("teks-gaya.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPaperSection(): void
    {
        ?>
        <section id="kertas" class="scroll-mt-28" aria-labelledby="heading-kertas">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 03', 'heading-kertas', 'Ukuran Kertas, Orientasi & Satuan', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih format kertas, orientasi, dan satuan melalui opsi konstruktor
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">unit</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">format</code>, dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">orientation</code>.
                        Ukuran aktual ditampilkan langsung di bawah kontrol.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-paper-format" class="ez-jspdf-field-label" data-jspdf-text="paperFormatLabel">Format kertas</label>
                                <select id="pdf-paper-format" class="ez-jspdf-input">
                                    <option value="a4">A4 (210 × 297 mm)</option>
                                    <option value="letter">Letter (216 × 279 mm)</option>
                                    <option value="a5">A5 (148 × 210 mm)</option>
                                    <option value="a3">A3 (297 × 420 mm)</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-paper-orientation" class="ez-jspdf-field-label" data-jspdf-text="paperOrientationLabel">Orientasi</label>
                                <select id="pdf-paper-orientation" class="ez-jspdf-input" translate="no">
                                    <option value="portrait" data-jspdf-option="paperPortrait">Potret</option>
                                    <option value="landscape" data-jspdf-option="paperLandscape">Lanskap</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-paper-unit" class="ez-jspdf-field-label" data-jspdf-text="paperUnitLabel">Satuan</label>
                                <select id="pdf-paper-unit" class="ez-jspdf-input">
                                    <option value="mm">mm</option>
                                    <option value="pt">pt</option>
                                    <option value="in">in</option>
                                </select>
                            </div>
                        </div>

                        <div class="ez-jspdf-info-box">
                            <i data-lucide="ruler" class="h-5 w-5 shrink-0 text-rose-600" aria-hidden="true"></i>
                            <p class="ez-jspdf-meta" id="pdf-paper-status" aria-live="polite">A4 · Potret · mm — 210 × 297 mm</p>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-paper-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="paperGenerate">Unduh PDF Kertas</span>
                            </button>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-kertas', <<<'CODE'
const { jsPDF } = window.jspdf;

const doc = new jsPDF({
  unit: "mm",
  format: "a4",
  orientation: "landscape",
});

const pageWidth = doc.internal.pageSize.getWidth();
const pageHeight = doc.internal.pageSize.getHeight();

doc.setDrawColor("#be123c");
doc.setLineWidth(0.5);
doc.rect(10, 10, pageWidth - 20, pageHeight - 20);

doc.setFontSize(18);
doc.text(
  `A4 Lanskap: ${pageWidth.toFixed(0)} x ${pageHeight.toFixed(0)} mm`,
  pageWidth / 2,
  pageHeight / 2,
  { align: "center" }
);

doc.save("kertas-a4-potret.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderShapeSection(): void
    {
        ?>
        <section id="bentuk" class="scroll-mt-28" aria-labelledby="heading-bentuk">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 04', 'heading-bentuk', 'Menggambar Bentuk & Garis', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">rect()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">roundedRect()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">circle()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">ellipse()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">line()</code>, dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">triangle()</code>
                        dengan warna isi serta garis yang dapat diatur.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-shape-fill" class="ez-jspdf-field-label" data-jspdf-text="shapeFillLabel">Warna isi</label>
                                <div class="ez-jspdf-color-row">
                                    <input type="color" id="pdf-shape-fill" value="#e11d48" class="ez-jspdf-color" aria-label="Warna isi bentuk">
                                    <span class="ez-jspdf-color-code" id="pdf-shape-fill-value">#e11d48</span>
                                </div>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-shape-stroke" class="ez-jspdf-field-label" data-jspdf-text="shapeStrokeLabel">Warna garis</label>
                                <div class="ez-jspdf-color-row">
                                    <input type="color" id="pdf-shape-stroke" value="#0f172a" class="ez-jspdf-color" aria-label="Warna garis bentuk">
                                    <span class="ez-jspdf-color-code" id="pdf-shape-stroke-value">#0f172a</span>
                                </div>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-shape-width" class="ez-jspdf-field-label" data-jspdf-text="shapeWidthLabel">Ketebalan garis</label>
                                <div class="ez-jspdf-range-row">
                                    <input type="range" id="pdf-shape-width" min="0.5" max="10" step="0.5" value="2" class="ez-jspdf-range">
                                    <output for="pdf-shape-width" id="pdf-shape-width-value" class="ez-jspdf-output">2 pt</output>
                                </div>
                            </div>
                        </div>

                        <div class="ez-jspdf-shape-preview" id="pdf-shape-preview" aria-label="Pratinjau warna dan bentuk">
                            <span class="ez-jspdf-shape ez-jspdf-shape--rect"></span>
                            <span class="ez-jspdf-shape ez-jspdf-shape--round"></span>
                            <span class="ez-jspdf-shape ez-jspdf-shape--circle"></span>
                            <span class="ez-jspdf-shape ez-jspdf-shape--line"></span>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-shape-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="shapeGenerate">Unduh PDF Bentuk</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-shape-status" aria-live="polite">Atur warna dan ketebalan garis, lalu unduh contoh bentuk.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-bentuk', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });

doc.setFillColor("#e11d48");
doc.setDrawColor("#0f172a");
doc.setLineWidth(2);

doc.rect(20, 25, 60, 35, "FD");
doc.roundedRect(95, 25, 70, 35, 6, 6, "FD");
doc.circle(45, 95, 18, "FD");
doc.ellipse(130, 95, 32, 18, "FD");
doc.line(20, 130, 180, 130);
doc.triangle(60, 145, 85, 185, 35, 185, "FD");

doc.save("bentuk-geometri.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderImageSection(): void
    {
        ?>
        <section id="gambar" class="scroll-mt-28" aria-labelledby="heading-gambar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 05', 'heading-gambar', 'Menambahkan Gambar & Logo', 'Modul Add Image', 'https://raw.githack.com/MrRio/jsPDF/master/docs/module-addImage.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Muat gambar dari aset lokal lalu sisipkan dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">doc.addImage()</code>.
                        Atur lebar, opasitas, dan keterangan gambar sebelum mengunduh PDF.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-image-source" class="ez-jspdf-field-label" data-jspdf-text="imageSourceLabel">Sumber gambar</label>
                                <select id="pdf-image-source" class="ez-jspdf-input" translate="no">
                                    <option value="logo" data-jspdf-option="imageSourceLogo">Logo EazZy UI</option>
                                    <option value="og" data-jspdf-option="imageSourceOg">Sampul EazZy UI</option>
                                </select>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-image-width" class="ez-jspdf-field-label" data-jspdf-text="imageWidthLabel">Lebar gambar (mm)</label>
                                <input type="number" id="pdf-image-width" class="ez-jspdf-input" min="20" max="150" step="5" value="60">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-image-opacity" class="ez-jspdf-field-label" data-jspdf-text="imageOpacityLabel">Opasitas</label>
                                <div class="ez-jspdf-range-row">
                                    <input type="range" id="pdf-image-opacity" min="0.2" max="1" step="0.1" value="1" class="ez-jspdf-range">
                                    <output for="pdf-image-opacity" id="pdf-image-opacity-value" class="ez-jspdf-output">100%</output>
                                </div>
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-image-caption" class="ez-jspdf-field-label" data-jspdf-text="imageCaptionLabel">Keterangan gambar</label>
                                <input type="text" id="pdf-image-caption" class="ez-jspdf-input" value="Logo resmi EazZy UI">
                            </div>
                        </div>

                        <div class="ez-jspdf-image-preview">
                            <img id="pdf-image-preview" src="/assets/images/logo-512.png" alt="Pratinjau gambar PDF" class="ez-jspdf-image">
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-image-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="imageGenerate">Unduh PDF Gambar</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-image-status" aria-live="polite">Pilih gambar dan atur ukuran sebelum membuat PDF.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-gambar', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });

function loadImage(src) {
  return new Promise((resolve, reject) => {
    const image = new Image();
    image.onload = () => resolve(image);
    image.onerror = reject;
    image.src = src;
  });
}

const image = await loadImage("/assets/images/logo-512.png");
doc.addImage(image, "PNG", 20, 25, 60, 60);
doc.text("Logo resmi EazZy UI", 20, 95);

doc.save("gambar-pdf.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderTableSection(): void
    {
        ?>
        <section id="tabel" class="scroll-mt-28" aria-labelledby="heading-tabel">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 06', 'heading-tabel', 'Tabel Invoice Interaktif', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ubah item invoice langsung di halaman, tambah atau hapus baris, lalu unduh PDF. Tabel digambar
                        manual dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">rect()</code>,
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">text()</code>, dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">line()</code>
                        termasuk perhitungan subtotal, pajak, dan total.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-toolbar" role="group" aria-label="Kontrol tabel invoice PDF">
                            <button type="button" id="pdf-table-add" class="ez-jspdf-btn is-primary is-sm">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="invoiceAdd">Tambah Item</span>
                            </button>
                            <button type="button" id="pdf-table-reset" class="ez-jspdf-btn is-sm">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="invoiceReset">Reset Tabel</span>
                            </button>
                            <div class="ez-jspdf-field ez-jspdf-field--tax">
                                <label for="pdf-tax-rate" class="ez-jspdf-field-label" data-jspdf-text="invoiceTaxLabel">Pajak (%)</label>
                                <input type="number" id="pdf-tax-rate" class="ez-jspdf-input" min="0" max="100" step="1" value="11">
                            </div>
                            <p class="ez-jspdf-meta ez-jspdf-meta--count" id="pdf-table-count" aria-live="polite">4 item siap diekspor</p>
                        </div>

                        <div class="ez-jspdf-table-wrap">
                            <table id="pdf-invoice-table" class="ez-jspdf-table">
                                <thead>
                                    <tr>
                                        <th scope="col" data-jspdf-text="descLabel">Deskripsi</th>
                                        <th scope="col" data-jspdf-text="qtyLabel">Qty</th>
                                        <th scope="col" data-jspdf-text="priceLabel">Harga</th>
                                        <th scope="col" data-jspdf-text="subtotalLabel">Subtotal</th>
                                        <th scope="col" data-jspdf-text="actionLabel">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pdf-invoice-rows"></tbody>
                            </table>
                        </div>

                        <dl class="ez-jspdf-totals">
                            <div class="ez-jspdf-total-row">
                                <dt data-jspdf-text="invoiceSubtotal">Subtotal</dt>
                                <dd id="pdf-table-subtotal">Rp 6.000.000</dd>
                            </div>
                            <div class="ez-jspdf-total-row">
                                <dt data-jspdf-text="invoiceTax">Pajak</dt>
                                <dd id="pdf-table-tax">Rp 660.000</dd>
                            </div>
                            <div class="ez-jspdf-total-row ez-jspdf-total-row--grand">
                                <dt data-jspdf-text="invoiceTotal">Total</dt>
                                <dd id="pdf-table-total">Rp 6.660.000</dd>
                            </div>
                        </dl>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-table-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="invoiceGenerate">Unduh PDF Tabel</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-table-status" aria-live="polite">Invoice contoh siap diunduh.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tabel', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });

const rows = [
  { desc: "Desain Antarmuka", qty: 1, price: 1500000 },
  { desc: "Pengembangan Frontend", qty: 1, price: 2500000 },
  { desc: "Pengujian QA", qty: 2, price: 750000 },
  { desc: "Deployment", qty: 1, price: 500000 },
];

doc.setFillColor("#e11d48");
doc.rect(15, 30, 180, 10, "F");
doc.setTextColor("#ffffff");
doc.setFont("helvetica", "bold");
doc.text("Deskripsi", 20, 36);
doc.text("Subtotal", 190, 36, { align: "right" });

let y = 44;
doc.setTextColor("#0f172a");
doc.setFont("helvetica", "normal");
rows.forEach((row) => {
  const subtotal = row.qty * row.price;
  doc.text(row.desc, 20, y);
  doc.text(subtotal.toLocaleString("id-ID"), 190, y, { align: "right" });
  doc.line(15, y + 3, 195, y + 3);
  y += 9;
});

doc.save("invoice-tabel.pdf");
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderMultiPageSection(): void
    {
        ?>
        <section id="multipage" class="scroll-mt-28" aria-labelledby="heading-multipage">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Fitur 07', 'heading-multipage', 'Dokumen Multi-Halaman & Nomor Halaman', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gunakan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">addPage()</code>
                        untuk membuat halaman baru dan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setPage()</code>
                        untuk kembali menulis header serta footer &ldquo;Halaman n dari total&rdquo; di setiap halaman.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-multipage-title" class="ez-jspdf-field-label" data-jspdf-text="multipageTitleLabel">Judul dokumen</label>
                                <input type="text" id="pdf-multipage-title" class="ez-jspdf-input" value="Panduan Penggunaan EazZy UI">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-multipage-count" class="ez-jspdf-field-label" data-jspdf-text="multipageCountLabel">Jumlah halaman</label>
                                <input type="number" id="pdf-multipage-count" class="ez-jspdf-input" min="1" max="8" step="1" value="3">
                            </div>
                        </div>

                        <div class="ez-jspdf-info-box">
                            <i data-lucide="files" class="h-5 w-5 shrink-0 text-rose-600" aria-hidden="true"></i>
                            <p class="ez-jspdf-meta" id="pdf-multipage-status" aria-live="polite">3 halaman siap dibuat.</p>
                        </div>
                        <ol id="pdf-multipage-outline" class="ez-jspdf-outline"></ol>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-multipage-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="multipageGenerate">Unduh PDF Multi-Halaman</span>
                            </button>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-multipage', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });
const totalPages = 3;

for (let page = 1; page <= totalPages; page += 1) {
  if (page > 1) doc.addPage();

  doc.setFontSize(16);
  doc.text("Panduan Penggunaan EazZy UI", 20, 20);

  doc.setFontSize(11);
  doc.text(`Bagian ${page}`, 20, 45);
  doc.text(`Halaman ${page} dari ${totalPages}`, 190, 285, { align: "right" });
}

doc.save("multi-halaman.pdf");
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
                <?php $this->renderCardHead('Fitur 08', 'heading-keamanan', 'Proteksi PDF dengan Kata Sandi', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        jsPDF mendukung opsi
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">encryption</code>
                        untuk mengenkripsi dokumen dengan kata sandi pengguna dan pemilik, serta mengatur izin cetak.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-security-password" class="ez-jspdf-field-label" data-jspdf-text="securityPasswordLabel">Kata sandi pengguna</label>
                                <input type="password" id="pdf-security-password" class="ez-jspdf-input" value="rahasia123" autocomplete="off">
                            </div>
                        </div>
                        <div class="ez-jspdf-check-row">
                            <label class="ez-jspdf-check">
                                <input type="checkbox" id="pdf-security-show">
                                <span data-jspdf-text="securityShowLabel">Tampilkan kata sandi</span>
                            </label>
                            <label class="ez-jspdf-check">
                                <input type="checkbox" id="pdf-security-print" checked>
                                <span data-jspdf-text="securityPrintLabel">Izinkan mencetak</span>
                            </label>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-security-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="securityGenerate">Unduh PDF Terproteksi</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-security-status" aria-live="polite">Masukkan kata sandi untuk melindungi dokumen PDF.</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-keamanan', <<<'CODE'
const { jsPDF } = window.jspdf;

const doc = new jsPDF({
  unit: "mm",
  format: "a4",
  encryption: {
    userPassword: "rahasia123",
    ownerPassword: "pemilik-2026",
    userPermissions: ["print"],
  },
});

doc.setFontSize(18);
doc.text("Dokumen Rahasia", 20, 30);
doc.setFontSize(11);
doc.text("PDF ini dilindungi kata sandi pengguna.", 20, 42);

doc.save("dokumen-aman.pdf");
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
                <?php $this->renderCardHead('Fitur 09', 'heading-opsi', 'Metadata & Tipe Output PDF', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Atur metadata dengan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">setProperties()</code>,
                        aktifkan
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">compress</code>, lalu
                        analisis ukuran output melalui
                        <code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">doc.output()</code>
                        bertipe blob, arraybuffer, atau datauristring.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-controls-grid">
                            <div class="ez-jspdf-field">
                                <label for="pdf-meta-title" class="ez-jspdf-field-label" data-jspdf-text="metaTitleLabel">Judul metadata</label>
                                <input type="text" id="pdf-meta-title" class="ez-jspdf-input" value="Laporan EazZy UI">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-meta-author" class="ez-jspdf-field-label" data-jspdf-text="metaAuthorLabel">Penulis</label>
                                <input type="text" id="pdf-meta-author" class="ez-jspdf-input" value="EazZy Studio">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-meta-subject" class="ez-jspdf-field-label" data-jspdf-text="metaSubjectLabel">Subjek</label>
                                <input type="text" id="pdf-meta-subject" class="ez-jspdf-input" value="Demo jsPDF">
                            </div>
                            <div class="ez-jspdf-field">
                                <label for="pdf-output-type" class="ez-jspdf-field-label" data-jspdf-text="outputTypeLabel">Tipe output</label>
                                <select id="pdf-output-type" class="ez-jspdf-input">
                                    <option value="blob">Blob</option>
                                    <option value="arraybuffer">ArrayBuffer</option>
                                    <option value="datauristring">Data URI</option>
                                </select>
                            </div>
                        </div>
                        <div class="ez-jspdf-check-row">
                            <label class="ez-jspdf-check">
                                <input type="checkbox" id="pdf-compress" checked>
                                <span data-jspdf-text="compressLabel">Aktifkan kompresi</span>
                            </label>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-options-analyze" class="ez-jspdf-btn is-sm">
                                <i data-lucide="activity" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="optionsAnalyze">Analisis Output</span>
                            </button>
                            <button type="button" id="pdf-options-generate" class="ez-jspdf-btn is-primary is-sm">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="optionsGenerate">Unduh PDF</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-options-status" aria-live="polite">Atur metadata lalu analisis output PDF.</p>
                        <div id="pdf-options-result" class="ez-jspdf-api-grid" role="region" aria-label="Hasil analisis output PDF"></div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-opsi', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4", compress: true });

doc.setProperties({
  title: "Laporan EazZy UI",
  author: "EazZy Studio",
  subject: "Demo jsPDF",
  creator: "EazZy UI",
});

doc.text("Laporan EazZy UI", 20, 25);

const blob = doc.output("blob");
console.log("Ukuran PDF:", blob.size, "byte");

const dataUri = doc.output("datauristring");
console.log(dataUri.startsWith("data:application/pdf"));

doc.save("laporan-eazzy-ui.pdf");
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
                <?php $this->renderCardHead('Fitur 10', 'heading-api', 'Eksplorasi API jsPDF', 'Dokumentasi API', 'https://raw.githack.com/MrRio/jsPDF/master/docs/'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Pilih operasi untuk melihat informasi dokumen, hasil menggambar bentuk, atau penambahan halaman.
                        Panel hasil menampilkan nilai JSON dari properti dan method jsPDF secara langsung.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-toolbar">
                            <div class="ez-jspdf-field ez-jspdf-field--api">
                                <label for="pdf-api-operation" class="ez-jspdf-field-label" data-jspdf-text="apiOperationLabel">Operasi API</label>
                                <select id="pdf-api-operation" class="ez-jspdf-input" translate="no">
                                    <option value="info" data-jspdf-option="apiOpInfo">Informasi Dokumen</option>
                                    <option value="shape" data-jspdf-option="apiOpShape">Gambar Bentuk</option>
                                    <option value="page" data-jspdf-option="apiOpPage">Tambah Halaman</option>
                                </select>
                            </div>
                            <button type="button" id="pdf-api-run" class="ez-jspdf-btn is-primary">
                                <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="apiRun">Jalankan API</span>
                            </button>
                        </div>

                        <p class="ez-jspdf-meta" id="pdf-api-status" aria-live="polite">Pilih operasi lalu jalankan untuk melihat hasilnya.</p>
                        <div role="region" aria-label="Output API jsPDF">
                            <pre id="pdf-api-output" class="ez-jspdf-json-output">{}</pre>
                        </div>
                    </div>

                    <dl class="ez-jspdf-api-grid ez-jspdf-api-grid--methods">
                        <div class="ez-jspdf-api-item">
                            <dt>new jsPDF(options)</dt>
                            <dd>Membuat dokumen baru dengan opsi unit, format, orientasi, kompresi, dan enkripsi.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.text(text, x, y, options)</dt>
                            <dd>Menulis teks pada koordinat tertentu dengan opsi perataan dan faktor jarak baris.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.setFont(name, style)</dt>
                            <dd>Memilih font bawaan seperti helvetica, times, atau courier beserta gaya tebal dan miring.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.setFontSize(size)</dt>
                            <dd>Mengatur ukuran huruf dalam satuan poin.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.setTextColor(color)</dt>
                            <dd>Mengatur warna teks dalam format hex, nama warna, atau nilai RGB.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.rect(x, y, w, h, style)</dt>
                            <dd>Menggambar persegi panjang dengan gaya isi, garis, atau keduanya.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.addImage(image, format, x, y, w, h)</dt>
                            <dd>Menyisipkan gambar PNG atau JPEG ke dalam halaman PDF.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.addPage(format, orientation)</dt>
                            <dd>Menambahkan halaman baru dengan ukuran dan orientasi yang diinginkan.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.setProperties(metadata)</dt>
                            <dd>Mengisi judul, penulis, subjek, kata kunci, dan pembuat dokumen PDF.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.output(type)</dt>
                            <dd>Menghasilkan PDF sebagai blob, arraybuffer, datauristring, atau tipe lain yang didukung.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.getNumberOfPages()</dt>
                            <dd>Mengembalikan jumlah halaman yang sudah dibuat dalam dokumen.</dd>
                        </div>
                        <div class="ez-jspdf-api-item">
                            <dt>doc.save(filename)</dt>
                            <dd>Menyimpan dan mengunduh dokumen PDF langsung dari browser pengguna.</dd>
                        </div>
                    </dl>
                </div>

                <?php $this->renderCodeBlock('code-api', <<<'CODE'
const { jsPDF } = window.jspdf;
const doc = new jsPDF({ unit: "mm", format: "a4" });

doc.setFontSize(16);
doc.text("Eksplorasi API jsPDF", 20, 25);

const info = {
  version: jsPDF.version,
  pages: doc.getNumberOfPages(),
  pageWidth: doc.internal.pageSize.getWidth(),
  pageHeight: doc.internal.pageSize.getHeight(),
  fonts: Object.keys(doc.getFontList()),
  blobSize: doc.output("blob").size,
};

console.log(JSON.stringify(info, null, 2));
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
                <?php $this->renderCardHead('Fitur 11', 'heading-tema', 'Palet Warna Dokumen PDF', 'Referensi Kelas', 'https://raw.githack.com/MrRio/jsPDF/master/docs/jsPDF.html'); ?>

                <div class="ez-jspdf-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        PDF tidak memiliki mode gelap bawaan, tetapi warna dokumen dapat disesuaikan dengan identitas merek.
                        Pilih palet untuk melihat pratinjau warna lalu unduh sampul PDF bertema.
                    </p>

                    <div class="ez-jspdf-demo-card">
                        <div class="ez-jspdf-toolbar" role="group" aria-label="Kontrol palet warna PDF">
                            <button type="button" class="ez-jspdf-btn is-sm is-active" data-pdf-palette="corporate" aria-pressed="true">
                                <i data-lucide="building-2" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="themeCorporate">Korporat</span>
                            </button>
                            <button type="button" class="ez-jspdf-btn is-sm" data-pdf-palette="dark" aria-pressed="false">
                                <i data-lucide="moon" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="themeDark">Gelap</span>
                            </button>
                            <button type="button" class="ez-jspdf-btn is-sm" data-pdf-palette="minimal" aria-pressed="false">
                                <i data-lucide="minus" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="themeMinimal">Minimal</span>
                            </button>
                        </div>

                        <div id="pdf-theme-preview" class="ez-jspdf-theme-preview" data-palette="corporate">
                            <span class="ez-jspdf-swatch ez-jspdf-swatch--bg"></span>
                            <span class="ez-jspdf-swatch ez-jspdf-swatch--primary"></span>
                            <span class="ez-jspdf-swatch ez-jspdf-swatch--accent"></span>
                            <span class="ez-jspdf-swatch ez-jspdf-swatch--text"></span>
                        </div>

                        <div class="ez-jspdf-toolbar">
                            <button type="button" id="pdf-theme-generate" class="ez-jspdf-btn is-primary">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="themeGenerate">Unduh PDF Tema</span>
                            </button>
                            <button type="button" id="pdf-theme-toggle" class="ez-jspdf-btn is-sm">
                                <i data-lucide="sun-moon" class="h-4 w-4" aria-hidden="true"></i> <span data-jspdf-text="themeToggle">Ubah Tema Situs</span>
                            </button>
                        </div>
                        <p class="ez-jspdf-meta" id="pdf-theme-status" aria-live="polite">Palet Korporat dipilih.</p>
                        <p class="ez-jspdf-meta" id="pdf-theme-site" aria-live="polite">Tema situs: Terang</p>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-tema', <<<'CODE'
const { jsPDF } = window.jspdf;
const palette = {
  bg: "#ffffff",
  primary: "#be123c",
  accent: "#f59e0b",
  text: "#0f172a",
};

const doc = new jsPDF({ unit: "mm", format: "a4" });
doc.setFillColor(palette.bg);
doc.rect(0, 0, 210, 297, "F");

doc.setFillColor(palette.primary);
doc.roundedRect(16, 20, 178, 46, 4, 4, "F");

doc.setTextColor("#ffffff");
doc.setFont("helvetica", "bold");
doc.setFontSize(22);
doc.text("Palet Korporat", 26, 46);

doc.setTextColor(palette.accent);
doc.setFontSize(12);
doc.text("Contoh penerapan warna pada dokumen PDF.", 26, 82);

doc.save("tema-korporat.pdf");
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
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat jsPDF</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        jsPDF memudahkan pembuatan dokumen PDF langsung dari browser, cocok untuk laporan, faktur, dan berkas yang perlu diunduh pengguna.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips jsPDF yang Aman &amp; Efisien</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pembuatan PDF di browser memberi pengalaman langsung kepada pengguna, tetapi tetap perlu memperhatikan
                        satuan halaman, ukuran gambar, nama file, dan pengaturan halaman agar dokumen rapi.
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
                        Pelajari sumber resmi jsPDF berikut untuk memahami opsi konstruktor, seluruh method kelas, modul gambar,
                        contoh penggunaan, definisi TypeScript, hingga riwayat rilis terbaru.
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
        <header class="ez-jspdf-card-head">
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
        <div class="ez-jspdf-code-wrap">
            <button type="button" class="ez-jspdf-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-jspdf-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new JspdfPage())->render();
?>
