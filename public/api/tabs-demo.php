<?php
final class TabsDemoApi
{
    private const ACTIVITY = [
        [
            'title' => 'Tab dinamis ditambahkan',
            'description' => 'Contoh tab baru berhasil dibuat melalui pengelola tab yang sama.',
            'time' => '10 menit lalu',
        ],
        [
            'title' => 'Desain ulang halaman Tabs selesai',
            'description' => 'Sebelas bagian dokumentasi, gaya pil, vertikal, segmented, form, dan AJAX dirilis.',
            'time' => '1 jam lalu',
        ],
        [
            'title' => 'Endpoint API diperbarui',
            'description' => 'Respons JSON kini menyertakan status dan data yang lebih lengkap.',
            'time' => 'Kemarin, 16.20',
        ],
        [
            'title' => 'Aksesibilitas keyboard diuji',
            'description' => 'Navigasi panah, Home, End, dan roving tabindex lolos pengujian.',
            'time' => 'Kemarin, 09.05',
        ],
        [
            'title' => 'Rilis komponen v2.8',
            'description' => 'Perbaikan kecil pada indikator geser dan tata letak seluler.',
            'time' => '2 hari lalu',
        ],
    ];

    private const TEAM = [
        [
            'name' => 'Raka Pratama',
            'role' => 'Lead Frontend Engineer',
            'initials' => 'RP',
            'status' => 'Tersedia',
            'email' => 'raka@eaz-zy.site',
        ],
        [
            'name' => 'Nabila Putri',
            'role' => 'UI Designer',
            'initials' => 'NP',
            'status' => 'Fokus',
            'email' => 'nabila@eaz-zy.site',
        ],
        [
            'name' => 'Dimas Saputra',
            'role' => 'Backend Engineer',
            'initials' => 'DS',
            'status' => 'Tersedia',
            'email' => 'dimas@eaz-zy.site',
        ],
        [
            'name' => 'Salsabila Rahma',
            'role' => 'QA Engineer',
            'initials' => 'SR',
            'status' => 'Cuti',
            'email' => 'salsabila@eaz-zy.site',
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

        if ($action === 'activity') {
            $this->respond(200, [
                'success' => true,
                'data' => [
                    'title' => 'Aktivitas Terbaru',
                    'items' => self::ACTIVITY,
                ],
            ]);
            return;
        }

        if ($action === 'team') {
            $this->respond(200, [
                'success' => true,
                'data' => [
                    'title' => 'Anggota Tim',
                    'members' => self::TEAM,
                ],
            ]);
            return;
        }

        $this->respond(400, [
            'success' => false,
            'message' => 'Aksi tidak dikenal. Gunakan action=activity atau action=team.',
        ]);
    }

    private function respond(int $status, array $payload): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

(new TabsDemoApi())->handle();
