<?php
require_once __DIR__ . '/ErrorPageView.php';

final class Error503Page
{
    private const CONFIG = [
        'code' => '503',
        'route' => '503',
        'title' => 'Layanan Tidak Tersedia',
        'icon' => 'construction',
        'description' => 'Maaf, situs ini sedang dalam pemeliharaan. Kami akan segera kembali!',
        'badge' => 'EazZy UI Docs • Error 503 Service Unavailable',
        'accent' => [
            'badge' => 'border-orange-400/25 bg-orange-400/10 text-orange-200',
            'dot' => 'bg-orange-400',
            'icon' => 'bg-orange-500/15 text-orange-300 ring-orange-400/30',
            'code' => 'text-orange-400',
            'glow_a' => 'text-orange-500',
            'glow_b' => 'text-amber-400',
            'primary' => 'bg-orange-400 text-slate-950 shadow-orange-500/20 hover:bg-orange-300',
            'chip_icon' => 'text-orange-300',
            'eyebrow' => 'text-orange-600',
        ],
        'action' => [
            'type' => 'reload',
            'label' => 'Muat Ulang Halaman',
            'icon' => 'refresh-cw',
        ],
        'chips' => [
            ['icon' => 'shield', 'label' => 'HTTP 503'],
            ['icon' => 'construction', 'label' => 'Service Unavailable'],
            ['icon' => 'clock', 'label' => 'Pemeliharaan'],
        ],
        'help' => [
            'eyebrow' => 'Pemeliharaan Situs',
            'title' => 'Apa yang bisa Anda lakukan?',
            'text' => 'Situs sedang diperbarui agar layanan tetap optimal. Berikut langkah yang dapat Anda lakukan.',
            'steps' => [
                [
                    'icon' => 'clock',
                    'title' => 'Kembali beberapa saat lagi',
                    'text' => 'Pemeliharaan biasanya selesai dalam waktu singkat. Coba buka kembali halaman ini beberapa menit ke depan.',
                    'accent' => 'bg-orange-50 text-orange-600',
                ],
                [
                    'icon' => 'refresh-cw',
                    'title' => 'Muat ulang halaman',
                    'text' => 'Gunakan tombol Muat Ulang Halaman di atas untuk memuat versi terbaru setelah pemeliharaan selesai.',
                    'accent' => 'bg-amber-50 text-amber-700',
                ],
                [
                    'icon' => 'life-buoy',
                    'title' => 'Hubungi dukungan',
                    'text' => 'Butuh bantuan segera? Hubungi administrator situs untuk informasi jadwal pemeliharaan.',
                    'accent' => 'bg-yellow-50 text-yellow-700',
                ],
            ],
        ],
    ];

    public function render(): void
    {
        (new ErrorPageView(self::CONFIG))->render();
    }
}

(new Error503Page())->render();
?>
