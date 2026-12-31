<?php
declare(strict_types=1);

/**
 * Starter halaman Login EazZy UI.
 * Acuan live: /login (pages/content/advanced-page/login.php).
 * Root: ez-login, prefix: ez-lg-.
 * CSS halaman: build Tailwind lalu scope ke .ez-login.
 * JS halaman: templates/app.js atau js/advanced-js/login.js pola validasi.
 */
final class LoginStarterPage
{
    private const FEATURES = [
        ['icon' => 'shield-check', 'tone' => 'blue', 'title' => 'Validasi Email:', 'text' => 'Menggunakan input email dengan autocomplete dan aria-describedby.'],
        ['icon' => 'eye', 'tone' => 'indigo', 'title' => 'Toggle Sandi:', 'text' => 'Tombol tampilkan/sembunyikan sandi dengan aria-pressed.'],
        ['icon' => 'key-round', 'tone' => 'emerald', 'title' => 'Ingat Saya:', 'text' => 'Checkbox untuk menyimpan sesi login pengguna.'],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-login flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-lg-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php $this->renderFeatures(); ?>
                    <?php $this->renderLoginPanel(); ?>
                </div>
            </div>
        </main>
        <?php
    }

    private function renderHero(): void
    {
        ?>
        <header class="ez-lg-hero relative overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-950 text-white shadow-2xl shadow-slate-900/15">
            <div class="ez-lg-hero-grid pointer-events-none absolute inset-0 opacity-25"></div>
            <div class="ez-lg-glow-blue pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full"></div>
            <div class="ez-lg-glow-indigo pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full"></div>
            <div class="ez-lg-glow-cyan pointer-events-none absolute right-1/3 top-0 h-56 w-56 rounded-full"></div>

            <div class="relative z-10 px-6 py-9 sm:px-10 md:py-12 lg:px-12">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <a href="/" class="transition-colors hover:text-white">Beranda</a>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Halaman</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span class="text-slate-200">Login Akun</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI &bull; Halaman Login
                        </p>
                        <div class="mt-5 flex items-start gap-4">
                            <span class="ez-lg-hero-icon hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-500/20 text-blue-300 ring-1 ring-blue-400/30 sm:flex">
                                <i data-lucide="log-in" class="h-7 w-7" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                    <span class="ez-lg-gradient-text">Login Akun</span>
                                </h1>
                                <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                                    Masuk ke akun Anda dengan email dan password.
                                </p>
                            </div>
                        </div>
                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="lock" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Form Aman
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="moon-star" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Mode Gelap
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }

    private function renderFeatures(): void
    {
        ?>
        <section id="fitur" aria-labelledby="heading-fitur" class="scroll-mt-28">
            <div class="ez-lg-section-head">
                <h2 id="heading-fitur" class="ez-lg-section-title">Fitur Login</h2>
                <span class="ez-lg-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-lg-section-desc mt-3">Komponen formulir login yang siap dihubungkan ke backend.</p>
            <ul class="ez-lg-features mt-5">
                <?php foreach (self::FEATURES as $feature): ?>
                    <li class="ez-lg-feature">
                        <span class="ez-lg-feature-icon ez-lg-feature-icon--<?= self::e($feature['tone']) ?>">
                            <i data-lucide="<?= self::e($feature['icon']) ?>" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="ez-lg-feature-title"><?= self::e($feature['title']) ?></h3>
                        <p class="ez-lg-feature-text"><?= self::e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }

