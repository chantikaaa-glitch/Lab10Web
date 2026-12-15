<?php
require_once __DIR__ . '/../lab10_php_oop/config.php';
require_once __DIR__ . '/../lab10_php_oop/class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $db = new Database();

    if ($method === 'GET') {
        $data = $db->getAllArtikel();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = [];
        }

        $judul    = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? 'Umum');
        if ($kategori === '') {
            $kategori = 'Umum';
        }
        $isi      = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->insertArtikel($judul, $kategori, $isi)) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $db->getLastInsertId()
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($method === 'PUT') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $existing = $db->getArtikelById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = [];
        }

        $judul    = trim($input['judul'] ?? $existing['judul']);
        $kategori = trim($input['kategori'] ?? $existing['kategori']);
        if ($kategori === '') {
            $kategori = 'Umum';
        }
        $isi      = trim($input['isi'] ?? $existing['isi']);

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->updateArtikel($id, $judul, $kategori, $isi)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($method === 'DELETE') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $existing = $db->getArtikelById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->deleteArtikel($id)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ], JSON_UNESCAPED_UNICODE);
}