<?php
require_once __DIR__ . '/partials/HeadAssetsGuide.php';
final class TabsPage
{
    private const NAV_ITEMS = [
        ['href' => '#pengantar', 'icon' => 'book-open', 'label' => 'Pengantar'],
        ['href' => '#pemasangan', 'icon' => 'plug', 'label' => 'Pemasangan'],
        ['href' => '#dasar', 'icon' => 'layout-list', 'label' => 'Tabs Dasar'],
        ['href' => '#pil', 'icon' => 'pill', 'label' => 'Gaya Pil'],
        ['href' => '#vertikal', 'icon' => 'panel-left', 'label' => 'Gaya Vertikal'],
        ['href' => '#segmented', 'icon' => 'toggle-left', 'label' => 'Segmented'],
        ['href' => '#formulir', 'icon' => 'form-input', 'label' => 'Terintegrasi Form'],
        ['href' => '#banyak', 'icon' => 'move-horizontal', 'label' => 'Tabs Banyak'],
        ['href' => '#dinamis', 'icon' => 'square-plus', 'label' => 'Tabs Dinamis'],
        ['href' => '#ajax', 'icon' => 'database', 'label' => 'Tab AJAX'],
        ['href' => '#panduan', 'icon' => 'sliders-horizontal', 'label' => 'Panduan'],
        ['href' => '#dokumentasi', 'icon' => 'file-text', 'label' => 'Dokumentasi'],
    ];

    private const FEATURES = [
        [
            'icon' => 'layers',
            'title' => 'Navigasi Ringkas',
            'text' => 'Menyajikan banyak informasi dalam satu area tanpa memuat ulang halaman atau menggulir berlebihan.',
        ],
        [
            'icon' => 'accessibility',
            'title' => 'Aksesibel & Keyboard',
            'text' => 'Setiap tab memakai peran ARIA yang benar dan dapat dipindah dengan tombol panah, Home, serta End.',
        ],
        [
            'icon' => 'zap',
            'title' => 'Interaktif & Dinamis',
            'text' => 'Mulai dari indikator geser, tab yang dapat digulir, tab tambah/hapus, hingga konten AJAX saat tab dibuka.',
        ],
    ];

    private const SCROLL_TABS = [
        ['id' => 'scroll-tab-1', 'icon' => 'layout-dashboard', 'label' => 'Dasbor', 'title' => 'Dasbor', 'text' => 'Ringkasan aktivitas dan metrik utama ditampilkan pada tab pertama. Tab yang tidak muat akan digulir secara horizontal.'],
        ['id' => 'scroll-tab-2', 'icon' => 'shopping-bag', 'label' => 'Pesanan', 'badge' => '12', 'title' => 'Pesanan Terbaru', 'text' => 'Ada 12 pesanan baru yang menunggu diproses hari ini. Gunakan tombol panah di kiri dan kanan untuk menjangkau tab lain.'],
        ['id' => 'scroll-tab-3', 'icon' => 'users', 'label' => 'Pelanggan', 'title' => 'Data Pelanggan', 'text' => 'Daftar pelanggan aktif beserta riwayat transaksi dan preferensi komunikasi mereka.'],
        ['id' => 'scroll-tab-4', 'icon' => 'package', 'label' => 'Produk', 'badge' => '4', 'title' => 'Katalog Produk', 'text' => 'Empat produk baru perlu dilengkapi deskripsi dan fotonya sebelum dipublikasikan.'],
        ['id' => 'scroll-tab-5', 'icon' => 'bar-chart-3', 'label' => 'Laporan', 'title' => 'Laporan Penjualan', 'text' => 'Ringkasan penjualan mingguan dan bulanan lengkap dengan perbandingan periode sebelumnya.'],
        ['id' => 'scroll-tab-6', 'icon' => 'truck', 'label' => 'Pengiriman', 'title' => 'Status Pengiriman', 'text' => 'Lacak paket yang sedang dalam perjalanan dan lihat estimasi waktu tiba di tujuan.'],
        ['id' => 'scroll-tab-7', 'icon' => 'credit-card', 'label' => 'Pembayaran', 'badge' => '2', 'title' => 'Konfirmasi Pembayaran', 'text' => 'Dua pembayaran perlu diverifikasi. Periksa bukti transfer sebelum mengubah status pesanan.'],
        ['id' => 'scroll-tab-8', 'icon' => 'settings', 'label' => 'Pengaturan', 'title' => 'Pengaturan Toko', 'text' => 'Atur jam operasional, metode pengiriman, dan preferensi notifikasi untuk toko Anda.'],
    ];

    private const TIPS = [
        [
            'icon' => 'accessibility',
            'title' => 'Peran ARIA yang benar',
            'text' => 'Gunakan role="tablist" pada wadah tombol, role="tab" pada setiap tombol, dan role="tabpanel" pada panel. Hubungkan dengan aria-controls dan aria-labelledby.',
        ],
        [
            'icon' => 'keyboard',
            'title' => 'Navigasi keyboard',
            'text' => 'Terapkan roving tabindex: hanya tab aktif yang dapat dijangkau dengan Tab. Tombol panah memindah fokus, Home ke tab pertama, dan End ke tab terakhir.',
        ],
        [
            'icon' => 'link',
            'title' => 'Sinkronkan dengan URL',
            'text' => 'Simpan tab aktif di hash atau query string agar pengguna dapat membagikan tautan yang langsung membuka konten yang sama.',
        ],
        [
            'icon' => 'database',
            'title' => 'Muat konten berat dengan AJAX',
            'text' => 'Untuk panel yang datanya besar, muat saat tab pertama kali dibuka. Tampilkan status memuat, pesan galat, tombol coba lagi, lalu simpan hasilnya di cache.',
        ],
    ];

