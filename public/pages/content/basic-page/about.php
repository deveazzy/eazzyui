<?php
final class AboutPage
{
    private const STATS = [
        [
            'icon' => 'component',
            'value' => '44+',
            'label' => 'Komponen UI siap pakai',
            'accent' => 'bg-sky-50 text-sky-600 ring-sky-200',
        ],
        [
            'icon' => 'sparkles',
            'value' => 'Modular',
            'label' => 'Blok bangunan yang fleksibel',
            'accent' => 'bg-indigo-50 text-indigo-600 ring-indigo-200',
        ],
        [
            'icon' => 'rocket',
            'value' => 'Cepat',
            'label' => 'Dioptimalkan untuk performa',
            'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-200',
        ],
        [
            'icon' => 'git-branch',
            'value' => 'MIT',
            'label' => 'Open-source & transparan',
            'accent' => 'bg-amber-50 text-amber-600 ring-amber-200',
        ],
    ];

    private const PRINCIPLES = [
        [
            'icon' => 'compass',
            'title' => 'Intuitif',
            'text' => 'Setiap komponen dirancang agar mudah dipahami dan digunakan, baik oleh pengguna akhir maupun developer.',
            'accent' => 'bg-sky-50 text-sky-600 ring-sky-200',
        ],
        [
            'icon' => 'blocks',
            'title' => 'Modular',
            'text' => 'Aset-aset UI bersifat independen dan dapat digabungkan seperti blok bangunan, memberikan fleksibilitas tanpa batas.',
            'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-200',
        ],
        [
            'icon' => 'smartphone',
            'title' => 'Responsif',
            'text' => 'Pengalaman pengguna yang konsisten dan optimal di berbagai perangkat, dari desktop hingga seluler.',
            'accent' => 'bg-violet-50 text-violet-600 ring-violet-200',
        ],
        [
            'icon' => 'gauge',
            'title' => 'Berkinerja',
            'text' => 'Dioptimalkan untuk kecepatan dan efisiensi, memastikan aplikasi Anda berjalan lancar.',
            'accent' => 'bg-amber-50 text-amber-600 ring-amber-200',
        ],
        [
            'icon' => 'git-branch',
            'title' => 'Open-Source',
            'text' => 'Kami percaya pada kekuatan kolaborasi dan transparansi, memungkinkan siapa saja untuk menggunakan, memodifikasi, dan berkontribusi.',
            'accent' => 'bg-rose-50 text-rose-600 ring-rose-200',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'clock',
            'title' => 'Menghemat Waktu Pengembangan',
            'text' => 'Komponen siap pakai mengurangi kebutuhan untuk menulis kode UI dari nol.',
            'accent' => 'bg-sky-100 text-sky-700',
        ],
        [
            'icon' => 'palette',
            'title' => 'Mencapai Konsistensi Desain',
            'text' => 'Memastikan tampilan dan nuansa yang seragam di seluruh aplikasi Anda.',
            'accent' => 'bg-emerald-100 text-emerald-700',
        ],
        [
            'icon' => 'heart',
            'title' => 'Meningkatkan Pengalaman Pengguna',
            'text' => 'Fokus pada fungsionalitas inti aplikasi Anda, sementara UI kami menangani interaksi yang mulus.',
            'accent' => 'bg-violet-100 text-violet-700',
        ],
        [
            'icon' => 'zap',
            'title' => 'Mempercepat Prototyping',
            'text' => 'Bangun prototipe fungsional dengan cepat untuk validasi ide.',
            'accent' => 'bg-amber-100 text-amber-700',
        ],
        [
            'icon' => 'layout-grid',
            'title' => 'Membangun Aplikasi Responsif',
            'text' => 'Desain yang adaptif secara otomatis menyesuaikan dengan berbagai ukuran layar.',
            'accent' => 'bg-rose-100 text-rose-700',
        ],
    ];

