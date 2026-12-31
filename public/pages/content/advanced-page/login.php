<?php
/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */
final class LoginPage
{
    private const FEATURES = [
        [
            'icon' => 'mail-check',
            'tone' => 'sky',
            'title' => 'Validasi Email Real-time:',
            'text' => 'Email diperiksa saat blur dan input dengan pesan kesalahan yang jelas.',
        ],
        [
            'icon' => 'key-round',
            'tone' => 'blue',
            'title' => 'Validasi Password:',
            'text' => 'Password wajib diisi dan minimal 6 karakter sebelum formulir dikirim.',
        ],
        [
            'icon' => 'eye',
            'tone' => 'indigo',
            'title' => 'Tampilkan Sandi:',
            'text' => 'Tombol mata mengganti visibilitas password tanpa memuat ulang halaman.',
        ],
        [
            'icon' => 'badge-check',
            'tone' => 'emerald',
            'title' => 'Umpan Balik Visual:',
            'text' => 'Border dan ikon centang atau silang menunjukkan status validasi setiap bidang.',
        ],
        [
            'icon' => 'share-2',
            'tone' => 'amber',
            'title' => 'Metode Alternatif:',
            'text' => 'Login juga tersedia melalui Google dan Facebook.',
        ],
        [
            'icon' => 'bell-ring',
            'tone' => 'rose',
            'title' => 'Notifikasi PNotify:',
            'text' => 'PNotify menampilkan notifikasi login berhasil atau gagal.',
        ],
    ];

