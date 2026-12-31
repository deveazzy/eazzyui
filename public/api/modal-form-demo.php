<?php
final class ModalFormDemoApi
{
    private const ALLOWED_TOPICS = [
        'umum' => 'Pertanyaan Umum',
        'bug' => 'Laporan Bug',
        'fitur' => 'Saran Fitur',
        'kerja-sama' => 'Kerja Sama',
    ];

    public function handle(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'GET') {
            $this->handleGet();
            return;
        }

        if ($method === 'POST') {
            $this->handlePost();
            return;
        }

        header('Allow: GET, POST');
        $this->respond(405, ['success' => false, 'message' => 'Metode tidak diizinkan.']);
    }

    private function handleGet(): void
    {
        $action = isset($_GET['action']) ? (string) $_GET['action'] : '';

        if ($action !== 'profile') {
            $this->respond(400, ['success' => false, 'message' => 'Aksi tidak dikenal. Gunakan action=profile.']);
        }

        $this->respond(200, [
            'success' => true,
            'data' => [
                'name' => 'Alya Ramadhani',
                'role' => 'Senior UI Engineer • EazZy Studio',
                'email' => 'alya.ramadhani@eaz-zy.site',
                'location' => 'Bandung, Indonesia',
                'bio' => 'Desainer sekaligus pengembang antarmuka yang fokus pada komponen aksesibel, performa ringan, dan pengalaman pengguna yang konsisten di seluruh perangkat.',
                'updatedAt' => '30 Des 2026, 10.45 WIB',
                'stats' => [
                    ['label' => 'Komponen', 'value' => '44+'],
                    ['label' => 'Halaman Demo', 'value' => '16+'],
                    ['label' => 'Lisensi', 'value' => 'MIT'],
                ],
                'skills' => ['UI Design', 'Tailwind CSS', 'JavaScript', 'Aksesibilitas', 'PHP OOP'],
            ],
        ]);
    }

    private function handlePost(): void
    {
        $rawBody = file_get_contents('php://input');
        $input = json_decode($rawBody ?: '', true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $name = $this->cleanText($input['name'] ?? '', 80);
        $email = $this->cleanText($input['email'] ?? '', 120);
        $topic = $this->cleanText($input['topic'] ?? 'umum', 30);
        $message = $this->cleanText($input['message'] ?? '', 1000);

        $errors = [];

        if ($this->length($name) < 2) {
            $errors[] = 'Nama minimal 2 karakter.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        if (!array_key_exists($topic, self::ALLOWED_TOPICS)) {
            $errors[] = 'Topik tidak valid.';
        }

        if ($this->length($message) < 10) {
            $errors[] = 'Pesan minimal 10 karakter.';
        }

        if ($errors) {
            $this->respond(422, [
                'success' => false,
                'message' => implode(' ', $errors),
                'errors' => $errors,
            ]);
        }

        $this->respond(200, [
            'success' => true,
            'message' => sprintf(
                'Terima kasih, %s! Pesan bertopik "%s" berhasil dikirim.',
                $name,
                self::ALLOWED_TOPICS[$topic]
            ),
            'data' => [
                'name' => $name,
                'email' => $email,
                'topic' => $topic,
                'receivedAt' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    private function cleanText($value, int $maxLength): string
    {
        $text = is_string($value) ? trim(strip_tags($value)) : '';
        return function_exists('mb_substr') ? mb_substr($text, 0, $maxLength) : substr($text, 0, $maxLength);
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function respond(int $status, array $payload): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

(new ModalFormDemoApi())->handle();
