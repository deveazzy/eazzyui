<?php require_once __DIR__ . '/partials/HeadAssetsGuide.php'; ?>
<main class="ez-atoms flex-1 bg-slate-50">
    <div class="container mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 md:pt-10 lg:px-8">

        <!-- ============ HERO / HEADER DOKUMENTASI ============ -->
        <section class="ez-atoms-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-atoms-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-atoms-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-atoms-glow-violet pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 md:py-14 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i aria-hidden="true" data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    <span>Komponen</span>
                    <i aria-hidden="true" data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    <span class="text-slate-200">Elemen Dasar</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Docs &bull; Atoms
                        </span>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-atoms-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-600/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i aria-hidden="true" data-lucide="square" class="h-7 w-7"></i>
                            </span>
                            <div>
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    Template Elemen Dasar <span class="ez-atoms-gradient-text">(Atoms)</span>
                                </h1>
                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Panduan visual dan referensi lengkap komponen dasar EazZy UI&mdash;disertai
                                    pratinjau interaktif, contoh kode siap salin, serta tautan dokumentasi resmi
                                    agar mudah digunakan di proyek Anda.
                                </p>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5"><i aria-hidden="true" data-lucide="component" class="h-3.5 w-3.5 text-blue-300"></i> 11 Kategori Komponen</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5"><i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5 text-emerald-300"></i> Kode Siap Salin</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5"><i aria-hidden="true" data-lucide="book-open" class="h-3.5 w-3.5 text-violet-300"></i> Dokumentasi Resmi</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:flex-col">
                        <a href="#buttons" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-500">
                            Mulai Belajar <i aria-hidden="true" data-lucide="arrow-down" class="h-4 w-4"></i>
                        </a>
                        <a href="#dokumentasi" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/70 px-5 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white">
                            Dokumentasi Resmi <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ LAYOUT DOKUMENTASI ============ -->
        <div class="mt-8 grid grid-cols-1 gap-8 lg:mt-10 lg:grid-cols-12">

            <!-- SIDEBAR DAFTAR ISI -->
            <aside class="lg:col-span-3">
                <div class="ez-doc-nav rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24">
                    <p class="mb-2 hidden px-2 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Daftar Isi</p>
                    <nav aria-label="Daftar isi Elemen Dasar" class="flex gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:pb-0">
                        <a href="#mulai-cepat" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="rocket" class="h-4 w-4"></i> Panduan Cepat
                        </a>
                        <a href="#pemasangan" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="plug" class="h-4 w-4"></i> Pemasangan
                        </a>
                        <a href="#buttons" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="mouse-pointer-click" class="h-4 w-4"></i> Buttons
                        </a>
                        <a href="#inputs" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="text-cursor-input" class="h-4 w-4"></i> Input Fields
                        </a>
                        <a href="#validate" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="shield-check" class="h-4 w-4"></i> Validasi
                        </a>
                        <a href="#typography" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="type" class="h-4 w-4"></i> Tipografi
                        </a>
                        <a href="#badges" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="badge" class="h-4 w-4"></i> Badges &amp; Tags
                        </a>
                        <a href="#avatars" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="user-round" class="h-4 w-4"></i> Avatars
                        </a>
                        <a href="#alerts" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="bell-ring" class="h-4 w-4"></i> Alerts
                        </a>
                        <a href="#toggles" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="toggle-right" class="h-4 w-4"></i> Toggles
                        </a>
                        <a href="#progress" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="gauge" class="h-4 w-4"></i> Progress Bars
                        </a>
                        <a href="#colors" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="palette" class="h-4 w-4"></i> Warna &amp; Tema
                        </a>
                        <a href="#icons" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="sparkles" class="h-4 w-4"></i> Ikon Lucide
                        </a>
                        <a href="#dokumentasi" class="ez-doc-link inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                            <i aria-hidden="true" data-lucide="book-open" class="h-4 w-4"></i> Dokumentasi Resmi
                        </a>
                    </nav>

                    <div class="mt-4 hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 lg:block">
                        <p class="text-xs font-semibold text-blue-800">Tips cepat</p>
                        <p class="mt-1 text-xs leading-relaxed text-blue-700/80">
                            Setiap komponen punya tombol <span class="font-semibold">Salin</span> pada blok kode,
                            jadi Anda bisa langsung menempelkannya ke proyek.
                        </p>
                    </div>
                </div>
            </aside>

            <!-- KONTEN DOKUMENTASI -->
            <div class="space-y-8 lg:col-span-9">

                <!-- ============ PANDUAN CEPAT ============ -->
                <section id="mulai-cepat" class="ez-atoms-section scroll-mt-28">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan Cepat</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Cara menggunakan komponen Atoms</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Semua contoh di halaman ini adalah komponen nyata yang berfungsi&mdash;bukan gambar.
                                    Salin markup, tempelkan di halaman PHP Anda, lalu sesuaikan dengan kebutuhan.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/styling-with-utility-classes" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                                Panduan Tailwind <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4"></i>
                            </a>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                    <i aria-hidden="true" data-lucide="copy" class="h-5 w-5"></i>
                                </span>
                                <h3 class="mt-3 text-sm font-semibold text-slate-900">1. Salin markup</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                    Gunakan tombol <span class="font-medium text-slate-800">Salin</span> di setiap blok kode untuk menyalin HTML komponen.
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                                    <i aria-hidden="true" data-lucide="sparkles" class="h-5 w-5"></i>
                                </span>
                                <h3 class="mt-3 text-sm font-semibold text-slate-900">2. Ikon dengan Lucide</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                    Tulis <code class="rounded bg-slate-200 px-1.5 py-0.5 text-xs text-slate-800">&lt;i data-lucide="nama-ikon"&gt;&lt;/i&gt;</code>, lalu panggil <code class="rounded bg-slate-200 px-1.5 py-0.5 text-xs text-slate-800">lucide.createIcons()</code>.
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
                                    <i aria-hidden="true" data-lucide="puzzle" class="h-5 w-5"></i>
                                </span>
                                <h3 class="mt-3 text-sm font-semibold text-slate-900">3. Sesuaikan gaya</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                    Semua komponen memakai kelas Tailwind CSS, jadi warna, ukuran, dan radius mudah diubah.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-2"><i aria-hidden="true" data-lucide="check-circle" class="h-4 w-4 text-emerald-500"></i> Tailwind CSS v4</span>
                            <span class="inline-flex items-center gap-2"><i aria-hidden="true" data-lucide="check-circle" class="h-4 w-4 text-emerald-500"></i> Lucide Icons</span>
                            <span class="inline-flex items-center gap-2"><i aria-hidden="true" data-lucide="check-circle" class="h-4 w-4 text-emerald-500"></i> Flatpickr</span>
                            <span class="inline-flex items-center gap-2"><i aria-hidden="true" data-lucide="check-circle" class="h-4 w-4 text-emerald-500"></i> PNotify</span>
                        </div>
                    </div>
                </section>

                <?php HeadAssetsGuide::render([
                    'root_class' => 'ez-atoms',
                    'css_file' => '/css/ui-atoms.css',
                    'js_files' => [
                        ['src' => '/js/basic-js/atoms-docs.js', 'module' => false],
                        ['src' => '/js/basic-js/atoms.js', 'module' => true],
                    ],
                    'vendor_scripts' => ['/assets/vendor/flatpickr/flatpickr.min.js'],
                    'code_wrap_class' => 'ez-atoms-code-wrap',
                    'code_class' => 'ez-code',
                    'copy_class' => 'ez-copy-btn',
                    'accent' => 'blue',
                ]); ?>

                <!-- ============ 1. BUTTONS ============ -->
                <section id="buttons" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 01</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Buttons <span class="text-base font-medium text-slate-400">(Tombol)</span></h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Tombol aksi dengan berbagai hierarki: utama, sekunder, destruktif, serta tombol teks dan ikon.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/hover-focus-and-other-states" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-6">
                            <!-- Primary Buttons -->
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Primary</h3>
                                <div class="flex flex-wrap items-center gap-4">
                                    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors duration-300 hover:bg-blue-700">Simpan</button>
                                    <button class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors duration-300 hover:bg-blue-700">
                                        <i aria-hidden="true" data-lucide="plus-circle" class="h-5 w-5"></i>
                                        <span>Tambah</span>
                                    </button>
                                    <button class="cursor-not-allowed rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white opacity-50 shadow-sm" disabled>Disabled</button>
                                </div>
                            </div>
                            <!-- Secondary Buttons -->
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Secondary</h3>
                                <div class="flex flex-wrap items-center gap-4">
                                    <button class="rounded-lg border border-gray-300 bg-white px-4 py-2 font-semibold text-gray-700 shadow-sm transition-colors duration-300 hover:bg-gray-100">Batal</button>
                                    <button class="rounded-lg border border-blue-200 bg-white px-4 py-2 font-semibold text-blue-600 shadow-sm transition-colors duration-300 hover:bg-blue-50">Lihat Detail</button>
                                    <button class="cursor-not-allowed rounded-lg border border-gray-300 bg-white px-4 py-2 font-semibold text-gray-700 opacity-50 shadow-sm" disabled>Disabled</button>
                                </div>
                            </div>
                            <!-- Destructive Buttons -->
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Destructive</h3>
                                <div class="flex flex-wrap items-center gap-4">
                                    <button class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors duration-300 hover:bg-red-700">Hapus</button>
                                    <button class="flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors duration-300 hover:bg-red-700">
                                        <i aria-hidden="true" data-lucide="trash-2" class="h-5 w-5"></i>
                                        <span>Hapus</span>
                                    </button>
                                    <button class="cursor-not-allowed rounded-lg bg-red-600 px-4 py-2 font-semibold text-white opacity-50 shadow-sm" disabled>Disabled</button>
                                </div>
                            </div>
                            <!-- Text/Link & Icon Buttons -->
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Text, Link, &amp; Icon</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <button class="font-semibold text-blue-600 hover:underline">Lupa Password?</button>
                                    <button class="rounded-full p-2 transition-colors duration-300 hover:bg-gray-200">
                                        <i aria-hidden="true" data-lucide="edit" class="h-5 w-5 text-gray-600"></i>
                                    </button>
                                    <button class="rounded-full p-2 transition-colors duration-300 hover:bg-red-100">
                                        <i aria-hidden="true" data-lucide="trash-2" class="h-5 w-5 text-red-600"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-buttons">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-buttons">&lt;!-- Primary --&gt;
