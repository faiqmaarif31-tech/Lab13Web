<?php
declare(strict_types=1);

// Endpoint JSON untuk pencarian dan pagination artikel Praktikum 13.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendJson(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        header('Allow: GET');
        sendJson(['success' => false, 'message' => 'Method tidak diizinkan.'], 405);
    }

    $keyword = trim((string)($_GET['q'] ?? ''));
    if (mb_strlen($keyword, 'UTF-8') > 100) {
        sendJson(['success' => false, 'message' => 'Kata pencarian maksimal 100 karakter.'], 400);
    }

    $pageInput = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($pageInput !== false && $pageInput !== null && $pageInput > 0) ? $pageInput : 1;
    $perPage = 10;
    $offset = ($page - 1) * $perPage;
    $like = '%' . $keyword . '%';

    $db = new Database('latihan_oop');
    $conn = $db->getConnection();

    $countStmt = $conn->prepare(
        'SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?'
    );
    $countStmt->bind_param('ss', $like, $like);
    $countStmt->execute();
    $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    $totalPages = (int)ceil($total / $perPage);
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    } elseif ($totalPages === 0) {
        $page = 1;
    }

    $dataStmt = $conn->prepare(
        'SELECT id, judul, isi, kategori_id, status, tag, created_at
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?'
    );
    $dataStmt->bind_param('ssii', $like, $like, $perPage, $offset);
    $dataStmt->execute();
    $items = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $dataStmt->close();

    sendJson([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ],
    ]);
} catch (Throwable $e) {
    error_log('Pagination artikel: ' . $e->getMessage());
    sendJson(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data artikel.'], 500);
}
