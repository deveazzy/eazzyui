<?php
require_once __DIR__ . '/ErrorPageView.php';

final class Error500Page
{
    private const CONFIG = [
        'code' => '500',
        'route' => '500',
        'title' => 'Kesalahan Server Internal',
        'icon' => 'server-crash',
        'description' => 'Maaf, ada masalah di server kami. Kami sedang berupaya memperbaikinya.',
        'badge' => 'EazZy UI Docs • Error 500 Internal Server Error',
        'accent' => [
            'badge' => 'border-rose-400/25 bg-rose-400/10 text-rose-200',
            'dot' => 'bg-rose-400',
            'icon' => 'bg-rose-500/15 text-rose-300 ring-rose-400/30',
            'code' => 'text-rose-400',
            'glow_a' => 'text-rose-500',
            'glow_b' => 'text-pink-400',
            'primary' => 'bg-rose-400 text-slate-950 shadow-rose-500/20 hover:bg-rose-300',
            'chip_icon' => 'text-rose-300',
            'eyebrow' => 'text-rose-600',
        ],
        'action' => [
            'type' => 'reload',
            'label' => 'Muat Ulang Halaman',
            'icon' => 'refresh-cw',
        ],
        'chips' => [
            ['icon' => 'shield', 'label' => 'HTTP 500'],
            ['icon' => 'server-crash', 'label' => 'Internal Server Error'],
            ['icon' => 'wrench', 'label' => 'Gangguan Server'],
        ],
        'help' => [
            'eyebrow' => 'Pemulihan Layanan',
            'title' => 'Apa yang bisa Anda lakukan?',
            'text' => 'Server mengalami kendala sementara. Coba langkah berikut sebelum menghubungi tim dukungan.',
            'steps' => [
                [
                    'icon' => 'refresh-cw',
                    'title' => 'Muat ulang halaman',
                    'text' => 'Tekan tombol Muat Ulang Halaman di atas atau muat ulang peramban Anda beberapa saat lagi.',
                    'accent' => 'bg-rose-50 text-rose-600',
                ],
                [
                    'icon' => 'timer',
                    'title' => 'Tunggu sebentar lalu coba lagi',
                    'text' => 'Kendala server biasanya bersifat sementara. Beri jeda beberapa detik hingga satu menit sebelum mencoba kembali.',
                    'accent' => 'bg-pink-50 text-pink-600',
                ],
                [
                    'icon' => 'life-buoy',
                    'title' => 'Hubungi dukungan',
                    'text' => 'Jika masalah terus berulang, salin detail error di atas dan laporkan kepada administrator situs.',
                    'accent' => 'bg-amber-50 text-amber-700',
                ],
            ],
        ],
    ];

    public function render(): void
    {
        (new ErrorPageView(self::CONFIG))->render();
    }
}

(new Error500Page())->render();
?>