&lt;button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700"&gt;
  Simpan
&lt;/button&gt;

&lt;button class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700"&gt;
  &lt;i data-lucide="plus-circle" class="h-5 w-5"&gt;&lt;/i&gt;
  &lt;span&gt;Tambah&lt;/span&gt;
&lt;/button&gt;

&lt;!-- Secondary --&gt;
&lt;button class="rounded-lg border border-gray-300 bg-white px-4 py-2 font-semibold text-gray-700 shadow-sm transition-colors hover:bg-gray-100"&gt;
  Batal
&lt;/button&gt;

&lt;!-- Destructive --&gt;
&lt;button class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors hover:bg-red-700"&gt;
  Hapus
&lt;/button&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 2. INPUT FIELDS ============ -->
                <section id="inputs" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 02</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Input Fields <span class="text-base font-medium text-slate-400">(Formulir)</span></h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Berbagai jenis input: teks, password dengan tombol tampilkan, validasi error, format Rupiah,
                                    number spinner, dropdown aksi, date picker Flatpickr, dan textarea.
                                </p>
                            </div>
                            <a href="https://flatpickr.js.org/" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi Flatpickr <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview grid grid-cols-1 gap-8 md:grid-cols-2">
                            <!-- Text Input -->
                            <div class="space-y-2">
                                <label for="text-input" class="text-sm font-medium text-gray-700">Nama Produk</label>
                                <input type="text" id="text-input" name="product_name" placeholder="Contoh: Kopi Susu Gula Aren" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Password Input with Toggle -->
                            <div class="space-y-2">
                                <label for="password-input" class="text-sm font-medium text-gray-700">Password</label>
                                <div class="relative">
                                    <input type="password" id="password-input" name="user_password" placeholder="Masukkan password Anda" class="w-full rounded-lg border border-gray-300 px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="button" id="password-toggle-btn" class="absolute right-0 top-1/2 -translate-y-1/2 p-2 text-gray-500 hover:text-blue-600">
                                        <i aria-hidden="true" data-lucide="eye" class="h-5 w-5"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Input with Error -->
                            <div class="space-y-2">
                                <label for="error-input" class="text-sm font-medium text-red-700">Email</label>
                                <input type="email" id="error-input" name="user_email_error" value="bukan-email-valid" class="w-full rounded-lg border border-red-500 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <p class="text-sm text-red-600">Format email tidak valid.</p>
                            </div>

                            <!-- Rupiah -->
                            <div class="space-y-2">
                                <label for="rupiah-input" class="text-sm font-medium text-gray-700">Harga (Rupiah)</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                        <span class="text-gray-500">Rp</span>
                                    </div>
                                    <input
                                        type="text"
                                        id="rupiah-input"
                                        name="price_rupiah"
                                        placeholder="Contoh: 25.000"
                                        class="w-full rounded-lg border border-gray-300 py-2 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        inputmode="numeric"
                                    >
                                </div>
                            </div>

                            <!-- spin -->
                            <div class="space-y-2">
                                <label for="basic-spinner-input" class="text-sm font-medium text-gray-700">Jumlah</label>
                                <div class="relative w-full max-w-[150px]">
                                    <input
                                        type="text"
                                        id="basic-spinner-input"
                                        name="quantity"
                                        class="w-full rounded-lg border border-gray-300 px-10 py-2 text-center focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="1"
                                        inputmode="numeric"
                                    >
                                    <button type="button" id="basic-spinner-decrement" class="absolute left-0 top-0 h-full rounded-l-lg px-3 text-gray-600 transition-colors hover:text-blue-600 focus:outline-none">
                                        <i aria-hidden="true" data-lucide="minus" class="h-4 w-4"></i>
                                    </button>
                                    <button type="button" id="basic-spinner-increment" class="absolute right-0 top-0 h-full rounded-r-lg px-3 text-gray-600 transition-colors hover:text-blue-600 focus:outline-none">
                                        <i aria-hidden="true" data-lucide="plus" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Dropdown -->
                            <div class="space-y-2">
                                <span class="text-sm font-medium text-gray-700">Opsi Tindakan</span>
                                <div class="dropdown-wrapper relative">
                                    <button type="button" class="dropdown-toggle relative w-full cursor-pointer rounded-lg border border-gray-300 bg-white py-2 pl-4 pr-10 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 sm:text-sm">
                                        <input type="text" readonly="" class="selected-option-display block w-full cursor-pointer truncate bg-white focus:outline-none" value="Pilih Opsi">
                                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down h-5 w-5 text-gray-400 transition-transform duration-200"><path d="m6 9 6 6 6-6"></path></svg>
                                        </span>
                                    </button>

                                    <div class="dropdown-menu absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg focus:outline-none sm:text-sm">
                                        <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100" data-value="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="edit-3" class="lucide lucide-edit-3 h-4 w-4 text-blue-600"><path d="M12 20h9"></path><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"></path></svg>
                                            <span>Edit</span>
                                        </a>
                                        <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100" data-value="Duplikat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="copy" class="lucide lucide-copy h-4 w-4 text-green-600"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path></svg>
                                            <span>Duplikat</span>
                                        </a>
                                        <div class="my-1 h-px bg-gray-200"></div>
                                        <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-2 text-sm text-red-600 transition-colors hover:bg-red-50" data-value="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="trash-2" class="lucide lucide-trash-2 h-4 w-4"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg>
                                            <span>Hapus</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Disabled Input -->
                            <div class="space-y-2">
                                <label for="disabled-input" class="text-sm font-medium text-gray-700">Kode Unik (Disabled)</label>
                                <input type="text" id="disabled-input" name="unique_code" value="XYZ-12345" class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2" disabled>
                            </div>

                            <!-- Date Picker -->
                            <div class="space-y-2">
                                <label for="date-picker" class="text-sm font-medium text-gray-700">Tanggal Transaksi</label>
                                <div class="relative">
                                    <input type="text" id="date-picker" name="date-picker" placeholder="Pilih tanggal..." class="w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                                    <i aria-hidden="true" data-lucide="calendar" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>

                            <!-- Date Range Picker -->
                            <div class="space-y-2">
                                <label for="date-range-picker" class="text-sm font-medium text-gray-700">Rentang Tanggal Laporan</label>
                                <div class="relative">
                                    <input type="text" id="date-range-picker" name="date-range-picker" placeholder="Pilih rentang tanggal..." class="w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                                    <i aria-hidden="true" data-lucide="calendar-days" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>

                            <!-- Textarea -->
                            <div class="space-y-2 md:col-span-2">
                                <span class="text-sm font-medium text-gray-700">Deskripsi</span>
                                <textarea id="textarea-input" name="product_description" rows="4" placeholder="Jelaskan detail produk Anda di sini..." class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-inputs">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-inputs">&lt;!-- Input teks --&gt;
