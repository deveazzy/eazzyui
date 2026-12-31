<?php
/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */
final class ProfilePage
{
    private const FEATURES = [
        [
            'icon' => 'square-pen',
            'tone' => 'blue',
            'title' => 'Postingan & Komentar:',
            'text' => 'Buat postingan baru dengan TinyMCE, beri suka, dan tambahkan komentar langsung dari linimasa.',
        ],
        [
            'icon' => 'layout-grid',
            'tone' => 'indigo',
            'title' => 'Galeri Masonry:',
            'text' => 'Galeri foto responsif dengan filter kategori dan penampil Splide.',
        ],
        [
            'icon' => 'shopping-bag',
            'tone' => 'emerald',
            'title' => 'Produk Digital & Fisik:',
            'text' => 'Katalog produk dengan filter kategori, harga, dan penampil Splide.',
        ],
        [
            'icon' => 'user-cog',
            'tone' => 'sky',
            'title' => 'Profil & Sampul:',
            'text' => 'Tombol edit profil membuka modal untuk mengubah foto, sampul, nama, bio, dan lokasi.',
        ],
        [
            'icon' => 'layout-list',
            'tone' => 'amber',
            'title' => 'Tab Profil:',
            'text' => 'Berpindah antara Postingan, Galeri, dan Produk tanpa memuat ulang halaman.',
        ],
        [
            'icon' => 'moon',
            'tone' => 'rose',
            'title' => 'Tema Gelap/Terang:',
            'text' => 'TinyMCE dan antarmuka menyesuaikan tema yang dipilih di header.',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-profile flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-pf-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderProfileSection();
                    ?>
                </div>

                <?php include __DIR__ . '/profile/modal-profile.php'; ?>
            </div>
        </main>
        <script src="/assets/vendor/masonry/masonry.pkgd.min.js" defer></script>
        <script src="/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js" defer></script>
        <script src="/assets/vendor/splide/splide.min.js" defer></script>
        <script src="/assets/vendor/tinymce/tinymce.min.js" defer></script>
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
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Kelola postingan dan komentar, jelajahi galeri masonry, serta tampilkan katalog produk dalam satu halaman profil.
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
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="shopping-bag" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Produk Digital &amp; Fisik
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#profil" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Lihat Profil
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Fitur Halaman
                            </a>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[26rem]">
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Postingan</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white"><span id="profile-stat-posts">0</span></dd>
                        </div>
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Galeri</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">5</dd>
                        </div>
                        <div class="ez-pf-hero-stat rounded-2xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-[0.7rem] font-medium uppercase tracking-wide text-slate-400">Produk</dt>
                            <dd class="mt-1.5 text-xl font-extrabold text-white">2</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeaturesSection(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-pf-section-head">
                <h2 id="heading-fitur" class="ez-pf-section-title">Fitur Profil</h2>
                <span class="ez-pf-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-pf-section-desc mt-3">
                Kelola postingan, galeri, dan produk dalam satu halaman profil media sosial yang interaktif.
            </p>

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

    private function renderProfileSection(): void
    {
        ?>
        <section id="profil" aria-labelledby="heading-profil" class="scroll-mt-28">
            <div class="ez-pf-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-pf-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-pf-section-head">
                        <h2 id="heading-profil" class="ez-pf-section-title">Profil Media Sosial</h2>
                        <span class="ez-pf-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-pf-section-desc mt-3">
                        Postingan, galeri, dan produk dalam satu halaman profil.
                    </p>
                </div>

                <?php include __DIR__ . '/profile/header-profile.php'; ?>
                <?php include __DIR__ . '/profile/tabs-profile.php'; ?>
            </div>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new ProfilePage())->render();
