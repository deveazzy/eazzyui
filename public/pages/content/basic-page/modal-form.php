<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class ModalFormPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#modal-dasar', 'icon' => 'layout-template', 'label' => 'Modal Dasar'],
        ['href' => '#foto-teks', 'icon' => 'image', 'label' => 'Foto & Teks'],
        ['href' => '#slider', 'icon' => 'gallery-horizontal', 'label' => 'Modal Slide'],
        ['href' => '#ajax', 'icon' => 'database', 'label' => 'Modal AJAX'],
        ['href' => '#form-ajax', 'icon' => 'send', 'label' => 'Formulir AJAX'],
        ['href' => '#ukuran', 'icon' => 'maximize-2', 'label' => 'Ukuran & Scroll'],
        ['href' => '#panduan', 'icon' => 'sliders-horizontal', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi Resmi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'layers',
            'title' => 'Modal Berlapis & Fokus',
            'text' => 'Overlay muncul di atas halaman, mengunci scroll latar, dan mengembalikan fokus ke tombol pemicu setelah ditutup.',
        ],
        [
            'icon' => 'form-input',
            'title' => 'Form Interaktif',
            'text' => 'Kombinasi modal dan formulir memungkinkan pengguna mengisi data tanpa berpindah halaman.',
        ],
        [
            'icon' => 'zap',
            'title' => 'AJAX, Foto & Slide',
            'text' => 'Muat data dari server tanpa reload, tampilkan foto beserta teks, atau sajikan galeri berslide dengan Splide.',
        ],
    ];

    private const PHOTOS = [
        [
            'image' => '/assets/images/modal/modal-1.webp',
            'alt' => 'Ilustrasi pegunungan saat matahari terbenam',
            'eyebrow' => 'Galeri Foto',
            'title' => 'Pegunungan Senja',
            'text' => 'Perpaduan langit jingga dan siluet pegunungan memberi suasana hangat. Modal foto & teks cocok untuk menampilkan detail karya, produk, atau artikel dengan gambar di satu sisi dan penjelasan di sisi lain.',
            'meta' => '800 × 500 piksel • WebP • 9 KB',
        ],
        [
            'image' => '/assets/images/modal/modal-2.webp',
            'alt' => 'Ilustrasi perahu layar di lautan tenang',
            'eyebrow' => 'Galeri Foto',
            'title' => 'Lautan Tenang',
            'text' => 'Warna biru laut yang lembut dengan perahu layar kecil di garis cakrawala. Di desktop gambar dan teks ditampilkan berdampingan, sedangkan di mobile keduanya tersusun vertikal.',
            'meta' => '800 × 500 piksel • WebP • 17 KB',
        ],
        [
            'image' => '/assets/images/modal/modal-3.webp',
            'alt' => 'Ilustrasi hutan pinus di malam hari dengan cahaya bulan',
            'eyebrow' => 'Galeri Foto',
            'title' => 'Hutan Malam',
            'text' => 'Nuansa hijau gelap dengan bintang dan bulan purnama. Konten modal diisi secara dinamis dari atribut data pada kartu galeri, sehingga satu modal dapat dipakai untuk banyak foto.',
            'meta' => '800 × 500 piksel • WebP • 17 KB',
        ],
    ];

    private const SLIDES = [
        [
            'image' => '/assets/images/modal/modal-1.webp',
            'alt' => 'Pegunungan saat matahari terbenam',
            'eyebrow' => 'Slide 01 • Senja',
            'title' => 'Pegunungan Senja',
            'text' => 'Gunakan Splide untuk menggeser beberapa foto di dalam satu modal tanpa menutup dialog.',
        ],
        [
            'image' => '/assets/images/modal/modal-2.webp',
            'alt' => 'Perahu layar di lautan tenang',
            'eyebrow' => 'Slide 02 • Laut',
            'title' => 'Lautan Tenang',
            'text' => 'Navigasi panah, pagination, dan dukungan geser membuat galeri tetap nyaman di layar sentuh.',
        ],
        [
            'image' => '/assets/images/modal/modal-3.webp',
            'alt' => 'Hutan pinus di malam hari',
            'eyebrow' => 'Slide 03 • Malam',
            'title' => 'Hutan Malam',
            'text' => 'Splide diinisialisasi saat modal pertama kali dibuka agar slider selalu menghitung ukuran terbaru.',
        ],
    ];

    private const TIPS = [
        [
            'icon' => 'accessibility',
            'title' => 'Aksesibilitas dialog',
            'text' => 'Tambahkan role="dialog", aria-modal="true", dan aria-labelledby pada judul. Jebak fokus di dalam modal serta dukung tombol Escape.',
        ],
        [
            'icon' => 'mouse-pointer-click',
            'title' => 'Tutup dengan nyaman',
            'text' => 'Sediakan tombol tutup yang jelas, klik area gelap di luar konten, dan kembalikan fokus ke tombol pembuka.',
        ],
        [
            'icon' => 'database',
            'title' => 'AJAX yang informatif',
            'text' => 'Tampilkan status memuat, pesan sukses, dan pesan galat. Nonaktifkan tombol kirim selama proses berlangsung agar tidak terkirim ganda.',
        ],
        [
            'icon' => 'image',
            'title' => 'Media ringan',
            'text' => 'Gunakan gambar WebP berukuran sesuai tampilan, sertakan atribut alt, dan muat gambar secara lazy bila memungkinkan.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'MDN — Elemen <dialog>',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/dialog',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi elemen dialog native HTML beserta perilaku dan atributnya.',
            'icon' => 'layout-template',
            'icon_bg' => 'bg-slate-900',
            'accent' => 'group-hover:text-slate-900',
        ],
        [
            'title' => 'MDN — Formulir HTML',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/form',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dasar formulir HTML, validasi bawaan, dan atribut penting seperti required.',
            'icon' => 'form-input',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'MDN — Fetch API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Cara melakukan permintaan HTTP asinkron untuk memuat dan mengirim data.',
            'icon' => 'database',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
        [
            'title' => 'MDN — FormData',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/FormData',
            'domain' => 'developer.mozilla.org',
            'description' => 'Mengumpulkan nilai formulir untuk dikirim melalui fetch atau XMLHttpRequest.',
            'icon' => 'send',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'WAI-ARIA APG — Dialog Pattern',
            'url' => 'https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/',
            'domain' => 'w3.org/WAI/ARIA/apg',
            'description' => 'Praktik terbaik aksesibilitas modal: fokus, label, Escape, dan tombol tutup.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'Splide — Dokumentasi Resmi',
            'url' => 'https://splidejs.com/guides/',
            'domain' => 'splidejs.com/guides',
            'description' => 'Panduan slider Splide yang digunakan untuk modal galeri berslide.',
            'icon' => 'gallery-horizontal',
            'icon_bg' => 'bg-pink-600',
            'accent' => 'group-hover:text-pink-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-modal flex-1 bg-slate-50">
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
                            'root_class' => 'ez-modal',
                            'css_file' => '/css/ui-modal.css',
                            'js_files' => [['src' => '/js/basic-js/modal-form.js', 'module' => true]],
                            'vendor_scripts' => ['/assets/vendor/splide/splide.min.js'],
                            'code_wrap_class' => 'ez-modal-code-wrap',
                            'code_class' => 'ez-modal-code',
                            'copy_class' => 'ez-modal-copy-btn',
                            'accent' => 'indigo',
                        ]);
                        $this->renderBasicModals();
                        $this->renderPhotoText();
                        $this->renderSlider();
                        $this->renderAjax();
                        $this->renderAjaxForm();
                        $this->renderSizes();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>

            <?php $this->renderModals(); ?>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-modal-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-modal-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-modal-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-modal-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Modal &amp; Form</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-indigo-400/25 bg-indigo-400/10 px-4 py-1.5 text-xs font-medium text-indigo-200">
                            <span class="flex h-2 w-2 rounded-full bg-indigo-400"></span>
                            EazZy UI Docs &bull; Modal &amp; Form
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-modal-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600/20 text-indigo-300 ring-1 ring-indigo-400/30 sm:flex">
                                <i data-lucide="layout-template" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Modal &amp; <span class="ez-modal-gradient-text">Form</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Berbagai jenis popup modal dengan contoh formulir&mdash;mulai dari info, konfirmasi, dan
                                    pendaftaran hingga modal foto &amp; teks, galeri berslide, pemuatan data AJAX, dan formulir kirim AJAX.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-template" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> 9 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="zap" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> AJAX + Splide
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="copy" class="h-3.5 w-3.5 text-violet-300" aria-hidden="true"></i> Kode Siap Salin
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#pengantar" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-500">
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
        <nav class="ez-modal-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi modal dan form">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-modal-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-indigo-100 bg-indigo-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-indigo-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-indigo-700/80">
                    Tekan <kbd class="rounded border border-indigo-200 bg-white px-1 text-[10px] font-semibold">Esc</kbd>
                    untuk menutup modal. Semua dialog mendukung klik area gelap, jebakan fokus, dan pengembalian fokus.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Pengantar</p>
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Modal dan Form?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">Modal</strong> (atau pop-up) adalah jendela overlay yang muncul
                        di atas konten halaman utama untuk menarik perhatian pengguna dan memerlukan interaksi sebelum pengguna dapat
                        kembali ke halaman di baliknya. Modal sering digunakan untuk menampilkan informasi penting, meminta konfirmasi
                        tindakan, atau mengumpulkan input data melalui formulir.
                    </p>
                    <p>
                        <strong class="font-semibold text-slate-800">Formulir (Form)</strong> adalah elemen interaktif yang memungkinkan
                        pengguna untuk memasukkan data atau informasi ke dalam sistem. Formulir sangat penting untuk pendaftaran, login,
                        pengiriman umpan balik, pencarian, dan berbagai interaksi lainnya di sebuah aplikasi web. Kombinasi modal dengan
                        formulir adalah pola desain umum untuk mengumpulkan input pengguna tanpa mengarahkan mereka ke halaman terpisah.
                    </p>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::FEATURES as $feature): ?>
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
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

    private function renderBasicModals(): void
    {
        ?>
        <section id="modal-dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 01', 'heading-dasar', 'Modal Info, Konfirmasi & Formulir', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/dialog'); ?>

                <div class="ez-modal-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Berikut adalah beberapa contoh implementasi modal dengan berbagai tujuan:
                    </p>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="flex flex-col items-center rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                                <i data-lucide="info" class="h-6 w-6" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-base font-semibold text-slate-900">Modal Informasi</h3>
                            <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">Modal pop-up dasar untuk menampilkan pesan atau pengumuman penting.</p>
                            <button type="button" id="openInfoModal" data-modal-open="infoModal" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
                                Buka Modal Info
                            </button>
                        </div>

                        <div class="flex flex-col items-center rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                                <i data-lucide="check-circle-2" class="h-6 w-6" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-base font-semibold text-slate-900">Modal Konfirmasi</h3>
                            <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">Digunakan untuk meminta konfirmasi pengguna sebelum melanjutkan aksi.</p>
                            <button type="button" id="openConfirmModal" data-modal-open="confirmModal" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500">
                                Buka Modal Konfirmasi
                            </button>
                        </div>

                        <div class="flex flex-col items-center rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                                <i data-lucide="form-input" class="h-6 w-6" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-base font-semibold text-slate-900">Modal Formulir</h3>
                            <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">Contoh modal yang berisi formulir pendaftaran atau input data.</p>
                            <button type="button" id="openFormModal" data-modal-open="formModal" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-orange-500">
                                Buka Modal Formulir
                            </button>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-modal-dasar', <<<'CODE'
<button type="button" data-modal-open="infoModal">Buka Modal Info</button>

<div id="infoModal" class="modal-container hidden" role="dialog"
     aria-modal="true" aria-labelledby="infoModalTitle" aria-hidden="true">
  <div class="modal-content" tabindex="-1">
    <header class="modal-header">
      <h2 id="infoModalTitle">Informasi Penting!</h2>
      <button type="button" class="close-modal" aria-label="Tutup modal">
        <i data-lucide="x"></i>
      </button>
    </header>
    <div class="modal-body">
      <p>Ini adalah modal informasi sederhana.</p>
    </div>
    <footer class="modal-footer">
      <button type="button" class="close-modal">Tutup</button>
    </footer>
  </div>
</div>

<script>
const modal = document.getElementById("infoModal");
const open = () => {
  modal.classList.remove("hidden");
  requestAnimationFrame(() => modal.classList.add("show"));
  modal.setAttribute("aria-hidden", "false");
  document.body.style.overflow = "hidden";
  modal.querySelector(".modal-content").focus();
};
const close = () => {
  modal.classList.remove("show");
  modal.setAttribute("aria-hidden", "true");
  document.body.style.overflow = "";
  setTimeout(() => modal.classList.add("hidden"), 200);
};
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPhotoText(): void
    {
        ?>
        <section id="foto-teks" class="scroll-mt-28" aria-labelledby="heading-foto-teks">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Media 02', 'heading-foto-teks', 'Modal Foto & Teks', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/img'); ?>

                <div class="ez-modal-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Klik salah satu kartu galeri untuk membuka modal berisi foto di sisi kiri dan teks penjelasan di sisi kanan
                        (tersusun vertikal di mobile). Satu modal dipakai ulang untuk ketiga foto melalui atribut <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">data-photo-*</code>.
                    </p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <?php foreach (self::PHOTOS as $index => $photo): ?>
                            <button
                                type="button"
                                class="ez-modal-gallery-item group"
                                data-modal-open="photoTextModal"
                                data-photo-image="<?= self::e($photo['image']) ?>"
                                data-photo-alt="<?= self::e($photo['alt']) ?>"
                                data-photo-eyebrow="<?= self::e($photo['eyebrow']) ?>"
                                data-photo-title="<?= self::e($photo['title']) ?>"
                                data-photo-text="<?= self::e($photo['text']) ?>"
                                data-photo-meta="<?= self::e($photo['meta']) ?>"
                                aria-label="Buka foto dan teks: <?= self::e($photo['title']) ?>"
                            >
                                <img src="<?= self::e($photo['image']) ?>" alt="<?= self::e($photo['alt']) ?>" width="800" height="500" loading="lazy" class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <span class="block p-4 text-left">
                                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-indigo-600"><?= self::e($photo['eyebrow']) ?> <?= $index + 1 ?></span>
                                    <span class="mt-1 block text-sm font-semibold text-slate-900"><?= self::e($photo['title']) ?></span>
                                    <span class="mt-1 flex items-center gap-1 text-xs font-medium text-slate-500">
                                        Lihat detail <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-photo-text', <<<'CODE'
<button type="button"
        data-modal-open="photoTextModal"
        data-photo-image="/assets/images/modal/modal-1.webp"
        data-photo-title="Pegunungan Senja"
        data-photo-text="Deskripsi foto...">
  Buka Foto & Teks
</button>

<div id="photoTextModal" class="modal-container hidden" role="dialog" aria-modal="true">
  <div class="modal-content" tabindex="-1">
    <div class="modal-body grid gap-5 md:grid-cols-2">
      <img id="photoTextImage" src="" alt="" class="h-full w-full rounded-xl object-cover">
      <div>
        <p id="photoTextEyebrow"></p>
        <h2 id="photoTextTitle"></h2>
        <p id="photoTextCopy"></p>
        <p id="photoTextMeta"></p>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll("[data-photo-image]").forEach((button) => {
  button.addEventListener("click", () => {
    document.getElementById("photoTextImage").src = button.dataset.photoImage;
    document.getElementById("photoTextTitle").textContent = button.dataset.photoTitle;
    document.getElementById("photoTextCopy").textContent = button.dataset.photoText;
  });
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSlider(): void
    {
        ?>
        <section id="slider" class="scroll-mt-28" aria-labelledby="heading-slider">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Galeri 03', 'heading-slider', 'Modal Slide dengan Splide', 'Dokumentasi Splide', 'https://splidejs.com/guides/'); ?>

                <div class="ez-modal-preview">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="max-w-xl">
                            <p class="text-sm leading-relaxed text-slate-600">
                                Modal ini berisi slider Splide dengan tiga foto, panah navigasi, pagination, dan penghitung slide.
                                Slider baru diinisialisasi saat modal pertama kali dibuka agar lebar track terukur dengan benar.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-xs text-slate-500">
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Loop</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Panah &amp; pagination</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Penghitung slide</li>
                            </ul>
                        </div>
                        <button type="button" id="openSlideModal" data-modal-open="slideModal" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-500">
                            <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i> Buka Modal Slide
                        </button>
                    </div>
                    <div class="mt-5 grid grid-cols-3 gap-3">
                        <?php foreach (self::SLIDES as $slide): ?>
                            <figure class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                <img src="<?= self::e($slide['image']) ?>" alt="<?= self::e($slide['alt']) ?>" width="800" height="500" loading="lazy" class="h-20 w-full object-cover sm:h-28">
                                <figcaption class="px-3 py-2 text-[11px] font-medium text-slate-600"><?= self::e($slide['eyebrow']) ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-slider', <<<'CODE'
<div id="slideModal" class="modal-container hidden" role="dialog" aria-modal="true">
  <div class="modal-content" tabindex="-1">
    <div class="modal-body" style="padding: 0">
      <div id="modal-slider" class="splide">
        <div class="splide__track">
          <ul class="splide__list">
            <li class="splide__slide">
              <img src="/assets/images/modal/modal-1.webp" alt="Pegunungan Senja">
              <div class="caption">
                <p>Slide 01 • Senja</p>
                <h3>Pegunungan Senja</h3>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let modalSlider = null;
const modal = document.getElementById("slideModal");

function mountSlider() {
  if (modalSlider) return;
  modalSlider = new Splide("#modal-slider", {
    type: "loop",
    arrows: true,
    pagination: true,
    speed: 600,
  });
  modalSlider.on("active", () => {
    const index = modalSlider.Components.Controller.getIndex();
    document.getElementById("modal-slider-counter").textContent =
      `${index + 1} / 3`;
  });
  modalSlider.mount();
}

document.getElementById("openSlideModal").addEventListener("click", () => {
  mountSlider();
  requestAnimationFrame(() => modalSlider.refresh());
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAjax(): void
    {
        ?>
        <section id="ajax" class="scroll-mt-28" aria-labelledby="heading-ajax">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Interaktif 04', 'heading-ajax', 'Modal AJAX: Memuat Data dari Server', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API'); ?>

                <div class="ez-modal-preview">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="max-w-xl">
                            <p class="text-sm leading-relaxed text-slate-600">
                                Saat tombol ditekan, modal terbuka dan langsung menampilkan status memuat. Data profil diambil dari
                                endpoint <code class="break-all rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">/api/modal-form-demo.php?action=profile</code>
                                melalui <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">fetch()</code>,
                                lalu dirender ke dalam modal tanpa memuat ulang halaman.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-xs text-slate-500">
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Loading state</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Error + coba lagi</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Respons JSON</li>
                            </ul>
                        </div>
                        <button type="button" id="openAjaxModal" data-modal-open="ajaxDataModal" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-500">
                            <i data-lucide="database" class="h-4 w-4" aria-hidden="true"></i> Muat Profil via AJAX
                        </button>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ajax', <<<'CODE'
<button type="button" id="openAjaxModal" data-modal-open="ajaxDataModal">
  Muat Profil via AJAX
</button>

<div id="ajaxDataModal" class="modal-container hidden" role="dialog" aria-modal="true">
  <div class="modal-content" tabindex="-1">
    <div class="modal-body">
      <div id="ajaxDataLoading">Memuat data...</div>
      <div id="ajaxDataError" hidden>
        <p id="ajaxDataErrorMessage"></p>
        <button type="button" id="ajaxReloadButton">Coba Lagi</button>
      </div>
      <div id="ajaxDataContent" hidden>
        <h3 id="ajaxProfileName"></h3>
        <p id="ajaxProfileRole"></p>
        <p id="ajaxProfileBio"></p>
        <p id="ajaxProfileEmail"></p>
      </div>
    </div>
  </div>
</div>

<script>
async function loadProfile() {
  const loading = document.getElementById("ajaxDataLoading");
  const error = document.getElementById("ajaxDataError");
  const content = document.getElementById("ajaxDataContent");
  loading.hidden = false;
  error.hidden = true;
  content.hidden = true;

  try {
    const response = await fetch("/api/modal-form-demo.php?action=profile", {
      headers: { Accept: "application/json" },
      cache: "no-store",
    });
    const payload = await response.json();
    if (!response.ok || !payload.success) throw new Error(payload.message);

    document.getElementById("ajaxProfileName").textContent = payload.data.name;
    document.getElementById("ajaxProfileRole").textContent = payload.data.role;
    document.getElementById("ajaxProfileBio").textContent = payload.data.bio;
    document.getElementById("ajaxProfileEmail").textContent = payload.data.email;
    loading.hidden = true;
    content.hidden = false;
  } catch (err) {
    document.getElementById("ajaxDataErrorMessage").textContent = err.message;
    loading.hidden = true;
    error.hidden = false;
  }
}
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAjaxForm(): void
    {
        ?>
        <section id="form-ajax" class="scroll-mt-28" aria-labelledby="heading-form-ajax">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Interaktif 05', 'heading-form-ajax', 'Formulir Kirim via AJAX', 'Dokumentasi MDN', 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch'); ?>

                <div class="ez-modal-preview">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="max-w-xl">
                            <p class="text-sm leading-relaxed text-slate-600">
                                Formulir kontak di dalam modal dikirim dengan <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">fetch()</code>
                                berformat JSON ke endpoint yang sama (<code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">POST</code>).
                                Tombol kirim dinonaktifkan selama proses, lalu hasil sukses atau galat validasi ditampilkan di dalam modal.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-xs text-slate-500">
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Validasi klien + server</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Tombol loading</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Pesan status ARIA</li>
                            </ul>
                        </div>
                        <button type="button" id="openAjaxFormModal" data-modal-open="ajaxFormModal" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500">
                            <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i> Buka Formulir AJAX
                        </button>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ajax-form', <<<'CODE'
<form id="ajaxContactForm">
  <label for="contactName">Nama</label>
  <input id="contactName" name="name" required>

  <label for="contactEmail">Email</label>
  <input id="contactEmail" name="email" type="email" required>

  <label for="contactMessage">Pesan</label>
  <textarea id="contactMessage" name="message" required></textarea>

  <p id="ajaxFormStatus" role="status" aria-live="polite" hidden></p>
  <button type="submit" id="ajaxFormSubmit">Kirim</button>
</form>

<script>
document.getElementById("ajaxContactForm").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  if (!form.reportValidity()) return;

  const button = document.getElementById("ajaxFormSubmit");
  const status = document.getElementById("ajaxFormStatus");
  const payload = Object.fromEntries(new FormData(form).entries());

  button.disabled = true;
  status.hidden = true;

  try {
    const response = await fetch("/api/modal-form-demo.php", {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify(payload),
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.message);

    status.textContent = result.message;
    status.className = "is-success";
    form.reset();
  } catch (error) {
    status.textContent = error.message;
    status.className = "is-error";
  } finally {
    status.hidden = false;
    button.disabled = false;
  }
});
</script>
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
                <?php $this->renderCardHead('Variasi 06', 'heading-ukuran', 'Ukuran Modal, Scroll & Layar Penuh', 'Dokumentasi APG', 'https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/'); ?>

                <div class="ez-modal-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Sesuaikan lebar dan tinggi modal dengan kebutuhan konten. Gunakan modal kecil untuk konfirmasi singkat,
                        modal besar untuk detail, area scroll untuk konten panjang, dan layar penuh untuk fokus penuh.
                    </p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white">
                                <i data-lucide="minimize-2" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900">Modal Kecil</h3>
                            <p class="mt-1.5 flex-1 text-sm text-slate-600">Lebar maksimal 24rem untuk pesan singkat.</p>
                            <button type="button" data-modal-open="sizeSmModal" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:text-indigo-700">Buka Kecil</button>
                        </div>

                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-white">
                                <i data-lucide="maximize-2" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900">Modal Besar</h3>
                            <p class="mt-1.5 flex-1 text-sm text-slate-600">Lebar maksimal 44rem untuk detail lebih banyak.</p>
                            <button type="button" data-modal-open="sizeLgModal" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:text-indigo-700">Buka Besar</button>
                        </div>

                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-white">
                                <i data-lucide="scroll-text" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900">Modal Scroll</h3>
                            <p class="mt-1.5 flex-1 text-sm text-slate-600">Body modal dapat digulir untuk konten panjang.</p>
                            <button type="button" data-modal-open="sizeScrollModal" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:text-indigo-700">Buka Scroll</button>
                        </div>

                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                <i data-lucide="maximize" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-slate-900">Layar Penuh</h3>
                            <p class="mt-1.5 flex-1 text-sm text-slate-600">Memenuhi viewport untuk alur kerja yang fokus.</p>
                            <button type="button" data-modal-open="sizeFullModal" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:text-indigo-700">Buka Penuh</button>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ukuran', <<<'CODE'
<style>
  .modal-content { max-width: 32rem; }
  .modal-content.size-sm { max-width: 24rem; }
  .modal-content.size-lg { max-width: 44rem; }
  .modal-content.size-full {
    width: 100%;
    max-width: none;
    height: calc(100dvh - 2rem);
    max-height: none;
  }
  .modal-body.scrollable { max-height: 320px; overflow-y: auto; }
</style>

<div class="modal-content size-lg">...</div>

<div class="modal-content size-full">
  <div class="modal-header">...</div>
  <div class="modal-body" style="flex: 1">...</div>
</div>
CODE); ?>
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Modal &amp; Formulir yang Nyaman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Modal yang baik terasa alami, mudah ditutup, dan memberi umpan balik jelas&mdash;termasuk saat memuat data
                        atau mengirim formulir.
                    </p>
                </header>

                <ul class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php foreach (self::TIPS as $tip): ?>
                        <li class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Referensi</p>
                    <h2 id="heading-dokumentasi" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pelajari sumber resmi berikut untuk memahami elemen dialog, formulir HTML, Fetch API, dan pola aksesibilitas modal.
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

    private function renderModals(): void
    {
        ?>
        <div id="infoModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="infoModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <i data-lucide="info" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="infoModalTitle" class="text-lg font-bold text-slate-900">Informasi Penting!</h2>
                            <p class="text-xs text-slate-500">Modal informasi sederhana</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <p class="text-sm leading-relaxed text-slate-700">Ini adalah modal informasi sederhana. Anda bisa menempatkan pesan atau pengumuman penting di sini.</p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pastikan informasi yang disampaikan jelas dan ringkas.</p>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition-colors hover:bg-blue-500">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="confirmModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-sm" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                            <i data-lucide="check-circle-2" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="confirmModalTitle" class="text-lg font-bold text-slate-900">Konfirmasi Tindakan</h2>
                            <p class="text-xs text-slate-500">Pastikan sebelum melanjutkan</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <p class="text-sm leading-relaxed text-slate-700">Apakah Anda yakin ingin melanjutkan tindakan ini? Data mungkin tidak dapat dikembalikan.</p>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="btn btn-gray close-modal inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">Batal</button>
                    <button type="button" id="confirmActionButton" class="btn btn-red inline-flex items-center justify-center rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-rose-600/20 transition-colors hover:bg-rose-500">Konfirmasi</button>
                </footer>
            </div>
        </div>

        <div id="formModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="formModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <i data-lucide="form-input" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="formModalTitle" class="text-lg font-bold text-slate-900">Formulir Pendaftaran</h2>
                            <p class="text-xs text-slate-500">Contoh validasi formulir di dalam modal</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <form id="registrationForm" class="space-y-4">
                        <div>
                            <label for="fullName" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                            <input type="text" id="fullName" name="fullName" class="form-input" placeholder="Masukkan nama lengkap Anda" autocomplete="name" required>
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="contoh@domain.com" autocomplete="email" required>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi</label>
                                <input type="password" id="password" name="password" class="form-input" placeholder="Min. 8 karakter" autocomplete="new-password" minlength="8" required>
                            </div>
                            <div>
                                <label for="confirmPassword" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" placeholder="Ulangi kata sandi" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <input type="checkbox" id="agreeTerms" name="agreeTerms" class="form-checkbox mt-0.5" required>
                            <label for="agreeTerms" class="text-sm leading-relaxed text-slate-600">Saya menyetujui <a href="#" class="font-medium text-indigo-600 hover:underline">Syarat &amp; Ketentuan</a></label>
                        </div>
                    </form>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">Batal</button>
                    <button type="submit" form="registrationForm" class="btn btn-blue inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition-colors hover:bg-blue-500">
                        <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i> Daftar
                    </button>
                </footer>
            </div>
        </div>

        <div id="photoTextModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="photoTextModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-lg" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                            <i data-lucide="image" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="photoTextModalTitle" class="text-lg font-bold text-slate-900">Modal Foto &amp; Teks</h2>
                            <p class="text-xs text-slate-500">Gambar dan penjelasan berdampingan</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:items-center">
                        <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                            <img id="photoTextImage" src="/assets/images/modal/modal-1.webp" alt="" width="800" height="500" class="h-56 w-full object-cover md:h-72">
                        </figure>
                        <div>
                            <p id="photoTextEyebrow" class="text-xs font-semibold uppercase tracking-wider text-indigo-600"></p>
                            <h3 id="photoTextTitle" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"></h3>
                            <p id="photoTextCopy" class="mt-3 text-sm leading-relaxed text-slate-600"></p>
                            <p id="photoTextMeta" class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-500"></p>
                        </div>
                    </div>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition-colors hover:bg-indigo-500">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="slideModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="slideModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-slide-content" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-pink-100 text-pink-600">
                            <i data-lucide="gallery-horizontal" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="slideModalTitle" class="text-lg font-bold text-slate-900">Galeri Slide</h2>
                            <p class="text-xs text-slate-500">Slider Splide di dalam modal</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-slide-body">
                    <div id="modal-slider" class="splide" aria-label="Galeri foto modal">
                        <div class="splide__track">
                            <ul class="splide__list">
                                <?php foreach (self::SLIDES as $slide): ?>
                                    <li class="splide__slide">
                                        <div class="ez-modal-slide-media">
                                            <img src="<?= self::e($slide['image']) ?>" alt="<?= self::e($slide['alt']) ?>" width="800" height="500" class="ez-modal-slide-img">
                                            <div class="ez-modal-slide-caption">
                                                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200"><?= self::e($slide['eyebrow']) ?></p>
                                                <h3 class="mt-1 text-xl font-bold text-white sm:text-2xl"><?= self::e($slide['title']) ?></h3>
                                                <p class="mt-1 max-w-xl text-xs leading-relaxed text-slate-200 sm:text-sm"><?= self::e($slide['text']) ?></p>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <footer class="modal-footer ez-modal-footer ez-modal-slide-footer">
                    <p class="mr-auto text-xs font-medium text-slate-500">Slide <span id="modal-slider-counter" class="font-semibold text-slate-800">1 / <?= count(self::SLIDES) ?></span></p>
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="ajaxDataModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="ajaxDataModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-lg" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                            <i data-lucide="database" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="ajaxDataModalTitle" class="text-lg font-bold text-slate-900">Profil Pengguna (AJAX)</h2>
                            <p class="text-xs text-slate-500">Data diambil dari endpoint lokal</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <div id="ajaxDataLoading" class="flex flex-col items-center justify-center gap-3 py-10 text-center">
                        <span class="ez-modal-spinner" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-slate-600">Memuat data dari server...</p>
                    </div>

                    <div id="ajaxDataError" hidden class="rounded-xl border border-rose-200 bg-rose-50 p-5 text-center">
                        <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                            <i data-lucide="alert-triangle" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <p class="mt-3 text-sm font-semibold text-rose-800">Gagal memuat data</p>
                        <p id="ajaxDataErrorMessage" class="mt-1 text-xs text-rose-700"></p>
                    </div>

                    <div id="ajaxDataContent" hidden>
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span id="ajaxProfileAvatar" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-sky-500 text-lg font-bold text-white shadow-lg shadow-indigo-600/20">AS</span>
                            <div class="min-w-0">
                                <h3 id="ajaxProfileName" class="text-xl font-bold tracking-tight text-slate-900"></h3>
                                <p id="ajaxProfileRole" class="text-sm font-medium text-indigo-600"></p>
                            </div>
                            <span class="sm:ml-auto inline-flex items-center gap-1.5 self-start rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                <i data-lucide="shield-check" class="h-3.5 w-3.5" aria-hidden="true"></i> Terverifikasi
                            </span>
                        </div>

                        <p id="ajaxProfileBio" class="mt-4 text-sm leading-relaxed text-slate-600"></p>

                        <dl class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Email</dt>
                                <dd id="ajaxProfileEmail" class="mt-1 break-all text-sm font-medium text-slate-800"></dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lokasi</dt>
                                <dd id="ajaxProfileLocation" class="mt-1 text-sm font-medium text-slate-800"></dd>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Diperbarui</dt>
                                <dd id="ajaxProfileUpdated" class="mt-1 text-sm font-medium text-slate-800"></dd>
                            </div>
                        </dl>

                        <ul id="ajaxProfileStats" class="mt-5 grid grid-cols-3 gap-3"></ul>

                        <div class="mt-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Keahlian</p>
                            <ul id="ajaxProfileSkills" class="mt-2 flex flex-wrap gap-2"></ul>
                        </div>
                    </div>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" id="ajaxReloadButton" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:border-sky-300 hover:text-sky-700 disabled:cursor-not-allowed disabled:opacity-60">
                        <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i> Muat Ulang
                    </button>
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-slate-800">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="ajaxFormModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="ajaxFormModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-md" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                            <i data-lucide="send" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="ajaxFormModalTitle" class="text-lg font-bold text-slate-900">Kirim Pesan (AJAX)</h2>
                            <p class="text-xs text-slate-500">Dikirim sebagai JSON tanpa reload halaman</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <form id="ajaxContactForm" class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contactName" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                                <input type="text" id="contactName" name="name" class="form-input" placeholder="Nama Anda" autocomplete="name" minlength="2" maxlength="80" required>
                            </div>
                            <div>
                                <label for="contactEmail" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                                <input type="email" id="contactEmail" name="email" class="form-input" placeholder="contoh@domain.com" autocomplete="email" required>
                            </div>
                        </div>
                        <div>
                            <label for="contactTopic" class="mb-1 block text-sm font-medium text-slate-700">Topik</label>
                            <select id="contactTopic" name="topic" class="form-input">
                                <option value="umum">Pertanyaan Umum</option>
                                <option value="bug">Laporan Bug</option>
                                <option value="fitur">Saran Fitur</option>
                                <option value="kerja-sama">Kerja Sama</option>
                            </select>
                        </div>
                        <div>
                            <label for="contactMessage" class="mb-1 block text-sm font-medium text-slate-700">Pesan</label>
                            <textarea id="contactMessage" name="message" rows="4" class="form-input resize-y" placeholder="Tulis pesan Anda (minimal 10 karakter)" minlength="10" maxlength="1000" required></textarea>
                        </div>
                        <p id="ajaxFormStatus" class="ez-modal-status" role="status" aria-live="polite" hidden></p>
                    </form>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">Batal</button>
                    <button type="submit" id="ajaxFormSubmit" form="ajaxContactForm" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-600/20 transition-colors hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-60">
                        <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                        <span id="ajaxFormSubmitLabel">Kirim Pesan</span>
                    </button>
                </footer>
            </div>
        </div>

        <div id="sizeSmModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="sizeSmModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-sm" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                            <i data-lucide="minimize-2" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="sizeSmModalTitle" class="text-lg font-bold text-slate-900">Modal Kecil</h2>
                            <p class="text-xs text-slate-500">Maksimal 24rem</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <p class="text-sm leading-relaxed text-slate-600">Cocok untuk pesan singkat, konfirmasi cepat, atau notifikasi kecil yang tidak membutuhkan banyak konten.</p>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-500">Mengerti</button>
                </footer>
            </div>
        </div>

        <div id="sizeLgModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="sizeLgModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-lg" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                            <i data-lucide="maximize-2" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="sizeLgModalTitle" class="text-lg font-bold text-slate-900">Modal Besar</h2>
                            <p class="text-xs text-slate-500">Maksimal 44rem</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body">
                    <p class="text-sm leading-relaxed text-slate-600">Modal besar memberi ruang lebih untuk tabel ringkas, detail produk, atau formulir dua kolom di desktop. Di layar kecil lebar modal otomatis menyesuaikan hingga penuh.</p>
                    <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <li class="flex items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" aria-hidden="true"></i> Ruang konten lebih lega
                        </li>
                        <li class="flex items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" aria-hidden="true"></i> Tetap terpusat di viewport
                        </li>
                        <li class="flex items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" aria-hidden="true"></i> Mendukung grid dua kolom
                        </li>
                        <li class="flex items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" aria-hidden="true"></i> Scroll internal bila panjang
                        </li>
                    </ul>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-slate-800">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="sizeScrollModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="sizeScrollModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-md" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                            <i data-lucide="scroll-text" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="sizeScrollModalTitle" class="text-lg font-bold text-slate-900">Modal Scroll</h2>
                            <p class="text-xs text-slate-500">Body dapat digulir</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body ez-modal-scroll">
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <div class="mb-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Bagian <?= $i ?></h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Konten panjang tetap berada di dalam body modal yang dapat digulir, sementara header dan footer
                                tetap terlihat sehingga tombol tutup selalu dapat dijangkau.
                            </p>
                        </div>
                    <?php endfor; ?>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-slate-800">Tutup</button>
                </footer>
            </div>
        </div>

        <div id="sizeFullModal" class="modal-container hidden" role="dialog" aria-modal="true" aria-labelledby="sizeFullModalTitle" aria-hidden="true">
            <div class="modal-content ez-modal-content ez-modal-size-full" tabindex="-1">
                <header class="modal-header ez-modal-header">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                            <i data-lucide="maximize" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="sizeFullModalTitle" class="text-lg font-bold text-slate-900">Modal Layar Penuh</h2>
                            <p class="text-xs text-slate-500">Fokus penuh pada konten</p>
                        </div>
                    </div>
                    <button type="button" class="close-modal ez-modal-close" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </header>
                <div class="modal-body ez-modal-body flex flex-col justify-center">
                    <div class="mx-auto max-w-2xl text-center">
                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-xl shadow-indigo-600/25">
                            <i data-lucide="layout-template" class="h-8 w-8" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight text-slate-900">Ruang penuh untuk alur kerja panjang</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                            Modal layar penuh cocok untuk editor, wizard bertahap, atau galeri yang membutuhkan hampir seluruh
                            area viewport. Header dan footer tetap tersedia agar pengguna tidak terjebak.
                        </p>
                    </div>
                </div>
                <footer class="modal-footer ez-modal-footer">
                    <button type="button" class="close-modal inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-500">Selesai</button>
                </footer>
            </div>
        </div>
        <?php
    }

    private function renderCardHead(string $eyebrow, string $headingId, string $title, string $docLabel, string $docUrl): void
    {
        ?>
        <header class="ez-modal-card-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600"><?= self::e($eyebrow) ?></p>
                <h2 id="<?= self::e($headingId) ?>" class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= self::e($title) ?></h2>
            </div>
            <a href="<?= self::e($docUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition-colors hover:border-indigo-300 hover:bg-indigo-100 hover:text-indigo-800">
                <?= self::e($docLabel) ?> <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </header>
        <?php
    }

    private function renderCodeBlock(string $codeId, string $code): void
    {
        ?>
        <div class="ez-modal-code-wrap">
            <button type="button" class="ez-modal-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-modal-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new ModalFormPage())->render();
?>
<script src="/assets/vendor/splide/splide.min.js" defer></script>