&lt;div class="space-y-2"&gt;
  &lt;label for="text-input" class="text-sm font-medium text-gray-700"&gt;Nama Produk&lt;/label&gt;
  &lt;input type="text" id="text-input" name="product_name" placeholder="Contoh: Kopi Susu Gula Aren"
    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"&gt;
&lt;/div&gt;

&lt;!-- Password dengan tombol tampilkan (lihat atoms.js untuk toggle-nya) --&gt;
&lt;div class="relative"&gt;
  &lt;input type="password" id="password-input" name="user_password" placeholder="Masukkan password Anda"
    class="w-full rounded-lg border border-gray-300 px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500"&gt;
  &lt;button type="button" id="password-toggle-btn" class="absolute right-0 top-1/2 -translate-y-1/2 p-2 text-gray-500 hover:text-blue-600"&gt;
    &lt;i data-lucide="eye" class="h-5 w-5"&gt;&lt;/i&gt;
  &lt;/button&gt;
&lt;/div&gt;

&lt;!-- Date picker Flatpickr --&gt;
&lt;input type="text" id="date-picker" name="date-picker" placeholder="Pilih tanggal..."
  class="w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ VALIDASI ============ -->
                <section id="validate" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 03</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Validasi <span class="text-base font-medium text-slate-400">(Form Realtime)</span></h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Contoh validasi username dan email secara realtime, lengkap dengan ikon status dan notifikasi PNotify.
                                    Coba data contoh: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">eazzy</code> atau <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">eazzy@example.com</code> untuk melihat pesan penolakan.
                                </p>
                            </div>
                            <a href="https://sciactive.github.io/pnotify/" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi PNotify <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview">
                            <form id="registrationForm" method="POST" action="" class="mx-auto max-w-xl space-y-5">
                                <div>
                                    <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">Username</label>
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="text"
                                            id="username"
                                            name="username"
                                            class="w-full appearance-none rounded-lg border border-gray-300 px-3 py-2 leading-tight text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            placeholder="Masukkan Username"
                                            autocomplete="off"
                                        >
                                        <div id="usernameIcon" class="flex w-8 shrink-0 items-center justify-center"></div>
                                    </div>
                                    <p id="usernameFeedback" class="mt-1 text-xs italic leading-tight"></p>
                                </div>

                                <div>
                                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="email"
                                            id="email"
                                            name="email"
                                            class="w-full appearance-none rounded-lg border border-gray-300 px-3 py-2 leading-tight text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            placeholder="Masukkan Email"
                                            autocomplete="off"
                                        >
                                        <div id="emailIcon" class="flex w-8 shrink-0 items-center justify-center"></div>
                                    </div>
                                    <p id="emailFeedback" class="mt-1 text-xs italic leading-tight"></p>
                                </div>

                                <div class="flex items-center justify-between">
                                    <button
                                        type="submit"
                                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                    >
                                        Daftar
                                    </button>
                                    <span class="text-xs text-slate-400">Validasi otomatis saat blur &amp; submit</span>
                                </div>
                            </form>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-validate">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-validate">&lt;form id="registrationForm" method="POST" action="" class="mx-auto max-w-xl space-y-5"&gt;
  &lt;div&gt;
    &lt;label for="username" class="mb-2 block text-sm font-semibold text-slate-700"&gt;Username&lt;/label&gt;
    &lt;div class="flex items-center gap-2"&gt;
      &lt;input type="text" id="username" name="username" placeholder="Masukkan Username" autocomplete="off"
        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"&gt;
      &lt;div id="usernameIcon" class="flex w-8 shrink-0 items-center justify-center"&gt;&lt;/div&gt;
    &lt;/div&gt;
    &lt;p id="usernameFeedback" class="mt-1 text-xs italic leading-tight"&gt;&lt;/p&gt;
  &lt;/div&gt;

  &lt;div&gt;
    &lt;label for="email" class="mb-2 block text-sm font-semibold text-slate-700"&gt;Email&lt;/label&gt;
    &lt;div class="flex items-center gap-2"&gt;
      &lt;input type="email" id="email" name="email" placeholder="Masukkan Email" autocomplete="off"
        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"&gt;
      &lt;div id="emailIcon" class="flex w-8 shrink-0 items-center justify-center"&gt;&lt;/div&gt;
    &lt;/div&gt;
    &lt;p id="emailFeedback" class="mt-1 text-xs italic leading-tight"&gt;&lt;/p&gt;
  &lt;/div&gt;

  &lt;button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"&gt;
    Daftar
  &lt;/button&gt;
