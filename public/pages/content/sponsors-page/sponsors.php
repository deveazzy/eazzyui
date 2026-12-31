<?php
final class SponsorsPage
{
    private const STATS = [
        [
            'icon' => 'layers',
            'value' => 'Permanen',
            'label' => 'Pengakuan merek di produk',
            'accent' => 'bg-sky-50 text-sky-600 ring-sky-200',
        ],
        [
            'icon' => 'link',
            'value' => 'Dofollow',
            'label' => 'Backlink permanen ke situs Anda',
            'accent' => 'bg-indigo-50 text-indigo-600 ring-indigo-200',
        ],
        [
            'icon' => 'trophy',
            'value' => 'Top 5 & 20',
            'label' => 'Tingkat eksposur sponsor',
            'accent' => 'bg-amber-50 text-amber-600 ring-amber-200',
        ],
        [
            'icon' => 'globe',
            'value' => 'Global',
            'label' => 'Jangkauan komunitas pengembang',
            'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-200',
        ],
    ];

    private const BENEFITS = [
        [
            'icon' => 'badge-check',
            'title' => 'Pengakuan Permanen di Produk (Inti)',
            'text' => 'Logo dan nama merek Anda akan terintegrasi secara permanen di inti setiap produk digital EazZy Studio (aplikasi, template, dll.), menjamin visibilitas permanen selama platform kami beroperasi.',
            'accent' => 'bg-sky-50 text-sky-600',
        ],
        [
            'icon' => 'link',
            'title' => 'Backlink Dofollow Permanen',
            'text' => 'Setiap penempatan logo akan disertai dengan backlink Dofollow permanen ke situs web Anda, meningkatkan otoritas SEO Anda.',
            'accent' => 'bg-indigo-50 text-indigo-600',
        ],
        [
            'icon' => 'heart-handshake',
            'title' => 'Dampak Nyata',
            'text' => 'Kontribusi Anda secara langsung mendukung inovasi dan pengembangan berkelanjutan yang bermanfaat bagi komunitas global.',
            'accent' => 'bg-emerald-50 text-emerald-600',
        ],
        [
            'icon' => 'handshake',
            'title' => 'Kemitraan Sejati',
            'text' => 'Bangun hubungan yang kuat dan saling menguntungkan dengan tim kami dan komunitas pengembang yang dinamis.',
            'accent' => 'bg-amber-50 text-amber-600',
        ],
    ];

    private const TIERS = [
        [
            'icon' => 'award',
            'badge' => 'Paling Premium',
            'title' => 'Top 5 Sponsors (Sponsor Utama)',
            'intro' => 'Para sponsor dengan kontribusi terbesar akan mendapatkan penempatan logo paling premium:',
            'tone' => 'border-amber-200 bg-gradient-to-b from-amber-50 to-white',
            'icon_tone' => 'bg-amber-100 text-amber-700 ring-amber-200',
            'badge_tone' => 'bg-amber-100 text-amber-800',
            'title_tone' => 'text-amber-900',
            'check_tone' => 'text-amber-600',
            'items' => [
                [
                    'title' => 'Penempatan Logo Eksklusif di Footer Situs',
                    'text' => 'Logo merek Anda akan ditempatkan secara permanen di bagian footer situs kami, terlihat di setiap halaman.',
                ],
                [
                    'title' => 'Visibilitas Premium di Beranda',
                    'text' => 'Logo merek Anda akan ditampilkan di bagian khusus halaman utama situs EazZy Studio.',
                ],
                [
                    'title' => 'Sorotan Merek Khusus',
                    'text' => 'Merek Anda akan ditampilkan dalam sorotan khusus.',
                ],
                [
                    'title' => 'Pengakuan Luas',
                    'text' => 'Merek Anda akan diakui dalam semua komunikasi dan materi promosi kami.',
                ],
            ],
        ],
        [
            'icon' => 'trophy',
            'badge' => 'Eksposur Tinggi',
            'title' => 'Top 20 Sponsors (Sponsor Unggulan)',
            'intro' => 'Sponsor dengan kontribusi signifikan akan mendapatkan eksposur berikut:',
            'tone' => 'border-sky-200 bg-gradient-to-b from-sky-50 to-white',
            'icon_tone' => 'bg-sky-100 text-sky-700 ring-sky-200',
            'badge_tone' => 'bg-sky-100 text-sky-800',
            'title_tone' => 'text-sky-900',
            'check_tone' => 'text-sky-600',
            'items' => [
                [
                    'title' => 'Eksposur Dinamis di Beranda',
                    'text' => 'Logo merek Anda akan ditampilkan dalam slider khusus di halaman utama situs kami.',
                ],
                [
                    'title' => 'Profil Lengkap di Halaman Sponsors',
                    'text' => 'Logo dan profil merek Anda akan ditampilkan di halaman ini.',
                ],
            ],
        ],
        [
            'icon' => 'gem',
            'badge' => 'Untuk Semua',
            'title' => 'Semua Sponsors (Pendukung Utama)',
            'intro' => 'Setiap sponsor, tanpa memandang besaran kontribusi, adalah bagian penting dari kesuksesan kami dan akan mendapatkan:',
            'tone' => 'border-emerald-200 bg-gradient-to-b from-emerald-50 to-white',
            'icon_tone' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'badge_tone' => 'bg-emerald-100 text-emerald-800',
            'title_tone' => 'text-emerald-900',
            'check_tone' => 'text-emerald-600',
            'items' => [
                [
                    'title' => 'Tampil di Halaman Sponsors',
                    'text' => 'Logo dan profil merek Anda akan ditampilkan di halaman ini.',
                ],
                [
                    'title' => 'Pengakuan Permanen di Produk',
                    'text' => 'Logo dan nama merek Anda terintegrasi secara permanen di inti setiap produk digital EazZy Studio yang kami kembangkan.',
                ],
                [
                    'title' => 'Backlink Dofollow Permanen',
                    'text' => 'Setiap penempatan logo akan disertai dengan backlink Dofollow permanen ke situs web Anda.',
                ],
            ],
        ],
    ];

