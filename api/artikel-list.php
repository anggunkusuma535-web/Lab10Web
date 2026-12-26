<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

    // Mengambil parameter pencarian dan halaman
    $keyword = trim($_GET['q'] ?? '');

    $page = filter_input(
        INPUT_GET,
        'page',
        FILTER_VALIDATE_INT
    );

    $page = ($page && $page > 0) ? $page : 1;

    // Jumlah artikel setiap halaman
    $perPage = 10;

    // Memanggil fungsi pencarian artikel
    $result = $db->searchArtikel(
        $keyword,
        $page,
        $perPage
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