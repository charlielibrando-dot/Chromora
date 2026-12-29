<?php
/**
 * Chromora API — Colors
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

try {
    $search = trim($_GET['search'] ?? '');
    $systemId = (int)($_GET['system'] ?? 0);
    $categoryId = (int)($_GET['category'] ?? 0);
    $hex = trim($_GET['hex'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(100, max(1, (int)($_GET['limit'] ?? 48)));
    $offset = ($page - 1) * $limit;

    // Dynamic color conversion endpoint
    if (!empty($_GET['convert']) && isValidHex($_GET['convert'])) {
        $data = getColorData($_GET['convert']);
        echo json_encode(['success' => true, 'data' => $data]);
        exit;
    }

    $filters = array_filter([
        'search' => $search,
        'system_id' => $systemId ?: null,
        'category_id' => $categoryId ?: null,
        'hex' => $hex ?: null
    ]);

    $colors = getColors($filters, $limit, $offset);

    echo json_encode([
        'success' => true,
        'data' => $colors,
        'meta' => ['page' => $page, 'limit' => $limit]
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