    private const STEPS = [
        [
            'number' => '01',
            'icon' => 'mail',
            'title' => 'Hubungi Kami',
            'text' => 'Kirimkan email kepada kami di deveazzy@gmail.com dengan subjek "Kemitraan Sponsor". Jelaskan visi Anda dan bagaimana Anda ingin berkontribusi.',
            'accent' => 'bg-sky-50 text-sky-600 ring-sky-200',
        ],
        [
            'number' => '02',
            'icon' => 'message-square',
            'title' => 'Diskusi & Kesepakatan',
            'text' => 'Tim kami akan menghubungi Anda untuk mendiskusikan detail lebih lanjut mengenai kontribusi Anda dan bagaimana kami dapat memaksimalkan pengakuan merek Anda secara permanen.',
            'accent' => 'bg-indigo-50 text-indigo-600 ring-indigo-200',
        ],
        [
            'number' => '03',
            'icon' => 'clipboard-check',
            'title' => 'Aktivasi Kemitraan Permanen',
            'text' => 'Setelah kesepakatan, merek Anda akan segera diintegrasikan ke dalam produk-produk kami, memulai kemitraan permanen yang saling menguntungkan.',
            'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-200',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-sponsors flex-1 bg-slate-50">
            <div class="container mx-auto max-w-6xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
                <?php $this->renderHero(); ?>
                <?php $this->renderStats(); ?>
                <?php /* $this->renderBenefits(); */ ?>
                <?php /* $this->renderTiers(); */ ?>
                <?php /* $this->renderSteps(); */ ?>
                <?php /* $this->renderSupporters(); */ ?>
                <?php $this->renderDonation(); ?>
                <?php $this->renderCta(); ?>
            </div>
        </main>
        <script src="/assets/vendor/splide/splide.min.js" defer></script>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <section class="ez-sponsors-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15" aria-labelledby="sponsors-title">
            <div class="ez-sponsors-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-sponsors-glow ez-sponsors-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full text-sky-500"></div>
            <div class="ez-sponsors-glow ez-sponsors-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full text-indigo-500"></div>
            <div class="ez-sponsors-glow ez-sponsors-glow-amber pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full text-amber-400"></div>

            <div class="relative z-10 px-5 py-8 sm:px-10 sm:py-12 lg:px-14">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Sponsors</span>
                </nav>

                <div class="mx-auto mt-8 flex max-w-3xl flex-col items-center text-center sm:mt-10">
                    <p class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-4 py-1.5 text-xs font-medium text-sky-200">
                        <span class="flex h-2 w-2 rounded-full bg-amber-400"></span>
                        EazZy Studio &bull; Sponsorship &amp; Donasi
                    </p>

                    <span class="mt-7 flex h-20 w-20 items-center justify-center rounded-2xl bg-sky-500/15 text-sky-300 ring-1 ring-sky-400/30">
                        <i data-lucide="handshake" class="h-10 w-10" aria-hidden="true"></i>
                    </span>

                    <h1 id="sponsors-title" class="ez-sponsors-hero-title mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">Sponsors</h1>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        Dukung misi kami dan dapatkan pengakuan permanen untuk merek Anda.
                    </p>

                    <div class="mt-8 flex w-full flex-col items-stretch gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:justify-center">
                        <a href="mailto:deveazzy@gmail.com?subject=Kemitraan%20Sponsor" class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-amber-300">
                            Jadi Mitra Sponsor <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="#dukungan" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/70 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:text-white">
                            <i data-lucide="gift" class="h-4 w-4" aria-hidden="true"></i> Dukung via Donasi
                        </a>
                        <button type="button" class="ez-sponsors-copy-btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/10 hover:text-white" data-sponsor-copy-email data-copy-value="deveazzy@gmail.com">
                            <i data-lucide="copy" class="h-4 w-4" aria-hidden="true"></i><span data-copy-label>Salin Email</span>
                        </button>
                    </div>

                    <ul class="mt-7 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-300">
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="award" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Pengakuan Permanen
                        </li>
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="link" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Backlink Dofollow
                        </li>
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                            <i data-lucide="globe" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i> Komunitas Global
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
        <section class="mt-6" aria-label="Ringkasan keuntungan sponsor">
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

    private function renderBenefits(): void
    {
        ?>
        <section class="mt-8" id="keunggulan" aria-labelledby="sponsors-benefits-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8 lg:p-10">
                <header class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Kemitraan Jangka Panjang</p>
                    <h2 id="sponsors-benefits-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Kenapa Menjadi Sponsor?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        EazZy Studio berkomitmen untuk menyediakan solusi pengembangan perangkat lunak yang inovatif dan mudah diakses bagi semua. Kami percaya pada kekuatan kolaborasi dan ingin membangun kemitraan jangka panjang dengan mereka yang memiliki visi serupa.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Jadilah bagian dari perjalanan inovasi kami dengan <strong class="rounded bg-sky-100 px-1 py-0.5 text-sky-800">menjadi mitra sponsor</strong>. Sebagai komitmen kami, merek Anda akan kami <strong class="rounded bg-sky-100 px-1 py-0.5 text-sky-800">integrasikan secara permanen di seluruh produk digital yang kami ciptakan</strong>, <strong class="rounded bg-sky-100 px-1 py-0.5 text-sky-800">memastikan visibilitas yang berkelanjutan bagi Anda</strong>.
                    </p>
                </header>

                <ul class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <?php foreach (self::BENEFITS as $benefit): ?>
                        <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl <?= self::e($benefit['accent']) ?>">
                                <i data-lucide="<?= self::e($benefit['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900 sm:text-base"><?= self::e($benefit['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600"><?= self::e($benefit['text']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
        <?php
    }

    private function renderTiers(): void
    {
        ?>
        <section class="mt-8" id="tingkat" aria-labelledby="sponsors-tiers-title">
            <header class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Tingkat Pengakuan</p>
                <h2 id="sponsors-tiers-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Tingkat Pengakuan &amp; Visibilitas</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Meskipun kontribusi Anda fleksibel, tingkat pengakuan merek Anda akan disesuaikan dengan total kontribusi, memberikan eksposur maksimal di lokasi strategis.
                </p>
            </header>

            <ul class="mt-7 grid grid-cols-1 gap-5 lg:grid-cols-3">
                <?php foreach (self::TIERS as $tier): ?>
                    <li>
                        <article class="flex h-full flex-col rounded-2xl border p-6 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg <?= self::e($tier['tone']) ?>">
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl ring-1 <?= self::e($tier['icon_tone']) ?>">
                                    <i data-lucide="<?= self::e($tier['icon']) ?>" class="h-6 w-6" aria-hidden="true"></i>
                                </span>
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold <?= self::e($tier['badge_tone']) ?>"><?= self::e($tier['badge']) ?></span>
                            </div>
                            <h3 class="mt-4 text-lg font-bold tracking-tight <?= self::e($tier['title_tone']) ?>"><?= self::e($tier['title']) ?></h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= self::e($tier['intro']) ?></p>
                            <ul class="mt-4 space-y-3 border-t border-slate-900/5 pt-4">
                                <?php foreach ($tier['items'] as $item): ?>
                                    <li class="flex items-start gap-2.5">
                                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 <?= self::e($tier['check_tone']) ?>" aria-hidden="true"></i>
                                        <span class="text-sm leading-relaxed text-slate-600"><strong class="font-semibold text-slate-900"><?= self::e($item['title']) ?>:</strong> <?= self::e($item['text']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderSteps(): void
    {
        ?>
        <section class="mt-8" id="cara" aria-labelledby="sponsors-steps-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8 lg:p-10">
                <header class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Langkah Bergabung</p>
                    <h2 id="sponsors-steps-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Cara Menjadi Sponsor</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Tertarik untuk menjalin kemitraan permanen dan mendukung misi kami? Prosesnya mudah dan transparan.
                    </p>
                </header>

                <ol class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach (self::STEPS as $step): ?>
                        <li class="relative flex h-full flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md sm:p-6">
                            <span class="flex items-center justify-between gap-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl ring-1 <?= self::e($step['accent']) ?>">
                                    <i data-lucide="<?= self::e($step['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="text-2xl font-extrabold tracking-tight text-slate-200"><?= self::e($step['number']) ?></span>
                            </span>
                            <h3 class="mt-4 text-base font-semibold text-slate-900"><?= self::e($step['title']) ?></h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                <?php if ($step['number'] === '01'): ?>
                                    Kirimkan email kepada kami di <a href="mailto:deveazzy@gmail.com" class="font-semibold text-sky-600 underline decoration-sky-300 underline-offset-2 transition-colors hover:text-sky-700">deveazzy@gmail.com</a> dengan subjek "Kemitraan Sponsor". Jelaskan visi Anda dan bagaimana Anda ingin berkontribusi.
                                <?php else: ?>
                                    <?= self::e($step['text']) ?>
                                <?php endif; ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </article>
        </section>
        <?php
    }

    private function renderSupporters(): void
    {
        ?>
        <section class="mt-8" id="pendukung" aria-labelledby="sponsors-supporters-title">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8 lg:p-10">
                <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Pendukung Saat Ini</p>
                        <h2 id="sponsors-supporters-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Mereka yang Mendukung EazZy Studio</h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                            Daftar pendukung di bawah ini dirender langsung dari data sponsor resmi situs.
                        </p>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-medium text-slate-600">
                        <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-500" aria-hidden="true"></i> Terverifikasi
                    </span>
                </header>

                <div id="sponsorShowcase" data-sponsor-showcase class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <img src="/assets/images/logo.svg" alt="EazZy Studio Logo" width="56" height="56" class="h-14 w-14 rounded-xl bg-white object-contain p-1.5 shadow-sm" loading="lazy">
                        <span class="min-w-0">
                            <span class="block text-base font-semibold text-slate-900">EazZy Studio</span>
                            <span class="mt-1 block text-xs leading-relaxed text-slate-500">Merancang dan membangun solusi digital yang powerful,</span>
                        </span>
                    </article>
                </div>
            </article>
        </section>
        <?php
    }

    private function renderDonation(): void
    {
        ?>
        <section class="mt-8" id="dukungan" aria-labelledby="sponsors-donation-title">
            <header class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Dukung Karya Kami</p>
                <h2 id="sponsors-donation-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dukung Lewat Donasi</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Dukung karya yang bermanfaat. Setiap donasi &mdash; sekecil apa pun &mdash; membantu kami terus membangun produk gratis yang berkualitas, terbuka, dan bermanfaat untuk banyak orang. Tanpa dukungan Anda, inovasi ini tidak bisa berjalan.
                </p>
            </header>

            <div class="ez-sponsors-accordion accordion-container mt-7" data-accordion-group="sponsor-details">
                <div class="accordion-item overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <h3>
                        <button type="button" id="sponsorDonationHeader" class="accordion-header flex w-full items-center justify-between gap-3 p-5 text-left transition-colors duration-200 hover:bg-slate-50 sm:p-6" aria-expanded="false" aria-controls="sponsorDonationPanel">
                            <span class="flex min-w-0 items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                                    <i data-lucide="gift" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-base font-bold text-slate-900 sm:text-lg">Dukungan Melalui Donasi</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Saweria, Trakteer, dan PayPal</span>
                                </span>
                            </span>
                            <i data-lucide="chevron-down" class="ez-sponsors-chevron lucide-chevron-down h-5 w-5 shrink-0 rotate-0 text-slate-500 transition-transform duration-200" aria-hidden="true"></i>
                        </button>
                    </h3>

                    <div id="sponsorDonationPanel" class="accordion-content hidden border-t border-slate-200 p-5 sm:p-6" role="region" aria-labelledby="sponsorDonationHeader">
                        <p class="max-w-3xl text-sm leading-relaxed text-slate-600">
                            Pilih platform donasi yang paling nyaman untuk Anda. Setiap kontribusi membantu kami terus menghadirkan produk digital gratis yang berkualitas.
                        </p>

                        <ul class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <li class="flex h-full flex-col rounded-2xl border border-red-200 bg-red-50 p-5">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                        <i data-lucide="coffee" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-sm font-bold text-red-900">Saweria</span>
                                </span>
                                <p class="mt-3 text-sm leading-relaxed text-red-900/70">Dukung melalui platform donasi online Saweria dengan proses mudah dan cepat.</p>
                                <a href="https://saweria.co/eazzyproject" target="_blank" rel="noopener noreferrer" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-red-700 transition-colors hover:text-red-900">
                                    Dukung via Saweria <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="flex h-full flex-col rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                        <i data-lucide="gift" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-sm font-bold text-emerald-900">Trakteer</span>
                                </span>
                                <p class="mt-3 text-sm leading-relaxed text-emerald-900/70">Traktir kreator di Trakteer untuk mendukung pengembangan produk gratis.</p>
                                <a href="https://trakteer.id/eazzyproject/tip" target="_blank" rel="noopener noreferrer" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-emerald-700 transition-colors hover:text-emerald-900">
                                    Traktir di Trakteer <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="flex h-full flex-col rounded-2xl border border-sky-200 bg-sky-50 p-5">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                                        <i data-lucide="dollar-sign" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-sm font-bold text-sky-900">PayPal</span>
                                </span>
                                <p class="mt-3 text-sm leading-relaxed text-sky-900/70">Donasi juga dapat dikirimkan melalui PayPal ke alamat email atau tautan berikut:</p>
                                <ul class="mt-3 space-y-1 text-xs text-sky-900/80">
                                    <li><strong>Email:</strong> <a href="mailto:deveazzy@gmail.com" class="font-semibold text-sky-700 underline decoration-sky-300 underline-offset-2 hover:text-sky-900">deveazzy@gmail.com</a></li>
                                    <li><strong>Tautan:</strong> <a href="https://www.paypal.me/eazzyproject" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-700 underline decoration-sky-300 underline-offset-2 hover:text-sky-900">paypal.me/eazzyproject</a></li>
                                </ul>
                                <a href="https://www.paypal.me/eazzyproject" target="_blank" rel="noopener noreferrer" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-sky-700 transition-colors hover:text-sky-900">
                                    Buka PayPal <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderCta(): void
    {
        ?>
        <section class="mt-8" aria-labelledby="sponsors-cta-title">
            <article class="relative overflow-hidden rounded-[2rem] border border-indigo-400/20 bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-6 text-white shadow-xl shadow-indigo-900/15 sm:p-8 lg:p-10">
                <div class="ez-sponsors-grid pointer-events-none absolute inset-0 opacity-15"></div>
                <div class="relative z-10 flex flex-col items-start gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Jadi Bagian dari Perjalanan</p>
                        <h2 id="sponsors-cta-title" class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Siap Menjadi Mitra Sponsor Kami?</h2>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100 sm:text-base">
                            Hubungi kami untuk mendiskusikan kemitraan permanen, atau dukung misi kami melalui donasi.
                        </p>
                    </div>
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap lg:shrink-0">
                        <a href="mailto:deveazzy@gmail.com?subject=Kemitraan%20Sponsor" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 shadow-lg shadow-indigo-950/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-50">
                            <i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i> Hubungi Kami
                        </a>
                        <a href="#dukungan" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/20">
                            <i data-lucide="gift" class="h-4 w-4" aria-hidden="true"></i> Dukung via Donasi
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

(new SponsorsPage())->render();
?>
