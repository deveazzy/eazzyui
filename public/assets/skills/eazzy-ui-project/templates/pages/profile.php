<?php
declare(strict_types=1);

/**
 * Starter halaman Profil EazZy UI.
 * Acuan live: /profile (pages/content/advanced-page/profile.php + partials profile/).
 * Root: ez-profile, prefix: ez-pf-.
 * CSS halaman: build Tailwind lalu scope ke .ez-profile.
 * Vendor opsional (sesuai kebutuhan): masonry, imagesloaded, splide, tinymce.
 */
final class ProfileStarterPage
{
    private const FEATURES = [
        ['icon' => 'square-pen', 'tone' => 'blue', 'title' => 'Postingan & Komentar:', 'text' => 'Buat postingan baru dan tambahkan komentar dari linimasa.'],
        ['icon' => 'layout-grid', 'tone' => 'indigo', 'title' => 'Galeri Masonry:', 'text' => 'Galeri foto responsif dengan filter kategori dan penampil Splide.'],
        ['icon' => 'shopping-bag', 'tone' => 'emerald', 'title' => 'Produk:', 'text' => 'Katalog produk dengan filter kategori dan harga.'],
        ['icon' => 'user-cog', 'tone' => 'sky', 'title' => 'Profil & Sampul:', 'text' => 'Tombol edit profil membuka modal untuk mengubah foto, sampul, nama, dan bio.'],
        ['icon' => 'layout-list', 'tone' => 'amber', 'title' => 'Tab Profil:', 'text' => 'Berpindah antara Postingan, Galeri, dan Produk tanpa memuat ulang halaman.'],
        ['icon' => 'moon', 'tone' => 'rose', 'title' => 'Tema Gelap/Terang:', 'text' => 'Antarmuka menyesuaikan tema yang dipilih di header.'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-profile flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-pf-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php $this->renderFeatures(); ?>
                    <?php $this->renderProfilePanel(); ?>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-pf-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-pf-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-pf-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-pf-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-pf-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Media Sosial</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Sosial &bull; Profil Media Sosial
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-pf-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="users" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-pf-gradient-text">Media Sosial</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Profil, Postingan, Galeri, dan Produk
                                </p>
                            </div>
                        </div>
                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="message-square" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Postingan &amp; Komentar
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-grid" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Galeri Masonry
                            </li>
                        </ul>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Postingan</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white"><span id="profile-stat-posts" translate="no">0</span></dd>
                        </div>
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Pengikut</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white" translate="no">1.2K</dd>
                        </div>
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Galeri</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white" translate="no">24</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeatures(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-pf-section-head">
                <h2 id="heading-fitur" class="ez-pf-section-title">Fitur Profil</h2>
                <span class="ez-pf-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-pf-section-desc mt-3">Kemampuan halaman profil media sosial yang bisa disesuaikan.</p>
            <ul class="ez-pf-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-pf-feature">
                        <span class="ez-pf-feature-icon ez-pf-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-pf-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-pf-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderProfilePanel(): void
    {
        ?>
        <section id="profil" aria-labelledby="heading-profil" class="scroll-mt-28">
            <div class="ez-pf-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-pf-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-pf-section-head">
                        <h2 id="heading-profil" class="ez-pf-section-title">Profil Media Sosial</h2>
                        <span class="ez-pf-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-pf-section-desc mt-3">Sampul, avatar, statistik, dan tab konten profil.</p>
                </div>

                <div class="ez-pf-panel-body p-5 sm:p-6">
                    <section id="profile-header" class="ez-pf-header relative">
                        <div class="ez-pf-banner h-40 rounded-t-lg bg-gradient-to-r from-blue-600 to-purple-700 md:h-52" aria-hidden="true"></div>
                        <div class="ez-pf-info flex flex-col items-center">
                            <div class="ez-pf-avatar -mt-14">
                                <img src="/assets/images/logo.svg" alt="Avatar pengguna" width="112" height="112" class="h-28 w-28 rounded-full border-4 border-white bg-white object-cover shadow-lg">
                            </div>
                            <h2 class="ez-pf-name mt-2 text-2xl font-bold text-gray-800 md:text-3xl">Nama Pengguna</h2>
                            <p class="ez-pf-handle text-sm text-gray-500" translate="no">@username</p>
                            <div class="ez-pf-stats mt-2 flex space-x-6">
                                <button type="button" class="ez-pf-stat-btn flex flex-col items-center text-gray-700 hover:text-blue-600" id="followers-btn">
                                    <span class="ez-pf-stat-value text-lg font-bold" translate="no">1.2K</span>
                                    <span class="ez-pf-stat-label text-sm">Pengikut</span>
                                </button>
                                <button type="button" class="ez-pf-stat-btn flex flex-col items-center text-gray-700 hover:text-blue-600" id="following-btn">
                                    <span class="ez-pf-stat-value text-lg font-bold" translate="no">345</span>
                                    <span class="ez-pf-stat-label text-sm">Mengikuti</span>
                                </button>
                            </div>
                        </div>
                        <button type="button" id="edit-profile-btn" aria-label="Edit Profil" title="Edit Profil" class="ez-pf-edit-btn absolute right-4 top-4 rounded-full bg-white/80 p-2 text-blue-600 shadow-md backdrop-blur-sm transition hover:bg-white">
                            <i data-lucide="edit" class="h-5 w-5" aria-hidden="true"></i>
                        </button>
                    </section>

                    <section class="ez-pf-body mt-6 flex flex-col border-t border-gray-200 pt-4 md:flex-row">
                        <nav id="profile-tabs" class="ez-pf-tabs flex flex-row border-b border-gray-200 p-2 md:w-1/4 md:flex-col md:border-b-0 md:border-r" data-tab-group="profile-group" role="tablist" aria-label="Tab Profil">
                            <button type="button" class="tab-button active ez-pf-tab flex w-full items-center rounded-md px-3 py-2 text-left text-sm font-medium text-blue-700" data-tab-target="#posts-panel" role="tab" aria-controls="posts-panel" aria-selected="true">
                                <i data-lucide="message-square" class="mr-3 h-5 w-5" aria-hidden="true"></i><span>Postingan</span>
                            </button>
                            <button type="button" class="tab-button ez-pf-tab flex w-full items-center rounded-md px-3 py-2 text-left text-sm font-medium text-gray-600 hover:bg-gray-100" data-tab-target="#gallery-panel" role="tab" aria-controls="gallery-panel" aria-selected="false">
                                <i data-lucide="image" class="mr-3 h-5 w-5" aria-hidden="true"></i><span>Galeri</span>
                            </button>
                            <button type="button" class="tab-button ez-pf-tab flex w-full items-center rounded-md px-3 py-2 text-left text-sm font-medium text-gray-600 hover:bg-gray-100" data-tab-target="#products-panel" role="tab" aria-controls="products-panel" aria-selected="false">
                                <i data-lucide="package" class="mr-3 h-5 w-5" aria-hidden="true"></i><span>Produk</span>
                            </button>
                        </nav>

                        <div class="ez-pf-content p-4 md:w-3/4 md:p-6">
                            <div id="posts-panel" class="tab-panel active ez-pf-tab-panel" role="tabpanel">
                                <div class="ez-pf-composer mb-6 rounded-lg bg-gray-50 p-4 shadow-sm">
                                    <h3 class="ez-pf-composer-title mb-3 text-lg font-semibold text-gray-800">Buat Postingan Baru</h3>
                                    <label for="profile-post" class="sr-only">Isi postingan</label>
                                    <textarea id="profile-post" rows="3" placeholder="Tulis sesuatu..." class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"></textarea>
                                    <div class="mt-3 flex justify-end">
                                        <button type="button" id="create-post-btn" class="ez-pf-btn ez-pf-btn-primary flex items-center rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white transition-colors hover:bg-blue-700">
                                            <i data-lucide="send" class="mr-2 h-4 w-4" aria-hidden="true"></i> Kirim
                                        </button>
                                    </div>
                                </div>
                                <div id="post-timeline-container" class="ez-pf-timeline space-y-6"></div>
                            </div>

                            <div id="gallery-panel" class="tab-panel hidden ez-pf-tab-panel" role="tabpanel">
                                <div id="gallery-filters" class="ez-pf-filters mb-6 flex flex-wrap gap-2" role="group" aria-label="Filter Galeri">
                                    <button type="button" data-filter="*" class="ez-pf-filter is-checked rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700" aria-pressed="true">Semua</button>
                                    <button type="button" data-filter=".ui-ux" class="ez-pf-filter rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600" aria-pressed="false">UI/UX</button>
                                    <button type="button" data-filter=".web-dev" class="ez-pf-filter rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600" aria-pressed="false">Web Dev</button>
                                </div>
                                <div id="gallery-grid" class="ez-pf-grid masonry-grid grid grid-cols-2 gap-4 md:grid-cols-3" data-filters="#gallery-filters"></div>
                            </div>

                            <div id="products-panel" class="tab-panel hidden ez-pf-tab-panel" role="tabpanel">
                                <div id="product-filters" class="ez-pf-filters mb-6 flex flex-wrap gap-2" role="group" aria-label="Filter Produk">
                                    <button type="button" data-filter="*" class="ez-pf-filter is-checked rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700" aria-pressed="true">Semua</button>
                                    <button type="button" data-filter=".digital" class="ez-pf-filter rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600" aria-pressed="false">Digital</button>
                                    <button type="button" data-filter=".fisik" class="ez-pf-filter rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600" aria-pressed="false">Fisik</button>
                                </div>
                                <div id="product-grid" class="ez-pf-grid masonry-grid grid grid-cols-2 gap-4 md:grid-cols-3" data-filters="#product-filters"></div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <div id="edit-profile-modal" class="ez-pf-edit-modal pointer-events-none invisible fixed inset-0 z-[999] flex items-center justify-center p-4 opacity-0 transition-all duration-300" role="dialog" aria-modal="true" aria-labelledby="edit-profile-title" aria-hidden="true">
            <div class="ez-pf-modal-overlay absolute inset-0 bg-slate-900/50"></div>
            <div class="ez-pf-modal-content relative flex max-h-[90vh] w-full max-w-2xl flex-col rounded-xl bg-white shadow-2xl">
                <div class="ez-pf-modal-header flex items-center justify-between border-b border-gray-200 p-5">
                    <div class="flex items-center gap-3">
                        <i data-lucide="user-cog" class="h-6 w-6 text-blue-600" aria-hidden="true"></i>
                        <h3 id="edit-profile-title" class="text-xl font-bold text-gray-800">Edit Profil</h3>
                    </div>
                    <button type="button" class="ez-pf-modal-close modal-close-btn rounded-full p-1 text-gray-400 hover:bg-gray-100 hover:text-red-500" aria-label="Tutup" title="Tutup">
                        <i data-lucide="x" class="h-6 w-6" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="ez-pf-modal-body flex-grow overflow-y-auto p-6">
                    <form class="space-y-5">
                        <div class="space-y-2">
                            <label for="full-name" class="font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" id="full-name" name="full-name" value="Nama Pengguna" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label for="bio" class="font-medium text-gray-700">Bio</label>
                            <textarea id="bio" name="bio" rows="3" placeholder="Ceritakan tentang diri Anda..." class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div class="space-y-2">
                            <label for="location" class="font-medium text-gray-700">Lokasi</label>
                            <input type="text" id="location" name="location" value="Bandung, Indonesia" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </form>
                </div>
                <div class="ez-pf-modal-footer flex items-center justify-end gap-3 rounded-b-xl border-t border-gray-200 bg-gray-50 p-5">
                    <button type="button" class="ez-pf-modal-btn ez-pf-modal-btn-cancel modal-close-btn rounded-lg border border-gray-300 bg-white px-4 py-2 font-semibold text-gray-700 shadow-sm transition-colors hover:bg-gray-100">Batal</button>
                    <button type="button" class="ez-pf-modal-btn ez-pf-modal-btn-primary rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </div>
        </div>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new ProfileStarterPage())->render();
