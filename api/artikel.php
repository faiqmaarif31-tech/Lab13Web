<?php
declare(strict_types=1);

// Endpoint REST API Praktikum 12: mengembalikan JSON murni.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function jsonResponse(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
}

try {
    $db = new Database('latihan_oop');
    $conn = $db->getConnection();

    if ($method === 'GET') {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $result = $conn->query('SELECT id, judul, isi, kategori_id, status, tag, created_at FROM artikel ORDER BY id DESC');
        jsonResponse([
            'success' => true,
            'data' => $result->fetch_all(MYSQLI_ASSOC),
            'csrf_token' => $_SESSION['csrf_token'],
        ]);
    }

    // POST hanya boleh dilakukan oleh pengguna yang sudah login.
    if (!Auth::check()) {
        jsonResponse(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }

    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($csrf) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        jsonResponse(['success' => false, 'message' => 'Token CSRF tidak valid. Muat ulang halaman dan coba lagi.'], 403);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        jsonResponse(['success' => false, 'message' => 'Body harus berupa JSON yang valid'], 400);
    }

    $judul = trim((string)($input['judul'] ?? ''));
    $isi = trim((string)($input['isi'] ?? ''));
    if ($judul === '' || $isi === '') {
        jsonResponse(['success' => false, 'message' => 'Judul dan isi wajib diisi'], 400);
    }
    if (mb_strlen($judul) > 200) {
        jsonResponse(['success' => false, 'message' => 'Judul maksimal 200 karakter'], 400);
    }

    $stmt = $conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)');
    $stmt->bind_param('ss', $judul, $isi);
    $stmt->execute();
    jsonResponse([
        'success' => true,
        'message' => 'Artikel berhasil ditambahkan',
        'id' => $stmt->insert_id,
    ], 201);
} catch (Throwable $e) {
    error_log('API artikel: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Terjadi kesalahan pada server'], 500);
}
