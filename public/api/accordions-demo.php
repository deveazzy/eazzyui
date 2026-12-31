<?php
final class AccordionDemoApi
{
    private const INSTALL = [
        'title' => 'Panduan Instalasi Cepat',
        'summary' => 'Ikuti empat langkah berikut untuk memasang komponen accordion di proyek Anda.',
        'steps' => [
            [
                'title' => 'Unduh paket komponen',
                'description' => 'Ambil arsip rilis terbaru dari halaman unduhan atau kloning repositori proyek.',
            ],
            [
                'title' => 'Salin berkas ke folder publik',
                'description' => 'Tempatkan stylesheet dan script accordion di dalam folder aset aplikasi Anda.',
            ],
            [
                'title' => 'Tautkan CSS dan JavaScript',
                'description' => 'Muat stylesheet setelah CSS utama dan muat script dengan atribut type="module" serta defer.',
            ],
            [
                'title' => 'Uji interaksi dan keyboard',
                'description' => 'Pastikan klik, Enter, Spasi, panah atas/bawah, Home, dan End bekerja pada setiap header.',
            ],
        ],
        'note' => 'Tidak ada dependensi tambahan selain ikon Lucide yang sudah tersedia di proyek.',
    ];

    private const REFUND = [
        'title' => 'Kebijakan Pengembalian Dana',
        'paragraphs' => [
            'Pengajuan pengembalian dana dapat dilakukan dalam 14 hari kalender sejak tanggal pembelian. Produk harus belum digunakan untuk rilis produksi dan akses unduhan tidak lebih dari tiga kali.',
            'Setelah pengajuan diverifikasi, dana dikembalikan ke metode pembayaran awal dalam 5 sampai 7 hari kerja. Biaya transfer pihak ketiga tidak termasuk dalam jumlah yang dikembalikan.',
        ],
        'highlights' => [
            'Batas pengajuan: 14 hari sejak tanggal pembelian.',
            'Wajib menyertakan nomor pesanan dan alamat email pembelian.',
            'Pengecualian berlaku untuk paket kustom dan layanan konsultasi.',
            'Status pengajuan dapat dipantau melalui halaman riwayat transaksi.',
        ],
    ];

    private const CHANGELOG = [
        'title' => 'Riwayat Pembaruan',
        'releases' => [
            [
                'version' => 'v2.9.0',
                'date' => '30 Des 2026',
                'changes' => [
                    'Menambahkan pencarian FAQ langsung dan item accordion dinamis.',
                    'Menambahkan pemuatan konten AJAX dengan status memuat, galat, dan cache.',
                    'Memperbaiki fokus keyboard pada accordion bersarang.',
                ],
            ],
            [
                'version' => 'v2.8.2',
                'date' => '18 Des 2026',
                'changes' => [
                    'Menambahkan dukungan tombol Buka Semua dan Tutup Semua.',
                    'Menyempurnakan kontras warna header saat fokus keyboard.',
                ],
            ],
            [
                'version' => 'v2.8.0',
                'date' => '2 Des 2026',
                'changes' => [
                    'Rilis awal komponen accordion dengan empat varian gaya.',
                    'Menambahkan atribut ARIA lengkap dan animasi panel.',
                ],
            ],
        ],
    ];

    public function handle(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method !== 'GET') {
            header('Allow: GET');
            $this->respond(405, ['success' => false, 'message' => 'Metode tidak diizinkan. Gunakan GET.']);
            return;
        }

        $action = isset($_GET['action']) ? (string) $_GET['action'] : '';

        if ($action === 'install') {
            $this->respond(200, ['success' => true, 'data' => self::INSTALL]);
            return;
        }

        if ($action === 'refund') {
            $this->respond(200, ['success' => true, 'data' => self::REFUND]);
            return;
        }

        if ($action === 'changelog') {
            $this->respond(200, ['success' => true, 'data' => self::CHANGELOG]);
            return;
        }

        $this->respond(400, [
            'success' => false,
            'message' => 'Aksi tidak dikenal. Gunakan action=install, refund, atau changelog.',
        ]);
    }

    private function respond(int $status, array $payload): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

(new AccordionDemoApi())->handle();
