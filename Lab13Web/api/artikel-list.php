<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

function kirim($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

// ---- Validasi parameter (jangan percaya nilai dari browser) ----
$keyword = $_GET['q'] ?? '';
if (!is_string($keyword)) {
    kirim(400, ['success' => false, 'message' => 'Parameter q tidak valid']);
}
$keyword = trim($keyword);
if (mb_strlen($keyword) > 100) {
    kirim(400, ['success' => false, 'message' => 'Kata kunci maksimal 100 karakter']);
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;

$perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
if (!in_array($perPage, [5, 10, 20], true)) {
    $perPage = 10;
}

$sort = $_GET['sort'] ?? 'terbaru';
if (!is_string($sort) || !in_array($sort, ['terbaru', 'terlama'], true)) {
    $sort = 'terbaru';
}

try {
    $db = new Database();
    $hasil = $db->searchArticles($keyword, $page, $perPage, $sort);

    kirim(200, [
        'success' => true,
        'data' => $hasil['items'],
        'pagination' => [
            'current_page' => $hasil['page'],
            'per_page' => $perPage,
            'total' => $hasil['total'],
            'total_pages' => $hasil['total_pages']
        ]
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
