<?php
final class HeadAssetsGuide
{
    private const ACCENTS = [
        'blue' => [
            'eyebrow' => 'text-blue-600',
            'gradient' => 'to-blue-50/70',
            'icon' => 'bg-blue-600 text-white shadow-blue-600/20',
            'chip' => 'border-blue-200 bg-blue-50 text-blue-700',
        ],
        'indigo' => [
            'eyebrow' => 'text-indigo-600',
            'gradient' => 'to-indigo-50/70',
            'icon' => 'bg-indigo-600 text-white shadow-indigo-600/20',
            'chip' => 'border-indigo-200 bg-indigo-50 text-indigo-700',
        ],
        'emerald' => [
            'eyebrow' => 'text-emerald-600',
            'gradient' => 'to-emerald-50/70',
            'icon' => 'bg-emerald-600 text-white shadow-emerald-600/20',
            'chip' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        ],
        'teal' => [
            'eyebrow' => 'text-teal-600',
            'gradient' => 'to-teal-50/70',
            'icon' => 'bg-teal-600 text-white shadow-teal-600/20',
            'chip' => 'border-teal-200 bg-teal-50 text-teal-700',
        ],
        'rose' => [
            'eyebrow' => 'text-rose-600',
            'gradient' => 'to-rose-50/70',
            'icon' => 'bg-rose-600 text-white shadow-rose-600/20',
            'chip' => 'border-rose-200 bg-rose-50 text-rose-700',
        ],
    ];

    private const DEFAULTS = [
        'root_class' => 'ez-page',
        'css_file' => '/css/ui-page.css',
        'js_files' => [],
        'vendor_scripts' => [],
        'code_wrap_class' => 'ez-code-wrap',
        'code_class' => 'ez-code',
        'copy_class' => 'ez-copy-btn',
        'accent' => 'blue',
    ];

    public static function render(array $config): void
    {
        $settings = array_merge(self::DEFAULTS, $config);
        $accent = self::ACCENTS[$settings['accent']] ?? self::ACCENTS['blue'];
        $snippet = self::buildSnippet($settings);
        $assets = self::buildAssetList($settings);
        ?>
        <section id="pemasangan" class="scroll-mt-40" aria-labelledby="heading-pemasangan">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="border-b border-slate-200 bg-gradient-to-br from-slate-50 via-white <?= self::e($accent['gradient']) ?> px-6 py-6 md:px-8 md:py-7">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="max-w-3xl">
                            <p class="text-xs font-semibold uppercase tracking-wider <?= self::e($accent['eyebrow']) ?>">Panduan Pemasangan</p>
                            <h2 id="heading-pemasangan" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                                Memanggil aset di <?= self::inlineCode('<head>') ?> dan sebelum <?= self::inlineCode('</body>') ?>
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Agar komponen tampil dan interaksinya berjalan, panggil CSS, ikon Lucide, dan JavaScript
                                halaman dalam urutan seperti contoh di samping. Di proyek EazZy UI ini semuanya sudah diurus
                                otomatis oleh <?= self::inlineCode('config/asset-config.php') ?> di dalam <?= self::inlineCode('<head>') ?>
                                dan <?= self::inlineCode('config/js-config.php') ?> sebelum <?= self::inlineCode('</body>') ?>.
                            </p>
                        </div>
                        <span class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl shadow-md <?= self::e($accent['icon']) ?> sm:flex">
                            <i data-lucide="plug" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                    </div>
                </header>

                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="min-w-0 space-y-6 border-b border-slate-200 p-6 md:p-8 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <ol class="space-y-4">
                            <li class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold shadow-md <?= self::e($accent['icon']) ?>">1</span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">Muat CSS di dalam <?= self::inlineCode('<head>') ?></h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        Panggil <?= self::inlineCode('fonts.css') ?>, <?= self::inlineCode('style.css') ?>, lalu
                                        <?= self::inlineCode($settings['css_file']) ?> secara berurutan. File halaman wajib dimuat
                                        setelah <?= self::inlineCode('style.css') ?>.
                                    </p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold shadow-md <?= self::e($accent['icon']) ?>">2</span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">Bungkus dengan class root</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        Semua aturan di <?= self::inlineCode($settings['css_file']) ?> sudah di-scope ke
                                        <?= self::inlineCode('.' . $settings['root_class']) ?> agar tidak bentrok dengan halaman lain.
                                        Tempelkan class tersebut pada pembungkus utama komponen.
                                    </p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold shadow-md <?= self::e($accent['icon']) ?>">3</span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">Aktifkan ikon Lucide</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        Muat <?= self::inlineCode('lucide.min.js') ?>, lalu panggil
                                        <?= self::inlineCode('lucide.createIcons()') ?> setelah DOM siap agar setiap
                                        <?= self::inlineCode('<i data-lucide="...">') ?> berubah menjadi ikon SVG.
                                    </p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold shadow-md <?= self::e($accent['icon']) ?>">4</span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">Panggil JavaScript halaman</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        Letakkan script interaksi sebelum <?= self::inlineCode('</body>') ?> supaya elemen sudah tersedia.
                                        Gunakan <?= self::inlineCode('type="module"') ?> dan <?= self::inlineCode('defer') ?> agar tidak memblokir render.
                                    </p>
                                </div>
                            </li>
                        </ol>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Aset halaman ini</p>
                            <ul class="mt-3 space-y-2">
                                <?php foreach ($assets as $asset): ?>
                                    <li class="flex items-start gap-2 text-xs">
                                        <span class="mt-0.5 inline-flex shrink-0 rounded-md border px-1.5 py-0.5 text-[10px] font-semibold uppercase <?= self::e($accent['chip']) ?>"><?= self::e($asset['type']) ?></span>
                                        <code class="min-w-0 break-all font-mono text-[11px] text-slate-700"><?= self::e($asset['path']) ?></code>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="min-w-0 p-6 md:p-8 lg:col-span-7">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-slate-900">Contoh template halaman</h3>
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold <?= self::e($accent['chip']) ?>">
                                <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i> Siap salin
                            </span>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-slate-800 shadow-sm">
                            <div class="<?= self::e($settings['code_wrap_class']) ?>">
                                <button type="button" class="<?= self::e($settings['copy_class']) ?>" data-copy-target="code-head-assets" aria-label="Salin contoh pemanggilan aset">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" aria-hidden="true"></i><span data-copy-label>Salin</span>
                                </button>
                                <pre class="<?= self::e($settings['code_class']) ?>"><code id="code-head-assets"><?= self::e($snippet) ?></code></pre>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Urutan penting: muat <?= self::inlineCode('style.css') ?> sebelum CSS halaman, dan panggil JavaScript
                            setelah markup. Saat produksi, tambahkan <?= self::inlineCode('?v=...') ?> pada URL aset agar browser
                            tidak memakai cache lama.
                        </p>
                    </div>
                </div>
            </article>
        </section>
        <?php
    }

