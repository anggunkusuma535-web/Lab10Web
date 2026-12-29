<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

    $keyword = trim($_GET['q'] ?? '');

    $page = filter_input(
        INPUT_GET,
        'page',
        FILTER_VALIDATE_INT
    );

    $page = ($page && $page > 0) ? $page : 1;

    $perPage = filter_input(
        INPUT_GET,
        'per_page',
        FILTER_VALIDATE_INT
    );

    $perPage = in_array($perPage, [5, 10, 20], true)
        ? $perPage
        : 10;

    $sort = $_GET['sort'] ?? 'terbaru';

    if (!in_array($sort, ['terbaru', 'terlama'], true)) {
        $sort = 'terbaru';
    }

    $result = $db->searchArtikel(
        $keyword,
        $page,
        $perPage,
        $sort
    );

    echo json_encode([
        'success' => true,
        'data' => $result['data'],
        'pagination' => $result['pagination']
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}