&lt;/form&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 4. TYPOGRAPHY ============ -->
                <section id="typography" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 04</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tipografi</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Skala heading dan paragraf yang konsisten menggunakan font Inter dan utilitas ukuran teks Tailwind CSS.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/font-size" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-4">
                            <h1 class="text-5xl font-bold text-gray-900">Heading 1</h1>
                            <h2 class="text-4xl font-bold text-gray-900">Heading 2</h2>
                            <h3 class="text-3xl font-bold text-gray-900">Heading 3</h3>
                            <p class="text-base text-gray-600">Ini adalah contoh teks paragraf (body text). Eazzy Project dirancang untuk membantu para pelaku usaha agar dapat berkembang lebih mudah dan cepat.</p>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-typography">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-typography">&lt;h1 class="text-5xl font-bold text-gray-900"&gt;Heading 1&lt;/h1&gt;
&lt;h2 class="text-4xl font-bold text-gray-900"&gt;Heading 2&lt;/h2&gt;
&lt;h3 class="text-3xl font-bold text-gray-900"&gt;Heading 3&lt;/h3&gt;
&lt;p class="text-base text-gray-600"&gt;
  Ini adalah contoh teks paragraf (body text) Eazzy Project.
&lt;/p&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 5. BADGES ============ -->
                <section id="badges" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 05</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Badges &amp; Tags</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Label status berwarna untuk menandai keadaan data seperti lunas, menunggu, dibatalkan, atau diproses.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/background-color" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview">
                            <div class="flex flex-wrap items-center gap-4">
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">Lunas</span>
                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">Menunggu</span>
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800">Dibatalkan</span>
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">Diproses</span>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-badges">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-badges">&lt;span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800"&gt;Lunas&lt;/span&gt;
&lt;span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800"&gt;Menunggu&lt;/span&gt;
&lt;span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800"&gt;Dibatalkan&lt;/span&gt;
&lt;span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800"&gt;Diproses&lt;/span&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 6. AVATARS ============ -->
                <section id="avatars" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 06</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Avatars</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Avatar persegi, bulat, dengan indikator status online, dan grup avatar bertumpuk untuk menampilkan banyak pengguna.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/border-radius" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-6">
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Bentuk (Shapes)</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <img class="h-12 w-12 rounded-md object-cover" src="https://placehold.co/64x64/93C5FD/1E40AF?text=S" alt="Avatar Square">
                                    <img class="h-12 w-12 rounded-full object-cover" src="https://placehold.co/64x64/A7F3D0/065F46?text=R" alt="Avatar Rounded">
                                    <div class="relative inline-block">
                                        <img class="h-12 w-12 rounded-full object-cover" src="https://placehold.co/64x64/E2E8F0/4A5568?text=D" alt="Avatar with Status">
                                        <span class="absolute bottom-0 right-0 block h-3.5 w-3.5 rounded-full bg-green-500 ring-2 ring-white"></span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h3 class="mb-3 text-sm font-semibold text-slate-700">Grup Avatar (Group)</h3>
                                <div class="flex items-center">
                                    <div class="flex -space-x-4">
                                        <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://placehold.co/40x40/fecaca/991b1b?text=A" alt="">
                                        <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://placehold.co/40x40/fed7aa/9a3412?text=B" alt="">
                                        <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://placehold.co/40x40/fef08a/854d0e?text=C" alt="">
                                        <a class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-300" href="#">+5</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-avatars">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-avatars">&lt;img class="h-12 w-12 rounded-full object-cover" src="/path/avatar.jpg" alt="Avatar"&gt;

