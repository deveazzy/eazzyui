<?php
require_once __DIR__ . '/ErrorPageView.php';

final class Error403Page
{
    private const CONFIG = [
        'code' => '403',
        'title' => 'Akses Ditolak',
        'icon' => 'lock',
        'description' => 'Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.',
        'badge' => 'EazZy UI Docs • Error 403 Forbidden',
        'accent' => [
            'badge' => 'border-red-400/25 bg-red-400/10 text-red-200',
            'dot' => 'bg-red-400',
            'icon' => 'bg-red-500/15 text-red-300 ring-red-400/30',
            'code' => 'text-red-400',
            'glow_a' => 'text-red-500',
            'glow_b' => 'text-orange-400',
            'primary' => 'bg-red-400 text-slate-950 shadow-red-500/20 hover:bg-red-300',
            'chip_icon' => 'text-red-300',
            'eyebrow' => 'text-red-600',
        ],
        'action' => [
            'type' => 'copy',
            'label' => 'Salin Detail Error',
            'icon' => 'copy',
        ],
        'chips' => [
            ['icon' => 'shield', 'label' => 'HTTP 403'],
            ['icon' => 'lock', 'label' => 'Forbidden'],
            ['icon' => 'ban', 'label' => 'Izin Diperlukan'],
        ],
        'help' => [
            'eyebrow' => 'Pemulihan Akses',
            'title' => 'Apa yang bisa Anda lakukan?',
            'text' => 'Halaman ini dibatasi. Ikuti langkah singkat berikut untuk mencoba membuka akses yang sesuai.',
            'steps' => [
                [
                    'icon' => 'user-check',
                    'title' => 'Pastikan Anda masuk dengan akun yang benar',
                    'text' => 'Beberapa halaman hanya tersedia untuk akun tertentu. Periksa akun yang sedang aktif melalui halaman Login.',
                    'accent' => 'bg-red-50 text-red-600',
                ],
                [
                    'icon' => 'rotate-ccw',
                    'title' => 'Keluar lalu masuk kembali',
                    'text' => 'Hak akses dapat berubah setelah sesi diperbarui. Keluar dari akun, lalu masuk kembali untuk menyegarkan izin.',
                    'accent' => 'bg-orange-50 text-orange-600',
                ],
                [
                    'icon' => 'life-buoy',
                    'title' => 'Hubungi administrator',
                    'text' => 'Jika Anda yakin seharusnya memiliki akses, hubungi administrator situs dan sertakan halaman yang Anda tuju.',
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

(new Error403Page())->render();
?>
