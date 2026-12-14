<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

function kirimJson(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function bacaInputJson(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);
    session_start();
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    kirimJson(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    $id = null;
    if (isset($_GET['id'])) {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            kirimJson(400, ['success' => false, 'message' => 'ID tidak valid']);
        }
    }

    // GET dapat diakses untuk membaca daftar atau detail artikel
    if ($method === 'GET') {
        if ($id !== null) {
            $artikel = $db->getArticleById($id);
            if (!$artikel) {
                kirimJson(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            kirimJson(200, ['success' => true, 'data' => $artikel]);
        }
        kirimJson(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    // Method tulis wajib login
    if (!isset($_SESSION['user'])) {
        kirimJson(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }

    // Perlindungan CSRF (mendukung key session 'csrf' dari Praktikum 11)
    $tokenSesi = $_SESSION['csrf'] ?? ($_SESSION['csrf_token'] ?? '');
    $tokenHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($tokenSesi === '' || !hash_equals($tokenSesi, $tokenHeader)) {
        kirimJson(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }

    $userId = (int) ($_SESSION['user']['id'] ?? 0);
    $userRole = (string) ($_SESSION['user']['role'] ?? 'user');

    // POST: tambah artikel baru
    if ($method === 'POST') {
        $input = bacaInputJson();
        $judul = trim((string) ($input['judul'] ?? ''));
        $isi = trim((string) ($input['isi'] ?? ''));

        if ($judul === '' || $isi === '') {
            kirimJson(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }

        $newId = $db->insertArticle($judul, $isi, $userId);
        kirimJson(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id' => $newId
        ]);
    }

    // PUT, PATCH, DELETE memerlukan parameter ?id=
    if ($id === null) {
        kirimJson(400, ['success' => false, 'message' => 'ID tidak valid']);
    }

    $existing = $db->getArticleById($id);
    if (!$existing) {
        kirimJson(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
    }

    // Otorisasi: hanya pemilik artikel atau admin
    if ((int) $existing['user_id'] !== $userId && $userRole !== 'admin') {
        kirimJson(403, ['success' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengubah artikel ini']);
    }

    // DELETE: hapus artikel
    if ($method === 'DELETE') {
        $affected = $db->deleteArticleRows($id);
        if ($affected < 1) {
            kirimJson(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    // PUT (ganti seluruh) dan PATCH (ubah sebagian)
    $input = bacaInputJson();

    if ($method === 'PUT') {
        $judul = trim((string) ($input['judul'] ?? ''));
        $isi = trim((string) ($input['isi'] ?? ''));
    } else {
        if (!array_key_exists('judul', $input) && !array_key_exists('isi', $input)) {
            kirimJson(400, ['success' => false, 'message' => 'Minimal satu field (judul atau isi) harus dikirim']);
        }
        $judul = array_key_exists('judul', $input)
            ? trim((string) $input['judul'])
            : (string) $existing['judul'];
        $isi = array_key_exists('isi', $input)
            ? trim((string) $input['isi'])
            : (string) $existing['isi'];
    }

    if ($judul === '' || $isi === '') {
        kirimJson(400, ['success' => false, 'message' => 'Judul dan isi tidak boleh kosong']);
    }

    $db->updateArticleRows($id, $judul, $isi);
    kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirimJson(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