&lt;!-- Avatar dengan status online --&gt;
&lt;div class="relative inline-block"&gt;
  &lt;img class="h-12 w-12 rounded-full object-cover" src="/path/avatar.jpg" alt="Avatar"&gt;
  &lt;span class="absolute bottom-0 right-0 block h-3.5 w-3.5 rounded-full bg-green-500 ring-2 ring-white"&gt;&lt;/span&gt;
&lt;/div&gt;

&lt;!-- Grup avatar --&gt;
&lt;div class="flex -space-x-4"&gt;
  &lt;img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="/path/a.jpg" alt=""&gt;
  &lt;img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="/path/b.jpg" alt=""&gt;
  &lt;a class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-gray-200 text-xs font-medium text-gray-600" href="#"&gt;+5&lt;/a&gt;
&lt;/div&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 7. ALERTS ============ -->
                <section id="alerts" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 07</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Alerts</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Pesan umpan balik penting untuk pengguna, seperti konfirmasi berhasil atau informasi sistem.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/background-color" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-4">
                            <!-- Success Alert -->
                            <div class="flex items-start rounded-lg border border-green-200 bg-green-50 p-4">
                                <i aria-hidden="true" data-lucide="check-circle-2" class="mr-3 h-6 w-6 shrink-0 text-green-600"></i>
                                <div>
                                    <h4 class="font-bold text-green-800">Berhasil</h4>
                                    <p class="text-sm text-green-700">Data produk telah berhasil disimpan.</p>
                                </div>
                            </div>
                            <!-- Info Alert -->
                            <div class="flex items-start rounded-lg border border-blue-200 bg-blue-50 p-4">
                                <i aria-hidden="true" data-lucide="info" class="mr-3 h-6 w-6 shrink-0 text-blue-600"></i>
                                <div>
                                    <h4 class="font-bold text-blue-800">Informasi</h4>
                                    <p class="text-sm text-blue-700">Sistem akan melakukan maintenance pada pukul 23:00 WIB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-alerts">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-alerts">&lt;!-- Success Alert --&gt;