    private const DOC_LINKS = [
        [
            'title' => 'MDN — ARIA: role="tab"',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/tab_role',
            'domain' => 'developer.mozilla.org',
            'description' => 'Referensi peran tab beserta atribut aria-selected, aria-controls, dan aria-labelledby.',
            'icon' => 'layout-list',
            'icon_bg' => 'bg-blue-600',
            'accent' => 'group-hover:text-blue-600',
        ],
        [
            'title' => 'MDN — ARIA: role="tablist"',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/tablist_role',
            'domain' => 'developer.mozilla.org',
            'description' => 'Peran wadah untuk kumpulan tab beserta orientasi horizontal atau vertikal.',
            'icon' => 'menu',
            'icon_bg' => 'bg-indigo-600',
            'accent' => 'group-hover:text-indigo-600',
        ],
        [
            'title' => 'MDN — ARIA: role="tabpanel"',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/tabpanel_role',
            'domain' => 'developer.mozilla.org',
            'description' => 'Peran untuk panel konten yang ditampilkan ketika tab terkait dipilih.',
            'icon' => 'panel-left',
            'icon_bg' => 'bg-violet-600',
            'accent' => 'group-hover:text-violet-600',
        ],
        [
            'title' => 'WAI-ARIA APG — Tabs Pattern',
            'url' => 'https://www.w3.org/WAI/ARIA/apg/patterns/tabs/',
            'domain' => 'w3.org/WAI/ARIA/apg',
            'description' => 'Pola resmi tabs: struktur, status, dan perilaku keyboard yang direkomendasikan.',
            'icon' => 'accessibility',
            'icon_bg' => 'bg-emerald-600',
            'accent' => 'group-hover:text-emerald-600',
        ],
        [
            'title' => 'MDN — Atribut hidden',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/hidden',
            'domain' => 'developer.mozilla.org',
            'description' => 'Menyembunyikan panel tidak aktif dari tampilan sekaligus dari pohon aksesibilitas.',
            'icon' => 'eye-off',
            'icon_bg' => 'bg-slate-800',
            'accent' => 'group-hover:text-slate-800',
        ],
        [
            'title' => 'MDN — Fetch API',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API',
            'domain' => 'developer.mozilla.org',
            'description' => 'Dasar permintaan HTTP asinkron untuk memuat konten tab secara bertahap.',
            'icon' => 'database',
            'icon_bg' => 'bg-sky-500',
            'accent' => 'group-hover:text-sky-600',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-tabs flex-1 bg-slate-50">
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
                            'root_class' => 'ez-tabs',
                            'css_file' => '/css/ui-tabs.css',
                            'js_files' => [['src' => '/js/basic-js/tabs.js', 'module' => true]],
                            'vendor_scripts' => [],
                            'code_wrap_class' => 'ez-tabs-code-wrap',
                            'code_class' => 'ez-tabs-code',
                            'copy_class' => 'ez-tabs-copy-btn',
                            'accent' => 'indigo',
                        ]);
                        $this->renderBasicTabs();
                        $this->renderPillTabs();
                        $this->renderVerticalTabs();
                        $this->renderSegmentedTabs();
                        $this->renderFormTabs();
                        $this->renderScrollableTabs();
                        $this->renderDynamicTabs();
                        $this->renderAjaxTabs();
                        $this->renderGuide();
                        $this->renderOfficialDocs();
                        ?>
                    </div>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-tabs-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-tabs-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-tabs-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-tabs-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Komponen</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Tabs</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-indigo-400/25 bg-indigo-400/10 px-4 py-1.5 text-xs font-medium text-indigo-200">
                            <span class="flex h-2 w-2 rounded-full bg-indigo-400"></span>
                            EazZy UI Docs &bull; Tabs
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-tabs-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600/20 text-indigo-300 ring-1 ring-indigo-400/30 sm:flex">
                                <i data-lucide="folder-kanban" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Tabs <span class="ez-tabs-gradient-text">Interaktif</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Koleksi komponen tab lengkap&mdash;garis bawah, pil dengan indikator geser, vertikal,
                                    segmented control, terintegrasi formulir, tab yang dapat digulir, tab dinamis, hingga
                                    pemuatan konten AJAX.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-list" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> 11 Materi
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="accessibility" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Keyboard &amp; ARIA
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
        <nav class="ez-tabs-toc rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24" aria-label="Daftar isi tabs">
            <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
            <ul class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                <?php foreach (self::NAV_ITEMS as $item): ?>
                    <li class="shrink-0 lg:shrink">
                        <a href="<?= self::e($item['href']) ?>" class="ez-tabs-toc-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i data-lucide="<?= self::e($item['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                            <?= self::e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 hidden rounded-xl border border-indigo-100 bg-indigo-50/70 p-3 lg:block">
                <p class="text-xs font-semibold text-indigo-800">Tips cepat</p>
                <p class="mt-1 text-xs leading-relaxed text-indigo-700/80">
                    Fokuskan kursor ke daftar tab lalu gunakan tombol
                    <kbd class="rounded border border-indigo-200 bg-white px-1 text-[10px] font-semibold">&larr;</kbd>
                    <kbd class="rounded border border-indigo-200 bg-white px-1 text-[10px] font-semibold">&rarr;</kbd>,
                    <kbd class="rounded border border-indigo-200 bg-white px-1 text-[10px] font-semibold">Home</kbd>, dan
                    <kbd class="rounded border border-indigo-200 bg-white px-1 text-[10px] font-semibold">End</kbd>.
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
                    <h2 id="heading-pengantar" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Apa itu Tabs?</h2>
                </header>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        <strong class="font-semibold text-slate-800">Tabs (tabulasi)</strong> adalah komponen antarmuka pengguna yang
                        memungkinkan Anda mengorganisir dan menampilkan konten dalam beberapa bagian atau kategori di dalam satu area
                        terbatas. Pengguna dapat beralih di antara tab-tab ini untuk melihat konten yang berbeda tanpa harus memuat ulang
                        halaman atau berpindah ke halaman baru. Ini sangat efektif untuk menyajikan banyak informasi dalam ruang yang
                        ringkas dan mempermudah navigasi.
                    </p>
                    <p>
                        Penggunaan tabs membantu meningkatkan keterbacaan, mengurangi <em>scrolling</em> yang berlebihan, dan membuat
                        antarmuka terlihat lebih rapi dan terstruktur. Berbagai gaya tabs dapat disesuaikan untuk cocok dengan estetika
                        desain proyek Anda, mulai dari gaya standar dengan garis bawah hingga gaya pil dan vertikal.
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

    private function renderBasicTabs(): void
    {
        ?>
        <section id="dasar" class="scroll-mt-28" aria-labelledby="heading-dasar">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Dasar 01', 'heading-dasar', 'Gaya Standar (Garis Bawah)', 'Panduan ARIA', 'https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles/tab_role'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Gaya paling umum: deretan tab di atas konten dengan garis bawah sebagai penanda tab aktif. Klik salah satu tab
                        atau gunakan tombol panah kiri/kanan saat fokus berada di daftar tab.
                    </p>

                    <div class="ez-tabs-demo-card">
                        <div class="ez-tabs-underline-shell">
                            <nav class="ez-tabs-underline-nav flex space-x-8" aria-label="Contoh tab gaya standar" data-tab-group="group1">
                                <button type="button" class="tab-button active group inline-flex items-center gap-2" id="tab-profil" role="tab" aria-selected="true" aria-controls="profil" data-tab-target="#profil">
                                    <i data-lucide="user-circle" class="h-5 w-5" aria-hidden="true"></i>
                                    <span>Profil</span>
                                </button>
                                <button type="button" class="tab-button group inline-flex items-center gap-2" id="tab-pengaturan" role="tab" aria-selected="false" aria-controls="pengaturan" data-tab-target="#pengaturan">
                                    <i data-lucide="settings" class="h-5 w-5" aria-hidden="true"></i>
                                    <span>Pengaturan</span>
                                </button>
                                <button type="button" class="tab-button group inline-flex items-center gap-2" id="tab-notifikasi" role="tab" aria-selected="false" aria-controls="notifikasi" data-tab-target="#notifikasi">
                                    <i data-lucide="bell" class="h-5 w-5" aria-hidden="true"></i>
                                    <span>Notifikasi</span>
                                </button>
                            </nav>
                        </div>

                        <div class="ez-tabs-panel-wrap pt-6">
                            <div id="profil" class="tab-panel active" role="tabpanel" aria-labelledby="tab-profil">
                                <h3 class="text-lg font-semibold text-slate-900">Konten Profil</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Ini adalah konten untuk tab profil. Anda dapat menempatkan informasi pengguna, avatar, dan detail
                                    lainnya di sini.
                                </p>
                            </div>
                            <div id="pengaturan" class="tab-panel" role="tabpanel" aria-labelledby="tab-pengaturan" hidden>
                                <h3 class="text-lg font-semibold text-slate-900">Konten Pengaturan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Ini adalah konten untuk tab pengaturan. Formulir untuk mengubah preferensi, kata sandi, atau tema
                                    dapat ditempatkan di sini.
                                </p>
                            </div>
                            <div id="notifikasi" class="tab-panel" role="tabpanel" aria-labelledby="tab-notifikasi" hidden>
                                <h3 class="text-lg font-semibold text-slate-900">Konten Notifikasi</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Ini adalah konten untuk tab notifikasi. Daftar pemberitahuan terbaru atau pengaturan notifikasi
                                    bisa ditampilkan di sini.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dasar', <<<'CODE'
<nav role="tablist" aria-label="Pengaturan akun" data-tab-group="group1">
  <button type="button" class="tab-button active" role="tab"
          id="tab-profil" aria-selected="true" aria-controls="profil"
          data-tab-target="#profil">Profil</button>
  <button type="button" class="tab-button" role="tab"
          id="tab-pengaturan" aria-selected="false" aria-controls="pengaturan"
          tabindex="-1" data-tab-target="#pengaturan">Pengaturan</button>
</nav>

<div id="profil" class="tab-panel active" role="tabpanel"
     aria-labelledby="tab-profil">Konten profil...</div>
<div id="pengaturan" class="tab-panel" role="tabpanel"
     aria-labelledby="tab-pengaturan" hidden>Konten pengaturan...</div>

<script>
const nav = document.querySelector('nav[data-tab-group="group1"]');
const tabs = [...nav.querySelectorAll('[role="tab"]')];

function activate(tab) {
  tabs.forEach((item) => {
    const selected = item === tab;
    item.classList.toggle("active", selected);
    item.setAttribute("aria-selected", String(selected));
    item.tabIndex = selected ? 0 : -1;
    const panel = document.querySelector(item.dataset.tabTarget);
    if (panel) {
      panel.classList.toggle("active", selected);
      panel.hidden = !selected;
    }
  });
}

tabs.forEach((tab, index) => {
  tab.addEventListener("click", () => activate(tab));
  tab.addEventListener("keydown", (event) => {
    const keys = ["ArrowRight", "ArrowLeft", "Home", "End"];
    if (!keys.includes(event.key)) return;
    event.preventDefault();
    let next = index;
    if (event.key === "ArrowRight") next = (index + 1) % tabs.length;
    if (event.key === "ArrowLeft") next = (index - 1 + tabs.length) % tabs.length;
    if (event.key === "Home") next = 0;
    if (event.key === "End") next = tabs.length - 1;
    tabs[next].focus();
    activate(tabs[next]);
  });
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderPillTabs(): void
    {
        ?>
        <section id="pil" class="scroll-mt-28" aria-labelledby="heading-pil">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 02', 'heading-pil', 'Gaya Pil dengan Indikator Geser', 'Panduan ARIA', 'https://www.w3.org/WAI/ARIA/apg/patterns/tabs/'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Navigasi berbentuk pil dengan latar berwarna dan indikator putih yang bergeser mengikuti tab aktif. Dua tema
                        disediakan: biru dan hijau. Indikator dihitung ulang otomatis saat ukuran jendela berubah.
                    </p>

                    <div class="space-y-6">
                        <div class="ez-tabs-demo-card">
                            <h3 class="mb-4 text-base font-semibold text-slate-800">Tema Biru</h3>
                            <nav class="pill-nav-container ez-tabs-pill-nav ez-tabs-pill-blue" aria-label="Contoh tab pil tema biru" data-tab-group="group2">
                                <span class="sliding-indicator" aria-hidden="true"></span>
                                <button type="button" class="tab-button active" id="tab-biru-1" role="tab" aria-selected="true" aria-controls="biru-tab1" data-tab-target="#biru-tab1">Tab 1</button>
                                <button type="button" class="tab-button" id="tab-biru-2" role="tab" aria-selected="false" aria-controls="biru-tab2" tabindex="-1" data-tab-target="#biru-tab2">Tab 2</button>
                                <button type="button" class="tab-button" id="tab-biru-3" role="tab" aria-selected="false" aria-controls="biru-tab3" tabindex="-1" data-tab-target="#biru-tab3">Tab 3</button>
                            </nav>
                            <div class="mt-4">
                                <div id="biru-tab1" class="tab-panel active" role="tabpanel" aria-labelledby="tab-biru-1">
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 1 (Biru).</p>
                                </div>
                                <div id="biru-tab2" class="tab-panel" role="tabpanel" aria-labelledby="tab-biru-2" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 2 (Biru).</p>
                                </div>
                                <div id="biru-tab3" class="tab-panel" role="tabpanel" aria-labelledby="tab-biru-3" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 3 (Biru).</p>
                                </div>
                            </div>
                        </div>

                        <div class="ez-tabs-demo-card">
                            <h3 class="mb-4 text-base font-semibold text-slate-800">Tema Hijau</h3>
                            <nav class="pill-nav-container ez-tabs-pill-nav ez-tabs-pill-green green" aria-label="Contoh tab pil tema hijau" data-tab-group="group3">
                                <span class="sliding-indicator" aria-hidden="true"></span>
                                <button type="button" class="tab-button active" id="tab-hijau-1" role="tab" aria-selected="true" aria-controls="hijau-tab1" data-tab-target="#hijau-tab1">Tab 1</button>
                                <button type="button" class="tab-button" id="tab-hijau-2" role="tab" aria-selected="false" aria-controls="hijau-tab2" tabindex="-1" data-tab-target="#hijau-tab2">Tab 2</button>
                                <button type="button" class="tab-button" id="tab-hijau-3" role="tab" aria-selected="false" aria-controls="hijau-tab3" tabindex="-1" data-tab-target="#hijau-tab3">Tab 3</button>
                            </nav>
                            <div class="mt-4">
                                <div id="hijau-tab1" class="tab-panel active" role="tabpanel" aria-labelledby="tab-hijau-1">
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 1 (Hijau).</p>
                                </div>
                                <div id="hijau-tab2" class="tab-panel" role="tabpanel" aria-labelledby="tab-hijau-2" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 2 (Hijau).</p>
                                </div>
                                <div id="hijau-tab3" class="tab-panel" role="tabpanel" aria-labelledby="tab-hijau-3" hidden>
                                    <p class="text-sm leading-relaxed text-slate-600">Konten untuk Tab 3 (Hijau).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-pil', <<<'CODE'
<nav class="pill-nav-container ez-tabs-pill-nav" role="tablist" data-tab-group="group2">
  <span class="sliding-indicator" aria-hidden="true"></span>
  <button class="tab-button active" role="tab" data-tab-target="#biru-tab1">Tab 1</button>
  <button class="tab-button" role="tab" data-tab-target="#biru-tab2">Tab 2</button>
  <button class="tab-button" role="tab" data-tab-target="#biru-tab3">Tab 3</button>
</nav>
<div id="biru-tab1" class="tab-panel active" role="tabpanel">Konten 1...</div>
<div id="biru-tab2" class="tab-panel" role="tabpanel" hidden>Konten 2...</div>
<div id="biru-tab3" class="tab-panel" role="tabpanel" hidden>Konten 3...</div>

<script>
function moveIndicator(nav, button) {
  const indicator = nav.querySelector(".sliding-indicator");
  indicator.style.width = button.offsetWidth + "px";
  indicator.style.left = button.offsetLeft + "px";
}
window.addEventListener("resize", () => {
  document.querySelectorAll(".pill-nav-container").forEach((nav) => {
    const active = nav.querySelector(".tab-button.active");
    if (active) moveIndicator(nav, active);
  });
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderVerticalTabs(): void
    {
        ?>
        <section id="vertikal" class="scroll-mt-28" aria-labelledby="heading-vertikal">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 03', 'heading-vertikal', 'Gaya Vertikal dengan Ikon', 'Panduan ARIA', 'https://www.w3.org/WAI/ARIA/apg/patterns/tabs/'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Navigasi tab di sisi kiri dengan ikon dan konten di sisi kanan. Pada layar kecil, navigasi berubah menjadi
                        baris horizontal di atas konten. Gunakan tombol panah atas/bawah saat fokus berada di daftar tab.
                    </p>

                    <div class="ez-tabs-demo-card overflow-hidden p-0">
                        <div class="flex flex-col md:flex-row">
                            <nav class="ez-tabs-vertical-nav flex flex-row overflow-x-auto border-b border-slate-200 p-2 md:w-1/4 md:flex-col md:border-b-0 md:border-r" aria-label="Contoh tab vertikal" aria-orientation="vertical" data-tab-group="group5" data-tabs-orientation="vertical">
                                <button type="button" class="tab-button active group flex flex-none items-center gap-3 whitespace-nowrap rounded-lg md:w-full px-3 py-2.5 text-left text-sm font-medium" id="tab-vertikal-1" role="tab" aria-selected="true" aria-controls="vertikal-tab1" data-tab-target="#vertikal-tab1">
                                    <i data-lucide="user" class="h-5 w-5" aria-hidden="true"></i><span>Profil</span>
                                </button>
                                <button type="button" class="tab-button group flex flex-none items-center gap-3 whitespace-nowrap rounded-lg md:w-full px-3 py-2.5 text-left text-sm font-medium" id="tab-vertikal-2" role="tab" aria-selected="false" aria-controls="vertikal-tab2" tabindex="-1" data-tab-target="#vertikal-tab2">
                                    <i data-lucide="shield" class="h-5 w-5" aria-hidden="true"></i><span>Keamanan</span>
                                </button>
                                <button type="button" class="tab-button group flex flex-none items-center gap-3 whitespace-nowrap rounded-lg md:w-full px-3 py-2.5 text-left text-sm font-medium" id="tab-vertikal-3" role="tab" aria-selected="false" aria-controls="vertikal-tab3" tabindex="-1" data-tab-target="#vertikal-tab3">
                                    <i data-lucide="credit-card" class="h-5 w-5" aria-hidden="true"></i><span>Tagihan</span>
                                </button>
                            </nav>
                            <div class="p-6 md:w-3/4">
                                <div id="vertikal-tab1" class="tab-panel active" role="tabpanel" aria-labelledby="tab-vertikal-1">
                                    <h3 class="text-lg font-semibold text-slate-900">Detail Profil</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                        Konten untuk Tab Vertikal 1. Gaya ini cocok untuk navigasi sekunder atau halaman pengaturan yang
                                        kompleks.
                                    </p>
                                </div>
                                <div id="vertikal-tab2" class="tab-panel" role="tabpanel" aria-labelledby="tab-vertikal-2" hidden>
                                    <h3 class="text-lg font-semibold text-slate-900">Ubah Kata Sandi</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                        Konten untuk Tab Vertikal 2. Memisahkan navigasi dan konten secara horizontal dapat meningkatkan
                                        fokus pengguna.
                                    </p>
                                </div>
                                <div id="vertikal-tab3" class="tab-panel" role="tabpanel" aria-labelledby="tab-vertikal-3" hidden>
                                    <h3 class="text-lg font-semibold text-slate-900">Riwayat Pembayaran</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                        Konten untuk Tab Vertikal 3. Pastikan lebar navigasi cukup untuk keterbacaan pada semua perangkat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-vertikal', <<<'CODE'
<nav role="tablist" aria-label="Pengaturan akun" aria-orientation="vertical"
     data-tabs-orientation="vertical" data-tab-group="group5">
  <button class="tab-button active" role="tab" data-tab-target="#vertikal-tab1">
    <i data-lucide="user"></i><span>Profil</span>
  </button>
  <button class="tab-button" role="tab" data-tab-target="#vertikal-tab2" tabindex="-1">
    <i data-lucide="shield"></i><span>Keamanan</span>
  </button>
  <button class="tab-button" role="tab" data-tab-target="#vertikal-tab3" tabindex="-1">
    <i data-lucide="credit-card"></i><span>Tagihan</span>
  </button>
</nav>

<script>
// Pada orientasi vertikal, tombol ArrowUp / ArrowDown memindahkan tab aktif.
// Home menuju tab pertama dan End menuju tab terakhir.
const isVertical = nav.dataset.tabsOrientation === "vertical";
const nextKey = isVertical ? "ArrowDown" : "ArrowRight";
const prevKey = isVertical ? "ArrowUp" : "ArrowLeft";
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderSegmentedTabs(): void
    {
        ?>
        <section id="segmented" class="scroll-mt-28" aria-labelledby="heading-segmented">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 04', 'heading-segmented', 'Gaya Segmented Control', 'Panduan ARIA', 'https://www.w3.org/WAI/ARIA/apg/patterns/tabs/'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Segmented control adalah variasi tabs berbentuk pil dengan latar netral gelap. Cocok untuk pilihan cepat
                        seperti rentang waktu&mdash;harian, mingguan, atau bulanan.
                    </p>

                    <div class="ez-tabs-demo-card">
                        <h3 class="mb-4 text-center text-base font-semibold text-slate-800">Tema Netral</h3>
                        <div class="mx-auto max-w-md">
                            <nav class="pill-nav-container ez-tabs-pill-nav ez-tabs-segmented dark" aria-label="Contoh segmented control" data-tab-group="group7">
                                <span class="sliding-indicator" aria-hidden="true"></span>
                                <button type="button" class="tab-button active" id="tab-seg-1" role="tab" aria-selected="true" aria-controls="seg-tab1" data-tab-target="#seg-tab1">Harian</button>
                                <button type="button" class="tab-button" id="tab-seg-2" role="tab" aria-selected="false" aria-controls="seg-tab2" tabindex="-1" data-tab-target="#seg-tab2">Mingguan</button>
                                <button type="button" class="tab-button" id="tab-seg-3" role="tab" aria-selected="false" aria-controls="seg-tab3" tabindex="-1" data-tab-target="#seg-tab3">Bulanan</button>
                            </nav>
                        </div>
                        <div class="mt-4 text-center">
                            <div id="seg-tab1" class="tab-panel active" role="tabpanel" aria-labelledby="tab-seg-1">
                                <p class="text-sm leading-relaxed text-slate-600">Menampilkan data harian.</p>
                            </div>
                            <div id="seg-tab2" class="tab-panel" role="tabpanel" aria-labelledby="tab-seg-2" hidden>
                                <p class="text-sm leading-relaxed text-slate-600">Menampilkan data mingguan.</p>
                            </div>
                            <div id="seg-tab3" class="tab-panel" role="tabpanel" aria-labelledby="tab-seg-3" hidden>
                                <p class="text-sm leading-relaxed text-slate-600">Menampilkan data bulanan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-segmented', <<<'CODE'
<nav class="pill-nav-container ez-tabs-pill-nav dark" role="tablist"
     aria-label="Rentang waktu" data-tab-group="group7">
  <span class="sliding-indicator" aria-hidden="true"></span>
  <button class="tab-button active" role="tab" data-tab-target="#seg-tab1">Harian</button>
  <button class="tab-button" role="tab" data-tab-target="#seg-tab2" tabindex="-1">Mingguan</button>
  <button class="tab-button" role="tab" data-tab-target="#seg-tab3" tabindex="-1">Bulanan</button>
</nav>
<div id="seg-tab1" class="tab-panel active" role="tabpanel">Data harian...</div>
<div id="seg-tab2" class="tab-panel" role="tabpanel" hidden>Data mingguan...</div>
<div id="seg-tab3" class="tab-panel" role="tabpanel" hidden>Data bulanan...</div>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderFormTabs(): void
    {
        ?>
        <section id="formulir" class="scroll-mt-28" aria-labelledby="heading-formulir">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Gaya 05', 'heading-formulir', 'Tabs Terintegrasi dengan Formulir', 'Dokumentasi Form', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element/form'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tabs dipadukan dengan formulir untuk membagi isian panjang menjadi beberapa bagian tanpa meninggalkan halaman.
                        Tekan <strong>Simpan Perubahan</strong> untuk melihat umpan balik toast. Semua field asli dipertahankan.
                    </p>

                    <div class="space-y-6">
                        <form class="ez-tabs-demo-card ez-tabs-form overflow-hidden p-0" data-tabs-form novalidate>
                            <div class="ez-tabs-underline-shell px-6">
                                <nav class="ez-tabs-underline-nav flex space-x-8" aria-label="Formulir pengaturan horizontal" data-tab-group="group6">
                                    <button type="button" class="tab-button active group inline-flex items-center gap-2" id="tab-form-pribadi" role="tab" aria-selected="true" aria-controls="form-pribadi" data-tab-target="#form-pribadi">
                                        <i data-lucide="user" class="h-5 w-5" aria-hidden="true"></i><span>Informasi Pribadi</span>
                                    </button>
                                    <button type="button" class="tab-button group inline-flex items-center gap-2" id="tab-form-akun" role="tab" aria-selected="false" aria-controls="form-akun" tabindex="-1" data-tab-target="#form-akun">
                                        <i data-lucide="key-round" class="h-5 w-5" aria-hidden="true"></i><span>Info Akun</span>
                                    </button>
                                </nav>
                            </div>

                            <div class="p-6">
                                <div id="form-pribadi" class="tab-panel active" role="tabpanel" aria-labelledby="tab-form-pribadi">
                                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                        <div>
                                            <label for="nama-depan" class="block text-sm font-medium text-slate-700">Nama Depan</label>
                                            <input type="text" name="nama-depan" id="nama-depan" class="form-input mt-1" placeholder="John">
                                        </div>
                                        <div>
                                            <label for="nama-belakang" class="block text-sm font-medium text-slate-700">Nama Belakang</label>
                                            <input type="text" name="nama-belakang" id="nama-belakang" class="form-input mt-1" placeholder="Doe">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label for="bio" class="block text-sm font-medium text-slate-700">Bio Singkat</label>
                                            <textarea name="bio" id="bio" rows="3" class="form-input mt-1" placeholder="Ceritakan sedikit tentang diri Anda..."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div id="form-akun" class="tab-panel" role="tabpanel" aria-labelledby="tab-form-akun" hidden>
                                    <div class="space-y-6">
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-slate-700">Alamat Email</label>
                                            <input type="email" name="email" id="email" class="form-input mt-1" placeholder="anda@contoh.com">
                                        </div>
                                        <div>
                                            <label for="bahasa" class="block text-sm font-medium text-slate-700">Bahasa</label>
                                            <select id="bahasa" name="bahasa" class="form-input mt-1">
                                                <option>Bahasa Indonesia</option>
                                                <option selected>English</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="footer-actions ez-tabs-form-footer">
                                <button type="submit" class="ez-tabs-save-btn inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
                                    <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>

                        <form class="ez-tabs-demo-card ez-tabs-form overflow-hidden p-0" data-tabs-form novalidate>
                            <div class="flex flex-col md:flex-row">
                                <nav class="ez-tabs-vertical-nav flex flex-row overflow-x-auto border-b border-slate-200 p-2 md:w-1/4 md:flex-col md:border-b-0 md:border-r" aria-label="Formulir pengaturan vertikal" aria-orientation="vertical" data-tab-group="group8" data-tabs-orientation="vertical">
                                    <button type="button" class="tab-button active group flex flex-none items-center gap-3 whitespace-nowrap rounded-lg md:w-full px-3 py-2.5 text-left text-sm font-medium" id="tab-vert-form-pribadi" role="tab" aria-selected="true" aria-controls="vert-form-pribadi" data-tab-target="#vert-form-pribadi">
                                        <i data-lucide="user" class="h-5 w-5" aria-hidden="true"></i><span>Informasi Pribadi</span>
                                    </button>
                                    <button type="button" class="tab-button group flex flex-none items-center gap-3 whitespace-nowrap rounded-lg md:w-full px-3 py-2.5 text-left text-sm font-medium" id="tab-vert-form-akun" role="tab" aria-selected="false" aria-controls="vert-form-akun" tabindex="-1" data-tab-target="#vert-form-akun">
                                        <i data-lucide="key-round" class="h-5 w-5" aria-hidden="true"></i><span>Info Akun</span>
                                    </button>
                                </nav>
                                <div class="flex flex-1 flex-col">
                                    <div class="grow p-6">
                                        <div id="vert-form-pribadi" class="tab-panel active" role="tabpanel" aria-labelledby="tab-vert-form-pribadi">
                                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                                <div>
                                                    <label for="vert-nama-depan" class="block text-sm font-medium text-slate-700">Nama Depan</label>
                                                    <input type="text" name="vert-nama-depan" id="vert-nama-depan" class="form-input mt-1" placeholder="John">
                                                </div>
                                                <div>
                                                    <label for="vert-nama-belakang" class="block text-sm font-medium text-slate-700">Nama Belakang</label>
                                                    <input type="text" name="vert-nama-belakang" id="vert-nama-belakang" class="form-input mt-1" placeholder="Doe">
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label for="vert-bio" class="block text-sm font-medium text-slate-700">Bio Singkat</label>
                                                    <textarea name="vert-bio" id="vert-bio" rows="3" class="form-input mt-1" placeholder="Ceritakan sedikit tentang diri Anda..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="vert-form-akun" class="tab-panel" role="tabpanel" aria-labelledby="tab-vert-form-akun" hidden>
                                            <div class="space-y-6">
                                                <div>
                                                    <label for="vert-email" class="block text-sm font-medium text-slate-700">Alamat Email</label>
                                                    <input type="email" name="vert-email" id="vert-email" class="form-input mt-1" placeholder="anda@contoh.com">
                                                </div>
                                                <div>
                                                    <label for="vert-bahasa" class="block text-sm font-medium text-slate-700">Bahasa</label>
                                                    <select id="vert-bahasa" name="vert-bahasa" class="form-input mt-1">
                                                        <option>Bahasa Indonesia</option>
                                                        <option selected>English</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="footer-actions ez-tabs-form-footer">
                                        <button type="submit" class="ez-tabs-save-btn inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
                                            <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-formulir', <<<'CODE'
<form class="ez-tabs-form" data-tabs-form>
  <nav role="tablist" aria-label="Formulir pengaturan" data-tab-group="group6">
    <button type="button" class="tab-button active" role="tab"
            data-tab-target="#form-pribadi">Informasi Pribadi</button>
    <button type="button" class="tab-button" role="tab"
            data-tab-target="#form-akun" tabindex="-1">Info Akun</button>
  </nav>

  <div id="form-pribadi" class="tab-panel active" role="tabpanel">
    <label for="nama-depan">Nama Depan</label>
    <input id="nama-depan" name="nama-depan" type="text">
  </div>
  <div id="form-akun" class="tab-panel" role="tabpanel" hidden>
    <label for="email">Alamat Email</label>
    <input id="email" name="email" type="email">
  </div>

  <div class="footer-actions">
    <button type="submit">Simpan Perubahan</button>
  </div>
</form>

<script>
document.querySelectorAll("[data-tabs-form]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    // Di aplikasi nyata: kirim data dengan fetch(new FormData(form))
    console.log("Form disimpan:", Object.fromEntries(new FormData(form)));
  });
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderScrollableTabs(): void
    {
        ?>
        <section id="banyak" class="scroll-mt-28" aria-labelledby="heading-banyak">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Pola 06', 'heading-banyak', 'Tabs Banyak yang Dapat Digulir', 'Panduan ARIA', 'https://www.w3.org/WAI/ARIA/apg/patterns/tabs/'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Ketika jumlah tab melebihi lebar kontainer, tab tidak perlu turun ke baris baru&mdash;cukup gulir horizontal
                        dengan tombol panah, roda tetikus, atau geser di layar sentuh. Tab yang memiliki notifikasi menampilkan badge.
                    </p>

                    <div class="ez-tabs-demo-card">
                        <div class="ez-tabs-scroll-shell">
                            <button type="button" id="scrollTabsPrev" class="ez-tabs-scroll-btn" aria-label="Geser tab ke kiri">
                                <i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                            <nav id="scrollTabsNav" class="ez-tabs-underline-nav ez-tabs-scroll-nav" aria-label="Contoh tabs banyak" data-tab-group="group-scroll">
                                <?php foreach (self::SCROLL_TABS as $index => $tab): ?>
                                    <button type="button" class="tab-button<?= $index === 0 ? ' active' : '' ?>" id="tab-<?= self::e($tab['id']) ?>" role="tab" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="<?= self::e($tab['id']) ?>" tabindex="<?= $index === 0 ? '0' : '-1' ?>" data-tab-target="#<?= self::e($tab['id']) ?>">
                                        <i data-lucide="<?= self::e($tab['icon']) ?>" class="h-4 w-4" aria-hidden="true"></i>
                                        <span><?= self::e($tab['label']) ?></span>
                                        <?php if (isset($tab['badge'])): ?>
                                            <span class="ez-tabs-badge"><?= self::e($tab['badge']) ?></span>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </nav>
                            <button type="button" id="scrollTabsNext" class="ez-tabs-scroll-btn" aria-label="Geser tab ke kanan">
                                <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </div>

                        <div class="mt-5">
                            <?php foreach (self::SCROLL_TABS as $index => $tab): ?>
                                <div id="<?= self::e($tab['id']) ?>" class="tab-panel<?= $index === 0 ? ' active' : '' ?>" role="tabpanel" aria-labelledby="tab-<?= self::e($tab['id']) ?>"<?= $index === 0 ? '' : ' hidden' ?>>
                                    <h3 class="text-lg font-semibold text-slate-900"><?= self::e($tab['title']) ?></h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= self::e($tab['text']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-banyak', <<<'CODE'
<div class="ez-tabs-scroll-shell">
  <button type="button" id="scrollTabsPrev" aria-label="Geser tab ke kiri">‹</button>

  <nav id="scrollTabsNav" role="tablist" aria-label="Menu toko"
       data-tab-group="group-scroll">
    <button class="tab-button active" role="tab" data-tab-target="#scroll-tab-1">
      Dasbor
    </button>
    <button class="tab-button" role="tab" data-tab-target="#scroll-tab-2" tabindex="-1">
      Pesanan <span class="ez-tabs-badge">12</span>
    </button>
    <button class="tab-button" role="tab" data-tab-target="#scroll-tab-3" tabindex="-1">
      Pelanggan
    </button>
    <!-- tab lainnya -->
  </nav>

  <button type="button" id="scrollTabsNext" aria-label="Geser tab ke kanan">›</button>
</div>

<script>
const nav = document.getElementById("scrollTabsNav");
const prev = document.getElementById("scrollTabsPrev");
const next = document.getElementById("scrollTabsNext");

function syncButtons() {
  const max = nav.scrollWidth - nav.clientWidth;
  prev.disabled = nav.scrollLeft <= 1;
  next.disabled = nav.scrollLeft >= max - 1;
}

prev.addEventListener("click", () => nav.scrollBy({ left: -240, behavior: "smooth" }));
next.addEventListener("click", () => nav.scrollBy({ left: 240, behavior: "smooth" }));
nav.addEventListener("scroll", syncButtons, { passive: true });
window.addEventListener("resize", syncButtons);
syncButtons();
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderDynamicTabs(): void
    {
        ?>
        <section id="dinamis" class="scroll-mt-28" aria-labelledby="heading-dinamis">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Interaktif 07', 'heading-dinamis', 'Tabs Dinamis: Tambah & Tutup', 'Dokumentasi DOM', 'https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement'); ?>

                <div class="ez-tabs-preview">
                    <p class="mb-5 text-sm leading-relaxed text-slate-600">
                        Tambahkan tab baru dengan mengetik judul lalu menekan <strong>Tambah Tab</strong> atau Enter. Setiap tab
                        memiliki tombol tutup; tab aktif akan berpindah otomatis ke tetangganya saat ditutup. Minimal satu tab harus
                        tersisa dan maksimal delapan tab.
                    </p>

                    <div class="ez-tabs-demo-card">
                        <form id="dynamicTabForm" class="ez-tabs-dyn-form" novalidate>
                            <div class="min-w-0 flex-1">
                                <label for="dynamicTabTitle" class="block text-sm font-medium text-slate-700">Judul tab baru</label>
                                <input type="text" id="dynamicTabTitle" name="judul" maxlength="24" class="form-input mt-1" placeholder="Contoh: Laporan Bulanan" autocomplete="off">
                            </div>
                            <button type="submit" id="dynamicTabAdd" class="ez-tabs-add-btn inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-500">
                                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i> Tambah Tab
                            </button>
                        </form>

                        <div class="ez-tabs-dyn-meta">
                            <span id="dynamicTabCount" class="ez-tabs-dyn-count">2 tab</span>
                            <span class="text-xs text-slate-500">Klik tombol &times; pada tab untuk menutupnya.</span>
                        </div>

                        <div class="ez-tabs-underline-shell">
                            <nav id="dynamicTabsNav" class="ez-tabs-underline-nav ez-tabs-dyn-nav flex" aria-label="Contoh tab dinamis" data-tab-group="group-dynamic">
                                <div class="ez-tabs-dyn-item" data-dyn-item>
                                    <button type="button" class="tab-button active" id="tab-dyn-tab-1" role="tab" aria-selected="true" aria-controls="dyn-tab-1" data-tab-target="#dyn-tab-1">
                                        <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i>
                                        <span class="ez-tabs-dyn-title">Ringkasan</span>
                                    </button>
                                    <button type="button" class="ez-tabs-dyn-close" data-dyn-close aria-label="Tutup tab Ringkasan">
                                        <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div class="ez-tabs-dyn-item" data-dyn-item>
                                    <button type="button" class="tab-button" id="tab-dyn-tab-2" role="tab" aria-selected="false" aria-controls="dyn-tab-2" tabindex="-1" data-tab-target="#dyn-tab-2">
                                        <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i>
                                        <span class="ez-tabs-dyn-title">Catatan</span>
                                    </button>
                                    <button type="button" class="ez-tabs-dyn-close" data-dyn-close aria-label="Tutup tab Catatan">
                                        <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </nav>
                        </div>

                        <div id="dynamicTabsPanels" class="mt-5">
                            <div id="dyn-tab-1" class="tab-panel active" role="tabpanel" aria-labelledby="tab-dyn-tab-1">
                                <h3 class="text-lg font-semibold text-slate-900">Ringkasan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Konten untuk tab &ldquo;Ringkasan&rdquo;. Tab ini dibuat langsung dari markup PHP dan langsung
                                    terhubung dengan pengelola tab.
                                </p>
                            </div>
                            <div id="dyn-tab-2" class="tab-panel" role="tabpanel" aria-labelledby="tab-dyn-tab-2" hidden>
                                <h3 class="text-lg font-semibold text-slate-900">Catatan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Konten untuk tab &ldquo;Catatan&rdquo;. Coba tambahkan tab baru di atas lalu tutup salah satu tab.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-dinamis', <<<'CODE'
<form id="dynamicTabForm">
  <label for="dynamicTabTitle">Judul tab baru</label>
  <input id="dynamicTabTitle" maxlength="24" required>
  <button type="submit">Tambah Tab</button>
</form>

<nav id="dynamicTabsNav" role="tablist" data-tab-group="group-dynamic"></nav>
<div id="dynamicTabsPanels"></div>

<script>
let sequence = 2;

document.getElementById("dynamicTabForm").addEventListener("submit", (event) => {
  event.preventDefault();
  const input = document.getElementById("dynamicTabTitle");
  const title = input.value.trim();
  if (!title) return;

  const id = "dyn-tab-" + (++sequence);
  const nav = document.getElementById("dynamicTabsNav");
  const panels = document.getElementById("dynamicTabsPanels");

  const wrapper = document.createElement("div");
  wrapper.className = "ez-tabs-dyn-item";

  const tab = document.createElement("button");
  tab.type = "button";
  tab.className = "tab-button";
  tab.setAttribute("role", "tab");
  tab.setAttribute("aria-selected", "false");
  tab.setAttribute("aria-controls", id);
  tab.dataset.tabTarget = "#" + id;
  tab.textContent = title;

  const close = document.createElement("button");
  close.type = "button";
  close.className = "ez-tabs-dyn-close";
  close.setAttribute("aria-label", "Tutup tab " + title);
  close.textContent = "×";

  wrapper.append(tab, close);
  nav.appendChild(wrapper);

  const panel = document.createElement("div");
  panel.id = id;
  panel.className = "tab-panel";
  panel.setAttribute("role", "tabpanel");
  panel.hidden = true;
  panel.innerHTML = "<h3></h3><p></p>";
  panel.querySelector("h3").textContent = title;
  panel.querySelector("p").textContent = "Konten untuk tab " + title + ".";
  panels.appendChild(panel);

  // Daftarkan ARIA & aktifkan lewat pengelola tab
  window.tabsController.registerTab(nav, tab);
  window.tabsController.activate(nav, tab, { focus: true });
  input.value = "";
  input.focus();
});
</script>
CODE); ?>
            </article>
        </section>
        <?php
    }

    private function renderAjaxTabs(): void
    {
        ?>
        <section id="ajax" class="scroll-mt-28" aria-labelledby="heading-ajax">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?php $this->renderCardHead('Interaktif 08', 'heading-ajax', 'Tab AJAX: Muat Konten Saat Dibuka', 'Dokumentasi Fetch', 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API'); ?>

                <div class="ez-tabs-preview">
                    <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm leading-relaxed text-slate-600">
                                Panel <strong>Ikhtisar</strong> sudah ada di halaman, sedangkan panel <strong>Aktivitas</strong> dan
                                <strong>Tim</strong> baru dimuat saat tab pertama kali dibuka dari endpoint
                                <code class="break-all rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">/api/tabs-demo.php?action=activity</code>
                                dan <code class="break-all rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-indigo-700">?action=team</code>.
                                Hasilnya disimpan di cache agar perpindahan tab berikutnya instan.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-xs text-slate-500">
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Lazy load saat tab dibuka</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Loading &amp; error state</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Tombol Coba Lagi</li>
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Cache hasil</li>
                            </ul>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700">
                            <i data-lucide="database" class="h-3.5 w-3.5" aria-hidden="true"></i> JSON API
                        </span>
                    </div>

                    <div class="ez-tabs-demo-card mt-5">
                        <div class="ez-tabs-underline-shell">
                            <nav class="ez-tabs-underline-nav flex space-x-8" aria-label="Contoh tab AJAX" data-tab-group="group-ajax">
                                <button type="button" class="tab-button active group inline-flex items-center gap-2" id="tab-ajax-overview" role="tab" aria-selected="true" aria-controls="ajax-panel-overview" data-tab-target="#ajax-panel-overview">
                                    <i data-lucide="layout-dashboard" class="h-5 w-5" aria-hidden="true"></i><span>Ikhtisar</span>
                                </button>
                                <button type="button" class="tab-button group inline-flex items-center gap-2" id="tab-ajax-activity" role="tab" aria-selected="false" aria-controls="ajax-panel-activity" tabindex="-1" data-tab-target="#ajax-panel-activity" data-ajax-key="activity" data-ajax-endpoint="/api/tabs-demo.php?action=activity">
                                    <i data-lucide="activity" class="h-5 w-5" aria-hidden="true"></i><span>Aktivitas</span>
                                </button>
                                <button type="button" class="tab-button group inline-flex items-center gap-2" id="tab-ajax-team" role="tab" aria-selected="false" aria-controls="ajax-panel-team" tabindex="-1" data-tab-target="#ajax-panel-team" data-ajax-key="team" data-ajax-endpoint="/api/tabs-demo.php?action=team">
                                    <i data-lucide="users" class="h-5 w-5" aria-hidden="true"></i><span>Tim</span>
                                </button>
                            </nav>
                        </div>

                        <div class="mt-5">
                            <div id="ajax-panel-overview" class="tab-panel active" role="tabpanel" aria-labelledby="tab-ajax-overview">
                                <p class="text-sm leading-relaxed text-slate-600">
                                    Panel ini langsung tersedia tanpa permintaan jaringan. Pindah ke tab <strong>Aktivitas</strong> atau
                                    <strong>Tim</strong> untuk melihat proses pemuatan data dari server.
                                </p>
                                <dl class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <dt class="text-xs font-medium text-slate-500">Total Komponen</dt>
                                        <dd class="mt-1 text-xl font-bold text-slate-900">44+</dd>
                                    </div>
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <dt class="text-xs font-medium text-slate-500">Status Server</dt>
                                        <dd class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Normal
                                        </dd>
                                    </div>
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <dt class="text-xs font-medium text-slate-500">Versi API</dt>
                                        <dd class="mt-1 text-xl font-bold text-slate-900">v1</dd>
                                    </div>
                                </dl>
                            </div>

                            <div id="ajax-panel-activity" class="tab-panel" role="tabpanel" aria-labelledby="tab-ajax-activity" hidden>
                                <div id="ajaxActivityLoading" class="ez-tabs-ajax-state" hidden>
                                    <span class="ez-tabs-spinner" aria-hidden="true"></span>
                                    <p class="text-sm text-slate-600">Memuat aktivitas terbaru...</p>
                                </div>
                                <div id="ajaxActivityError" class="ez-tabs-ajax-state ez-tabs-ajax-state-error" role="alert" hidden>
                                    <i data-lucide="circle-alert" class="h-5 w-5 text-red-500" aria-hidden="true"></i>
                                    <div>
                                        <p id="ajaxActivityErrorText" class="text-sm font-medium text-red-700"></p>
                                        <button type="button" id="ajaxActivityRetry" data-ajax-retry="activity" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50">
                                            <i data-lucide="refresh-cw" class="h-3.5 w-3.5" aria-hidden="true"></i> Coba Lagi
                                        </button>
                                    </div>
                                </div>
                                <div id="ajaxActivityContent" hidden>
                                    <ul id="ajaxActivityList" class="ez-tabs-ajax-list"></ul>
                                </div>
                            </div>

                            <div id="ajax-panel-team" class="tab-panel" role="tabpanel" aria-labelledby="tab-ajax-team" hidden>
                                <div id="ajaxTeamLoading" class="ez-tabs-ajax-state" hidden>
                                    <span class="ez-tabs-spinner" aria-hidden="true"></span>
                                    <p class="text-sm text-slate-600">Memuat data tim...</p>
                                </div>
                                <div id="ajaxTeamError" class="ez-tabs-ajax-state ez-tabs-ajax-state-error" role="alert" hidden>
                                    <i data-lucide="circle-alert" class="h-5 w-5 text-red-500" aria-hidden="true"></i>
                                    <div>
                                        <p id="ajaxTeamErrorText" class="text-sm font-medium text-red-700"></p>
                                        <button type="button" id="ajaxTeamRetry" data-ajax-retry="team" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50">
                                            <i data-lucide="refresh-cw" class="h-3.5 w-3.5" aria-hidden="true"></i> Coba Lagi
                                        </button>
                                    </div>
                                </div>
                                <div id="ajaxTeamContent" hidden>
                                    <ul id="ajaxTeamList" class="ez-tabs-team-list"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->renderCodeBlock('code-ajax', <<<'CODE'
<nav role="tablist" data-tab-group="group-ajax">
  <button class="tab-button active" role="tab" data-tab-target="#ajax-panel-overview">
    Ikhtisar
  </button>
  <button class="tab-button" role="tab" data-tab-target="#ajax-panel-activity"
          data-ajax-key="activity"
          data-ajax-endpoint="/api/tabs-demo.php?action=activity">
    Aktivitas
  </button>
</nav>

<div id="ajax-panel-activity" class="tab-panel" role="tabpanel" hidden>
  <div id="ajaxActivityLoading">Memuat...</div>
  <div id="ajaxActivityError" hidden>
    <p id="ajaxActivityErrorText"></p>
    <button id="ajaxActivityRetry">Coba Lagi</button>
  </div>
  <ul id="ajaxActivityList" hidden></ul>
</div>

<script>
const cache = new Map();

async function loadActivity() {
  if (cache.has("activity")) return cache.get("activity");

  const loading = document.getElementById("ajaxActivityLoading");
  const error = document.getElementById("ajaxActivityError");
  const list = document.getElementById("ajaxActivityList");
  loading.hidden = false;
  error.hidden = true;
  list.hidden = true;

  try {
    const response = await fetch("/api/tabs-demo.php?action=activity", {
      headers: { Accept: "application/json" },
      cache: "no-store",
    });
    const payload = await response.json();
    if (!response.ok || !payload.success) throw new Error(payload.message);
    cache.set("activity", payload.data.items);
    renderItems(payload.data.items);
    loading.hidden = true;
    list.hidden = false;
  } catch (err) {
    document.getElementById("ajaxActivityErrorText").textContent = err.message;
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

    private function renderGuide(): void
    {
        ?>
        <section id="panduan" class="scroll-mt-28" aria-labelledby="heading-panduan">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Panduan</p>
                    <h2 id="heading-panduan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tips Tabs yang Nyaman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tabs yang baik mudah dipahami, dapat dipakai tanpa mouse, dan tetap responsif ketika jumlah tab atau
                        datanya bertambah.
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
                        Pelajari sumber resmi berikut untuk memahami peran ARIA tabs, pola keyboard, atribut hidden, dan Fetch API.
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
        <header class="ez-tabs-card-head">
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
        <div class="ez-tabs-code-wrap">
            <button type="button" class="ez-tabs-copy-btn" data-copy-target="<?= self::e($codeId) ?>" aria-label="Salin contoh kode">
                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
            </button>
            <pre class="ez-tabs-code"><code id="<?= self::e($codeId) ?>"><?= self::e($code) ?></code></pre>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new TabsPage())->render();
?>