    private function renderLoginPanel(): void
    {
        ?>
        <section id="login" aria-labelledby="heading-login" class="scroll-mt-28">
            <div class="ez-lg-panel rounded-3xl border border-slate-200 bg-white shadow-xl">
                <div class="ez-lg-panel-head border-b border-slate-200 p-5 sm:p-6">
                    <div class="ez-lg-section-head">
                        <h2 id="heading-login" class="ez-lg-section-title">Masuk ke Akun Anda</h2>
                        <span class="ez-lg-section-line" aria-hidden="true"></span>
                    </div>
                    <p class="ez-lg-section-desc mt-3">
                        Masuk ke akun Anda dengan email dan password.
                    </p>
                </div>

                <div class="ez-lg-panel-body p-5 sm:p-6">
                    <section class="ez-lg-auth flex flex-col overflow-hidden rounded-lg border border-gray-200 shadow-sm md:flex-row">
                        <div class="ez-lg-form-col flex w-full items-center justify-center bg-white p-6 sm:p-8 md:w-1/2 lg:p-10">
                            <div class="w-full max-w-md">
                                <form id="login-form" class="ez-lg-form space-y-6" novalidate>
                                    <div class="ez-lg-field">
                                        <label for="email" class="ez-lg-label mb-1 block text-sm font-medium text-gray-700">Email</label>
                                        <div class="ez-lg-input-row flex items-center space-x-2">
                                            <input type="email" id="email" name="email" required autocomplete="email"
                                                aria-describedby="emailFeedback"
                                                class="ez-lg-input w-11/12 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <div id="emailIcon" class="ez-lg-icon flex w-1/12 flex-shrink-0 items-center justify-center" aria-hidden="true"></div>
                                        </div>
                                        <p id="emailFeedback" class="ez-lg-feedback mt-1 text-xs italic leading-tight" aria-live="polite"></p>
                                    </div>

                                    <div class="ez-lg-field">
                                        <label for="password" class="ez-lg-label mb-1 block text-sm font-medium text-gray-700">Password</label>
                                        <div class="ez-lg-input-row flex items-center space-x-2">
                                            <div class="relative w-11/12">
                                                <input type="password" id="password" name="password" required autocomplete="current-password"
                                                    aria-describedby="passwordFeedback"
                                                    class="ez-lg-input ez-lg-input--password w-full rounded-lg border border-gray-300 px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <button type="button" id="password-toggle-btn" class="ez-lg-toggle-btn absolute right-0 top-1/2 -translate-y-1/2 p-2 text-gray-500 hover:text-blue-600"
                                                    aria-label="Tampilkan sandi" aria-pressed="false">
                                                    <i data-lucide="eye" class="h-5 w-5" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div id="passwordIcon" class="ez-lg-icon flex w-1/12 flex-shrink-0 items-center justify-center" aria-hidden="true"></div>
                                        </div>
                                        <p id="passwordFeedback" class="ez-lg-feedback mt-1 text-xs italic leading-tight" aria-live="polite"></p>
                                    </div>

                                    <div class="ez-lg-row flex items-center justify-between text-sm">
                                        <div class="flex items-center">
                                            <input id="remember-me" name="remember-me" type="checkbox" class="ez-lg-checkbox h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <label for="remember-me" class="ez-lg-check-label ml-2 block text-gray-900">Ingat Saya</label>
                                        </div>
                                        <a href="#" class="ez-lg-link font-medium text-blue-600 hover:text-blue-500">Lupa Password?</a>
                                    </div>

                                    <button type="submit" class="ez-lg-btn ez-lg-btn-primary w-full rounded-lg bg-blue-600 px-4 py-3 text-lg font-bold text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                        Login
                                    </button>
                                    <p id="login-status" role="status" aria-live="polite" class="text-xs text-slate-500"></p>

                                    <div class="ez-lg-divider relative my-6 flex items-center justify-center">
                                        <div class="absolute inset-0 flex items-center">
                                            <div class="ez-lg-divider-line w-full border-t border-gray-300"></div>
                                        </div>
                                        <div class="ez-lg-divider-text relative bg-white px-4 text-sm text-gray-500">Atau</div>
                                    </div>
                                </form>

                                <p class="ez-lg-register mt-8 text-center text-sm text-gray-600">
                                    Belum punya akun? <a href="#" class="ez-lg-link font-medium text-blue-600 hover:text-blue-500">Daftar Sekarang</a>
                                </p>
                            </div>
                        </div>

                        <div class="ez-lg-promo hidden w-full items-center justify-center bg-blue-600 p-8 text-center text-white md:flex md:w-1/2 lg:p-10">
                            <div class="max-w-md">
                                <h2 class="ez-lg-promo-title mb-4 text-3xl font-bold leading-tight md:text-4xl">EazZy UI</h2>
                                <p class="ez-lg-promo-text mb-6 text-base opacity-90 md:text-lg">
                                    Platform aset antarmuka pengguna modern untuk pengembangan web cepat.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
        <?php
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

(new LoginStarterPage())->render();