&lt;div class="flex items-start rounded-lg border border-green-200 bg-green-50 p-4"&gt;
  &lt;i data-lucide="check-circle-2" class="mr-3 h-6 w-6 shrink-0 text-green-600"&gt;&lt;/i&gt;
  &lt;div&gt;
    &lt;h4 class="font-bold text-green-800"&gt;Berhasil&lt;/h4&gt;
    &lt;p class="text-sm text-green-700"&gt;Data produk telah berhasil disimpan.&lt;/p&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;!-- Info Alert --&gt;
&lt;div class="flex items-start rounded-lg border border-blue-200 bg-blue-50 p-4"&gt;
  &lt;i data-lucide="info" class="mr-3 h-6 w-6 shrink-0 text-blue-600"&gt;&lt;/i&gt;
  &lt;div&gt;
    &lt;h4 class="font-bold text-blue-800"&gt;Informasi&lt;/h4&gt;
    &lt;p class="text-sm text-blue-700"&gt;Sistem akan melakukan maintenance pada pukul 23:00 WIB.&lt;/p&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 8. TOGGLES ============ -->
                <section id="toggles" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 08</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Toggles / Switches</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Switch untuk mengaktifkan atau menonaktifkan pengaturan, dibuat dengan checkbox dan varian <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">peer</code> Tailwind CSS.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/hover-focus-and-other-states#styling-based-on-sibling-state" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-4">
                            <label for="toggle-1" class="flex cursor-pointer items-center">
                                <span class="mr-3 text-sm font-medium text-gray-700">Notifikasi Email</span>
                                <div class="relative">
                                    <input type="checkbox" id="toggle-1" name="email_notifications" class="peer sr-only">
                                    <div class="block h-8 w-14 rounded-full bg-gray-200 transition peer-checked:bg-blue-600"></div>
                                    <div class="dot absolute left-1 top-1 h-6 w-6 transform rounded-full bg-white transition peer-checked:translate-x-full"></div>
                                </div>
                            </label>
                            <label for="toggle-2" class="flex cursor-pointer items-center">
                                <span class="mr-3 text-sm font-medium text-gray-700">Mode Gelap</span>
                                <div class="relative">
                                    <input type="checkbox" id="toggle-2" name="dark_mode" class="peer sr-only" checked>
                                    <div class="block h-8 w-14 rounded-full bg-gray-200 transition peer-checked:bg-blue-600"></div>
                                    <div class="dot absolute left-1 top-1 h-6 w-6 transform rounded-full bg-white transition peer-checked:translate-x-full"></div>
                                </div>
                            </label>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-toggles">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-toggles">&lt;label for="toggle-1" class="flex cursor-pointer items-center"&gt;
  &lt;span class="mr-3 text-sm font-medium text-gray-700"&gt;Notifikasi Email&lt;/span&gt;
  &lt;div class="relative"&gt;
    &lt;input type="checkbox" id="toggle-1" name="email_notifications" class="peer sr-only"&gt;
    &lt;div class="block h-8 w-14 rounded-full bg-gray-200 transition peer-checked:bg-blue-600"&gt;&lt;/div&gt;
    &lt;div class="dot absolute left-1 top-1 h-6 w-6 transform rounded-full bg-white transition peer-checked:translate-x-full"&gt;&lt;/div&gt;
  &lt;/div&gt;
