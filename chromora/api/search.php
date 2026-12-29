<?php
/**
 * Chromora API — Unified search
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/functions.php';

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 1) {
    echo json_encode(['success' => true, 'palettes' => [], 'colors' => []]);
    exit;
}

try {
    $palettes = getPalettes(['search' => $q], 8, 0);
    $colors = getColors(['search' => $q], 12, 0);

    echo json_encode([
        'success' => true,
        'palettes' => $palettes,
        'colors' => $colors
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
