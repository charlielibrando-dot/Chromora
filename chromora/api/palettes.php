<?php
/**
 * Chromora API — Palettes
 * GET /api/palettes.php?search=&category=&mood=&sort=&page=&limit=
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

try {
    $search = trim($_GET['search'] ?? '');
    $category = trim($_GET['category'] ?? '');
    $mood = trim($_GET['mood'] ?? '');
    $sort = $_GET['sort'] ?? 'newest';
    $hex = trim($_GET['hex'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(50, max(1, (int)($_GET['limit'] ?? 12)));
    $offset = ($page - 1) * $limit;

    $filters = array_filter([
        'search' => $search,
        'category' => $category,
        'mood' => $mood,
        'sort' => $sort,
        'hex' => $hex
    ]);

    $palettes = getPalettes($filters, $limit, $offset);
    $total = countPalettes($filters);

    echo json_encode([
        'success' => true,
        'data' => $palettes,
        'meta' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => max(1, (int)ceil($total / $limit))
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
