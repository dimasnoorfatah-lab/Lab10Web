<?php
/**
 * Praktikum 13: endpoint pencarian dan pagination artikel (JSON).
 * Parameter: q, page, per_page (5|10|20), sort (terbaru|terlama).
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    require_once __DIR__ . '/../class/Database.php';
    $db = new Database();

    $keyword = trim((string)($_GET['q'] ?? ''));
    $pageRaw = $_GET['page'] ?? '1';
    $page = filter_var($pageRaw, FILTER_VALIDATE_INT);
    if ($page === false || $page === null || $page < 1) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Parameter page harus berupa bilangan bulat positif.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $perPageRaw = $_GET['per_page'] ?? '10';
    $perPage = filter_var($perPageRaw, FILTER_VALIDATE_INT);
    if (!in_array($perPage, [5, 10, 20], true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'per_page hanya boleh bernilai 5, 10, atau 20.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $sort = (string)($_GET['sort'] ?? 'terbaru');
    $sortWhitelist = ['terbaru' => 'DESC', 'terlama' => 'ASC'];
    if (!isset($sortWhitelist[$sort])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Parameter sort tidak valid.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $like = '%' . $keyword . '%';
    $where = '(judul LIKE ? OR isi LIKE ?)';
    $countRows = $db->all("SELECT COUNT(*) AS total FROM artikel WHERE $where", 'ss', [$like, $like]);
    $total = (int)($countRows[0]['total'] ?? 0);
    $totalPages = (int)ceil($total / $perPage);

    // Jika halaman melebihi rentang, arahkan ke halaman terakhir yang tersedia.
    $currentPage = $totalPages > 0 ? min($page, $totalPages) : 1;
    $offset = ($currentPage - 1) * $perPage;
    $direction = $sortWhitelist[$sort]; // hanya berasal dari whitelist, bukan input SQL bebas.
    $items = $db->all(
        "SELECT id, judul, isi, status, tag, created_at
         FROM artikel WHERE $where
         ORDER BY id $direction LIMIT ? OFFSET ?",
        'ssii', [$like, $like, $perPage, $offset]
    );

    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $currentPage,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_previous' => $currentPage > 1,
            'has_next' => $currentPage < $totalPages
        ],
        'filters' => ['q' => $keyword, 'sort' => $sort]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('[artikel-list] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data artikel.'], JSON_UNESCAPED_UNICODE);
}