&lt;/label&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 9. PROGRESS BARS ============ -->
                <section id="progress" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Komponen 09</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Bilah Kemajuan <span class="text-base font-medium text-slate-400">(Progress Bars)</span></h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Indikator visual untuk menunjukkan kelengkapan profil, penggunaan penyimpanan, atau progres tugas.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/width" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi resmi <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview space-y-6">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Kelengkapan Profil</span>
                                <div class="mt-2 h-2.5 w-full rounded-full bg-gray-200">
                                    <div class="h-2.5 rounded-full bg-blue-600" style="width: 75%"></div>
                                </div>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Penyimpanan Terpakai</span>
                                <div class="mt-2 h-2.5 w-full rounded-full bg-gray-200">
                                    <div class="h-2.5 rounded-full bg-green-600" style="width: 45%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-progress">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-progress">&lt;div&gt;
  &lt;span class="text-sm font-medium text-gray-700"&gt;Kelengkapan Profil&lt;/span&gt;
  &lt;div class="mt-2 h-2.5 w-full rounded-full bg-gray-200"&gt;
    &lt;div class="h-2.5 rounded-full bg-blue-600" style="width: 75%"&gt;&lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 10. COLORS (BARU) ============ -->
                <section id="colors" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan 10</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Warna &amp; Tema</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    Palet warna utama EazZy UI berbasis Tailwind CSS. Gunakan kombinasi warna ini agar tampilan aplikasi tetap konsisten.
                                </p>
                            </div>
                            <a href="https://tailwindcss.com/docs/colors" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Dokumentasi warna <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview">
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-blue-600"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Primary</p>
                                        <p class="text-[11px] text-slate-500">bg-blue-600</p>
                                    </div>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-indigo-600"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Indigo</p>
                                        <p class="text-[11px] text-slate-500">bg-indigo-600</p>
                                    </div>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-emerald-600"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Sukses</p>
                                        <p class="text-[11px] text-slate-500">bg-emerald-600</p>
                                    </div>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-amber-500"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Peringatan</p>
                                        <p class="text-[11px] text-slate-500">bg-amber-500</p>
                                    </div>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-red-600"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Bahaya</p>
                                        <p class="text-[11px] text-slate-500">bg-red-600</p>
                                    </div>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <div class="h-16 bg-slate-900"></div>
                                    <div class="bg-white px-3 py-2">
                                        <p class="text-xs font-semibold text-slate-800">Netral</p>
                                        <p class="text-[11px] text-slate-500">bg-slate-900</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-colors">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-colors">&lt;!-- Warna utama --&gt;