    private static function buildAssetList(array $settings): array
    {
        $assets = [
            ['type' => 'CSS', 'path' => '/css/fonts.css'],
            ['type' => 'CSS', 'path' => '/css/style.css'],
            ['type' => 'CSS', 'path' => $settings['css_file']],
            ['type' => 'Ikon', 'path' => '/assets/vendor/lucide/umd/lucide.min.js'],
        ];

        foreach ($settings['vendor_scripts'] as $src) {
            $assets[] = ['type' => 'Vendor', 'path' => $src];
        }

        foreach ($settings['js_files'] as $script) {
            $assets[] = ['type' => 'JS', 'path' => $script['src']];
        }

        return $assets;
    }

    private static function buildSnippet(array $settings): string
    {
        $lines = [
            '<!DOCTYPE html>',
            '<html lang="id">',
            '<head>',
            '  <meta charset="UTF-8">',
            '  <meta name="viewport" content="width=device-width, initial-scale=1.0">',
            '  <title>Halaman EazZy UI</title>',
            '',
            '  <!-- 1. Font & gaya dasar -->',
            '  <link rel="stylesheet" href="/css/fonts.css">',
            '  <link rel="stylesheet" href="/css/style.css">',
            '',
            '  <!-- 2. Gaya khusus halaman ini (ter-scope ke .' . $settings['root_class'] . ') -->',
            '  <link rel="stylesheet" href="' . $settings['css_file'] . '">',
            '</head>',
            '<body>',
            '  <!-- 3. Bungkus konten dengan class root halaman -->',
            '  <main class="' . $settings['root_class'] . ' flex-1 bg-slate-50">',
            '    <!-- tempel komponen di sini -->',
            '  </main>',
            '',
            '  <!-- 4. Ikon Lucide -->',
            '  <script src="/assets/vendor/lucide/umd/lucide.min.js" defer></script>',
            '  <script>',
            '    document.addEventListener("DOMContentLoaded", function () {',
            '      window.lucide?.createIcons();',
            '    });',
            '  </script>',
        ];

        if ($settings['vendor_scripts'] !== []) {
            $lines[] = '';
            $lines[] = '  <!-- 5. Library vendor yang dipakai komponen ini -->';
            foreach ($settings['vendor_scripts'] as $src) {
                $lines[] = '  <script src="' . $src . '" defer></script>';
            }
        }

        $lines[] = '';
        $lines[] = '  <!-- ' . ($settings['vendor_scripts'] === [] ? '5' : '6') . '. JavaScript interaksi halaman -->';
        foreach ($settings['js_files'] as $script) {
            $type = !empty($script['module']) ? ' type="module"' : '';
            $lines[] = '  <script' . $type . ' src="' . $script['src'] . '" defer></script>';
        }
        $lines[] = '</body>';
        $lines[] = '</html>';

        return implode("\n", $lines);
    }

    private static function inlineCode(string $value): string
    {
        return '<code class="rounded bg-slate-200/70 px-1 py-0.5 font-mono text-[11px] text-slate-800">' . self::e($value) . '</code>';
    }

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
