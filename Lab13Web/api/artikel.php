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

function bacaIdDariQuery()
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    return $id;
}

function bacaBodyJson()
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    return $input;
}

$method = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

// 405: method tidak didukung
if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

// Operasi tulis: wajib login (401, JSON, bukan redirect) + perlindungan CSRF dasar
if ($method !== 'GET') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
    // Perlindungan CSRF dasar: form HTML lintas-situs tidak bisa mengirim
    // header kustom ini tanpa izin CORS. Frontend kita selalu mengirimnya.
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
        kirim(403, ['success' => false, 'message' => 'Request ditolak (header keamanan tidak ada)']);
    }
}

try {
    $db = new Database();

    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $artikel = $db->getArticleById(bacaIdDariQuery());
                if (!$artikel) {
                    kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
                }
                kirim(200, ['success' => true, 'data' => $artikel]);
            }
            kirim(200, ['success' => true, 'data' => $db->getAllArticles()]);
            break;

        case 'POST':
            $input = bacaBodyJson();
            $judul = trim((string) ($input['judul'] ?? ''));
            $isi = trim((string) ($input['isi'] ?? ''));

            if ($judul === '' || $isi === '') {
                kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            if (mb_strlen($judul) > 255) {
                kirim(400, ['success' => false, 'message' => 'Judul maksimal 255 karakter']);
            }

            $idBaru = $db->createArticle($judul, $isi);
            if ($idBaru === false) {
                kirim(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
            }
            kirim(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $idBaru
            ]);
            break;

        case 'PUT':
        case 'PATCH':
            $id = bacaIdDariQuery();
            $input = bacaBodyJson();
            $lama = $db->getArticleById($id);
            if (!$lama) {
                kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }

            if ($method === 'PUT') {
                // PUT: ganti seluruh resource, judul dan isi wajib ada
                $judul = trim((string) ($input['judul'] ?? ''));
                $isi = trim((string) ($input['isi'] ?? ''));
            } else {
                // PATCH: sebagian field boleh tidak dikirim
                $judul = array_key_exists('judul', $input) ? trim((string) $input['judul']) : $lama['judul'];
                $isi = array_key_exists('isi', $input) ? trim((string) $input['isi']) : $lama['isi'];
            }

            if ($judul === '' || $isi === '') {
                kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            if (mb_strlen($judul) > 255) {
                kirim(400, ['success' => false, 'message' => 'Judul maksimal 255 karakter']);
            }

            if (!$db->updateArticle($id, $judul, $isi)) {
                kirim(500, ['success' => false, 'message' => 'Gagal memperbarui artikel']);
            }
            kirim(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
            break;

        case 'DELETE':
            $id = bacaIdDariQuery();
            $terhapus = $db->deleteArticle($id);
            if ($terhapus === false) {
                kirim(500, ['success' => false, 'message' => 'Gagal menghapus artikel']);
            }
            if ($terhapus === 0) {
                kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
            break;
    }
} catch (Throwable $e) {
    // Detail error hanya ke log server, bukan ke client
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
