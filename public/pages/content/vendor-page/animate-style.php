<?php
require_once __DIR__ . '/../basic-page/partials/HeadAssetsGuide.php';

final class AnimateStylePage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#panduan-penggunaan', 'icon' => 'list-checks', 'label' => 'Panduan Penggunaan'],
        ['href' => '#manfaat', 'icon' => 'sparkles', 'label' => 'Manfaat'],
        ['href' => '#contoh-penerapan', 'icon' => 'play-circle', 'label' => 'Contoh Penerapan'],
        ['href' => '#dokumentasi', 'icon' => 'library', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'layers',
            'title' => 'Siap Pakai dalam Satu Kelas',
            'text' => 'Tambahkan kelas animate__animated dan nama efek untuk menghidupkan elemen tanpa menulis keyframes sendiri.',
        ],
        [
            'icon' => 'gauge',
            'title' => 'Ringan & Tanpa JavaScript',
            'text' => 'Animasi dasar berjalan murni dengan CSS sehingga tidak menambah beban skrip di halaman.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Modifier Fleksibel',
            'text' => 'Kombinasikan durasi, delay, dan jumlah iterasi lewat kelas modifier yang konsisten.',
        ],
    ];

    private const GUIDE_STEPS = [
        [
            'title' => 'Instalasi via npm (Disarankan):',
            'text' => 'Buka terminal di direktori root proyek dan jalankan perintah berikut:',
            'code_id' => 'animate-code-1',
            'lang' => 'bash',
            'code' => 'npm install animate.css --save',
        ],
        [
            'title' => 'Muat CSS di Halaman Anda:',
            'text' => 'Sertakan file CSS Animate di bagian `<head>` dokumen HTML Anda. Jika Anda menggunakan bundler seperti Webpack, Anda bisa mengimpornya langsung di JavaScript utama Anda.',
            'code_id' => 'animate-code-2',
            'lang' => 'html',
            'code' => '<!-- Menggunakan CDN (opsi cepat) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- Atau jika diinstal via npm dan disalin ke public/css/ -->
<link rel="stylesheet" href="public/css/_animate.css"/>',
            'note' => '*Catatan: Anda sudah memiliki file `_animate.css` di `public/css/`, jadi Anda bisa menggunakan jalur relatif ke file tersebut.*',
            'extra_note' => 'Di proyek ini, file vendor tersedia di `assets/vendor/animate/animate.min.css` dan sudah dimuat otomatis oleh halaman.',
        ],
        [
            'title' => 'Tambahkan Kelas Animasi ke Elemen HTML:',
            'text' => 'Untuk menganimasikan elemen, tambahkan kelas `animate__animated` dan kelas animasi spesifik (misalnya `animate__bounce`) ke elemen HTML Anda.',
            'code_id' => 'animate-code-3',
            'lang' => 'html',
            'code' => '<h1 class="animate__animated animate__bounce">Halo Dunia!</h1>',
        ],
        [
            'title' => 'Memicu Animasi dengan JavaScript (Opsional):',
            'text' => 'Untuk memicu animasi saat suatu peristiwa terjadi (misalnya klik tombol), Anda dapat menambahkan dan menghapus kelas dengan JavaScript.',
            'code_id' => 'animate-code-4',
            'lang' => 'javascript',
            'code' => 'const element = document.querySelector(\'.my-element\');
element.classList.add(\'animate__animated\', \'animate__bounceOut\'); // Tambahkan animasi keluar

element.addEventListener(\'animationend\', () => {
  element.classList.remove(\'animate__bounceOut\'); // Hapus kelas setelah animasi selesai
});',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'bolt',
            'color' => 'text-yellow-500',
            'title' => 'Implementasi Cepat',
            'text' => 'Tambahkan animasi kompleks hanya dengan beberapa kelas CSS, menghemat waktu pengembangan.',
        ],
        [
            'icon' => 'library',
            'color' => 'text-purple-500',
            'title' => 'Koleksi Animasi Luas',
            'text' => 'Menyediakan puluhan efek animasi masuk, keluar, perhatian, dan efek khusus lainnya.',
        ],
        [
            'icon' => 'brush',
            'color' => 'text-green-500',
            'title' => 'Dapat Disesuaikan',
            'text' => 'Meskipun siap pakai, durasi, delay, dan iterasi animasi dapat dengan mudah disesuaikan.',
        ],
        [
            'icon' => 'globe',
            'color' => 'text-blue-500',
            'title' => 'Kompatibilitas Lintas Browser',
            'text' => 'Bekerja dengan baik di sebagian besar browser modern tanpa masalah kompatibilitas.',
        ],
    ];

    private const DEMO_BUTTONS = [
        [
            'id' => 'bounceBtn',
            'animation' => 'bounce',
            'label' => 'Bounce',
            'icon' => 'move-vertical',
            'variant' => 'bounce',
        ],
        [
            'id' => 'fadeInUpBtn',
            'animation' => 'fadeInUp',
            'label' => 'Fade In Up',
            'icon' => 'arrow-up',
            'variant' => 'fade-up',
        ],
        [
            'id' => 'shakeXBtn',
            'animation' => 'shakeX',
            'label' => 'Shake X',
            'icon' => 'move-horizontal',
            'variant' => 'shake-x',
        ],
        [
            'id' => 'tadaBtn',
            'animation' => 'tada',
            'label' => 'Tada',
            'icon' => 'sparkles',
            'variant' => 'tada',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'Animate.css — Situs Resmi',
            'url' => 'https://animate.style/',
            'domain' => 'animate.style',
            'description' => 'Situs resmi Animate.css dengan galeri efek animasi, pencarian kelas, dan dokumentasi lengkap.',
            'icon' => 'globe',
            'icon_bg' => 'bg-rose-600',
            'accent' => 'group-hover:text-rose-600',
        ],
        [
            'title' => 'Animate.css — Dokumentasi',
            'url' => 'https://animate.style/#documentation',
            'domain' => 'animate.style/#documentation',
            'description' => 'Panduan pemakaian kelas dasar, modifier durasi, delay, dan iterasi animasi.',
            'icon' => 'book-open',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
        [
            'title' => 'Animate.css — Repositori GitHub',
            'url' => 'https://github.com/animate-css/animate.css',
            'domain' => 'github.com/animate-css/animate.css',
            'description' => 'Kode sumber, catatan rilis, dan pelacak masalah resmi proyek Animate.css.',
            'icon' => 'github',
            'icon_bg' => 'bg-slate-700',
            'accent' => 'group-hover:text-slate-700',
        ],
        [
            'title' => 'Animate.css — Paket npm',
            'url' => 'https://www.npmjs.com/package/animate.css',
            'domain' => 'npmjs.com/package/animate.css',
            'description' => 'Informasi paket npm animate.css beserta versi terbaru dan perintah instalasi.',
            'icon' => 'package',
            'icon_bg' => 'bg-orange-600',
            'accent' => 'group-hover:text-orange-600',
        ],
        [
            'title' => 'Animate.css — CDNjs',
            'url' => 'https://cdnjs.com/libraries/animate.css',
            'domain' => 'cdnjs.com/libraries/animate.css',
            'description' => 'Salinan CDN Animate.css untuk memuat stylesheet langsung dari internet.',
            'icon' => 'cloud',
            'icon_bg' => 'bg-sky-600',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN — Mengurangi Gerakan Animasi',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion',
            'domain' => 'developer.mozilla.org',
            'description' => 'Panduan menghormati preferensi pengguna yang memilih mengurangi gerakan animasi.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-teal-600',
            'accent' => 'group-hover:text-teal-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-animate flex-1 bg-slate-50">
            <div id="main-content-container" class="container relative mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">
                <?php $this->renderHero(); ?>

                <div class="mt-8 grid grid-cols-1 gap-8 lg:mt-10 lg:grid-cols-12">
                    <aside class="lg:col-span-3">
                        <?php $this->renderNavigation(); ?>
                    </aside>

                    <div class="min-w-0 space-y-8 lg:col-span-9">
                        <?php
                        $this->renderIntroduction();
                        HeadAssetsGuide::render([
                            'root_class' => 'ez-animate',
                            'css_file' => '/css/ui-animate-style.css',
                            'js_files' => [
                                ['src' => '/js/basic-js/animate-style.js', 'module' => true],
                            ],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-an-code-wrap',
                            'code_class' => 'ez-an-code',
                            'copy_class' => 'ez-an-copy-btn',
                            'accent' => 'rose',
                        ]);
                        $this->renderLegacyGuide();
                        $this->renderBenefits();
                        $this->renderExample();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>

                <div id="animate-copy-notification" class="ez-an-toast" role="status" aria-live="polite" translate="no">Kode disalin ke clipboard.</div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-an-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-an-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-an-glow-rose pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-an-glow-amber pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Library</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Animate.css</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-rose-400/25 bg-rose-400/10 px-4 py-1.5 text-xs font-medium text-rose-200">
                            <span class="flex h-2 w-2 rounded-full bg-rose-400"></span>
                            EazZy UI Library &bull; Animate.css
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-an-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-300 ring-1 ring-rose-400/30 sm:flex">
                                <i data-lucide="sparkles" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <a href="https://animate.style/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-rose-200">Animate</a>
                                    <span class="ez-an-gradient-text">Pustaka CSS Siap Pakai untuk Animasi Web.</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Tambahkan efek animasi siap pakai ke elemen HTML hanya dengan kelas CSS. Pelajari
                                    pemasangan, panduan penggunaan, manfaat, dan coba demonya langsung di halaman ini.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-checks" class="h-3.5 w-3.5 text-rose-300" aria-hidden="true"></i> 4 Langkah Panduan
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="play-circle" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> 4 Efek Demo
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#pengantar" class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition-colors hover:bg-rose-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Mulai Belajar
                            </a>
                            <a href="#dokumentasi" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i> Dokumentasi Resmi
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-3 gap-3 sm:max-w-md lg:w-80">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">Langkah</dt>
                            <dd class="text-2xl font-bold text-white">4</dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">Efek</dt>
                            <dd class="text-2xl font-bold text-white">4</dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                            <dt class="order-2 mt-1 text-[11px] font-medium uppercase tracking-wider text-slate-400">File CSS</dt>
                            <dd class="text-2xl font-bold text-white">1</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderNavigation(): void
    {
        ?>
        <nav class="ez-an-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi Animate CSS">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-an-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-rose-100 bg-rose-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-rose-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-rose-700/80">
                    Pilih salah satu efek, atur durasi, iterasi, dan delay, lalu salin kode animasi yang dihasilkan.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Animate?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Animate adalah pustaka CSS yang sangat populer dan mudah digunakan yang menyediakan koleksi animasi CSS siap pakai. Dengan Animate, Anda dapat menambahkan efek animasi yang menarik ke elemen HTML Anda hanya dengan menambahkan kelas CSS yang sesuai. Ini adalah solusi yang cepat dan efisien untuk membuat antarmuka pengguna Anda lebih dinamis dan interaktif tanpa perlu menulis kode JavaScript yang kompleks.
                    </p>
                    <p>
                        Pustaka ini sangat ringan dan kompatibel dengan semua browser modern, menjadikannya pilihan ideal untuk proyek web dari berbagai skala.
                    </p>
                    <p>
                        Kunjungi situs resmi Animate untuk melihat semua animasi yang tersedia dan dokumentasi lengkapnya:
                        <a href="https://animate.style/" class="font-semibold text-rose-600 hover:underline" target="_blank" rel="noopener noreferrer">animate.style</a>.
                    </p>
                    <p>
                        Halaman ini memakai file vendor Animate.css yang tersedia lokal di
                        <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">assets/vendor/animate/animate.min.css</code>
                        dan dimuat sebelum CSS halaman.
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

                <div class="ez-an-info-box">
                    <i data-lucide="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" aria-hidden="true"></i>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900">Instalasi Cepat via npm</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Animate.css dapat diinstal melalui npm atau dimuat langsung dari file vendor proyek:
                        </p>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            <pre class="ez-an-snippet"><code class="language-bash">npm install animate.css --save</code></pre>
                            <pre class="ez-an-snippet"><code class="language-html">&lt;link rel="stylesheet" href="/assets/vendor/animate/animate.min.css"&gt;</code></pre>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Setelah stylesheet dimuat, tambahkan kelas
                            <code class="rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-xs text-slate-800">animate__animated</code>
                            dan nama efek pada elemen yang ingin dianimasikan.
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
        <section id="panduan-penggunaan" class="scroll-mt-28" aria-labelledby="heading-panduan-penggunaan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-an-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Panduan Dasar</p>
                        <h2 id="heading-panduan-penggunaan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Panduan Pemasangan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Berikut adalah langkah-langkah untuk memasang dan menggunakan Animate di proyek Anda:
                        </p>
                    </div>
                    <a href="https://animate.style/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-rose-600 transition-colors hover:text-rose-700">
                        Lihat Panduan Penggunaan <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-an-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ikuti empat langkah berikut untuk memasang, memuat, dan memakai Animate.css di proyek Anda.
                    </p>
                    <ol class="list-decimal list-inside space-y-6 text-sm text-slate-600 md:text-base">
                        <?php foreach (self::GUIDE_STEPS as $step): ?>
                            <li>
                                <strong class="text-slate-900"><?= self::e($step['title']) ?></strong>
                                <p class="mt-1"><?= self::e($step['text']) ?></p>
                                <div class="ez-an-code-wrap mt-3">
                                    <button type="button" class="ez-an-copy-btn" data-copy-target="<?= self::e($step['code_id']) ?>" aria-label="Salin kode">
                                        <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                    </button>
                                    <pre class="ez-an-code"><code id="<?= self::e($step['code_id']) ?>" class="language-<?= self::e($step['lang']) ?>"><?= self::e($step['code']) ?></code></pre>
                                </div>
                                <?php if (!empty($step['note'])): ?>
                                    <p class="mt-2 text-sm text-slate-500"><?= self::e($step['note']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($step['extra_note'])): ?>
                                    <p class="mt-1.5 text-sm text-slate-500"><?= self::e($step['extra_note']) ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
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
                    <h2 id="heading-manfaat" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manfaat Animate</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Animate membantu Anda menghadirkan gerakan yang menarik pada antarmuka tanpa menulis banyak kode tambahan.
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

    private function renderExample(): void
    {
        ?>
        <section id="contoh-penerapan" class="scroll-mt-28" aria-labelledby="heading-contoh-penerapan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="ez-an-card-head">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Contoh</p>
                        <h2 id="heading-contoh-penerapan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Contoh Penerapan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Klik tombol di bawah untuk melihat elemen-elemen dianimasikan.
                        </p>
                    </div>
                    <a href="https://animate.style/" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-rose-600 transition-colors hover:text-rose-700">
                        Situs Resmi <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </header>

                <div class="ez-an-preview">
                    <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Pilih salah satu efek, atur durasi, iterasi, dan delay, lalu lihat kode animasi yang siap dipakai.
                        State demo dipertahankan saat Anda mengganti bahasa atau tema situs.
                    </p>

                    <div class="ez-an-demo-card">
                        <div class="ez-an-demo-layout">
                            <div class="ez-an-demo-stage-panel">
                                <p class="ez-an-group-title">Area Demo</p>
                                <div class="ez-an-demo-stage">
                                    <div id="animatedElement" class="ez-an-demo-element" translate="no">Animate Me!</div>
                                </div>
                                <p id="animate-status" class="ez-an-status" role="status" aria-live="polite" translate="no">Demo siap: pilih tombol animasi untuk memutar efek pada elemen.</p>
                                <div class="ez-an-button-grid">
                                    <?php foreach (self::DEMO_BUTTONS as $button): ?>
                                        <button type="button" id="<?= self::e($button['id']) ?>" class="ez-an-play-btn ez-an-play-btn--<?= self::e($button['variant']) ?>" data-animation="<?= self::e($button['animation']) ?>" aria-pressed="false">
                                            <i data-lucide="<?= self::e($button['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                                            <?= self::e($button['label']) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="ez-an-demo-control-panel">
                                <p class="ez-an-group-title">Pengaturan Animasi</p>
                                <div class="ez-an-control-grid">
                                    <div class="ez-an-field">
                                        <label for="animate-speed" class="ez-an-field-label">Durasi</label>
                                        <select id="animate-speed" class="ez-an-select">
                                            <option value="normal" selected>Normal (1 detik)</option>
                                            <option value="fast">Cepat (0,5 detik)</option>
                                            <option value="slow">Lambat (3 detik)</option>
                                        </select>
                                    </div>
                                    <div class="ez-an-field">
                                        <label for="animate-repeat" class="ez-an-field-label">Iterasi</label>
                                        <select id="animate-repeat" class="ez-an-select">
                                            <option value="1" selected>1 kali</option>
                                            <option value="2">2 kali</option>
                                            <option value="3">3 kali</option>
                                        </select>
                                    </div>
                                    <div class="ez-an-field">
                                        <label for="animate-delay" class="ez-an-field-label">Delay</label>
                                        <select id="animate-delay" class="ez-an-select">
                                            <option value="0" selected>Tanpa delay</option>
                                            <option value="1">1 detik</option>
                                            <option value="2">2 detik</option>
                                        </select>
                                    </div>
                                </div>

                                <button type="button" id="animate-reset-btn" class="ez-an-reset-btn">
                                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                    Atur Ulang Demo
                                </button>

                                <div class="ez-an-output">
                                    <p class="ez-an-group-title">Kode animasi terpilih</p>
                                    <div class="ez-an-code-wrap">
                                        <button type="button" class="ez-an-copy-btn" data-copy-target="animate-live-code" aria-label="Salin kode">
                                            <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                        </button>
                                        <pre class="ez-an-code"><code id="animate-live-code" translate="no">&lt;div class="animate__animated animate__bounce"&gt;Animate Me!&lt;/div&gt;</code></pre>
                                    </div>
                                    <p class="ez-an-meta" id="animate-modifier-summary" translate="no">Modifier: normal, 1 kali, tanpa delay.</p>
                                </div>
                            </div>
                        </div>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi Animate.css berikut untuk memahami galeri animasi, pemakaian kelas,
                        paket npm, dan aksesibilitas gerakan.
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

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new AnimateStylePage())->render();