    public function render(): void
    {
        ?>
        <main class="ez-login flex-1 container mx-auto p-4 md:p-8 lg:p-10">
            <div class="ez-lg-shell mx-auto max-w-7xl">
                <?php $this->renderHero(); ?>

                <div class="mt-8 space-y-8 lg:mt-10 lg:space-y-10">
                    <?php
                    $this->renderFeaturesSection();
                    $this->renderLoginSection();
                    ?>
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
                    <span class="text-slate-200">Login</span>
                </nav>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-400/10 px-4 py-1.5 text-xs font-medium text-blue-200">
                            <span class="flex h-2 w-2 rounded-full bg-blue-400"></span>
                            EazZy UI Akun &bull; Login Aman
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
                                    Masuk ke akun Anda dengan email dan password, atau gunakan metode login alternatif yang tersedia.
                                </p>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                                    Platform terdepan untuk aset antarmuka pengguna modern dan pengembangan web cepat. Temukan komponen yang Anda butuhkan untuk membangun aplikasi luar biasa.
                                </p>
                            </div>
                        </div>

                        <ul class="mt-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="mail" class="h-3.5 w-3.5 text-blue-300" aria-hidden="true"></i> Email &amp; Password
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="shield-check" class="h-3.5 w-3.5 text-indigo-300" aria-hidden="true"></i> Validasi Real-time
                            </li>
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                                <i data-lucide="bell-ring" class="h-3.5 w-3.5 text-emerald-300" aria-hidden="true"></i> Notifikasi PNotify
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#login" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-colors hover:bg-blue-400">
                                <i data-lucide="arrow-down" class="h-4 w-4" aria-hidden="true"></i> Masuk Sekarang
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
            <div class="ez-lg-section-head">
                <h2 id="heading-fitur" class="ez-lg-section-title">Fitur Login</h2>
                <span class="ez-lg-section-line" aria-hidden="true"></span>
            </div>
            <p class="ez-lg-section-desc mt-3">
                Gunakan email dan password Anda untuk masuk, atau pilih metode login alternatif di bawah ini.
            </p>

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

    private function renderLoginSection(): void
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
                        Masuk ke akun Anda dengan email dan password, atau gunakan metode login alternatif yang tersedia.
                    </p>
                </div>

                <div class="ez-lg-panel-body p-5 sm:p-6">
                    <section class="ez-lg-auth flex flex-col md:flex-row border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <div class="ez-lg-form-col w-full md:w-1/2 flex items-center justify-center bg-white p-6 sm:p-8 lg:p-10">
                        <div class="max-w-md w-full">
                            <form id="login-form" class="ez-lg-form space-y-6">
                                <div class="ez-lg-field">
                                    <label for="email" class="ez-lg-label block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <div class="ez-lg-input-row flex items-center space-x-2">
                                        <input type="email" id="email" name="email" required autocomplete="email"
                                               aria-describedby="emailFeedback"
                                               class="ez-lg-input w-11/12 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <div id="emailIcon" class="ez-lg-icon flex-shrink-0 w-1/12 flex justify-center items-center" aria-hidden="true"></div>
                                    </div>
                                    <p id="emailFeedback" class="ez-lg-feedback text-xs italic mt-1 leading-tight" aria-live="polite" data-no-translate></p>
                                </div>

                                <div class="ez-lg-field">
                                    <label for="password" class="ez-lg-label block text-sm font-medium text-gray-700 mb-1">Password</label>
                                    <div class="ez-lg-input-row flex items-center space-x-2">
                                        <div class="relative w-11/12">
                                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                                   aria-describedby="passwordFeedback"
                                                   class="ez-lg-input ez-lg-input--password w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10">
                                            <button type="button" id="password-toggle-btn" class="ez-lg-toggle-btn absolute top-1/2 right-0 -translate-y-1/2 p-2 text-gray-500 hover:text-blue-600"
                                                    aria-label="Tampilkan sandi" aria-pressed="false" data-no-translate>
                                                <i data-lucide="eye" class="w-5 h-5"></i>
                                            </button>
                                        </div>
                                        <div id="passwordIcon" class="ez-lg-icon flex-shrink-0 w-1/12 flex justify-center items-center" aria-hidden="true"></div>
                                    </div>
                                    <p id="passwordFeedback" class="ez-lg-feedback text-xs italic mt-1 leading-tight" aria-live="polite" data-no-translate></p>
                                </div>

                                <div class="ez-lg-row flex items-center justify-between text-sm">
                                    <div class="flex items-center">
                                        <input id="remember-me" name="remember-me" type="checkbox" class="ez-lg-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="remember-me" class="ez-lg-check-label ml-2 block text-gray-900">Ingat Saya</label>
                                    </div>
                                    <a href="#" class="ez-lg-link font-medium text-blue-600 hover:text-blue-500">Lupa Password?</a>
                                </div>

                                <button type="submit" class="ez-lg-btn ez-lg-btn-primary w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg text-lg hover:bg-blue-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    Login
                                </button>

                                <div class="ez-lg-divider relative flex items-center justify-center my-6">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="ez-lg-divider-line w-full border-t border-gray-300"></div>
                                    </div>
                                    <div class="ez-lg-divider-text relative bg-white px-4 text-sm text-gray-500">
                                        Atau
                                    </div>
                                </div>

                                <div class="ez-lg-social space-y-4">
                                    <button type="button" class="ez-lg-btn ez-lg-btn-social w-full flex items-center justify-center gap-2 p-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                        <div class="gsi-material-button-content-wrapper flex items-center gap-2">
                                            <div class="gsi-material-button-icon">
                                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" xmlns:xlink="http://www.w3.org/1999/xlink" style="display: block; width: 20px; height: 20px;">
                                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                                                    <path fill="none" d="M0 0h48v48H0z"></path>
                                                </svg>
                                            </div>
                                            <span class="gsi-material-button-contents">Login dengan Google</span>
                                            <span style="display: none;">Login dengan Google</span>
                                        </div>
                                    </button>
                                    <button type="button" class="ez-lg-btn ez-lg-btn-facebook w-full flex items-center justify-center gap-2 p-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors duration-200">
                                        <i data-lucide="facebook" class="w-5 h-5"></i> Login dengan Facebook
                                    </button>
                                </div>
                            </form>

                            <p class="ez-lg-register mt-8 text-center text-sm text-gray-600">
                                Belum punya akun? <a href="#" class="ez-lg-link font-medium text-blue-600 hover:text-blue-500">Daftar Sekarang</a>
                            </p>
                        </div>
                    </div>

                    <div class="ez-lg-promo w-full md:w-1/2 hidden md:flex items-center justify-center bg-blue-600 text-white p-8 lg:p-10 text-center">
                        <div class="max-w-md">
                            <h2 class="ez-lg-promo-title text-3xl md:text-4xl font-bold mb-4 leading-tight">EazZy UI</h2>
                            <p class="ez-lg-promo-text text-base md:text-lg opacity-90 mb-6">
                                Platform terdepan untuk aset antarmuka pengguna modern dan pengembangan web cepat. Temukan komponen yang Anda butuhkan untuk membangun aplikasi luar biasa.
                            </p>
                            <img src="https://placehold.co/400x300/4a90e2/ffffff?text=EazZy+UI" alt="Welcome illustration" class="ez-lg-promo-img mx-auto rounded-lg shadow-lg">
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

(new LoginPage())->render();
