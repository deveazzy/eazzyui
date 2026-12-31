<?php
/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */
final class FormWizardPage
{
    private const FEATURES = [
        [
            'icon' => 'list-ordered',
            'tone' => 'blue',
            'title' => 'Tiga Langkah Terstruktur:',
            'text' => 'Informasi pribadi, preferensi akun, lalu konfirmasi dan selesai.',
        ],
        [
            'icon' => 'layout-list',
            'tone' => 'indigo',
            'title' => 'Tab per Langkah:',
            'text' => 'Setiap langkah memiliki tab terpisah untuk Data Dasar/Alamat, Pengaturan Umum/Notifikasi, serta Ringkasan/Persetujuan.',
        ],
        [
            'icon' => 'shield-check',
            'tone' => 'amber',
            'title' => 'Validasi Bidang Wajib:',
            'text' => 'Bidang wajib diperiksa sebelum berpindah tab atau langkah dengan pesan kesalahan yang jelas.',
        ],
        [
            'icon' => 'clipboard-check',
            'tone' => 'emerald',
            'title' => 'Ringkasan Otomatis:',
            'text' => 'Ringkasan informasi Anda diperbarui otomatis dari data yang telah diisi.',
        ],
        [
            'icon' => 'bell-ring',
            'tone' => 'sky',
            'title' => 'Notifikasi PNotify:',
            'text' => 'PNotify menampilkan notifikasi kesalahan validasi dan keberhasilan pengiriman formulir.',
        ],
        [
            'icon' => 'rotate-ccw',
            'tone' => 'rose',
            'title' => 'Reset Setelah Selesai:',
            'text' => 'Setelah formulir selesai, semua bidang dikosongkan dan wizard kembali ke langkah pertama.',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-form-wizard flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-fw-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderWizardSection();
                    ?>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-fw-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-fw-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-fw-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-fw-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-fw-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Wizard Formulir</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Formulir &bull; Wizard Multi-Langkah
                        </p>

                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-fw-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="send" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-fw-gradient-text">Formulir Wizard Multi-Langkah</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Panduan langkah demi langkah untuk mengisi informasi Anda.
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Isi data pribadi dan preferensi akun melalui tiga langkah terstruktur dengan tab, validasi, ringkasan otomatis, serta notifikasi PNotify.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="list-ordered" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> 3 Langkah
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="layout-list" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> 6 Tab Formulir
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="bell-ring" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Notifikasi PNotify
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#wizard" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Mulai Mengisi
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition-colors hover:bg-white/10">
                                <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i> Fitur Halaman
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeaturesSection(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-fw-section-head">
                <h2 id="heading-fitur" class="ez-fw-section-title">Fitur Wizard</h2>
                <span class="ez-fw-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-fw-section-desc mt-3">
                Ikuti langkah demi langkah untuk mengisi data pribadi, preferensi akun, dan konfirmasi sebelum formulir dikirim.
            </p>

            <ul class="ez-fw-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-fw-feature">
                        <span class="ez-fw-feature-icon ez-fw-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-fw-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-fw-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderWizardSection(): void
    {
        ?>
        <section id="wizard" aria-labelledby="heading-wizard" class="scroll-mt-28">
            <div class="ez-fw-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-fw-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-fw-section-head">
                        <h2 id="heading-wizard" class="ez-fw-section-title">Wizard Multi-Langkah</h2>
                        <span class="ez-fw-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-fw-section-desc mt-3">
                        Panduan langkah demi langkah untuk mengisi informasi Anda.
                    </p>
                </div>

                <div class="ez-fw-panel-body p-5 sm:p-6">
                    <div id="formWizard" class="ez-fw-wizard space-y-5">
                        <?php
                        $this->renderStepOne();
                        $this->renderStepTwo();
                        $this->renderStepThree();
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    private function renderStepOne(): void
    {
        ?>
        <div class="accordion-item ez-fw-step bg-white rounded-2xl border border-slate-200 overflow-hidden active" data-step="1">
            <button type="button" class="accordion-header ez-fw-step-header flex justify-between items-center w-full text-left" aria-expanded="true" aria-controls="step1-content">
                <span class="ez-fw-step-heading">
                    <span class="ez-fw-step-number">1</span>
                    <span>1. Informasi Pribadi</span>
                </span>
                <i data-lucide="chevron-down" class="ez-fw-chevron h-5 w-5 shrink-0" aria-hidden="true"></i>
            </button>
            <div id="step1-content" class="accordion-content ez-fw-step-content">
                <div class="ez-fw-step-body flex flex-col md:flex-row">
                    <nav class="ez-fw-tabs flex flex-row md:flex-col" aria-label="Tabs" data-tab-group="step1">
                        <button type="button" class="tab-button ez-fw-tab active group flex items-center text-left" data-tab-target="#step1-tab1">
                            <i data-lucide="user" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Data Dasar</span>
                        </button>
                        <button type="button" class="tab-button ez-fw-tab group flex items-center text-left" data-tab-target="#step1-tab2">
                            <i data-lucide="map-pin" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Alamat</span>
                        </button>
                    </nav>
                    <div class="ez-fw-step-main flex-1 flex flex-col">
                        <div class="ez-fw-tab-panels grow" data-tab-group="step1">
                            <div id="step1-tab1" class="tab-panel ez-fw-tab-panel active">
                                <h3 class="ez-fw-panel-title">Detail Data Dasar</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="ez-fw-field">
                                        <label for="nama-depan" class="ez-fw-label">Nama Depan <span class="ez-fw-required">*</span></label>
                                        <input type="text" name="nama-depan" id="nama-depan" class="ez-fw-input" placeholder="John" required>
                                        <p class="ez-fw-feedback hidden" data-validation-feedback="nama-depan" data-no-translate></p>
                                    </div>
                                    <div class="ez-fw-field">
                                        <label for="nama-belakang" class="ez-fw-label">Nama Belakang</label>
                                        <input type="text" name="nama-belakang" id="nama-belakang" class="ez-fw-input" placeholder="Doe">
                                    </div>
                                    <div class="ez-fw-field md:col-span-2">
                                        <label for="email" class="ez-fw-label">Alamat Email <span class="ez-fw-required">*</span></label>
                                        <input type="email" name="email" id="email" class="ez-fw-input" placeholder="anda@contoh.com" required>
                                        <p class="ez-fw-feedback hidden" data-validation-feedback="email" data-no-translate></p>
                                    </div>
                                </div>
                            </div>
                            <div id="step1-tab2" class="tab-panel ez-fw-tab-panel">
                                <h3 class="ez-fw-panel-title">Detail Alamat</h3>
                                <div class="space-y-5">
                                    <div class="ez-fw-field">
                                        <label for="alamat-jalan" class="ez-fw-label">Alamat Jalan <span class="ez-fw-required">*</span></label>
                                        <input type="text" name="alamat-jalan" id="alamat-jalan" class="ez-fw-input" placeholder="Jl. Contoh No. 123" required>
                                        <p class="ez-fw-feedback hidden" data-validation-feedback="alamat-jalan" data-no-translate></p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div class="ez-fw-field">
                                            <label for="kota" class="ez-fw-label">Kota <span class="ez-fw-required">*</span></label>
                                            <input type="text" name="kota" id="kota" class="ez-fw-input" placeholder="Bandung" required>
                                            <p class="ez-fw-feedback hidden" data-validation-feedback="kota" data-no-translate></p>
                                        </div>
                                        <div class="ez-fw-field">
                                            <label for="kode-pos" class="ez-fw-label">Kode Pos</label>
                                            <input type="text" name="kode-pos" id="kode-pos" class="ez-fw-input" placeholder="40xxx">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ez-fw-actions footer-actions">
                            <button type="button" class="btn-previous ez-fw-btn ez-fw-btn-ghost" disabled>
                                <i data-lucide="chevron-left" class="h-5 w-5" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn-next ez-fw-btn ez-fw-btn-primary">
                                Selanjutnya <i data-lucide="chevron-right" class="h-5 w-5" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    private function renderStepTwo(): void
    {
        ?>
        <div class="accordion-item ez-fw-step bg-white rounded-2xl border border-slate-200 overflow-hidden" data-step="2">
            <button type="button" class="accordion-header ez-fw-step-header flex justify-between items-center w-full text-left" aria-expanded="false" aria-controls="step2-content">
                <span class="ez-fw-step-heading">
                    <span class="ez-fw-step-number">2</span>
                    <span>2. Preferensi Akun</span>
                </span>
                <i data-lucide="chevron-down" class="ez-fw-chevron h-5 w-5 shrink-0" aria-hidden="true"></i>
            </button>
            <div id="step2-content" class="accordion-content ez-fw-step-content hidden">
                <div class="ez-fw-step-body flex flex-col md:flex-row">
                    <nav class="ez-fw-tabs flex flex-row md:flex-col" aria-label="Tabs" data-tab-group="step2">
                        <button type="button" class="tab-button ez-fw-tab active group flex items-center text-left" data-tab-target="#step2-tab1">
                            <i data-lucide="settings" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Pengaturan Umum</span>
                        </button>
                        <button type="button" class="tab-button ez-fw-tab group flex items-center text-left" data-tab-target="#step2-tab2">
                            <i data-lucide="bell" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Notifikasi</span>
                        </button>
                    </nav>
                    <div class="ez-fw-step-main flex-1 flex flex-col">
                        <div class="ez-fw-tab-panels grow" data-tab-group="step2">
                            <div id="step2-tab1" class="tab-panel ez-fw-tab-panel active">
                                <h3 class="ez-fw-panel-title">Pengaturan Akun Umum</h3>
                                <div class="space-y-5">
                                    <div class="ez-fw-field">
                                        <label for="bahasa-preferensi" class="ez-fw-label">Bahasa Preferensi <span class="ez-fw-required">*</span></label>
                                        <select id="bahasa-preferensi" name="bahasa-preferensi" class="ez-fw-input ez-fw-select" required>
                                            <option value="">Pilih Bahasa</option>
                                            <option value="id">Bahasa Indonesia</option>
                                            <option value="en">English</option>
                                        </select>
                                        <p class="ez-fw-feedback hidden" data-validation-feedback="bahasa-preferensi" data-no-translate></p>
                                    </div>
                                    <div class="ez-fw-field">
                                        <label for="zona-waktu" class="ez-fw-label">Zona Waktu</label>
                                        <input type="text" name="zona-waktu" id="zona-waktu" class="ez-fw-input" placeholder="Asia/Jakarta">
                                    </div>
                                </div>
                            </div>
                            <div id="step2-tab2" class="tab-panel ez-fw-tab-panel">
                                <h3 class="ez-fw-panel-title">Pengaturan Notifikasi</h3>
                                <div class="space-y-4">
                                    <label for="toggle-email-notif" class="ez-fw-toggle flex items-center cursor-pointer">
                                        <span class="ez-fw-toggle-label">Notifikasi Email</span>
                                        <span class="ez-fw-switch relative">
                                            <input type="checkbox" id="toggle-email-notif" name="email_notifications" class="ez-fw-switch-input sr-only peer" checked>
                                            <span class="ez-fw-switch-track block" aria-hidden="true"></span>
                                            <span class="ez-fw-switch-thumb absolute" aria-hidden="true"></span>
                                        </span>
                                    </label>
                                    <label for="toggle-sms-notif" class="ez-fw-toggle flex items-center cursor-pointer">
                                        <span class="ez-fw-toggle-label">Notifikasi SMS</span>
                                        <span class="ez-fw-switch relative">
                                            <input type="checkbox" id="toggle-sms-notif" name="sms_notifications" class="ez-fw-switch-input sr-only peer">
                                            <span class="ez-fw-switch-track block" aria-hidden="true"></span>
                                            <span class="ez-fw-switch-thumb absolute" aria-hidden="true"></span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="ez-fw-actions footer-actions">
                            <button type="button" class="btn-previous ez-fw-btn ez-fw-btn-ghost" disabled>
                                <i data-lucide="chevron-left" class="h-5 w-5" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn-next ez-fw-btn ez-fw-btn-primary">
                                Selanjutnya <i data-lucide="chevron-right" class="h-5 w-5" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    private function renderStepThree(): void
    {
        ?>
        <div class="accordion-item ez-fw-step bg-white rounded-2xl border border-slate-200 overflow-hidden" data-step="3">
            <button type="button" class="accordion-header ez-fw-step-header flex justify-between items-center w-full text-left" aria-expanded="false" aria-controls="step3-content">
                <span class="ez-fw-step-heading">
                    <span class="ez-fw-step-number">3</span>
                    <span>3. Konfirmasi &amp; Selesai</span>
                </span>
                <i data-lucide="chevron-down" class="ez-fw-chevron h-5 w-5 shrink-0" aria-hidden="true"></i>
            </button>
            <div id="step3-content" class="accordion-content ez-fw-step-content hidden">
                <div class="ez-fw-step-body flex flex-col md:flex-row">
                    <nav class="ez-fw-tabs flex flex-row md:flex-col" aria-label="Tabs" data-tab-group="step3">
                        <button type="button" class="tab-button ez-fw-tab active group flex items-center text-left" data-tab-target="#step3-tab1">
                            <i data-lucide="clipboard-check" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Ringkasan</span>
                        </button>
                        <button type="button" class="tab-button ez-fw-tab group flex items-center text-left" data-tab-target="#step3-tab2">
                            <i data-lucide="check-circle" class="ez-fw-tab-icon h-5 w-5" aria-hidden="true"></i><span>Persetujuan</span>
                        </button>
                    </nav>
                    <div class="ez-fw-step-main flex-1 flex flex-col">
                        <div class="ez-fw-tab-panels grow" data-tab-group="step3">
                            <div id="step3-tab1" class="tab-panel ez-fw-tab-panel active">
                                <h3 class="ez-fw-panel-title">Ringkasan Informasi Anda</h3>
                                <div class="ez-fw-summary space-y-3">
                                    <p><strong>Nama Lengkap:</strong> <span id="summary-nama-lengkap" data-no-translate></span></p>
                                    <p><strong>Email:</strong> <span id="summary-email" data-no-translate></span></p>
                                    <p><strong>Alamat:</strong> <span id="summary-alamat" data-no-translate></span></p>
                                    <p><strong>Kota:</strong> <span id="summary-kota" data-no-translate></span></p>
                                    <p><strong>Bahasa Preferensi:</strong> <span id="summary-bahasa" data-no-translate></span></p>
                                    <p><strong>Notifikasi Email:</strong> <span id="summary-email-notif" data-no-translate></span></p>
                                    <p><strong>Notifikasi SMS:</strong> <span id="summary-sms-notif" data-no-translate></span></p>
                                </div>
                            </div>
                            <div id="step3-tab2" class="tab-panel ez-fw-tab-panel">
                                <h3 class="ez-fw-panel-title">Persetujuan Syarat &amp; Ketentuan</h3>
                                <div class="space-y-4">
                                    <p class="ez-fw-agreement-text">
                                        Dengan menekan tombol "Selesai", Anda menyetujui semua Syarat dan Ketentuan serta Kebijakan Privasi kami. Pastikan semua informasi yang Anda berikan adalah benar dan akurat.
                                    </p>
                                    <label for="agree-terms" class="ez-fw-agree flex items-center cursor-pointer">
                                        <input type="checkbox" id="agree-terms" name="agree-terms" class="ez-fw-checkbox" required>
                                        <span>Saya menyetujui Syarat &amp; Ketentuan <span class="ez-fw-required">*</span></span>
                                    </label>
                                    <p class="ez-fw-feedback hidden" data-validation-feedback="agree-terms" data-no-translate></p>
                                </div>
                            </div>
                        </div>
                        <div class="ez-fw-actions footer-actions">
                            <button type="button" class="btn-previous ez-fw-btn ez-fw-btn-ghost">
                                <i data-lucide="chevron-left" class="h-5 w-5" aria-hidden="true"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn-next-summary ez-fw-btn ez-fw-btn-primary">
                                Selanjutnya <i data-lucide="chevron-right" class="h-5 w-5" aria-hidden="true"></i>
                            </button>
                            <button type="submit" class="btn-submit-final ez-fw-btn ez-fw-btn-success hidden">
                                Selesai <i data-lucide="check" class="h-5 w-5" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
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

(new FormWizardPage())->render();