    private const STACK = [
        ['icon' => 'palette', 'label' => 'Tailwind CSS'],
        ['icon' => 'sparkles', 'label' => 'Lucide Icons'],
        ['icon' => 'layers', 'label' => 'Splide Slider'],
        ['icon' => 'code-2', 'label' => 'Vanilla JavaScript'],
        ['icon' => 'package', 'label' => 'PHP OOP'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-about flex-1 bg-slate-50">
            <div class="container mx-auto max-w-6xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
                <?php $this->renderHero(); ?>
                <?php $this->renderStats(); ?>
                <?php $this->renderPhilosophy(); ?>
                <?php $this->renderBenefits(); ?>
                <?php $this->renderStack(); ?>
                <?php $this->renderCta(); ?>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <section class="ez-about-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15" aria-labelledby="about-title">
            <div class="ez-about-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-about-glow ez-about-glow-sky pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full text-sky-500"></div>
            <div class="ez-about-glow ez-about-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full text-indigo-500"></div>
            <div class="ez-about-glow ez-about-glow-amber pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full text-amber-400"></div>

            <div class="relative z-10 px-5 py-8 sm:px-10 sm:py-12 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">About</span>
                </nav>

                <div class="mx-auto mt-8 flex max-w-3xl flex-col items-center text-center sm:mt-10">
                    <p class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-4 py-1.5 text-xs font-medium text-sky-200">
                        <span class="flex h-2 w-2 rounded-full bg-amber-400"></span>
                        EazZy Studio &bull; Tentang Produk
                    </p>

                    <span class="mt-7 flex h-20 w-20 items-center justify-center rounded-2xl bg-sky-500/15 text-sky-300 ring-1 ring-sky-400/30">
                        <i data-lucide="info" class="h-10 w-10" aria-hidden="true"></i>
                    </span>

                    <h1 id="about-title" class="ez-about-hero-title mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">Tentang EazZy UI</h1>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        EazZy UI adalah koleksi aset antarmuka pengguna yang dirancang untuk mempercepat dan menyederhanakan proses pengembangan aplikasi web modern. Kami percaya pada kekuatan desain yang intuitif dan kode yang efisien.
                    </p>

                    <div class="mt-8 flex w-full flex-col items-stretch gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:justify-center">
                        <a href="atoms" class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-amber-300">
                            Lihat Komponen UI <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="https://github.com/deveazzy/eazzyui" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/70 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white">
                            <i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> Kunjungi GitHub
                        </a>
                        <button type="button" class="ez-about-copy-btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/10 hover:text-white" data-about-copy-link>
                            <i data-lucide="copy" class="h-4 w-4" aria-hidden="true"></i><span data-copy-label>Salin Tautan</span>
                        </button>
                    </div>

                    <ul class="mt-7 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-300">
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="layers" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Modular
                        </li>
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="smartphone" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Responsif
                        </li>
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="git-branch" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Open-Source
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderStats(): void
    {
        ?>
        <section class="mt-6" aria-label="Ringkasan EazZy UI">
            <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach (self::STATS as $stat): ?>
                    <li class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 <?= self::e($stat['accent']) ?>">
                            <i data-lucide="<?= self::e($stat['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-base font-bold tracking-tight text-slate-900"><?= self::e($stat['value']) ?></span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-500"><?= self::e($stat['label']) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderPhilosophy(): void
    {
        ?>
        <section class="mt-8" id="philosophy" aria-labelledby="about-philosophy-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8 lg:p-10">
                <header class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Filosofi &amp; Prinsip</p>
                    <h2 id="about-philosophy-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Filosofi di Balik Desain Kami</h2>
                </header>

                <div class="mx-auto mt-6 max-w-3xl space-y-4 text-center text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>
                        Kami membangun EazZy UI dengan satu filosofi utama: <strong class="rounded bg-sky-100 px-1 py-0.5 text-sky-800">memudahkan</strong>. Baik Anda seorang developer berpengalaman yang mencari efisiensi, maupun desainer yang ingin mewujudkan ide visual tanpa hambatan teknis, UI kami dirancang untuk menjadi solusi.
                    </p>
                    <p>Prinsip-prinsip inti yang kami terapkan meliputi:</p>
                </div>

                <ul class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach (self::PRINCIPLES as $principle): ?>
                        <li class="flex h-full items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 <?= self::e($principle['accent']) ?>">
                                <i data-lucide="<?= self::e($principle['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900 sm:text-base"><?= self::e($principle['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($principle['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderBenefits(): void
    {
        ?>
        <section class="mt-8" id="benefits-detail" aria-labelledby="about-benefits-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8 lg:p-10">
                <header class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Manfaat Utama</p>
                    <h2 id="about-benefits-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Bagaimana EazZy UI Membantu Anda</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">Dengan memanfaatkan EazZy UI, Anda dapat:</p>
                </header>

                <ul class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl <?= self::e($benefit['accent']) ?>">
                                <i data-lucide="<?= self::e($benefit['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900 sm:text-base"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="mt-7 border-t border-slate-200 pt-6 text-center text-sm leading-relaxed text-slate-600 sm:text-base">
                    Kami berkomitmen untuk terus mengembangkan dan memperkaya koleksi UI ini, menjadikannya sumber daya yang tak ternilai bagi komunitas developer dan desainer.
                </p>
            </article>
        </section>
        <?php
    }

    private function renderStack(): void
    {
        ?>
        <section class="mt-8" id="teknologi" aria-labelledby="about-stack-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                <header class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Teknologi</p>
                    <h2 id="about-stack-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dibangun dengan Perangkat Modern</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Seluruh aset EazZy UI memanfaatkan teknologi web modern yang ringan dan mudah diintegrasikan.
                    </p>
                </header>

                <ul class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                    <?php foreach (self::STACK as $tech): ?>
                        <li class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700">
                            <i data-lucide="<?= self::e($tech['icon']) ?>" class="h-4 w-4 text-sky-600" aria-hidden="true"></i>
                            <?= self::e($tech['label']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderCta(): void
    {
        ?>
        <section class="mt-8" id="about-cta" aria-labelledby="about-cta-title">
            <article class="relative overflow-hidden rounded-[2rem] border border-indigo-400/20 bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-6 text-white shadow-xl shadow-indigo-900/15 sm:p-8 lg:p-10">
                <div class="ez-about-grid pointer-events-none absolute inset-0 opacity-15"></div>
                <div class="relative z-10 flex flex-col items-start gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Mulai Sekarang</p>
                        <h2 id="about-cta-title" class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Mulai Jelajahi atau Berkontribusi!</h2>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100 sm:text-base">
                            Tertarik untuk melihat lebih banyak komponen UI kami atau ingin bergabung dalam pengembangan?
                        </p>
                    </div>
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap lg:shrink-0">
                        <a href="atoms" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 shadow-lg shadow-indigo-950/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-50">
                            <i data-lucide="component" class="h-4 w-4" aria-hidden="true"></i> Lihat Komponen UI
                        </a>
                        <a href="https://github.com/deveazzy/eazzyui" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/20">
                            <i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> Kunjungi GitHub
                        </a>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new AboutPage())->render();
?>
