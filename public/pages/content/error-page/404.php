<?php
require_once __DIR__ . '/ErrorPageView.php';

final class Error404Page
{
    private const CONFIG = [
        'code' => '404',
        'title' => 'Halaman Tidak Ditemukan',
        'icon' => 'circle-alert',
        'description' => 'Maaf, halaman yang Anda cari tidak dapat ditemukan. Mungkin alamat URL salah atau halaman telah dihapus.',
        'badge' => 'EazZy UI Docs • Error 404 Not Found',
        'accent' => [
            'badge' => 'border-sky-400/25 bg-sky-400/10 text-sky-200',
            'dot' => 'bg-sky-400',
            'icon' => 'bg-sky-500/15 text-sky-300 ring-sky-400/30',
            'code' => 'text-sky-400',
            'glow_a' => 'text-sky-500',
            'glow_b' => 'text-indigo-400',
            'primary' => 'bg-sky-400 text-slate-950 shadow-sky-500/20 hover:bg-sky-300',
            'chip_icon' => 'text-sky-300',
            'eyebrow' => 'text-sky-600',
        ],
        'search' => true,
        'search_placeholder' => 'Cari halaman, mis. tabs atau accordion...',
        'action' => [
            'type' => 'copy',
            'label' => 'Salin Detail Error',
            'icon' => 'copy',
        ],
        'chips' => [
            ['icon' => 'shield', 'label' => 'HTTP 404'],
            ['icon' => 'circle-alert', 'label' => 'Not Found'],
            ['icon' => 'compass', 'label' => 'Halaman Hilang'],
        ],
        'help' => [
            'eyebrow' => 'Menemukan Halaman',
            'title' => 'Apa yang bisa Anda lakukan?',
            'text' => 'Alamat yang Anda buka tidak tersedia. Gunakan langkah berikut untuk menemukan halaman yang tepat.',
            'steps' => [
                [
                    'icon' => 'link',
                    'title' => 'Periksa kembali alamat URL',
                    'text' => 'Pastikan tidak ada salah ketik, spasi berlebih, atau garis miring di akhir alamat yang tidak seharusnya.',
                    'accent' => 'bg-sky-50 text-sky-600',
                ],
                [
                    'icon' => 'search',
                    'title' => 'Gunakan pencarian halaman',
                    'text' => 'Ketik nama halaman pada kolom pencarian di samping untuk menyaring tautan cepat yang tersedia.',
                    'accent' => 'bg-indigo-50 text-indigo-600',
                ],
                [
                    'icon' => 'compass',
                    'title' => 'Jelajahi dari Beranda',
                    'text' => 'Kembali ke Beranda atau buka menu Komponen untuk menemukan halaman yang Anda butuhkan.',
                    'accent' => 'bg-blue-50 text-blue-600',
                ],
            ],
        ],
    ];

    public function render(): void
    {
        (new ErrorPageView(self::CONFIG))->render();
    }
}

(new Error404Page())->render();
?>