&lt;div class="bg-blue-600 text-white"&gt;Primary&lt;/div&gt;
&lt;div class="bg-indigo-600 text-white"&gt;Indigo&lt;/div&gt;
&lt;div class="bg-emerald-600 text-white"&gt;Sukses&lt;/div&gt;
&lt;div class="bg-amber-500 text-white"&gt;Peringatan&lt;/div&gt;
&lt;div class="bg-red-600 text-white"&gt;Bahaya&lt;/div&gt;
&lt;div class="bg-slate-900 text-white"&gt;Netral&lt;/div&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ 11. ICONS (BARU) ============ -->
                <section id="icons" class="ez-atoms-section scroll-mt-28">
                    <div class="ez-atoms-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="ez-atoms-card-head">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Panduan 11</p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Ikon Lucide</h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                                    EazZy UI menggunakan ikon Lucide. Cukup tambahkan atribut <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">data-lucide</code> lalu panggil <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">lucide.createIcons()</code>.
                                </p>
                            </div>
                            <a href="https://lucide.dev/icons/" target="_blank" rel="noopener noreferrer" class="ez-atoms-doc-link">
                                Katalog ikon <i aria-hidden="true" data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="ez-atoms-preview">
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="home" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">home</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="search" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">search</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="user" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">user</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="settings" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">settings</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="bell" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">bell</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="calendar" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">calendar</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="download" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">download</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="trash-2" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">trash-2</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="edit-3" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">edit-3</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="check-circle" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">check-circle</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="palette" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">palette</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center">
                                    <i aria-hidden="true" data-lucide="layout-grid" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-[11px] text-slate-600">layout-grid</span>
                                </div>
                            </div>
                        </div>
                        <div class="ez-atoms-code-wrap">
                            <button type="button" class="ez-copy-btn" data-copy-target="code-icons">
                                <i aria-hidden="true" data-lucide="copy" class="h-3.5 w-3.5"></i><span data-copy-label>Salin</span>
                            </button>
                            <pre class="ez-code"><code id="code-icons">&lt;!-- Tulis ikon dengan atribut data-lucide --&gt;
&lt;i data-lucide="home" class="h-5 w-5 text-blue-600"&gt;&lt;/i&gt;
&lt;i data-lucide="search" class="h-5 w-5 text-blue-600"&gt;&lt;/i&gt;
&lt;i data-lucide="settings" class="h-5 w-5 text-blue-600"&gt;&lt;/i&gt;

&lt;!-- Render semua ikon setelah DOM siap --&gt;
&lt;script&gt;
  document.addEventListener("DOMContentLoaded", function () {
    if (window.lucide &amp;&amp; window.lucide.createIcons) {
      window.lucide.createIcons();
    }
  });
&lt;/script&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- ============ DOKUMENTASI RESMI (BARU) ============ -->
                <section id="dokumentasi" class="ez-atoms-section scroll-mt-28">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                        <div class="max-w-2xl">
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Referensi</p>
                            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dokumentasi Resmi</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                EazZy UI dibangun di atas library open source terpercaya. Pelajari dokumentasi resmi berikut
                                untuk memahami fitur lengkap dan cara kustomisasi lanjutan.
                            </p>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <a href="https://tailwindcss.com/docs" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-500 text-white shadow-sm">
                                    <i aria-hidden="true" data-lucide="wind" class="h-5 w-5"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">Tailwind CSS</span>
                                        <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-sky-600"></i>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600">Dokumentasi utilitas, tema, dan panduan styling utility-first.</span>
                                    <span class="mt-2 block text-[11px] font-medium text-sky-600">tailwindcss.com/docs</span>
                                </span>
                            </a>

                            <a href="https://lucide.dev/guide/" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-pink-200 hover:bg-white hover:shadow-md">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-pink-600 text-white shadow-sm">
                                    <i aria-hidden="true" data-lucide="layers" class="h-5 w-5"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">Lucide Icons</span>
                                        <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-pink-600"></i>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600">Panduan pemasangan, katalog ikon, dan cara kustomisasi ikon SVG.</span>
                                    <span class="mt-2 block text-[11px] font-medium text-pink-600">lucide.dev/guide</span>
                                </span>
                            </a>

                            <a href="https://flatpickr.js.org/" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:bg-white hover:shadow-md">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-white shadow-sm">
                                    <i aria-hidden="true" data-lucide="calendar-days" class="h-5 w-5"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">Flatpickr</span>
                                        <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-blue-600"></i>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600">Date &amp; time picker ringan dengan opsi format, rentang tanggal, dan lokalisasi.</span>
                                    <span class="mt-2 block text-[11px] font-medium text-blue-600">flatpickr.js.org</span>
                                </span>
                            </a>

                            <a href="https://sciactive.github.io/pnotify/" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-white hover:shadow-md">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                                    <i aria-hidden="true" data-lucide="bell-ring" class="h-5 w-5"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">PNotify</span>
                                        <i aria-hidden="true" data-lucide="external-link" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-emerald-600"></i>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-600">Notifikasi toast untuk menampilkan pesan sukses, info, dan error.</span>
                                    <span class="mt-2 block text-[11px] font-medium text-emerald-600">sciactive.github.io/pnotify</span>
                                </span>
                            </a>
                        </div>

                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-600">
                            <span class="font-semibold text-slate-800">Catatan:</span> tautan di atas mengarah ke situs resmi masing-masing library.
                            Halaman Atoms ini sendiri adalah dokumentasi visual EazZy UI yang bisa Anda jadikan referensi internal tim.
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</main>

<!-- flatpickr -->
<script src="/assets/vendor/flatpickr/flatpickr.min.js" defer></script>
<!-- dokumentasi atoms: copy kode, scrollspy daftar isi -->
<script src="/js/basic-js/atoms-docs.js" defer></script>
